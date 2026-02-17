<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::latest()->get();
        return view('petugas.kendaraan.index', compact('kendaraans'));
    }

    public function create()
    {
        return view('petugas.kendaraan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'plat_nomor' => 'required|unique:kendaraans,plat_nomor',
            'jenis_kendaraan' => 'required',
            'warna' => 'nullable',
            'pemilik' => 'nullable'
        ]);

        Kendaraan::create($data);

        LogAktivitas::create([
           'user_id' => Auth::id(),
           'aktivitas' => 'Menambahkan kendaraan '.$request->plat_nomor
     ]);

        return redirect()->route('kendaraan.index')
            ->with('success','Kendaraan berhasil ditambahkan');
    }

    public function edit(Kendaraan $kendaraan)
    {
        return view('petugas.kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $data = $request->validate([
            'plat_nomor' => 'required|unique:kendaraans,plat_nomor,'.$kendaraan->id,
            'jenis_kendaraan' => 'required',
            'warna' => 'nullable',
            'pemilik' => 'nullable'
        ]);

        $kendaraan->update($data);

        return redirect()->route('kendaraan.index')
            ->with('success','Kendaraan berhasil diupdate');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        $kendaraan->delete();

        return redirect()->route('kendaraan.index')
            ->with('success','Kendaraan berhasil dihapus');
    }
}