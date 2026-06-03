<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use App\Models\Peminjam;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // 1. Tampilkan Data Peminjaman
    public function index()
    {
        $peminjaman = Peminjaman::with(['peminjam', 'barang'])->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    // 2. Form Tambah Peminjaman
    public function create()
    {
        $peminjam = Peminjam::all();
        $barang = Barang::all();
        return view('peminjaman.create', compact('peminjam', 'barang'));
    }

    // 3. Simpan Peminjaman + Logika Pengurangan Stok Otomatis
    public function store(Request $request)
    {
        $request->validate([
            'peminjam_id' => 'required',
            'barang_id' => 'required',
            'tanggal_pinjam' => 'required|date',
            'jumlah_pinjam' => 'required|integer|min:1',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // KETENTUAN SOAL: Jumlah pinjam tidak boleh melebihi stok yang tersedia
        if ($request->jumlah_pinjam > $barang->stok) {
            return redirect()->back()->with('error', 'Stok barang tidak mencukupi! Stok saat ini: ' . $barang->stok);
        }

        // Simpan data peminjaman
        Peminjaman::create([
            'peminjam_id' => $request->peminjam_id,
            'barang_id' => $request->barang_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'status_peminjaman' => 'Dipinjam',
        ]);

        // KETENTUAN SOAL: Saat peminjaman dibuat, stok barang otomatis berkurang
        $barang->decrement('stok', $request->jumlah_pinjam);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat, stok barang berkurang.');
    }

    // 4. Logika Pengembalian Barang + Stok Kembali Otomatis
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Pastikan barang memang sedang dipinjam (bukan sudah dikembalikan)
        if ($peminjaman->status_peminjaman === 'Dipinjam' || $peminjaman->status_peminjaman === 'Terlambat') {

            // KETENTUAN SOAL: Saat status diubah menjadi Dikembalikan, stok otomatis bertambah kembali
            $barang = Barang::findOrFail($peminjaman->barang_id);
            $barang->increment('stok', $peminjaman->jumlah_pinjam);

            // Perbarui status peminjaman
            $peminjaman->update([
                'status_peminjaman' => 'Dikembalikan',
                'tanggal_kembali' => now()->toDateString(),
            ]);

            return redirect()->route('peminjaman.index')->with('success', 'Barang berhasil dikembalikan, stok otomatis bertambah.');
        }

        return redirect()->back()->with('error', 'Barang sudah dikembalikan sebelumnya.');
    }
}
