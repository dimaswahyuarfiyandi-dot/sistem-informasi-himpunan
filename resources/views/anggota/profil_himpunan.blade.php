@extends('layout.anggota')

@section('content')

<div class="card mb-4" style="background:linear-gradient(135deg,#ff9966,#8e44ad); color:white;">
    <div class="card-body text-center p-5">

@if($profil->logo)

<img src="/logo/{{ $profil->logo }}"
     width="130"
     height="130"
     style="border-radius:50%; background:white; padding:8px; object-fit:cover;">

@else

<img src="/logo/logo-himpunan.png"
     width="130"
     height="130"
     style="border-radius:50%; background:white; padding:8px;">

@endif

        <h2 class="mt-3 fw-bold">
            {{ $profil->nama_himpunan }}
        </h2>

        <p class="mb-0">
            Sistem Informasi Organisasi Mahasiswa
        </p>

    </div>
</div>

<div class="row">

    <div class="col-md-6">

        <div class="card h-100">
            <div class="card-body">

                <h4 class="mb-3">🎯 Visi</h4>

                <p>
                    {{ $profil->visi }}
                </p>

            </div>
        </div>

    </div>

    <div class="col-md-6">

        <div class="card h-100">
            <div class="card-body">

                <h4 class="mb-3">🚀 Misi</h4>

                <ul>
                    {!! nl2br(e($profil->misi)) !!}
                </ul>

            </div>
        </div>

    </div>

</div>

<div class="card mt-4">

    <div class="card-body">

        <h4 class="mb-4">📌 Informasi Himpunan</h4>

        <div class="row text-center">

            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5>🏢 Organisasi</h5>
                        <p>{{ $profil->nama_himpunan }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5>📅 Berdiri</h5>
                        <p>{{ $profil->tahun_berdiri }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5>👥 Anggota</h5>
                        <p>{{ $total }} Orang</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

<div class="card mt-4">

    <div class="card-body">

        <h4 class="mb-4 text-center">
            🏛 Struktur Organisasi
        </h4>

        <div class="row">

            <div class="col-md-12 text-center mb-4">

                <div class="card text-white"
                     style="background:#16a34a;">

                    <div class="card-body">

<h4>Ketua Himpunan</h4>

@if($ketua)

    @if($ketua->foto)
        <img src="/foto/{{ $ketua->foto }}"
             width="90"
             height="90"
             class="rounded-circle mb-3"
             style="object-fit:cover;border:3px solid white;">
    @endif

    <p class="mb-0 fw-bold">
        {{ $ketua->nama }}
    </p>

@else

    <p>Belum ada Ketua</p>

@endif

                    </div>

                </div>

            </div>


            <div class="col-md-12 text-center mb-4">

                <div class="card">

                    <div class="card-body text-center">

            <h5>

                Wakil Ketua

            </h5>

            @if($wakil)

                @if($wakil->foto)

                    <img src="/foto/{{ $wakil->foto }}"
                         width="85"
                         height="85"
                         class="rounded-circle mb-3"
                         style="object-fit:cover;">

                @endif

                <p class="fw-bold mb-0">

                    {{ $wakil->nama }}

                </p>

            @else

                Belum ada Wakil Ketua

            @endif

        </div>

    </div>

</div>

            <div class="col-md-6">

                <div class="card">

                    <div class="card-body text-center">

<h5>Sekretaris</h5>

@if($sekretaris)

    @if($sekretaris->foto)
        <img src="/foto/{{ $sekretaris->foto }}"
             width="80"
             height="80"
             class="rounded-circle mb-3"
             style="object-fit:cover;">
    @endif

    <p class="mb-0 fw-bold">
        {{ $sekretaris->nama }}
    </p>

@else

    <p>Belum ada Sekretaris</p>

@endif

                    </div>

                </div>

            </div>

            <div class="col-md-6">

                <div class="card">

                    <div class="card-body text-center">

<h5>Bendahara</h5>

@if($bendahara)

    @if($bendahara->foto)
        <img src="/foto/{{ $bendahara->foto }}"
             width="80"
             height="80"
             class="rounded-circle mb-3"
             style="object-fit:cover;">
    @endif

    <p class="mb-0 fw-bold">
        {{ $bendahara->nama }}
    </p>

@else

    <p>Belum ada Bendahara</p>

@endif

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection