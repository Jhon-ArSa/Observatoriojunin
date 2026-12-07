<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('admin-news', ['posts' => DB::table('news_posts')->latest('updated_at')->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin-news-form', ['post' => null]);
    }

    public function edit(int $id): View
    {
        $post = DB::table('news_posts')->find($id);
        abort_unless($post, 404);

        return view('admin-news-form', compact('post'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'required|string|max:1000',
            'body' => 'required|string|max:50000',
            'published' => 'required|in:0,1',
        ]);
        $id = $request->route('id');
        $post = $id ? DB::table('news_posts')->find($id) : null;
        if ($id) {
            abort_unless($post, 404);
        }
        $published = $data['published'] === '1';
        $values = [
            'title' => $data['title'],
            'summary' => $data['summary'],
            'body' => $data['body'],
            'published' => $published,
            'published_at' => $published ? ($post?->published_at ?? now()) : null,
            'updated_at' => now(),
        ];
        if ($post) {
            DB::table('news_posts')->where('id', $id)->update($values);
        } else {
            DB::table('news_posts')->insert($values + ['user_id' => $request->user()->id, 'created_at' => now()]);
        }

        return redirect()->route('admin.news')->with('message', $published ? 'Noticia publicada.' : 'Borrador guardado.');
    }

    public function show(int $id): View
    {
        $post = DB::table('news_posts')->where('published', true)->find($id);
        abort_unless($post, 404);

        return view('news-detail', compact('post'));
    }
}
