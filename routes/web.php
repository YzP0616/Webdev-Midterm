<?php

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


Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users/create', [UserController::class, 'addUser'])->name('add');
Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::put('/users/{id}/edit', [UserController::class, 'updateUser'])->name('users.update');
// Route::get('/users/all', [UserController::class, 'getAllUsers'])->name('user.list');
Route::get('/users', [UserController::class, 'index'])->name('user.list');
Route::delete('/users/{id}/delete', [UserController::class, 'deleteUser'])->name('users.delete');




Route::get('/blogusers', [BlogUserController::class, 'blogindex'])->name('blogusers');
Route::post('/blogusers', [BlogUserController::class, 'addBlogUser'])->name('blogusers.add');
Route::get('/blogs/create', [BlogUserController::class, 'createBlog'])->name('blogs.create');
Route::post('/blogs', [BlogUserController::class, 'storeBlog'])->name('blogs.store');
Route::get('/myblog', [BlogUserController::class, 'getAllBlogs'])->name('bloguser.list');

Route::fallback([CreateController::class, 'fallback']);

