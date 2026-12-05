<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HrGuest
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->session()->get('user');

        if ($user) {
            return match ($user['role']) {
                'admin', 'hr', 'team-leader' => redirect()->route('admin.dashboard'),
                'night-manager' => redirect()->route('nightshift.dashboard'),
                default => redirect()->route('admin.login'),
            };
        }

        return $next($request);
    }
}
