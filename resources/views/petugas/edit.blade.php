<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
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

        .book-cover {
          width: 180px;
          height: 272px;
          object-fit: cover;
          border-radius: 5px;
          margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="container-box">
            <h2 class="mb-4 fw-bold">Edit Buku</h2>

            <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="Judul" class="form-control" value="{{ $book->Judul }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="Penulis" class="form-control" value="{{ $book->Penulis }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="Deskripsi" class="form-control" rows="4">{{ $book->Deskripsi }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="Kategori" class="form-select">
                        <option value="Fiksi" {{ $book->Kategori == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                        <option value="Non Fiksi" {{ $book->Kategori == 'Non Fiksi' ? 'selected' : '' }}>Non Fiksi</option>
                        <option value="Pembelajaran" {{ $book->Kategori == 'Pembelajaran' ? 'selected' : '' }}>Pembelajaran</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cover Buku</label><br>

                    @if($book->Cover)
                        <img src="{{ asset($book->Cover) }}" class="book-cover">
                    @endif

                    <input type="file" name="Cover" class="form-control mt-2">
                </div>

                <div class="mb-3">
                    <label class="form-label">File PDF</label><br>

                    @if($book->File_PDF)
                        <a href="{{ asset($book->File_PDF) }}" target="_blank">Lihat PDF saat ini</a>
                    @endif

                    <input type="file" name="File_PDF" class="form-control mt-2">
                </div>

                <button type="submit" class="btn btn-primary">Update Buku</button>
                <a href="{{ route('petugas.buku') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

</body>

</html>