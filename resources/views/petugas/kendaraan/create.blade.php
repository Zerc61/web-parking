@extends('layouts.dashboard')

@section('content')
<h1>Tambah Kendaraan</h1>

<form method="POST" action="{{ route('kendaraan.store') }}">
@csrf

<label>Plat Nomor</label>
<input type="text" name="plat_nomor" required>

<label>Jenis Kendaraan</label>
<select name="jenis_kendaraan">
    <option value="motor">Motor</option>
    <option value="mobil">Mobil</option>
    <option value="lainnya">Lainnya</option>
</select>

<label>Warna</label>
<input type="text" name="warna">

<label>Pemilik</label>
<input type="text" name="pemilik">

<button class="btn">Simpan</button>
</form>
@endsection