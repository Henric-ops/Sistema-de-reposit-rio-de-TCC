<?php

use App\Http\Controllers\TccController;
use App\Http\Controllers\BancaController;
use App\Http\Controllers\AuthController;

// Rota raiz
Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'tccs.index' : 'login');
});

// Rotas de autenticação
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rotas protegidas
Route::middleware('auth')->group(function () {
    Route::resource('tccs', TccController::class);
    Route::resource('bancas', BancaController::class);
});