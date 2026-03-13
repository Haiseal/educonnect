<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class LogRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // TODO: Capture start time
        // Hint: Use microtime(true) to get microseconds
        $startTime = microtime(true);

        // TODO: Log incoming request with:
        // - method
        // - url (use $request->fullUrl())
        // - ip (use $request->ip())
        // - user_id (use auth()->id() ?? 'guest')
        // - user_agent (use $request->userAgent())
        Log::info('Incoming Request', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_id' => auth()->id() ?? 'guest',
            'user_agent' => $request->userAgent(),
            'safe_input' => $request->except([
                'password',
                'password_confirmation',
                'current_password',
                'token',
                '_token',
                'credit_card',
                'cvv',
            ]),
        ]);
        // TODO: Process request through pipeline
        // Hint: $response = $next($request);
        $response = $next($request);
        // TODO: Calculate execution time
        // Hint: (microtime(true) - $startTime) * 1000 for milliseconds
        $duration = round((microtime(true) - $startTime) * 1000, 2);
        $memoryMb = round(memory_get_peak_usage(true) / 1024 / 1024, 2);
        // TODO: Log response with:
        // - status code
        // - duration in ms
        // - memory usage (use memory_get_peak_usage(true) / 1024 / 1024 for MB)
        Log::info('Response', [
            'status' => $response->getStatusCode(),
            'duration' => $duration,
            'memory' => $memoryMb,
        ]);

        // TODO: Return response
        return $response;
    }
}
