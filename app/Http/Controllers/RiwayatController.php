<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;

class RiwayatController extends Controller
{
    public function index()
    {
        $riwayat = Transaksi::with(['paket', 'outlet'])
            ->where('id_member', session('id_member'))
            ->orderByDesc('tgl_transaksi')
            ->get()
            ->groupBy('kode_invoice');

        return view('visit.riwayat', compact('riwayat'));
    }
}
