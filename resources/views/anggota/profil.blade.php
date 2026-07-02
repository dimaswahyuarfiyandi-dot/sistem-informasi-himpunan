@extends('layout.anggota')

@section('content')

<div class="card shadow">

    <div class="card-header">

        <h4>👤 Profil Saya</h4>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-4 text-center">

                @if($anggota->foto)

                    <img src="/foto/{{ $anggota->foto }}"
                         width="180"
                         height="180"
                         style="border-radius:50%;object-fit:cover;">

                @endif

            </div>

            <div class="col-md-8">

                <table class="table">

                    <tr>
                        <th width="180">Nama</th>
                        <td>{{ $anggota->nama }}</td>
                    </tr>

                    <tr>
                        <th>NIM</th>
                        <td>{{ $anggota->nim }}</td>
                    </tr>

                    <tr>
                        <th>Angkatan</th>
                        <td>{{ $anggota->angkatan }}</td>
                    </tr>

                    <tr>
                        <th>Jabatan</th>
                        <td>{{ $anggota->jabatan }}</td>
                    </tr>

                    <tr>
                        <th>No HP</th>
                        <td>{{ $anggota->no_hp }}</td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>{{ $anggota->alamat }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Lahir</th>
                        <td>{{ $anggota->tanggal_lahir }}</td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection