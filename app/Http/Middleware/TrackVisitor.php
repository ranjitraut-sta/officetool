<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrackVisitor
{
    public function handle(Request $request, Closure $next)
    {

        try {

            if ($this->shouldIgnore($request)) {
                return $next($request);
            }

            $ip = $request->ip();
            $session = session()->getId();

            $exists = DB::table('website_visits')
                ->where('session_id', $session)
                ->whereDate('visited_at', today())
                ->exists();

            if (! $exists) {

                $agent = $request->userAgent();

                DB::table('website_visits')->insert([
                    'ip_address' => $ip,
                    'session_id' => $session,
                    'device_type' => $this->deviceType($agent),
                    'browser' => $this->browser($agent),
                    'platform' => $this->platform($agent),
                    'user_agent' => $agent,
                    'url' => $request->path(),
                    'referrer' => $request->headers->get('referer'),
                    'visited_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

        } catch (\Exception $e) {
        }

        return $next($request);
    }

    private function shouldIgnore($request)
    {
        $agent = strtolower($request->userAgent());

        $bots = ['bot', 'crawl', 'spider', 'slurp'];

        foreach ($bots as $bot) {
            if (str_contains($agent, $bot)) {
                return true;
            }
        }

        if ($request->is('admin/*')) {
            return true;
        }

        if ($request->ajax()) {
            return true;
        }

        return false;
    }

    private function deviceType($agent)
    {
        if (preg_match('/mobile/i', $agent)) {
            return 'Mobile';
        }
        if (preg_match('/tablet/i', $agent)) {
            return 'Tablet';
        }

        return 'Desktop';
    }

    private function browser($agent)
    {
        if (str_contains($agent, 'Chrome')) {
            return 'Chrome';
        }
        if (str_contains($agent, 'Safari')) {
            return 'Safari';
        }
        if (str_contains($agent, 'Firefox')) {
            return 'Firefox';
        }
        if (str_contains($agent, 'Edge')) {
            return 'Edge';
        }

        return 'Other';
    }

    private function platform($agent)
    {
        if (str_contains($agent, 'Windows')) {
            return 'Windows';
        }
        if (str_contains($agent, 'Mac')) {
            return 'Mac';
        }
        if (str_contains($agent, 'Android')) {
            return 'Android';
        }
        if (str_contains($agent, 'iPhone')) {
            return 'iOS';
        }

        return 'Other';
    }
}
