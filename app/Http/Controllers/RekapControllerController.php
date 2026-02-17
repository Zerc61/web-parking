<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::where('status','keluar');

        if ($request->from && $request->to) {
            $query->whereBetween('waktu_keluar',
                [$request->from, $request->to]);
        }

        $transaksis = $query->get();
        $total = $query->sum('biaya_total');

        return view('owner.rekap', compact('transaksis','total'));
    }
}
