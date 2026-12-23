<?php

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PostController;
use App\Http\Controllers\Public\WebinarController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('posts.show');

Route::get('/webinar', [WebinarController::class, 'index'])->name('webinars.index');
Route::get('/webinar/{slug}', [WebinarController::class, 'show'])->name('webinars.show');
Route::post('/webinar/{slug}/daftar', [WebinarController::class, 'register'])->name('webinars.register');
