<?php

namespace App\Services;

use App\Models\ChatMessage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ChatBotService
{
    public function handleIncomingMessage(int $wa_id, string $userMessage): ?string
    {
        $userMessage = trim($userMessage);
        if ($userMessage === '') {
            Log::warning('[' . __METHOD__ . '] Empty user message received.');
            return null;
        }

        if (mb_strlen($userMessage) > 1000) {
            Log::warning('[' . __METHOD__ . '] User message too long.');
            return null;
        }

        $jsonPath = Cache::get('parsed_course_excel');
        if (!$jsonPath) {
            Log::error('[' . __METHOD__ . '] Required Cache variable "parsed_course_excel" was not set.');
            return null;
        }

        $courses = JsonFileLoaderService::loadAndValidate($jsonPath, 'Courses');
        if (!$courses) return null;

        $messageHistory = ChatMessage::where('wa_id', $wa_id)
            ->orderByDesc('created_at')
            ->take(10)
            ->get()
            ->reverse();

        $context = CourseRetrievalService::findRelevantCourses($userMessage, $courses, 5);

        $prompt = __('course_formatter.system_prompt'). "\n" .CourseFormatterService::formatCoursesList($context);

        $parsedMessageHistory = OpenAIService::buildMessageHistory($messageHistory, $prompt);

        $parsedMessageHistory = OpenAIService::addToMessageHistory($parsedMessageHistory, $userMessage, 'user', $wa_id);

        $response = OpenAIService::sendMessage($parsedMessageHistory, $wa_id);

        OpenAIService::addToMessageHistory($parsedMessageHistory, $response, 'assistant', $wa_id);

        return $response;
    }
}
