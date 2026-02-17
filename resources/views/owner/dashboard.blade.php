@extends('layouts.dashboard')

@section('content')
<h2>DASHBOARD OWNER</h2>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px">
    <div class="card">
        <h3>Pendapatan Hari Ini</h3>
        <h1>Rp {{ number_format($totalHariIni) }}</h1>
    </div>

    <div class="card">
        <h3>Total Transaksi</h3>
        <h1>{{ $totalTransaksi }}</h1>
    </div>

    <div class="card">
        <h3>Total Kendaraan</h3>
        <h1>{{ $totalKendaraan }}</h1>
    </div>

    <div class="card">
        <h3>Total Petugas</h3>
        <h1>{{ $totalPetugas }}</h1>
    </div>
</div>
@endsection