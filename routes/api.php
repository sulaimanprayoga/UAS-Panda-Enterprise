<?php

use App\Http\Controllers\Api\JwtAuthController;
use App\Http\Controllers\Api\PassportTokenController;
use Illuminate\Support\Facades\Route;

Route::post('/jwt/login', [JwtAuthController::class, 'login']);
Route::middleware('jwt')->get('/jwt/me', [JwtAuthController::class, 'me']);

Route::post('/passport/token', [PassportTokenController::class, 'issue']);
Route::middleware('auth:api')->get('/passport/me', [PassportTokenController::class, 'me']);
