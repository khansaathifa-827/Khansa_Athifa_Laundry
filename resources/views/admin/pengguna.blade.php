@extends('layout.admin')

@section('page-title', 'Data Pengelola')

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

        <form action="/admin/pengguna" method="GET" class="mb-3">
            <div class="input-group" style="max-width: 450px;">
                <input
                    type="text"
                    name="keyword"
                    class="form-control"
                    placeholder="Cari nama, username, atau role..."
                    value="{{ $keyword ?? '' }}">

                <div class="input-group-append">
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-search"></i> Cari
                    </button>

                    <a href="/admin/pengguna" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <button type="button" class="btn btn-primary mb-3"
            data-toggle="modal" data-target="#modalTambah">
            <i class="fas fa-plus"></i> Tambah Pengelola
        </button>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pengguna</th>
                        <th>Username</th>
                        <th>ID Outlet</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($penggunas as $pengguna)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pengguna->nama_pengguna }}</td>
                        <td>{{ $pengguna->username }}</td>
                        <td>{{ $pengguna->id_outlet }}</td>
                        <td>{{ $pengguna->role }}</td>

                        <td class="text-center">
                            <div class="action-buttons">

                                <a href="{{ route('admin.pengguna.edit', $pengguna->id_user) }}"
                                    class="btn-action btn-edit">
                                    <i class="fas fa-edit"></i>
                                    <span>Edit</span>
                                </a>

                                <form action="{{ route('admin.pengguna.destroy', $pengguna->id_user) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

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
                            Belum ada data pengguna.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer">
        Jumlah Pengguna: {{ $penggunas->count() }}
    </div>
</div>

{{-- Modal Tambah Pengguna --}}
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form action="{{ route('admin.pengguna.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">{{ $inputtitle }}</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Nama Pengguna</label>
                        <input type="text" name="nama_pengguna"
                            class="form-control" maxlength="100" required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username"
                            class="form-control" maxlength="30" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password"
                            class="form-control" minlength="8" required>
                    </div>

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
                        <label>Role</label>
                        <select name="role" class="form-control" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="Admin">Admin</option>
                            <option value="Kasir">Kasir</option>
                            <option value="Owner">Owner</option>
                        </select>
                    </div>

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