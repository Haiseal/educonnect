@extends('layouts.app')

@section('title', 'Courses Fast')

@section('content')
<div class="container py-4">
    <div class="alert alert-success">
        <h4>✅ Fast Version - Eager Loading</h4>
        <p><strong>Execution Time:</strong> {{ $duration }} ms</p>
        <p><strong>Total Queries:</strong> {{ $queryCount }}</p>
    </div>

    <h1 class="mb-4">Courses (Fast Version)</h1>

    <div class="row">
        @forelse($courses as $course)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $course->title }}</h5>

                        <p class="text-muted mb-2">
                            Category: {{ $course->category->name ?? 'No category' }}
                        </p>

                        <p class="card-text">
                            {{ \Illuminate\Support\Str::limit($course->description, 100) }}
                        </p>

                        <p><strong>Price:</strong> {{ number_format($course->price) }} VND</p>

                        <p class="mb-1"><strong>Lessons:</strong></p>
                        <ul class="ps-3">
                            @foreach($course->lessons as $lesson)
                                <li>{{ $lesson->title }} ({{ $lesson->duration }} min)</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @empty
            <p>No published courses found.</p>
        @endforelse
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h3 class="mb-0">Query Analysis</h3>
        </div>
        <div class="card-body">
            <p><strong>Total Queries:</strong> {{ $queryCount }}</p>
            <p><strong>Execution Time:</strong> {{ $duration }} ms</p>

            <details>
                <summary>Click to see all queries</summary>
                <div style="max-height: 400px; overflow-y: auto;" class="mt-3">
                    @foreach($queries as $index => $query)
                        <div class="border rounded p-2 mb-2">
                            <strong>Query {{ $index + 1 }}:</strong>
                            <pre class="mb-1"><code>{{ $query['query'] }}</code></pre>
                            <small>Time: {{ $query['time'] ?? 'N/A' }} ms</small>
                        </div>
                    @endforeach
                </div>
            </details>
        </div>
    </div>
</div>
@endsection