<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    // Tampilkan semua peminjaman
    public function index()
    {
        $data = DB::table('peminjaman')
            ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
            ->join('anggota', 'peminjaman.anggota_id', '=', 'anggota.id')
            ->select(
                'peminjaman.*',
                'buku.judul as buku_judul',
                'buku.pengarang as buku_pengarang',
                'buku.penerbit as buku_penerbit',
                'buku.tahun_terbit as buku_tahun',
                'anggota.nama as anggota_nama',
                'anggota.email as anggota_email'
            )
            ->orderBy('peminjaman.status', 'asc')
            ->orderBy('peminjaman.tanggal_pinjam', 'desc')
            ->get();

        return view('admin.pengembalian', compact('data'));
    }

    // Proses kembalikan buku
    public function kembalikan($id)
    {
        $peminjaman = DB::table('peminjaman')->where('id', $id)->first();

        if ($peminjaman && $peminjaman->status == 'Dipinjam') {
            // Update status peminjaman
            DB::table('peminjaman')->where('id', $id)->update([
                'status' => 'Kembali',
                'updated_at' => now(),
            ]);

            // Tambah stok buku
            DB::table('buku')->where('id', $peminjaman->buku_id)->increment('stok');

            return redirect()->route('admin.pengembalian.index')->with('success', 'Buku berhasil dikembalikan.');
        }

        return redirect()->route('admin.pengembalian.index')->with('error', 'Buku sudah dikembalikan atau data tidak ditemukan.');
    }
}
