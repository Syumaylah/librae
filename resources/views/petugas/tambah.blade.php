<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }

        .container-box {
            background: white;
            padding: 30px;
            margin-top: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="container-box">
            <h2 class="mb-4 fw-bold">Tambah Buku</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="Judul" class="form-control" value="{{ old('Judul') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="Penulis" class="form-control" value="{{ old('Penulis') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="Deskripsi" class="form-control" rows="4">{{ old('Deskripsi') }}</textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="Kategori" class="form-select">
                        <option value="Fiksi">Fiksi</option>
                        <option value="Non Fiksi">Non Fiksi</option>
                        <option value="Pembelajaran">Pembelajaran</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cover Buku</label>
                    <input type="file" name="Cover" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">File PDF</label>
                    <input type="file" name="File_PDF" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Tambah Buku</button>
                <a href="{{ route('petugas.buku') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

</body>

</html>