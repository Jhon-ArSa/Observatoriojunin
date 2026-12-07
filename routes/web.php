<?php

use App\Http\Controllers\DeskController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\RepositoryController;
use App\Http\Controllers\ResearchAdminController;
use App\Http\Controllers\ResearchController;
use App\Http\Controllers\SurveyController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/nosotros', 'about')->name('about');
Route::get('/noticias', function () {
    $news = DB::table('sources')
        ->where('type', 'Noticia')->where('active', true)->whereNotNull('url')
        ->orderByDesc('source_date')->orderByDesc('id')->paginate(9);

    $posts = DB::table('news_posts')->where('published', true)->orderByDesc('published_at')->paginate(9, ['*'], 'pagina');

    return view('news', compact('news', 'posts'));
})->name('news');
Route::get('/noticias/{id}', [NewsController::class, 'show'])->whereNumber('id')->name('news.show');
Route::view('/blog', 'blog')->name('blog');
Route::get('/repositorio', [RepositoryController::class, 'index'])->name('repository');
Route::get('/investigadores', [ResearchController::class, 'form'])->name('research.form');
Route::post('/investigadores', [ResearchController::class, 'store'])->middleware('throttle:15,1')->name('research.store');
Route::get('/investigadores/reporte', [ResearchController::class, 'report'])->name('research.report');
Route::get('/investigadores/reporte/pdf', [ResearchController::class, 'pdf'])->name('research.pdf');
Route::get('/investigadores/consulta/{token}', [ResearchController::class, 'access'])->middleware('throttle:30,1')->name('research.access');
Route::get('/participar', [SurveyController::class, 'form'])->name('survey');
Route::post('/participar', [SurveyController::class, 'store'])->middleware('throttle:15,1');
Route::get('/recibida', fn () => session('code') ? view('received') : redirect('/'))->name('received');
Route::view('/ingresar', 'login')->name('login');
Route::post('/ingresar', [DeskController::class, 'login'])->middleware('throttle:5,1');
Route::post('/salir', [DeskController::class, 'logout'])->middleware('auth');
Route::middleware(['auth', 'can:equipo'])->prefix('equipo')->group(function () {
    Route::get('/', [DeskController::class, 'index'])->name('desk');
    Route::get('/casos/{id}', [DeskController::class, 'show'])->whereNumber('id')->name('case');
    Route::post('/casos/{id}', [DeskController::class, 'update'])->whereNumber('id');
    Route::get('/casos/{id}/pdf', [DeskController::class, 'pdf'])->whereNumber('id');
    Route::get('/fuentes', [LibraryController::class, 'library']);
    Route::get('/fuentes/{id}/archivo', [LibraryController::class, 'file']);
    Route::post('/fuentes', [LibraryController::class, 'save'])->middleware('can:analista');
    Route::get('/administracion', [LibraryController::class, 'admin'])->middleware('can:admin');
    Route::post('/administracion', [LibraryController::class, 'settings'])->middleware('can:admin');
    Route::middleware('can:admin')->group(function () {
        Route::get('/investigaciones', [ResearchAdminController::class, 'index'])->name('admin.research');
        Route::get('/investigaciones/{id}', [ResearchAdminController::class, 'show'])->whereNumber('id')->name('admin.research.show');
        Route::post('/investigaciones/{id}/analizar', [ResearchAdminController::class, 'retry'])->whereNumber('id')->name('admin.research.retry');
        Route::post('/investigaciones/{id}/aprobar', [ResearchAdminController::class, 'approve'])->whereNumber('id')->name('admin.research.approve');
        Route::get('/noticias', [NewsController::class, 'index'])->name('admin.news');
        Route::get('/noticias/crear', [NewsController::class, 'create'])->name('admin.news.create');
        Route::post('/noticias', [NewsController::class, 'store'])->name('admin.news.store');
        Route::get('/noticias/{id}/editar', [NewsController::class, 'edit'])->whereNumber('id')->name('admin.news.edit');
        Route::post('/noticias/{id}', [NewsController::class, 'store'])->whereNumber('id')->name('admin.news.update');
    });
});
