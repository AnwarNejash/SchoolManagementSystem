<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin')->name('home');
Route::redirect('/login', '/admin/login')->name('login');
Route::redirect('/portal', '/admin')->name('portal.dashboard');
