@extends('layout.admin')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Tambah Anggota</h2>
    <p class="text-muted">
        Tambahkan data anggota himpunan baru
    </p>
</div>

<div class="card">

    <div class="card-body p-4">

@if(session('error'))

<div class="alert alert-danger">

    {{ session('error') }}

</div>

@endif

        <form action="/admin/anggota/store"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row">

                <!-- FORM -->

                <div class="col-md-8">

                   <div class="mb-3">
    <label class="fw-bold">
        Nama Lengkap
    </label>

    <input type="text"
           name="nama"
           value="{{ old('nama') }}"
           class="form-control @error('nama') is-invalid @enderror"
           placeholder="Masukkan nama anggota">

    @error('nama')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>


<div class="mb-3">
    <label class="fw-bold">
        NIM
    </label>

    <input type="text"
           name="nim"
           value="{{ old('nim') }}"
           class="form-control @error('nim') is-invalid @enderror"
           placeholder="Masukkan NIM">

    @error('nim')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>


<div class="mb-3">
    <label class="fw-bold">
        Angkatan
    </label>

    <input type="text"
           name="angkatan"
           value="{{ old('angkatan') }}"
           class="form-control @error('angkatan') is-invalid @enderror"
           placeholder="Contoh: 2024">

    @error('angkatan')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>


<div class="mb-3">
    <label class="form-label fw-bold">Jabatan</label>

    <select
        name="jabatan"
        class="form-select @error('jabatan') is-invalid @enderror">

        <option value="">Pilih Jabatan</option>

        <option value="Ketua" {{ old('jabatan')=='Ketua'?'selected':'' }}>Ketua</option>
        <option value="Wakil Ketua" {{ old('jabatan')=='Wakil Ketua'?'selected':'' }}>Wakil Ketua</option>
        <option value="Sekretaris" {{ old('jabatan')=='Sekretaris'?'selected':'' }}>Sekretaris</option>
        <option value="Bendahara" {{ old('jabatan')=='Bendahara'?'selected':'' }}>Bendahara</option>
        <option value="Anggota" {{ old('jabatan')=='Anggota'?'selected':'' }}>Anggota</option>

    </select>

    @error('jabatan')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>


<div class="mb-3">
    <label class="fw-bold">
        Tanggal Lahir
    </label>

    <input type="date"
           name="tanggal_lahir"
           value="{{ old('tanggal_lahir') }}"
           class="form-control @error('tanggal_lahir') is-invalid @enderror">

    @error('tanggal_lahir')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>


<div class="mb-3">
    <label class="fw-bold">
        Nomor HP
    </label>

    <input type="text"
           name="no_hp"
           value="{{ old('no_hp') }}"
           class="form-control @error('no_hp') is-invalid @enderror"
           placeholder="08xxxxxxxxxx">

    @error('no_hp')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>


<div class="mb-3">
    <label class="fw-bold">
        Alamat
    </label>

    <textarea
        name="alamat"
        rows="3"
        class="form-control @error('alamat') is-invalid @enderror"
        placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>

    @error('alamat')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>


<div class="mb-3">
    <label class="form-label fw-bold">
        Password
    </label>

    <input type="password"
           name="password"
           class="form-control @error('password') is-invalid @enderror"
           placeholder="Masukkan password">

    @error('password')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>



<div class="mb-3">
    <label class="fw-bold">
        Foto Anggota
    </label>

    <input type="file"
           name="foto"
           class="form-control @error('foto') is-invalid @enderror">

    @error('foto')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>


<hr>

<a href="/admin/anggota"
   class="btn btn-secondary">
    ← Kembali
</a>

<button class="btn btn-success">
    Simpan Data
</button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection