<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/articles/search',[ArticleController::class, 'search']);

Route::apiResource('articles', ArticleController::class);

Route::apiResource('categories', CategoryController::class)->only([
    'index', 'store', 'show', 'destroy'
]);


Route::get('/ping', [ArticleController::class, 'ping']);

