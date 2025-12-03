<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('AuthViews/InicioSesion');
});

Route::get('/registro', [RegisterController::class, '']);
Route::post('/guardar', [RegisterController::class, '']);
