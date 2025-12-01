<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Buku;

class RiwayatController extends Controller
{
    // Menampilkan riwayat peminjaman
    public function index(Request $request)
    {
        $anggota_id = $request->session()->get('anggota_id');

        // Ambil semua peminjaman anggota beserta data buku
        $riwayat = DB::table('peminjaman')
            ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
            ->where('peminjaman.anggota_id', $anggota_id)
            ->select(
                'peminjaman.id as peminjaman_id',
                'buku.judul',
                'buku.pengarang',
                'buku.penerbit',
                'buku.tahun_terbit',
                'peminjaman.tanggal_pinjam',
                'peminjaman.tanggal_kembali',
                'peminjaman.no_telepon',
                'peminjaman.status'
            )
            ->orderBy('peminjaman.created_at', 'desc')
            ->get();

        return view('anggota.riwayat', compact('riwayat'));
    }

    // Kembalikan buku
    public function kembalikan(Request $request, $id)
    {
        $peminjaman = DB::table('peminjaman')->where('id', $id)->first();
        if (!$peminjaman) {
            return redirect()->back()->with('error', 'Peminjaman tidak ditemukan.');
        }

        // Update status menjadi 'Kembali'
        DB::table('peminjaman')->where('id', $id)->update([
            'status' => 'Kembali',
            'updated_at' => now(),
        ]);

        // Tambahkan stok buku kembali
        DB::table('buku')->where('id', $peminjaman->buku_id)->increment('stok', 1);

        return redirect()->back()->with('success', 'Buku berhasil dikembalikan.');
    }
}
