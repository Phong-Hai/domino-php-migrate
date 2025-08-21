<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Models\Category;

use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\UserController;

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

Route::post('/signup', [UserController::class, 'signup'])->name('signup');
Route::post('/login', [UserController::class, 'login'])->name('login');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

Route::post('/invoices', [InvoiceController::class, 'post']);