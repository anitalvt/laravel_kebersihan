@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 fw-bold text-dark"><i class="bi bi-pencil-fill me-2"></i> FORM INPUT PENILAIAN</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('penilaian.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold">Pilih Kelas</label>
                        <select name="kelas_id" class="form-select form-select-lg" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Skor Kebersihan (1-100)</label>
                        <input type="number" name="rate" class="form-control form-control-lg" placeholder="Contoh: 85" required>
                        <div class="form-text text-muted small">Input angka saja sesuai kondisi lapangan.</div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm">SIMPAN PENILAIAN</button>
                        <a href="/dashboard" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection