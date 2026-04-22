<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/posts');

Route::view('/api-study', 'api-study')->name('api-study');

Route::resource('posts', PostController::class);
