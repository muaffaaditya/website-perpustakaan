<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    // Tampilkan semua anggota
    public function index()
    {
        $anggota = DB::table('anggota')->get();
        return view('admin.kelola_anggota', compact('anggota'));
    }

    // Simpan anggota baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:anggota,email',
            'password' => 'required|string|min:6',
        ]);

        DB::table('anggota')->insert([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    // Update anggota
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => "required|email|unique:anggota,email,$id",
            'password' => 'nullable|string|min:6',
        ]);

        $data = [
            'nama' => $request->nama,
            'email' => $request->email,
            'updated_at' => now(),
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        DB::table('anggota')->where('id', $id)->update($data);

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil diupdate.');
    }

    // Hapus anggota
    public function destroy($id)
    {
        DB::table('anggota')->where('id', $id)->delete();
        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil dihapus.');
    }
}
