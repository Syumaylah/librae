<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('Kategori'); 
        $query = Book::query();

        if ($kategori && in_array($kategori, ['Fiksi','Non-Fiksi','Pembelajaran'])) {
            $query->where('Kategori', $kategori);
        }

        if ($q = $request->query('search')) {
            $query->where(function($qB) use ($q) {
                $qB->where('Judul','like','%'.$q.'%')
                   ->orWhere('Penulis','like','%'.$q.'%')
                   ->orWhere('Deskripsi','like','%'.$q.'%');
            });
        }

        $books = $query->orderBy('created_at','desc')->paginate(60);

        foreach ($books as $b) {
            $b->sedangDipinjam = Peminjaman::where('book_id', $b->id)
                ->where('status', 'Disetujui')
                ->whereDate('tanggal_kembali', '>=', now())
                ->exists();
        }

        return view('books.index', compact('books', 'kategori'));
    }

    public function show(Book $book)
    {
        $sedangDipinjam = Peminjaman::where('book_id', $book->id)
            ->where('status', 'Disetujui')
            ->whereDate('tanggal_kembali', '>=', now())
            ->exists();

        $peminjamanUser = null;
        if (Auth::check()) {
            $peminjamanUser = Peminjaman::where('book_id', $book->id)
                ->where('user_id', Auth::id())
                ->orderBy('created_at','desc')
                ->first();
        }

        return view('books.show', compact('book', 'sedangDipinjam', 'peminjamanUser'));
    }

    public function viewPdf($id)
{
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
    }

    $book = Book::findOrFail($id);

    $peminjaman = Peminjaman::where('user_id', Auth::id())
        ->where('book_id', $book->id)
        ->where('status', 'Disetujui')
        ->first();

    if (!$peminjaman) {
        return redirect()->back()->with('error', 'Anda belum memiliki akses ke buku ini!');
    }

    if (!$book->File_PDF) {
        return redirect()->back()->with('error', 'File PDF tidak tersedia untuk buku ini!');
    }

    $pdfPath = public_path($book->File_PDF);

    if (!file_exists($pdfPath)) {
        return redirect()->back()->with('error', 'File PDF tidak ditemukan!');
    }

    return response()->file($pdfPath);
}

    public function create()
    {
        return view('petugas.tambah'); 
    }


    public function store(Request $request)
    {
        $request->validate([
            'Judul' => 'required|string|max:255',
            'Penulis' => 'required|string|max:255',
            'Deskripsi' => 'required|string',
            'Kategori' => 'required|in:Fiksi,Non Fiksi,Pembelajaran',
            'Cover' => 'required|image|mimes:jpg,png,jpeg|max:2048',
            'File_PDF' => 'required|mimes:pdf|max:10000',
        ],
        [
            'Judul.required' => 'Judul wajib diisi.',
            'Penulis.required' => 'Penulis wajib diisi.',
            'Deskripsi.required' => 'Deskripsi wajib diisi.',
            'Kategori.required' => 'Kategori wajib dipilih.',
            'Cover.required' => 'Cover buku wajib diisi.',
            'File_PDF.required' => 'File PDF wajib diisi.',
        ]);

        $coverName = time() . '_cover.' . $request->Cover->extension();
        $request->Cover->move(public_path('uploads/cover'), $coverName);

                $pdfName = time() . '_file.' . $request->File_PDF->extension();
        $request->File_PDF->move(public_path('pdf'), $pdfName);

        Book::create([
            'Judul' => $request->Judul,
            'Penulis' => $request->Penulis,
            'Deskripsi' => $request->Deskripsi,
            'Kategori' => $request->Kategori,
            'Cover' => 'uploads/cover/' . $coverName,
            'File_PDF' => 'pdf/' . $pdfName,
            'Status' => 'Tersedia',
        ]);


        return redirect()->route('petugas.tambah')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function manage()
    {
        $books = Book::all();
        return view('petugas.buku', compact('books'));
    }

    
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('petugas.edit', compact('book')); 
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'Judul' => 'required|string|max:255',
            'Penulis' => 'required|string|max:255',
            'Deskripsi' => 'required|string',
            'Kategori' => 'required|in:Fiksi,Non Fiksi,Pembelajaran',
            'Cover' => 'image|mimes:jpg,png,jpeg|max:2048',
            'File_PDF' => 'mimes:pdf|max:10000',
        ]);

        if ($request->hasFile('Cover')) {
            $coverName = time() . '_cover.' . $request->Cover->extension();
            $request->Cover->move(public_path('uploads/cover'), $coverName);
            $book->Cover = 'uploads/cover/' . $coverName;
        }

        if ($request->hasFile('File_PDF')) {
            $pdfName = time() . '_file.' . $request->File_PDF->extension();
            $request->File_PDF->move(public_path('pdf'), $pdfName);
            $book->File_PDF = 'pdf/' . $pdfName;
        }

        $book->Judul = $request->Judul;
        $book->Penulis = $request->Penulis;
        $book->Deskripsi = $request->Deskripsi;
        $book->Kategori = $request->Kategori;

        $book->save();

        return redirect()->route('petugas.buku', $book->id)->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('petugas.buku')->with('success', 'Buku berhasil dihapus!');
    }

}