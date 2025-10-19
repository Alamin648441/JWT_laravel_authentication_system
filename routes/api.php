<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use PHPUnit\Framework\Attributes\PostCondition;

Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);


Route::put('/user/{id}', [UserController::class, 'update']);


Route::middleware('jwt.verify')->group(function () {
    Route::put('/user/{id}', [UserController::class, 'update']);
    Route::get('/me', [UserController::class, 'me']);
});



Route::middleware('jwt.verify')->group(function () {
    Route::post('/post/create', [PostController::class, 'store'])->name('store');
    Route::get('/post/{id}', [PostController::class, 'show'])->name('show');
    Route::delete('post/delete/{id}', [PostController::class, 'destroy'])->name('delete');
});
