<?php

namespace Xgrz\InPost\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IpAddressRestrictionMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (app()->environment('local')) {
            return $next($request);
        }

        $allowedSubnet = config('inpost.webhook_ip_restriction', '127.0.0.0/24');
        $ip = $request->header('CF-Connecting-IP') ?? $request->ip();

        if (! $this->ipInSubnet($ip, $allowedSubnet)) {
            abort(404);
        }

        return $next($request);
    }


    private function ipInSubnet(?string $ip, string $subnet): bool
    {
        $parts = explode('/', $subnet);
        if (count($parts) !== 2 || ! ctype_digit($parts[1]) || (int) $parts[1] > 32 || $ip === null) {
            return false;
        }

        $ipLong = ip2long($ip);
        $subnetLong = ip2long($parts[0]);
        if ($ipLong === false || $subnetLong === false) {
            return false;
        }
        $mask = ~((1 << (32 - (int) $parts[1])) - 1);

        return ($ipLong & $mask) === ($subnetLong & $mask);
    }
}
