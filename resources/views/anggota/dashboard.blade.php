@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h3 class="mb-1">Dashboard Perpustakaan</h3>
                    <p class="text-muted mb-0">Selamat Datang, {{ $anggota->nama }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Box yang Tidak Bisa Diklik -->
<h5 class="mb-3">Box Informasi</h5>
<div class="row text-center mb-4">
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <i class="bi bi-book fs-1 text-success"></i>
                <h5 class="mt-2">Total Buku</h5>
                <p class="text-muted mb-0">{{ $totalBuku ?? 0 }} Buku</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <i class="bi bi-journal-check fs-1 text-primary"></i>
                <h5 class="mt-2">Sedang Dipinjam</h5>
                <p class="text-muted mb-0">{{ $totalDipinjam ?? 0 }} Buku</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <i class="bi bi-clock-history fs-1 text-warning"></i>
                <h5 class="mt-2">Riwayat Transaksi</h5>
                <p class="text-muted mb-0">{{ $totalRiwayat ?? 0 }} Transaksi</p>
            </div>
        </div>
    </div>
</div>

<!-- Box Menu Cepat -->
<h5 class="mb-3">Box Menu Cepat</h5>
<div class="row">
    <div class="col-md-4 mb-3">
        <a href="{{ route('peminjaman.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 h-100 hover-shadow">
                <div class="card-body text-center">
                    <i class="bi bi-book fs-1 text-primary"></i>
                    <h5 class="mt-2">Peminjaman Buku</h5>
                    <p class="text-muted">Lihat & pinjam koleksi buku</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4 mb-3">
        <a href="{{ route('riwayat.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 h-100 hover-shadow">
                <div class="card-body text-center">
                    <i class="bi bi-clock-history fs-1 text-success"></i>
                    <h5 class="mt-2">Riwayat</h5>
                    <p class="text-muted">Pantau transaksi peminjaman</p>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4 mb-3">
        <a href="{{ route('kontak') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 h-100 hover-shadow">
                <div class="card-body text-center">
                    <i class="bi bi-telephone fs-1 text-danger"></i>
                    <h5 class="mt-2">Kontak</h5>
                    <p class="text-muted">Hubungi pengelola perpustakaan</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
