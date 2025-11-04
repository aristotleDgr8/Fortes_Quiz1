<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;

// Resource route for movies
Route::resource('movies', MovieController::class);

// Default route (welcome page)
Route::get('/', function () {
    return view('welcome');
});
Route::resource('movies', MovieController::class);
