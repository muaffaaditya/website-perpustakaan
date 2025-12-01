@extends('layouts.app')

@section('content')
<div class="mb-4 text-center">
    <h3>Kontak Kami</h3>
    <p class="text-muted">Silakan hubungi kami melalui form berikut atau info di bawah ini.</p>
</div>

<div class="row">
    <!-- Info Kontak -->
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-telephone"></i> Telepon</h5>
                <p class="card-text">+62 812 3456 7890</p>

                <h5 class="card-title mt-3"><i class="bi bi-envelope"></i> Email</h5>
                <p class="card-text">info@perpustakaan.com</p>

                <h5 class="card-title mt-3"><i class="bi bi-geo-alt"></i> Alamat</h5>
                <p class="card-text">Jl. Contoh No.123, Kota Contoh, Indonesia</p>
            </div>
        </div>
    </div>

    <!-- Form Kontak -->
    <div class="col-md-7 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Kirim Pesan</h5>
                <form action="{{ route('kontak.kirim') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan</label>
                        <textarea class="form-control" id="pesan" name="pesan" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Kirim</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
