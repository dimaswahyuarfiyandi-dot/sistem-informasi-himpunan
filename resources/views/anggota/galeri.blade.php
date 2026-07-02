@extends('layout.anggota')

@section('content')

<h2 class="fw-bold mb-1">
    📸 Galeri Kegiatan
</h2>

<p class="text-muted mb-4">
    Dokumentasi seluruh kegiatan Himpunan Mahasiswa Digital
</p>

<div class="row">

@forelse($galeri as $g)

<div class="col-md-4 mb-4">

<div class="card h-100 shadow border-0">

<img src="/galeri/{{ $g->foto }}"
     class="card-img-top"
     style="height:230px;object-fit:cover;cursor:pointer;"
     data-bs-toggle="modal"
     data-bs-target="#foto{{ $g->id }}">

<div class="card-body">

<h5 class="fw-bold">

{{ $g->judul }}

</h5>

<p class="text-muted">

{{ $g->deskripsi }}

</p>

<small class="text-secondary">

{{ date('d M Y', strtotime($g->created_at)) }}

</small>

</div>

</div>

</div>

<!-- Modal -->

<div class="modal fade"
     id="foto{{ $g->id }}"
     tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    {{ $g->judul }}
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body p-0">

                <img src="/galeri/{{ $g->foto }}"
                     class="img-fluid w-100">

            </div>

        </div>

    </div>

</div>

@empty

<div class="col-md-12">

<div class="alert alert-warning">

Belum ada dokumentasi kegiatan.

</div>

</div>

@endforelse

</div>

@endsection