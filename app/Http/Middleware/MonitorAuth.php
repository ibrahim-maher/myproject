<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class MonitorAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string $guard = null): Response
    {
        // Check if user is authenticated with the monitor guard
        if (!Auth::guard('monitor')->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 401);
            }

            return redirect()->route('monitor.login');
        }

        // Get the authenticated monitor user
        $monitor = Auth::guard('monitor')->user();

        // Check if the monitor has the required role
        if (!$monitor->hasRole('monitor')) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Insufficient permissions'], 403);
            }

            abort(403, 'Access denied. Monitor role required.');
        }

        // Add monitor user to request for easy access in controllers
        $request->merge(['monitor_user' => $monitor]);

        return $next($request);
    }
}
