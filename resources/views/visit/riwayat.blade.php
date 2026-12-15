@extends('layout.visit')

@section('title', 'Riwayat Pesanan | My Laundry')
@section('page-title', 'Riwayat Pesanan')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Riwayat Pesanan</h3>
    </div>

    <div class="card-body">

        @if($riwayat->isEmpty())

        <div class="text-center p-5">
            <i class="fas fa-receipt fa-3x text-muted mb-3"></i>

            <h5>Belum Ada Pesanan</h5>

            <p class="text-muted">
                Pesanan laundry yang kamu buat akan muncul di sini.
            </p>

            <a href="{{ route('home') }}#paket"
                class="btn btn-primary">
                Lihat Paket Laundry
            </a>
        </div>

        @else

        @foreach($riwayat as $invoice => $transaksis)

        @php
        $total = 0;

        foreach ($transaksis as $transaksi) {
        $total += $transaksi->qty * $transaksi->paket->harga;
        }
        @endphp

        <div class="card card-outline card-primary mb-4">

            <div class="card-header">
                <strong>{{ $invoice }}</strong>

                <span class="float-right text-muted">
                    {{ \Carbon\Carbon::parse($transaksis->first()->tgl_transaksi)->format('d-m-Y H:i') }}
                </span>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nama Paket</th>
                                <th>Jumlah</th>
                                <th>Harga / Kg</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($transaksis as $transaksi)
                            <tr>
                                <td>
                                    {{ $transaksi->paket->nama_paket ?? '-' }}
                                </td>

                                <td>{{ $transaksi->qty }} kg</td>

                                <td>
                                    Rp {{ number_format($transaksi->paket->harga ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($transaksi->qty * ($transaksi->paket->harga ?? 0), 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-right">
                                    Total Pesanan
                                </th>
                                <th>
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">

                        <p class="mb-1">
                            <strong>Status Laundry:</strong>
                            @php
                            $status = $transaksis->first()->status_transaksi;

                            $warnaStatus = [
                            'Baru' => 'primary',
                            'Proses' => 'warning',
                            'Selesai' => 'success',
                            'Diambil' => 'secondary',
                            ];
                            @endphp

                            <span class="badge badge-{{ $warnaStatus[$status] ?? 'dark' }}">
                                {{ $status }}
                            </span>
                        </p>


                        <p class="mb-1">
                            <strong>Status Pembayaran:</strong>

                            @if($transaksis->first()->status_bayar == 'Dibayar')
                            <span class="badge badge-success">Dibayar</span>
                            @else
                            <span class="badge badge-danger">Belum Dibayar</span>
                            @endif
                        </p>

                        <p class="mb-1">
                            <strong>Outlet:</strong>
                            {{ $transaksis->first()->outlet->nama_outlet ?? '-' }}
                        </p>
                    </div>

                    <div class="col-md-6 text-md-right">
                        <p class="mb-1">
                            <strong>Batas Waktu:</strong>
                            {{ \Carbon\Carbon::parse($transaksis->first()->batas_waktu)->format('d-m-Y') }}
                        </p>
                    </div>
                </div>

            </div>
        </div>

        @endforeach

        @endif

    </div>
</div>

@endsection