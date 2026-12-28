<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MyPostController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::get('/my-posts', [MyPostController::class, 'index'])->name('my.posts');
    Route::get('/posts/create', [MyPostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [MyPostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [MyPostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [MyPostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [MyPostController::class, 'destroy'])->name('posts.destroy');
});

Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');
