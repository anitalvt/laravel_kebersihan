@extends('layouts.app')

@section('content')
<div class="container-fluid pb-5">
    <form action="{{ route('penilaian.store') }}" method="POST" id="pemeriksaanForm">
        @csrf
        
        <div class="row sticky-top bg-f8 pt-2 pb-3 shadow-sm" style="z-index: 10; background: #f8f9fa;">
            <div class="col-12 d-flex justify-content-between align-items-center bg-white p-3 border-start border-4 border-primary">
                <div>
                    <h5 class="fw-bold mb-0 text-navy">INSTRUMEN PEMERIKSAAN</h5>
                    <small class="text-muted text-uppercase">Input Realtime & Otomatis</small>
                </div>
                <div class="text-end">
                    <span class="d-block small fw-bold text-muted">SKOR AKHIR</span>
                    <h2 class="fw-bold text-primary mb-0" id="liveTotal">0</h2>
                </div>
            </div>
        </div>

        <div class="row mt-4 g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <label class="fw-bold mb-3 text-dark"><i class="bi bi-door-closed-fill me-2"></i>OBJEK KELAS</label>
                        <select name="kelas_id" class="form-select form-select-lg border-2" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                        <div class="mt-4 p-3 bg-light border-start border-3 border-warning small">
                            <strong>Instruksi:</strong> Berikan nilai 0-100 untuk setiap kriteria di samping. Sistem akan menghitung rata-rata secara otomatis.
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="row g-3">
                    @foreach($kriteria as $item)
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm card-kriteria">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between mb-3">
                                    <h6 class="fw-bold text-navy mb-0">{{ strtoupper($item->nama_kriteria) }}</h6>
                                    <span class="badge bg-light text-dark border badge-skor" id="label-{{ $item->id }}">0</span>
                                </div>
                                <input type="range" name="skor[{{ $item->id }}]" class="form-range slider-penilaian" min="0" max="100" value="0" data-id="{{ $item->id }}">
                                <div class="d-flex justify-content-between small text-muted mt-2">
                                    <span>Buruk</span>
                                    <span>Sempurna</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-5 d-flex gap-2">
                    <button type="submit" class="btn btn-navy btn-lg flex-grow-1 fw-bold shadow">
                        <i class="bi bi-cloud-arrow-up-fill me-2"></i>SIMPAN DATA PENILAIAN
                    </button>
                    <a href="/dashboard" class="btn btn-light btn-lg border shadow-sm">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .text-navy { color: #001f3f; }
    .btn-navy { background: #001f3f; color: white; border-radius: 8px; }
    .btn-navy:hover { background: #003366; color: white; }
    
    .card-kriteria { 
        transition: 0.3s; 
        border-bottom: 3px solid transparent !important; 
    }
    .card-kriteria:focus-within { 
        border-bottom: 3px solid #ffcc00 !important; 
        transform: translateY(-5px);
    }

    /* Kustom Slider */
    .slider-penilaian::-webkit-slider-thumb { background: #001f3f; }
    .slider-penilaian::-moz-range-thumb { background: #001f3f; }
    
    .badge-skor { font-size: 1rem; width: 45px; }

    @media (max-width: 768px) {
        .sticky-top { top: 0; }
        .card-body { padding: 1.5rem; }
    }
</style>

<script>
    document.querySelectorAll('.slider-penilaian').forEach(slider => {
        slider.addEventListener('input', function() {
            // Update label skor per kriteria
            const id = this.getAttribute('data-id');
            document.getElementById('label-' + id).innerText = this.value;
            
            // Hitung Rata-rata Live
            calculateAverage();
        });
    });

    function calculateAverage() {
        const allSliders = document.querySelectorAll('.slider-penilaian');
        let total = 0;
        allSliders.forEach(s => total += parseInt(s.value));
        
        const avg = Math.round(total / allSliders.length);
        const display = document.getElementById('liveTotal');
        
        display.innerText = avg;
        
        // Ubah warna skor berdasarkan nilai
        if(avg >= 80) display.className = 'fw-bold text-success mb-0';
        else if(avg >= 60) display.className = 'fw-bold text-warning mb-0';
        else display.className = 'fw-bold text-danger mb-0';
    }
</script>
@endsection