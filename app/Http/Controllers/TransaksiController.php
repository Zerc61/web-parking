<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Kendaraan;
use App\Models\Tarif;
use App\Models\AreaParkir;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\LogAktivitas;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['kendaraan','area'])
            ->latest()
            ->get();

        return view('petugas.transaksi.index', compact('transaksis'));
    }

    public function store(Request $request)
    {
        $request->validate([
    'kendaraan_id' => 'required|exists:kendaraans,id',
    'area_id'      => 'required|exists:area_parkings,id'
]);

        $kendaraan = Kendaraan::findOrFail($request->kendaraan_id);
        $area      = AreaParkir::findOrFail($request->area_id);

        if($area->terisi >= $area->kapasitas){
            return back()->with('error','Area parkir penuh!');
        }

        $cekParkir = Transaksi::where('kendaraan_id',$kendaraan->id)
            ->where('status','masuk')
            ->exists();

        if($cekParkir){
            return back()->with('error','Kendaraan masih parkir!');
        }

        $tarif = Tarif::where('jenis_kendaraan',$kendaraan->jenis_kendaraan)->first();

        if(!$tarif){
            return back()->with('error','Tarif kendaraan belum dibuat!');
        }

        Transaksi::create([
            'kendaraan_id' => $kendaraan->id,
            'tarif_id'     => $tarif->id,
            'area_id'      => $area->id,
            'user_id'      => Auth::id(),
            'waktu_masuk'  => now(),
            'status'       => 'masuk'
        ]);

        LogAktivitas::create([
    'user_id' => Auth::id(),
    'aktivitas' => 'Kendaraan masuk ke area parkir'
]);

        $area->increment('terisi');

        return back()->with('success','Kendaraan berhasil masuk');
    }

    public function keluar($id)
    {
        $transaksi = Transaksi::with(['tarif','area'])->findOrFail($id);

        if($transaksi->status == 'keluar'){
            return back()->with('error','Transaksi sudah selesai');
        }

        $masuk  = Carbon::parse($transaksi->waktu_masuk);
        $keluar = now();

        $durasi = ceil($masuk->diffInMinutes($keluar) / 60);
        if($durasi < 1) $durasi = 1;

        $total = $durasi * $transaksi->tarif->tarif_per_jam;

        $transaksi->update([
            'waktu_keluar' => $keluar,
            'durasi_jam'   => $durasi,
            'biaya_total'  => $total,
            'status'       => 'keluar'
        ]);

        $transaksi->area->decrement('terisi');

        return redirect()->route('transaksi.struk',$transaksi->id);
    }

    public function struk($id)
    {
        $transaksi = Transaksi::with(['kendaraan','tarif','area','user'])
            ->findOrFail($id);

        return view('petugas.transaksi.struk', compact('transaksi'));
    }
}