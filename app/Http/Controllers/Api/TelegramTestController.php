<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TelegramService;
use Illuminate\Http\Request;

class TelegramTestController extends Controller
{
       public function send(TelegramService $telegramService)
    {
        $telegramService->sendMessage(
            '1121838387',
            'bahaa was here :)'
        );

        return response()->json([
            'message' => 'Telegram message sent successfully'
        ]);
    }
}
