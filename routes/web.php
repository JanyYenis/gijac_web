<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
    // return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/servicios',  function () {
        return view('servicios');
    })
    ->name('servicios');

Route::get('/nosotros',  function () {
        return view('nosotros');
    })
    ->name('nosotros');
