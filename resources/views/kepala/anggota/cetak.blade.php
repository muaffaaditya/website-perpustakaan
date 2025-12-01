@extends('layouts.kepala')

@section('title', 'Laporan Anggota')

@section('content')
<style>
    @media print {
        body { margin: 20px; font-size: 12pt; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px 12px; border: 1px solid #000; }
        h3, p { text-align: center; }
    }
</style>

<div class="container mt-4">
    <h3 class="mb-1">Laporan Anggota</h3>
    <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d-m-Y') }}</p>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Tanggal Daftar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($anggota as $i => $a)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $a->nama }}</td>
                    <td>{{ $a->email }}</td>
                    <td>{{ $a->created_at->format('d-m-Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    window.onload = function() {
        window.print();
    }
</script>
@endsection
