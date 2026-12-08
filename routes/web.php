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


// testing

Route::get('/edit',function (){

$categories = [
    ['id' => 1, 'name' => 'Fiction'],
    ['id' => 2, 'name' => 'Non-fiction'],
    ['id' => 3, 'name' => 'Science'],
    ['id' => 4, 'name' => 'History'],
];
    $book= [
        ['id' => 1, 'title' => 'Fiction','author' => 'History','category_id' => 1, 'quantity' => 10,'imagepath' => 'images/book1.jpg'],
        // ['id' => 2, 'title' => 'Non-fiction','author' => 'Science','category_id' => 2, 'quantity' => 5],
        // ['id' => 3, 'title' => 'Science','author' => 'Math','category_id' => 3, 'quantity' => 8],
        // ['id' => 4, 'title' => 'History','author' => 'Geography','category_id' => 4, 'quantity' => 12],
    ];

    return view('books.edit', compact('book', 'categories'));
});
Route::post('/',function(){})->name('books.update');
