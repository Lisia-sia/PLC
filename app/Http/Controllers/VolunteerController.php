<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Volunteer;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    // PUBLIC: Tampilkan Form Relawan
    public function create($program_id = null)
    {
        $programs = Program::where('status', 'aktif')->get();
        $program = $program_id ? Program::findOrFail($program_id) : null;
        return view('volunteers.create', compact('programs', 'program'));
    }

    // PUBLIC: Simpan Data Relawan
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'program_id' => 'nullable|exists:programs,id',
            'alasan' => 'required|string',
            'keahlian' => 'nullable|string',
        ]);

        $volunteer = new Volunteer();
        $volunteer->nama_lengkap = $request->nama_lengkap;
        $volunteer->email = $request->email;
        $volunteer->no_hp = $request->no_hp;
        $volunteer->alamat = $request->alamat;
        $volunteer->tanggal_lahir = $request->tanggal_lahir;
        $volunteer->jenis_kelamin = $request->jenis_kelamin;
        $volunteer->pekerjaan = $request->pekerjaan;
        $volunteer->keahlian = $request->keahlian;
        $volunteer->program_id = $request->program_id;
        $volunteer->alasan = $request->alasan;
        $volunteer->status = 'pending';
        $volunteer->save();

        return redirect()->route('volunteers.success')->with('success', 'Pendaftaran relawan berhasil!');
    }

    // PUBLIC: Halaman Sukses
    public function success()
    {
        return view('volunteers.success');
    }

    // ADMIN: List Relawan
    public function index()
    {
        $volunteers = Volunteer::with('program')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.volunteers.index', compact('volunteers'));
    }

    // ADMIN: Approve Relawan
    public function approve($id)
    {
        $volunteer = Volunteer::findOrFail($id);
        $volunteer->status = 'approved';
        $volunteer->save();

        // Tambah counter relawan di program terkait
        if ($volunteer->program_id) {
            $program = Program::find($volunteer->program_id);
            if ($program) {
                $program->increment('terdaftar_relawan');
            }
        }

        return redirect()->back()->with('success', 'Relawan disetujui!');
    }

    // ADMIN: Reject Relawan
    public function reject($id)
    {
        $volunteer = Volunteer::findOrFail($id);
        $volunteer->status = 'rejected';
        $volunteer->save();
        return redirect()->back()->with('success', 'Pendaftaran ditolak.');
    }

    // ADMIN: Hapus Relawan
    public function destroy($id)
    {
        Volunteer::destroy($id);
        return redirect()->back()->with('success', 'Data relawan dihapus!');
    }
}