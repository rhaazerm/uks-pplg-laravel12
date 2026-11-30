<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $obats = Obat::all();
        return view('obat.index', compact('obats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_obat' => 'required',
            'kategori' => 'required',
            'jumlah_stok' => 'required|integer',
            'satuan' => 'required',
            'tanggal_kadaluarsa' => 'required|date',
        ]);
        Obat::create($data);
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Obat $obat)
    {
        $data = $request->validate([
            'nama_obat' => 'required',
            'kategori' => 'required',
            'jumlah_stok' => 'required|integer',
            'satuan' => 'required',
            'tanggal_kadaluarsa' => 'required|date',
        ]);
        $obat->update($data);
        return redirect()->route('obat.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Obat $obat)
    {
        $obat->delete();
        return back();
    }
}
