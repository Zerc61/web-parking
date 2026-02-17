@extends('layouts.dashboard')

@section('content')
<h1>Manajemen User</h1>

<a href="{{ route('users.create') }}">[+ Tambah User]</a>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10" style="margin-top: 10px; border-collapse: collapse; width: 100%;">
    <tr>
        <th>Nama</th>
        <th>Username</th>
        <th>Role</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($users as $u)
    <tr>
        <td>{{ $u->name }}</td>
        <td>{{ $u->username }}</td>
        <td>{{ ucfirst($u->role) }}</td>
        <td>{{ $u->status_aktif ? 'Aktif' : 'Non-Aktif' }}</td>
        <td>
            <a href="{{ route('users.edit', $u->id) }}">Edit</a> | 
            
            <form action="{{ route('users.destroy', $u->id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection