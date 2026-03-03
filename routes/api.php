<?php

use App\Http\Controllers\BookApiController;
use App\Http\Controllers\BookRestController;
use App\Http\Controllers\BookRpcController;
use App\Http\Controllers\BookSacController;
use App\Http\Controllers\TimeRestApiController;
use App\Http\Controllers\TimeRpcController;
use Illuminate\Support\Facades\Route;

Route::post('/rpc/books/{id}/borrow', [BookRpcController::class, 'borrowBook']);
Route::post('/rpc/books/{id}/return', [BookRpcController::class, 'returnBook']);

Route::get('/sac/books/{id}', BookSacController::class);

// Route::prefix('rest')->group(function () {
//    Route::resource('books', BookRestController::class); //prepisat 7 metod get, post etc
//});

Route::prefix('rest')->group(function () {
    Route::get('/books', [BookRestController::class, 'index']);
    Route::get('/books/create', [BookRestController::class, 'create']);
    Route::post('/books', [BookRestController::class, 'store']);
    Route::get('/books/{book}', [BookRestController::class, 'show']);
    Route::get('/books/{book}/edit', [BookRestController::class, 'edit']);
    Route::put('/books/{book}', [BookRestController::class, 'update']);
    //Route::patch('/books/{book}', [BookRestController::class, 'update']);
    Route::delete('/books/{book}', [BookRestController::class, 'destroy']);
});

//Route::prefix('restapi')->group(function () {
//    Route::apiresource('books', BookApiController::class); //5 prepisat, store update etc
//});

Route::prefix('restapi')->group(function () {
    Route::get('/books', [BookApiController::class, 'index']);
    Route::post('/books', [BookApiController::class, 'store']);
    Route::get('/books/{book}', [BookApiController::class, 'show']);
    Route::put('/books/{book}', [BookApiController::class, 'update']);
    //Route::patch('/books/{book}', [BookApiController::class, 'update']);
    Route::delete('/books/{book}', [BookApiController::class, 'destroy']);
});

Route::prefix('restapi')->group(function () {
    Route::get('/time', [TimeRestApiController::class, 'index']);
});

Route::get('/rpc/time/current', [TimeRpcController::class, 'getTime']);
