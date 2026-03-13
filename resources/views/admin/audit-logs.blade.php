@extends('layouts.app')

@section('title', 'Instructor Audit Logs')

@section('content')
<div class="container">
    <h1>Instructor Audit Logs</h1>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Instructor</th>
                <th>Action</th>
                <th>Course</th>
                <th>IP</th>
                <th>Status</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
                <tr>
                    <td>{{ $log->id }}</td>
                    <td>{{ $log->instructor?->name }}</td>
                    <td>{{ $log->action }}</td>
                    <td>{{ $log->course_id }}</td>
                    <td>{{ $log->ip_address }}</td>
                    <td>{{ $log->status_code }}</td>
                    <td>{{ $log->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $logs->links() }}
</div>
@endsection