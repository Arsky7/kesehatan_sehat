<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Testimonial;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama (landing page)
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil beberapa data dokter untuk ditampilkan di landing page
        $doctors = Doctor::take(6)->get();
        
        // Mengambil beberapa data testimoni
        $testimonials = Testimonial::take(5)->get();
        
        // PERBAIKAN:
        // Kita memanggil view 'home', bukan 'public.home', karena file
        // home.blade.php berada di root folder 'resources/views/'.
        return view('home', compact('doctors', 'testimonials'));
    }
}
