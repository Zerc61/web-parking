<?php

namespace App\Http\Controllers;

use App\Models\Tarif;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function index()
    {
        $tarifs = Tarif::latest()->get();
        return view('admin.tarif.index', compact('tarifs'));
    }

    public function create()
    {
        return view('admin.tarif.create');
    }

   public function store(Request $request)
{
    $data = $request->validate([
        'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
        'tarif_per_jam' => 'required|integer|min:0'
    ]);

    Tarif::create($data);

    return redirect()->route('tarif.index')
        ->with('success','Tarif berhasil ditambahkan');
}

    public function edit(Tarif $tarif)
    {
        return view('admin.tarif.edit', compact('tarif'));
    }

  public function update(Request $request, Tarif $tarif)
{
    $data = $request->validate([
        'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
        'tarif_per_jam' => 'required|integer|min:0'
    ]);

    $tarif->update($data);

    return redirect()->route('tarif.index')
        ->with('success','Tarif berhasil diupdate');
}

    public function destroy(Tarif $tarif)
    {
        $tarif->delete();

        return redirect()->route('tarif.index')
            ->with('success','Tarif berhasil dihapus');
    }
}
