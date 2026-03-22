<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RelatorioController;

Route::apiResource('users', UserController::class);
Route::apiResource('products', ProductController::class);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/users/{id}/products', [ProductController::class, 'productsByUser']);
Route::get('/relatorio-sql', [RelatorioController::class, 'index']);