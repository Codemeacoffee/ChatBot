<?php

use App\Http\Controllers\QueueController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WhatsAppWebhookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('webhook/whatsapp', [WhatsAppWebhookController::class, 'verify']);

Route::post('webhook/whatsapp', [WhatsAppWebhookController::class, 'receive']);

Route::post('updateCoursesJson', [QueueController::class, 'updateCoursesJson']);
