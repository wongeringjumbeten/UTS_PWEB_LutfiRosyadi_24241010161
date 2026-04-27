<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\c_page as PageController;

Route::get('/', [PageController::class, 'login']);
Route::get('/dashboard', [PageController::class, 'dashboard']);
Route::post('/dashboard', [PageController::class, 'dashboard']);
Route::get('/profile/{username}', [PageController::class, 'profile']);
Route::get('/pengelolaan', [PageController::class, 'pengelolaan']);
