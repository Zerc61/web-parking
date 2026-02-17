<?php

namespace App\Http\Controllers;

use App\Models\AreaParkir;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        $areas = AreaParkir::latest()->get();
        return view('admin.area.index', compact('areas'));
    }

    public function create()
    {
        return view('admin.area.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_area' => 'required',
            'kapasitas' => 'required|integer|min:1'
        ]);

        AreaParkir::create($data);

        return redirect()->route('area.index')
            ->with('success','Area parkir berhasil dibuat');
    }

    public function edit(AreaParkir $area)
    {
        return view('admin.area.edit', compact('area'));
    }

    public function update(Request $request, AreaParkir $area)
    {
        $data = $request->validate([
            'nama_area' => 'required',
            'kapasitas' => 'required|integer|min:1'
        ]);

        $area->update($data);

        return redirect()->route('area.index')
            ->with('success','Area parkir berhasil diupdate');
    }

    public function destroy(AreaParkir $area)
    {
        $area->delete();
        return back()->with('success','Area parkir dihapus');
    }
}