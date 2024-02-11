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
    Route::middleware(['auth', 'can:crud terms'])->group(function (){
        Route::get('/', [AdminController::class, 'home'])->name('admin');
        Route::resource('users', UserController::class)->middleware('can:crud users');
        Route::resource('terms', TermController::class);
        Route::get('password-change', [UserController::class, 'password_change'])->name('password.change');
        Route::get('profile', [UserController::class, 'profile'])->name('profile');
        Route::post('password-change', [UserController::class, 'password_save'])->name('password.save');
    });
});

Route::get('web-view/{term}', [\App\Http\Controllers\WebViewController::class, 'index']);

Route::get('/', function () {
    return redirect(route('admin'));
});
