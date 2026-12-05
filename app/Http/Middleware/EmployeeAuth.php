<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EmployeeAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        // ✅ Check if token exists in session
        if (!session()->has('token')) {
            return redirect()->route('login')->withErrors([
                'login' => 'Please login first'
            ]);
        }

        return $next($request);
    }
}
