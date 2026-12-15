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
        // Menghitung jumlah data master
        $totalOutlet = Outlet::count();
        $totalMember = Member::count();
        $totalPaket = Paket::count();

        // Menghitung seluruh transaksi
        $totalTransaksi = Transaksi::count();

        // Transaksi yang dibuat hari ini
        $transaksiHariIni = Transaksi::whereDate(
            'tgl_transaksi',
            today()
        )->count();

        // Transaksi yang belum selesai
        $transaksiBelumSelesai = Transaksi::whereIn(
            'status_transaksi',
            ['Baru', 'Proses']
        )->count();

        // Transaksi yang sudah selesai atau diambil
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
