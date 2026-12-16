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
    public function showLogin()
    {
        return view('auth.login');
    }

    // proses login
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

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

    public function showRegister()
    {
        return view('auth.register');
    }

    // proses pendaftaran member

    public function register(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|max:100',
            'email' => 'required|email|unique:tb_pelanggan,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // save pelanggan
        Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')
            ->with('sukses!', 'Pendaftaran berhasil. Silahkan login.');
    }


    // Logout
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('sukses!', 'Anda berhasil logout.');
    }
}
