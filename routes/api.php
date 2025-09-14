<?php

use App\Http\Controllers\FoundController;
use App\Http\Controllers\SearchController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/found', [FoundController::class, 'store']);
Route::post('/search', [SearchController::class, 'search']);
