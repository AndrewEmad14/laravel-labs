<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('posts')->group(function () {
    
    Route::get('/', [PostController::class, 'index'])->name('posts.index');
    Route::get('/create', [PostController::class, 'create'])->name('posts.create');

 
    Route::post('/', [PostController::class, 'store'])->name('posts.store');

    Route::get('/{id}', [PostController::class, 'show'])->whereNumber('id')->name('posts.show');
    Route::get('/{id}/edit', [PostController::class, 'edit'])->whereNumber('id')->name('posts.edit');

    Route::put('/restore', [PostController::class, 'restore'])->name('posts.restore');
    Route::put('/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

});