<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::all();
        return view('kriteria.index', compact('kriteria'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required|unique:kriterias,nama_kriteria',
        ]);

        Kriteria::create([
            'nama_kriteria' => $request->nama_kriteria
        ]);

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->delete();

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil dihapus!');
    }

public function update(Request $request, $id)
{
    // 1. Validasi input 
    $request->validate([
        'nama_kriteria' => 'required|unique:kriterias,nama_kriteria,' . $id,
    ]);

    // 2. Cari datanya berdasarkan ID
    $kriteria = \App\Models\Kriteria::findOrFail($id);

    // 3. Update datanya
    $kriteria->update([
        'nama_kriteria' => $request->nama_kriteria
    ]);

    // 4. Balikkan ke halaman kriteria dengan pesan sukses
    return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil diperbarui!');
}
}