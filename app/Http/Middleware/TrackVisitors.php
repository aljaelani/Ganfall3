<?php

namespace App\Http\Middleware;

use App\Models\WebVisitor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitors
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->expectsJson() && ! $request->routeIs('filament.*')) {
            $ip = $request->ip();
            $userAgent = $request->userAgent();
            $date = now()->toDateString();

            // Lakukan dispatch ke Queue agar tidak memblokir respon frontend (Asynchronous Tracking)
            dispatch(function () use ($ip, $userAgent, $date) {
                WebVisitor::updateOrCreate(
                    ['ip_address' => $ip, 'visited_date' => $date],
                    ['user_agent' => $userAgent]
                )->increment('hits');
            });
        }

        return $next($request);
    }
}
