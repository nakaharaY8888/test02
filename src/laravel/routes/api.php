<?php

use App\Http\Controllers\Api\PostApiController;
use Illuminate\Support\Facades\Route;

Route::get('/posts', [PostApiController::class, 'index'])->name('api.posts.index');
Route::post('/posts', [PostApiController::class, 'store'])->name('api.posts.store');
