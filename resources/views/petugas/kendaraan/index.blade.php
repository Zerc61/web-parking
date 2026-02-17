@extends('layouts.dashboard')

@section('content')
<h1>Data Kendaraan</h1>

<a href="{{ route('kendaraan.create') }}" class="btn">+ Tambah Kendaraan</a>

<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Plat Nomor</th>
            <th>Jenis</th>
            <th>Warna</th>
            <th>Pemilik</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kendaraans as $k)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $k->plat_nomor }}</td>
            <td>{{ $k->jenis_kendaraan }}</td>
            <td>{{ $k->warna }}</td>
            <td>{{ $k->pemilik }}</td>
            <td>
                <a href="{{ route('kendaraan.edit',$k->id) }}" class="btn">Edit</a>

                <form action="{{ route('kendaraan.destroy',$k->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection