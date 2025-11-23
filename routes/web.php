<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PetugasController;

// Redirect root → dashboard user
Route::get('/', fn() => redirect()->route('dashboard'));

// Dashboard user
Route::get('/dashboard', [BookController::class,'index'])->name('dashboard');

// Semua routes user
Route::resource('books', BookController::class);
Route::post('/books/{id}/pinjam', [PeminjamanController::class,'store'])
    ->middleware('auth')
    ->name('books.pinjam');

Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

Route::get('/tentang', [PageController::class, 'tentang'])->name('pages.tentang');
Route::get('/kontak', [PageController::class, 'kontak'])->name('pages.kontak');


// PETUGAS ROUTES (FIXED)
Route::middleware(['auth', 'petugas'])->group(function () {
    Route::get('/petugas/dashboard', [PetugasController::class, 'dashboard'])->name('petugas.dashboard');
    
    Route::get('/petugas/peminjaman', [PeminjamanController::class, 'index'])
        ->name('petugas.peminjaman');
    
    Route::post('/petugas/peminjaman/{id}/approve', [PeminjamanController::class, 'approve'])
        ->name('petugas.peminjaman.approve');
    
    Route::post('/petugas/peminjaman/{id}/reject', [PeminjamanController::class, 'reject'])
        ->name('petugas.peminjaman.reject');
    
    Route::post('/petugas/logout', [PetugasController::class, 'logout'])
        ->name('petugas.logout');
});

Route::post('/books/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])
    ->name('peminjaman.kembalikan');

// Buku PDF user
Route::get('/books/{id}/pdf', [BookController::class, 'viewPdf'])
    ->middleware('auth')
    ->name('books.pdf');

// Petugas tambah buku 
Route::prefix('petugas')->middleware('petugas')->group(function () {

    Route::get('/buku', [BookController::class, 'manage'])->name('petugas.buku');

    Route::get('/tambah', [BookController::class, 'create'])->name('petugas.tambah');
    Route::post('/tambah', [BookController::class, 'store'])->name('petugas.books.store');

    Route::get('/edit/{id}', [BookController::class, 'edit'])->name('petugas.edit');
    Route::post('/update/{id}', [BookController::class, 'update'])->name('petugas.update');

    Route::delete('/hapus/{id}', [BookController::class, 'destroy'])->name('petugas.hapus');
});



// Laravel default auth routes
require __DIR__.'/auth.php';