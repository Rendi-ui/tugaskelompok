<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\JenisHewanController;
use App\Http\Controllers\PemilikController;

Route::resource('/hewan', HewanController::class);
Route::resource('/jenis-hewan', JenisHewanController::class);
Route::resource('/pemilik', PemilikController::class);
Route::get('/', function () {
    return view('welcome');
});
