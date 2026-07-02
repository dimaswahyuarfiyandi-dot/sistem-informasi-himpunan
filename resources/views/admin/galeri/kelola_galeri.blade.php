@extends('layout.admin')

@section('content')

<h2 class="fw-bold">📸 Kelola Galeri</h2>

<p class="text-muted">
    Kelola seluruh kegiatan himpunan di sini.
</p>

<hr>

<a href="/admin/galeri/kelola-galeri/create"
   class="btn btn-primary mb-4">

    + Tambah Galeri

</a>

<div class="row">

@forelse($galeri as $g)

<div class="col-md-4 mb-4">

    <div class="card shadow h-100">

        <img src="/galeri/{{ $g->foto }}"
             class="card-img-top"
             style="height:220px;object-fit:cover;">

        <div class="card-body">

            <h5>{{ $g->judul }}</h5>

            <p class="text-muted">
                {{ $g->deskripsi }}
            </p>

        </div>

<div class="card-footer text-center">

    <a href="/admin/galeri/kelola-galeri/edit/{{ $g->id }}"
       class="btn btn-warning btn-sm">
        ✏ Edit
    </a>

<a href="/admin/galeri/kelola-galeri/delete/{{ $g->id }}"
   class="btn btn-danger btn-sm btn-delete">
    🗑 Hapus
</a>

</div>

    </div>

</div>

@empty

<div class="col-md-12">

<div class="alert alert-warning">

Belum ada foto kegiatan.

</div>

</div>

@endforelse

</div>

<script>

document.querySelectorAll('.btn-delete').forEach(function(button){

    button.addEventListener('click', function(e){

        e.preventDefault();

        let url = this.getAttribute('href');

        Swal.fire({

            title: 'Yakin ingin menghapus?',

            text: 'Data yang dihapus tidak dapat dikembalikan.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#dc3545',

            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Ya, Hapus',

            cancelButtonText: 'Batal'

        }).then((result)=>{

            if(result.isConfirmed){

                window.location.href = url;

            }

        });

    });

});

</script>

@endsection