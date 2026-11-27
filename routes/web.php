<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/edukasi', function () {
    return view('education');
})->name('education');

Route::get('/tentang', function () {
    return view('about');
})->name('about');

Route::get('/deteksi', function () {
    return view('detection');
})->name('detection');
