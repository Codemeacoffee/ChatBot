<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Office365\Runtime\Auth\ClientCredential;
use Office365\SharePoint\ClientContext;
use Office365\SharePoint\File;

class SharepointService
{

    public static function downloadFileToStorage($sharepointSiteUrl, $sharepointFileName, $storageFileName): ?string
    {
        $storagePath = Storage::path($storageFileName);

        $credentials = new ClientCredential(env('SHAREPOINT_ID'), env('SHAREPOINT_SECRET'));
        $client = (new ClientContext(env("SHAREPOINT_BASE_PATH")))->withCredentials($credentials);

        try{
            $sharepointFile = File::openBinary($client, $sharepointSiteUrl.$sharepointFileName);
            file_put_contents($storagePath, $sharepointFile);
            return $storagePath;
        }catch (\Throwable $e){
            Log::error('['.__METHOD__.']: '.$e->getMessage());
            return null;
        }
    }
}
