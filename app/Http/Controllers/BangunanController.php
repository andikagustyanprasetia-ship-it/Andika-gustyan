<?php

namespace App\Http\Controllers;

use App\Models\Bangunan;
use Illuminate\Http\Request;

class BangunanController extends Controller
{
    public function index()
    {
        $bangunans = Bangunan::all();
        return view('bangunan.index', compact('bangunans'));
    }

    public function create()
    {
        return view('bangunan.tambah');
    }

    public function store(Request $request)
    { 
        $request->validate([
            'alamat' => 'required',
            'luas_kamar' => 'required|numeric',
            'jenis_kamar' => 'required|in:campuran,laki-laki,perempuan',
            'is_full' => 'required|boolean',
            'harga' => 'required|integer',
        ]);

        Bangunan::create($request->all());

        return redirect()->route('bangunan.index')
                         ->with('success', 'Data bangunan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $bangunan = Bangunan::findOrFail($id);
        return view('bangunan.edit', compact('bangunan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'alamat' => 'required',
            'luas_kamar' => 'required|numeric',
            'jenis_kamar' => 'required|in:campuran,laki-laki,perempuan',
            'is_full' => 'required|boolean',
            'harga' => 'required|integer',
        ]);

        $bangunan = Bangunan::findOrFail($id);
        $bangunan->update($request->all());

        return redirect()->route('bangunan.index')
                        ->with('success', 'Data bangunan berhasil diperbarui!');
    }
    
    public function destroy($id)
    {
        $bangunan = Bangunan::findOrFail($id);
        $bangunan->delete();

        return redirect()->route('bangunan.index')
                        ->with('success', 'Data bangunan berhasil dihapus!');
    }
}