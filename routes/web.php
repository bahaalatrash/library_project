<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\BookController;
use App\Http\Controllers\Web\BorrowRequestController;
use App\Http\Controllers\Web\NotificationsController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';



Route::prefix('borrow-requests')->controller(BorrowRequestController::class)->group(function () {




    Route::get('/', 'index')->name('borrow-requests.index'); // tested
    Route::get('/show/{borrowRequest}', 'show')->name('borrow-requests.show'); //tested
    // Route::get('/{id}','borrowrequest');
    Route::get('filter/{status}', 'filter')->name('borrow-requests.filter');
    Route::put('/{borrowRequest}/status/{status}', 'updateStatus')->name('borrow-requests.updateStatus');
    Route::put('/{borrowRequest}/payment-status/{paymentStatus}', 'updatePaymentStatus')->name('borrow-requests.updatePaymentStatus');
    // Route::put('/item/{id}/return','returnItem');

});


// testing

Route::prefix('books')->controller(BookController::class)->group(function () {

    Route::get('/', 'index')->name('books.index');
    Route::get('/create', 'create')->name('books.create');
    Route::post('/', 'store')->name('books.store');
    Route::get('/show/{book}', 'show')->name('books.show');
    Route::get('/{book}/edit', 'edit')->name('books.edit');
    Route::put('/{book}', 'update')->name('books.update');
    Route::delete('/{book}', 'destroy')->name('books.destroy');
});







// Route::get('/books/create', [BookController::class, 'create'])->name('books.create');

// Route::post('/books', [BookController::class, 'store'])->name('books.store');

// Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

// Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');

// Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');

// Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');





////// notifications
Route::prefix('notifications')
    ->controller(NotificationsController::class)
    ->group(function () {

        Route::get('/', 'index')->name('notifications.index');
        Route::get('/unread', 'unread')->name('notifications.unread');

        Route::patch('/{notificationId}/read', 'markAsRead')
            ->name('notifications.read');

        Route::patch('/read-all', 'markAllAsRead')
            ->name('notifications.read-all');

    });



    Route::prefix('users')->controller(UserController::class)->group(function () {
        Route::get('/', 'index')->name('users.index');
        Route::get('/show/{user}', 'show')->name('users.show');
    });


///reports
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::post('/reports/borrowed-books', [ReportController::class, 'borrowedBooksReport'])->name('reports.borrowedBooks');
