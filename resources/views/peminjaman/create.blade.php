@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('peminjaman.index') }}" class="text-decoration-none text-muted small fw-semibold d-inline-flex align-items-center gap-1 mb-2">
        <i class="ri-arrow-left-line"></i> Kembali ke Daftar Log
    </a>
    <h4 class="mb-0 fw-bold text-dark">Formulir Peminjaman Barang</h4>
</div>

<div class="row g-4 align-items-start">

    <div class="col-lg-8">
        <div class="card p-4 border-0 shadow-sm">
            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label for="peminjam_id" class="form-label fw-bold text-secondary text-uppercase small" style="letter-spacing: 0.5px;">Identitas Peminjam</label>
                    <select name="peminjam_id" id="peminjam_id" required class="form-select px-3 py-2.5 rounded-3 border-light bg-light font-medium" style="font-size: 13px;">
                        <option value="" disabled selected>-- Pilih Siswa Peminjam --</option>
                        @foreach($peminjam as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_peminjam }} ({{ $p->kelas }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label for="barang_id" class="form-label fw-bold text-secondary text-uppercase small" style="letter-spacing: 0.5px;">Barang Yang Dipinjam</label>
                    <select name="barang_id" id="barang_id" required class="form-select px-3 py-2.5 rounded-3 border-light bg-light font-medium" style="font-size: 13px;">
                        <option value="" disabled selected>-- Pilih Barang Lab --</option>
                        @foreach($barang as $b)
                            <option value="{{ $b->id }}">{{ $b->nama_barang }} [Stok: {{ $b->stok }}] &bull; Kondisi: {{ $b->kondisi_barang }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label for="tanggal_pinjam" class="form-label fw-bold text-secondary text-uppercase small" style="letter-spacing: 0.5px;">Tanggal Peminjaman</label>
                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ date('Y-m-d') }}" required class="form-control px-3 py-2 rounded-3 border-light bg-light font-medium" style="font-size: 13px;">
                    </div>

                    <div class="col-sm-6">
                        <label for="jumlah_pinjam" class="form-label fw-bold text-secondary text-uppercase small" style="letter-spacing: 0.5px;">Jumlah Barang (Qty)</label>
                        <input type="number" name="jumlah_pinjam" id="jumlah_pinjam" min="1" placeholder="Contoh: 1" required class="form-control px-3 py-2 rounded-3 border-light bg-light font-medium" style="font-size: 13px;">
                    </div>
                </div>

                <div class="pt-3 border-top border-light d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-link text-decoration-none text-muted fw-bold small px-3">
                        Reset Form
                    </button>
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-bold small shadow-sm">
                        Simpan & Kurangi Stok
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-4 text-white border-0 shadow-sm" style="background-color: #1e2640;">
            <div class="d-flex align-items-center gap-2 fw-bold text-uppercase small mb-3" style="letter-spacing: 0.5px;">
                <i class="ri-information-line text-warning fs-5"></i> Ketentuan Validasi Sistem
            </div>
            <p class="text-secondary small mb-3" style="font-size: 12px; color: #a5b4fc !important; line-height: 1.6;">
                Sistem gudang TEFA berjalan secara otomatis menggunakan validasi basis data terikat:
            </p>
            <hr class="border-secondary opacity-25 my-2">
            <ul class="list-unstyled space-y-3 mb-0" style="font-size: 11.5px; color: #cbd5e1;">
                <li class="d-flex align-items-start gap-2 mb-2">
                    <i class="ri-checkbox-circle-line text-info mt-0.5"></i>
                    <span>Jumlah barang dipinjam tidak boleh melebihi sisa stok laboratorium berjalan.</span>
                </li>
                <li class="d-flex align-items-start gap-2">
                    <i class="ri-checkbox-circle-line text-info mt-0.5"></i>
                    <span>Kalkulasi pengurangan kuantitas stok akan diproses seketika setelah data sukses divalidasi.</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
