<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

trait IpWhitelistTrait
{
    protected static array $whitelistedIps = [
        '3.228.165.58',
        // Add more IPs here
    ];

    public function isIpWhitelisted(string $ip): bool
    {
        $isWhitelisted = in_array($ip, static::$whitelistedIps);

        if ($isWhitelisted) {
            Log::info("Request from whitelisted IP: {$ip} (" . static::class . ')');
        }

        return $isWhitelisted;
    }
}