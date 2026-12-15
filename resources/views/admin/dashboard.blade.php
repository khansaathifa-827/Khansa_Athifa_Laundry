@extends('layout.admin')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')

{{-- Ringkasan Data Master --}}
<div class="row">

    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalOutlet }}</h3>
                <p>Total Outlet</p>
            </div>
            <div class="icon">
                <i class="fas fa-store"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalMember }}</h3>
                <p>Total Member</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $totalPaket }}</h3>
                <p>Total Paket</p>
            </div>
            <div class="icon">
                <i class="fas fa-box"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $totalTransaksi }}</h3>
                <p>Total Transaksi</p>
            </div>
            <div class="icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
        </div>
    </div>

</div>

{{-- Ringkasan Aktivitas Transaksi --}}
<div class="row">

    <div class="col-lg-4 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $transaksiHariIni }}</h3>
                <p>Transaksi Hari Ini</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-day"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $transaksiBelumSelesai }}</h3>
                <p>Transaksi Belum Selesai</p>
            </div>
            <div class="icon">
                <i class="fas fa-spinner"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $transaksiSelesai }}</h3>
                <p>Transaksi Selesai</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>

</div>

{{-- Informasi Dashboard --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Selamat Datang!</h3>
    </div>

    <div class="card-body">
        Selamat datang di Sistem Informasi Manajemen Laundry.
        Melalui dashboard ini, Anda dapat melihat ringkasan data
        outlet, member, paket laundry, dan aktivitas transaksi.
    </div>
</div>

@endsection