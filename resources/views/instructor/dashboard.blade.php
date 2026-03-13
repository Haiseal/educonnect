    @extends('layouts.app')

@section('title', 'Instructor Dashboard')

@section('content')
<div class="container">
    <h1>Instructor Dashboard</h1>
    <p>Welcome, {{ auth()->user()->name }}!</p>
    <p>Your role: <strong>{{ auth()->user()->role }}</strong></p>
    
    <div class="mt-4">
        <h2>Quick Actions</h2>
        <ul>
            <li><a href="{{ route('instructor.courses') }}">My Courses</a></li>
            <li><a href="{{ route('courses.manage') }}">Manage Courses</a></li>
        </ul>
    </div>
</div>
@endsection
