<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// Rotas para cadastro de usuário
Route::get('/cadastro', [UserController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/cadastro', [UserController::class, 'register'])->name('register.submit');
