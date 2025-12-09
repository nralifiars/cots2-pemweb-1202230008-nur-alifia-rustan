<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteController;

Route::get('/login', function () {
    if (Auth::check()) {
        return redirect()->route('products.index');
    }
    return view('login');
})->name('login');

Route::post('/auth', [SiteController::class, 'auth'])->name('auth');

Route::get('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');

Route::resource('products', ProductController::class)->middleware('auth');