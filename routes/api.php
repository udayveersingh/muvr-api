<?php
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\StatController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HomeController;

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{slug}/services', [CategoryController::class, 'services']);
Route::get('/categories-with-services', [CategoryController::class, 'withServices']);
Route::get('/trust-stats', [StatController::class, 'index']);

Route::get('/home-page', [HomeController::class, 'index']);