@extends('layouts.dashboard')

@section('content')
<h1>Log Aktivitas</h1>

<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>User</th>
            <th>Aktivitas</th>
            <th>Waktu</th>
        </tr>
    </thead>
    <tbody>
        @foreach($logs as $log)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $log->user->username }}</td>
            <td>{{ $log->aktivitas }}</td>
            <td>{{ $log->created_at->format('d-m-Y H:i') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection