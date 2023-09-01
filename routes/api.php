<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TermController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function (){
    Route::apiResource('term', TermController::class)->only(['index', 'show']);
    Route::get('term/{search}', [TermController::class, 'search']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
