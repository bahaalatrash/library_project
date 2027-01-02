<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $message = $request->input('message');

        if (!$message) {
            return response()->json(['ok' => true]);
        }


        $chatId = $message['chat']['id'] ?? null;
        $text = $message['text'] ?? null;

        Log::info('Telegram message received', [
            'chat_id' => $chatId,
            'text' => $text
        ]);
        return response()->json(['ok' => true]);
    }
}
