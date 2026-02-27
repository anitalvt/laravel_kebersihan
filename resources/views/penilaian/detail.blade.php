@extends('layouts.app')

@section('content')
<div class="container-fluid">
<div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h4 class="fw-bold text-navy mb-0 text-uppercase">Rincian Penilaian Kebersihan</h4>
            <p class="text-muted small">Kelas: <span class="badge bg-navy">{{ $kelas->nama_kelas }}</span></p>
        </div>

        <div class="col-md-6 text-md-end">
            {{-- Tombol Cetak --}}
            <button onclick="window.print()" class="btn btn-danger shadow-sm px-4 fw-bold me-1">
                <i class="bi bi-printer-fill me-2"></i> CETAK PDF
            </button>
            
            {{-- Tombol Kembali --}}
            <a href="{{ route('kelas.index') }}" class="btn btn-light border shadow-sm px-4 fw-bold d-print-none">
                <i class="bi bi-arrow-left me-2"></i> KEMBALI
            </a>
        </div>
    </div>
    

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center">
                <h6 class="text-muted fw-bold small">SKOR RATA-RATA</h6>
                <h1 class="display-4 fw-bold {{ $latestPenilaian && $latestPenilaian->rate >= 80 ? 'text-success' : 'text-warning' }}">
                    {{ $latestPenilaian ? number_format($latestPenilaian->rate, 1) : '0' }}
                </h1>
                <div class="progress mt-3" style="height: 10px;">
                    <div class="progress-bar {{ $latestPenilaian && $latestPenilaian->rate >= 80 ? 'bg-success' : 'bg-warning' }}" 
                         role="progressbar" 
                         style="width: {{ $latestPenilaian ? $latestPenilaian->rate : 0 }}%"></div>
                </div>
                <p class="mt-3 mb-0 small text-muted">Status: <strong>{{ $latestPenilaian->status ?? 'Belum Dinilai' }}</strong></p>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-navy">DATA PER KRITERIA (TERBARU)</h6>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="bg-light small fw-bold text-navy">
                            <tr>
                                <th class="ps-4">NAMA KRITERIA</th>
                                <th class="text-center">SKOR</th>
                                <th>KETERANGAN</th>
                            </tr>
                        </thead>
                        <tbody>
    @forelse($detailNilai as $detail)
    <tr>
        <td class="ps-4 fw-bold">{{ $detail->kriteria->nama_kriteria }}</td>
        <td class="text-center">
            <span class="badge {{ $detail->skor >= 80 ? 'bg-success' : 'bg-warning' }} px-3 py-2">
                {{ $detail->skor }}
            </span>
        </td>
        <td>
            @if($detail->skor >= 80)
                <span class="text-success small"><i class="bi bi-check-circle-fill me-1"></i> Sangat Baik</span>
            @else
                <span class="text-warning small"><i class="bi bi-exclamation-triangle-fill me-1"></i> Perlu Ditingkatkan</span>
            @endif
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="3" class="text-center py-5 text-muted small">Belum ada data rincian untuk penilaian ini.</td>
    </tr>
    @endforelse
</tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .text-navy { color: #001f3f; }
    .bg-navy { background: #001f3f; color: white; }
    @media print {
    .d-print-none, .sidebar, .top-bar, .btn, footer {
        display: none !important;
    }
    .main-content {
        margin-left: 0 !important;
        padding: 0 !important;
    }
}
</style>
@endsection