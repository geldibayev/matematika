<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Frontend\FrontendLoginController;
use App\Http\Controllers\Frontend\IndexController;
use App\Http\Controllers\Frontend\WordController;
use App\Http\Controllers\FrontendRegisterController;
use App\Http\Controllers\TermController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WebViewController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index']);
Route::get('/search', [IndexController::class, 'search'])->name('search');
Route::get('/tex', [IndexController::class, 'tex']);
Route::get('/word-list', [WordController::class, 'word_list']);
Route::get('/symbols', [WordController::class, 'symbols']);
Route::get('/scientists', [WordController::class, 'scientists']);
Route::get('/about', [WordController::class, 'about']);
Route::get('category/{category_id}', [IndexController::class, 'category']);
Route::get('term/{term_id}', [IndexController::class, 'term']);
Route::get('term/{term_id}/bookmark', [IndexController::class, 'bookmark']);
Route::post('term/{term_id}/comment', [IndexController::class, 'comment']);

Route::get('login', [FrontendLoginController::class, 'login']);
Route::post('login', [FrontendLoginController::class, 'login_post']);

Route::get('register', [FrontendRegisterController::class, 'register']);
Route::post('register', [FrontendRegisterController::class, 'register_post']);

Route::get('/logout', function () {
    Auth::logout();

    return redirect('/');
});

Route::group(['prefix' => 'admin'], function () {
    Route::middleware('is-auth')->group(function () {
        Route::get('login', [AdminController::class, 'login'])->name('login');
        Route::post('login', [AdminController::class, 'login_check'])->name('login.check');
    });
    Route::post('logout', [AdminController::class, 'logout'])->name('logout');
    Route::middleware(['auth', 'can:crud terms'])->group(function () {
        Route::get('/', [AdminController::class, 'home'])->name('admin');
        Route::resource('users', UserController::class)->middleware('can:crud users');
        Route::resource('terms', TermController::class);
        Route::get('terms/image/{term}', [TermController::class, 'getImage'])->name('terms.image.get');
        Route::post('terms/image/{term}', [TermController::class, 'saveImage'])->name('terms.image.save');
        Route::delete('terms/image/{term}/{img}', [TermController::class, 'deleteImage'])->name('terms.image.delete');
        Route::get('password-change', [UserController::class, 'password_change'])->name('password.change');
        Route::get('profile', [UserController::class, 'profile'])->name('profile');
        Route::post('password-change', [UserController::class, 'password_save'])->name('password.save');
    });
});

Route::get('web-view/{term}', [WebViewController::class, 'index']);
