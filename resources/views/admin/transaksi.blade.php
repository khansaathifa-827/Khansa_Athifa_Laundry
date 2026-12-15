@extends('layout.admin')

@section('page-title', 'Data Transaksi')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $cardtitle }}</h3>
    </div>

    <div class="card-body">

        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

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


        <form action="/admin/transaksi" method="GET" class="mb-3">
            <div class="input-group" style="max-width: 450px;">
                <input type="text"
                    name="keyword"
                    class="form-control"
                    placeholder="Cari kode invoice, member, atau paket..."
                    value="{{ $keyword ?? '' }}">

                <div class="input-group-append">
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-search"></i> Cari
                    </button>

                    <a href="/admin/transaksi" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <button type="button" class="btn btn-primary mb-3"
            data-toggle="modal" data-target="#modalTambah">
            <i class="fas fa-plus"></i> Tambah Transaksi
        </button>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Invoice</th>
                        <th>Outlet</th>
                        <th>Nama Member</th>
                        <th>Kasir</th>
                        <th>Tanggal Transaksi</th>
                        <th>Nama Paket</th>
                        <th>Qty</th>
                        <th>Status Transaksi</th>
                        <th>Status Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transaksis as $transaksi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $transaksi->kode_invoice }}</td>
                        <td>{{ $transaksi->outlet->nama_outlet ?? '-' }}</td>
                        <td>{{ $transaksi->member->nama_pelanggan ?? '-' }}</td>
                        <td>{{ $transaksi->pengguna->nama_pengguna ?? '-' }}</td>
                        <td>{{ $transaksi->tgl_transaksi }}</td>
                        <td>{{ $transaksi->paket->nama_paket ?? '-' }}</td>
                        <td>{{ $transaksi->qty }}</td>
                        <td>{{ $transaksi->status_transaksi }}</td>
                        <td>{{ $transaksi->status_bayar }}</td>
                        <td class="text-center">
                            <div class="action-buttons">

                                <a href="{{ route('admin.transaksi.edit', $transaksi->id_transaksi) }}"
                                    class="btn-action btn-edit"
                                    title="Edit Transaksi">
                                    <i class="fas fa-pen"></i>
                                    <span>Edit</span>
                                </a>

                                <form action="{{ route('admin.transaksi.destroy', $transaksi->id_transaksi) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn-action btn-delete"
                                        title="Hapus Transaksi">
                                        <i class="fas fa-trash-alt"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center">
                            Belum ada data transaksi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <div class="card-footer">
        Jumlah Transaksi: {{ $transaksis->count() }}
    </div>
</div>


{{-- Modal Tambah Transaksi --}}
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form action="{{ route('admin.transaksi.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h4 class="modal-title">{{ $inputtitle }}</h4>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Outlet</label>
                        <select name="id_outlet" class="form-control" required>
                            <option value="">-- Pilih Outlet --</option>
                            @foreach ($outlets as $outlet)
                            <option value="{{ $outlet->id_outlet }}">
                                {{ $outlet->nama_outlet }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Member</label>
                        <select name="id_member" class="form-control" required>
                            <option value="">-- Pilih Member --</option>
                            @foreach ($members as $member)
                            <option value="{{ $member->id_member }}">
                                {{ $member->nama_pelanggan }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Paket Laundry</label>
                        <select name="id_paket" class="form-control" required>
                            <option value="">-- Pilih Paket --</option>
                            @foreach ($pakets as $paket)
                            <option value="{{ $paket->id_paket }}">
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
                            <option value="{{ $pengguna->id_user }}">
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
                                    class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Batas Waktu</label>
                                <input type="date" name="batas_waktu"
                                    class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Jumlah / Qty (Kg atau satuan)</label>
                        <input type="number" name="qty" step="0.01"
                            min="0.01" class="form-control"
                            placeholder="Contoh: 3" required>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Biaya Tambahan</label>
                                <input type="number" name="biaya_tambahan"
                                    class="form-control" min="0" value="0">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Diskon</label>
                                <input type="number" name="diskon"
                                    class="form-control" min="0" value="0">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Pajak</label>
                                <input type="number" name="pajak"
                                    class="form-control" min="0" value="0">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status Transaksi</label>
                        <select name="status_transaksi" class="form-control" required>
                            <option value="Baru">Baru</option>
                            <option value="Proses">Proses</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Diambil">Diambil</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status Pembayaran</label>
                        <select name="status_bayar" class="form-control" required>
                            <option value="Belum Dibayar">Belum Dibayar</option>
                            <option value="Dibayar">Dibayar</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control"
                            rows="3" placeholder="Catatan tambahan (opsional)"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-dismiss="modal">Batal</button>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Transaksi
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection