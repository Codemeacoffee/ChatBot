<?php

// app/Console/Commands/RefreshMetaToken.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class RefreshMetaToken extends Command
{
    protected $signature = 'meta:refresh-token';
    protected $description = 'Renueva el token de Meta y lo guarda en el archivo .env';

    public function handle(): void
    {
        $appId = env('META_APP_ID');
        $appSecret = env('META_APP_SECRET');
        $previousToken = env('META_ACCESS_TOKEN');

        $this->info("Renovando token de Meta...");

        $response = Http::get('https://graph.facebook.com/' . env('META_GRAPH_VERSION') . '/oauth/access_token', [
            'grant_type' => 'fb_exchange_token',
            'client_id' => $appId,
            'client_secret' => $appSecret,
            'fb_exchange_token' => $previousToken,
        ]);

        if (!$response->successful()) {
            $this->error('Error al renovar token: ' . $response->body());
            Log::error('Error al renovar token de Meta: ' . $response->body());
            return;
        }

        $newToken = $response->json('access_token');

        $this->updateEnvToken($newToken);
        $this->info('✅ Token renovado correctamente.');
    }

    private function updateEnvToken(string $value): void
    {
        $envPath = base_path('.env');

        if (!File::exists($envPath)) {
            $this->error('.env no encontrado.');
            return;
        }

        $escapedValue = '"' . addslashes($value) . '"';

        if (str_contains(File::get($envPath), 'META_ACCESS_TOKEN' . '=')) {
            $envContent = preg_replace(
                "/^META_ACCESS_TOKEN=.*$/m",
                "META_ACCESS_TOKEN={$escapedValue}",
                File::get($envPath)
            );
        } else $envContent = File::get($envPath) . PHP_EOL . "META_ACCESS_TOKEN={$escapedValue}";

        File::put($envPath, $envContent);

        if (app()->configurationIsCached()) $this->callSilent('config:clear');
    }
}

