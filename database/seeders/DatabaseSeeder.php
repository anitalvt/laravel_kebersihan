<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\DetailPenilaian; // INI YANG PENTING, PASTIKAN ADA!
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Jalankan Seeder Role dulu biar user dapet role
        $this->call(RolePermissionSeeder::class);

        // 2. Buat Data Master Kelas (Tambahkan wali_kelas biar gak error)
$dataKelas = [
    ['nama' => 'X - RPL 1', 'wali' => 'Bpk. Ahmad'],
    ['nama' => 'X - TAV 2', 'wali' => 'Ibu Siti'],
    ['nama' => 'XI - RPL 1', 'wali' => 'Ibu Anita'],
    ['nama' => 'XII - ATPH 1', 'wali' => 'Bpk. Budi'],
];

foreach ($dataKelas as $d) {
    Kelas::firstOrCreate(
        ['nama_kelas' => $d['nama']],
        ['wali_kelas' => $d['wali']] // Ini biar kolom wali_kelas terisi!
    );
}

        // 3. Buat Data Master Kriteria (Biar tabel kriteria gak 0)
        $dataKriteria = ['Lantai', 'Dinding', 'Langit-langit', 'Meja Kursi'];
        foreach ($dataKriteria as $nama) {
            Kriteria::firstOrCreate(['nama_kriteria' => $nama]);
        }

        // 4. Ambil Admin buat jadi penginput
        $admin = User::where('email', 'admin@gmail.com')->first();

        // 5. Buat Penilaian Sampel untuk setiap kelas
        $semuaKelas = Kelas::all();
        $semuaKriteria = Kriteria::all();

        foreach ($semuaKelas as $kelas) {
            $skor = rand(75, 95);
            $penilaian = Penilaian::create([
                'kelas_id' => $kelas->id,
                'user_id'  => $admin->id,
                'rate'     => $skor,
                'status'   => 'Selesai'
            ]);

            foreach ($semuaKriteria as $k) {
                DetailPenilaian::create([
                    'penilaian_id' => $penilaian->id,
                    'kriteria_id'  => $k->id,
                    'skor'         => rand(70, 100)
                ]);
            }
        }
    }
}