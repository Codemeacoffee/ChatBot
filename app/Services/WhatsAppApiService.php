<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppApiService
{
    public static function sendMessage(string $to, string $text): void
    {
        try {
            $response = Http::withToken(env('META_ACCESS_TOKEN'))->post(
                "https://graph.facebook.com/".env('META_GRAPH_VERSION')."/".env('META_WABA_PHONE_NUMBER_ID')."/messages",
                [
                    'messaging_product' => 'whatsapp',
                    'to' => $to,
                    'type' => 'text',
                    'text' => [
                        'body' => $text
                    ]
                ]
            );

            Log::info('WhatsApp message sent', [
                'to' => $to,
                'response' => $response->json(),
            ]);
        } catch (\Throwable $e) {
            Log::error('['.__METHOD__.']: '.$e->getMessage());
        }
    }
}
