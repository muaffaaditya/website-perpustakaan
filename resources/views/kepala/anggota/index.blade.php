@extends('layouts.kepala')

@section('title', 'Daftar Anggota')

@section('content')
@if(!request()->routeIs('kepala.anggota.cetak'))
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Daftar Anggota</h5>
    </div>
    <div class="card-body">
        <!-- Filter -->
        <form method="GET" action="{{ route('kepala.anggota.index') }}" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="nama" class="form-control" placeholder="Cari nama anggota" value="{{ request('nama') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit">Filter</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('kepala.anggota.index') }}" class="btn btn-secondary w-100">Reset</a>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('kepala.anggota.cetak', request()->all()) }}" target="_blank" class="btn btn-success">
                    <i class="bi bi-printer"></i> Cetak Laporan
                </a>
            </div>
        </form>

        <!-- Tabel anggota -->
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anggota as $i => $a)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $a->nama }}</td>
                        <td>{{ $a->email }}</td>
                        <td>{{ $a->created_at->format('d-m-Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada anggota</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
