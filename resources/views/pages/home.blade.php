@extends('layouts.app')

@section('title', 'Home')

@section('content')
    {{-- Hero Section --}}
    <div class="hero">
        <h1>Welcome to EduConnect</h1>
        <p>Your Gateway to Quality Online Education</p>
    </div>

    {{-- Statistics Section --}}
    <div class="stats">
        @foreach($stats as $key => $value)
            <div class="stat-card">
                <h3>
                    @if($key === 'active_students')
                        {{ number_format($value) }}
                    @elseif($key === 'total_courses')
                        {{ $value }}+
                    @elseif($key === 'expert_instructors')
                        {{ $value }}
                    @elseif($key === 'success_rate')
                        {{ $value }}%
                    @endif
                </h3>
                <p>{{ ucwords(str_replace('_', ' ', $key)) }}</p>
            </div>
        @endforeach
    </div>
@endsection
