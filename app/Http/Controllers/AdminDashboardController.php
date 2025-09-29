<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\User;
use App\Models\Article; // Baris ini sekarang diaktifkan

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin beserta data statistik.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil data statistik dari database secara efisien
        $doctorCount = Doctor::count();
        $userCount = User::count();
        $articleCount = Article::count(); // Baris ini sekarang diaktifkan

        // Mengirimkan semua data ke view 'public.dashboard'
        // Jika kamu memindahkan dashboard ke folder admin, ganti menjadi 'admin.dashboard'
        return view('public.dashboard', [
            'doctorCount' => $doctorCount,
            'userCount' => $userCount,
            'articleCount' => $articleCount, // Baris ini sekarang diaktifkan
        ]);
    }
}

