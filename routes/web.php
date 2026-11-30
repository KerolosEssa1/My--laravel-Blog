<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Posts CRUD
Route::resource('posts', PostController::class);

// Authentication Pages
Route::view('/login', 'login')->name('auth.login');
Route::view('/register', 'register')->name('auth.register');

// Error Page
Route::view('/404', '404')->name('errors.404');

// Admin Pages
Route::view('/admin', 'admin.dashboard')->name('admin.dashboard');
Route::view('/admin/users', 'admin.users')->name('admin.users');
Route::view('/admin/users/{user}/edit', 'admin.edit_user')
    ->name('admin.users.edit');
