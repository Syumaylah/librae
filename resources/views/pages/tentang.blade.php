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

        .tentang {
          background-color: #fffcf4;
          width: 100%;
          min-height: 100vh;
          position: relative;
          padding-bottom: 80px;
        }

        body {
          overflow-y: auto !important;
        }

        .tentang .navbar {
          position: fixed;
          top: 0;
          left: 0;
          width: 100%;
          height: 60px;
          z-index: 70;
          background: linear-gradient(90deg, rgba(30, 58, 95, 1) 0%, rgba(74, 144, 226, 1) 100%);
        }

        .tentang .nav-links {
          position: absolute;
          top: 22px;
          right: 60px;
          display: flex;
          gap: 40px;
        }

        .tentang .nav-links a {
          font-family: 'Poppins', sans-serif;
          font-weight: 500;
          color: #ffffff;
          font-size: 16px;
          transition: opacity 0.3s;
        }

        .tentang .nav-links a:hover {
          opacity: 0.8;
        }

        .tentang .logo-container {
          position: absolute;
          top: 15px;
          left: 60px;
          display: flex;
          align-items: center;
          gap: 12px;
        }

        .tentang .homework {
          width: 100px;
          height: auto;
        }

        .tentang .LIBRAE {
          width: 120px;
          height: 28px;
        }

        .tentang .content-wrapper {
          margin-top: 60px;
          padding: 30px 120px;
        }

        .tentang .page-title {
          font-family: 'Poppins', sans-serif;
          font-weight: 600;
          color: #000000;
          font-size: 48px;
          margin-bottom: 40px;
        }

        .tentang .about-card {
          background-color: #ffffff;
          border-radius: 20px;
          box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.25);
          padding: 50px;
        }

        .tentang .about-header {
          display: flex;
          align-items: center;
          gap: 20px;
          margin-bottom: 60px;
        }

        .tentang .logo-box {
          width: 100px;
          height: 100px;
          border-radius: 20px;
          background: linear-gradient(180deg, rgba(41, 79, 124, 1) 0%, rgba(74, 144, 226, 1) 100%);
          display: flex;
          align-items: center;
          justify-content: center;
        }

        .tentang .logo-icon {
          width: 65px;
          height: 65px;
        }

        .tentang .brand-name {
          font-family: "Poppins", sans-serif;
          font-weight: 600;
          color: #000000;
          font-size: 48px;
        }

        .tentang .about-description {
          font-family: 'Poppins', sans-serif;
          font-weight: 400;
          color: #1e3a5f;
          font-size: 24px;
          line-height: 1.6;
          text-align: justify;
        }

        .tentang .footer {
          position: absolute;
          bottom: 0;
          left: 0;
          width: 100%;
          height: 56px;
          background-color: #1e3a5f;
          z-index: 998;
        }

        .tentang .footer-text {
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
    <div class="tentang">
              <div class="navbar">
          <div class="logo-container">
              <img class="homework" src="{{ asset('img/LOGO.svg') }}" alt="Logo"/>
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

      <!-- Hidden Logout Form -->
      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
          @csrf
      </form>

        <div class="content-wrapper">
            <h1 class="page-title">Tentang LIBRAE</h1>
            
            <div class="about-card">
                <div class="about-header">
                    <div class="logo-box">
                        <img class="logo-icon" src="{{ asset('img/homework.svg') }}" alt="LIBRAE Logo"/>
                    </div>
                    <h2 class="brand-name">LIBRAE</h2>
                </div>
                
                <p class="about-description">
                    LIBRAE adalah platform manajemen perpustakaan modern yang dirancang untuk menghadirkan efisiensi dan kemudahan di era digital. Dengan teknologi canggih dan antarmuka yang ramah pengguna, LIBRAE menyederhanakan proses pengelolaan perpustakaan menjadi lebih cepat, cerdas, dan terintegrasi.
                </p>
            </div>
        </div>

        <footer class="footer">
            <p class="footer-text">© 2025 LIBRAE Perpustakaan Digital.</p>
        </footer>
    </div>
</body>
</html>
