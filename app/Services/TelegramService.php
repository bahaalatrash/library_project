<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TelegramService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function sendMessage(string $chatId, string $message)
    {
        $token = config('services.telegram.bot_token');

        return Http::post(
            "https://api.telegram.org/bot{$token}/sendMessage",
            [
                'chat_id' => $chatId,
                'text' => $message
            ]
        )->throw()->json();
    }
}
