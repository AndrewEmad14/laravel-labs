<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('posts')->group(function () {
    
    Route::get('/', [PostController::class, 'index'])->name('posts.index');
    Route::get('/create', [PostController::class, 'create'])->name('posts.create');
    Route::get('/trash', [PostController::class, 'trash'])->name('posts.trash');
 
    Route::post('/', [PostController::class, 'store'])->name('posts.store');
    Route::put('/restoreAll', [PostController::class, 'restoreAll'])->name('posts.restoreAll');

    Route::get('/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::get('/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');

    Route::put('/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::put('/{post}/restore', [PostController::class, 'restore'])->withTrashed()->name('posts.restore');

    Route::delete('/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

});