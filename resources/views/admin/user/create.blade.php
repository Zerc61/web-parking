@extends('layouts.dashboard')

@section('content')
<h1>Tambah User Baru</h1>
<a href="{{ route('users.index') }}">[@ Kembali]</a>

<form action="{{ route('users.store') }}" method="POST" style="margin-top: 20px;">
    @csrf
    <div>
        <label>Nama:</label><br>
        <input type="text" name="name" required>
    </div>
    <br>
    <div>
        <label>Username:</label><br>
        <input type="text" name="username" required>
    </div>
    <br>
    <div>
        <label>Password:</label><br>
        <input type="password" name="password" required>
    </div>
    <br>
    <div>
        <label>Role:</label><br>
        <select name="role">
            <option value="admin">Admin</option>
            <option value="petugas">Petugas</option>
            <option value="owner">Owner</option>
        </select>
    </div>
    <br>
    <button type="submit">Simpan User</button>
</form>
@endsection