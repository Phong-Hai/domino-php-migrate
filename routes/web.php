<?php

use Illuminate\Support\Facades\Route;
<<<<<<< Updated upstream
use App\Http\Controllers\MenuController;
use App\Models\Category;
=======
use App\Http\Controllers\AccountController;
>>>>>>> Stashed changes

Route::get('/', function () {
    return view('index');
})->name('');

Route::get('/cart', function () {
    return view('cart');
})->name('cart');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/menu', function () {
    $categories = Category::all();
    return view('menu', compact('categories'));
})->name('menu');

Route::get('/account', function () {
    return view('account');
})->name('account');
<<<<<<< Updated upstream
=======

// Show account page
Route::get('/account', function () {
    return view('account');
})->name('account');

Route::get('/account', [AccountController::class, 'index'])->name('account');

Route::post('/login', [AccountController::class, 'login'])->name('login');
Route::post('/signup', [AccountController::class, 'signup'])->name('signup');
Route::post('/logout', [AccountController::class, 'logout'])->name('logout');
>>>>>>> Stashed changes
