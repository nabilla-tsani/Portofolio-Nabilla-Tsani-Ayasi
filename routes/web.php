<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('/portfolio/data', 'sections.data')->name('sections.data');
Route::view('/portfolio/web',  'sections.web')->name('sections.web');
Route::view('/portfolio/ui',   'sections.ui')->name('sections.ui');