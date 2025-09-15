<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class CourseRetrievalService
{
    protected static string $embeddingModel = 'text-embedding-3-small';

    public static function generateEmbedding(string $text): ?array
    {
        $result = OpenAI::embeddings()->create([
            'model' => self::$embeddingModel,
            'input' => $text,
        ]);

        return $result->embeddings[0]->embedding ?? null;
    }

    protected static function cosineSimilarity(array $a, array $b): float
    {
        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        for ($i = 0; $i < count($a); $i++) {
            $dot += $a[$i] * $b[$i];
            $normA += $a[$i] ** 2;
            $normB += $b[$i] ** 2;
        }

        return ($normA && $normB) ? $dot / (sqrt($normA) * sqrt($normB)) : 0.0;
    }

    public static function findRelevantCourses(string $userMessage, array $courses, int $topN = 10): array
    {
        $userEmbedding = self::generateEmbedding($userMessage);

        if (!$userEmbedding) return [];

        $scored = [];

        foreach ($courses as $course) {
            if (!isset($course['embedding'])) continue;

            $similarity = self::cosineSimilarity($userEmbedding, $course['embedding']);

            $scored[] = [
                'course' => $course,
                'similarity' => $similarity,
            ];
        }

        usort($scored, fn($a, $b) => $b['similarity'] <=> $a['similarity']);

        $topCourses = array_slice($scored, 0, $topN);

        $context = [];
        foreach ($topCourses as $item) {
            $course = $item['course'];
            $context[] = [
                'name' => $course['name'],
                'topic' => $course['topic'],
                'objective' => $course['objective'],
                'job_opportunities' => $course['job_opportunities'],
                'requirements' => $course['requirements'],
                'professional_family' => $course['professional_family'],
                'modality' => $course['modality'],
                'employment_status' => $course['employment_status'],
                'location' => $course['location'],
                'center' => $course['center'],
                'start_date' => $course['start_date'],
                'end_date' => $course['end_date'],
                'duration' => $course['duration'],
                'schedule_days' => $course['schedule_days'],
                'schedule_hours' => $course['schedule_hours'],
                'internship_hours' => $course['internship_hours'],
            ];
        }

        return $context;
    }
}
