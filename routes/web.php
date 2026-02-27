<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/forgot-password', function () {
    return view('forgotpassword');
});

Route::get('/owner', function () {
    return view('owner');
});

Route::get('/tenant', function () {
    return view('tenant');
});

Route::get('/units', function () {
    return view('units');
});
