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
            'role' => \App\Http\Middleware\EnsureUserHasRole::class,
        ]);

        $middleware->redirectUsersTo(function () {
            $user = auth()->user();
            if ($user) {
                $role = $user->role;
                if ($role === 'PIC') {
                    return '/pic';
                } elseif ($role === 'QMS') {
                    return '/qms';
                } elseif ($role === 'Manager') {
                    return '/manager';
                } else {
                    return '/staff';
                }
            }
            return '/';
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
