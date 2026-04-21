<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Program;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    // Admin: List Galeri
    public function index()
    {
        $galleries = Gallery::with('program')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.galleries.index', compact('galleries'));
    }

    // Admin: Form Upload Galeri
    public function create()
    {
        $programs = Program::all();
        return view('admin.galleries.create', compact('programs'));
    }

    // Admin: Simpan Galeri
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:5120', // Max 5MB
        ]);

        $gallery = new Gallery();
        $gallery->judul = $request->judul;
        $gallery->deskripsi = $request->deskripsi;
        $gallery->program_id = $request->program_id;
        $gallery->urutan = $request->urutan ?? 0;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/gallery'), $filename);
            $gallery->foto = 'uploads/gallery/' . $filename;
        }

        $gallery->save();
        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil diupload!');
    }

    // Admin: Hapus Galeri
    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);
        if ($gallery->foto && file_exists(public_path($gallery->foto))) {
            unlink(public_path($gallery->foto));
        }
        $gallery->delete();
        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil dihapus!');
    }
}