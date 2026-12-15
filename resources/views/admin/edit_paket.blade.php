@extends('layout.admin')

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Edit Paket</h3>
    </div>

    <form action="{{ route('admin.paket.update', $paket->id_paket) }}"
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
                <label>Outlet</label>
                <select name="id_outlet" class="form-control" required>
                    @foreach ($outlets as $outlet)
                    <option value="{{ $outlet->id_outlet }}"
                        {{ old('id_outlet', $paket->id_outlet) == $outlet->id_outlet ? 'selected' : '' }}>
                        {{ $outlet->nama_outlet }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jenis Paket</label>
                <select name="jenis_paket" class="form-control" required>
                    @foreach (['Kiloan', 'Selimut', 'Bed Cover', 'Kaos', 'Lain'] as $jenis)
                    <option value="{{ $jenis }}"
                        {{ old('jenis_paket', $paket->jenis_paket) == $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Nama Paket</label>
                <input type="text" name="nama_paket"
                    class="form-control"
                    value="{{ old('nama_paket', $paket->nama_paket) }}"
                    maxlength="100" required>
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga"
                    class="form-control"
                    value="{{ old('harga', $paket->harga) }}"
                    min="0" required>
            </div>

            <div class="form-group">
                <label>Stok / Kuota Laundry (Kg)</label>
                <input type="number" name="stok"
                    class="form-control"
                    value="{{ old('stok', $paket->stok) }}"
                    min="0" step="0.01" required>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.paket.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection