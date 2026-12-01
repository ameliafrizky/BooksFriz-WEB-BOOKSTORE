@extends('layouts.admin')

@section('title', 'Kelola Kategori Buku - Admin BooksFriz')

@section('content')

{{-- Header --}}
<div class="mb-4">
    <h3 class="fw-bold mb-1 text-navy">
        <i class="bi bi-tags-fill me-2"></i>Kelola Kategori Buku
    </h3>
    <p class="text-muted small mb-0">Atur kategori genre buku untuk memudahkan pencarian oleh pelanggan</p>
</div>

{{-- Error Alert --}}
@if ($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm p-3 mb-4">
        <div class="d-flex align-items-start">
            <i class="bi bi-exclamation-triangle-fill fs-4 me-2 text-danger"></i>
            <div>
                <strong>Perhatian:</strong>
                <ul class="mb-0 ps-3 small mt-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

<div class="row g-4 mb-5">
    {{-- Form Tambah Kategori --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style="top: 132px;">
            <h5 class="fw-bold mb-3 text-navy">
                <i class="bi bi-plus-circle-fill me-2"></i>Tambah Kategori Baru
            </h5>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">
                        Nama Kategori <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Contoh: Pemrograman"
                           value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold text-muted">Deskripsi Kategori</label>
                    <textarea name="description" class="form-control" rows="3"
                              placeholder="Keterangan singkat kategori...">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn btn-navy rounded-3 px-4 py-2 w-100 shadow-sm">
                    <i class="bi bi-check-lg me-1"></i> Simpan Kategori
                </button>
            </form>
        </div>
    </div>

    {{-- Tabel Daftar Kategori --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="table-responsive">
                <table class="table align-middle mb-0 table-hover">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%;" class="ps-4">#</th>
                            <th style="width: 35%;">Nama Kategori</th>
                            <th style="width: 35%;">Deskripsi</th>
                            <th style="width: 10%;" class="text-center">Total Buku</th>
                            <th style="width: 15%;" class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                            <tr>
                                <td class="text-muted small ps-4">{{ $loop->iteration }}</td>
                                <td>
                                    <span class="fw-semibold text-dark d-flex align-items-center gap-2">
                                        <i class="bi bi-tag-fill text-navy"></i>
                                        {{ $cat->name }}
                                    </span>
                                </td>
                                <td class="text-muted small">{{ $cat->description ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="badge badge-navy rounded-pill px-3 py-1">
                                        <i class="bi bi-book me-1"></i>{{ $cat->books_count }} buku
                                    </span>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <button class="btn btn-outline-navy btn-sm rounded-circle"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $cat->id }}"
                                                title="Edit Kategori">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        @if($cat->books_count == 0)
                                            <form method="POST" action="{{ route('admin.categories.destroy', $cat->id) }}"
                                                  class="d-inline form-confirm-delete"
                                                  data-item-name="kategori &quot;{{ addslashes($cat->name) }}&quot;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle"
                                                        title="Hapus Kategori">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-outline-secondary btn-sm rounded-circle" disabled
                                                    title="Tidak dapat dihapus karena ada {{ $cat->books_count }} buku dalam kategori ini">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-tags fs-1 d-block mb-2"></i>
                                        <h6 class="fw-bold">Belum ada kategori</h6>
                                        <p class="small mb-0">Tambahkan kategori pertama lewat form di samping.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit Kategori (di luar struktur tabel agar HTML valid) --}}
@foreach($categories as $cat)
    <div class="modal fade" id="editModal{{ $cat->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-navy">
                        <i class="bi bi-pencil-square me-2"></i>Edit Kategori
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('admin.categories.update', $cat->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Nama Kategori</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ $cat->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3">{{ $cat->description }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3 px-3" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-navy rounded-3 px-4">
                            <i class="bi bi-check-lg me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@endsection

@push('styles')
<style>
    .table-hover tbody tr:hover { background-color: #f4f7fc; }
</style>
@endpush