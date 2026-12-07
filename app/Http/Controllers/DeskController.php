<?php

namespace App\Http\Controllers;

use App\Jobs\AnalyzeConcern;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class DeskController extends Controller
{
    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (! Auth::attempt($data)) {
            return back()->withErrors(['email' => 'El correo o la contraseña son incorrectos.']);
        }
        $r->session()->regenerate();

        return redirect()->intended(route('desk'));
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/');
    }

    public function index(Request $r)
    {
        $f = $r->validate(['code' => 'nullable|string|max:40', 'province' => 'nullable|string|max:100', 'status' => 'nullable|string', 'urgency' => 'nullable|string', 'date' => 'nullable|date_format:Y-m-d']);
        $q = DB::table('concerns as c')->join('territories as t', 't.id', '=', 'c.territory_id')->select('c.*', 't.province', 't.district');
        foreach (['code' => 'c.code', 'province' => 't.province', 'status' => 'c.status', 'urgency' => 'c.urgency'] as $filter => $column) {
            if (! empty($f[$filter])) {
                $q->where($column, $f[$filter]);
            }
        }
        if (! empty($f['date'])) {
            $q->whereDate('c.created_at', $f['date']);
        }

        return view('desk', ['cases' => $q->latest('c.id')->paginate(30)->withQueryString(), 'provinces' => DB::table('territories')->distinct()->orderBy('province')->pluck('province')]);
    }

    private function reports(int $id)
    {
        return DB::table('reports')->where('concern_id', $id)->orderByDesc('version');
    }

    public function show(int $id)
    {
        $case = DB::table('concerns')->find($id);
        abort_unless($case, 404);
        $contact = Gate::allows('admin') ? DB::table('contacts')->where('concern_id', $id)->value('details') : null;

        return view('case', ['case' => $case, 'answers' => json_decode($case->answers, true), 'versions' => $this->reports($id)->get(), 'contact' => $contact ? json_decode(Crypt::decryptString($contact), true) : [], 'staff' => DB::table('users')->whereIn('id', DB::table('staff_roles')->select('user_id'))->get(), 'events' => DB::table('case_events')->where('concern_id', $id)->latest('id')->get(), 'deliveries' => DB::table('deliveries')->whereIn('report_id', $this->reports($id)->reorder()->select('id'))->get()]);
    }

    public function update(Request $r, int $id)
    {
        $action = $r->validate(['action' => ['required', Rule::in(['assign', 'note', 'analyze', 'edit', 'review', 'correct', 'approve', 'deliver', 'close', 'info'])]])['action'];
        Gate::authorize(match ($action) {
            'approve','correct' => 'revisor','note' => 'equipo',default => 'analista'
        });
        DB::transaction(function () use ($r, $id, $action) {
            $q = DB::table('concerns')->where('id', $id);
            $case = (clone $q)->lockForUpdate()->first();
            abort_unless($case, 404);
            $report = $this->reports($id)->first();
            $status = $case->status;
            $note = '';
            $uid = $r->user()->id;
            if (! in_array($action, ['assign', 'note'])) {
                abort_if($case->status !== $r->input('status') || (int) ($report->version ?? 0) !== (int) $r->input('version'), 409, 'El expediente cambió. Recarga la página.');
            }
            $allowed = match ($action) {
                'analyze' => ['Recibida', 'Informe generado', 'Error de procesamiento', 'Requiere información adicional'],
                'edit','review' => ['Informe generado'],'approve','correct' => ['En revisión'],'deliver' => ['Aprobada'],'close' => ['Entregada'],'info' => ['Recibida', 'Informe generado', 'Error de procesamiento'],default => [$status]
            };
            abort_unless(in_array($status, $allowed), 409, 'Acción incompatible con el estado.');
            switch ($action) {
                case 'assign':$data = $r->validate(['owner_id' => 'required|exists:staff_roles,user_id']);
                    $q->update($data);
                    $note = 'Asignada a '.DB::table('users')->where('id', $data['owner_id'])->value('name');
                    break;
                case 'info':case 'note':case 'correct':$note = $r->validate(['note' => 'required|string|max:5000'])['note'];
                    if ($action === 'info') {
                        $status = 'Requiere información adicional';
                    }if ($action === 'correct') {
                        $status = 'Informe generado';
                        $note = 'Corrección solicitada · '.$note;
                    }break;
                case 'analyze':$status = 'Recibida';
                    $note = 'Análisis solicitado';
                    AnalyzeConcern::dispatch($id)->afterCommit();
                    break;
                case 'review':abort_unless($report, 409);
                    $status = 'En revisión';
                    $note = 'Enviado a revisión';
                    break;
                case 'edit':case 'approve':
                    abort_unless($report, 409);
                    $approved = $action === 'approve';
                    $stage = $approved ? 'Aprobado' : 'Editado';
                    $body = $approved ? $report->body : $r->validate(['body' => 'required|string|max:150000'])['body'];
                    $new = DB::table('reports')->insertGetId(['concern_id' => $id, 'version' => $report->version + 1, 'body' => $body, 'engine' => $report->engine, 'stage' => $stage, 'references' => $report->references, 'user_id' => $uid, 'created_at' => now()]);
                    foreach (json_decode($report->references, true) as $source) {
                        DB::table('report_sources')->insert(['report_id' => $new, 'source_id' => $source['id']]);
                    }
                    $status = $approved ? 'Aprobada' : 'Informe generado';
                    $note = 'Informe '.$stage;
                    break;
                case 'deliver':$data = $r->validate(['recipient' => 'required|string|max:255', 'medium' => 'required|string|max:255', 'delivered_at' => 'required|date|before_or_equal:today']);
                    DB::table('deliveries')->insert($data + ['report_id' => $report->id, 'user_id' => $uid]);
                    $status = 'Entregada';
                    $note = 'Entrega registrada';
                    break;
                case 'close':$status = 'Cerrada';
                    $note = 'Expediente cerrado';
                    break;
            }
            $q->update(['status' => $status, 'updated_at' => now()]);
            DB::table('case_events')->insert(['concern_id' => $id, 'user_id' => $uid, 'note' => $note, 'created_at' => now()]);
        });

        return back()->with('message', 'Cambio registrado.');
    }

    public function pdf(int $id)
    {
        $case = DB::table('concerns')->find($id);
        abort_unless($case, 404);
        $report = $this->reports($id)->where('stage', 'Aprobado')->first();
        abort_unless($report, 403);
        $pdf = new Dompdf;
        $pdf->loadHtml(view('report', compact('case', 'report'))->render(), 'UTF-8');
        $pdf->render();

        return response($pdf->output(),200,['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="'.$case->code.'.pdf"']);
    }
}
