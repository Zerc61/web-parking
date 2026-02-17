@extends('layouts.dashboard')
@section('content')

<h2>Laporan Transaksi</h2>
<h3>Total Pendapatan : Rp {{ number_format($totalPendapatan) }}</h3>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Area</th>
    <th>Petugas</th>
    <th>Masuk</th>
    <th>Keluar</th>
    <th>Total</th>
</tr>

@foreach($transaksis as $t)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $t->area->nama_area }}</td>
    <td>{{ $t->user->name }}</td>
    <td>{{ $t->waktu_masuk }}</td>
    <td>{{ $t->waktu_keluar }}</td>
    <td>Rp {{ number_format($t->biaya_total) }}</td>
</tr>
@endforeach
</table>

@endsection