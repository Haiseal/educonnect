@extends('layouts.app')

@section('title', 'UI Components Test')

@section('content')
    <div style="max-width: 900px; margin: 0 auto; padding: 2rem;">
        <x-alert type="success">Profile updated successfully!</x-alert>
        <x-alert type="error" :dismissible="true">An error occurred!</x-alert>

        <x-card title="Buttons">
            <div style="display:flex; gap: 12px; flex-wrap: wrap;">
                <x-button>Regular Button</x-button>
                <x-button color="success" size="lg">Large Success</x-button>
                <x-button color="danger" size="sm">Small Danger</x-button>
                <x-button href="{{ route('home') }}">Link Button</x-button>
            </div>
        </x-card>

        <x-card title="Simple Card">
            This is the card content.
        </x-card>

        <x-card>
            <x-slot:title>Custom Title</x-slot:title>
            Card body content here.
            <x-slot:footer>
                <x-button color="primary">Action</x-button>
            </x-slot:footer>
        </x-card>
    </div>
@endsection
