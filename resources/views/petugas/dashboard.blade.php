<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Dashboard Petugas</title>

    <style>
        @import url("https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css");

        * {
            margin: 0; padding: 0; box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fffcf3;
        }

        .dashboard .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            z-index: 70;
            background: linear-gradient(90deg, rgba(30, 58, 95, 1) 0%, rgba(74, 144, 226, 1) 100%);
        }

        .dashboard .logo-container {
            position: absolute;
            top: 15px;
            left: 60px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dashboard .logo {
            width: 100px;
            height: auto;
        }

        .dashboard .nav-links {
            position: absolute;
            top: 18px;
            right: 60px;
            display: flex;
            gap: 40px;
        }

        .dashboard .nav-links a {
          font-family: 'Poppins', sans-serif;
          font-weight: 500;
          color: #ffffff;
          font-size: 16px;
          transition: opacity 0.3s;
        }

        .dashboard .nav-links a:hover {
            opacity: 0.8;
        }

        a {
            text-decoration: none;
        }

        .container {
            max-width: 1200px;
            margin: 100px auto 50px;
            padding: 40px;
        }

        h1 {
            color: #1e3a5f;
            margin-bottom: 10px;
            font-size: 32px;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .card h2 {
            color: #1e3a5f;
            margin-bottom: 15px;
            font-size: 24px;
        }

        .card p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .welcome-box {
            background: #3358a3;
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .alert-success {
            background-color: #4caf50;
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
    </style>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="dashboard">

    <div class="navbar">
        <div class="logo-container">
            <img class="logo" src="{{ asset('img/LOGO.svg') }}" alt="Logo">
        </div>

        <div class="nav-links">
            <a href="{{ route('petugas.dashboard') }}">Beranda</a>
            <a href="{{ route('petugas.buku') }}">Kelola Buku</a>
            <a href="{{ route('petugas.peminjaman') }}">Kelola Peminjaman</a>
            <a href="#"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Logout
            </a>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

    <div class="container">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="welcome-box">
            <h2>Selamat Datang, Petugas!</h2>
            <p>Anda login sebagai petugas perpustakaan LIBRAE</p>
        </div>

        <div class="card">
            <h2>Informasi</h2>
            <p>
                • Melihat semua permintaan peminjaman buku<br>
                • Menyetujui atau menolak permintaan peminjaman<br>
                • Mengelola status peminjaman
            </p>
        </div>
    </div>

</div>

</body>
</html>