@extends('layout.admin')

@section('content')

<h2 class="fw-bold mb-1">📸 Galeri Kegiatan</h2>

<p class="text-muted mb-4">
    Dokumentasi seluruh kegiatan Himpunan Mahasiswa Digital
</p>

<div class="row">

@forelse($galeri as $g)

<div class="col-md-4 mb-4">

    <div class="card h-100 shadow-sm">

        <img src="/galeri/{{ $g->foto }}"
             class="card-img-top"
             style="height:220px; object-fit:cover;">

        <div class="card-body">

            <h5 class="fw-bold">
                {{ $g->judul }}
            </h5>

            <p class="text-muted">
                {{ $g->deskripsi }}
            </p>

        </div>

    </div>

</div>

@empty

<div class="col-md-12">

    <div class="alert alert-warning text-center">

        Belum ada kegiatan yang ditambahkan.

    </div>

</div>

@endforelse

</div>

@endsection