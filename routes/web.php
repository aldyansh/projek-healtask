<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('beranda');
Route::view('/tugas', 'pages.tasks')->name('tugas.index');
Route::view('/kesehatan', 'pages.health')->name('kesehatan.index');
Route::view('/profil', 'pages.profile')->name('profil.show');
