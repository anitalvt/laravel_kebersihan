<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\KriteriaController;

// 1. Jalur Utama
Route::get('/', function () {
    return redirect('/login');
});

// 2. Auth System
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Group Login (Semua User yang sudah masuk)
Route::middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', function () {
        $totalKelas = \App\Models\Kelas::count();
        $rataRataSekolah = \App\Models\Penilaian::avg('rate') ?? 0;
        $rankingKelas = \App\Models\Penilaian::with('kelas')
            ->select('kelas_id', \DB::raw('AVG(rate) as average_rate'))
            ->groupBy('kelas_id')
            ->orderBy('average_rate', 'desc')
            ->get();
        $latestPenilaian = \App\Models\Penilaian::with('kelas')->latest()->take(5)->get();

        return view('dashboard', compact('totalKelas', 'rataRataSekolah', 'rankingKelas', 'latestPenilaian'));
    })->name('dashboard');

    // --- FITUR PENILAIAN ---
    Route::get('/input-nilai', [PenilaianController::class, 'create'])->name('penilaian.create');
    Route::post('/simpan-nilai', [PenilaianController::class, 'store'])->name('penilaian.store');
    
    // Rute ini yang dipanggil oleh tombol "Mata" di Index Kelas
    // Mengarah ke PenilaianController@show
    Route::get('/penilaian/detail/{id}', [PenilaianController::class, 'show'])->name('penilaian.show');

    // --- FITUR DATA KELAS ---
    // Pastikan rute Resource Kelas tersedia untuk semua role yang login
    Route::resource('kelas', KelasController::class);
});

// 4. Khusus Admin (Manajemen Kriteria)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('kriteria', KriteriaController::class);
});