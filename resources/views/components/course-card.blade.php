@props(['course'])

<div class="course-card">
    <div class="course-card-header">
        <span class="badge badge-{{ strtolower($course['level'] ?? 'beginner') }}">
            {{ $course['level'] ?? 'N/A' }}
        </span>
    </div>

    <div class="course-card-body">
        <h3>{{ $course['title'] }}</h3>

        <p class="instructor">
            👤 {{ $course['instructor'] ?? 'Unknown Instructor' }}
        </p>

        <p class="description">
            {{ Str::limit($course['description'] ?? '', 100) }}
        </p>
    </div>

    <div class="course-card-footer">
        <span class="price">
            {{ number_format($course['price'] ?? 0, 0, ',', '.') }} VNĐ
        </span>

        <x-button
            href="{{ route('courses.show', $course['id']) }}"
            size="sm"
        >
            View Details
        </x-button>
    </div>
</div>

<style>
.course-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.course-card-header {
    display: flex;
    justify-content: flex-end;
}

.badge {
    padding: 0.3rem 0.75rem;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: bold;
    color: white;
}

.badge-beginner { background: #10B981; }
.badge-intermediate { background: #F59E0B; }
.badge-advanced { background: #EF4444; }

.course-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.price {
    font-weight: bold;
    color: #4F46E5;
}
</style>
