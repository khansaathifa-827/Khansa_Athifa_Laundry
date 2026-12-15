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

        // Mengambil data outlet untuk pilihan pada form pengguna
        $data['outlets'] = Outlet::all();

        $data['keyword'] = $keyword;

        return view('admin.pengguna', $data);
    }

    // simpan pengguna baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_pengguna' => 'required|max:100',
            'username' => 'required|max:30|unique:tb_user,username',
            'password' => 'required|min:8',
            'id_outlet' => 'required|exists:tb_outlet,id_outlet',
            'role' => 'required|in:Admin,Kasir,Owner',
        ]);

        Pengguna::create([
            'nama_pengguna' => $request->nama_pengguna,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'id_outlet' => $request->id_outlet,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    // form edit
    public function edit($id)
    {
        $data['pengguna'] = Pengguna::findOrFail($id);
        $data['outlets'] = Outlet::all();

        return view('admin.edit_pengguna', $data);
    }

    // update data pengguna
    public function update(Request $request, $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        $request->validate([
            'nama_pengguna' => 'required|max:100',
            'username' => 'required|max:30|unique:tb_user,username,' . $id . ',id_user',
            'password' => 'nullable|min:8',
            'id_outlet' => 'required|exists:tb_outlet,id_outlet',
            'role' => 'required|in:Admin,Kasir,Owner',
        ]);

        $data = [
            'nama_pengguna' => $request->nama_pengguna,
            'username' => $request->username,
            'id_outlet' => $request->id_outlet,
            'role' => $request->role,
        ];

        // ubah pw kl diisi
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
