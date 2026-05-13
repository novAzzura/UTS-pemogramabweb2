<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('layout');
});

Route::resource('mahasiswa', MahasiswaController::class);