<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller {

    public function store(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'durasi_hari' => 'required|integer|min:1|max:30'
        ]);

        $durasi = (int) $validated['durasi_hari'];

        $dipinjam = Peminjaman::where('book_id', $id)
            ->where('status', 'Disetujui')
            ->whereDate('tanggal_kembali', '>=', now())
            ->exists();

        if ($dipinjam) {
            return redirect()->route('books.show', $id)
                ->with('error', 'Buku ini sedang dipinjam pengguna lain!');
        }

        $tanggalPinjam = now();
        $tanggalKembali = now()->addDays($durasi);

        Peminjaman::create([
            'user_id' => $user->id,
            'book_id' => $id,
            'status' => 'Menunggu',
            'durasi_hari' => $durasi,
            'tanggal_pinjam' => $tanggalPinjam,
            'tanggal_kembali' => $tanggalKembali,
        ]);

        return redirect()->route('books.show', $id)
            ->with('success', 'Permintaan peminjaman berhasil dikirim! Tunggu persetujuan petugas.');
    }


    public function index()
    {
        if (!Auth::check() || !Auth::user()->is_petugas) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak!');
        }

        $peminjaman = Peminjaman::with(['user', 'book'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('petugas.peminjaman', compact('peminjaman'));
    }

    public function approve($id)
    {
        if (!Auth::check() || !Auth::user()->is_petugas) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak!');
        }

        $peminjaman = Peminjaman::findOrFail($id);

        $cek = Peminjaman::where('book_id', $peminjaman->book_id)
            ->where('id', '!=', $peminjaman->id)
            ->where('status', 'Disetujui')
            ->whereDate('tanggal_kembali', '>=', now())
            ->exists();

        if ($cek) {
            return back()->with('error', 'Tidak bisa disetujui! Buku sedang dipinjam user lain.');
        }

        $peminjaman->update(['status' => 'Disetujui']);

        return redirect()->back()->with('success', 'Peminjaman berhasil disetujui!');
    }

    public function reject($id)
    {
        if (!Auth::check() || !Auth::user()->is_petugas) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak!');
        }

        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'Ditolak']);

        return redirect()->back()->with('success', 'Peminjaman ditolak!');
    }

    public function kembalikan($book_id) {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        $peminjaman = Peminjaman::where('book_id', $book_id)
            ->where('user_id', Auth::id())
            ->where('status', 'Disetujui')
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$peminjaman) {
            return back()->with('error', 'Anda tidak memiliki peminjaman aktif untuk buku ini!');
        }

        $peminjaman->update([
            'status' => 'Dikembalikan',
            'tanggal_dikembalikan' => now(),
        ]);

        return back()->with('success', 'Buku berhasil dikembalikan!');
    }
}
