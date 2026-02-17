@extends('layouts.dashboard')
@section('content')

<h1>Tambah Tarif Parkir</h1>

<form method="POST" action="{{ route('tarif.store') }}">
@csrf

<div class="input-group">
    <label>Jenis Kendaraan</label>
    <select name="jenis_kendaraan">
        <option value="">-- Pilih --</option>
        <option value="motor">Motor</option>
        <option value="mobil">Mobil</option>
        <option value="lainnya">Lainnya</option>
    </select>
</div>

<div class="input-group">
    <label>Tarif per Jam</label>
    <input type="number" name="tarif_per_jam" placeholder="Contoh: 2000">
</div>

<button class="btn">Simpan</button>
<a href="{{ route('tarif.index') }}" class="btn">Kembali</a>

</form>

@endsection