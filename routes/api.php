<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\TermController;
use App\Http\Controllers\Api\CommentController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function (){
    Route::get('toggle-favorite/{term}', [FavoriteController::class, 'toggle']);
    Route::get('user-favorites', [FavoriteController::class, 'user_favorites']);
    Route::get('comments/{term_id}', [CommentController::class, 'index']);
    Route::post('comment/{term_id}', [CommentController::class, 'store']);
    Route::post('logout', [AuthController::class, 'logout']);
});

// terms show, search and categories
Route::apiResource('term', TermController::class)->only(['index', 'show']);
Route::get('search', [TermController::class, 'search']);
Route::get('categories', [TermController::class, 'categories']);
Route::get('category/{category_id}', [TermController::class, 'category']);

// login and register
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
