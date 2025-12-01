@extends('layouts.kepala')

@section('title', 'Peminjaman Buku')

@section('content')
@if(!request()->routeIs('kepala.peminjaman.cetak'))
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Daftar Peminjaman</h5>
    </div>
    <div class="card-body">
        <!-- Filter peminjaman -->
        <form method="GET" action="{{ route('kepala.peminjaman') }}" class="row g-2 mb-4">
            <div class="col-md-3">
                <select name="anggota_id" class="form-select">
                    <option value="">Filter Anggota</option>
                    @foreach($anggota as $a)
                        <option value="{{ $a->id }}" {{ request('anggota_id') == $a->id ? 'selected' : '' }}>
                            {{ $a->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="buku_id" class="form-select">
                    <option value="">Filter Buku</option>
                    @foreach($buku as $b)
                        <option value="{{ $b->id }}" {{ request('buku_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->judul }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Filter Status</option>
                    <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="Kembali" {{ request('status') == 'Kembali' ? 'selected' : '' }}>Kembali</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit">Filter</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('kepala.peminjaman') }}" class="btn btn-secondary w-100">Reset</a>
            </div>
        </form>

        <!-- Tabel daftar peminjaman -->
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $i => $p)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $p->anggota_nama }}</td>
                        <td>{{ $p->buku_judul }}</td>
                        <td>{{ $p->tanggal_pinjam }}</td>
                        <td>{{ $p->tanggal_kembali }}</td>
                        <td>{{ $p->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data peminjaman</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Tombol cetak laporan -->
        <a href="{{ route('kepala.peminjaman.cetak', request()->all()) }}" target="_blank" class="btn btn-success mt-3">
            <i class="bi bi-printer"></i> Cetak Laporan
        </a>
    </div>
</div>
@else
<!-- Tampilan cetak: hanya judul + tanggal + tabel -->
<div class="container mt-4">
    <h3 class="mb-1 text-center">Laporan Peminjaman Buku</h3>
    <p class="text-center">Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d-m-Y') }}</p>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->anggota_nama }}</td>
                    <td>{{ $p->buku_judul }}</td>
                    <td>{{ $p->tanggal_pinjam }}</td>
                    <td>{{ $p->tanggal_kembali }}</td>
                    <td>{{ $p->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Cetak otomatis -->
<script>
    window.onload = function() {
        window.print();
    }
</script>
@endif
@endsection
