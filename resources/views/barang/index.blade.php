@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="mb-1 fw-bold text-dark">Daftar Inventaris Barang</h4>
        <p class="text-muted mb-0 small">Kelola ketersediaan, kategori, dan kondisi aset laboratorium TEFA.</p>
    </div>
    <a href="{{ route('barang.create') }}" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold small shadow-sm">
        <i class="ri-add-line align-middle me-1"></i> Tambah Barang Baru
    </a>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
            <thead class="table-light text-secondary text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">
                <tr>
                    <th class="py-3 px-4" style="width: 80px;">ID</th>
                    <th class="py-3 px-4">Nama Barang</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4 text-center">Stok Tersedia</th>
                    <th class="py-3 px-4">Kondisi</th>
                    <th class="py-3 px-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-dark fw-medium">
                @forelse($barang as $b)
                <tr>
                    <td class="py-3 px-4 text-secondary">#BRG-{{ $b->id }}</td>
                    <td class="py-3 px-4">
                        <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ $b->nama_barang }}</div>
                    </td>
                    <td class="py-3 px-4">
                        <span class="badge bg-light text-secondary border px-2.5 py-1.5 rounded" style="font-size: 11px;">
                            {{ $b->kategori_barang }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-center">
                        @if($b->stok <= 0)
                            <span class="text-danger fw-bold">Habis (0)</span>
                        @else
                            <span class="fw-bold fs-6">{{ $b->stok }}</span> <small class="text-muted">unit</small>
                        @endif
                    </td>
                    <td class="py-3 px-4">
                        @if($b->kondisi_barang == 'Baik')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill" style="font-size: 11px;">
                                <i class="ri-checkbox-circle-line me-1"></i> Baik
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1.5 rounded-pill" style="font-size: 11px;">
                                <i class="ri-error-warning-line me-1"></i> {{ $b->kondisi_barang }}
                            </span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-light btn-sm border text-secondary rounded-3 px-2.5">
                                <i class="ri-edit-line text-primary"></i> Edit
                            </a>
                            <form action="{{ route('barang.destroy', $b->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus barang {{ $b->name_barang }} dari database?')" class="btn btn-light btn-sm border text-secondary rounded-3 px-2.5">
                                    <i class="ri-delete-bin-line text-danger"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-5 text-center text-muted">
                        <div class="d-flex flex-column align-items-center py-4">
                            <i class="ri-box-3-line text-secondary opacity-50 mb-2" style="font-size: 40px;"></i>
                            <h6 class="mb-1 fw-bold">Gudang Barang Kosong</h6>
                            <p class="text-muted mb-0 small">Belum ada aset laboratorium yang terdaftar di sistem.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
