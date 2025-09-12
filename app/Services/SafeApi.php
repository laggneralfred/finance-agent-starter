<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;

class SafeApi
{
    /**
     * Run a risky API call safely.
     *
     * @param  \Closure $callback
     * @param  mixed    $fallback
     * @param  string   $label
     * @return mixed
     */
    public static function call(\Closure $callback, $fallback = null, string $label = 'API')
    {
        try {
            return $callback();
        } catch (\Throwable $e) {
            Log::warning("{$label} call failed: " . $e->getMessage());
            return $fallback;
        }
    }
}
