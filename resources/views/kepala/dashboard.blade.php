@extends('layouts.kepala')

@section('title', 'Dashboard Kepala Perpustakaan')

@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Dashboard Kepala Perpustakaan</h2>
        <span class="text-muted">Halo, {{ $kepala->nama ?? 'Kepala' }}</span>
    </div>

    <!-- Statistik Cepat -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-people fs-1 text-primary"></i>
                    <h5 class="mt-2">Total Anggota</h5>
                    <h3 class="fw-bold">{{ $totalAnggota ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-journal-text fs-1 text-success"></i>
                    <h5 class="mt-2">Peminjaman Aktif</h5>
                    <h3 class="fw-bold">{{ $totalPeminjamanAktif ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-arrow-counterclockwise fs-1 text-warning"></i>
                    <h5 class="mt-2">Peminjaman Selesai</h5>
                    <h3 class="fw-bold">{{ $totalPeminjamanSelesai ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-printer fs-1 text-danger"></i>
                    <h5 class="mt-2">Cetak Laporan</h5>
                    <h3 class="fw-bold"><a href="{{ route('kepala.peminjaman.cetak') }}" class="text-decoration-none">Go</a></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Peminjaman Terbaru -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <i class="bi bi-clock-history"></i> Riwayat Peminjaman Terbaru
        </div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Anggota</th>
                        <th>Email</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat ?? [] as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->anggota_nama ?? '-' }}</td>
                        <td>{{ $item->anggota_email ?? '-' }}</td>
                        <td>{{ $item->buku_judul ?? '-' }}</td>
                        <td>{{ $item->buku_pengarang ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
                        <td>
                            @if(strtolower($item->status) == 'dipinjam')
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            @else
                                <span class="badge bg-success">Dikembalikan</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada riwayat peminjaman</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
