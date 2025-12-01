<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KepalaPerpustakaanPeminjamanController extends Controller
{
    // Menampilkan daftar peminjaman
    public function index(Request $request)
    {
        $query = DB::table('peminjaman')
            ->join('anggota', 'peminjaman.anggota_id', '=', 'anggota.id')
            ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
            ->select(
                'peminjaman.*',
                'anggota.nama as anggota_nama',
                'buku.judul as buku_judul'
            );

        // Filter berdasarkan request
        if ($request->anggota_id) {
            $query->where('peminjaman.anggota_id', $request->anggota_id);
        }
        if ($request->buku_id) {
            $query->where('peminjaman.buku_id', $request->buku_id);
        }
        if ($request->status) {
            $query->where('peminjaman.status', $request->status);
        }

        $peminjaman = $query->orderBy('peminjaman.tanggal_pinjam', 'desc')->get();
        $anggota = DB::table('anggota')->orderBy('nama')->get();
        $buku = DB::table('buku')->orderBy('judul')->get();

        // Cek apakah request untuk cetak
        if ($request->has('cetak')) {
            // Kirim ke blade cetak (gunakan layout kepala atau layout minimal)
            return view('kepala.peminjaman', compact('peminjaman', 'anggota', 'buku'))
                ->with('cetak', true);
        }

        return view('kepala.peminjaman', compact('peminjaman', 'anggota', 'buku'));
    }

    // Fungsi cetak laporan
    public function cetak(Request $request)
    {
        // Ambil data peminjaman sama seperti index
        $query = DB::table('peminjaman')
            ->join('anggota', 'peminjaman.anggota_id', '=', 'anggota.id')
            ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
            ->select(
                'peminjaman.*',
                'anggota.nama as anggota_nama',
                'buku.judul as buku_judul'
            );

        if ($request->anggota_id) {
            $query->where('peminjaman.anggota_id', $request->anggota_id);
        }
        if ($request->buku_id) {
            $query->where('peminjaman.buku_id', $request->buku_id);
        }
        if ($request->status) {
            $query->where('peminjaman.status', $request->status);
        }

        $peminjaman = $query->orderBy('peminjaman.tanggal_pinjam', 'desc')->get();

        // Kembali ke blade yang sama tapi dengan flag cetak
        $anggota = DB::table('anggota')->orderBy('nama')->get();
        $buku = DB::table('buku')->orderBy('judul')->get();

        return view('kepala.peminjaman', compact('peminjaman', 'anggota', 'buku'))
            ->with('cetak', true);
    }
}
