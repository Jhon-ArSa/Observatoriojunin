<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateResearchDraft;
use Dompdf\Dompdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ResearchController extends Controller
{
    public function form(): View
    {
        $provinces = array_keys(json_decode(file_get_contents(database_path('data/territorios.json')), true, 512, JSON_THROW_ON_ERROR));

        return view('research-form', compact('provinces'));
    }

    public function store(Request $request): RedirectResponse
    {
        $provinces = array_keys(json_decode(file_get_contents(database_path('data/territorios.json')), true, 512, JSON_THROW_ON_ERROR));
        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'], 'institution' => ['required', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:255'], 'province' => ['required', Rule::in($provinces)],
            'location' => ['nullable', 'string', 'max:255'], 'question' => ['required', 'string', 'max:5000'],
            'objectives' => ['required', 'string', 'max:5000'], 'consent' => ['accepted'],
        ]);
        unset($data['consent']);
        $token = Str::random(64);
        $id = DB::transaction(function () use ($data, $token) {
            $id = DB::table('research_requests')->insertGetId($data + ['token_hash' => hash('sha256', $token), 'created_at' => now(), 'updated_at' => now()]);
            GenerateResearchDraft::dispatch($id)->afterCommit();

            return $id;
        });
        $request->session()->put('research_token', $token);

        return redirect()->route('research.report');
    }

    public function report(Request $request): View|RedirectResponse
    {
        $token = $request->session()->get('research_token');
        if (! $token || ! ($record = DB::table('research_requests')->where('token_hash', hash('sha256', $token))->first())) {
            return redirect()->route('research.form')->with('message', 'Completa el formulario para enviar tu solicitud.');
        }

        return view('research-report', ['record' => $record, 'accessUrl' => route('research.access', $token)]);
    }

    public function access(Request $request, string $token): RedirectResponse
    {
        abort_unless(preg_match('/^[A-Za-z0-9]{64}$/D', $token) && DB::table('research_requests')->where('token_hash', hash('sha256', $token))->exists(), 404);
        $request->session()->put('research_token', $token);

        return redirect()->route('research.report');
    }

    public function pdf(Request $request): Response|RedirectResponse
    {
        $token = $request->session()->get('research_token');
        $record = $token ? DB::table('research_requests')->where('token_hash', hash('sha256', $token))->where('status', 'Aprobada')->first() : null;
        if (! $record) {
            return redirect()->route('research.report');
        }
        $pdf = new Dompdf;
        $pdf->loadHtml(view('research-pdf', compact('record'))->render(), 'UTF-8');
        $pdf->render();

        return response($pdf->output(), 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="reporte-investigacion.pdf"', 'Cache-Control' => 'private, no-store']);
    }
}
