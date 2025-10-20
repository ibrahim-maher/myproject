<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Remove the problematic Inertia middleware since it doesn't exist
        // $middleware->web(append: [
        //     \App\Http\Middleware\HandleInertiaRequests::class,
        // ]);

        // Route-specific middleware aliases
        $middleware->alias([
            'admin.auth' => \App\Http\Middleware\AdminAuth::class,
            'monitor.auth' => \App\Http\Middleware\MonitorAuth::class,
            'guest.auth' => \Illuminate\Auth\Middleware\RedirectIfAuthenticated::class,
        ]);

        // Group middleware
        $middleware->group('admin', [
            'auth:admin',
            'admin.auth',
        ]);

        $middleware->group('monitor', [
            'auth:monitor',
            'monitor.auth',
        ]);

        // Throttle middleware
        $middleware->throttleApi();

        // CSRF protection exceptions (if needed)
        $middleware->validateCsrfTokens(except: [
            // Add any routes that should be exempt from CSRF protection
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Custom exception handling
        $exceptions->render(function (Illuminate\Auth\AuthenticationException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            // Check which guard failed and redirect accordingly
            $guards = $e->guards();

            if (in_array('admin', $guards)) {
                return redirect()->route('admin.login');
            }

            if (array_key_exists('monitor', $guards) || in_array('monitor', $guards)) {
                return redirect()->route('monitor.login');
            }

            return redirect()->route('login');
        });
    })
    ->create();
