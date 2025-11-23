<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta charset="utf-8"/>
    <style>
        @import url("https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css");
        * {
          -webkit-font-smoothing: antialiased;
          box-sizing: border-box;
        }
        html,
        body {
          margin: 0px;
          height: 100%;
        }
        button:focus-visible {
          outline: 2px solid #4a90e2 !important;
          outline: -webkit-focus-ring-color auto 5px !important;
        }
        
        a {
          text-decoration: none;
        }

        .dashboard {
          background-color: #fffcf3;
          width: 100%;
          min-height: 100vh;
          position: absolute;
          padding-bottom: 80px;
        }

        body {
            overflow-y: auto;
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

        .dashboard .nav-links {
          position: absolute;
          top: 22px;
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

        .dashboard .logo-container {
          position: absolute;
          top: 15px;
          left: 60px;
          display: flex;
          align-items: center;
          gap: 12px;
        }

        .dashboard .homework {
          width: 100px;
          height: auto;
        }

        .dashboard .LIBRAE {
          width: 120px;
          height: 28px;
        }

        .dashboard .content-wrapper {
          margin-top: 60px;
          padding: 30px 120px;
        }

        .dashboard .search-section {
          display: flex;
          gap: 17px;
          margin-bottom: 20px;
          justify-content: center;
        }

        .dashboard .cari {
          position: relative;
          width: 699px;
          height: 60px;
        }

        .dashboard .rectangle-2 {
          width: 100%;
          height: 75%;
          background-color: #efefef;
          border-radius: 10px;
          border: 1px solid #1e3a5f;
        }

        .dashboard .search-input {
         position: absolute;
          top: 0;
          bottom: 0;
          width: 100%;
          height: 75%;
          padding: 12px 66px;
          background: transparent;
          border: none;
          font-family: 'Poppins', sans-serif;
          font-weight: 400;
          font-size: 16px;
          color: #333;
          
        }

        .dashboard .search {
          position: absolute;
          top: 8px;
          left: 30px;
          width: 28px;
          height: 45px;
          pointer-events: none;
          transform: translateY(-17%);
        }

        .dashboard .tombol-cari {
          width: 96px;
          height: 46px;
          background-color: #1e3a5f;
          border-radius: 10px;
          border: none;
          font-family: 'Poppins', sans-serif;
          font-weight: 600;
          color: #ffffff;
          font-size: 18px;
          cursor: pointer;
          transition: background-color 0.3s;
        }

        .dashboard .tombol-cari:hover {
          background-color: #2d5380;
        }

        .dashboard .filter-section {
          display: flex;
          gap: 16px;
          margin-bottom: 40px;
          justify-content: center;
        }

        .dashboard .filter-btn {
          padding: 10px 20px;
          background-color: #efefef;
          border-radius: 100px;
          border: 1px solid #1e3a5f;
          font-family: 'Poppins', sans-serif;
          font-weight: 600;
          color: #1e3a5f;
          font-size: 14px;
          cursor: pointer;
          transition: all 0.3s;
        }

        .dashboard .filter-btn.active {
          background-color: #1e3a5f;
          color: #ffffff;
        }

        .dashboard .filter-btn:hover {
          opacity: 0.8;
        }

        .dashboard .books-grid {
          display: grid;
          grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
          gap: 30px;
          margin-bottom: 50px;
        }

        .dashboard .book-card {
           background-color: #efefef;
            border-radius: 10px;
            padding: 22px 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .dashboard .book-cover {
          width: 180px;
          height: 272px;
          object-fit: cover;
          border-radius: 5px;
          margin-bottom: 20px;
        }

        .dashboard .book-title {
          font-family: 'Poppins', sans-serif;
          font-weight: 700;
          color: #1e3a5f;
          font-size: 18px;
          margin-bottom: 12px;
          min-height: 60px;
          text-align: center;
        }

        .dashboard .book-status {
          margin-bottom: 12px;
        }

        .dashboard .status-badge {
          display: inline-block;
          padding: 5px 12px;
          border-radius: 100px;
          font-family: 'Poppins', sans-serif;
          font-weight: 500;
          font-size: 14px;
          text-align: center;
        }

        .dashboard .status-badge.tersedia {
          background-color: #d4edda;
          color: #27ae60;
        }

        .dashboard .status-badge.dipinjam {
          background-color: #fff3cd;
          color: #fac541ff;
        }

        .dashboard .detail-btn {
          padding: 4px 16px;
          background-color: #4a90e2;
          border-radius: 5px;
          border: none;
          font-family: 'Poppins', sans-serif;
          font-weight: 500;
          color: #ffffff;
          font-size: 14px;
          cursor: pointer;
          transition: background-color 0.3s;
        }

        .dashboard .detail-btn:hover {
          background-color: #3a7bc8;
        }

        .dashboard .footer {
          position: absolute;
          bottom: 0;
          left: 0;
          width: 100%;
          height: 56px;
          background-color: #1e3a5f;
          z-index: 998;
        }

        .dashboard .text-wrapper-9 {
          text-align: center;
          padding-top: 19px;
          font-family: 'Poppins', sans-serif;
          font-weight: 400;
          color: #ffffff;
          font-size: 15px;
        }

        .dashboard .no-results {
          text-align: center;
          font-family: 'Poppins', sans-serif;
          font-weight: 400;
          font-size: 24px;
          color: #999;
          padding: 50px;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="dashboard">
    <div class="navbar">
        <div class="logo-container">
            <img class="homework" src="{{ asset('img/LOGO.svg') }}" alt="Logo">
        </div>
        <div class="nav-links">
            <a href="{{ route('books.index') }}">Beranda</a>
            <a href="{{ route('pages.tentang') }}">Tentang</a>
            <a href="{{ route('pages.kontak') }}">Kontak</a>
            <a href="{{ route('profile.show') }}">Profil</a>
            <a href="#"
              onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Logout
            </a>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

        <div class="content-wrapper">
            <form action="{{ route('books.index') }}" method="GET" class="search-section">
                <div class="cari">
                    <div class="rectangle-2"></div>
                    <input type="text" name="search" class="search-input" 
                           placeholder="Cari judul buku atau penulis..."
                           value="{{ request('search') }}">
                    <img class="search" src="{{ asset('img/search.svg') }}" alt="Search"/>
                </div>
                <button type="submit" class="tombol-cari">Cari</button>
            </form>

            <div class="filter-section">
                <a href="{{ route('books.index') }}" 
                   class="filter-btn {{ !request('Kategori') ? 'active' : '' }}">
                    All
                </a>
                <a href="{{ route('books.index', ['Kategori' => 'Fiksi']) }}" 
                   class="filter-btn {{ request('Kategori') == 'Fiksi' ? 'active' : '' }}">
                    Fiksi
                </a>
                <a href="{{ route('books.index', ['Kategori' => 'Non-Fiksi']) }}" 
                   class="filter-btn {{ request('Kategori') == 'Non-Fiksi' ? 'active' : '' }}">
                    Non-Fiksi
                </a>
                <a href="{{ route('books.index', ['Kategori' => 'Pembelajaran']) }}" 
                   class="filter-btn {{ request('Kategori') == 'Pembelajaran' ? 'active' : '' }}">
                    Pembelajaran
                </a>
            </div>

            <div class="books-grid">
                @forelse($books as $book)
                    <div class="book-card">
                        <img class="book-cover" 
                             src="{{ asset($book->Cover) }}" 
                             alt="{{ $book->Judul }}"/>
                        <div class="book-title">{{ $book->Judul }}</div>
                        <div class="book-status">
                            @if($book->sedangDipinjam)
                                <span class="status-badge dipinjam">Dipinjam</span>
                            @else
                                <span class="status-badge tersedia">Tersedia</span>
                            @endif
                        </div>
                        <a href="{{ route('books.show', $book->id) }}">
                            <button class="detail-btn">Lihat Detail</button>
                        </a>
                    </div>
                @empty
                    <div class="no-results" style="grid-column: 1 / -1;">
                        Tidak ada buku yang ditemukan.
                    </div>
                @endforelse
            </div>
        </div>

        <footer class="footer">
            <p class="text-wrapper-9">© 2025 LIBRAE Perpustakaan Digital.</p>
        </footer>
    </div>
</body>
</html>