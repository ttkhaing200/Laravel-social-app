<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ShareController;


use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;


    Route::get('/home', [PostController::class, 'index'])->name('posts.index');
Route::middleware('auth')->group(function () {
    Route::get('/newpost', [PostController::class, 'show'])->name('posts.show');
Route::post('/store', [PostController::class, 'store'])->name('posts.store');

    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');

Route::delete('/posts/{post}/destroy', [PostController::class, 'destroy'])->name('posts.destroy');

Route::put('/posts/{post}/update', [postController::class,'update'])->name('posts.update');
Route::get('/posts/{post}/share', [ShareController::class, 'shareForm'])->name('posts.share.form');
    Route::post('/posts/{post}/share', [ShareController::class, 'share'])->name('posts.share');
    Route::delete('/shares/{share}', [ShareController::class, 'destroy'])->name('shares.destroy');
Route::post('posts/{post}/like', [LikeController::class,'islike'])->name('posts.like');


Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
Route::delete('/comments/{comment}/comments', [CommentController::class, 'destroy'])->name('comments.delete');


});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__.'/auth.php';
