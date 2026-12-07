<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateResearchDraft;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ResearchAdminController extends Controller
{
    public function index(): View
    {
        return view('admin-research', ['requests' => DB::table('research_requests')->latest('id')->paginate(20)]);
    }

    public function show(int $id): View
    {
        $record = DB::table('research_requests')->find($id);
        abort_unless($record, 404);

        return view('admin-research-show', compact('record'));
    }

    public function retry(int $id): RedirectResponse
    {
        DB::transaction(function () use ($id) {
            $record = DB::table('research_requests')->where('id', $id)->lockForUpdate()->first();
            abort_unless($record, 404);
            abort_unless(in_array($record->status, ['IA no configurada', 'Error de análisis']), 409);
            DB::table('research_requests')->where('id', $id)->update(['status' => 'Recibida', 'updated_at' => now()]);
            GenerateResearchDraft::dispatch($id)->afterCommit();
        });

        return back()->with('message', 'Análisis solicitado.');
    }

    public function approve(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate(['body' => 'required|string|max:100000', 'revision' => 'required|integer|min:0']);
        DB::transaction(function () use ($request, $id, $data) {
            $record = DB::table('research_requests')->where('id', $id)->lockForUpdate()->first();
            abort_unless($record, 404);
            abort_unless($record->status === 'Pendiente de revisión' && $record->revision === (int) $data['revision'], 409, 'La solicitud cambió. Actualiza la página.');
            DB::table('research_requests')->where('id', $id)->update([
                'approved_report' => $data['body'], 'status' => 'Aprobada', 'approved_at' => now(),
                'reviewer_id' => $request->user()->id, 'revision' => $record->revision + 1, 'updated_at' => now(),
            ]);
        });

        return back()->with('message', 'Reporte aprobado y disponible para el investigador.');
    }
}
