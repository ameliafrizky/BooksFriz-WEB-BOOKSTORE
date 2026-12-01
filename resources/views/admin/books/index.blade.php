@extends('layouts.admin')

@section('title', 'Kelola Data Buku - Admin BooksFriz')

@section('content')

{{-- Header --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1 text-navy">
            <i class="bi bi-journal-bookmark-fill me-2"></i>Kelola Katalog Buku
        </h3>
        <p class="text-muted small mb-0">Daftar buku, pembaruan stok, harga, dan manajemen cover</p>
    </div>
    <a href="{{ route('admin.books.create') }}" class="btn btn-navy rounded-3 px-4 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Buku Baru
    </a>
</div>

{{-- Filter & Pencarian --}}
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.books.index') }}" class="row g-2 align-items-center">
            <div class="col-md-7">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" name="q" class="form-control bg-light border-start-0"
                           placeholder="Cari judul, penulis, atau penerbit..."
                           value="{{ $search ?? '' }}">
                    @if(!empty($search ?? ''))
                        <a href="{{ route('admin.books.index', ['category' => $categoryId ?? '']) }}"
                           class="btn btn-outline-secondary" title="Hapus pencarian">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                    <button type="submit" class="btn btn-navy px-3">Cari</button>
                </div>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select bg-light" onchange="this.form.submit()">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories ?? [] as $cat)
                        <option value="{{ $cat->id }}" {{ ($categoryId ?? null) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 text-md-end">
                @if(!empty($search ?? '') || !empty($categoryId ?? null))
                    <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Buku --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-5">
    <div class="table-responsive">
        <table class="table align-middle mb-0 table-hover">
            <thead class="table-light">
                <tr>
                    <th style="width: 5%;" class="ps-4">#</th>
                    <th style="width: 40%;">Buku</th>
                    <th style="width: 15%;">Kategori</th>
                    <th style="width: 15%;">Harga</th>
                    <th style="width: 10%;" class="text-center">Stok</th>
                    <th style="width: 15%;" class="text-center pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $b)
                    <tr>
                        <td class="text-muted small ps-4">{{ $loop->iteration + ($books->currentPage() - 1) * $books->perPage() }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                {!! bookCoverHtml($b->cover_image, $b->title, 'thumb') !!}
                                <div>
                                    <h6 class="fw-bold mb-1">
                                        <a href="{{ route('books.show', $b->id) }}" target="_blank"
                                           class="text-decoration-none text-dark hover-success">
                                            {{ $b->title }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">
                                        <i class="bi bi-pencil-square me-1"></i>{{ $b->author }}
                                        &bull;
                                        <i class="bi bi-building me-1"></i>{{ $b->publisher ?? '-' }}
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-navy rounded-pill px-3 py-1">
                                {{ $b->category->name ?? '-' }}
                            </span>
                        </td>
                        <td class="fw-semibold text-navy">{{ formatRupiah($b->price) }}</td>
                        <td class="text-center">
                            @if($b->stock <= 0)
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1">
                                    <i class="bi bi-x-circle me-1"></i>Habis
                                </span>
                            @elseif($b->stock <= 5)
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-1">
                                    <i class="bi bi-exclamation-triangle me-1"></i>{{ $b->stock }} unit
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">
                                    <i class="bi bi-check-circle me-1"></i>{{ $b->stock }} unit
                                </span>
                            @endif
                        </td>
                        <td class="text-center pe-4">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.books.edit', $b->id) }}"
                                   class="btn btn-outline-navy btn-sm rounded-circle" title="Edit Buku">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($b->stock <= 0)
                                    <form method="POST" action="{{ route('admin.books.destroy', $b->id) }}"
                                          class="d-inline form-confirm-delete"
                                          data-item-name="buku &quot;{{ addslashes($b->title) }}&quot;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle"
                                                title="Hapus Buku (Stok Habis)">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-circle" disabled
                                            title="Tidak dapat dihapus karena masih ada stok ({{ $b->stock }} unit)">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                <h6 class="fw-bold">Tidak ada buku ditemukan</h6>
                                <p class="small mb-3">Coba ubah kata kunci pencarian atau filter kategori.</p>
                                <a href="{{ route('admin.books.create') }}" class="btn btn-navy btn-sm rounded-3 px-3">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Buku Baru
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($books->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $books->withQueryString()->links() }}
        </div>
    @endif
</div>

@endsection

@push('styles')
<style>
    .hover-success:hover { color: var(--bvy-navy-700) !important; }
    .table-hover tbody tr:hover { background-color: #f4f7fc; }
</style>
@endpush