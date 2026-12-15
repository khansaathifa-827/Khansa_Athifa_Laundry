<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Outlet;
use App\Models\Member;
use App\Models\Paket;
use App\Models\Pengguna;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // Menampilkan data transaksi
    public function index(Request $request)
    {
        $data = [
            'title' => 'Admin Transaksi | My Laundry',
            'header' => 'Data Transaksi',
            'cardtitle' => 'Tabel Transaksi',
            'inputtitle' => 'Form Input Data Transaksi',
            'updatetitle' => 'Form Update Data Transaksi',
            'deletetitle' => 'Delete Data Transaksi',
        ];

        $keyword = $request->keyword;

        $data['transaksis'] = Transaksi::with([
            'outlet',
            'member',
            'paket',
            'pengguna'
        ])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('kode_invoice', 'like', "%{$keyword}%")
                    ->orWhereHas('member', function ($q) use ($keyword) {
                        $q->where('nama_pelanggan', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('paket', function ($q) use ($keyword) {
                        $q->where('nama_paket', 'like', "%{$keyword}%");
                    });
            })
            ->get();

        $data['outlets'] = Outlet::all();
        $data['members'] = Member::all();
        $data['pakets'] = Paket::all();
        $data['penggunas'] = Pengguna::all();
        $data['keyword'] = $keyword;

        return view('admin.transaksi', $data);
    }


    // Menyimpan transaksi baru
    public function store(Request $request)
    {
        $request->validate([
            'id_outlet' => 'required|exists:tb_outlet,id_outlet',
            'id_member' => 'required|exists:tb_member,id_member',
            'id_paket' => 'required|exists:tb_paket,id_paket',
            'id_user' => 'nullable|exists:tb_user,id_user',
            'tgl_transaksi' => 'required|date',
            'batas_waktu' => 'required|date',
            'qty' => 'required|numeric|min:0.01',
            'status_transaksi' => 'required|in:Baru,Proses,Selesai,Diambil',
            'status_bayar' => 'required|in:Dibayar,Belum Dibayar',
        ]);

        $paket = Paket::findOrFail($request->id_paket);

        Transaksi::create([
            'id_outlet' => $request->id_outlet,
            'kode_invoice' => 'INV-' . date('YmdHis'),
            'id_member' => $request->id_member,
            'tgl_transaksi' => $request->tgl_transaksi,
            'batas_waktu' => $request->batas_waktu,
            'tgl_bayar' => $request->status_bayar == 'Dibayar'
                ? now()->toDateString() : null,
            'biaya_tambahan' => $request->biaya_tambahan ?? 0,
            'diskon' => $request->diskon ?? 0,
            'pajak' => $request->pajak ?? 0,
            'status_transaksi' => $request->status_transaksi,
            'status_bayar' => $request->status_bayar,
            'id_user' => $request->id_user,
            'id_paket' => $request->id_paket,
            'qty' => $request->qty,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('/admin/transaksi')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    // Menampilkan form edit transaksi
    public function edit($id)
    {
        $data['transaksi'] = Transaksi::findOrFail($id);
        $data['outlets'] = Outlet::all();
        $data['members'] = Member::all();
        $data['pakets'] = Paket::all();
        $data['penggunas'] = Pengguna::all();

        return view('admin.edit_transaksi', $data);
    }

    // Memperbarui transaksi
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_outlet' => 'required|exists:tb_outlet,id_outlet',
            'id_member' => 'required|exists:tb_member,id_member',
            'id_paket' => 'required|exists:tb_paket,id_paket',
            'id_user' => 'nullable|exists:tb_user,id_user',
            'tgl_transaksi' => 'required|date',
            'batas_waktu' => 'required|date',
            'qty' => 'required|numeric|min:0.01',
            'status_transaksi' => 'required|in:Baru,Proses,Selesai,Diambil',
            'status_bayar' => 'required|in:Dibayar,Belum Dibayar',
        ]);

        $transaksi = Transaksi::findOrFail($id);

        $transaksi->update([
            'id_outlet' => $request->id_outlet,
            'id_member' => $request->id_member,
            'id_paket' => $request->id_paket,
            'id_user' => $request->id_user,
            'tgl_transaksi' => $request->tgl_transaksi,
            'batas_waktu' => $request->batas_waktu,
            'tgl_bayar' => $request->status_bayar == 'Dibayar'
                ? ($transaksi->tgl_bayar ?? now()->toDateString()) : null,
            'biaya_tambahan' => $request->biaya_tambahan ?? 0,
            'diskon' => $request->diskon ?? 0,
            'pajak' => $request->pajak ?? 0,
            'status_transaksi' => $request->status_transaksi,
            'status_bayar' => $request->status_bayar,
            'qty' => $request->qty,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('/admin/transaksi')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    // Menghapus transaksi
    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect('/admin/transaksi')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
