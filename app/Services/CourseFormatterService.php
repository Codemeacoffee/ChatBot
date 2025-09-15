<?php

namespace App\Services;

class CourseFormatterService
{
    public static function formatCoursesList(array $courses): string
    {
        $lines = [];

        foreach ($courses as $course) {
            $lines[] = "- ".
                __('course_formatter.name') . ": {$course['name']} | ".
                __('course_formatter.topic') . ": {$course['topic']} | ".
                __('course_formatter.objective') . ": {$course['objective']} | ".
                __('course_formatter.job_opportunities') . ": {$course['job_opportunities']} | ".
                __('course_formatter.requirements') . ": {$course['requirements']} | ".
                __('course_formatter.professional_family') . ": {$course['professional_family']} | ".
                __('course_formatter.modality') . ": {$course['modality']} | ".
                __('course_formatter.employment_status') . ": {$course['employment_status']} | ".
                __('course_formatter.location') . ": {$course['location']} | ".
                __('course_formatter.center') . ": {$course['center']} | ".
                __('course_formatter.start_date') . ": {$course['start_date']} | ".
                __('course_formatter.end_date') . ": {$course['end_date']} | ".
                __('course_formatter.duration') . ": {$course['duration']} | ".
                __('course_formatter.schedule') . ": {$course['schedule_days']} {$course['schedule_hours']} | ".
                __('course_formatter.internship_hours') . ": {$course['internship_hours']}";
        }

        return implode("\n", $lines);
    }
}
