{{-- 
    Alert Component
    Props:
    - type: success, error, warning, info (default: info)
    - dismissible: true/false (default: false)
--}}

@props(['type' => 'info', 'dismissible' => false])

<div class="alert alert-{{ $type }} {{ $dismissible ? 'alert-dismissible' : '' }}" role="alert">
    {{-- content --}}
    {{ $slot }}

    {{-- close button --}}
    @if($dismissible)
        <button type="button" class="alert-close" onclick="this.parentElement.remove()">
            &times;
        </button>
    @endif
</div>

<style>
    .alert {
        padding: 1rem 1.25rem;
        border-radius: 10px;
        margin-bottom: 1rem;
        border: 1px solid transparent;
    }

    .alert-info { background: #EFF6FF; border-color: #BFDBFE; color: #1E3A8A; }
    .alert-success { background: #ECFDF5; border-color: #A7F3D0; color: #065F46; }
    .alert-warning { background: #FFFBEB; border-color: #FDE68A; color: #92400E; }
    .alert-error { background: #FEF2F2; border-color: #FECACA; color: #991B1B; }

    .alert-dismissible {
        position: relative;
        padding-right: 3rem;
    }

    .alert-close {
        position: absolute;
        top: 50%;
        right: 1rem;
        transform: translateY(-50%);
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: inherit;
        opacity: 0.7;
        line-height: 1;
    }

    .alert-close:hover { opacity: 1; }
</style>
