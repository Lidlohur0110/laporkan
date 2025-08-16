<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index (){
        $users = User::all();
        return view('tabel_user',compact('users'));
    }

    public function create()
    {

        return view('createuser');
    }

    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:users,name',                  // Validasi nama, minimal 2 karakter dan maksimal 255 karakter
            'email' => 'required|email|unique:users,email',     // Validasi email, harus unik di tabel users
            'password' => 'required|min:6',                      // Validasi password, minimal 6 karakter
            'role' => 'required',                  // Validasi role, harus admin atau user
        ], [
            'name.unique' => 'Nama sudah digunakan, tidak bisa menambahkan user baru.', // ubah pesan di sini
            'email.unique' => 'Email sudah digunakan, tidak bisa menambahkan user baru.', // ubah pesan di sini
        ]);

        // Membuat user baru setelah data tervalidasi
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);  // Enkripsi password sebelum disimpan
        $user->role = $request->role;

        // Simpan user ke database
        $user->save();

        return redirect()->back()->with('create_success', 'user berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $user = User::FindOrFail($id);

        return view('edit_user', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:users,name,' . $id,
            'role' => 'required',
        ], [
            'name.unique' => 'Nama sudah digunakan, tidak bisa menyimpan perubahan.',
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->role = $request->role;
        $user->save();

        return redirect()->back()->with('update_success', 'user berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = User::FindOrFail($id);

        $user->delete();
        return redirect()->back()->with('delete_success', 'user berhasil dihapus!');
    }

}





