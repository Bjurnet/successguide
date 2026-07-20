<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::view('/about', 'about')->name('about');
Route::view('/coaching', 'coaching')->name('coaching');
Route::view('/newsletter', 'newsletter')->name('newsletter');

Route::view('/og-image', 'og-image')
    ->name('og-image')
    ->defaults('static_export', false);
