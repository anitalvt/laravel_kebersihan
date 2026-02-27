<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Pastikan ini ada
use Spatie\Permission\Models\Role; // INI YANG PENTING!
use Illuminate\Support\Facades\Hash; // Tambahin ini juga buat aman

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Bikin Role
// Gunakan firstOrCreate biar gak bentrok
$adminRole = Role::firstOrCreate(['name' => 'admin']);
$guruRole  = Role::firstOrCreate(['name' => 'guru']);
$siswaRole = Role::firstOrCreate(['name' => 'siswa']);

    // 2. Bikin Akun Admin (Email & Pass tentuin di sini!)
    $admin = User::create([
        'name' => 'Admin',
        'email' => 'admin@gmail.com',
        'password' => bcrypt('password123'), // Ini passwordnya
    ]);
    $admin->assignRole($adminRole);

    // 3. Bikin Akun Guru
    $guru = User::create([
        'name' => 'Guru',
        'email' => 'guru@gmail.com',
        'password' => bcrypt('password123'),
    ]);
    $guru->assignRole($guruRole);

    // Di file RolePermissionSeeder.php bagian akun siswa
$siswa = User::create([
    'name' => 'Siswa', // Ganti 'Siswa Anita' jadi 'Siswa' saja jika ingin konsisten
    'email' => 'siswa@gmail.com',
    'password' => bcrypt('password123'),
]);
$siswa->assignRole($siswaRole);
}
}
