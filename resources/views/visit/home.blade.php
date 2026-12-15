@extends('layout.visit')
@section('title', 'Beranda | My Laundry')
@section('page-title', 'Beranda')
@section('content')

<div class="content-header">
    <div class="container">
        <h1 class="m-0">Selamat Datang di My Laundry</h1>
    </div>
</div>

<section class="content">
    <div class="container">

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


        <!-- Hero -->
        <div class="card bg-primary">
            <div class="card-body p-5">
                <h2 class="font-weight-bold">
                    Laundry Lebih Mudah dan Praktis!
                </h2>

                <p class="lead">
                    Nikmati layanan laundry dengan proses pemesanan
                    yang mudah dan harga yang terjangkau.
                </p>

                @if(session('role') === 'Pengunjung')
                <a href="{{ route('member.profile') }}"
                    class="btn btn-light">
                    Lihat Profil Member
                </a>
                @else
                <a href="{{ route('register') }}"
                    class="btn btn-light">
                    Daftar Sekarang
                </a>
                @endif
            </div>
        </div>


        <!-- Daftar Paket -->
        <div id="paket" class="mt-5">

            <h3 class="mb-3">Paket Laundry Kami</h3>

            <div class="row">

                @forelse($pakets as $paket)

                <div class="col-md-4">
                    <div class="card card-outline card-primary">

                        <div class="card-body">

                            <h5 class="font-weight-bold">
                                {{ $paket->nama_paket }}
                            </h5>

                            <p class="text-muted mb-1">
                                {{ $paket->jenis_paket }}
                            </p>

                            <h4 class="text-primary">
                                Rp {{ number_format($paket->harga, 0, ',', '.') }}
                            </h4>

                            <small class="text-muted">
                                Outlet:
                                {{ $paket->outlet->nama_outlet ?? '-' }}
                            </small>

                            <hr>

                            <!-- Informasi Stok -->
                            <div class="mb-3">
                                <strong>Sisa Kuota:</strong>

                                @if($paket->stok > 0)
                                <span class="badge badge-success">
                                    {{ number_format($paket->stok, 2, ',', '.') }} Kg
                                </span>
                                @else
                                <span class="badge badge-danger">
                                    Stok Habis
                                </span>
                                @endif
                            </div>

                            <!-- Form Pemesanan -->
                            @if(session('role') === 'Pengunjung')

                            @if($paket->stok > 0)

                            <form action="{{ route('cart.store') }}"
                                method="POST" class="mt-3">

                                @csrf

                                <input type="hidden"
                                    name="id_paket"
                                    value="{{ $paket->id_paket }}">

                                <div class="form-group">
                                    <label>Jumlah Laundry (Kg)</label>

                                    <input type="number"
                                        name="qty"
                                        class="form-control"
                                        min="0.1"
                                        max="{{ $paket->stok }}"
                                        step="0.1"
                                        value="1"
                                        required>
                                </div>

                                <button type="submit"
                                    class="btn btn-primary btn-block">
                                    <i class="fas fa-cart-plus"></i>
                                    Tambah ke Keranjang
                                </button>

                            </form>

                            @else

                            <button class="btn btn-secondary btn-block mt-3"
                                disabled>
                                Stok Habis
                            </button>

                            @endif

                            @elseif(!session('login'))

                            <a href="{{ route('login') }}"
                                class="btn btn-primary btn-block mt-3">
                                Login untuk Memesan
                            </a>

                            @endif

                        </div>

                    </div>
                </div>

                @empty

                <div class="col-12">
                    <div class="alert alert-info">
                        Belum ada paket laundry tersedia.
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

@endsection