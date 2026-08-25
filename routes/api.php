<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Task API Routes, secara otomatis mendaftarkan 5 route sesuai dengan 5 method di controller
Route::apiResource('tasks', TaskController::class);