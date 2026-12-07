<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LibraryController extends Controller
{
    public function library(Request $r)
    {
        $edit = $r->query('edit') ? DB::table('sources')->find((int) $r->query('edit')) : null;
        $filters = $r->validate([
            'buscar' => 'nullable|string|max:200',
            'tipo' => ['nullable', Rule::in(array_merge(config('listening.types'), config('listening.publication_types')))],
        ]);
        $query = DB::table('sources');
        if (! empty($filters['buscar'])) {
            $term = '%'.trim($filters['buscar']).'%';
            $query->where(function ($match) use ($term) {
                $match->where('title', 'like', $term)
                    ->orWhere('topic', 'like', $term)
                    ->orWhere('author', 'like', $term);
            });
        }
        if (! empty($filters['tipo'])) {
            $query->where('type', $filters['tipo']);
        }

        return view('library', ['sources' => $query->latest('id')->paginate(25)->appends($filters), 'edit' => $edit, 'catalog' => DB::table('catalog_items')->where('active', true)->orderBy('kind')->get(), 'tags' => $edit ? DB::table('source_catalog')->where('source_id', $edit->id)->pluck('catalog_item_id')->all() : []]);
    }

    public function file(int $id)
    {
        $s = DB::table('sources')->find($id);
        abort_unless($s && $s->file, 404);

        return Storage::disk('local')->download($s->file);
    }

    public function save(Request $r)
    {
        $d = $r->validate(['id' => 'nullable|integer|exists:sources,id', 'title' => 'required|string|max:255', 'type' => ['required', Rule::in(array_merge(config('listening.types'), config('listening.publication_types')))], 'author' => 'required|string|max:255', 'topic' => 'required|string|max:255', 'territory' => 'required|string|max:255', 'source_date' => 'nullable|date', 'url' => 'nullable|url:http,https|max:2000', 'document' => 'nullable|file|mimes:pdf,txt,csv|max:10240', 'summary' => 'required|string|max:12000', 'tags' => 'nullable|array', 'tags.*' => 'integer|distinct|exists:catalog_items,id']);
        $id = $d['id'] ?? null;
        $tags = $d['tags'] ?? [];
        unset($d['id'],$d['tags'],$d['document']);
        $prior = $id ? DB::table('sources')->find($id) : null;
        if (empty($d['url']) && ! $r->hasFile('document') && ! ($prior->file ?? null)) {
            return back()->withErrors(['url' => 'Añade un enlace o un archivo.'])->withInput();
        }
        if ($r->boolean('public') && empty($d['url'])) {
            return back()->withErrors(['url' => 'Para mostrar una fuente en el repositorio público, añade un enlace público.'])->withInput();
        }
        $newFile = null;
        if ($r->hasFile('document')) {
            $newFile = $r->file('document')->store('fuentes', 'local');
            abort_unless($newFile, 500);
            $d['file'] = $newFile;
        }
        try {
            DB::transaction(function () use ($id, $tags, $r, $d) {
                $d['updated_at'] = now();
                $d['active'] = $r->boolean('active');
                $d['public'] = $r->boolean('public');
                $d['reviewed_at'] = $r->boolean('reviewed') ? now() : null;
                if ($id) {
                    DB::table('sources')->where('id', $id)->update($d);
                } else {
                    $id = DB::table('sources')->insertGetId($d + ['created_at' => now()]);
                }
                DB::table('source_catalog')->where('source_id', $id)->delete();
                foreach ($tags as $tag) {
                    DB::table('source_catalog')->insert(['source_id' => $id, 'catalog_item_id' => $tag]);
                }
            });
        } catch (\Throwable $e) {
            if ($newFile) {
                Storage::disk('local')->delete($newFile);
            }throw $e;
        }

        return redirect('/equipo/fuentes')->with('message', 'Fuente guardada.');
    }

    public function admin()
    {
        return view('admin', ['users' => User::orderBy('name')->get(), 'roles' => DB::table('staff_roles')->get()->groupBy('user_id'), 'territories' => DB::table('territories')->orderBy('province')->orderBy('district')->get(), 'items' => DB::table('catalog_items')->orderBy('kind')->get()]);
    }

    public function settings(Request $r)
    {
        $kind = $r->validate(['section' => 'required|in:user,territory,item'])['section'];
        if ($kind === 'user') {
            $id = $r->validate(['id' => 'nullable|integer|exists:users,id'])['id'] ?? null;
            abort_if((int) $id === $r->user()->id, 403, 'Utiliza otra cuenta administradora para cambiar tus permisos.');
            $d = $r->validate(['name' => 'required|string|max:255', 'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($id)], 'password' => [$id ? 'nullable' : 'required', 'string', 'min:12', 'max:72'], 'roles' => 'nullable|array', 'roles.*' => 'distinct|in:admin,analista,revisor']);
            DB::transaction(function () use ($d, $id) {
                $user = $id ? User::findOrFail($id) : new User;
                $user->fill(array_filter(Arr::only($d, ['name', 'email', 'password'])))->save();
                DB::table('staff_roles')->where('user_id', $user->id)->delete();
                foreach ($d['roles'] ?? [] as $role) {
                    DB::table('staff_roles')->insert(['user_id' => $user->id, 'role' => $role]);
                }
            });
        } elseif ($kind === 'territory') {
            $d = $r->validate(['province' => 'required|string|max:100', 'district' => 'required|string|max:100']);
            DB::table('territories')->updateOrInsert($d, ['active' => $r->boolean('active')]);
        } else {
            $d = $r->validate(['kind' => 'required|in:Tema,Sector,Actor,Entidad', 'name' => 'required|string|max:150']);
            DB::table('catalog_items')->updateOrInsert($d, ['active' => $r->boolean('active')]);
        }

        return back()->with('message', 'Configuración guardada.');
    }
}
