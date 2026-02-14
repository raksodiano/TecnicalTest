<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Categories\Controllers\CategoriesController;

Route::post('', [CategoriesController::class, 'create']);
Route::get('', [CategoriesController::class, 'getAll']);
Route::get('one/{id}', [CategoriesController::class, 'findOne']);
Route::get('list', [CategoriesController::class, 'getList']);
Route::put('{id}', [CategoriesController::class, 'update']);
Route::put('status/{id}', [CategoriesController::class, 'updateStatus']);
Route::delete('{id}', [CategoriesController::class, 'delete']);
