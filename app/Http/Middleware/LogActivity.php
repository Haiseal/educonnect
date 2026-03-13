<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            Log::info('User activity', [
                'user_id' => auth()->user()->id,
                'email' => auth()->user()->email,
                'url' => $request->url(),
                'action' => $request->route()?->getActionName(),
            ]);
        }

        return $next($request);
    }
}