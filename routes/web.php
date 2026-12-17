<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CreateController;
use App\Http\Controllers\ComputeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BlogUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sample', function () {
    return view('home');
})->name('home');

Route::get('/assignment-1', function () {
    return view('assignment-1');
});

Route::get('/create', [CreateController::class, 'index']);

Route::prefix('user')->group(function () {

    Route::get('/{id}', [CreateController::class, 'user']);

    Route::get('/modify/{id}', [CreateController::class, 'userEdit'])
        ->name('userEdit');

});

Route::get('/dashboard', [CreateController::class, 'dashboard']);

Route::get('/calculate', [ComputeController::class, 'index']);

Route::post('/calculate', [ComputeController::class, 'compute'])
    ->name('calculate.submit');

Route::get('/try', [UserController::class, 'addUsers']);

Route::post('/users/add', [UserController::class, 'addUser'])->name('add');
Route::get('/users/all', [UserController::class, 'getAllUsers'])->name('user.list');
Route::get('/users', [UserController::class, 'index']);

Route::get('/blogusers', [BlogUserController::class, 'blogindex'])->name('blogusers');
Route::post('/blogusers', [BlogUserController::class, 'addBlogUser'])->name('blogusers.add');

//Route::get('/blogs/create', [BlogUserController::class, 'createBlog'])->name('blogs.create');
//Route::post('/blogs', [BlogUserController::class, 'storeBlog'])->name('blogs.store');

//Route::get('/myblog', [BlogUserController::class, 'getAllBlogs'])->name('bloguser.list');


Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/create', [BlogController::class, 'create'])->name('blogs.create');

Route::post('/blogs', [BlogController::class, 'store'])->name('blogs.store');

Route::get('/myblog', [BlogController::class, 'index'])->name('bloguser.list');

Route::get('/blogs/{id}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
Route::post('/blogs/{id}/update', [BlogController::class, 'update'])->name('blogs.update');
Route::post('/blogs/{id}/delete', [BlogController::class, 'destroy'])->name('blogs.delete');

Route::fallback([CreateController::class, 'fallback']);

