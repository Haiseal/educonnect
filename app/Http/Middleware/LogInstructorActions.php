<?php

namespace App\Http\Middleware;

use App\Models\InstructorAuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogInstructorActions
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (!auth()->check()) {
            return;
        }

        $user = auth()->user();

        if ($user->role !== 'instructor') {
            return;
        }

        $method = $request->method();
        $action = match ($method) {
            'POST' => 'create_course',
            'PUT', 'PATCH' => 'update_course',
            'DELETE' => 'delete_course',
            default => 'view_or_other',
        };

        $courseId = $request->route('id')
            ?? $request->route('course')
            ?? $request->input('course_id');

        InstructorAuditLog::create([
            'instructor_id' => $user->id,
            'action' => $action,
            'course_id' => is_numeric($courseId) ? (int) $courseId : null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'request_data' => $request->except([
                'password',
                'password_confirmation',
                '_token',
            ]),
            'status_code' => $response->getStatusCode(),
        ]);
    }
}