


@extends('layouts.dashboard')

@section('content')
<h1>Dashboard Admin</h1>

<div class="cards">
    <div class="card">
        <h3>Total User</h3>
        <p>{{ $totalUser }}</p>
    </div>

    <div class="card">
        <h3>Total Kendaraan</h3>
        <p>{{ $totalKendaraan }}</p>
    </div>

    <div class="card">
        <h3>Transaksi Hari Ini</h3>
        <p>{{ $transaksiHariIni }}</p>
    </div>

    <div class="card">
        <h3>Sedang Parkir</h3>
        <p>{{ $sedangParkir }}</p>
    </div>
</div>
@endsection