{{-- 
    Button Component
    Props:
    - type: button, submit (default: button)
    - color: primary, secondary, success, danger (default: primary)
    - size: sm, md, lg (default: md)
    - href: if provided => render <a>, else <button>
--}}

@props([
    'type' => 'button',
    'color' => 'primary',
    'size' => 'md',
    'href' => null
])

@if($href)
    <a href="{{ $href }}"
       class="btn btn-{{ $color }} btn-{{ $size }}"
       {{ $attributes }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}"
            class="btn btn-{{ $color }} btn-{{ $size }}"
            {{ $attributes }}>
        {{ $slot }}
    </button>
@endif

<style>
    .btn {
        display: inline-block;
        border: none;
        border-radius: 10px;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s;
        font-weight: 600;
    }

    .btn-primary { background: #667eea; color: white; }
    .btn-primary:hover { background: #5568d3; }

    .btn-sm { padding: 0.5rem 1rem; font-size: 0.875rem; }
    .btn-md { padding: 0.75rem 1.5rem; font-size: 1rem; }
    .btn-lg { padding: 1rem 2rem; font-size: 1.125rem; }

    .btn-secondary { background: #6B7280; color: white; }
    .btn-secondary:hover { background: #4B5563; }

    .btn-success { background: #10B981; color: white; }
    .btn-success:hover { background: #059669; }

    .btn-danger { background: #EF4444; color: white; }
    .btn-danger:hover { background: #DC2626; }
</style>
