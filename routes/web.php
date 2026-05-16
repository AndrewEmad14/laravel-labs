<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Route::prefix('posts')->group(function () {

//     // ── Static routes  ──────────────────────────────
//     Route::get('/', [PostController::class, 'index'])->name('posts.index');
//     Route::get('/create', [PostController::class, 'create'])->middleware(['auth', 'verified'])->name('posts.create');
//     Route::get('/trash', [PostController::class, 'trash'])->middleware(['auth', 'verified'])->name('posts.trash');
//     Route::post('/', [PostController::class, 'store'])->middleware(['auth', 'verified'])->name('posts.store');
//     Route::put('/restoreAll', [PostController::class, 'restoreAll'])->middleware(['auth', 'verified'])->name('posts.restoreAll');

//     // ── Dynamic {post} routes  ──────────────────────
//     Route::get('/{post}', [PostController::class, 'show'])->name('posts.show');
//     Route::get('/{post}/edit', [PostController::class, 'edit'])->middleware(['auth', 'verified'])->name('posts.edit');
//     Route::post('/{post}/like-post', [PostController::class, 'likePost'])->middleware(['auth', 'verified'])->name('posts.likepost');
//     Route::post('/{post}/like/{comment}', [PostController::class, 'likeComment'])->middleware(['auth', 'verified'])->name('posts.likecomment');
//     Route::post('/{post}/comments', [PostController::class, 'addComment'])->middleware(['auth', 'verified'])->name('posts.comments.store');
//     Route::put('/{post}', [PostController::class, 'update'])->middleware(['auth', 'verified'])->name('posts.update');
//     Route::put('/{post}/restore', [PostController::class, 'restore'])->middleware(['auth', 'verified'])->withTrashed()->name('posts.restore');
//     Route::delete('/{post}', [PostController::class, 'destroy'])->middleware(['auth', 'verified'])->name('posts.destroy');
// });


// Route::get('/', function () {
//     return redirect()->route('posts.index');
// });



// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';