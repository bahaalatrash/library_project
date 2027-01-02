<?php

use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\BorrowRequestController;
use App\Http\Controllers\Api\NotificationsController;
use App\Http\Controllers\Api\TelegramTestController;
use App\Http\Controllers\Api\TelegramWebhookController;
use App\Http\Controllers\FcmController;
use App\Models\DeviceToken;
use App\Models\User;
use App\Notifications\testNotify;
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


/// database notifications
Route::prefix('notifications')
    ->controller(NotificationsController::class)
    ->group(function () {

        Route::get('/', 'index');
        Route::get('/unread', 'unread');
        Route::get('/unread-count', 'unreadCount');

        Route::patch('/{notificationId}/read', 'markAsRead');
        Route::patch('/read-all', 'markAllAsRead');
    });


////otp

Route::get('/telegram', [TelegramTestController::class, 'send']);
Route::post('/telegram/webhook', [TelegramWebhookController::class, 'handle']);



///notify for test
Route::get('/notify', function () {
    $user = User::find(1);
    $user->notify(new testNotify('bahaa was here :)'));
});
///for testing and test success 
Route::post('/test-notification', function (FcmController $fcm) {

    $tokens = DeviceToken::whereHas('user', function ($query) {
        $query->where('role', 'admin');
    })->pluck('fcm_token')->toArray();

    if (empty($tokens)) {
        return response()->json([
            'message' => 'No admin devices found'
        ], 404);
    }

    $fcm->sendToMany(
        $tokens,
        'Test Notification',
        'Hello Admin! Your FCM is working.'
    );

    return response()->json([
        'message' => 'Notification sent',
        'devices_count' => count($tokens)
    ]);
});
