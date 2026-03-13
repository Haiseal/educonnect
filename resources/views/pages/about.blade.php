@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="container">
    <h1>About EduConnect</h1>

    <x-card title="Our Story" class="mb-4">
        <div class="info-item">
            <strong>Our Mission</strong>
            <p>{{ $company_info['mission'] }}</p>
        </div>

        <div class="info-item">
            <strong>Our Vision</strong>
            <p>{{ $company_info['vision'] }}</p>
        </div>

        <div class="info-item">
            <strong>Founded</strong>
            <p>{{ $company_info['founded_year'] }}</p>
        </div>
    </x-card>

    <h2>Meet Our Team</h2>

    <div class="grid-3">
        @foreach($team as $member)
            <x-card>
                <div class="text-center">
                    <h3>{{ $member['name'] }}</h3>
                    <p class="role">{{ $member['role'] }}</p>
                    <p class="bio">{{ $member['bio'] }}</p>
                </div>
            </x-card>
        @endforeach
    </div>
</div>
@endsection
