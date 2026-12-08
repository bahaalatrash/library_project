<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\BorrowRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';



Route::prefix('borrow-requests')->controller(BorrowRequestController::class)->group(function(){



Route::get('/','index');
Route::get('/details','show');
Route::get('/{id}','borrowrequest');
Route::post('{status}/filter','filter');
Route::put('/{id}/status','updateStatus');
Route::put('/item/{id}/return','returnItem');

});
