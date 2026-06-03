@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('barang.index') }}" class="text-decoration-none text-muted small fw-semibold d-inline-flex align-items-center gap-1 mb-2">
        <i class="ri-arrow-left-line"></i> Kembali ke List Barang
    </a>
    <h4 class="mb-0 fw-bold text-dark">Tambah Item Baru</h4>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card p-4 border-0 shadow-sm">
            <form action="{{ route('barang.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama_barang" class="form-label fw-bold text-secondary text-uppercase small" style="letter-spacing: 0.5px;">Nama Lengkap Barang</label>
                    <input type="text" name="nama_barang" id="nama_barang" required placeholder="Contoh: Kamera Canon DSLR" class="form-control px-3 py-2 rounded-3 border-light bg-light" style="font-size: 13.5px;">
                </div>

                <div class="mb-3">
                    <label for="kategori_barang" class="form-label fw-bold text-secondary text-uppercase small" style="letter-spacing: 0.5px;">Kategori / Jenis</label>
                    <input type="text" name="kategori_barang" id="kategori_barang" required placeholder="Contoh: Elektronik, Alat Praktik, Laptop" class="form-control px-3 py-2 rounded-3 border-light bg-light" style="font-size: 13.5px;">
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label for="stok" class="form-label fw-bold text-secondary text-uppercase small" style="letter-spacing: 0.5px;">Kuantitas Stok Awal</label>
                        <input type="number" name="stok" id="stok" min="0" required placeholder="0" class="form-control px-3 py-2 rounded-3 border-light bg-light" style="font-size: 13.5px;">
                    </div>

                    <div class="col-sm-6">
                        <label for="kondisi_barang" class="form-label fw-bold text-secondary text-uppercase small" style="letter-spacing: 0.5px;">Status Kondisi</label>
                        <select name="kondisi_barang" id="kondisi_barang" required class="form-select px-3 py-2 rounded-3 border-light bg-light" style="font-size: 13.5px;">
                            <option value="Baik" selected>Baik (Siap Pakai)</option>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Parah">Rusak Parah</option>
                        </select>
                    </div>
                </div>

                <div class="pt-3 border-top border-light d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-bold small shadow-sm">
                        <i class="ri-save-line align-middle me-1"></i> Daftarkan Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
