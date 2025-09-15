<?php

namespace App\Jobs;

use App\Services\SharepointService;
use App\Services\ExcelParserService;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UpdateCoursesCache implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        try {
            $courseExcel = SharepointService::downloadFileToStorage(
                "/comun/Documentos Compartidos/02 CURSOS WEB/",
                "Cursos Web.xlsx",
                "courses.xlsx"
            );

            $jsonPath = ExcelParserService::excelToJson($courseExcel, 'parsedCourses.json');

            if ($jsonPath){
                Cache::flush();
                Cache::put('parsed_course_excel', $jsonPath, now()->addDay());
            } else Log::error('[JOB] UpdateCoursesCache: ExcelParserService returned null.');
        } catch (\Throwable $e) {
            Log::error('[JOB] UpdateCoursesCache: ' . $e->getMessage());
        }
    }
}
