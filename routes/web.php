<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:10,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/verify', [VerifyEmailController::class, 'show'])->name('verify.show');
// 5 guesses a minute stops anyone brute-forcing the 6-digit code.
Route::post('/verify', [VerifyEmailController::class, 'verify'])->middleware('throttle:5,1')->name('verify.check');
Route::post('/verify/resend', [VerifyEmailController::class, 'resend'])->name('verify.resend');
