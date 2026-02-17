@extends('layouts.dashboard')

@section('content')
<h1>Transaksi Parkir</h1>

<div class="grid-2">

    <!-- FORM KENDARAAN MASUK -->
    <div class="card">
        <h3>Kendaraan Masuk</h3>

        <form method="POST" action="{{ route('transaksi.store') }}">
            @csrf

            <label>Kendaraan</label>
            <select name="kendaraan_id" required>
                @foreach(App\Models\Kendaraan::all() as $k)
                    <option value="{{ $k->id }}">
                        {{ $k->plat_nomor }} - {{ $k->jenis_kendaraan }}
                    </option>
                @endforeach
            </select>

            <label>Area Parkir</label>
            <select name="area_id" required>
                @foreach(App\Models\AreaParkir::all() as $a)
                    <option value="{{ $a->id }}">
                        {{ $a->nama_area }} (Kosong: {{ $a->kapasitas - $a->terisi }})
                    </option>
                @endforeach
            </select>

            <button class="btn">Kendaraan Masuk</button>
        </form>
    </div>

</div>

<hr>

<h2>Daftar Kendaraan Parkir</h2>

<table class="table">
    <thead>
        <tr>
            <th>Plat</th>
            <th>Jenis</th>
            <th>Area</th>
            <th>Masuk</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transaksis as $t)
        <tr>
            <td>{{ $t->kendaraan->plat_nomor }}</td>
            <td>{{ $t->kendaraan->jenis_kendaraan }}</td>
            <td>{{ $t->area->nama_area }}</td>
            <td>{{ $t->waktu_masuk }}</td>
            <td>{{ $t->status }}</td>
            <td>
                @if($t->status == 'masuk')
                <form action="{{ route('transaksi.keluar',$t->id) }}" method="POST">
                    @csrf
                    <button class="btn-danger">Keluar</button>
                </form>
                @else
                    <a href="{{ route('transaksi.struk',$t->id) }}" class="btn">Struk</a>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection