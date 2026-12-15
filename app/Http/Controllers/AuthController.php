<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Hash;
use App\Models\Member;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        // Cek akun pegawai berdasarkan username
        $pegawai = Pengguna::where('username', $request->login)->first();

        if ($pegawai && Hash::check($request->password, $pegawai->password)) {
            $request->session()->regenerate();

            session([
                'login' => true,
                'role' => $pegawai->role,
                'id_user' => $pegawai->id_user,
                'nama' => $pegawai->nama_pengguna,
            ]);

            return redirect('/admin/dashboard');
        }

        // Jika bukan pegawai, cek akun pelanggan berdasarkan email
        $pelanggan = Pelanggan::where('email', $request->login)->first();

        if ($pelanggan && Hash::check($request->password, $pelanggan->password)) {
            $request->session()->regenerate();

            session([
                'login' => true,
                'role' => 'Pengunjung',
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'id_member' => $pelanggan->id_member,
                'nama' => $pelanggan->nama_pelanggan,
            ]);

            return redirect('/');
        }

        return back()->withErrors([
            'login' => 'Username/email atau password salah.',
        ])->onlyInput('login');
    }

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses pendaftaran pelanggan

    public function register(Request $request)
    {
        // Validasi data pendaftaran akun
        $request->validate([
            'nama_pelanggan' => 'required|max:100',
            'email' => 'required|email|unique:tb_pelanggan,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // Simpan akun pengunjung
        Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil. Silakan login.');
    }


    // Logout
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
