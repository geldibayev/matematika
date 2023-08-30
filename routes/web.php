<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\TermController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;



Route::group(['prefix' => 'admin'],function (){
    Route::middleware('is-auth')->group(function (){
        Route::get('login', [AdminController::class, 'login'])->name('login');
        Route::post('login', [AdminController::class, 'login_check'])->name('login.check');
    });
    Route::post('logout', [AdminController::class, 'logout'])->name('logout');
    Route::middleware('auth')->group(function (){
        Route::get('/', [AdminController::class, 'home'])->name('admin');
        Route::resource('user', UserController::class);
        Route::resource('term', TermController::class);
    });
});

Route::get('/', function () {
    return redirect(route('admin'));
});
