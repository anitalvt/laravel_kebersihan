<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
 public function run(): void
{
    $tingkat = ['10', '11', '12'];
    $jurusan = ['RPL', 'TKJ', 'ATPH', 'TAV'];
    
    foreach ($tingkat as $t) {
        foreach ($jurusan as $j) {
            for ($i = 1; $i <= 4; $i++) {
                \App\Models\Kelas::updateOrCreate([
                    'nama_kelas' => "$t $j $i",
                    'wali_kelas' => "Bpk/Ibu Guru $j $i"
                ]);
            }
        }
    }
    
    // Kriteria juga otomatis biar muncul di penilaian
    $kriteria = ['Kebersihan Lantai', 'Kerapihan Meja', 'Kaca Jendela', 'Tempat Sampah'];
    foreach ($kriteria as $k) {
        \App\Models\Kriteria::updateOrCreate(['nama_kriteria' => $k]);
    }
}
}
