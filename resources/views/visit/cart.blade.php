@extends('layout.visit')

@section('title', 'Keranjang | My Laundry')

@section('page-title', 'Keranjang Belanja')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Pesanan Saya</h3>
    </div>

    <div class="card-body">


        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        @if(count($cart) > 0)

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Paket</th>
                        <th>Jenis</th>
                        <th>Harga / Kg</th>
                        <th>Jumlah (Kg)</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                    $total = 0;
                    @endphp

                    @foreach($cart as $id => $item)
                    @php
                    $subtotal = $item['harga'] * $item['qty'];
                    $total += $subtotal;
                    @endphp

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item['nama_paket'] }}</td>

                        <td>{{ $item['jenis_paket'] }}</td>

                        <td>
                            Rp {{ number_format($item['harga'], 0, ',', '.') }}
                        </td>

                        <td>
                            <form action="{{ route('cart.update', $id) }}"
                                method="POST" class="d-flex">
                                @csrf
                                @method('PUT')

                                <input type="number"
                                    name="qty"
                                    value="{{ $item['qty'] }}"
                                    min="0.1"
                                    step="0.1"
                                    class="form-control form-control-sm mr-2"
                                    style="width: 90px;">

                                <button type="submit"
                                    class="btn btn-sm btn-primary">
                                    Update
                                </button>
                            </form>
                        </td>

                        <td>
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </td>

                        <td>
                            <form action="{{ route('cart.destroy', $id) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus paket ini dari keranjang?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="5" class="text-right">
                            Total Pembayaran
                        </th>
                        <th colspan="2">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('home') }}#paket"
                class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Pilih Paket Lagi
            </a>

            <a href="{{ route('checkout') }}" class="btn btn-success">
                <i class="fas fa-shopping-bag"></i>
                Checkout
            </a>
        </div>

        @else

        <div class="text-center p-5">
            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>

            <h5>Keranjang masih kosong</h5>

            <p class="text-muted">
                Silakan pilih paket laundry terlebih dahulu.
            </p>

            <a href="{{ route('home') }}#paket"
                class="btn btn-primary">
                Lihat Paket Laundry
            </a>
        </div>

        @endif

    </div>
</div>

@endsection