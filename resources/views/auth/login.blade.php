@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container" style="max-width:500px; padding:24px 0;">
    <h1>Login</h1>

    @if(session('error'))
        <div style="color:red; margin-bottom:10px;">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div style="margin-bottom:10px;">
            <label>Email</label>
            <input name="email" type="email" style="width:100%" required>
        </div>
        <div style="margin-bottom:10px;">
            <label>Password</label>
            <input name="password" type="password" style="width:100%" required>
        </div>
        <button type="submit">Login</button>
    </form>

    <p style="margin-top:12px;">
        Test accounts: <br>
        admin@educonnect.com / password <br>
        instructor@educonnect.com / password <br>
        student@educonnect.com / password
    </p>
</div>
@endsection