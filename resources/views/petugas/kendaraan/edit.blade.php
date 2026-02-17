@extends('layouts.dashboard')

@section('content')
<h1>Edit Kendaraan</h1>

<form method="POST" action="{{ route('kendaraan.update',$kendaraan->id) }}">
@csrf
@method('PUT')

<label>Plat Nomor</label>
<input type="text" name="plat_nomor" value="{{ $kendaraan->plat_nomor }}" required>

<label>Jenis Kendaraan</label>
<select name="jenis_kendaraan">
    <option value="motor" {{ $kendaraan->jenis_kendaraan=='motor'?'selected':'' }}>Motor</option>
    <option value="mobil" {{ $kendaraan->jenis_kendaraan=='mobil'?'selected':'' }}>Mobil</option>
    <option value="lainnya" {{ $kendaraan->jenis_kendaraan=='lainnya'?'selected':'' }}>Lainnya</option>
</select>

<label>Warna</label>
<input type="text" name="warna" value="{{ $kendaraan->warna }}">

<label>Pemilik</label>
<input type="text" name="pemilik" value="{{ $kendaraan->pemilik }}">

<button class="btn">Update</button>
</form>
@endsection