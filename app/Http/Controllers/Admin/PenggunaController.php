<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Pengguna;
use App\Models\Outlet;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $data = [
            'title' => 'Admin Pengelola | My Laundry',
            'header' => 'Data Pengelola',
            'cardtitle' => 'Tabel Pengelola',
            'inputtitle' => 'Form Input Data Pengelola',
            'updatetitle' => 'Form Update Data Pengelola',
            'deletetitle' => 'Delete Data Pengelola',
        ];

        $keyword = $request->keyword;

        $data['penggunas'] = Pengguna::when($keyword, function ($query) use ($keyword) {
            $query->where('nama_pengguna', 'like', "%{$keyword}%")
                ->orWhere('username', 'like', "%{$keyword}%")
                ->orWhere('role', 'like', "%{$keyword}%");
        })->get();

        $data['keyword'] = $keyword;

        return view('admin.pengguna', $data);
    }

    // save
    public function store(Request $request)
    {
        $request->validate([
            'nama_pengguna' => 'required|max:100',
            'username' => 'required|max:30|unique:tb_user,username',
            'password' => 'required|min:8',
            'role' => 'required|in:Admin,Kasir,Owner',
        ]);

        // Mengambil outlet pertama secara otomatis
        $outlet = Outlet::first();

        if (!$outlet) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data outlet belum tersedia.');
        }

        Pengguna::create([
            'nama_pengguna' => $request->nama_pengguna,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'id_outlet' => $outlet->id_outlet,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['pengguna'] = Pengguna::findOrFail($id);

        return view('admin.edit_pengguna', $data);
    }

    public function update(Request $request, $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        $request->validate([
            'nama_pengguna' => 'required|max:100',
            'username' => 'required|max:30|unique:tb_user,username,' . $id . ',id_user',
            'password' => 'nullable|min:8',
            'role' => 'required|in:Admin,Kasir,Owner',
        ]);

        $data = [
            'nama_pengguna' => $request->nama_pengguna,
            'username' => $request->username,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $pengguna->update($data);

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pengguna = Pengguna::findOrFail($id);
        $pengguna->delete();

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil dihapus.');
    }
}
