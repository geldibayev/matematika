<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\TermController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function (){
    Route::get('toggle-favorite/{term}', [FavoriteController::class, 'toggle']);
    Route::get('user-favorites', [FavoriteController::class, 'user_favorites']);
    Route::get('user-info', [UserController::class, 'show']);
    Route::post('comment', [CommentController::class, 'store']);
    Route::post('comment/{comment}/update', [CommentController::class, 'update']);
    Route::post('comment/{comment}/delete', [CommentController::class, 'destroy']);
    Route::post('logout', [AuthController::class, 'logout']);
});

// terms show, search and categories
Route::apiResource('term', TermController::class)->only(['index', 'show']);
Route::get('search', [TermController::class, 'search']);
Route::get('comments/{term}', [CommentController::class, 'show']);
Route::get('categories', [TermController::class, 'categories']);
Route::get('category/{category_id}', [TermController::class, 'category']);

// login and register
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
