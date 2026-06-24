<?php

use App\Http\Controllers\API\ChefController;
use App\Http\Controllers\API\FoodController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('/foods' , FoodController::class);

Route::apiResource('/foodchefs' , ChefController::class);