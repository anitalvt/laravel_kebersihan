<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    public function create()
    {
        $kelas = Kelas::all();
        $kriteria = Kriteria::all();
        return view('penilaian.create', compact('kelas', 'kriteria'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'skor'     => 'required|array',
        ]);

        $totalSkor = array_sum($request->skor);
        $jumlahKriteria = count($request->skor);
        $rate = $jumlahKriteria > 0 ? $totalSkor / $jumlahKriteria : 0;

        $status = $rate >= 80 ? 'Sangat Baik' : ($rate >= 60 ? 'Cukup' : 'Kurang');

        DB::beginTransaction();
        try {
            $penilaian = Penilaian::create([
                'kelas_id' => $request->kelas_id,
                'user_id'  => auth()->id(),
                'rate'     => $rate,
                'status'   => $status,
            ]);

            foreach ($request->skor as $kriteria_id => $nilai) {
                DB::table('detail_penilaians')->insert([
                    'penilaian_id' => $penilaian->id,
                    'kriteria_id'  => $kriteria_id,
                    'skor'         => $nilai,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }

            DB::commit();
            return redirect()->route('kelas.index')->with('success', 'Penilaian Berhasil Disimpan!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $latestPenilaian = Penilaian::with(['kelas', 'details.kriteria'])->findOrFail($id);
        $kelas = $latestPenilaian->kelas;
        $detailNilai = $latestPenilaian->details; 

        return view('penilaian.detail', compact('kelas', 'latestPenilaian', 'detailNilai'));
    }
}