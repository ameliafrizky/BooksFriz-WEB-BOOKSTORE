@extends('layouts.admin')

@section('title', 'Pusat Pesan Pelanggan - BooksFriz Admin')

@section('content')

{{-- Header --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-1 text-navy">
            <i class="bi bi-chat-left-text-fill me-2"></i>Pesan Masuk dari Pelanggan
        </h3>
        <p class="text-muted small mb-0">Kelola dan tanggapi pesan masuk dari pelanggan BooksFriz</p>
    </div>
</div>

{{-- Filter & Pencarian --}}
<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.messages.index') }}" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="q" class="form-control bg-light border-start-0"
                           placeholder="Cari nama, email, topik, atau subjek pesan..."
                           value="{{ $search }}">
                </div>
            </div>

            <div class="col-md-4">
                <select name="status" class="form-select bg-light" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Menunggu Tanggapan" {{ $status === 'Menunggu Tanggapan' ? 'selected' : '' }}>
                        Menunggu Tanggapan
                    </option>
                    <option value="Sudah Dibalas" {{ $status === 'Sudah Dibalas' ? 'selected' : '' }}>
                        Sudah Dibalas
                    </option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-navy rounded-3 flex-grow-1">Filter</button>
                @if (!empty($search) || !empty($status))
                    <a href="{{ route('admin.messages.index') }}"
                       class="btn btn-outline-secondary rounded-pill" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Pesan --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-5">
    <div class="table-responsive">
        <table class="table align-middle mb-0 table-hover">
            <thead class="table-light">
                <tr>
                    <th style="width: 15%;" class="ps-4">Waktu Masuk</th>
                    <th style="width: 22%;">Pengirim</th>
                    <th style="width: 18%;">Topik & Pesanan</th>
                    <th style="width: 30%;">Subjek & Pesan</th>
                    <th class="text-center pe-4" style="width: 15%;">Status & Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($messages as $m)
                    <tr>
                        <td class="ps-4">
                            <strong class="text-dark d-block">
                                <i class="bi bi-calendar3 me-1 text-muted"></i>{{ $m->created_at ? $m->created_at->format('d/m/Y') : '-' }}
                            </strong>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>{{ $m->created_at ? $m->created_at->format('H:i') : '-' }} WIB
                            </small>
                        </td>
                        <td>
                            <strong class="text-dark d-block">{{ $m->name }}</strong>
                            <small class="text-muted d-block">
                                <i class="bi bi-envelope me-1"></i>{{ $m->email }}
                            </small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border rounded-pill px-2 py-1 mb-1 d-inline-block small">
                                <i class="bi bi-tag me-1"></i>{{ $m->topic }}
                            </span>
                            @if ($m->order_number)
                                <div class="small mt-1">
                                    <span class="badge badge-navy">
                                        <i class="bi bi-receipt me-1"></i>{{ $m->order_number }}
                                    </span>
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong class="d-block text-dark small mb-1">{{ $m->subject }}</strong>
                            <p class="small text-secondary mb-1" style="max-width: 340px; line-height: 1.5;">
                                {{ Str::limit($m->message, 120) }}
                            </p>

                            @if (!empty($m->reply))
                                <div class="bg-navy-subtle p-2 rounded-2 small text-dark border-start border-primary border-3 mt-2">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <strong class="text-navy" style="font-size: 0.75rem;">
                                            <i class="bi bi-check2-all me-1"></i>Balasan Admin:
                                        </strong>
                                        <span class="text-muted" style="font-size: 0.7rem;">
                                            {{ $m->replied_at ? $m->replied_at->format('d/m/Y H:i') : '' }}
                                        </span>
                                    </div>
                                    <div class="text-secondary small">{{ Str::limit($m->reply, 100) }}</div>
                                </div>
                            @endif
                        </td>
                        <td class="text-center pe-4">
                            <div class="mb-2">
                                @if ($m->status === 'Sudah Dibalas')
                                    <span class="badge bg-success rounded-pill px-2 py-1 small">
                                        <i class="bi bi-check-circle me-1"></i>Sudah Dibalas
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill px-2 py-1 small">
                                        <i class="bi bi-hourglass-split me-1"></i>Menunggu
                                    </span>
                                @endif
                            </div>
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.messages.show', $m->id) }}"
                                   class="btn btn-outline-navy btn-sm rounded-pill px-2"
                                   title="Lihat & Balas">
                                    <i class="bi bi-reply-fill"></i>
                                </a>
                                <form action="{{ route('admin.messages.destroy', $m->id) }}" method="POST"
                                      class="d-inline form-confirm-delete"
                                      data-item-name="pesan dari &quot;{{ addslashes($m->name) }}&quot;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-2"
                                            title="Hapus Pesan">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="text-muted">
                                <i class="bi bi-chat-square-text fs-1 d-block mb-2"></i>
                                <h6 class="fw-bold">Belum ada pesan</h6>
                                <p class="small mb-0">Pesan dari pelanggan akan muncul di sini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($messages->hasPages())
        <div class="p-3 border-top bg-white">
            {{ $messages->withQueryString()->links() }}
        </div>
    @endif
</div>

@endsection

@push('styles')
<style>
    .table-hover tbody tr:hover { background-color: #f4f7fc; }
</style>
@endpush