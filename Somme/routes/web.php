<?php

use App\Http\Controllers\SommeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/somme/{x}/{y}',[SommeController::class,'calculate']);
