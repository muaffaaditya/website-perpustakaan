@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Buku</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahBukuModal">
        <i class="bi bi-plus-circle"></i> Tambah Buku
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
            <tr class="text-center">
                <th>No</th>
                <th>Judul Buku</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($buku as $index => $item)
            <tr id="row-{{ $item->id }}">
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->judul }}</td>
                <td>{{ $item->pengarang }}</td>
                <td>{{ $item->penerbit }}</td>
                <td class="text-center">{{ $item->tahun_terbit }}</td>
                <td class="text-center">{{ $item->stok }}</td>
                <td class="text-center">
                    <!-- Tombol Edit -->
                    <button class="btn btn-sm btn-warning" 
                        data-bs-toggle="modal" 
                        data-bs-target="#editBukuModal" 
                        data-id="{{ $item->id }}" 
                        data-judul="{{ $item->judul }}"
                        data-pengarang="{{ $item->pengarang }}"
                        data-penerbit="{{ $item->penerbit }}"
                        data-tahun="{{ $item->tahun_terbit }}"
                        data-stok="{{ $item->stok }}">
                        <i class="bi bi-pencil-square"></i> Edit
                    </button>

                    <!-- Tombol Hapus -->
                    <form action="{{ route('admin.buku.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data buku.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Tambah Buku -->
<div class="modal fade" id="tambahBukuModal" tabindex="-1" aria-labelledby="tambahBukuLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.buku.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="tambahBukuLabel">Tambah Buku</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label>Judul Buku</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Pengarang</label>
                <input type="text" name="pengarang" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Penerbit</label>
                <input type="text" name="penerbit" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" required>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Buku -->
<div class="modal fade" id="editBukuModal" tabindex="-1" aria-labelledby="editBukuLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editBukuForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title" id="editBukuLabel">Edit Buku</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label>Judul Buku</label>
                <input type="text" name="judul" id="editJudul" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Pengarang</label>
                <input type="text" name="pengarang" id="editPengarang" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Penerbit</label>
                <input type="text" name="penerbit" id="editPenerbit" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit" id="editTahun" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" id="editStok" class="form-control" required>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Script untuk mengisi modal Edit -->
<script>
const editModal = document.getElementById('editBukuModal');
editModal.addEventListener('show.bs.modal', event => {
    const button = event.relatedTarget;

    const id = button.getAttribute('data-id');
    const judul = button.getAttribute('data-judul');
    const pengarang = button.getAttribute('data-pengarang');
    const penerbit = button.getAttribute('data-penerbit');
    const tahun = button.getAttribute('data-tahun');
    const stok = button.getAttribute('data-stok');

    const form = document.getElementById('editBukuForm');
    form.action = `/admin/buku/${id}`; // Sesuaikan route

    document.getElementById('editJudul').value = judul;
    document.getElementById('editPengarang').value = pengarang;
    document.getElementById('editPenerbit').value = penerbit;
    document.getElementById('editTahun').value = tahun;
    document.getElementById('editStok').value = stok;
});
</script>
@endsection
