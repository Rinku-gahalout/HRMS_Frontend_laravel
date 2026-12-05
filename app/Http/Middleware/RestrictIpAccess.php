<?php
// app/Http/Middleware/RestrictIpAccess.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RestrictIpAccess
{
    /**
     * Allowed IPs (IPv4/IPv6). Add more as needed.
     */
    protected array $allowedIps = [
        '43.225.192.83',
    ];

    public function handle(Request $request, Closure $next)
    {
        $ip = $request->ip();

        if (!in_array($ip, $this->allowedIps, true)) {
            abort(403, 'Access denied from your IP address: ' . $ip);
        }

        return $next($request);
    }
}