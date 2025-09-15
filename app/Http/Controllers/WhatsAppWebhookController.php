<?php

namespace App\Http\Controllers;

use App\Services\ChatBotService;
use App\Services\UsageService;
use App\Services\WhatsAppApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;

class WhatsAppWebhookController extends Controller
{

    protected ChatBotService $chatBotService;

    public function __construct(ChatBotService $chatBotService)
    {
        $this->chatBotService = $chatBotService;
    }

    public function verify(Request $request): Response
    {
        $verify_token = env('WHATSAPP_VERIFY_TOKEN');

        if ($request->get('hub_mode') === 'subscribe' && $request->get('hub_verify_token') === $verify_token) {
            return response($request->get('hub_challenge'), 200);
        }else{
            Log::warning('Webhook verification failed', ['received_token' => $request->get('hub_verify_token')]);
            return response('Invalid verify token', 403);
        }
    }

    public function receive(Request $request): Response
    {
        $data = $request->all();

        try {
            $message = $data['entry'][0]['changes'][0]['value']['messages'][0] ?? null;

            if (!$message) {
                Log::warning('No message found in payload.', ['data' => $data]);
                return response('No message found', 200);
            }

            $from = $message['from'] ?? null;
            $type = $message['type'] ?? null;

            if (!$from || !$type) {
                Log::warning('Missing from or type.', compact('from', 'type'));
                return response('Missing fields', 200);
            }

            if ($type !== 'text') {
                WhatsAppApiService::sendMessage($from, __('messages.handle_non_text_message'));
                return response('Non-text message handled', 200);
            }

            $text = $message['text']['body'] ?? null;

            if ($text) {
                if (UsageService::hasExceededLimit($from, 50000)) {
                    WhatsAppApiService::sendMessage($from, __('messages.daily_limit_reached'));
                    return response('Token limit reached', 200);
                }

                $reply = $this->chatBotService->handleIncomingMessage($from, $text);

                if ($reply) WhatsAppApiService::sendMessage($from, $reply);
            }
        } catch (\Exception $e) {
            Log::error('Error parsing WhatsApp message', [
                'error' => $e->getMessage(),
                'data' => $data
            ]);
        }

        return response('Message successfully handled', 200);
    }

}
