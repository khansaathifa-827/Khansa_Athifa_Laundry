<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use Illuminate\Http\Request;

class OutletController extends Controller
{
    public function index(Request $request)
    {
        $data = [
            'title' => 'Admin Outlet | My Laundry',
            'header' => 'Data Outlet',
            'cardtitle' => 'Tabel Outlet',
            'inputtitle' => 'Form Input Data Outlet',
            'updatetitle' => 'Form Update Data Outlet',
            'deletetitle' => 'Delete Data Outlet',
        ];

        $keyword = $request->keyword;

        $data['outlets'] = Outlet::when($keyword, function ($query) use ($keyword) {
            $query->where('nama_outlet', 'like', "%{$keyword}%")
                ->orWhere('alamat_outlet', 'like', "%{$keyword}%")
                ->orWhere('no_tlp', 'like', "%{$keyword}%");
        })->get();

        $data['keyword'] = $keyword;

        return view('admin.outlet', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_outlet' => 'required|max:100',
            'alamat_outlet' => 'required',
            'no_tlp' => 'required|max:15',
        ]);

        Outlet::create([
            'nama_outlet' => $request->nama_outlet,
            'alamat_outlet' => $request->alamat_outlet,
            'no_tlp' => $request->no_tlp,
        ]);

        return redirect()
            ->route('admin.outlet.index')
            ->with('success', 'Data outlet berhasil ditambahkan!');
    }


    // tampilin form edit outlet
    public function edit($id)
    {
        $outlet = Outlet::findOrFail($id);

        return view('admin.edit_outlet', [
            'title' => 'Edit Outlet | My Laundry',
            'header' => 'Edit Data Outlet',
            'outlet' => $outlet,
        ]);
    }

    // update data outlet
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_outlet' => 'required|max:100',
            'alamat_outlet' => 'required',
            'no_tlp' => 'required|max:15',
        ]);

        $outlet = Outlet::findOrFail($id);

        $outlet->update([
            'nama_outlet' => $request->nama_outlet,
            'alamat_outlet' => $request->alamat_outlet,
            'no_tlp' => $request->no_tlp,
        ]);

        return redirect()
            ->route('admin.outlet.index')
            ->with('success', 'Data outlet berhasil diperbarui!');
    }

    // hapus data outlet
    public function destroy($id)
    {
        $outlet = Outlet::findOrFail($id);
        $outlet->delete();

        return redirect()
            ->route('admin.outlet.index')
            ->with('success', 'Data outlet berhasil dihapus!');
    }
}
