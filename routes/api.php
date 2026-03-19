<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Esta es la ruta para tu evidencia
Route::post('/login', [AuthController::class, 'login']);
