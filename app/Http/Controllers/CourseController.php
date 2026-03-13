<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('category')
            ->where('published', true)
            ->latest()
            ->paginate(12);

        return view('courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $course->load(['category', 'lessons']);

        return view('courses.show', compact('course'));
    }

    // Exercise 1: Slow version (N+1 problem)
    public function slowIndex()
    {
        $startTime = microtime(true);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $courses = Course::where('published', true)
            ->orderBy('created_at', 'desc')
            ->get();

        $duration = round((microtime(true) - $startTime) * 1000, 2);
        $queryCount = count(DB::getQueryLog());
        $queries = DB::getQueryLog();

        return view('courses.slow', compact('courses', 'duration', 'queryCount', 'queries'));
    }

    // Exercise 2: Fast version (eager loading)
    public function fastIndex()
    {
        $startTime = microtime(true);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $courses = Course::with(['category', 'lessons'])
            ->where('published', true)
            ->orderBy('created_at', 'desc')
            ->get();

        $duration = round((microtime(true) - $startTime) * 1000, 2);
        $queryCount = count(DB::getQueryLog());
        $queries = DB::getQueryLog();

        return view('courses.fast', compact('courses', 'duration', 'queryCount', 'queries'));
    }
}