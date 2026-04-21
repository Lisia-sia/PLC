<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    // PUBLIC: Tampilkan Form Mitra
    public function create()
    {
        return view('mitra.create');
    }

    // PUBLIC: Simpan Pengajuan Mitra
    public function store(Request $request)
    {
        $request->validate([
            'nama_instansi' => 'required|string|max:255',
            'nama_penanggung_jawab' => 'required|string|max:255',
            'email' => 'required|email',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'bidang_kerjasama' => 'required|string',
            'proposal' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $mitra = new Mitra();
        $mitra->nama_instansi = $request->nama_instansi;
        $mitra->nama_penanggung_jawab = $request->nama_penanggung_jawab;
        $mitra->email = $request->email;
        $mitra->no_hp = $request->no_hp;
        $mitra->alamat = $request->alamat;
        $mitra->bidang_kerjasama = $request->bidang_kerjasama;
        $mitra->status = 'pending';

        // Upload Proposal
        if ($request->hasFile('proposal')) {
            $file = $request->file('proposal');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/mitra'), $filename);
            $mitra->proposal = 'uploads/mitra/' . $filename;
        }

        $mitra->save();
        return redirect()->route('mitra.success')->with('success', 'Pengajuan kerjasama berhasil dikirim!');
    }

    // PUBLIC: Halaman Sukses
    public function success()
    {
        return view('mitra.success');
    }

    // ADMIN: List Mitra
    public function index()
    {
        $mitras = Mitra::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.mitra.index', compact('mitras'));
    }

    // ADMIN: Approve Mitra
    public function approve($id)
    {
        $mitra = Mitra::findOrFail($id);
        $mitra->status = 'approved';
        $mitra->save();
        return redirect()->back()->with('success', 'Mitra disetujui!');
    }

    // ADMIN: Reject Mitra
    public function reject(Request $request, $id)
    {
        $request->validate(['catatan' => 'required|string']);
        $mitra = Mitra::findOrFail($id);
        $mitra->status = 'rejected';
        $mitra->catatan = $request->catatan;
        $mitra->save();
        return redirect()->back()->with('success', 'Pengajuan ditolak.');
    }

    // ADMIN: Download Proposal
    public function downloadProposal($id)
    {
        $mitra = Mitra::findOrFail($id);
        if ($mitra->proposal && file_exists(public_path($mitra->proposal))) {
            return response()->download(public_path($mitra->proposal));
        }
        return redirect()->back()->with('error', 'File tidak ditemukan');
    }
}