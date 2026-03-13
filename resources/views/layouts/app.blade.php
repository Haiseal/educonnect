<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Dynamic page title --}}
    <title>@yield('title', 'EduConnect') - Learning Platform</title>

    {{-- Shared CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    {{-- Additional styles from child views --}}
    @stack('styles')
</head>
<body>

    {{-- Navigation --}}

    @include('components.navbar')

    {{-- Main Content Area --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')

    {{-- Additional scripts from child views --}}
    @stack('scripts')

    @stack('styles')


</body>
</html>
