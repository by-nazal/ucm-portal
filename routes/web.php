<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Auth\LoginController;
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

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/peserta', [DashboardController::class, 'registrations'])->name('registrations');
    Route::resource('berita', NewsController::class)
        ->parameters(['berita' => 'news'])
        ->except(['show']);
});
