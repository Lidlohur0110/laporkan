<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index() {
        $categories = Category::all();
        return view('tabel_kategori',compact('categories'));
    }
    public function create()
    {

        return view('components.kategori-form');
    }
    public function store(Request $request)
    {
        // dd($request->all());

        $validated = $request->validate([
            'kode' => 'required|unique:categories',
            'jenis_kategori' => 'required',

        ], [
            'kode.unique' => 'Kategori sudah digunakan, tidak bisa menambahkan kategori baru.', // ubah pesan di sini
        ]);

        // Cek kode duplikat
        if (Category::where('kode', $request->kode)->exists()) {
            return redirect()->back()->with('error', 'Kode kategori sudah digunakan!');
        }

        // Cek jenis_kategori duplikat
        if (Category::where('jenis_kategori', $request->jenis_kategori)->exists()) {
            return redirect()->back()->with('error', 'Kategori aduan sudah ada!');
        }
        Category::create($validated);

        return redirect()->back()->with('create_success', 'Kategori berhasil ditambahkan!');


    }
    public function edit($id)
    {
        $kategori = Category::FindOrFail($id);

        return view('edit_kategori', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = Category::findOrFail($id);

        $validated = $request->validate([
            'kode' => [
                'required',
                Rule::unique('categories')->ignore($kategori->id),
            ],
            'jenis_kategori' => [
                'required',
                Rule::unique('categories')->ignore($kategori->id),
            ],
        ], [
            'kode.unique' => 'Kategori sudah digunakan, tidak bisa menyimpan perubahan.',
            'jenis_kategori.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $kategori->update($validated);

        return redirect()->back()->with('update_success', 'Kategori berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kategori = Category::FindOrFail($id);

        $kategori->delete();

        return redirect()->back()->with('delete_success', 'Kategori berhasil dihapus!');
    }
}
