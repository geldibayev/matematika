<?php

use App\Http\Controllers\TermController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function (){
    Route::get('/', function (){
        return view('admin.dashboard');
    })->name('admin');

    Route::resource('term', TermController::class);
});

Route::get('/', function () {
    return redirect(route('admin'));
});
