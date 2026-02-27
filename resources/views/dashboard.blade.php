@extends('layouts.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid">
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card p-3 border-0 shadow-sm border-start border-4 border-primary">
                <small class="text-muted fw-bold">TOTAL KELAS</small>
                <h2 class="fw-bold mb-0">{{ $totalKelas }}</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-0 shadow-sm border-start border-4 border-success">
                <small class="text-muted fw-bold">RATA-RATA SEKOLAH</small>
                <h2 class="fw-bold mb-0 text-success">{{ number_format($rataRataSekolah, 1) }}%</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-0 shadow-sm border-start border-4 border-warning">
                <small class="text-muted fw-bold">KONDISI</small>
                <h2 class="fw-bold mb-0 text-warning">{{ $rataRataSekolah > 80 ? 'Optimal' : 'Waspada' }}</h2>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4 mb-4">
        <h6 class="fw-bold text-navy mb-4">GRAFIK RATA-RATA KEBERSIHAN KELAS</h6>
        <div style="height: 300px;">
            <canvas id="cleaningChart"></canvas>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-navy">RANKING KELAS</h6>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <tbody>
                            @foreach($rankingKelas as $index => $rank)
                            <tr>
                                <td class="ps-3">#{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $rank->kelas->nama_kelas }}</td>
                                <td>{{ number_format($rank->average_rate, 1) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('cleaningChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($rankingKelas->pluck('kelas.nama_kelas')) !!},
                datasets: [{
                    label: 'Skor Kebersihan',
                    data: {!! json_encode($rankingKelas->pluck('average_rate')) !!},
                    backgroundColor: '#001f3f'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, max: 100 } }
            }
        });
    });
</script>
@endsection