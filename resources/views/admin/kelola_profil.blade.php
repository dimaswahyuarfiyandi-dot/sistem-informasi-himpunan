@extends('layout.admin')

@section('content')

<h2 class="fw-bold">⚙️ Kelola Profil Himpunan</h2>
<p class="text-muted">
    Ubah informasi profil himpunan melalui halaman ini.
</p>

<hr>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card shadow">

    <div class="card-body">

        <form action="/admin/kelola-profil/update"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="fw-bold">Nama Himpunan</label>
                <input type="text"
                       name="nama_himpunan"
                       class="form-control"
                       value="{{ $profil->nama_himpunan }}">
            </div>

            <div class="mb-3">
                <label class="fw-bold">Tahun Berdiri</label>
                <input type="text"
                       name="tahun_berdiri"
                       class="form-control"
                       value="{{ $profil->tahun_berdiri }}">
            </div>

            <div class="mb-3">
                <label class="fw-bold">Visi</label>
                <textarea name="visi"
                          rows="4"
                          class="form-control">{{ $profil->visi }}</textarea>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Misi</label>
                <textarea name="misi"
                          rows="6"
                          class="form-control">{{ $profil->misi }}</textarea>
            </div>

            <div class="mb-3">

                <label class="fw-bold">Logo Saat Ini</label>

                <br>

                @if($profil->logo)

                    <img src="/logo/{{ $profil->logo }}"
                         width="120"
                         class="mb-3 rounded">

                @else

                    <p class="text-muted">
                        Belum ada logo.
                    </p>

                @endif

            </div>

            <div class="mb-3">

                <label class="fw-bold">Ganti Logo</label>

                <input type="file"
                       name="logo"
                       class="form-control">

            </div>

            <hr>

            <button class="btn btn-success">
                💾 Simpan Perubahan
            </button>

        </form>

    </div>

</div>

@endsection