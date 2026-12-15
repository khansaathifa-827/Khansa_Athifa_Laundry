@extends('layout.admin')

@section('page-title', 'Data Paket')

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
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="/admin/paket" method="GET" class="mb-3">
            <div class="input-group" style="max-width: 450px;">
                <input
                    type="text"
                    name="keyword"
                    class="form-control"
                    placeholder="Cari nama atau jenis paket..."
                    value="{{ $keyword ?? '' }}">

                <div class="input-group-append">
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-search"></i> Cari
                    </button>

                    <a href="/admin/paket" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <button type="button" class="btn btn-primary mb-3"
            data-toggle="modal" data-target="#modalTambah">
            <i class="fas fa-plus"></i> Tambah Paket
        </button>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Outlet</th>
                        <th>Jenis Paket</th>
                        <th>Nama Paket</th>
                        <th>Harga</th>
                        <th>Stok (Kg)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pakets as $paket)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $paket->outlet->nama_outlet ?? '-' }}</td>
                        <td>{{ $paket->jenis_paket }}</td>
                        <td>{{ $paket->nama_paket }}</td>
                        <td>Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                        <td>{{ number_format($paket->stok, 2, ',', '.') }} Kg</td>

                        <td class="text-center">
                            <div class="action-buttons">

                                <a href="{{ route('admin.paket.edit', $paket->id_paket) }}"
                                    class="btn-action btn-edit">
                                    <i class="fas fa-edit"></i>
                                    <span>Edit</span>
                                </a>

                                <form action="{{ route('admin.paket.destroy', $paket->id_paket) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus paket ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-action btn-delete">
                                        <i class="fas fa-trash"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada data paket.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <div class="card-footer">
        Jumlah Paket: {{ $pakets->count() }}
    </div>
</div>

{{-- Modal Tambah Paket --}}
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form action="{{ route('admin.paket.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">{{ $inputtitle }}</h5>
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
                        <label>Jenis Paket</label>
                        <select name="jenis_paket" class="form-control" required>
                            <option value="">-- Pilih Jenis Paket --</option>
                            <option value="Kiloan">Kiloan</option>
                            <option value="Selimut">Selimut</option>
                            <option value="Bed Cover">Bed Cover</option>
                            <option value="Kaos">Kaos</option>
                            <option value="Lain">Lain</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nama Paket</label>
                        <input type="text" name="nama_paket"
                            class="form-control" maxlength="100" required>
                    </div>

                    <div class="form-group">
                        <label>Harga</label>
                        <input type="number" name="harga"
                            class="form-control" min="0" required>
                    </div>

                    <div class="form-group">
                        <label>Stok (Kg)</label>
                        <input type="number" name="stok"
                            class="form-control" min="0" step="0.01" value="100" required>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-dismiss="modal">Batal</button>

                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                    </div>

            </form>

        </div>
    </div>
</div>

@endsection