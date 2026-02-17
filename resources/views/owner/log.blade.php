@extends('layouts.dashboard')
@section('content')

<h2>Log Aktivitas Petugas</h2>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>User</th>
    <th>Aktivitas</th>
    <th>Waktu</th>
</tr>

@foreach($logs as $log)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $log->user->name }}</td>
    <td>{{ $log->aktivitas }}</td>
    <td>{{ $log->created_at }}</td>
</tr>
@endforeach
</table>

@endsection