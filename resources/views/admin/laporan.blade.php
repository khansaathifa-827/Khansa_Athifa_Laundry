@extends('layout.admin')

@section('page-title', 'Laporan Pendapatan')

@section('content')

<div class="container-fluid">

    <!-- Ringkasan Pendapatan -->
    <div class="row">

        <div class="col-md-4">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                    <p>Total Pendapatan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h3>
                    <p>Pendapatan Hari Ini</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</h3>
                    <p>Pendapatan Bulan Ini</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- tabel laporan -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Riwayat Pendapatan</h3>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Invoice</th>
                        <th>Tanggal Pembayaran</th>
                        <th>Member</th>
                        <th>Outlet</th>
                        <th>Rincian Paket</th>
                        <th>Total Pembayaran</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($laporan as $kodeInvoice => $items)

                    @php
                    $transaksiPertama = $items->first();

                    $totalInvoice = $items->sum(function ($item) {
                    return ($item->paket->harga ?? 0) * ($item->qty ?? 0)
                    + ($item->biaya_tambahan ?? 0)
                    - ($item->diskon ?? 0)
                    + ($item->pajak ?? 0);
                    });
                    @endphp

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $kodeInvoice }}</td>

                        <td>
                            {{ $transaksiPertama->tgl_bayar
                                    ? \Carbon\Carbon::parse($transaksiPertama->tgl_bayar)->format('d-m-Y')
                                    : '-' }}
                        </td>

                        <td>
                            {{ $transaksiPertama->member->nama_pelanggan ?? '-' }}
                        </td>

                        <td>
                            {{ $transaksiPertama->outlet->nama_outlet ?? '-' }}
                        </td>

                        <td>
                            @foreach ($items as $item)
                            <div class="mb-1">
                                {{ $item->paket->nama_paket ?? '-' }}
                                ({{ number_format($item->qty, 2, ',', '.') }} Kg)
                            </div>
                            @endforeach
                        </td>

                        <td>
                            <strong>
                                Rp {{ number_format($totalInvoice, 0, ',', '.') }}
                            </strong>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada data pendapatan.
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection