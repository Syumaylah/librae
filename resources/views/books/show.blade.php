<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="utf-8" />
    <style>
        @import url("https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css");

        * {
            -webkit-font-smoothing: antialiased;
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            height: 100%;
        }

        button:focus-visible {
            outline: 2px solid #4a90e2 !important;
            outline: -webkit-focus-ring-color auto 5px !important;
        }

        a {
            text-decoration: none;
        }

        .detail-buku {
            background-color: #fffcf4;
            width: 100%;
            min-height: 100vh;
            position: relative;
            padding-bottom: 80px;
        }

        /* NAVBAR */
        .detail-buku .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            z-index: 70;
            background: linear-gradient(90deg, rgba(30, 58, 95, 1) 0%, rgba(74, 144, 226, 1) 100%);
        }

        .detail-buku .nav-links {
            position: absolute;
            top: 22px;
            right: 60px;
            display: flex;
            gap: 40px;
        }

        .detail-buku .nav-links a {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            color: #ffffff;
            font-size: 16px;
            transition: opacity 0.3s;
        }

        .detail-buku .nav-links a:hover {
            opacity: 0.8;
        }

        .detail-buku .logo-container {
            position: absolute;
            top: 15px;
            left: 60px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .detail-buku .homework {
            width: 100px;
            height: auto;
        }

        .detail-buku .content-wrapper {
            margin-top: 60px;
            padding: 30px 120px;
            display: flex;
            justify-content: center;
        }

        /* CARD */
        .detail-buku .book-detail-card {
            background-color: #ffffff;
            width: 100%;
            max-width: 480px;
            padding: 40px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            position: relative;
        }

        .detail-buku .book-cover-section {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
            background-color: #d1e6ff;
            padding: 30px;
            margin: -40px -40px 25px -40px;
        }

        .detail-buku .book-cover {
            width: 192px;
            height: 285px;
            object-fit: cover;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        /* BOOK INFO */
        .detail-buku .book-info {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 10px;
        }

        .detail-buku .category-badge {
            display: inline-block;
            padding: 5px 15px;
            background-color: #efefef;
            border-radius: 100px;
            border: 1px solid #1e3a5f;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            color: #1e3a5f;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .detail-buku .book-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            color: #1e3a5f;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .detail-buku .book-author {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            color: #1e3a5f;
            font-size: 16px;
            margin-bottom: 25px;
        }

        .detail-buku .description-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            color: #1e3a5f;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .detail-buku .book-description {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            color: #1e3a5f;
            font-size: 13px;
            text-align: justify;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .detail-buku .borrow-btn {
            width: 350px;
            height: 42px;
            padding: 0;
            background-color: #1e3a5f;
            border-radius: 15px;
            border: 1px solid #1e3a5f;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            color: #ffffff;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .detail-buku .borrow-btn:hover {
            background-color: #2d5380;
        }

        .detail-buku .footer {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 56px;
            background-color: #1e3a5f;
            z-index: 998;
        }

        .detail-buku .footer-text {
            text-align: center;
            padding-top: 19px;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            color: #ffffff;
            font-size: 15px;
        }
    </style>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<body>
    <div class="detail-buku">
        
        <div class="navbar">
            <div class="logo-container">
                <img class="homework" src="{{ asset('img/LOGO.svg') }}" alt="Logo" />
            </div>
            <div class="nav-links">
                <a href="{{ route('books.index') }}">Beranda</a>
                <a href="{{ route('pages.tentang') }}">Tentang</a>
                <a href="{{ route('pages.kontak') }}">Kontak</a>
                <a href="{{ route('profile.show') }}">Profil</a>
            </div>
        </div>

        <div class="content-wrapper">
            <div class="book-detail-card">
                
                <div class="book-cover-section">
                    <img class="book-cover" src="{{ asset($book->Cover) }}" alt="{{ $book->Judul }}" />
                </div>

                <div class="book-info">

                    <span class="category-badge">{{ $book->Kategori }}</span>

                    <h1 class="book-title">{{ $book->Judul }}</h1>
                    <p class="book-author">{{ $book->Penulis }}</p>

                    <h2 class="description-title">Deskripsi</h2>
                    <p class="book-description">{{ $book->Deskripsi }}</p>

                    @auth
                        @php
                            $sedangDipinjamOrangLain = \App\Models\Peminjaman::where('book_id', $book->id)
                                ->where('status', 'Disetujui')
                                ->where('user_id', '!=', Auth::id())
                                ->whereDate('tanggal_kembali', '>=', now())
                                ->exists();

                            $peminjamanUser = \App\Models\Peminjaman::where('user_id', Auth::id())
                                ->where('book_id', $book->id)
                                ->latest()
                                ->first();
                        @endphp

                        @if ($peminjamanUser && $peminjamanUser->status === 'Disetujui')

                            <a href="{{ route('books.pdf', $book->id) }}" target="_blank">
                                <button class="borrow-btn" style="background-color:#28a745;">
                                    <img class="Buku" src="{{ asset('img/Buku.svg') }}" alt="Buku" />
                                    Baca Sekarang
                                </button>
                            </a>

                            <form action="{{ route('peminjaman.kembalikan', $book->id) }}" method="POST" style="margin-top:12px;">
                                @csrf
                                <button class="borrow-btn" style="background-color:#dc3545;">
                                    Kembalikan Buku
                                </button>
                            </form>

                        @elseif ($peminjamanUser && $peminjamanUser->status === 'Menunggu')

                            <button class="borrow-btn" style="background-color:#ffc107; cursor:not-allowed;" disabled>
                                Menunggu Persetujuan
                            </button>

                        @elseif ($peminjamanUser && $peminjamanUser->status === 'Ditolak')

                            <form action="{{ route('books.pinjam', $book->id) }}" method="POST" id="borrowForm">
                                @csrf
                                <input type="hidden" name="durasi_hari" id="durasiInput">
                                <button type="button" class="borrow-btn" onclick="showDurasiModal()">
                                    Pinjam Lagi
                                </button>
                            </form>

                        @else
                            @if ($sedangDipinjamOrangLain)
                                <button class="borrow-btn" style="background-color:#6c757d;" disabled>
                                    Buku Sedang Dipinjam
                                </button>
                            @else
                                <form action="{{ route('books.pinjam', $book->id) }}" method="POST" id="borrowForm">
                                    @csrf
                                    <input type="hidden" name="durasi_hari" id="durasiInput">
                                    <button type="button" class="borrow-btn" onclick="showDurasiModal()">
                                        <img class="Buku" src="{{ asset('img/Buku.svg') }}" alt="Buku" />
                                        Pinjam Sekarang
                                    </button>
                                </form>
                            @endif
                        @endif

                    @else
                        <a href="{{ route('login') }}">
                            <button class="borrow-btn">
                                Login untuk Meminjam
                            </button>
                        </a>
                    @endauth

                </div>
            </div>
        </div>

        <footer class="footer">
            <p class="footer-text">© 2025 LIBRAE Perpustakaan Digital.</p>
        </footer>

    </div>

    <script>
        function showDurasiModal() {
            const durasi = prompt(
                'Berapa hari Anda ingin meminjam buku ini?\n(Minimal 1 hari, Maksimal 30 hari)'
            );

            if (durasi === null) return;

            const durasiNum = parseInt(durasi);

            if (isNaN(durasiNum) || durasiNum < 1 || durasiNum > 30) {
                alert('Durasi tidak valid! Masukkan angka 1–30.');
                return;
            }

            document.getElementById('durasiInput').value = durasiNum;
            document.getElementById('borrowForm').submit();
        }
    </script>

</body>
</html>