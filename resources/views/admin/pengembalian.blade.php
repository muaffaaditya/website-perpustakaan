@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <h3>Pengembalian Buku</h3>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Email</th>
                <th>No. Telepon</th>
                <th>Judul Buku</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $item)
            <tr class="text-center">
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->anggota_nama }}</td>
                <td>{{ $item->anggota_email }}</td>
                <td>{{ $item->no_telepon }}</td>
                <td>{{ $item->buku_judul }}</td>
                <td>{{ $item->buku_pengarang }}</td>
                <td>{{ $item->buku_penerbit }}</td>
                <td>{{ $item->buku_tahun }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}</td>
                <td>
                    @if($item->status == 'Dipinjam')
                        <span class="badge bg-warning text-dark">{{ $item->status }}</span>
                    @else
                        <span class="badge bg-success">{{ $item->status }}</span>
                    @endif
                </td>
                <td>
                    @if($item->status == 'Dipinjam')
                    <form action="{{ route('admin.pengembalian.kembalikan', $item->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success">
                            <i class="bi bi-arrow-return-left"></i> Kembalikan
                        </button>
                    </form>
                    @else
                        <button class="btn btn-sm btn-secondary" disabled>Sudah Kembali</button>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="12" class="text-center">Tidak ada data peminjaman.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
