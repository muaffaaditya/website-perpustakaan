<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class KepalaPerpustakaanAnggotaController extends Controller
{
    // Tampilkan daftar anggota
    public function index(Request $request)
    {
        $query = Anggota::query();

        // Filter berdasarkan nama (opsional)
        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        $anggota = $query->orderBy('created_at', 'desc')->get();

        return view('kepala.anggota.index', compact('anggota'));
    }

    // Cetak laporan anggota
    public function cetak(Request $request)
    {
        $query = Anggota::query();

        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        $anggota = $query->orderBy('created_at', 'desc')->get();

        return view('kepala.anggota.cetak', compact('anggota'));
    }
}
