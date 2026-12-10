<?php

use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlogController::class, 'index'])->name('blog.index');
Route::get('/posts/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

    Route::redirect('/admin', '/admin/posts');
    Route::resource('admin/posts', PostController::class)
        ->except('show')
        ->names('admin.posts');
});
