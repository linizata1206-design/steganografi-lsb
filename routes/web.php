<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'beranda')->name('beranda');
Route::view('/enkripsi', 'enkripsi')->name('enkripsi');
Route::view('/dekripsi', 'dekripsi')->name('dekripsi');
Route::view('/analisis', 'analisis')->name('analisis');
Route::view('/tentang', 'tentang')->name('tentang');
