<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function kontak()
    {
        return view('kontak');
    }

    public function kirimPesan(Request $request)
    {
        // Validasi data
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'pesan' => 'required|string',
        ]);

        // Simpan atau kirim email sesuai kebutuhan
        // Misalnya: Mail::to('admin@perpustakaan.com')->send(new KontakMail($request));

        return redirect()->route('kontak')->with('success', 'Pesan berhasil dikirim!');
    }
}
