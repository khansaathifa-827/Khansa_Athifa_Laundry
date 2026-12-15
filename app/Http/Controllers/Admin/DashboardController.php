<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use App\Models\Member;
use App\Models\Paket;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOutlet = Outlet::count();
        $totalMember = Member::count();
        $totalPaket = Paket::count();

        $totalTransaksi = Transaksi::count();

        $transaksiHariIni = Transaksi::whereDate(
            'tgl_transaksi',
            today()
        )->count();

        // Transaksi belum selesai
        $transaksiBelumSelesai = Transaksi::whereIn(
            'status_transaksi',
            ['Baru', 'Proses']
        )->count();

        // transaksi selesai
        $transaksiSelesai = Transaksi::whereIn(
            'status_transaksi',
            ['Selesai', 'Diambil']
        )->count();

        return view('admin.dashboard', compact(
            'totalOutlet',
            'totalMember',
            'totalPaket',
            'totalTransaksi',
            'transaksiHariIni',
            'transaksiBelumSelesai',
            'transaksiSelesai'
        ));
    }
}
