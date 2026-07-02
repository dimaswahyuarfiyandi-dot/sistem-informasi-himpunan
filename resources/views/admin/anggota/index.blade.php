@extends('layout.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-0">👥 Data Anggota</h2>
        <small class="text-muted">
            Kelola seluruh anggota Himpunan Mahasiswa Digital
        </small>
    </div>

</div>

<form action="/admin/anggota" method="GET" class="mb-4">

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

<a href="/admin/anggota/create"
   class="btn btn-success mb-4">

   ➕ Tambah Anggota

</a>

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
                    <th width="220">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @foreach($data as $d)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>

                        <a href="/admin/anggota/show/{{ $d->id }}"
                           class="fw-bold text-primary text-decoration-none">

                            {{ $d->nama }}

                        </a>

                    </td>

                    <td>{{ $d->nim }}</td>

                    <td>{{ $d->angkatan }}</td>

                    <td>

                        @if($d->jabatan == 'Ketua')

                            <span class="badge bg-success">
                                Ketua
                            </span>

                         @elseif($d->jabatan == 'Wakil Ketua')

                            <span class="badge bg-primary">
                                Wakil Ketua
                            </span>

                        @elseif($d->jabatan == 'Sekretaris')

                            <span class="badge bg-info">
                                Sekretaris
                            </span>

                        @elseif($d->jabatan == 'Bendahara')

                            <span class="badge bg-warning text-dark">
                                Bendahara
                            </span>

                        @else

                            <span class="badge bg-secondary">
                                {{ $d->jabatan }}
                            </span>

                        @endif

                    </td>

                    <td>

                        <a href="/admin/anggota/show/{{ $d->id }}"
                           class="btn btn-info btn-sm">
                           Detail
                        </a>

                        <a href="/admin/anggota/edit/{{ $d->id }}"
                           class="btn btn-warning btn-sm">
                           Edit
                        </a>

                        <a href="/admin/anggota/delete/{{ $d->id }}"
                        class="btn btn-danger btn-sm btn-delete">
                        Hapus
                        </a>

                    </td>

                </tr>

                @endforeach

                @if($data->isEmpty())

                <tr>

                    <td colspan="6" class="text-center text-muted">
                        Tidak ada data anggota ditemukan
                    </td>

                </tr>

                @endif

            </tbody>

        </table>

    </div>

</div>

<script>
setTimeout(() => {
    document.querySelector('.alert')?.remove();
}, 3000);
</script>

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