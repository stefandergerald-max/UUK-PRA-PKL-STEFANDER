@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="mb-1 fw-bold text-dark">Log Transaksi Peminjaman</h4>
        <p class="text-muted mb-0 small">Kelola aktivitas peminjaman dan pengembalian barang laboratorium.</p>
    </div>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold small shadow-sm">
        <i class="ri-add-line align-middle me-1"></i> Catat Peminjaman Baru
    </a>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
            <thead class="table-light text-secondary text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">
                <tr>
                    <th class="py-3 px-4">Peminjam</th>
                    <th class="py-3 px-4">Barang</th>
                    <th class="py-3 px-4 text-center">Qty</th>
                    <th class="py-3 px-4">Tanggal Pinjam</th>
                    <th class="py-3 px-4">Tanggal Kembali</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-dark fw-medium">
                @forelse($peminjaman as $row)
                <tr>
                    <td class="py-3 px-4">
                        <div class="fw-bold text-dark mb-0" style="font-size: 13.5px;">{{ $row->peminjam->nama_peminjam }}</div>
                        <small class="text-muted" style="font-size: 11px;">{{ $row->peminjam->kelas }} &bull; {{ $row->peminjam->jurusan }}</small>
                    </td>
                    <td class="py-3 px-4">
                        <div class="fw-semibold text-dark mb-0">{{ $row->barang->nama_barang }}</div>
                        <span class="badge bg-light text-secondary border mt-1" style="font-size: 10px;">{{ $row->barang->kategori_barang }}</span>
                    </td>
                    <td class="py-3 px-4 text-center fw-bold text-dark">
                        {{ $row->jumlah_pinjam }} pcs
                    </td>
                    <td class="py-3 px-4 text-secondary">
                        {{ \Carbon\Carbon::parse($row->tanggal_pinjam)->translatedFormat('d M Y') }}
                    </td>
                    <td class="py-3 px-4 text-secondary">
                        {{ $row->tanggal_kembali ? \Carbon\Carbon::parse($row->tanggal_kembali)->translatedFormat('d M Y') : '-' }}
                    </td>
                    <td class="py-3 px-4 text-center">
                        @if($row->status_peminjaman == 'Dipinjam')
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-1.5 fw-bold" style="font-size: 11px;">
                                <i class="ri-checkbox-blank-circle-fill me-1 align-middle text-warning"></i> Dipinjam
                            </span>
                        @elseif($row->status_peminjaman == 'Dikembalikan')
                            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle rounded-pill px-3 py-1.5 fw-bold" style="font-size: 11px;">
                                <i class="ri-checkbox-blank-circle-fill me-1 align-middle text-success"></i> Dikembalikan
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle rounded-pill px-3 py-1.5 fw-bold" style="font-size: 11px;">
                                <i class="ri-checkbox-blank-circle-fill me-1 align-middle text-danger"></i> Terlambat
                            </span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-end">
                        @if($row->status_peminjaman == 'Dipinjam' || $row->status_peminjaman == 'Terlambat')
                        <form action="{{ route('peminjaman.kembalikan', $row->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" onclick="return confirm('Proses pengembalian barang ini?')" class="btn btn-light btn-sm fw-bold border text-dark px-3 rounded-3" style="font-size: 12px;">
                                <i class="ri-arrow-go-back-line align-middle me-1 text-primary"></i> Kembalikan
                            </button>
                        </form>
                        @else
                        <small class="text-muted text-decoration-underline">Selesai</small>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-5 text-center text-muted">
                        <div class="d-flex flex-column align-items-center py-4">
                            <i class="ri-inbox-archive-line text-secondary opacity-50 mb-2" style="font-size: 40px;"></i>
                            <h6 class="mb-1 fw-bold">Belum Ada Transaksi Peminjaman</h6>
                            <p class="text-muted mb-0 small" style="max-width: 320px;">Seluruh log transaksi peminjaman barang laboratorium akan terekam di halaman ini.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
