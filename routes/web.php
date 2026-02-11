<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BelajarController;
use App\Http\Controllers\PortofolioController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/',[PortofolioController::class, 'tampil']);