<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\Controllers\UserController;

Route::post('', [UserController::class, 'create']);
Route::get('', [UserController::class, 'getAll']);
Route::get('list', [UserController::class, 'getList']);
Route::get('{id}', [UserController::class, 'findOne']);
Route::put('{id}', [UserController::class, 'update']);
Route::delete('{id}', [UserController::class, 'delete']);
