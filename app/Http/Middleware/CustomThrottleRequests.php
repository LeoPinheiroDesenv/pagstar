<?php

namespace App\Http\Middleware;

use App\Traits\IpWhitelistTrait;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Closure;

class CustomThrottleRequests extends ThrottleRequests
{
    use IpWhitelistTrait;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  int|string  $maxAttempts
     * @param  float|int  $decayMinutes
     * @param  string  $prefix
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle($request, Closure $next, $maxAttempts = 60, $decayMinutes = 1, $prefix = '')
    {
        // Skip throttling for whitelisted IPs
         if ($this->isIpWhitelisted($request->ip())) {
            return $next($request);
        }

        // Default Laravel throttling
        return parent::handle($request, $next, $maxAttempts, $decayMinutes, $prefix);
    }
}