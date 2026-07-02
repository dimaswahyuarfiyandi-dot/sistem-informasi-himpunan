@extends('layout.admin')

@section('content')

<h2 class="fw-bold">✏ Edit Galeri</h2>

<p class="text-muted">
    Perbarui informasi kegiatan himpunan.
</p>

<hr>

<div class="card shadow-lg border-0">

    <div class="card-body p-4">

        <form action="/admin/galeri/kelola-galeri/update/{{ $galeri->id }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-4 text-center">

                <img src="/galeri/{{ $galeri->foto }}"
                     class="rounded shadow"
                     style="
                        width:280px;
                        height:180px;
                        object-fit:cover;
                     ">

            </div>

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Judul Kegiatan
                </label>

                <input type="text"
                       name="judul"
                       class="form-control"
                       value="{{ $galeri->judul }}">

            </div>

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi"
                    rows="4"
                    class="form-control">{{ $galeri->deskripsi }}</textarea>

            </div>

            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Ganti Foto (Opsional)
                </label>

                <input type="file"
                       name="foto"
                       class="form-control">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti foto.
                </small>

            </div>

            <button class="btn btn-success">

                💾 Update Galeri

            </button>

            <a href="/admin/galeri/kelola-galeri"
               class="btn btn-secondary">

                ← Kembali

            </a>

        </form>

    </div>

</div>

@endsection