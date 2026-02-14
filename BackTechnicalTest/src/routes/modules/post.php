<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Post\Controllers\PostController;

Route::post('', [PostController::class, 'create']);
Route::get('', [PostController::class, 'getAll']);
Route::get('{id}', [PostController::class, 'findOne']);
Route::put('{id}', [PostController::class, 'update']);
Route::put('status/{id}', [PostController::class, 'updateStatus']);
Route::delete('{id}', [PostController::class, 'delete']);
