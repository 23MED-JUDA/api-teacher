<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

use App\Http\Controllers\Api\TeacherController;
Route::post('/teachers', [TeacherController::class, 'store']);


use App\Http\Controllers\Api\ProductController;
Route::get('/products', [ProductController::class, 'index']);