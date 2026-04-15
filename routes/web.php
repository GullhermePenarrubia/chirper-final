<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas públicas
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
});

/*
|--------------------------------------------------------------------------
| Autenticação
|--------------------------------------------------------------------------
*/

// Exibe o formulário de login
Route::get('/login', [LoginController::class, 'show'])
    ->middleware('guest')
    ->name('login');

// Processa o formulário de login
Route::post('/login', [LoginController::class, 'store'])
    ->middleware('guest');

// Encerra a sessão
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Exibe o formulário de registro
Route::get('/register', [RegisterController::class, 'show'])
    ->middleware('guest')
    ->name('register');

// Processa o formulário de registro
Route::post('/register', [RegisterController::class, 'store'])
    ->middleware('guest');
