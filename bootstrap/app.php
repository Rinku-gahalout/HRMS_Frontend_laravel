<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'hr.auth'  => \App\Http\Middleware\HrAuth::class,
            'hr.guest' => \App\Http\Middleware\HrGuest::class,

            // Night Manager
            'night.auth' => \App\Http\Middleware\NightManagerAuth::class,

            'employee.auth'  => \App\Http\Middleware\EmployeeAuth::class,
            'employee.guest' => \App\Http\Middleware\EmployeeGuest::class,
          
            // Add these two
            'restrict.ip'  => \App\Http\Middleware\RestrictIpAccess::class,
            'block.mobile' => \App\Http\Middleware\BlockMobileDevices::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
