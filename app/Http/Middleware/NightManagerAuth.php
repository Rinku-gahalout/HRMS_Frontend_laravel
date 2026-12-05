<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NightManagerAuth
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $user = session('user');

        /*
        |--------------------------------------------------------------------------
        | NOT LOGGED IN
        |--------------------------------------------------------------------------
        */

        if (!$user || !session('token')) {

            return redirect()
                ->route('admin.login')
                ->with(
                    'error',
                    'Please login first.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | USER ROLE
        |--------------------------------------------------------------------------
        */

        $role = strtolower(
            $user['role'] ?? ''
        );

        /*
        |--------------------------------------------------------------------------
        | ONLY NIGHT MANAGER ALLOWED
        |--------------------------------------------------------------------------
        */

        if ($role !== 'night-manager') {

            /*
            |--------------------------------------------------------------------------
            | HR / ADMIN REDIRECT
            |--------------------------------------------------------------------------
            */

            if (in_array($role, ['admin', 'hr'])) {

                return redirect()
                    ->route('admin.dashboard')
                    ->with(
                        'error',
                        'Unauthorized access to Night Dashboard.'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | OTHER USERS
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route('admin.login')
                ->with(
                    'error',
                    'Unauthorized access.'
                );
        }

        return $next($request);
    }
}