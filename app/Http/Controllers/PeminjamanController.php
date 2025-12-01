<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Buku;

class PeminjamanController extends Controller
{
    // Menampilkan daftar buku
    public function index(Request $request)
    {
        $buku = Buku::all(); // Ambil semua buku
        return view('anggota.peminjaman', compact('buku'));
    }

    // Simpan peminjaman
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'no_telepon' => 'required|string|max:20',
        ]);

        $anggota_id = $request->session()->get('anggota_id');

        // Cek stok buku
        $buku = Buku::findOrFail($request->buku_id);
        if ($buku->stok < 1) {
            return redirect()->back()->with('error', 'Maaf, stok buku ini tidak cukup.');
        }

        // Insert peminjaman
        DB::table('peminjaman')->insert([
            'anggota_id' => $anggota_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'no_telepon' => $request->no_telepon,
            'status' => 'Dipinjam',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Kurangi stok buku
        $buku->decrement('stok', 1); // stok = stok - 1

        return redirect()->route('peminjaman.index')->with('success', 'Buku berhasil dipinjam.');
    }
}
