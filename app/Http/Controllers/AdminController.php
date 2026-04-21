<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Volunteer;
use App\Models\Mitra;
use App\Models\Article;
use App\Models\Program;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Statistik untuk Dashboard
        $totalDonasi = Donasi::where('status', 'verified')->sum('jumlah');
        $donasiPending = Donasi::where('status', 'pending')->count();
        $volunteerPending = Volunteer::where('status', 'pending')->count();
        $mitraPending = Mitra::where('status', 'pending')->count();
        $totalArtikel = Article::count();
        $totalProgram = Program::where('status', 'aktif')->count();

        // Data terbaru untuk tabel preview
        $recentDonasis = Donasi::orderBy('created_at', 'desc')->limit(5)->get();
        $recentVolunteers = Volunteer::orderBy('created_at', 'desc')->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalDonasi', 
            'donasiPending', 
            'volunteerPending', 
            'mitraPending', 
            'totalArtikel', 
            'totalProgram', 
            'recentDonasis', 
            'recentVolunteers'
        ));
    }
}