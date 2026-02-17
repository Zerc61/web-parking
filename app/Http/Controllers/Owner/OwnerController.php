<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Kendaraan;
use App\Models\AreaParkir;
use App\Models\LogAktivitas;
use Carbon\Carbon;

class OwnerController extends Controller
{
   public function dashboard()
{
    $hariIni = Carbon::today();

    $totalHariIni = Transaksi::whereDate('waktu_keluar',$hariIni)
        ->where('status','keluar')
        ->sum('biaya_total');

    $totalTransaksi = Transaksi::where('status','keluar')->count();

    $totalKendaraan = Kendaraan::count();

    $totalPetugas = User::where('role','petugas')->count();

    return view('owner.dashboard', compact(
        'totalHariIni',
        'totalTransaksi',
        'totalKendaraan',
        'totalPetugas'
    ));
}

    public function laporan()
    {
        $transaksis = Transaksi::with(['kendaraan','area','user'])
            ->where('status','keluar')
            ->latest()
            ->get();

        $totalPendapatan = $transaksis->sum('biaya_total');

        return view('owner.laporan', compact('transaksis','totalPendapatan'));
    }

    public function log()
    {
        $logs = LogAktivitas::with('user')->latest()->get();
        return view('owner.log', compact('logs'));
    }
}
