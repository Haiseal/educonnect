@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<div class="container">
    <h1>User Management</h1>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Email Verified</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td><span class="badge bg-primary">{{ $user->role }}</span></td>
                <td>
                    @if($user->email_verified_at)
                        <span class="text-success">✓ Verified</span>
                    @else
                        <span class="text-danger">✗ Not Verified</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
