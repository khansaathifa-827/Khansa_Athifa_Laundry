<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Carbon\Carbon;

class LaporanController extends Controller
{
    private function hitungPendapatan($transaksi)
    {
        return ($transaksi->paket->harga ?? 0) * ($transaksi->qty ?? 0)
            + ($transaksi->biaya_tambahan ?? 0)
            - ($transaksi->diskon ?? 0)
            + ($transaksi->pajak ?? 0);
    }

    public function index()
    {
        $transaksi = Transaksi::with(['paket', 'member', 'outlet'])
            ->where('status_bayar', 'Dibayar')
            ->orderBy('tgl_bayar', 'desc')
            ->get();

        $totalPendapatan = $transaksi->sum(function ($item) {
            return $this->hitungPendapatan($item);
        });

        $pendapatanHariIni = $transaksi
            ->filter(function ($item) {
                return $item->tgl_bayar &&
                    Carbon::parse($item->tgl_bayar)->isToday();
            })
            ->sum(function ($item) {
                return $this->hitungPendapatan($item);
            });

        $pendapatanBulanIni = $transaksi
            ->filter(function ($item) {
                return $item->tgl_bayar &&
                    Carbon::parse($item->tgl_bayar)->isCurrentMonth();
            })
            ->sum(function ($item) {
                return $this->hitungPendapatan($item);
            });

        $laporan = $transaksi->groupBy('kode_invoice');
        return view('admin.laporan', compact(
            'laporan',
            'totalPendapatan',
            'pendapatanHariIni',
            'pendapatanBulanIni'
        ));
    }
}
