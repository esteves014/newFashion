<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'institucional', 'as' => 'inst'], function () {
    Route::get('/', function () {
        return view('home');
    })->name('home');
});


