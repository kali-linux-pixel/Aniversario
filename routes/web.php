<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('love');
});

Route::get('/universo', function () {
    return view('universo');
});
