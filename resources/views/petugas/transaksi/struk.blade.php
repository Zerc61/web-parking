<!DOCTYPE html>
<html>
<head>
    <title>Struk Parkir</title>
    <style>
        body{
            font-family: monospace;
            width: 300px;
            margin: auto;
        }
        .center{text-align:center;}
        hr{border:1px dashed #000;margin:10px 0;}
        .row{display:flex;justify-content:space-between;}
        button{
            margin-top:20px;
            width:100%;
            padding:10px;
            background:#000;
            color:#fff;
            border:none;
        }
        @media print {
            button{display:none;}
        }
    </style>
</head>
<body onload="window.print()">

<div class="center">
    <h2>PARKING APP</h2>
    <small>Jl. Contoh No.1</small>
</div>

<hr>

<div class="row">
    <span>Plat</span>
    <span>{{ $transaksi->kendaraan->plat_nomor }}</span>
</div>

<div class="row">
    <span>Jenis</span>
    <span>{{ strtoupper($transaksi->kendaraan->jenis_kendaraan) }}</span>
</div>

<div class="row">
    <span>Area</span>
    <span>{{ $transaksi->area->nama_area }}</span>
</div>

<hr>

<div class="row">
    <span>Masuk</span>
    <span>{{ $transaksi->waktu_masuk }}</span>
</div>

<div class="row">
    <span>Keluar</span>
    <span>{{ $transaksi->waktu_keluar }}</span>
</div>

<div class="row">
    <span>Durasi</span>
    <span>{{ $transaksi->durasi_jam }} Jam</span>
</div>

<hr>

<div class="row">
    <span>Tarif/Jam</span>
    <span>Rp {{ number_format($transaksi->tarif->tarif_per_jam) }}</span>
</div>

<div class="row">
    <strong>Total</strong>
    <strong>Rp {{ number_format($transaksi->biaya_total) }}</strong>
</div>

<hr>

<div class="center">
    Terima kasih 🙏
</div>

<button onclick="window.print()">Print</button>

</body>
</html>