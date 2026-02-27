<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KebersihanController extends Controller
{
    public function dashboard()
{
    $rataRataSemua = Penilaian::avg('rate');
    
    $rankingKelas = Kelas::withAvg('penilaian', 'rate')
                    ->orderBy('penilaian_avg_rate', 'desc')
                    ->get();

    return view('dashboard', compact('rataRataSemua', 'rankingKelas'));
}
}
