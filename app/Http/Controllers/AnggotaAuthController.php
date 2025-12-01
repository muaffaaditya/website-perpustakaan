<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AnggotaAuthController extends Controller
{
    // Tampilkan halaman gabungan login + register
    public function showAuth()
    {
        return view('auth.anggota');
    }

    // Proses registrasi
    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:anggota,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Simpan ke tabel anggota
        $id = DB::table('anggota')->insertGetId([
            'nama'       => $data['nama'],
            'email'      => $data['email'],
            'password'   => Hash::make($data['password']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Simpan data login ke session
        $request->session()->put([
            'anggota_id'    => $id,
            'anggota_nama'  => $data['nama'],
            'anggota_email' => $data['email'],
        ]);

        $request->session()->regenerate();

        return redirect()->route('anggota.dashboard')
                         ->with('success', 'Registrasi berhasil, selamat datang ' . $data['nama']);
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // Cari user di tabel anggota
        $anggota = DB::table('anggota')->where('email', $credentials['email'])->first();

        if ($anggota && Hash::check($credentials['password'], $anggota->password)) {
            // Simpan data login ke session
            $request->session()->put([
                'anggota_id'    => $anggota->id,
                'anggota_nama'  => $anggota->nama,
                'anggota_email' => $anggota->email,
            ]);

            $request->session()->regenerate();

            return redirect()->intended(route('anggota.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->onlyInput('email');
    }

    // Logout
    public function logout(Request $request)
    {
        $request->session()->forget(['anggota_id', 'anggota_nama', 'anggota_email']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('anggota.auth')
                         ->with('success', 'Anda telah logout.');
    }

    // Dashboard anggota
    public function dashboard(Request $request)
    {
        if (!$request->session()->has('anggota_id')) {
            return redirect()->route('anggota.auth')->withErrors([
                'auth' => 'Silakan login dulu'
            ]);
        }

        $anggotaId = $request->session()->get('anggota_id');

        // Ambil data anggota
        $anggota = (object) [
            'id'    => $anggotaId,
            'nama'  => $request->session()->get('anggota_nama'),
            'email' => $request->session()->get('anggota_email'),
        ];

        // Total buku
        $totalBuku = DB::table('buku')->count();

        // Total buku yang sedang dipinjam oleh anggota ini
        $totalDipinjam = DB::table('peminjaman')
            ->where('anggota_id', $anggotaId)
            ->where('status', 'Dipinjam')
            ->count();

        // Total riwayat transaksi anggota ini
        $totalRiwayat = DB::table('peminjaman')
            ->where('anggota_id', $anggotaId)
            ->count();

        return view('anggota.dashboard', compact('anggota', 'totalBuku', 'totalDipinjam', 'totalRiwayat'));
    }
}
