<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// 1. Halaman Depan (Landing Page)
Route::get('/', function () {
    return view('welcome');
});

// 2. Halaman Dashboard (Pindah kesini)
Route::get('/dashboard', function () {
    return view('dashboard');
});

// 3. Halaman Lainnya (Tetap)
Route::get('/projects', function () {
    return view('projects');
});

Route::get('/tts', function () {
    return view('tts');
});