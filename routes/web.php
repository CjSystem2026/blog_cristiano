<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $latestPosts = \App\Models\Post::published()
        ->with('author')
        ->latest()
        ->take(3)
        ->get();

    return view('welcome', compact('latestPosts'));
});

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/robots.txt', function () {
    return response("User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /login\nDisallow: /register\n\nSitemap: " . url('/sitemap.xml'), 200)
        ->header('Content-Type', 'text/plain');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'delete'])->name('profile.destroy');

    // Rutas de Posts protegidas
    Route::resource('posts', PostController::class)->except(['index', 'show']);

    // Comentarios
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');

    // Notificaciones
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}', [NotificationController::class, 'show'])->name('notifications.show');

    // Moderación
    Route::middleware(['role:admin|moderator'])->group(function () {
        Route::get('/admin/comments', [CommentController::class, 'index'])->name('admin.comments.index');
        Route::post('/comments/{comment}/approve', [CommentController::class, 'approve'])->name('admin.comments.approve');
        Route::post('/comments/{comment}/reject', [CommentController::class, 'reject'])->name('admin.comments.reject');
        Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('admin.comments.destroy');
    });
});

// Rutas de Posts públicas
Route::get('posts', [PostController::class, 'index'])->name('posts.index');
Route::get('posts/{post}', [PostController::class, 'show'])->name('posts.show');

/**
 * Ejemplos de protección de rutas con Roles y Permisos:
 *
 * Route::group(['middleware' => ['role:admin']], function () {
 *     // Rutas solo para admin
 * });
 *
 * Route::group(['middleware' => ['permission:publish posts']], function () {
 *     // Rutas para usuarios con el permiso 'publish posts' (admin y moderator)
 * });
 */

require __DIR__.'/auth.php';
