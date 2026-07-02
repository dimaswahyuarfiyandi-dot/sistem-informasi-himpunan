@extends('layout.anggota')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-0">
            👥 Data Anggota
        </h2>

        <small class="text-muted">

            Daftar seluruh anggota Himpunan Mahasiswa Digital

        </small>

    </div>

</div>

<form method="GET" action="/anggota/data-anggota" class="mb-4">

    <div class="input-group">

        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari Nama atau NIM..."
            value="{{ request('search') }}">

        <button class="btn btn-primary">

            🔍 Cari

        </button>

    </div>

</form>

<div class="card">

<div class="card-body">

<div class="mb-3">

<span class="badge bg-primary">

Total : {{ $data->count() }}

</span>

</div>

<table class="table table-hover align-middle text-center">

<thead style="background:#1e293b;color:white;">

<tr>

<th>No</th>

<th>Nama</th>

<th>NIM</th>

<th>Angkatan</th>

<th>Jabatan</th>

<th width="120">

Aksi

</th>

</tr>

</thead>

<tbody>

@forelse($data as $d)

<tr>

<td>

{{ $loop->iteration }}

</td>

<td>

<a href="/anggota/detail/{{ $d->id }}"
class="fw-bold text-primary text-decoration-none">

{{ $d->nama }}

</a>

</td>

<td>

{{ $d->nim }}

</td>

<td>

{{ $d->angkatan }}

</td>

<td>

@if($d->jabatan=='Ketua')

<span class="badge bg-success">

Ketua

</span>

@elseif($d->jabatan=='Wakil Ketua')

<span class="badge bg-primary">

Wakil Ketua

</span>

@elseif($d->jabatan=='Sekretaris')

<span class="badge bg-info">

Sekretaris

</span>

@elseif($d->jabatan=='Bendahara')

<span class="badge bg-warning text-dark">

Bendahara

</span>

@else

<span class="badge bg-secondary">

Anggota

</span>

@endif

</td>

<td>

<a href="/anggota/detail/{{ $d->id }}"
class="btn btn-info btn-sm">

👁 Detail

</a>

</td>

</tr>

@empty

<tr>

<td colspan="7">

Tidak ada data anggota.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

@endsection