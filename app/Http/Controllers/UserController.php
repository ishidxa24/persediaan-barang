<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        // Mengambil semua data pengguna dari tabel users
        $pengguna = User::latest()->get();
        return view('pengguna.index', compact('pengguna'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        // Simpan pengguna baru
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Password di-enkripsi
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        // Mencegah user menghapus akunnya sendiri yang sedang dipakai login
        if (auth()->id() == $id) {
            return back()->with('error', 'Gagal! Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'Data pengguna berhasil dihapus!');
    }
}
