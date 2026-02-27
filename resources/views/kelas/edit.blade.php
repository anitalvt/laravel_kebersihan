<form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Kelas</label>
        <input type="text" name="nama_kelas" value="{{ $kelas->nama_kelas }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Wali Kelas</label>
        <input type="text" name="wali_kelas" value="{{ $kelas->wali_kelas }}" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">Update</button>
</form>