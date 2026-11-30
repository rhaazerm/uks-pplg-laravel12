<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Siswa;
use App\Models\Obat;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $kunjungans = Kunjungan::with(['siswa', 'obat'])
            ->when($request->cari, function ($q) use ($request) {
                $q->where('keluhan', 'like', "%{$request->cari}%")
                    ->orWhereHas('siswa', fn($s) => $s->where('nama', 'like', "%{$request->cari}%"));
            })
            ->get();

        $siswas = Siswa::all();
        $obats = Obat::all();
        return view('kunjungan.index', compact('kunjungans', 'siswas', 'obats'));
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
            'siswa_id' => 'required',
            'obat_id' => 'required',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required',
            'jumlah_obat' => 'required|integer',
        ]);

        Obat::find($request->obat_id)->decrement('jumlah_stok', $request->jumlah_obat);
        Kunjungan::create($data);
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
    public function edit(Kunjungan $kunjungan)
    {
        $siswas = Siswa::all();
        $obats = Obat::all();
        return view('kunjungan.edit', compact('kunjungan', 'siswas', 'obats'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kunjungan $kunjungan)
    {
        $data = $request->validate([
            'siswa_id' => 'required',
            'obat_id' => 'required',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required',
            'jumlah_obat' => 'required|integer',
        ]);

        $kunjungan->update($data);
        return redirect()->route('kunjungan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();
        return back();
    }
}
