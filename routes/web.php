<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::view('/posts', 'index')->name('posts.index');
Route::view('/posts/create', 'add_post')->name('posts.create');
Route::view('/posts/{post}', 'post')->name('posts.show');
Route::view('/posts/{post}/edit', 'edit_post')->name('posts.edit');

Route::view('/login', 'login')->name('auth.login');
Route::view('/register', 'register')->name('auth.register');

Route::view('/404', '404')->name('errors.404');

Route::view('/admin', 'admin.dashboard')->name('admin.dashboard');
Route::view('/admin/users', 'admin.users')->name('admin.users');
Route::view('/admin/users/{user}/edit', 'admin.edit_user')->name('admin.users.edit');
