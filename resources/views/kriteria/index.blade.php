@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6 text-center text-md-start">
            <h4 class="fw-bold text-navy mb-1 text-uppercase">Parameter Kriteria</h4>
            <p class="text-muted small mb-0">Kelola aspek penilaian kebersihan SMKN 1 Maja</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            {{-- CUMA ADMIN YANG BISA TAMBAH --}}
            @role('admin')
            <button class="btn btn-navy shadow-sm px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#modalKriteria">
                <i class="bi bi-plus-circle me-2"></i> TAMBAH KRITERIA
            </button>
            @endrole
        </div>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="bg-light">
                    <tr class="text-navy small fw-bold">
                        <th class="ps-4 py-3 text-start" width="10%">NO</th>
                        <th class="text-start">NAMA KRITERIA</th>
                        <th width="20%">BOBOT NILAI</th>
                        @role('admin')
                        <th width="20%">AKSI</th>
                        @endrole
                    </tr>
                </thead>
                <tbody>
                    @forelse($kriteria as $index => $k)
                    <tr>
                        <td class="ps-4 text-start text-muted">{{ $index + 1 }}</td>
                        <td class="text-start fw-bold text-dark">{{ $k->nama_kriteria }}</td>
                        <td><span class="badge bg-info px-3">Default (100)</span></td>
                        
                        @role('admin')
                        <td>
                            <div class="btn-group gap-1">
                                <button type="button" 
        class="btn btn-sm btn-outline-primary border-0 bg-light" 
        onclick="openEditModal({{ $k->id }}, '{{ $k->nama_kriteria }}')">
    <i class="bi bi-pencil-square"></i>
</button>
                                <form action="{{ route('kriteria.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kriteria ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0 bg-light"><i class="bi bi-trash3"></i></button>
                                </form>
                            </div>
                        </td>
                        @endrole
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-5 text-muted">Belum ada kriteria penilaian.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="modalKriteria" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-navy text-white">
                <h5 class="modal-title fw-bold">Tambah Kriteria Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('kriteria.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kriteria</label>
                        <input type="text" name="nama_kriteria" class="form-control" placeholder="Contoh: Kebersihan Kaca" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-navy">Simpan Kriteria</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="modalEditKriteria" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">Edit Kriteria</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditKriteria" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kriteria</label>
                        <input type="text" name="nama_kriteria" id="edit_nama_kriteria" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<style>
    .text-navy { color: #001f3f; }
    .btn-navy { background: #001f3f; color: white; border-radius: 4px; }
    .bg-navy { background: #001f3f; color: white; }
</style>
@endsection
<script>
    function openEditModal(id, nama) {
        // 1. Atur alamat URL form editnya (biar ngarah ke ID yang bener)
        document.getElementById('formEditKriteria').action = '/kriteria/' + id;
        
        // 2. Masukin nama kriteria lama ke dalam kotak input modal
        document.getElementById('edit_nama_kriteria').value = nama;
        
        // 3. Perintah buat buka modal Edit
        var myModal = new bootstrap.Modal(document.getElementById('modalEditKriteria'));
        myModal.show();
    }
</script>