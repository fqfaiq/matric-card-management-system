<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MatricCardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentPhotoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/reset-password', [PasswordResetController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'store'])->name('password.update');
});

Route::get('/student-photos/{filename}', [StudentPhotoController::class, 'show'])
    ->where('filename', '[^/]+')
    ->middleware('auth')
    ->name('student-photo.show');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/application', [ApplicationController::class, 'create'])->name('application.create');
    Route::post('/application/preview', [ApplicationController::class, 'preview'])->name('application.preview');
    Route::post('/application', [ApplicationController::class, 'store'])->name('application.store');

    Route::get('/matric-card', [MatricCardController::class, 'show'])->name('matric-card.show');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::view('/photo', 'coming-soon', ['title' => 'Upload New Photo'])->name('photo.edit');
    Route::view('/replacement', 'coming-soon', ['title' => 'Physical Matric Card Replacement'])->name('replacement.create');
    Route::view('/edit-request', 'coming-soon', ['title' => 'Request Edit Information'])->name('edit-request.create');
});
