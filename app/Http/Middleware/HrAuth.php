<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HrAuth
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
        | ONLY ADMIN / HR ALLOWED
        |--------------------------------------------------------------------------
        */

        if (!in_array($role, ['admin', 'hr', 'team-leader'])) {

            /*
            |--------------------------------------------------------------------------
            | NIGHT MANAGER REDIRECT
            |--------------------------------------------------------------------------
            */

            if ($role === 'night-manager') {

                return redirect()
                    ->route('nightshift.dashboard')
                    ->with(
                        'error',
                        'Unauthorized access to Admin Dashboard.'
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