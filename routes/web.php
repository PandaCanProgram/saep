<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\OfficerController;
use App\Http\Controllers\PublicImageController;
use App\Http\Controllers\SocietyEventController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ArticleController::class, 'index'])->name('home');
Route::get('/stories/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/events', [SocietyEventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [SocietyEventController::class, 'show'])->name('events.show');
Route::view('/about', 'about')->name('about');
Route::get('/officers', OfficerController::class)->name('officers');
Route::view('/membership', 'membership')->name('membership');
Route::get('/contact', [ContactMessageController::class, 'create'])->name('contact');
Route::post('/contact', [ContactMessageController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

Route::get('/media/{directory}/{filename}', PublicImageController::class)
    ->where('directory', 'articles|officers')
    ->where('filename', '[A-Za-z0-9]{40}\.(?:jpg|jpeg|png|webp)')->name('media');

Route::middleware('guest')->group(function (): void {
    Route::get('/admin/login', [Admin\SessionController::class, 'create'])->name('login');
    Route::post('/admin/login', [Admin\SessionController::class, 'store'])->middleware('throttle:admin-login')->name('admin.login.store');
});

Route::post('/admin/logout', [Admin\SessionController::class, 'destroy'])->middleware('auth')->name('admin.logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'auth.session', 'can:access-admin'])->group(function (): void {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::get('/password', [Admin\PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [Admin\PasswordController::class, 'update'])->name('password.update');
    Route::get('/articles/{article}/preview', [Admin\ArticleController::class, 'preview'])->name('articles.preview');
    Route::get('/events/{event}/preview', [Admin\EventController::class, 'preview'])->name('events.preview');
    Route::resource('articles', Admin\ArticleController::class)->except('show');
    Route::resource('events', Admin\EventController::class)->except('show');
    Route::resource('officers', Admin\OfficerController::class)->except('show');
});
