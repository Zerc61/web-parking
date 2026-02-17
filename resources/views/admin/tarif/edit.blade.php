@extends('layouts.dashboard')
@section('content')

<h1>Edit Tarif Parkir</h1>

<form method="POST" action="{{ route('tarif.update',$tarif->id) }}">
@csrf @method('PUT')

<div class="input-group">
    <label>Jenis Kendaraan</label>
    <select name="jenis_kendaraan">
        <option value="motor" @selected($tarif->jenis_kendaraan=='motor')>Motor</option>
        <option value="mobil" @selected($tarif->jenis_kendaraan=='mobil')>Mobil</option>
        <option value="lainnya" @selected($tarif->jenis_kendaraan=='lainnya')>Lainnya</option>
    </select>
</div>

<div class="input-group">
    <label>Tarif per Jam</label>
    <input type="number" name="tarif_per_jam" value="{{ $tarif->tarif_per_jam }}">
</div>

<button class="btn">Update</button>
<a href="{{ route('tarif.index') }}" class="btn">Kembali</a>

</form>

@endsection