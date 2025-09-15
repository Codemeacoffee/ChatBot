<?php

namespace App\Services;

use App\Imports\CourseImport;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ExcelParserService
{
    public static function excelToJson(string $excelUrl, string $jsonFileName): ?string
    {
        $sheets = Excel::toArray(new CourseImport, $excelUrl);

        if (empty($sheets) || empty($sheets[0])) {
            Log::warning('[' . __METHOD__ . '] Empty Excel file or sheet.');
            return null;
        }

        $rows = $sheets[0];
        array_shift($rows);

        $parsedCourses = [];

        $columns = [
            'name' => 0,
            'schedule_days' => 2,
            'schedule_hours' => 3,
            'duration' => 4,
            'start_date' => 5,
            'end_date' => 6,
            'topic' => 7,
            'job_opportunities' => 8,
            'objective' => 9,
            'requirements' => 10,
            'internship_hours' => 12,
            'professional_family' => 13,
            'modality' => 14,
            'employment_status' => 15,
            'center' => 16,
            'location' => 17,
            'training_type' => 18,
        ];

        $requiredFields = [
            'name', 'schedule_days', 'schedule_hours', 'duration',
            'start_date', 'end_date', 'topic', 'objective',
            'requirements', 'professional_family', 'modality',
            'employment_status', 'center', 'location', 'training_type',
        ];

        foreach ($rows as $row) {
            $course = self::extractCourse($row, $columns);

            if (!self::isValidCourse($course, $requiredFields)) continue;
            if (self::isExpired($course['end_date'])) continue;

            $textForEmbedding = implode(" ", [
                $course['name'],
                $course['topic'],
                $course['objective'],
                $course['job_opportunities'],
                $course['requirements'],
                $course['professional_family'],
            ]);

            $course['embedding'] = CourseRetrievalService::generateEmbedding($textForEmbedding);

            $parsedCourses[] = $course;
        }

        if (count($parsedCourses) > 0) {
            $storagePath = storage_path('app/'.$jsonFileName);
            file_put_contents($storagePath, json_encode($parsedCourses));

            return $storagePath;
        }

        Log::error('[' . __METHOD__ . '] No courses were successfully parsed');
        return null;
    }

    private static function extractCourse(array $row, array $columns): array
    {
        $course = [];
        foreach ($columns as $field => $index) {
            $course[$field] = trim($row[$index] ?? '');
        }
        return $course;
    }

    private static function isValidCourse(array $course, array $requiredFields): bool
    {
        foreach ($requiredFields as $field) {
            if (empty($course[$field])) {
                return false;
            }
        }
        return true;
    }

    private static function isExpired(string $excelDate): bool
    {
        try {
            $date = Date::excelToDateTimeObject((int)$excelDate);
            return $date->getTimestamp() < time();
        } catch (\Exception $e) {
            Log::warning('[' . __METHOD__ . '] ' . $e->getMessage());
            return true;
        }
    }
}
