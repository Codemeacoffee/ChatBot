<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class JsonFileLoaderService
{
    public static function loadAndValidate(string $path, string $name): ?array
    {
        $cacheKey = "parsed_json_" . md5($path);

        return Cache::remember($cacheKey, now()->addDay(), function () use ($path, $name) {
            if (!file_exists($path)) {
                Log::error('[' . __METHOD__ . "] {$name} JSON not found at: {$path}");
                return null;
            }

            $data = json_decode(file_get_contents($path), true);

            if (empty($data) || !is_array($data)) {
                Log::error('[' . __METHOD__ . "] Invalid or empty {$name} JSON.");
                return null;
            }

            return $data;
        });
    }
}
