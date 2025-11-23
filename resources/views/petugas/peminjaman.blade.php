<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Kelola Peminjaman</title>
    <style>
        @import url("https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css");

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fffcf3;
        }
        
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            z-index: 70;
            background: linear-gradient(90deg, rgba(30, 58, 95, 1) 0%, rgba(74, 144, 226, 1) 100%);
        }
        
        .logo-container {
            position: absolute;
            top: 15px;
            left: 60px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            width: 100px;
            height: auto;
        }
        
        .nav-links {
            position: absolute;
            top: 18px;
            right: 60px;
            display: flex;
            gap: 40px;
        }

        .nav-links a {
          font-family: 'Poppins', sans-serif;
          font-weight: 500;
          color: #ffffff;
          font-size: 16px;
          transition: opacity 0.3s;
          text-decoration: none;
        }
        
        .nav-links a:hover {
            opacity: 0.8;
        }

        .logout-btn {
            background-color: #dc3545;
            padding: 10px 20px;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        
        .logout-btn:hover { 
            background-color: #c82333; 
        }

        .page-title {
          font-family: 'Poppins', sans-serif;
          font-weight: 600;
          color: #000548ff;
          font-size: 32px;
          margin-bottom: 30px;
        }

        .container {
            max-width: 1400px;
            margin: 50px auto;
            padding: 40px;
        }
        
        h1 {
            color: #1e3a5f;
            margin-bottom: 30px;
            font-size: 32px;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-weight: 500;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .table-wrapper {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 18px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background-color: #1e3a5f;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            margin-right: 8px;
            transition: all 0.3s;
        }

        .btn-approve {
            background-color: #28a745;
            color: white;
        }

        .btn-approve:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }

        .btn-reject {
            background-color: #dc3545;
            color: white;
        }

        .btn-reject:hover {
            background-color: #c82333;
            transform: translateY(-2px);
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
            display: inline-block;
        }

        .status-menunggu {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-disetujui {
            background-color: #d4edda;
            color: #155724;
        }

        .status-ditolak {
            background-color: #f8d7da;
            color: #721c24;
        }

        .no-data {
            text-align: center;
            padding: 60px;
            color: #999;
            font-size: 18px;
        }

        .info-box {
            background: linear-gradient(135deg, #f8d7da 100%);
            color: #721c24;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .info-box p {
            margin: 0;
            font-size: 15px;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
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
        <h1 class="page-title">Kelola Peminjaman Buku</h1>


        <div class="info-box">
            <p><strong>Info:</strong> Setujui atau tolak permintaan peminjaman dari pengguna. Setelah disetujui, pengguna dapat membaca buku dalam format PDF.</p>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Durasi (Hari)</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $p)
                        <tr>
                            <td><strong>#{{ $p->id }}</strong></td>
                            <td>{{ $p->user->name }}</td>
                            <td><strong>{{ $p->book->Judul }}</strong></td>
                            <td>{{ $p->durasi_hari ?? '-' }} hari</td>
                            <td>{{ $p->tanggal_pinjam ? $p->tanggal_pinjam->format('d/m/Y') : '-' }}</td>
                            <td>{{ $p->tanggal_kembali ? $p->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                            <td>
                                <span class="status status-{{ strtolower($p->status) }}">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td>
                                @if($p->status == 'Menunggu')
                                    <form action="{{ route('petugas.peminjaman.approve', $p->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-approve" onclick="return confirm('Setujui peminjaman ini?')">Setujui</button>
                                    </form>
                                    <form action="{{ route('petugas.peminjaman.reject', $p->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-reject" onclick="return confirm('Tolak peminjaman ini?')">Tolak</button>
                                    </form>
                                @else
                                    <span style="color: #999;">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="no-data">
                                Belum ada peminjaman yang masuk
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>