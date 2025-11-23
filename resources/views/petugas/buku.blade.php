<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Kelola Buku</title>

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
            font-size: 14px;
            text-transform: uppercase;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .btn-add {
            background-color: #1e3a5f;
            color: white;
            padding: 12px 20px;
            border: none;
            font-weight: 600;
            border-radius: 8px;
            margin-bottom: 20px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-add:hover { opacity: 0.85; }

        .btn-warning {
            background-color: #ffc107;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .btn-danger {
            background-color: #dc3545;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 13px;
            border: none;
            color: white;
            cursor: pointer;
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

        <h1 class="page-title">Kelola Buku</h1>

        <a href="{{ route('petugas.tambah') }}">
            <button class="btn-add">+ Tambah Buku</button>
        </a>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($books as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->Judul }}</td>
                        <td>{{ $item->Penulis }}</td>
                        <td>{{ $item->Kategori }}</td>
                        <td>
                            <a href="{{ route('petugas.edit', $item->id) }}">
                                <button class="btn-warning">Edit</button>
                            </a>

                            <form action="{{ route('petugas.hapus', $item->id) }}"
                                  method="POST" 
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>

</body>
</html>