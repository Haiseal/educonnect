@extends('layouts.app')

@section('title', 'Layout Test')

@push('styles')
<style>
    h1 { color: #667eea; }
</style>
@endpush

@section('content')
    <h1>Layout Test Page</h1>
    <p>If you see this content, the master layout works correctly.</p>
@endsection

@push('scripts')
<script>
    console.log('Layout test loaded');
</script>
@endpush
