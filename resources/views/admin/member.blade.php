@extends('layout.admin')

@section('page-title', 'Data Member')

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

        <form action="/admin/member" method="GET" class="mb-3">
            <div class="input-group" style="max-width: 450px;">
                <input
                    type="text"
                    name="keyword"
                    class="form-control"
                    placeholder="Cari nama atau nomor telepon..."
                    value="{{ $keyword ?? '' }}">

                <div class="input-group-append">
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-search"></i> Cari
                    </button>

                    <a href="/admin/member" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <button type="button" class="btn btn-primary mb-3"
            data-toggle="modal" data-target="#modalTambah">
            <i class="fas fa-plus"></i> Tambah Member
        </button>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pelanggan</th>
                        <th>Alamat</th>
                        <th>Jenis Kelamin</th>
                        <th>No. Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($members as $member)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $member->nama_pelanggan }}</td>
                        <td>{{ $member->alamat_pelanggan }}</td>
                        <td>{{ $member->jenis_kelamin }}</td>
                        <td>{{ $member->no_tlp }}</td>

                        <td class="text-center">
                            <div class="action-buttons">

                                <a href="{{ route('admin.member.edit', $member->id_member) }}"
                                    class="btn-action btn-edit">
                                    <i class="fas fa-edit"></i>
                                    <span>Edit</span>
                                </a>

                                <form action="{{ route('admin.member.destroy', $member->id_member) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus member ini?')">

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
                            Belum ada data member.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <div class="card-footer">
        Jumlah Member: {{ $members->count() }}
    </div>
</div>


{{-- Modal Tambah Member --}}
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form action="{{ route('admin.member.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">{{ $inputtitle }}</h5>

                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan"
                            class="form-control" maxlength="100" required>
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat_pelanggan"
                            class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_tlp"
                            class="form-control" maxlength="15" required>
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