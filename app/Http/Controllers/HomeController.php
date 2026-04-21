<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\Donasi;
use App\Models\Volunteer;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Halaman Beranda (Home)
     */
    public function index()
    {
        $programs = Program::where('status', 'aktif')
                           ->orderBy('tanggal_mulai', 'asc')
                           ->limit(4)
                           ->get();

        $articles = Article::where('status', 'published')
                           ->orderBy('published_at', 'desc')
                           ->limit(3)
                           ->get();

        $galleries = Gallery::orderBy('created_at', 'desc')
                            ->limit(6)
                            ->get();

        $totalDonasi = Donasi::where('status', 'verified')->sum('jumlah');
        $totalRelawan = Volunteer::where('status', 'approved')->count();

        return view('home', compact('programs', 'articles', 'galleries', 'totalDonasi', 'totalRelawan'));
    }

    /**
     * Halaman Tentang Kami
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Halaman List Program
     */
    public function programs()
    {
        $programs = Program::orderBy('tanggal_mulai', 'desc')->paginate(9);
        return view('programs.index', compact('programs'));
    }

    /**
     * Halaman Detail Program
     */
    public function programDetail($slug)
    {
        $program = Program::where('slug', $slug)->firstOrFail();
        return view('programs.detail', compact('program'));
    }

    /**
     * Halaman List Artikel/Edukasi
     */
    public function articles()
    {
        $articles = Article::where('status', 'published')
                           ->orderBy('published_at', 'desc')
                           ->paginate(9);
        return view('articles.index', compact('articles'));
    }

    /**
     * Halaman Detail Artikel
     */
    public function articleDetail($slug)
    {
        $article = Article::where('slug', $slug)
                          ->where('status', 'published')
                          ->firstOrFail();
        return view('articles.detail', compact('article'));
    }

    /**
     * Halaman Galeri
     */
    public function gallery()
    {
        $galleries = Gallery::orderBy('created_at', 'desc')->paginate(12);
        return view('gallery.index', compact('galleries'));
    }
}