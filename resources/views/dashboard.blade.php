@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h4 class="mb-1 fw-bold text-dark">Dashboard Sistem Inventaris TEFA</h4>
    <p class="text-muted mb-0 small">Selamat datang kembali! Berikut ringkasan aktivitas logistik laboratorium hari ini.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-white rounded-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Total Aset Barang</span>
                    <h3 class="mb-0 fw-bold text-dark mt-1">{{ $totalBarang }} <small class="fs-6 text-muted font-normal">Unit</small></h3>
                </div>
                <div class="p-3 bg-primary-subtle text-primary rounded-3 fs-3">
                    <i class="ri-box-3-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-white rounded-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Sedang Dipinjam</span>
                    <h3 class="mb-0 fw-bold text-warning mt-1">{{ $totalDipinjam }} <small class="fs-6 text-muted font-normal">Pcs</small></h3>
                </div>
                <div class="p-3 bg-warning-subtle text-warning rounded-3 fs-3">
                    <i class="ri-hand-coin-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-white rounded-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Barang Kondisi Rusak</span>
                    <h3 class="mb-0 fw-bold text-danger mt-1">{{ $barangRusak }} <small class="fs-6 text-muted font-normal">Item</small></h3>
                </div>
                <div class="p-3 bg-danger-subtle text-danger rounded-3 fs-3">
                    <i class="ri-error-warning-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm p-3 bg-white rounded-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Total Siswa Terdata</span>
                    <h3 class="mb-0 fw-bold text-success mt-1">{{ $totalSiswa }} <small class="fs-6 text-muted font-normal">Orang</small></h3>
                </div>
                <div class="p-3 bg-success-subtle text-success rounded-3 fs-3">
                    <i class="ri-user-shared-line"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm p-4 text-center bg-light">
    <h5 class="fw-bold text-dark mb-2">Akses Cepat Menu Logistik</h5>
    <p class="text-muted small mb-3">Pilih tindakan di bawah ini untuk mengelola operasional bengkel/lab TEFA dengan cepat.</p>
    <div class="d-flex justify-content-center gap-2">
        <a href="{{ route('barang.index') }}" class="btn btn-outline-primary px-3 rounded-3 fw-semibold small">
            <i class="ri-box-3-line align-middle"></i> Lihat Gudang Barang
        </a>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary px-3 rounded-3 fw-semibold small shadow-sm">
            <i class="ri-add-circle-line align-middle"></i> Catat Transaksi Baru
        </a>
    </div>
</div>
@endsection
