@extends('layout.visit')

@section('title', 'Profil Member | My Laundry')
@section('page-title', 'Profil Member')

@section('content')

<div class="row align-items-stretch">

    {{-- KOLOM KIRI: INFORMASI PROFIL --}}
    <div class="col-md-4 d-flex flex-column">

        <div class="card card-secondary card-outline flex-fill">

            {{-- Foto dan Identitas --}}
            <div class="card-body box-profile">

                <div class="text-center">
                    <img
                        id="previewFoto"
                        class="profile-user-img img-fluid img-circle"
                        src="{{ $pelanggan->foto
                            ? asset('storage/' . $pelanggan->foto)
                            : 'https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_960_720.png' }}"
                        alt="Foto Profil"
                        style="width: 120px; height: 120px; object-fit: cover;">
                </div>

                <h3 class="profile-username text-center">
                    {{ $pelanggan->nama_pelanggan }}
                </h3>

                <p class="text-muted text-center">
                    {{ $pelanggan->email }}
                </p>

                <div class="text-center">
                    @if($pelanggan->id_member)
                    <span class="badge badge-success">
                        Member Aktif
                    </span>
                    @else
                    <span class="badge badge-warning">
                        Belum Menjadi Member
                    </span>
                    @endif
                </div>

            </div>

            {{-- Informasi Member --}}
            <div class="card-header">
                <h3 class="card-title">Informasi Member</h3>
            </div>

            <div class="card-body">

                <strong>
                    <i class="fas fa-user mr-1"></i>
                    Nama Lengkap
                </strong>

                <p class="text-muted">
                    {{ $pelanggan->nama_pelanggan }}
                </p>

                <hr>

                <strong>
                    <i class="fas fa-map-marker-alt mr-1"></i>
                    Alamat
                </strong>

                <p class="text-muted">
                    {{ $pelanggan->alamat ?? 'Belum diisi' }}
                </p>

                <hr>

                <strong>
                    <i class="fas fa-phone-alt mr-1"></i>
                    Nomor Telepon
                </strong>

                <p class="text-muted">
                    {{ $pelanggan->no_tlp ?? 'Belum diisi' }}
                </p>

                <hr>

                <strong>
                    <i class="fas fa-venus-mars mr-1"></i>
                    Jenis Kelamin
                </strong>

                <p class="text-muted mb-0">
                    {{ $pelanggan->member->jenis_kelamin ?? 'Belum diisi' }}
                </p>

            </div>

        </div>

    </div>


    {{-- KOLOM KANAN: FORM UPDATE PROFIL --}}
    <div class="col-md-8 d-flex flex-column">

        <div class="card card-secondary flex-fill">

            <div class="card-header">
                <h3 class="card-title">Form Update Profile</h3>
            </div>

            <div class="card-body">

                {{-- Notifikasi Berhasil --}}
                @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif

                {{-- Notifikasi Kesalahan --}}
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('member.update') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Nama Lengkap --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">
                            Nama Lengkap
                        </label>

                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control"
                                name="nama_pelanggan"
                                value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}"
                                required>
                        </div>
                    </div>

                    {{-- Foto Profil --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">
                            Foto Profil
                        </label>

                        <div class="col-sm-9">
                            <input type="file"
                                class="form-control-file"
                                name="foto"
                                id="foto"
                                accept="image/png,image/jpeg,image/jpg">

                            <small class="text-muted">
                                Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                            </small>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">
                            Email
                        </label>

                        <div class="col-sm-9">
                            <input type="email"
                                class="form-control"
                                value="{{ $pelanggan->email }}"
                                disabled>

                            <small class="text-muted">
                                Email digunakan untuk login dan tidak dapat diubah.
                            </small>
                        </div>
                    </div>

                    {{-- Nomor Telepon --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">
                            Nomor Telepon
                        </label>

                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control"
                                name="no_tlp"
                                maxlength="15"
                                value="{{ old('no_tlp', $pelanggan->no_tlp) }}"
                                required>
                        </div>
                    </div>

                    {{-- Alamat --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">
                            Alamat
                        </label>

                        <div class="col-sm-9">
                            <textarea
                                class="form-control"
                                name="alamat"
                                rows="3"
                                required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
                        </div>
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">
                            Jenis Kelamin
                        </label>

                        <div class="col-sm-9">
                            <select name="jenis_kelamin"
                                class="form-control"
                                required>

                                <option value="">
                                    -- Pilih Jenis Kelamin --
                                </option>

                                <option value="Laki-laki"
                                    {{ old('jenis_kelamin', $pelanggan->member->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="Perempuan"
                                    {{ old('jenis_kelamin', $pelanggan->member->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>

                            </select>
                        </div>
                    </div>

                    <hr>

                    {{-- Tombol Simpan --}}
                    <div class="form-group row mb-0">
                        <div class="offset-sm-3 col-sm-9">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

{{-- Preview Foto Sebelum Disimpan --}}
<script>
    document.getElementById('foto').addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function(e) {
                document.getElementById('previewFoto').src = e.target.result;
            };

            reader.readAsDataURL(file);
        }
    });
</script>

@endsection