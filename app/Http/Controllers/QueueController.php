<?php

namespace App\Http\Controllers;

use App\Jobs\UpdateCoursesCache;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class QueueController extends Controller
{
    public function updateCoursesJson(Request $request): JsonResponse
    {
        if ($request->header('X-TOKEN') !== env('WORKER_AUTH_TOKEN')) return response()->json(['status' => 'error', 'message' => 'Forbidden'], 403);

        UpdateCoursesCache::dispatch();

        return response()->json(['status' => 'ok', 'message' => 'Worker started']);
    }
}
