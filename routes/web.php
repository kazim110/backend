<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return response()->json([
        'message' => 'Please log in using POST /api/login.',
    ], 401);
})->name('login');

Route::get('/login-success', function () {
    return view('login-success');
})->middleware('auth')->name('login.success');
