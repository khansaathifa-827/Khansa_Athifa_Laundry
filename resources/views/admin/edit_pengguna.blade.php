@extends('layout.admin')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Edit Pengelola</h3>
    </div>

    <form action="{{ route('admin.pengguna.update', $pengguna->id_user) }}"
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
                <label>Nama Pengguna</label>
                <input type="text" name="nama_pengguna"
                    class="form-control"
                    value="{{ old('nama_pengguna', $pengguna->nama_pengguna) }}"
                    required>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username"
                    class="form-control"
                    value="{{ old('username', $pengguna->username) }}"
                    required>
            </div>

            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="password"
                    class="form-control"
                    placeholder="Kosongkan jika tidak ingin mengganti password">
            </div>

            <div class="form-group">
                <label>Outlet</label>
                <select name="id_outlet" class="form-control" required>
                    @foreach ($outlets as $outlet)
                    <option value="{{ $outlet->id_outlet }}"
                        {{ old('id_outlet', $pengguna->id_outlet) == $outlet->id_outlet ? 'selected' : '' }}>
                        {{ $outlet->nama_outlet }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    @foreach (['Admin', 'Kasir', 'Owner'] as $role)
                    <option value="{{ $role }}"
                        {{ old('role', $pengguna->role) == $role ? 'selected' : '' }}>
                        {{ $role }}
                    </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.pengguna.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection