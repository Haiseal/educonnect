@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">
    <h1>Admin Dashboard</h1>
    <p>Welcome, {{ auth()->user()->name }}!</p>
    <p>Your role: <strong>{{ auth()->user()->role }}</strong></p>
    
    <div class="mt-4">
        <h2>Admin Tools</h2>
        <ul>
            <li><a href="{{ route('admin.users') }}">Manage Users</a></li>
            <li><a href="{{ route('courses.manage') }}">Manage Courses</a></li>
            <li><a href="{{ route('courses.index') }}">View Site as User</a></li>
        </ul>
    </div>
</div>
@endsection
