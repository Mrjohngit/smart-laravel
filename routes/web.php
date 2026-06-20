<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::redirect('/', '/login');

Route::get('/login', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'getLogged']);
