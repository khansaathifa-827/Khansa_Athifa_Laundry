
@extends('layout.admin')

@section('title', $title)
@section('page-title', $header)

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Edit Outlet</h3>
    </div>

    <form action="{{ route('admin.outlet.update', $outlet->id_outlet) }}"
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
                <label>Nama Outlet</label>
                <input type="text"
                    name="nama_outlet"
                    class="form-control"
                    value="{{ old('nama_outlet', $outlet->nama_outlet) }}"
                    required>
            </div>

            <div class="form-group">
                <label>Alamat Outlet</label>
                <textarea name="alamat_outlet"
                    class="form-control"
                    rows="3"
                    required>{{ old('alamat_outlet', $outlet->alamat_outlet) }}</textarea>
            </div>

            <div class="form-group">
                <label>No Telepon</label>
                <input type="text"
                    name="no_tlp"
                    class="form-control"
                    value="{{ old('no_tlp', $outlet->no_tlp) }}"
                    required>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>

            <a href="{{ route('admin.outlet.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection
