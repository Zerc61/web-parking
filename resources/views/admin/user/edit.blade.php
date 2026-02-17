@extends('layouts.dashboard')

@section('content')
<h1>Edit User: {{ $user->username }}</h1>
<a href="{{ route('users.index') }}">[@ Kembali]</a>

<form action="{{ route('users.update', $user->id) }}" method="POST" style="margin-top: 20px;">
    @csrf
    @method('PUT')
    
    <div>
        <label>Nama:</label><br>
        <input type="text" name="name" value="{{ $user->name }}" required>
    </div>
    <br>
    <div>
        <label>Username:</label><br>
        <input type="text" name="username" value="{{ $user->username }}" required>
    </div>
    <br>
    <div>
        <label>Password (Kosongkan jika tidak diubah):</label><br>
        <input type="password" name="password">
    </div>
    <br>
    <div>
        <label>Role:</label><br>
        <select name="role">
            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
            <option value="owner" {{ $user->role == 'owner' ? 'selected' : '' }}>Owner</option>
        </select>
    </div>
    <br>
    <div>
        <label>
            <input type="checkbox" name="status_aktif" value="1" {{ $user->status_aktif ? 'checked' : '' }}>
            User Aktif
        </label>
    </div>
    <br>
    <button type="submit">Update User</button>
</form>
@endsection