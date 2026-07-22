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
            WebVisitor::create([
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'visited_date' => now()->toDateString(), // format: Y-Y-M-D
            ]);
        }

        return $next($request);
    }
}
