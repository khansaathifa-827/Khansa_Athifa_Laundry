@extends('layout.admin')

@section('page-title', 'Data Outlet')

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

        {{-- Form Pencarian Outlet --}}
        <form action="{{ route('admin.outlet.index') }}"
            method="GET" class="mb-3">

            <div class="input-group" style="max-width: 450px;">
                <input
                    type="text"
                    name="keyword"
                    class="form-control"
                    placeholder="Cari nama, alamat, atau nomor telepon..."
                    value="{{ $keyword ?? '' }}">

                <div class="input-group-append">
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-search"></i> Cari
                    </button>

                    <a href="{{ route('admin.outlet.index') }}"
                        class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        {{-- Tombol Tambah Outlet --}}
        <button type="button" class="btn btn-primary mb-3"
            data-toggle="modal" data-target="#modalTambah">
            <i class="fas fa-plus"></i> Tambah Outlet
        </button>

        {{-- Tabel Outlet --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Outlet</th>
                        <th>Alamat Outlet</th>
                        <th>No Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($outlets as $outlet)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $outlet->nama_outlet }}</td>
                        <td>{{ $outlet->alamat_outlet }}</td>
                        <td>{{ $outlet->no_tlp }}</td>

                        <td>
                            <div class="action-buttons">

                                <a href="{{ route('admin.outlet.edit', $outlet->id_outlet) }}"
                                    class="btn-action btn-edit">
                                    <i class="fas fa-edit"></i>
                                    <span>Edit</span>
                                </a>

                                <form action="{{ route('admin.outlet.destroy', $outlet->id_outlet) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                        <td colspan="5" class="text-center">
                            Belum ada data outlet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <div class="card-footer">
        Jumlah Outlet: {{ $outlets->count() }}
    </div>
</div>

{{-- Modal Tambah Outlet --}}
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form action="{{ route('admin.outlet.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">{{ $inputtitle }}</h5>

                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Nama Outlet</label>
                        <input type="text"
                            name="nama_outlet"
                            class="form-control"
                            placeholder="Masukkan nama outlet"
                            value="{{ old('nama_outlet') }}"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Alamat Outlet</label>
                        <textarea name="alamat_outlet"
                            class="form-control"
                            rows="3"
                            placeholder="Masukkan alamat outlet"
                            required>{{ old('alamat_outlet') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>No Telepon</label>
                        <input type="text"
                            name="no_tlp"
                            class="form-control"
                            placeholder="Masukkan nomor telepon"
                            value="{{ old('no_tlp') }}"
                            required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection