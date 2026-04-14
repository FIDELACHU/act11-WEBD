<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/servicio', function () {
    return view('servicio');
});
Route::get('/galeria', function () {
    return view('galeria');
});
Route::get('/contacto', function () {
    return view('contacto');
});
