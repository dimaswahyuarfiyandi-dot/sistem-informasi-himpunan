@extends('layout.admin')

@section('content')

<!-- BANNER -->

<div class="card mb-4" style="background:linear-gradient(135deg,#4f46e5,#7c3aed); color:white;">
    <div class="card-body p-4">
        <h2>👋 Selamat Datang Admin</h2>
        <p class="mb-0">
            Kelola data anggota, profil himpunan, dan kegiatan organisasi dengan mudah.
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



<div class="card mt-4">

    <div class="card-header bg-white">

        <h5 class="mb-0">
            🕒 Aktivitas Terbaru
        </h5>

    </div>

    <div class="card-body">

        @forelse($aktivitasTerbaru as $a)

            <div class="mb-3 pb-3 border-bottom">

                <h6 class="fw-bold mb-1">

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