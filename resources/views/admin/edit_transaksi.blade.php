@extends('layout.admin')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $updatetitle ?? 'Form Update Data Transaksi' }}</h3>
    </div>

    <form action="{{ route('admin.transaksi.update', $transaksi->id_transaksi) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="card-body">

            @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan!</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="form-group">
                <label>Outlet</label>
                <select name="id_outlet" class="form-control" required>
                    @foreach ($outlets as $outlet)
                    <option value="{{ $outlet->id_outlet }}"
                        {{ $transaksi->id_outlet == $outlet->id_outlet ? 'selected' : '' }}>
                        {{ $outlet->nama_outlet }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Member</label>
                <select name="id_member" class="form-control" required>
                    @foreach ($members as $member)
                    <option value="{{ $member->id_member }}"
                        {{ $transaksi->id_member == $member->id_member ? 'selected' : '' }}>
                        {{ $member->nama_pelanggan }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Paket Laundry</label>
                <select name="id_paket" class="form-control" required>
                    @foreach ($pakets as $paket)
                    <option value="{{ $paket->id_paket }}"
                        {{ $transaksi->id_paket == $paket->id_paket ? 'selected' : '' }}>
                        {{ $paket->nama_paket }} - Rp{{ number_format($paket->harga, 0, ',', '.') }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Pengguna / Kasir</label>
                <select name="id_user" class="form-control">
                    <option value="">-- Pilih Pengguna --</option>
                    @foreach ($penggunas as $pengguna)
                    <option value="{{ $pengguna->id_user }}"
                        {{ $transaksi->id_user == $pengguna->id_user ? 'selected' : '' }}>
                        {{ $pengguna->nama_pengguna }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tanggal Transaksi</label>
                        <input type="date" name="tgl_transaksi"
                            class="form-control"
                            value="{{ old('tgl_transaksi', \Carbon\Carbon::parse($transaksi->tgl_transaksi)->format('Y-m-d')) }}"
                            required>

                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Batas Waktu</label>
                        <input type="date" name="batas_waktu"
                            class="form-control"
                            value="{{ old('batas_waktu', \Carbon\Carbon::parse($transaksi->batas_waktu)->format('Y-m-d')) }}"
                            required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Qty</label>
                <input type="number" name="qty" step="0.01" min="0.01"
                    class="form-control"
                    value="{{ old('qty', $transaksi->qty) }}" required>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Biaya Tambahan</label>
                        <input type="number" name="biaya_tambahan"
                            class="form-control" min="0"
                            value="{{ old('biaya_tambahan', $transaksi->biaya_tambahan ?? 0) }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Diskon</label>
                        <input type="number" name="diskon"
                            class="form-control" min="0"
                            value="{{ old('diskon', $transaksi->diskon ?? 0) }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Pajak</label>
                        <input type="number" name="pajak"
                            class="form-control" min="0"
                            value="{{ old('pajak', $transaksi->pajak ?? 0) }}">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Status Transaksi</label>
                <select name="status_transaksi" class="form-control" required>
                    @foreach (['Baru', 'Proses', 'Selesai', 'Diambil'] as $status)
                    <option value="{{ $status }}"
                        {{ old('status_transaksi', $transaksi->status_transaksi) == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Status Pembayaran</label>
                <select name="status_bayar" class="form-control" required>
                    @foreach (['Dibayar', 'Belum Dibayar'] as $status)
                    <option value="{{ $status }}"
                        {{ old('status_bayar', $transaksi->status_bayar) == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control"
                    rows="3">{{ old('keterangan', $transaksi->keterangan) }}</textarea>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>

            <a href="/admin/transaksi" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection