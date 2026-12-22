<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class SessionTimeout
{
    /**
     * Handle an incoming request.
     *
     * Automatically logs out users after a period of inactivity.
     * Timeout value is taken from config/session.php
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $lastActivity = Session::get('last_activity_time');
            $currentTime = now()->timestamp;

            // Get timeout from config/session.php (default 300 seconds = 5 minutes)
            $timeout = config('session.timeout', 300);

            // Check if user has been inactive for more than the timeout period
            if ($lastActivity && ($currentTime - $lastActivity > $timeout)) {
                Auth::logout();
                Session::flush();   // Clear all session data

                return redirect()->route('login')
                    ->with('error', 'You have been logged out due to inactivity.');
            }

            // Update last activity time on every request
            Session::put('last_activity_time', $currentTime);
        }

        return $next($request);
    }
}
