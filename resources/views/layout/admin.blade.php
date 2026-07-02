<!DOCTYPE html>
<html>
    @php
$profil = DB::table('profil_himpunans')->first();
@endphp
<head>
    <title>Admin Himpunan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            font-family:'Poppins',sans-serif;
        }

        body{
    margin:0;

    background:
    linear-gradient(
    rgba(0, 187, 197, 0.52),
    rgba(0, 0, 0, 0.55)
    ),
    url('/logo/HMD.jpg');

    background-size:cover;
    background-position:center;
    background-attachment:fixed;
}

        /* SIDEBAR */

        .sidebar{
            width:250px;
            min-height:100vh;
            background:linear-gradient(180deg,#1e293b,#0f172a);
            padding:25px;
        }

        .logo{
            text-align:center;
            color:white;
            margin-bottom:25px;
        }

        .logo h4{
            margin-top:10px;
            font-weight:600;
        }

        .menu-link{
            color:white;
            text-decoration:none;
            display:block;
            padding:12px 15px;
            margin-bottom:10px;
            border-radius:12px;
            transition:.3s;
        }

        .menu-link:hover{
            background:#334155;
            color:white;
            transform:translateX(5px);
        }

        .logout{
            color:#ff6b6b !important;
        }

        /* HEADER */

        .header{
            background:white;
            padding:20px;
            border-bottom:1px solid #6b4040b9;
            box-shadow:0 2px 10px rgba(0,0,0,.05);
        }

        .header h5{
            margin:0;
            font-weight:600;
        }

        /* CONTENT */

        .content{
            padding:25px;
        }

        /* CARD GLOBAL */

.card{

    background:rgba(255, 255, 255, 0.27);

    backdrop-filter:blur(10px);

    border:none;

    border-radius:20px;

    box-shadow:0 8px 25px rgba(0,0,0,0.1);
}

        /* TABLE */

        .table{
            border-radius:15px;
            overflow:hidden;
        }

        .logo img{
    transition:0.3s;
}

.logo img:hover{
    transform:scale(1.08);
}

.watermark-logo{

    position:fixed;

    top:50%;
    left:60%;

    transform:translate(-50%,-50%);

    width:500px;
    height:500px;

    background:url('/logo/logo-himpunan.png');

    background-repeat:no-repeat;
    background-position:center;
    background-size:contain;

    opacity:0.05;

    pointer-events:none;

    z-index:0;
}

.sidebar,
.header,
.content{
    position:relative;
    z-index:2;
}

.active-menu{

    background:#2563eb;

    color:white !important;

    font-weight:600;

    box-shadow:0 5px 15px rgba(37,99,235,.3);

    transform:translateX(5px);

}


/*foter*/
.footer{
    margin-top:40px;
    padding:18px;
    text-align:center;

    background:rgba(15,23,42,.95);
    color:#fff;

    border-radius:15px;

    box-shadow:0 5px 15px rgba(0,0,0,.15);

    font-size:14px;
}

.footer small{
    color:#cbd5e1;
}

    </style>
</head>

<body>

<div class="watermark-logo"></div>
<div class="d-flex">

    <!-- SIDEBAR -->

    <div class="sidebar">

<div class="logo">

@if($profil->logo)

<img src="/logo/{{ $profil->logo }}"
     width="110"
     height="110"
     style="border-radius:50%; background:white; padding:5px; object-fit:cover;">

@else

<img src="/logo/logo-himpunan.png"
     width="120"
     height="120"
     style="border-radius:30%; background:white; padding:8px;">

@endif

<h5 class="text-white">
    {{ $profil->nama_himpunan }}
</h5>

    <small class="text-light">
        Sistem Informasi Himpunan
    </small>

</div>

        <a href="/admin"
        class="menu-link {{ request()->is('admin') ? 'active-menu' : '' }}">
            Dashboard
        </a>

        <a href="/admin/profil"
        class="menu-link {{ request()->is('admin/profil*') ? 'active-menu' : '' }}">
            Profil Himpunan
        </a>

       <a href="/admin/galeri"
        class="menu-link {{ request()->is('admin/galeri') ? 'active-menu' : '' }}">
            Galeri Kegiatan
        </a>

        <a href="/admin/anggota"
        class="menu-link {{ request()->is('admin/anggota*') ? 'active-menu' : '' }}">
            Data Anggota
        </a>

        <a href="/admin/kelola-profil"
        class="menu-link {{ request()->is('admin/kelola-profil*') ? 'active-menu' : '' }}">
            Kelola Profil
        </a>

        <a href="/admin/galeri/kelola-galeri"
        class="menu-link {{ request()->is('admin/galeri/kelola-galeri*') ? 'active-menu' : '' }}">
            Kelola Galeri
        </a>

        <a href="/logout" class="menu-link logout">
            Logout
        </a>

    </div>

    <!-- CONTENT -->

    <div class="flex-grow-1">

        <div class="header">
            <h5>
                Sistem Informasi {{ $profil->nama_himpunan }}
            </h5>
        </div>

<div class="content">

    @yield('content')

    <div class="footer">

        <h6 class="mb-1">
            {{ $profil->nama_himpunan }}
        </h6>

        <small>
            © {{ date('Y') }} Web Tugas Besar by Dosen
        </small>

        <br>

        <small>
            Developed by Dimas • Version 1.0
        </small>

    </div>

</div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '{{ session("success") }}',
    confirmButtonColor: '#16a34a'
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: '{{ session("error") }}',
    confirmButtonColor: '#dc2626'
});
</script>
@endif

</body>
</html>