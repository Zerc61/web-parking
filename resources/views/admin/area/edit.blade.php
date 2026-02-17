@extends('layouts.dashboard')
@section('content')

<h1>Edit Area Parkir</h1>

<form method="POST" action="{{ route('area.update',$area->id) }}">
@csrf @method('PUT')

<label>Nama Area</label>
<input type="text" name="nama_area" value="{{ $area->nama_area }}">

<label>Kapasitas Slot</label>
<input type="number" name="kapasitas" value="{{ $area->kapasitas }}">

<button class="btn">Update</button>
<a href="{{ route('area.index') }}" class="btn">Kembali</a>

</form>
@endsection