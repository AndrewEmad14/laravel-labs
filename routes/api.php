<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/posts', [PostController::class ,'index']);
Route::get('/posts/{post}', [PostController::class ,'show']);
Route::post('/posts', [PostController::class ,'store'])->middleware("auth:sanctum");


// Route::apiResource('posts', PostController::class);


Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);


Route::post('logout', [AuthController::class, 'logout'])->middleware("auth:sanctum");