<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('barang.index');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function editProfil()
    {
        return view('pengaturan.index');
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'email' => 'nullable|email|max:100|unique:users,email,' . $user->id,
            'telepon' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'email' => $request->email,
            'telepon' => $request->telepon,
        ];

        // Update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Update foto jika ada upload baru
        if ($request->hasFile('foto')) {
            // 1. Hapus foto lama jika ada dan file fisiknya eksis
            if ($user->foto && file_exists(public_path('assets/profil/' . $user->foto))) {
                unlink(public_path('assets/profil/' . $user->foto));
            }

            // 2. Buat nama file unik
            $file = $request->file('foto');
            $namaFile = time() . '_' . $user->username . '.' . $file->getClientOriginalExtension();

            // 3. Pindahkan ke public/assets/profil
            $file->move(public_path('assets/profil'), $namaFile);

            // 4. Simpan nama file ke database
            $data['foto'] = $namaFile;
        }

        // Menggunakan update pada instance user yang sedang login
        User::where('id', $user->id)->update($data);

        return redirect()->route('barang.index')->with('success', 'Profil berhasil diperbarui!');
    }
}