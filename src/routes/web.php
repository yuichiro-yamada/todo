<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\CategoryController;

    Route::GET('/',[TodoController::class,'index']);
    Route::POST('/todos',[TodoController::class,'store']);
    Route::PATCH('/todos/update',[TodoController::class,'update']);
    Route::DELETE('/todos/delete',[TodoController::class,'destroy']);
    Route::GET('/categories',[CategoryController::class,'index']);
    Route::POST('/categories',[CategoryController::class,'store']);
    Route::PATCH('/categories/update',[CategoryController::class,'update']);
    Route::DELETE('/categories/delete',[CategoryController::class,'destroy']);
    Route::GET('/todos/search',[TodoController::class,'search']);