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

        .kontak {
          background-color: #fffcf4;
          width: 100%;
          min-height: 100vh;
          position: relative;
          padding-bottom: 80px;
        }

        body {
            overflow-y: auto !important;
        }

        .kontak .navbar {
          position: fixed;
          top: 0;
          left: 0;
          width: 100%;
          height: 60px;
          z-index: 70;
          background: linear-gradient(90deg, rgba(30, 58, 95, 1) 0%, rgba(74, 144, 226, 1) 100%);
        }

        .kontak .nav-links {
          position: absolute;
          top: 22px;
          right: 60px;
          display: flex;
          gap: 40px;
        }

        .kontak .nav-links a {
          font-family: 'Poppins', sans-serif;
          font-weight: 500;
          color: #ffffff;
          font-size: 16px;
          transition: opacity 0.3s;
        }

        .kontak .nav-links a:hover {
          opacity: 0.8;
        }

        .kontak .logo-container {
          position: absolute;
          top: 15px;
          left: 60px;
          display: flex;
          align-items: center;
          gap: 12px;
        }

        .kontak .homework {
          width: 100px;
          height: auto;
        }

        .kontak .LIBRAE {
          width: 120px;
          height: 28px;
        }

        .kontak .content-wrapper {
          margin-top: 60px;
          padding: 30px 120px;
        }

        .kontak .page-title {
          font-family: "Poppins-SemiBold", Helvetica;
          font-weight: 600;
          color: #000000;
          font-size: 48px;
          margin-bottom: 40px;
        }

        .kontak .contact-container {
          display: flex;
          gap: 40px;
          align-items: flex-start;
        }

        .kontak .contact-card {
          flex: 1;
          background-color: #ffffff;
          border-radius: 20px;
          box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.25);
          padding: 40px;
        }

        .kontak .contact-item {
          display: flex;
          gap: 20px;
          margin-bottom: 40px;
        }

        .kontak .contact-item:last-child {
          margin-bottom: 0;
        }

        .kontak .contact-icon {
          width: 52px;
          height: 52px;
          flex-shrink: 0;
        }

        .kontak .contact-info {
          flex: 1;
        }

        .kontak .contact-label {
          font-family: "Poppins-SemiBold", Helvetica;
          font-weight: 600;
          color: #000000;
          font-size: 22px;
          margin-bottom: 5px;
        }

        .kontak .contact-text {
          font-family: "Poppins-Regular", Helvetica;
          font-weight: 400;
          color: #1e3a5f;
          font-size: 20px;
          line-height: 1.4;
        }

        .kontak .illustration-box {
          width: 150px;
          height: 150px;
          background: linear-gradient(180deg, rgba(41, 79, 124, 1) 0%, rgba(74, 144, 226, 1) 100%);
          border-radius: 20px;
          display: flex;
          align-items: center;
          justify-content: center;
          flex-shrink: 0;
        }

        .kontak .illustration-img {
          width: 80px;
          height: 80px;
        }

        .kontak .footer {
          position: absolute;
          bottom: 0;
          left: 0;
          width: 100%;
          height: 56px;
          background-color: #1e3a5f;
          z-index: 998;
        }

        .kontak .footer-text {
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
    <div class="kontak">
       <!-- NAVBAR -->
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
            <h1 class="page-title">Contact Us</h1>
            
            <div class="contact-container">
                <div class="contact-card">
                    <div class="contact-item">
                        <img class="contact-icon" src="{{ asset('img/vector.svg') }}" alt="Address"/>
                        <div class="contact-info">
                            <div class="contact-label">Alamat</div>
                            <div class="contact-text">Jl. Veteran No 10, Ketawanggede, Kota Malang, Jawa Timur</div>
                        </div>
                    </div>

                    <div class="contact-item">
                        <img class="contact-icon" src="{{ asset('img/call.svg') }}" alt="Phone"/>
                        <div class="contact-info">
                            <div class="contact-label">Telepon</div>
                            <div class="contact-text">+62895-3651-7818</div>
                        </div>
                    </div>

                    <div class="contact-item">
                        <img class="contact-icon" src="{{ asset('img/email.svg') }}" alt="Email"/>
                        <div class="contact-info">
                            <div class="contact-label">Email</div>
                            <div class="contact-text">librae@ac.id</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <footer class="footer">
            <p class="footer-text">© 2025 LIBRAE Perpustakaan Digital.</p>
        </footer>
    </div>
</body>
</html>