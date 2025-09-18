<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Testimonial; // jangan lupa import

class DashboardController extends Controller
{
    public function index()
    {
        $doctors = Doctor::all(); // ambil semua dokter
        $testimonials = Testimonial::all(); // ambil semua testimoni

        return view('dashboard', compact('doctors', 'testimonials'));
    }
}

