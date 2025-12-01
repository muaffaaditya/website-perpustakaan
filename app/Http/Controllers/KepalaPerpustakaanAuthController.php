<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\KepalaPerpustakaan;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Buku;

class KepalaPerpustakaanAuthController extends Controller
{
    // Tampilkan halaman login kepala perpustakaan
    public function showLogin()
    {
        return view('kepala.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if (Auth::guard('kepala')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('kepala.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah'])->onlyInput('email');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::guard('kepala')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('kepala.login')->with('success', 'Anda telah logout');
    }

    // Dashboard
    public function dashboard()
    {
        $kepala = Auth::guard('kepala')->user();

        // Hitung statistik
        $totalAnggota = Anggota::count();
        $totalPeminjamanAktif = Peminjaman::where('status', 'Dipinjam')->count();
        $totalPeminjamanSelesai = Peminjaman::where('status', 'Kembali')->count();

        // Ambil 10 riwayat peminjaman terbaru
        $riwayat = Peminjaman::with(['anggota', 'buku'])
            ->orderBy('tanggal_pinjam', 'desc')
            ->take(10)
            ->get()
            ->map(function($p) {
                return (object)[
                    'anggota_nama' => $p->anggota->nama ?? '-',
                    'anggota_email' => $p->anggota->email ?? '-',
                    'buku_judul' => $p->buku->judul ?? '-',
                    'buku_pengarang' => $p->buku->pengarang ?? '-',
                    'tanggal_pinjam' => $p->tanggal_pinjam,
                    'status' => $p->status,
                ];
            });

        return view('kepala.dashboard', compact(
            'kepala',
            'totalAnggota',
            'totalPeminjamanAktif',
            'totalPeminjamanSelesai',
            'riwayat'
        ));
    }
}
