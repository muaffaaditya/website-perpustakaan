<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminAuthController extends Controller
{
    // Tampilkan halaman login admin
    public function showLogin()
    {
        return view('admin.login');
    }

    // Proses login admin
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('admin')->attempt($data)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah'])->onlyInput('email');
    }

    // Logout admin
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Anda telah logout');
    }

    // Dashboard admin
    public function dashboard()
    {
        $admin = Auth::guard('admin')->user();

        // Statistik
        $totalBuku = DB::table('buku')->count();
        $totalAnggota = DB::table('anggota')->count();
        $totalPeminjaman = DB::table('peminjaman')->where('status', 'Dipinjam')->count();
        $totalPengembalian = DB::table('peminjaman')->where('status', 'Kembali')->count();

        // Riwayat peminjaman terbaru 10
        $riwayat = DB::table('peminjaman')
            ->join('anggota', 'peminjaman.anggota_id', '=', 'anggota.id')
            ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
            ->select(
                'peminjaman.id',
                'peminjaman.tanggal_pinjam',
                'peminjaman.status',
                'anggota.nama as anggota_nama',
                'anggota.email as anggota_email',
                'buku.judul as buku_judul',
                'buku.pengarang as buku_pengarang'
            )
            ->orderByDesc('peminjaman.created_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'admin',
            'totalBuku',
            'totalAnggota',
            'totalPeminjaman',
            'totalPengembalian',
            'riwayat'
        ));
    }
}
