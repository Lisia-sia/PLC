<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.assets.index', compact('assets'));
    }

    public function create()
    {
        return view('admin.assets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_asset' => 'required|string|max:255',
            'kategori' => 'required|string',
            'jumlah' => 'required|integer|min:1'
        ]);

        Asset::create($request->all());
        return redirect()->route('admin.assets.index')->with('success', 'Asset berhasil ditambahkan!');
    }

    public function edit($id)
    {
        return view('admin.assets.edit', ['asset' => Asset::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);
        $request->validate([
            'nama_asset' => 'required|string|max:255',
            'kategori' => 'required|string',
            'jumlah' => 'required|integer|min:1'
        ]);

        $asset->update($request->all());
        return redirect()->route('admin.assets.index')->with('success', 'Asset berhasil diupdate!');
    }

    public function destroy($id)
    {
        Asset::destroy($id);
        return redirect()->route('admin.assets.index')->with('success', 'Asset berhasil dihapus!');
    }
}