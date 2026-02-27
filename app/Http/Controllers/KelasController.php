<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        // Ambil data kelas beserta penilaians-nya
        $kelas = Kelas::with('penilaians')->get();
        return view('kelas.index', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama_kelas' => 'required', 'wali_kelas' => 'required']);
        Kelas::create($request->all());
        return back()->with('success', 'Kelas berhasil ditambah!');
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->update($request->all());
        return back()->with('success', 'Kelas berhasil diupdate!');
    }

    public function destroy($id)
    {
        Kelas::destroy($id);
        return back()->with('success', 'Kelas berhasil dihapus!');
    }
}