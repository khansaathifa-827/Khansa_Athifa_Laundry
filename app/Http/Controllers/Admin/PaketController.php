<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paket;
use App\Models\Outlet;

class PaketController extends Controller
{
    // tampilan data paket
    public function index(Request $request)
    {
        $data = [
            'title' => 'Admin Paket | My Laundry',
            'header' => 'Data Paket',
            'cardtitle' => 'Tabel Paket',
            'inputtitle' => 'Form Input Data Paket',
            'updatetitle' => 'Form Update Data Paket',
            'deletetitle' => 'Delete Data Paket',
        ];

        $keyword = $request->keyword;

        $data['pakets'] = Paket::when($keyword, function ($query) use ($keyword) {
            $query->where('nama_paket', 'like', "%{$keyword}%")
                ->orWhere('jenis_paket', 'like', "%{$keyword}%");
        })->get();

        $data['outlets'] = Outlet::all();
        $data['keyword'] = $keyword;

        return view('admin.paket', $data);
    }

    // save paket baru
    public function store(Request $request)
    {
        $request->validate([
            'id_outlet' => 'required|exists:tb_outlet,id_outlet',
            'jenis_paket' => 'required',
            'nama_paket' => 'required|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|numeric|min:0',
        ]);

        Paket::create([
            'id_outlet' => $request->id_outlet,
            'jenis_paket' => $request->jenis_paket,
            'nama_paket' => $request->nama_paket,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Data paket berhasil ditambahkan.');
    }

    // form edit
    public function edit($id)
    {
        $data['paket'] = Paket::findOrFail($id);
        $data['outlets'] = Outlet::all();

        return view('admin.edit_paket', $data);
    }


    // update data paket
    public function update(Request $request, $id)
    {
        $paket = Paket::findOrFail($id);

        $request->validate([
            'id_outlet' => 'required|exists:tb_outlet,id_outlet',
            'jenis_paket' => 'required',
            'nama_paket' => 'required|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|numeric|min:0',
        ]);

        $paket->update([
            'id_outlet' => $request->id_outlet,
            'jenis_paket' => $request->jenis_paket,
            'nama_paket' => $request->nama_paket,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Data paket berhasil diperbarui.');
    }


    // hapus data paket
    public function destroy($id)
    {
        $paket = Paket::findOrFail($id);
        $paket->delete();

        return redirect()->route('admin.paket.index')
            ->with('success', 'Data paket berhasil dihapus.');
    }
}
