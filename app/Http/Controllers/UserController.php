<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 1. Tampilkan Daftar Pengguna (Sesuai Layout Acme Corp User Management)
    public function index()
    {
        // Mengambil semua user yang terdaftar
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // 2. Proses Simpan Pengguna Baru via Modal Pop-up
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:Admin,Staff Gudang,Manajer',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role, // Pastikan kolom role ada atau kita set default
        ]);

        return redirect()->back()->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    // 3. Menghapus Akses Pengguna
   public function destroy($id)
{
    $user = User::findOrFail($id);
    
    // Keamanan: jangan hapus diri sendiri
    if ($user->id === auth()->id()) {
        return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
    }

    $user->delete();
    return redirect()->route('users.index')->with('success', 'Akses pengguna berhasil dicabut.');
}

// app/Http/Controllers/UserController.php

public function edit($id)
{
    $user = \App\Models\User::findOrFail($id);
    return view('users.edit', compact('user'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $id,
        'role' => 'required',
    ]);

    $user = \App\Models\User::findOrFail($id);
    $user->update($request->only(['name', 'email', 'role']));

    return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diupdate!');
}

}