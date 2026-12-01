@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $order->order_number . ' - BooksFriz')

@section('content')

<div class="mb-4">
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 mb-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Pesanan
    </a>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h3 class="fw-bold mb-1">Rincian Pesanan #{{ $order->order_number }}</h3>
            <p class="text-muted small mb-0">Dipesan pada {{ $order->created_at ? $order->created_at->format('d F Y, H:i') : '-' }} WIB</p>
        </div>
        <div class="d-flex gap-2">
            {!! renderPaymentStatusBadge($order->payment_status) !!}
            {!! renderOrderStatusBadge($order->order_status) !!}
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
            <div class="card-header bg-white py-3 px-4 border-bottom">
                <h6 class="fw-bold mb-0">Daftar Buku Pesanan</h6>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Buku</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        {!! bookCoverHtml($item->book->cover_image ?? null, $item->book_title, 'thumb') !!}
                                        <div>
                                            <h6 class="fw-bold mb-1">{{ $item->book_title }}</h6>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">{{ formatRupiah($item->price) }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end fw-bold text-primary">{{ formatRupiah($item->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h6 class="fw-bold mb-3"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Informasi Alamat & Pengiriman</h6>
            <div class="row g-3 small">
                <div class="col-sm-6">
                    <span class="text-muted">Nama Penerima:</span>
                    <div class="fw-semibold text-dark fs-6">{{ $order->recipient_name }}</div>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted">Nomor WhatsApp / HP:</span>
                    <div class="fw-semibold text-dark fs-6">{{ $order->recipient_phone }}</div>
                </div>
                <div class="col-12">
                    <span class="text-muted">Alamat Lengkap Pengiriman:</span>
                    <div class="fw-semibold text-dark mt-1">{{ $order->shipping_address }}</div>
                </div>
                @if($order->notes)
                    <div class="col-12">
                        <span class="text-muted">Catatan Khusus:</span>
                        <div class="fst-italic text-secondary mt-1">"{{ $order->notes }}"</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style="top: 132px;">
            <h5 class="fw-bold mb-3">Ringkasan Pembayaran</h5>

            <div class="d-flex justify-content-between text-muted small mb-2">
                <span>Metode Pembayaran</span>
                <span class="text-dark fw-semibold text-end" style="max-width: 170px;">{{ $order->payment_method }}</span>
            </div>

            <div class="d-flex justify-content-between text-muted small mb-2">
                <span>Status Pembayaran</span>
                <span>{!! renderPaymentStatusBadge($order->payment_status) !!}</span>
            </div>

            <div class="d-flex justify-content-between text-muted small mb-3">
                <span>Ongkos Kirim</span>
                <span class="text-success fw-semibold"><i class="bi bi-tag-fill me-1"></i>Gratis Promo</span>
            </div>

            <hr class="my-2">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="fw-bold text-dark fs-5">Total Pembayaran</span>
                <span class="fs-4 fw-bold text-primary">{{ formatRupiah($order->total_amount) }}</span>
            </div>

            @if($order->payment_rejection_reason)
                <div class="alert alert-warning border-0 rounded-3 small mb-3">
                    <strong class="d-block mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Bukti Pembayaran Ditolak:</strong>
                    <span>{{ $order->payment_rejection_reason }}</span>
                </div>
            @endif

            @if($order->payment_proof_url)
                <div class="p-3 rounded-3 bg-light border mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-navy"><i class="bi bi-receipt-cutoff me-1"></i> Bukti Pembayaran</span>
                        <a href="{{ $order->payment_proof_url }}" target="_blank" rel="noopener noreferrer" class="small text-decoration-none fw-semibold">
                            Perbesar <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    </div>
                    <a href="{{ $order->payment_proof_url }}" target="_blank" rel="noopener noreferrer" class="d-block text-center bg-white rounded-2 p-2 border">
                        <img src="{{ $order->payment_proof_url }}" alt="Bukti Pembayaran" class="img-fluid rounded-2" style="max-height: 180px; object-fit: contain;">
                    </a>
                    @if($order->payment_verified_at)
                        <small class="text-success d-block mt-2">
                            <i class="bi bi-patch-check-fill me-1"></i> Divalidasi pada {{ $order->payment_verified_at->format('d M Y, H:i') }} WIB
                        </small>
                    @endif
                </div>
            @endif

            @if(!in_array($order->order_status, ['Selesai', 'Dibatalkan']) && $order->payment_status !== 'Lunas')
                <form method="POST" action="{{ route('orders.uploadProof', $order->id) }}" enctype="multipart/form-data" class="p-3 rounded-3 bg-light border mb-3">
                    @csrf
                    <label class="form-label small fw-bold text-navy mb-2">
                        <i class="bi bi-cloud-upload me-1"></i> {{ $order->payment_proof ? 'Unggah Ulang Bukti Bayar' : 'Unggah Bukti Bayar' }}
                    </label>
                    <input type="file" name="payment_proof" class="form-control form-control-sm mb-2 @error('payment_proof') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg,image/webp" required>
                    @error('payment_proof')
                        <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                    @enderror
                    <button type="submit" class="btn btn-navy btn-sm rounded-3 w-100 fw-semibold">
                        <i class="bi bi-upload me-1"></i> Kirim Bukti Pembayaran
                    </button>
                </form>
            @endif

            <div class="alert alert-info border-0 rounded-3 small mb-3">
                <i class="bi bi-shield-check me-1"></i>
                @if($order->payment_status === 'Lunas')
                    Pembayaran Anda telah diverifikasi Admin dan pesanan diproses untuk pengiriman.
                @elseif($order->payment_status === 'Menunggu Pembayaran')
                    Silakan unggah ulang bukti transfer yang valid agar Admin dapat melanjutkan pesanan Anda.
                @elseif($order->payment_status === 'Dibatalkan')
                    Pesanan ini telah dibatalkan.
                @else
                    Bukti pembayaran Anda sedang dalam antrean verifikasi Admin BooksFriz.
                @endif
            </div>

            <a href="{{ route('contact') }}" class="btn btn-outline-secondary btn-sm rounded-pill py-2 w-100">
                <i class="bi bi-headset me-1"></i> Butuh Bantuan Terkait Pesanan?
            </a>
        </div>
    </div>
</div>

@endsection
