<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MatkulController;

Route::get('/', function () {
    return view('welcome');
});

// ini adalah route resource untuk MatkulController yang akan menangani semua operasi CRUD
Route::resource('matkul', MatkulController::class);