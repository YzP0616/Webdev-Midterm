<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogUserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Users Management (Member 1)
Route::get('/users', [UserController::class, 'index'])->name('user.list');
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users', [UserController::class, 'addUser'])->name('users.store');
Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::match(['put', 'patch'], '/users/{id}', [UserController::class, 'updateUser'])->name('users.update');
Route::delete('/users/{id}', [UserController::class, 'deleteUser'])->name('users.delete');

// Blog Authors (blogusers)
Route::get('/blogusers', [BlogUserController::class, 'blogindex'])->name('blogusers');
Route::post('/blogusers', [BlogUserController::class, 'addBlogUser'])->name('blogusers.add');

// Blogs Management (Member 2 + Member 3 Details)
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/create', [BlogController::class, 'create'])->name('blogs.create');
Route::post('/blogs', [BlogController::class, 'store'])->name('blogs.store');
Route::get('/blogs/{id}', [BlogController::class, 'show'])->name('blogs.show');
Route::get('/blogs/{id}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
Route::match(['put', 'patch'], '/blogs/{id}', [BlogController::class, 'update'])->name('blogs.update');
Route::delete('/blogs/{id}', [BlogController::class, 'destroy'])->name('blogs.delete');
Route::get('/myblog', [BlogController::class, 'index'])->name('bloguser.list');

// Comments (Member 3)
Route::post('/blogs/{id}/comments', [CommentController::class, 'store'])->name('comments.store');
Route::delete('/comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy');

// Trash (Member 3)
Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
Route::patch('/trash/users/{id}/restore', [TrashController::class, 'restoreUser'])->name('trash.users.restore');
Route::patch('/trash/blogs/{id}/restore', [TrashController::class, 'restoreBlog'])->name('trash.blogs.restore');
Route::delete('/trash/users/{id}', [TrashController::class, 'forceDeleteUser'])->name('trash.users.destroy');
Route::delete('/trash/blogs/{id}', [TrashController::class, 'forceDeleteBlog'])->name('trash.blogs.destroy');
