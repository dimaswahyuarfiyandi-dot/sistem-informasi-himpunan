<!DOCTYPE html>
<html>
<head>
    <title>Login Admin </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            font-family:'Poppins',sans-serif;
        }

        body{

            height:100vh;
            margin:0;

            background:
            linear-gradient(
            rgba(0,0,0,0.2),
            rgba(0,0,0,0.2)
            ),
            linear-gradient(
            135deg,
            #ff9966,
            #8e44ad
            );

            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-card{

            width:420px;

            padding:40px;

            border-radius:25px;

            background:rgba(255,255,255,0.15);

            backdrop-filter:blur(15px);

            box-shadow:0 10px 35px rgba(0,0,0,.2);

            text-align:center;

            color:white;
        }

        .logo{

            width:110px;
            height:110px;

            border-radius:50%;

            background:white;

            padding:8px;

            object-fit:cover;

            margin-bottom:15px;
        }

.form-control{

    border:none;

    border-radius:12px;

    padding:14px;

    margin-bottom:18px;

    font-size:15px;
}

        .btn-login{

            background:white;

            border:none;

            border-radius:12px;

            padding:12px;

            font-weight:600;

            transition:.3s;
        }

        .btn-login:hover{

            transform:translateY(-2px);

            background:#f1f1f1;
        }

        .judul{

            font-weight:700;
        }

        .subjudul{

            font-size:14px;
            opacity:.9;
        }

    </style>

</head>

<body>

<div class="login-card">

    <img src="/logo/HMD.jpg"
         class="logo">

    <h2 class="judul">
        Himpunan Mahasiswa Digital
    </h2>

    <p class="subjudul">
        Sistem Informasi Himpunan Mahasiswa Digital
    </p>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/login">

        @csrf

        <input type="text"
            name="username"
            class="form-control"
            placeholder="Username Admin / NIM Anggota">


            
        <input
            type="password"
            name="password"
            class="form-control mb-3"
            placeholder="Password">

        <button class="btn btn-login w-100">
            Login
        </button>

    </form>

</div>

</body>
</html>