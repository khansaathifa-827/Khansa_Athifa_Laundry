@extends('layout.admin')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Edit Member</h3>
    </div>

    <form action="{{ route('admin.member.update', $member->id_member) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="card-body">

            @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan"
                    class="form-control"
                    value="{{ old('nama_pelanggan', $member->nama_pelanggan) }}"
                    required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat_pelanggan"
                    class="form-control" rows="3"
                    required>{{ old('alamat_pelanggan', $member->alamat_pelanggan) }}</textarea>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="Laki-laki"
                        {{ old('jenis_kelamin', $member->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>

                    <option value="Perempuan"
                        {{ old('jenis_kelamin', $member->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>No. Telepon</label>
                <input type="text" name="no_tlp"
                    class="form-control"
                    value="{{ old('no_tlp', $member->no_tlp) }}"
                    maxlength="15" required>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.member.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection