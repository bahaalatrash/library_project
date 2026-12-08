<?php

use App\Http\Controllers\Api\BorrowRequestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('borrow-requests')->controller(BorrowRequestController::class)->group(function(){



Route::get('/','index');
Route::post('/','store');
Route::get('/{id}','borrowrequest');
Route::post('/{id}/cancel');
Route::post('/{id}/receive');
Route::put('/{id}/update','update');
Route::get('/details','show');

});
