@extends('layout.admin')

@section('content')

<div class="card">

    <div class="card-body p-4">

        <div class="row">

            <!-- FOTO PROFIL -->

            <div class="col-md-4 text-center">

                @if($mhs->foto)

                    <img src="/foto/{{ $mhs->foto }}"
                         style="
                            width:220px;
                            height:220px;
                            object-fit:cover;
                            border-radius:50%;
                            border:5px solid #fff;
                            box-shadow:0 5px 20px rgba(0,0,0,.2);
                         ">

                @else

                    <img src="https://via.placeholder.com/220"
                         style="
                            width:220px;
                            height:220px;
                            border-radius:50%;
                         ">

                @endif

                <h2 class="mt-4 fw-bold">
                    {{ $mhs->nama }}
                </h2>

                @if($mhs->jabatan == 'Ketua')

                    <span class="badge bg-success fs-6">
                        Ketua
                    </span>

                @elseif($mhs->jabatan == 'Wakil Ketua')

                    <span class="badge bg-primary fs-6">
                        Wakil Ketua
                    </span>

                @elseif($mhs->jabatan == 'Sekretaris')

                    <span class="badge bg-info fs-6">
                        Sekretaris
                    </span>

                @elseif($mhs->jabatan == 'Bendahara')

                    <span class="badge bg-warning text-dark fs-6">
                        Bendahara
                    </span>

                @else

                    <span class="badge bg-secondary fs-6">
                        {{ $mhs->jabatan }}
                    </span>

                @endif

            </div>

            <!-- BIODATA -->

            <div class="col-md-8">

                <h3 class="fw-bold mb-4">
                    📋 Biodata Anggota
                </h3>

                <div class="card mb-3">
                    <div class="card-body">

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">NIM</div>
                            <div class="col-md-8">{{ $mhs->nim }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Angkatan</div>
                            <div class="col-md-8">{{ $mhs->angkatan }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Jabatan</div>
                            <div class="col-md-8">{{ $mhs->jabatan }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Tanggal Lahir</div>
                            <div class="col-md-8">{{ $mhs->tanggal_lahir }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">No HP</div>
                            <div class="col-md-8">{{ $mhs->no_hp }}</div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 fw-bold">Alamat</div>
                            <div class="col-md-8">{{ $mhs->alamat }}</div>
                        </div>

                    </div>
                </div>

                <a href="/admin/anggota"
                   class="btn btn-secondary">
                    ← Kembali
                </a>

                <a href="/admin/anggota/edit/{{ $mhs->id }}"
                   class="btn btn-warning">
                    ✏️ Edit Data
                </a>

            </div>

        </div>

    </div>

</div>

@endsection