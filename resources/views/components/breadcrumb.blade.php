@props(['items'])

<nav class="breadcrumb">
    <ol>
        @foreach($items as $item)
            <li>
                @if($item['url'])
                    <a href="{{ $item['url'] }}">
                        {{ $item['label'] }}
                    </a>
                    <span class="separator">›</span>
                @else
                    <span class="current">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>

<style>
.breadcrumb {
    margin: 1.5rem 0;
}

.breadcrumb ol {
    display: flex;
    gap: 0.5rem;
    list-style: none;
    padding: 0;
}

.breadcrumb a {
    color: #4F46E5;
    text-decoration: none;
}

.breadcrumb a:hover {
    text-decoration: underline;
}

.current {
    color: #6B7280;
    font-weight: 500;
}

.separator {
    margin: 0 0.25rem;
    color: #9CA3AF;
}
</style>
