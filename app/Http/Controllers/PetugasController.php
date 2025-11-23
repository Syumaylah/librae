<?php

namespace App\Http\Controllers;
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class PetugasController extends Controller
{
    public function dashboard()
    {
        if (!Auth::check() || !Auth::user()->is_petugas) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak! Hanya untuk petugas.');
        }

        return view('petugas.dashboard');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Berhasil logout!');
    }
}