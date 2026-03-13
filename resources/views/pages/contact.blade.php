@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<div class="container-sm">
    <h1>Contact Us</h1>
    <p class="mb-4">Have questions? We'd love to hear from you.</p>

    <x-alert type="info" :dismissible="true">
        We typically respond within 24 hours during business days.
    </x-alert>

    <div class="contact-info">
        @foreach($contact_info as $key => $value)
            <div class="contact-item">
                <div class="icon">
                    @switch($key)
                        @case('email') ✉ @break
                        @case('phone') ☎ @break
                        @case('address') 📍 @break
                        @case('working_hours') 🕐 @break
                    @endswitch
                </div>
                <div class="details">
                    <strong>{{ ucwords(str_replace('_', ' ', $key)) }}</strong>
                    <span>{{ $value }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 text-center">
        <x-button href="{{ route('home') }}" size="lg">
            Back to Home
        </x-button>
    </div>
</div>
@endsection
