<?php

namespace App\Services;

use App\Models\Usage;
use Illuminate\Support\Carbon;

class UsageService
{
    public static function addTokens(string $wa_id, int $tokensToAdd): void
    {
        $usage = Usage::where('wa_id', $wa_id)->first();

        if (!$usage) {
            $usage = new Usage([
                'wa_id' => $wa_id,
                'tokens_consumed' => $tokensToAdd,
                'renew_date' => now()->addDay(),
            ]);
        } else {
            if (Carbon::parse($usage->renew_date)->isPast()) {
                $usage->tokens_consumed = $tokensToAdd;
                $usage->renew_date = now()->addDay();
            } else {
                $usage->tokens_consumed += $tokensToAdd;
            }
        }

        $usage->save();
    }

    public static function hasExceededLimit(string $wa_id, int $limit): bool
    {
        $usage = Usage::where('wa_id', $wa_id)->first();

        if (!$usage) return false;

        if (Carbon::parse($usage->renew_date)->isPast()) return false;

        return $usage->tokens_consumed >= $limit;
    }
}
