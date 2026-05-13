<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('posts')->group(function () {
        Route::get('/', [PostController::class, 'index'])->name('posts.index');
        Route::get('/{id}',[PostController::class,'show'])->whereNumber('id');
        Route::get('/create',[PostController::class,'create']);
        Route::post('/', [PostController::class, 'store'])->name('posts.store');
        Route::get('/{id}/edit',[PostController::class,'edit'])->whereNumber('id');
        Route::put('/{id}', [PostController::class, 'update'])->name('posts.update')->whereNumber('id');
        Route::delete('/{id}',[PostController::class,'destroy'])->name('posts.destroy')->whereNumber('id');

});