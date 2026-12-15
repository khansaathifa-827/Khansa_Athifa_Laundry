@extends('layout.visit')

@section('title', 'Checkout | My Laundry')
@section('page-title', 'Checkout Pesanan')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Konfirmasi Pesanan</h3>
    </div>

    <div class="card-body">

        @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        <h5>Data Member</h5>
        <table class="table table-borderless">
            <tr>
                <th width="180">Nama</th>
                <td>{{ $pelanggan->nama_pelanggan }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $pelanggan->email }}</td>
            </tr>
            <tr>
                <th>No. Telepon</th>
                <td>{{ $pelanggan->no_tlp }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $pelanggan->alamat }}</td>
            </tr>
        </table>

        <hr>

        <h5>Rincian Paket</h5>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Paket</th>
                        <th>Harga / Kg</th>
                        <th>Jumlah (Kg)</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @php $total = 0; @endphp

                    @foreach($cart as $item)
                    @php
                    $subtotal = $item['harga'] * $item['qty'];
                    $total += $subtotal;
                    @endphp

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item['nama_paket'] }}</td>
                        <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                        <td>{{ $item['qty'] }} kg</td>
                        <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="4" class="text-right">Total Pembayaran</th>
                        <th>Rp {{ number_format($total, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="alert alert-info">
            Pesanan akan dicatat dengan status <strong>Baru</strong>
            dan pembayaran <strong>Belum Dibayar</strong>.
        </div>

        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf

            <a href="{{ route('cart.index') }}" class="btn btn-secondary">
                Kembali ke Keranjang
            </a>

            <button type="submit" class="btn btn-success"
                onclick="return confirm('Yakin ingin mengonfirmasi pesanan?')">
                <i class="fas fa-check"></i>
                Konfirmasi Pesanan
            </button>
        </form>

    </div>
</div>

@endsection