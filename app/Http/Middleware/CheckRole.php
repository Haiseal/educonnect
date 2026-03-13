<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  string  ...$roles  One or more allowed roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        
        if (!auth()->check()) {
            return redirect()->route('login')->withErrors('You must be logged in to access this page.');
        }
       
        $user = auth()->user();
        
        if (!in_array($user->role, $roles)) {
            return abort(403, "Access denied. Allowed roles: " . implode(', ', $roles) . ". Your role: " . $user->role);
        }
        
        return $next($request);
    }
}
