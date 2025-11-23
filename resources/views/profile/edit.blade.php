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

        .edit-profile {
          background-color: #fffcf4;
          width: 100%;
          min-height: 100vh;
          position: relative;
          padding-bottom: 80px;
        }

        body {
            overflow-y: auto !important;
        }

        .edit-profile .navbar {
          position: fixed;
          top: 0;
          left: 0;
          width: 100%;
          height: 60px;
          z-index: 70;
          background: linear-gradient(90deg, rgba(30, 58, 95, 1) 0%, rgba(74, 144, 226, 1) 100%);
        }

        .edit-profile .nav-links {
          position: absolute;
          top: 22px;
          right: 60px;
          display: flex;
          gap: 40px;
        }

        .edit-profile .nav-links a {
          font-family: 'Poppins', sans-serif;
          font-weight: 500;
          color: #ffffff;
          font-size: 16px;
          transition: opacity 0.3s;
        }

        .edit-profile .nav-links a:hover {
          opacity: 0.8;
        }

        .edit-profile .logo-container {
          position: absolute;
          top: 15px;
          left: 60px;
          display: flex;
          align-items: center;
          gap: 12px;
        }

        .edit-profile .homework {
          width: 100px;
          height: auto;
        }

        .edit-profile .content-wrapper {
          margin-top: 60px;
          padding: 30px 120px;
        }

        .edit-profile .page-title {
          font-family: 'Poppins', sans-serif;
          font-weight: 600;
          color: #000000;
          font-size: 48px;
          margin-bottom: 60px;
          margin-left: 53px;
        }

        .edit-profile .form-container {
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 28px;
          max-width: 1000px;
          margin: 0 auto;
        }

        .edit-profile .form-group {
          display: flex;
          flex-direction: column;
        }

        .edit-profile .input-box {
          background-color: rgba(109, 109, 109, 0.2);
          border-radius: 20px;
          padding: 15px 33px;
          min-height: 101px;
          display: flex;
          flex-direction: column;
          justify-content: center;
        }

        .edit-profile .input-label {
          font-family: 'Poppins', sans-serif;
          font-weight: 600;
          color: #000000;
          font-size: 14px;
          margin-bottom: 8px;
        }

        .edit-profile .input-field {
          font-family: 'Poppins', sans-serif;
          font-weight: 400;
          color: #000000;
          font-size: 24px;
          background: transparent;
          border: none;
          outline: none;
          width: 100%;
        }

        .edit-profile .input-field::placeholder {
          color: #999999;
        }

        .edit-profile .button-container {
          grid-column: 1 / -1;
          display: flex;
          justify-content: flex-end;
          margin-top: 72px;
        }

        .edit-profile .save-btn {
          width: 254px;
          height: 70px;
          background-color: #1e3a5f;
          border-radius: 15px;
          border: 1px solid #000000;
          font-family: 'Poppins', sans-serif;
          font-weight: 600;
          color: #fffcf4;
          font-size: 20px;
          cursor: pointer;
          transition: background-color 0.3s;
        }

        .edit-profile .save-btn:hover {
          background-color: #2d5380;
        }

        .edit-profile .alert {
          max-width: 1000px;
          margin: 0 auto 20px;
          padding: 15px 20px;
          border-radius: 10px;
          font-family: 'Poppins', sans-serif;
          font-size: 16px;
        }

        .edit-profile .alert-success {
          background-color: #d4edda;
          color: #155724;
          border: 1px solid #c3e6cb;
        }

        .edit-profile .alert-error {
          background-color: #f8d7da;
          color: #721c24;
          border: 1px solid #f5c6cb;
        }

        .edit-profile .footer {
          position: absolute;
          bottom: 0;
          left: 0;
          width: 100%;
          height: 56px;
          background-color: #1e3a5f;
          z-index: 998;
        }

        .edit-profile .footer-text {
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
    <div class="edit-profile">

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
            <h1 class="page-title">Edit Profile</h1>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                
                <div class="form-container">

                    <div class="form-group">
                        <div class="input-box">
                            <label class="input-label">Nama</label>
                            <input type="text" 
                                   name="name" 
                                   class="input-field" 
                                   value="{{ old('name', Auth::user()->name) }}" 
                                   required>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-box">
                            <label class="input-label">No Telepon</label>
                            <input type="text" 
                                   name="no_telepon" 
                                   class="input-field" 
                                   value="{{ old('no_telepon', Auth::user()->no_telepon) }}" 
                                   placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-box">
                            <label class="input-label">Email</label>
                            <input type="email" 
                                   name="email" 
                                   class="input-field" 
                                   value="{{ old('email', Auth::user()->email) }}" 
                                   required>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-box">
                            <label class="input-label">Tanggal Lahir</label>
                            <input type="date" 
                                   name="tanggal_lahir" 
                                   class="input-field" 
                                   value="{{ old('tanggal_lahir', Auth::user()->tanggal_lahir) }}"
                                   style="font-size: 20px;">
                        </div>
                    </div>

                    <div class="button-container">
                        <button type="submit" class="save-btn">Simpan</button>
                    </div>
                </div>
            </form>
        </div>

        <footer class="footer">
            <p class="footer-text">© 2025 LIBRAE Perpustakaan Digital.</p>
        </footer>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

</body>
</html>
