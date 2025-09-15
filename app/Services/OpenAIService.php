<?php

namespace App\Services;

use App\Models\ChatMessage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;

class OpenAIService
{

    public static function sendMessage(array $messageHistory, string $wa_id, string $model = 'gpt-4o-mini'): ?string
    {
        try {
            $result = OpenAI::chat()->create([
                'model' => $model,
                'messages' => $messageHistory
            ]);

            $reply = $result->choices[0]->message->content;

            $inputTokens = array_sum(array_map(
                fn($msg) => self::estimateTokenCount($msg['content']),
                $messageHistory
            ));

            $replyTokens = self::estimateTokenCount($reply);

            $totalTokens = $inputTokens + $replyTokens;

            UsageService::addTokens($wa_id, $totalTokens);

            return $reply;
        } catch (\Throwable $e) {
            Log::error('['.__METHOD__.']: '.$e->getMessage());
            return null;
        }
    }

    public static function addToMessageHistory(array $messageHistory, string $message, string $role, int $wa_id = null): ?array
    {
        if($role != 'user' && $role != 'assistant') return null;

        if($wa_id) ChatMessage::create(['wa_id' => $wa_id, 'role' => $role, 'content' => $message]);

        $messageHistory[] = ['role' => $role, 'content' => $message];

        return $messageHistory;
    }

    public static function buildMessageHistory(Collection $collection, string $baseContext): array
    {
        return $collection
            ->map(fn($item) => [
                'role' => $item->role,
                'content' => $item->content,
            ])
            ->prepend([
                'role' => 'system',
                'content' => $baseContext,
            ])
            ->values()
            ->toArray();
    }

    public static function estimateTokenCount(string $text): int
    {
        return (int) ceil(strlen($text) / 4);
    }
}
