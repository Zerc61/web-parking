@extends('layouts.dashboard')
@section('content')

<h1>Tambah Area Parkir</h1>

<form method="POST" action="{{ route('area.store') }}">
@csrf

<label>Nama Area</label>
<input type="text" name="nama_area">

<label>Kapasitas Slot</label>
<input type="number" name="kapasitas">

<button class="btn">Simpan</button>
<a href="{{ route('area.index') }}" class="btn">Kembali</a>

</form>
@endsection