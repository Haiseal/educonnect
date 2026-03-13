@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="container" style="padding:24px 0;">

    <div style="padding:18px; border-radius:12px; background:#F8FAFC; margin-bottom:18px;">
        <h1 style="margin:0 0 8px;">{{ $course->title }}</h1>
        <p style="margin:0; color:#475569;">{{ $course->description }}</p>

        <div style="margin-top:12px; display:flex; gap:14px; flex-wrap:wrap; color:#334155;">
            <span>📚 Category: <b>{{ $course->category?->name ?? 'N/A' }}</b></span>
            <span>📊 Level: <b>{{ ucfirst($course->level) }}</b></span>
            <span>⏱ Duration: <b>{{ $course->duration ?? 'N/A' }}</b></span>
            <span>👥 Students: <b>{{ number_format($course->students_count) }}</b></span>
            <span>⭐ Rating: <b>{{ $course->rating ?? 'N/A' }}</b></span>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: 2fr 1fr; gap:16px;">
        <div>
            <x-card title="What You'll Learn" class="mb-4">
                <ul style="margin:0; padding-left:18px;">
                    @forelse($course->lessons as $lesson)
                        <li>{{ $lesson->title }} @if($lesson->duration) ({{ $lesson->duration }} minutes) @endif</li>
                    @empty
                        <li>Lesson content coming soon!</li>
                    @endforelse
                </ul>
            </x-card>

            <x-card title="Requirements" class="mb-4">
                <ul style="margin:0; padding-left:18px;">
                    @foreach(($course->requirements ?? []) as $req)
                        <li>{{ $req }}</li>
                    @endforeach
                </ul>
            </x-card>

            <x-card title="Your Instructor">
                <div>
                    <h3 style="margin:0 0 6px;">{{ $course->instructor ?? 'TBA' }}</h3>
                    <p style="margin:0; color:#475569;">{{ $course->instructor_bio ?? '' }}</p>
                </div>
            </x-card>
        </div>

        <div>
            <div style="border:1px solid #E2E8F0; border-radius:12px; padding:16px;">
                <div style="font-size:22px; font-weight:900; margin-bottom:12px;">
                    {{ number_format($course->price, 0, ',', '.') }} VNĐ
                </div>

                <x-button color="success" size="lg" class="btn-enroll">
                    Enroll Now
                </x-button>

                <div style="margin-top:10px;">
                    <x-button href="{{ route('courses.index') }}" color="secondary" size="lg" class="btn-enroll">
                        Back to Courses
                    </x-button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
