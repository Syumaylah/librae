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

        .user-profile {
          background-color: #fffcf4;
          width: 100%;
          min-height: 100vh;
          position: relative;
          padding-bottom: 80px;
        }

        body {
            overflow-y: auto !important;
        }

        .user-profile .navbar {
          position: fixed;
          top: 0;
          left: 0;
          width: 100%;
          height: 60px;
          z-index: 70;
          background: linear-gradient(90deg, rgba(30, 58, 95, 1) 0%, rgba(74, 144, 226, 1) 100%);
        }

        .user-profile .nav-links {
          position: absolute;
          top: 22px;
          right: 60px;
          display: flex;
          gap: 40px;
        }

        .user-profile .nav-links a {
          font-family: 'Poppins', sans-serif;
          font-weight: 500;
          color: #ffffff;
          font-size: 16px;
          transition: opacity 0.3s;
        }

        .user-profile .nav-links a:hover {
          opacity: 0.8;
        }

        .user-profile .logo-container {
          position: absolute;
          top: 15px;
          left: 60px;
          display: flex;
          align-items: center;
          gap: 12px;
        }

        .user-profile .homework {
          width: 100px;
          height: auto;
        }

        .user-profile .content-wrapper {
          margin-top: 60px;
          padding: 30px 120px;
          display: flex;
          justify-content: center;
        }

        .user-profile .profile-card {
          width: 100%;
          max-width: 1200px;
          height: 665px;
          border-radius: 50px;
          background: linear-gradient(109deg, rgba(31, 60, 98, 1) 0%, rgba(47, 91, 149, 1) 43%, rgba(63, 122, 200, 1) 100%);
          padding: 64px 115px;
          position: relative;
        }

        .user-profile .avatar-section {
          position: absolute;
          top: 64px;
          left: 50%;
          transform: translateX(-50%);
          display: flex;
          flex-direction: column;
          align-items: center;
        }

        .user-profile .avatar {
          width: 200px;
          height: 200px;
          border-radius: 100px;
          background-color: #d9d9d9;
          display: flex;
          align-items: center;
          justify-content: center;
          font-family: 'Poppins', sans-serif;
          font-weight: 600;
          color: #000000;
          font-size: 96px;
          position: relative;
          margin-bottom: 21px;
        }

        .user-profile .edit-avatar-btn {
          position: absolute;
          bottom: -7px;
          right: 44px;
          width: 52px;
          height: 50px;
          border-radius: 26px;
          background-color: #d9d9d9;
          border: 1px solid #000000;
          cursor: pointer;
          display: flex;
          align-items: center;
          justify-content: center;
          transition: background-color 0.3s;
        }

        .user-profile .edit-avatar-btn:hover {
          background-color: #c0c0c0;
        }

        .user-profile .pencil-icon {
          width: 26px;
          height: 26px;
        }

        .user-profile .user-name {
          font-family: 'Poppins', sans-serif;
          font-weight: 600;
          color: #fffcf4;
          font-size: 48px;
          text-align: center;
          margin-bottom: 10px;
        }

        .user-profile .user-email {
          font-family: 'Poppins', sans-serif;
          font-weight: 600;
          color: #fffcf4;
          font-size: 16px;
          text-align: center;
        }

        .user-profile .info-grid {
          position: absolute;
          top: 373px;
          left: 115px;
          right: 115px;
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 32px;
        }

        .user-profile .info-box {
          background-color: rgba(255, 255, 255, 0.2);
          border-radius: 20px;
          padding: 20px 31px;
          min-height: 101px;
          display: flex;
          flex-direction: column;
          justify-content: center;
        }

        .user-profile .info-label {
          font-family: 'Poppins', sans-serif;
          font-weight: 600;
          color: #fffcf4;
          font-size: 16px;
          margin-bottom: 5px;
        }

        .user-profile .info-value {
          font-family: 'Poppins', sans-serif;
          font-weight: 400;
          color: #fffcf4;
          font-size: 24px;
        }

        .user-profile .info-box.full-width {
          grid-column: 1 / -1;
        }

        .user-profile .footer {
          position: absolute;
          bottom: 0;
          left: 0;
          width: 100%;
          height: 56px;
          background-color: #1e3a5f;
          z-index: 998;
        }

        .user-profile .footer-text {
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
    <div class="user-profile">

        <div class="navbar">
            <div class="logo-container">
                <img class="homework" src="{{ asset('img/LOGO.svg') }}" alt="Logo"/>
            </div>
            <div class="nav-links">
                <a href="{{ route('books.index') }}">Beranda</a>
                <a href="{{ route('pages.tentang') }}">Tentang</a>
                <a href="{{ route('pages.kontak') }}">Kontak</a>
                <a href="{{ route('profile.show') }}">Profil</a>

                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>
            </div>
        </div>

        <div class="content-wrapper">
            <div class="profile-card">

                <div class="avatar-section">
                    <div class="avatar">
                        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                        <button class="edit-avatar-btn" onclick="editProfile()">
                            <img class="pencil-icon" src="{{ asset('img/ph_pencil-light.svg') }}" alt="Edit"/>
                        </button>
                    </div>

                    <h1 class="user-name">{{ Auth::user()->name ?? 'User' }}</h1>
                    <p class="user-email">{{ Auth::user()->email ?? 'user@example.com' }}</p>
                </div>

                <div class="info-grid">
                    <div class="info-box">
                        <div class="info-label">ID</div>
                        <div class="info-value">{{ Auth::user()->id ?? '0000000000' }}</div>
                    </div>

                    <div class="info-box">
                        <div class="info-label">Tanggal Lahir</div>
                        <div class="info-value">
                            {{ Auth::user()->tanggal_lahir ? \Carbon\Carbon::parse(Auth::user()->tanggal_lahir)->format('d-m-Y') : '-' }}
                        </div>
                    </div>

                    <div class="info-box full-width">
                        <div class="info-label">No Telepon</div>
                        <div class="info-value">{{ Auth::user()->no_telepon ?? '-' }}</div>
                    </div>
                </div>

            </div>
        </div>

        <footer class="footer">
            <p class="footer-text">© 2025 LIBRAE Perpustakaan Digital.</p>
        </footer>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

    <script>
        function editProfile() {
            window.location.href = "{{ route('profile.edit') }}";
        }
    </script>

</body>
</html>
