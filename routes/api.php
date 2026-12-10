<?php

use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\BorrowRequestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('borrow-requests')->controller(BorrowRequestController::class)->group(function () {

    Route::get('/', 'index');
    Route::post('/', 'store');
    Route::get('/details/{borrowRequest}', 'show');
    Route::put('/{borrowRequest}/update', 'update');
    Route::put('/{borrowRequest}/cancel', 'cancel');
    //recive borrow request
    Route::put('/{borrowRequest}/receive', 'receive');
});



// books
Route::prefix('books')->controller(BookController::class)->group(function () {
    Route::post('/', 'store');
    Route::get('/', 'index');
    Route::get('/{book}', 'show');
    Route::put('/{book}/update', 'update');
    Route::delete('/{book}', 'destroy');
});
