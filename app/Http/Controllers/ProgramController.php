<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    // Admin: List Program
    public function index()
    {
        $programs = Program::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.programs.index', compact('programs'));
    }

    // Admin: Tampilkan Form Buat Program
    public function create()
    {
        return view('admin.programs.create');
    }

    // Admin: Simpan Program
    public function store(Request $request)
    {
        $request->validate([
            'nama_program' => 'required|string|max:255',
            'deskripsi' => 'required',
            'tanggal_mulai' => 'required|date',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $program = new Program();
        $program->nama_program = $request->nama_program;
        $program->slug = Str::slug($request->nama_program);
        $program->deskripsi = $request->deskripsi;
        $program->tujuan = $request->tujuan;
        $program->tanggal_mulai = $request->tanggal_mulai;
        $program->tanggal_selesai = $request->tanggal_selesai;
        $program->lokasi = $request->lokasi;
        $program->target_relawan = $request->target_relawan ?? 0;
        $program->status = $request->status ?? 'aktif';

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/programs'), $filename);
            $program->gambar = 'uploads/programs/' . $filename;
        }

        $program->save();
        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil dibuat!');
    }

    // Admin: Tampilkan Form Edit
    public function edit($id)
    {
        return view('admin.programs.edit', ['program' => Program::findOrFail($id)]);
    }

    // Admin: Update Program
    public function update(Request $request, $id)
    {
        $program = Program::findOrFail($id);
        $request->validate([
            'nama_program' => 'required|string|max:255',
            'deskripsi' => 'required',
            'tanggal_mulai' => 'required|date'
        ]);

        $program->nama_program = $request->nama_program;
        $program->slug = Str::slug($request->nama_program);
        $program->deskripsi = $request->deskripsi;
        $program->tujuan = $request->tujuan;
        $program->tanggal_mulai = $request->tanggal_mulai;
        $program->tanggal_selesai = $request->tanggal_selesai;
        $program->lokasi = $request->lokasi;
        $program->target_relawan = $request->target_relawan;
        $program->status = $request->status;

        if ($request->hasFile('gambar')) {
            if ($program->gambar && file_exists(public_path($program->gambar))) {
                unlink(public_path($program->gambar));
            }
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/programs'), $filename);
            $program->gambar = 'uploads/programs/' . $filename;
        }

        $program->save();
        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil diupdate!');
    }

    // Admin: Hapus Program
    public function destroy($id)
    {
        $program = Program::findOrFail($id);
        if ($program->gambar && file_exists(public_path($program->gambar))) {
            unlink(public_path($program->gambar));
        }
        $program->delete();
        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil dihapus!');
    }
}