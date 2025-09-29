<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article; // Pastikan kamu sudah punya Model Article

class ArticleController extends Controller
{
    public function index()
    {
      
        $articles = Article::latest()->paginate(10);

       
        $totalArticles = $articles->total();
        $publishedCount = Article::where('status', 'Published')->count();
        $draftCount = Article::where('status', 'Draft')->count();

        // Mengirimkan semua data yang dibutuhkan ke view
        return view('public.artikel', [
            'articles' => $articles,
            'totalArticles' => $totalArticles,
            'publishedCount' => $publishedCount,
            'draftCount' => $draftCount,
        ]);
    }
}