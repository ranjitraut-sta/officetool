<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogVisitor
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->is('admin/*') && ! $request->is('api/*')) {

            $ipAddress = $request->ip();
            $url = $request->fullUrl();

            $existingLog = DB::table('visitor_logs')
                ->where('ip_address', $ipAddress)
                ->where('url', $url)
                ->first();

            if (! $existingLog) {

                DB::table('visitor_logs')->insert([
                    'user_id' => auth()->check() ? auth()->id() : null,
                    'ip_address' => $ipAddress,
                    'url' => $url,
                    'user_agent' => $request->userAgent(),
                    'visit_count' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            } else {

                DB::table('visitor_logs')
                    ->where('id', $existingLog->id)
                    ->update([
                        'visit_count' => $existingLog->visit_count + 1,
                        'updated_at' => now(),
                    ]);
            }
        }

        return $next($request);
    }
}
