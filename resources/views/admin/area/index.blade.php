@extends('layouts.dashboard')
@section('content')

<h1>Area Parkir</h1>
<a href="{{ route('area.create') }}" class="btn">+ Tambah Area</a>

@if(session('success'))
<div class="alert">{{ session('success') }}</div>
@endif

<table>
<tr>
    <th>No</th>
    <th>Nama Area</th>
    <th>Kapasitas</th>
    <th>Terisi</th>
    <th>Sisa Slot</th>
    <th>Aksi</th>
</tr>

@foreach($areas as $a)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $a->nama_area }}</td>
    <td>{{ $a->kapasitas }}</td>
    <td>{{ $a->terisi }}</td>
    <td>{{ $a->kapasitas - $a->terisi }}</td>
    <td style="display:flex; gap:5px;">
        <a href="{{ route('area.edit',$a->id) }}" class="btn">Edit</a>

        <form action="{{ route('area.destroy',$a->id) }}" method="POST">
            @csrf @method('DELETE')
            <button onclick="return confirm('Hapus area?')">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</table>

@endsection