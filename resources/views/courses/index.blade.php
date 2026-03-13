@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="container" style="padding: 24px 0;">
    <h1 style="margin-bottom: 16px;">📚 Courses</h1>

    @if($courses->count())
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:16px;">
            @foreach($courses as $course)
                <div class="card">
                    <div class="card-body">
                        <div style="display:flex; justify-content:space-between; gap:10px;">
                            <h3 style="margin:0;">{{ $course->title }}</h3>
                            <span style="padding:4px 10px; border-radius:999px; font-size:12px; background:#EEF2FF;">
                                {{ ucfirst($course->level) }}
                            </span>
                        </div>

                        <p style="margin:10px 0; color:#4B5563;">
                            {{ \Illuminate\Support\Str::limit($course->description, 120) }}
                        </p>

                        <p style="margin:0; font-size:14px;">
                            <strong>Category:</strong>
                            {{ $course->category?->name ?? 'N/A' }}
                        </p>

                        <p style="margin:6px 0 0; font-size:14px;">
                            <strong>Duration:</strong> {{ $course->duration ?? 'N/A' }}
                        </p>

                        <p style="margin:6px 0 0; font-size:14px;">
                            <strong>Students:</strong> {{ number_format($course->students_count) }}
                        </p>

                        <div style="margin-top:12px; display:flex; align-items:center; justify-content:space-between;">
                            <div style="font-weight:800;">
                                {{ number_format($course->price, 0, ',', '.') }} VNĐ
                            </div>

                            <a class="btn btn-primary" href="{{ route('courses.show', $course->slug) }}">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-top: 18px;">
            {{ $courses->links() }}
        </div>
    @else
        <x-alert type="info">No courses available</x-alert>
    @endif
</div>
@endsection
