<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use Illuminate\Http\Request;

class DonasiController extends Controller
{
    // PUBLIC: Tampilkan Form Donasi
    public function create()
    {
        return view('donasi.create');
    }

    // PUBLIC: Simpan Donasi
    public function store(Request $request)
    {
        $tipe = $request->tipe_donasi;

        if ($tipe === 'uang') {
            $request->validate([
                'nama_donatur' => 'required|string|max:255',
                'email' => 'required|email',
                'jumlah' => 'required|numeric|min:1000',
                'bukti_transfer' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
                'metode_pembayaran' => 'required|in:transfer,qris,tunai',
            ]);
        } else {
            // Donasi Barang
            $request->validate([
                'nama_donatur' => 'required|string|max:255',
                'no_hp' => 'required|string|max:20',
                'nama_barang' => 'required|string|max:255',
                'jumlah_barang' => 'required|integer|min:1',
                'satuan_barang' => 'required|string|max:50',
                'bukti_transfer' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048' // Opsional untuk barang
            ]);
        }

        $donasi = new Donasi();
        $donasi->tipe_donasi = $tipe;
        $donasi->nama_donatur = $request->nama_donatur;
        $donasi->email = $request->email;
        $donasi->no_hp = $request->no_hp;
        $donasi->metode_pembayaran = $request->metode_pembayaran ?? 'transfer';
        $donasi->status = 'pending'; // Default pending

        if ($tipe === 'uang') {
            $donasi->jumlah = $request->jumlah;
            $donasi->pesan = $request->pesan;
            
            if ($request->hasFile('bukti_transfer')) {
                $file = $request->file('bukti_transfer');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/donasi'), $filename);
                $donasi->bukti_transfer = 'uploads/donasi/' . $filename;
            }
        } else {
            // Logic Donasi Barang
            $donasi->jumlah = 0; // Set 0 karena donasi barang
            $donasi->nama_barang = $request->nama_barang;
            $donasi->jumlah_barang = $request->jumlah_barang;
            $donasi->satuan_barang = $request->satuan_barang;
            $donasi->deskripsi_barang = $request->deskripsi_barang;

            if ($request->hasFile('bukti_transfer')) {
                $file = $request->file('bukti_transfer');
                $filename = time() . '_barang_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/donasi'), $filename);
                $donasi->bukti_transfer = 'uploads/donasi/' . $filename;
            }
        }

        $donasi->save();

        // Update role user jika sudah login
        if (auth()->check() && !auth()->user()->donatur_tetap) {
            $user = auth()->user();
            $user->role = 'donatur';
            $user->save();
        }

        return redirect()->route('donasi.success')->with('success', 'Donasi berhasil diajukan!');
    }

    // PUBLIC: Halaman Sukses
    public function success()
    {
        return view('donasi.success');
    }

    // ADMIN: List Donasi
    public function index()
    {
        $donasis = Donasi::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.donasi.index', compact('donasis'));
    }

    // ADMIN: Verifikasi Donasi
    public function verify($id)
    {
        $donasi = Donasi::findOrFail($id);
        $donasi->status = 'verified';
        $donasi->save();
        return redirect()->back()->with('success', 'Donasi berhasil diverifikasi!');
    }

    // ADMIN: Tolak Donasi
    public function reject($id)
    {
        $donasi = Donasi::findOrFail($id);
        $donasi->status = 'rejected';
        $donasi->save();
        return redirect()->back()->with('success', 'Donasi ditolak.');
    }
}