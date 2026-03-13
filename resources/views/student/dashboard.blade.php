@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="container">
    <h1>Student Dashboard</h1>
    <p>Welcome, {{ auth()->user()->name }}!</p>
    <p>Your role: <strong>{{ auth()->user()->role }}</strong></p>
    
    <div class="mt-4">
        <h2>Quick Links</h2>
        <ul>
            <li><a href="{{ route('courses.index') }}">Browse Courses</a></li>
            <li><a href="{{ route('student.courses') }}">My Enrolled Courses</a></li>
        </ul>
    </div>
</div>
@endsection
