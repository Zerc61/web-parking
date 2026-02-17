@extends('layouts.dashboard')
@section('content')

<h1>Tarif Parkir</h1>

<a href="{{ route('tarif.create') }}" class="btn">+ Tambah Tarif</a>

@if(session('success'))
<div class="alert">{{ session('success') }}</div>
@endif

<table>
    <tr>
        <th>No</th>
        <th>Jenis Kendaraan</th>
        <th>Tarif / Jam</th>
        <th>Aksi</th>
    </tr>

    @foreach($tarifs as $t)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td style="text-transform:capitalize">{{ $t->jenis_kendaraan }}</td>
        <td>Rp {{ number_format($t->tarif_per_jam) }}</td>
        <td style="display:flex; gap:5px;">
            <a href="{{ route('tarif.edit',$t->id) }}" class="btn">Edit</a>

            <form action="{{ route('tarif.destroy',$t->id) }}" method="POST">
                @csrf @method('DELETE')
                <button onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection