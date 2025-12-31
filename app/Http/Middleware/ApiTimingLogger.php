<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTimingLogger
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // return $next($request);
        $startTime = microtime(true);

        $response = $next($request);

        $endTime = microtime(true);
        $durationMs = ($endTime - $startTime) * 1000;

        \Log::info('API Request Log', [
            'method'   => $request->method(),
            'url'      => $request->fullUrl(),
            'status'   => $response->getStatusCode(),
            'duration' => round($durationMs, 2),
        ]);

        return $response;
    }
}
