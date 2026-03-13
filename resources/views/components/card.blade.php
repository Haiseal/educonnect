{{-- 
    Card Component
    Props:
    - title: optional
    Slots:
    - default: body
    - footer: optional
--}}

@props(['title' => null])

<div class="card" {{ $attributes }}>
    @if($title)
        <div class="card-header">
            <h3>{{ $title }}</h3>
        </div>
    @endif

    <div class="card-body">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endisset
</div>

<style>
    .card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        overflow: hidden;
        margin-bottom: 1.25rem;
    }

    .card-header {
        padding: 1.5rem;
        border-bottom: 1px solid #E5E7EB;
        background: #F9FAFB;
    }

    .card-header h3 {
        margin: 0;
        color: #1F2937;
    }

    .card-body { padding: 1.5rem; }

    .card-footer {
        padding: 1.5rem;
        border-top: 1px solid #E5E7EB;
        background: #F9FAFB;
    }
</style>
