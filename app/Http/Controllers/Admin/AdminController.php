<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kendaraan;
use App\Models\Transaksi;
use Carbon\Carbon;

class AdminController extends Controller
{
     public function dashboard()
    {
        // total user
        $totalUser = User::count();

        // total kendaraan
        $totalKendaraan = Kendaraan::count();

        // transaksi hari ini
        $transaksiHariIni = Transaksi::whereDate('waktu_masuk', Carbon::today())->count();

        // kendaraan masih parkir (belum checkout)
        $sedangParkir = Transaksi::whereNull('waktu_keluar')->count();

        return view('admin.dashboard', compact(
            'totalUser',
            'totalKendaraan',
            'transaksiHariIni',
            'sedangParkir'
        ));
    }
}
