<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;

Route::get('/', [ItemController::class, 'index']);
Route::resource('items', ItemController::class);
Route::resource('categories', CategoryController::class);
Route::view('/help', 'help');
