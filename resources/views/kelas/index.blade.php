@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h4 class="fw-bold text-navy mb-0 text-uppercase">Manajemen Data Kelas</h4>
            <p class="text-muted small">Total: <span class="badge bg-navy">{{ $kelas->count() }}</span> Rombongan Belajar</p>
        </div>
        <div class="col-md-6 text-md-end">
            @role('admin')
            <button class="btn btn-navy shadow-sm px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-circle me-2"></i> TAMBAH KELAS
            </button>
            @endrole
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f8f9fa;">
                    <tr class="text-navy small fw-bold text-center">
                        <th class="ps-4 py-3 text-start">NO</th>
                        <th class="text-start">NAMA KELAS</th>
                        <th class="text-start">WALI KELAS</th>
                        <th>STATUS HARI INI</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kelas as $index => $item)
                    <tr>
                        <td class="ps-4 text-muted small text-center">{{ $index + 1 }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $item->nama_kelas }}</div>
                        </td>
                        <td class="text-secondary small">{{ $item->wali_kelas }}</td>
                        
                        <td class="text-center">
                            @php
    // 1. Cek status HARI INI dengan cara yang lebih akurat
    $sudahDinilaiHariIni = $item->penilaians()
        ->whereDate('created_at', \Carbon\Carbon::today())
        ->first();

    // 2. Ambil penilaian paling terakhir (tanpa batas waktu) untuk tombol LIHAT
    // Supaya tombol Mata tetap muncul meskipun penilaiannya dilakukan kemarin
    $penilaianTerakhir = $item->penilaians->sortByDesc('created_at')->first();
@endphp
                            @if($sudahDinilaiHariIni)
                                <span class="badge rounded-pill bg-success-subtle text-success px-3">
                                    <i class="bi bi-check-circle-fill me-1"></i> SELESAI
                                </span>
                            @else
                                <span class="badge rounded-pill bg-danger-subtle text-danger px-3">
                                    <i class="bi bi-x-circle-fill me-1"></i> BELUM
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="btn-group shadow-sm">
                                {{-- BUTTON LIHAT --}}
                                @if($penilaianTerakhir)
                                    <a href="{{ route('penilaian.show', $penilaianTerakhir->id) }}" class="btn btn-sm btn-white border px-3 text-info" title="Lihat Rincian">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                @else
                                    <button class="btn btn-sm btn-white border px-3 text-muted" disabled title="Belum ada penilaian">
                                        <i class="bi bi-eye-slash"></i>
                                    </button>
                                @endif

                                @role('admin')
                                {{-- BUTTON EDIT --}}
                                <button class="btn btn-sm btn-white border px-3" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEdit"
                                        data-id="{{ $item->id }}"
                                        data-nama="{{ $item->nama_kelas }}"
                                        data-wali="{{ $item->wali_kelas }}">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </button>

                                {{-- BUTTON HAPUS --}}
                                <form action="{{ route('kelas.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kelas {{ $item->nama_kelas }}?')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-white border px-3">
                                        <i class="bi bi-trash3-fill text-danger"></i>
                                    </button>
                                </form>
                                @endrole
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-navy text-white">
                <h5 class="modal-title fw-bold">TAMBAH KELAS</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('kelas.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control" placeholder="Kelas" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Wali Kelas</label>
                        <input type="text" name="wali_kelas" class="form-control" placeholder="Nama Guru" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">BATAL</button>
                    <button type="submit" class="btn btn-navy px-4">SIMPAN</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL EDIT --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">EDIT DATA KELAS</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditKelas" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Nama Kelas</label>
                        <input type="text" name="nama_kelas" id="edit_nama_kelas" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small mb-1">Wali Kelas</label>
                        <input type="text" name="wali_kelas" id="edit_wali_kelas" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">BATAL</button>
                    <button type="submit" class="btn btn-primary px-4">UPDATE DATA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const modalEdit = document.getElementById('modalEdit');
    if (modalEdit) {
        modalEdit.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nama = button.getAttribute('data-nama');
            const wali = button.getAttribute('data-wali');

            const form = modalEdit.querySelector('#formEditKelas');
            const inputNama = modalEdit.querySelector('#edit_nama_kelas');
            const inputWali = modalEdit.querySelector('#edit_wali_kelas');

            form.action = `/kelas/${id}`;
            inputNama.value = nama;
            inputWali.value = wali;
        });
    }
</script>

<style>
    .text-navy { color: #001f3f; }
    .bg-navy { background: #001f3f; color: white; }
    .btn-navy { background: #001f3f; color: white; border-radius: 4px; }
    .btn-navy:hover { background: #003366; color: white; }
    .btn-white { background: white; border-radius: 4px; }
    .bg-success-subtle { background-color: #d1e7dd; color: #0f5132 !important; }
    .bg-danger-subtle { background-color: #f8d7da; color: #842029 !important; }
</style>
@endsection