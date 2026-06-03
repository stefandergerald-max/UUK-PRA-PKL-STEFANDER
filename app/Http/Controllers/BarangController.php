<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // 1. TAMPIL DATA (Read)
    public function index()
    {
        $barang = Barang::latest()->get();
        return view('barang.index', compact('barang'));
    }

    // 2. FORM TAMBAH
    public function create()
    {
        return view('barang.create');
    }

    // 3. PROSES SIMPAN (Create)
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'kondisi_barang' => 'required|string|max:255',
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    // 4. FORM UBAH
    // 4. FORM UBAH
    public function edit($id)
    {
    $barang = Barang::findOrFail($id);
    return view('barang.edit', compact('barang'));
    }

    // 5. PROSES UPDATE (Update)
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'kondisi_barang' => 'required|string|max:255',
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    // 6. PROSES HAPUS (Delete)
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus dari sistem!');
    }
}
