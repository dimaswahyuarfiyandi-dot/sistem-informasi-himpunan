@extends('layout.anggota')

@section('content')

<!-- BANNER -->

<div class="card mb-4" style="background:linear-gradient(135deg,#2563eb,#1d4ed8); color:white;">

    <div class="card-body p-4">

        <h2>
            👋 Selamat Datang {{ $anggota->nama }}
        </h2>

        <p class="mb-0">

            Selamat datang di Sistem Informasi Himpunan Mahasiswa Digital

        </p>

    </div>

</div>

<!-- STATISTIK -->

<div class="row">

    <div class="col-md-4 mb-3">

        <div class="card text-white" style="background:#2563eb;">

            <div class="card-body">

                <h6>👥 Total Anggota</h6>

                <h1>{{ $total }}</h1>

            </div>

        </div>

    </div>

    <div class="col-md-4 mb-3">

        <div class="card text-white" style="background:#16a34a;">

            <div class="card-body">

                <h6>👔 Total Pengurus</h6>

                <h1>{{ $totalPengurus }}</h1>

            </div>

        </div>

    </div>

    <div class="col-md-4 mb-3">

        <div class="card text-white" style="background:#8b5cf6;">

            <div class="card-body">

                <h6>📸 Total Galeri</h6>

                <h1>{{ $totalGaleri }}</h1>

            </div>

        </div>

    </div>

</div>

<!-- PROFIL SINGKAT -->

<div class="card mt-4">

    <div class="card-header bg-white">

        <h5 class="mb-0">

            👤 Profil Singkat

        </h5>

    </div>

    <div class="card-body">

        <div class="row align-items-center">

            <div class="col-md-3 text-center">

                @if($anggota->foto)

                    <img src="/foto/{{ $anggota->foto }}"
                         width="170"
                         height="170"
                         style="border-radius:50%;object-fit:cover;">

                @endif

            </div>

            <div class="col-md-9">

                <table class="table table-borderless">

                    <tr>

                        <th width="180">Nama</th>

                        <td>{{ $anggota->nama }}</td>

                    </tr>

                    <tr>

                        <th>NIM</th>

                        <td>{{ $anggota->nim }}</td>

                    </tr>

                    <tr>

                        <th>Jabatan</th>

                        <td>{{ $anggota->jabatan }}</td>

                    </tr>

                    <tr>

                        <th>Angkatan</th>

                        <td>{{ $anggota->angkatan }}</td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- AKTIVITAS TERBARU -->

<div class="card mt-4">

    <div class="card-header bg-white">

        <h5 class="mb-0">

            🕒 Aktivitas Terbaru

        </h5>

    </div>

    <div class="card-body">

        @forelse($aktivitasTerbaru as $a)

            <div class="mb-3 pb-3 border-bottom">

                <h6 class="fw-bold">

                    📸 {{ $a->judul }}

                </h6>

                <small class="text-muted">

                    Ditambahkan pada
                    {{ date('d M Y H:i', strtotime($a->created_at)) }}

                </small>

            </div>

        @empty

            <p class="text-muted">

                Belum ada aktivitas.

            </p>

        @endforelse

    </div>

</div>

@endsection