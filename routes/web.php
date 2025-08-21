<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

Route::get('/', function () {
    return view('index');
})->name('');

Route::get('/cart', function () {
    return view('cart');
})->name('cart');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

<<<<<<< HEAD
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
=======
Route::get('/menu', function () {
    return view('menu');
})->name('menu');

Route::get('/account', function () {
    return view('account');
})->name('account');
>>>>>>> 5ddd8ce5b7fec82c052563e9a821389b6f7500b5
