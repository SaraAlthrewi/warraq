<?php

use App\Http\Controllers\InspirationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SavedQuoteController;
use App\Http\Controllers\SignupController;
use Illuminate\Support\Facades\Route;

// The book is public: anyone can read, browse chapters and pick a random page.
Route::get('/', [QuoteController::class, 'index'])->name('home');
Route::get('/quotes/random', [QuoteController::class, 'random'])->name('quotes.random');

Route::middleware('guest')->group(function () {
    Route::view('/signup', 'Authentication.SignUp', ['page' => 'Sign Up'])->name('signup');
    Route::post('/signup', [SignupController::class, 'signup']);

    Route::view('/login', 'Authentication.LogIn', ['page' => 'Log In'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Everything that changes data needs a login and a POST/PUT/DELETE with CSRF (NFR-13).
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

    Route::post('/quotes', [QuoteController::class, 'store'])->name('quotes.store');
    Route::put('/quotes/{quote}', [QuoteController::class, 'update'])->name('quotes.update');
    Route::delete('/quotes/{quote}', [QuoteController::class, 'destroy'])->name('quotes.destroy');

    Route::post('/quotes/{quote}/inspire', [InspirationController::class, 'store'])->name('inspirations.store');
    Route::delete('/quotes/{quote}/inspire', [InspirationController::class, 'destroy'])->name('inspirations.destroy');

    Route::get('/collection', [SavedQuoteController::class, 'index'])->name('collection');
    Route::post('/quotes/{quote}/save', [SavedQuoteController::class, 'store'])->name('saved-quotes.store');
    Route::delete('/quotes/{quote}/save', [SavedQuoteController::class, 'destroy'])->name('saved-quotes.destroy');
});
