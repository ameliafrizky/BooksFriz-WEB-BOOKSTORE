@extends('layouts.admin')

@section('title', 'Tambah Buku Baru - Admin BooksFriz')

@section('content')

{{-- Header --}}
<div class="mb-4">
    <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 mb-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Buku
    </a>
    <h3 class="fw-bold mb-1 text-navy">
        <i class="bi bi-plus-circle-fill me-2"></i>Tambah Buku Baru
    </h3>
    <p class="text-muted small mb-0">Lengkapi detail informasi buku dan unggah cover resmi buku</p>
</div>

{{-- Error --}}
@if ($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm p-3 mb-4">
        <h6 class="fw-bold mb-2"><i class="bi bi-exclamation-triangle-fill me-1"></i>Periksa kembali input Anda:</h6>
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-5">
    <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            {{-- Kolom Kiri: Form --}}
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">
                        Judul Buku <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="title" class="form-control form-control-lg"
                           value="{{ old('title') }}" placeholder="Contoh: Bumi Manusia" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">
                            Penulis / Pengarang <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="author" class="form-control"
                               value="{{ old('author') }}" placeholder="Contoh: Pramoedya Ananta Toer" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">
                            Kategori <span class="text-danger">*</span>
                        </label>
                        <select name="category_id" class="form-select" required>
                            <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Penerbit</label>
                        <input type="text" name="publisher" class="form-control"
                               value="{{ old('publisher') }}" placeholder="Contoh: Gramedia">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Tahun Terbit</label>
                        <input type="number" name="year" class="form-control"
                               value="{{ old('year', date('Y')) }}" min="1900" max="{{ date('Y') + 1 }}">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">
                            Harga (Rp) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" name="price" class="form-control"
                                   value="{{ old('price') }}" min="100" step="1" placeholder="100" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">
                            Stok Buku <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="stock" class="form-control"
                               value="{{ old('stock', 10) }}" min="0" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Sinopsis & Deskripsi Lengkap</label>
                    <textarea name="description" class="form-control" rows="6"
                              placeholder="Tuliskan sinopsis singkat atau deskripsi lengkap buku...">{{ old('description') }}</textarea>
                </div>
            </div>

            {{-- Kolom Kanan: Cover --}}
            <div class="col-md-4">
                <div class="card bg-light border-0 rounded-4 p-3 text-center sticky-top" style="top: 1rem;">
                    <label class="form-label small fw-semibold text-muted mb-2">Unggah Cover Buku</label>
                    <div class="mb-3">
                        <img id="cover_image_preview" src="" alt="Preview Cover"
                             class="img-fluid rounded-3 shadow-sm d-none mx-auto"
                             style="max-height: 240px; object-fit: cover;">
                        <div id="cover_placeholder" class="py-5 text-muted">
                            <i class="bi bi-cloud-arrow-up fs-1 d-block mb-2"></i>
                            <span class="small d-block">Belum ada gambar dipilih</span>
                            <span class="text-muted" style="font-size:0.7rem;">Klik input di bawah untuk memilih</span>
                        </div>
                    </div>
                    <input type="file" name="cover_image" id="cover_image_input"
                           class="form-control form-control-sm" accept="image/*">
                    <small class="text-muted d-block mt-2" style="font-size: 0.72rem;">
                        <i class="bi bi-info-circle me-1"></i>Format: JPG, PNG, WEBP. Maks 2MB.
                    </small>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="col-12 border-top pt-3 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-navy rounded-3 px-4 py-2 shadow-sm">
                    <i class="bi bi-check-lg me-1"></i> Simpan Buku Baru
                </button>
                <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary rounded-3 px-4 py-2">
                    <i class="bi bi-x-lg me-1"></i> Batal
                </a>
            </div>
        </div>
    </form>
</div>

@endsection