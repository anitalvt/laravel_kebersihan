<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\DetailPenilaian;
use Carbon\Carbon;

class PenilaianSeeder extends Seeder
{
    public function run(): void
    {
        $semuaKelas = Kelas::all();
        $semuaKriteria = Kriteria::all();

        foreach ($semuaKelas as $kelas) {
            // Kita bikin nilai acak antara 75 sampai 95
            $rataRata = rand(75, 95);

            $penilaian = Penilaian::create([
                'kelas_id' => $kelas->id,
                'user_id' => 1, // Asumsi ID Admin/User login adalah 1
                'rate' => $rataRata,
                'status' => $rataRata >= 85 ? 'Sangat Bersih' : 'Cukup Bersih',
                'created_at' => Carbon::now(),
            ]);

            foreach ($semuaKriteria as $kriteria) {
                DetailPenilaian::create([
                    'penilaian_id' => $penilaian->id,
                    'kriteria_id' => $kriteria->id,
                    'skor' => rand($rataRata - 5, $rataRata + 5),
                ]);
            }
        }
    }
}