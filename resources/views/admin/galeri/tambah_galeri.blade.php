@extends('layout.admin')

@section('content')

<h2 class="fw-bold">
Tambah Galeri
</h2>

<hr>

<div class="card shadow">

<div class="card-body">

<form action="/admin/galeri/kelola-galeri/store"
      method="POST"
      enctype="multipart/form-data">

@csrf

<div class="mb-3">

<label>Judul Kegiatan</label>

<input
type="text"
name="judul"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"
rows="5"
required></textarea>

</div>

<div class="mb-3">

<label>Foto Kegiatan</label>

<input
type="file"
name="foto"
class="form-control"
required>

</div>

<button class="btn btn-success">

💾 Simpan

</button>

<a href="/admin/galeri/kelola-galeri"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

@endsection