<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan; // pakai model yang kamu punya

class KatakasarController extends Controller
{
    // Menyimpan kata kasar baru ke database
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'word' => 'required|string|max:255|unique:katakasar,word',
        ], [
            'word.required' => 'Kata kasar wajib diisi.',
            'word.unique' => 'Kata kasar sudah ada di database.',
            'word.max' => 'Kata kasar tidak boleh lebih dari 255 karakter.',
        ]);


        // Simpan ke database
        Pengaduan::create([
            'word' => $request->word,
        ]);

        // Redirect balik dengan pesan sukses
        return redirect()->back()->with('success', 'Kata kasar berhasil ditambahkan!');
    }
}
