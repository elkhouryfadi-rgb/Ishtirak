<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/reader', function () {
    return view('reader.index');
})->name('reader.index');