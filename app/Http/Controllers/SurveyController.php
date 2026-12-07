<?php

namespace App\Http\Controllers;

use App\Jobs\AnalyzeConcern;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SurveyController extends Controller
{
    public function form(): View
    {
        $territories = DB::table('territories')->where('active', true)->whereIn('province', array_keys(json_decode(file_get_contents(database_path('data/territorios.json')), true)))->orderBy('province')->orderBy('district')->get()->groupBy('province')->map(fn ($rows) => $rows->pluck('district'));

        return view('survey', compact('territories'));
    }

    public function store(Request $r): RedirectResponse
    {
        $consent = ['version' => config('listening.version'), 'notice' => config('listening.consent'), 'recorded_at' => now()];
        if ($r->input('autoriza') === 'No') {
            DB::table('consents')->insert($consent + ['accepted' => false]);

            return redirect('/')->with('message', 'Registramos tu decisión. Tus respuestas y contacto se descartaron.');
        }
        $rules = [];
        $labels = [];
        foreach (config('listening.steps') as $fields) {
            foreach ($fields as $key => [$label,$kind]) {
                $labels[$key] = $label;
                $rules[$key] = [in_array($key, ['nombre_grupo', 'whatsapp', 'email']) ? 'nullable' : 'required'];
                if ($key === 'afectados') {
                    $rules[$key][] = 'array';
                    $rules['afectados.*'] = ['string', 'distinct', Rule::in($kind)];

                    continue;
                }
                $rules[$key][] = 'string';
                if (is_array($kind)) {
                    $rules[$key][] = Rule::in($kind);
                } else {
                    $rules[$key][] = $kind === 'long' ? 'max:5000' : 'max:255';
                }
                if ($kind === 'district') {
                    $parent = $key === 'distrito' ? 'provincia' : 'res_provincia';
                    $rules[$key][] = Rule::exists('territories', 'district')->where('province', is_string($r->input($parent)) ? $r->input($parent) : '')->where('active', true);
                    $rules[$parent][] = Rule::in(array_keys(json_decode(file_get_contents(database_path('data/territorios.json')), true)));
                }
                if ($kind === 'email') {
                    $rules[$key][] = 'email';
                }
                if ($kind === 'tel') {
                    $rules[$key][] = 'regex:/^[+0-9 ()-]{6,25}$/';
                }
            }
        }
        foreach (config('listening.other') as $key => $value) {
            if (in_array($value, (array) $r->input($key), true)) {
                $rules[$key.'_detalle'] = ['required', 'string', 'max:255'];
            }
        }
        $answers = $r->validate($rules, ['required' => 'Completa el campo «:attribute».', 'in' => 'Selecciona una opción válida.', 'exists' => 'El distrito debe pertenecer a la provincia seleccionada.', 'email' => 'Escribe un correo válido.', 'regex' => 'Revisa el formato del teléfono.', 'max' => 'La respuesta supera el límite permitido.'], $labels);
        $code = DB::transaction(function () use ($answers, $consent) {
            $code = 'EV-'.Str::upper(Str::random(10));
            $territory = DB::table('territories')->where('province', $answers['provincia'])->where('district', $answers['distrito'])->firstOrFail();
            $id = DB::table('concerns')->insertGetId(['code' => $code, 'answers' => json_encode(Arr::except($answers, ['email', 'whatsapp']), JSON_THROW_ON_ERROR), 'urgency' => $answers['urgencia'], 'territory_id' => $territory->id, 'status' => 'Recibida', 'created_at' => now(), 'updated_at' => now()]);
            $details = array_filter(Arr::only($answers, ['email', 'whatsapp']));
            if ($answers['conversar'] === 'Sí' && $details) {
                DB::table('contacts')->insert(['concern_id' => $id, 'details' => Crypt::encryptString(json_encode($details, JSON_THROW_ON_ERROR))]);
            }
            DB::table('consents')->insert($consent + ['accepted' => true, 'concern_id' => $id]);
            DB::table('case_events')->insert(['concern_id' => $id, 'note' => 'Inquietud recibida', 'created_at' => now()]);
            AnalyzeConcern::dispatch($id)->afterCommit();

            return $code;
        });

        return redirect()->route('received')->with('code', $code);
    }
}
