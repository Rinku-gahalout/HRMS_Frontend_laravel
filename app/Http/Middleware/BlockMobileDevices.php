<?php
// app/Http/Middleware/BlockMobileDevices.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Jenssegers\Agent\Agent;

class BlockMobileDevices
{
    public function handle(Request $request, Closure $next)
    {
        $agent = new Agent();

        if ($agent->isMobile() || $agent->isTablet()) {
            abort(403, 'Access from mobile or tablet devices is not allowed.');
        }

        return $next($request);
    }
}