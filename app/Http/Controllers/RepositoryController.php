<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RepositoryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'buscar' => 'nullable|string|max:200',
            'tipo' => ['nullable', Rule::in(array_merge(config('listening.types'), config('listening.publication_types')))],
        ]);

        $query = DB::table('sources')
            ->where('active', true)
            ->where('public', true)
            ->whereNotNull('url')
            ->where(function ($urls) {
                $urls->where('url', 'like', 'https://%')->orWhere('url', 'like', 'http://%');
            });

        if (! empty($filters['buscar'])) {
            $term = '%'.trim($filters['buscar']).'%';
            $query->where(function ($search) use ($term) {
                $search->where('title', 'like', $term)
                    ->orWhere('topic', 'like', $term)
                    ->orWhere('author', 'like', $term);
            });
        }

        if (! empty($filters['tipo'])) {
            $query->where('type', $filters['tipo']);
        }

        return view('repository', [
            'sources' => $query->orderByDesc('source_date')->orderByDesc('id')->paginate(12)->withQueryString(),
        ]);
    }
}
