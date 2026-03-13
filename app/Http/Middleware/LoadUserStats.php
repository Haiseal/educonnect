<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Course;
use App\Models\Lesson;

class LoadUserStats
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $stats = [
                'total_courses' => Course::count(),
                'total_lessons' => Lesson::count(),
            ];

            view()->share('userStats', $stats);
        }

        return $next($request);
    }
}