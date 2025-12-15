<?php

use App\Http\Controllers\IngatlanoksController;
use App\Http\Controllers\KategoriasController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::get('/ingatlanoks', [IngatlanoksController::class, 'index']);
Route::get('/kategoriaks', [KategoriasController::class, 'index']);
