<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\PostController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function () {
   Route::post('/logout', [AuthController::class, 'logout']);
   Route::get('/me', [AuthController::class, 'me']);
});


Route::middleware(['auth:sanctum'])->group(function () {
   Route::prefix('/admin')->group(function () {
      Route::get('/posts', [PostController::class, 'index']);
      Route::delete('/posts/{id}', [PostController::class, 'destroy']);
      Route::get('/stats', [PostController::class, 'stats']);
      Route::get('/export',[PostController::class, 'export']);
   });
});
