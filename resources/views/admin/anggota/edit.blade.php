@extends('layout.admin')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">✏️ Edit Anggota</h2>
    <p class="text-muted">
        Perbarui data anggota himpunan
    </p>
</div>

<div class="card">

    <div class="card-body p-4">

@if(session('error'))

<div class="alert alert-danger">

    {{ session('error') }}

</div>

@endif

        <form action="/admin/anggota/update/{{ $mhs->id }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="fw-bold">
                    Nama Lengkap
                </label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       value="{{ $mhs->nama }}">
            </div>

            <div class="mb-3">
                <label class="fw-bold">
                    NIM
                </label>

                <input type="text"
                       name="nim"
                       class="form-control"
                       value="{{ $mhs->nim }}">
            </div>

            <div class="mb-3">
                <label class="fw-bold">
                    Angkatan
                </label>

                <input type="text"
                       name="angkatan"
                       class="form-control"
                       value="{{ $mhs->angkatan }}">
            </div>

            <div class="mb-3">

                <label class="form-label fw-bold">Jabatan</label>

                <select name="jabatan" class="form-select">

                    <option value="Ketua"
                        {{ $mhs->jabatan=='Ketua'?'selected':'' }}>
                        Ketua
                    </option>

                    <option value="Wakil Ketua"
                        {{ $mhs->jabatan=='Wakil Ketua'?'selected':'' }}>
                        Wakil Ketua
                    </option>

                    <option value="Sekretaris"
                        {{ $mhs->jabatan=='Sekretaris'?'selected':'' }}>
                        Sekretaris
                    </option>

                    <option value="Bendahara"
                        {{ $mhs->jabatan=='Bendahara'?'selected':'' }}>
                        Bendahara
                    </option>

                    <option value="Anggota"
                        {{ $mhs->jabatan=='Anggota'?'selected':'' }}>
                        Anggota
                    </option>

                </select>

            </div>

            <div class="mb-3">
                <label class="fw-bold">
                    Tanggal Lahir
                </label>

                <input type="date"
                       name="tanggal_lahir"
                       class="form-control"
                       value="{{ $mhs->tanggal_lahir }}">
            </div>

            <div class="mb-3">
                <label class="fw-bold">
                    Nomor HP
                </label>

                <input type="text"
                       name="no_hp"
                       class="form-control"
                       value="{{ $mhs->no_hp }}">
            </div>

            <div class="mb-3">
                <label class="fw-bold">
                    Alamat
                </label>

                <textarea name="alamat"
                          rows="3"
                          class="form-control">{{ $mhs->alamat }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Password Baru</label>

                <input type="password"
                    name="password"
                    class="form-control"
                    placeholder="Kosongkan jika tidak ingin diubah">
            </div>


            <div class="mb-3">

                <label class="fw-bold">
                    Foto Saat Ini
                </label>

                <br>

                @if($mhs->foto)

                    <img src="/foto/{{ $mhs->foto }}"
                         width="120"
                         class="rounded mb-2 border">

                @else

                    <p class="text-muted">
                        Belum ada foto
                    </p>

                @endif

            </div>

            <div class="mb-3">

                <label class="fw-bold">
                    Ganti Foto
                </label>

                <input type="file"
                       name="foto"
                       class="form-control">

            </div>

            <hr>

            <a href="/admin/anggota"
               class="btn btn-secondary">
                ← Kembali
            </a>

            <button class="btn btn-warning">
                Update Data
            </button>

        </form>

    </div>

</div>

@endsection