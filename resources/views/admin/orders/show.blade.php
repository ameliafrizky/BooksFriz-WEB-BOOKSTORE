@extends('layouts.admin')

@section('title', 'Kelola Pesanan #' . $order->order_number . ' - Admin BooksFriz')

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 mb-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pesanan
    </a>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h3 class="fw-bold mb-1">Pesanan #{{ $order->order_number }}</h3>
            <p class="text-muted small mb-0">Dibuat pada {{ $order->created_at ? $order->created_at->format('d F Y, H:i') : '-' }} WIB</p>
        </div>
        <div class="d-flex gap-2">
            {!! renderPaymentStatusBadge($order->payment_status) !!}
            {!! renderOrderStatusBadge($order->order_status) !!}
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-lg-8">
        <!-- Rincian Buku -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
            <div class="card-header bg-white py-3 px-4 border-bottom">
                <h6 class="fw-bold mb-0">Daftar Buku dalam Pesanan</h6>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Buku</th>
                            <th class="text-center">Harga Satuan</th>
                            <th class="text-center">Kuantitas</th>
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
                                            <h6 class="fw-bold mb-0 small">{{ $item->book_title }}</h6>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center small">{{ formatRupiah($item->price) }}</td>
                                <td class="text-center small">{{ $item->quantity }}</td>
                                <td class="text-end fw-bold text-primary small">{{ formatRupiah($item->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Alamat Pengiriman -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h6 class="fw-bold mb-3"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Informasi Alamat & Penerima</h6>
            <div class="row g-3 small">
                <div class="col-sm-6">
                    <span class="text-muted">Nama Penerima:</span>
                    <div class="fw-semibold text-dark fs-6">{{ $order->recipient_name }}</div>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted">Nomor WhatsApp / HP:</span>
                    <div class="fw-semibold text-dark fs-6 d-flex flex-wrap align-items-center gap-2 mt-1">
                        <span>{{ $order->recipient_phone }}</span>
                        @php
                            $cleanPhone = preg_replace('/[^0-9]/', '', $order->recipient_phone);
                            if (str_starts_with($cleanPhone, '0')) {
                                $cleanPhone = '62' . substr($cleanPhone, 1);
                            } elseif (str_starts_with($cleanPhone, '8')) {
                                $cleanPhone = '62' . $cleanPhone;
                            }
                            $waMsg = "Halo Kak {$order->recipient_name},\n\nTerima kasih telah berbelanja di BooksFriz! 📚\n\nKami mengonfirmasi pesanan Anda:\n• No. Pesanan: #{$order->order_number}\n• Status: {$order->order_status}\n• Pembayaran: {$order->payment_status} ({$order->payment_method})\n• Total: " . formatRupiah($order->total_amount) . "\n• Alamat Pengiriman: {$order->shipping_address}\n\nPesanan Anda saat ini sedang kami tangani. Jika ada pertanyaan seputar pesanan, kakak bisa langsung membalas pesan ini ya. Terima kasih! 🙏";
                            $waUrl = "https://wa.me/{$cleanPhone}?text=" . rawurlencode($waMsg);
                        @endphp
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm rounded-pill px-3 py-1 shadow-sm d-inline-flex align-items-center gap-1 text-white" style="font-size: 0.78rem;">
                            <i class="bi bi-whatsapp"></i> Hubungi WhatsApp
                        </a>
                    </div>
                </div>
                <div class="col-12">
                    <span class="text-muted">Alamat Pengiriman Lengkap:</span>
                    <div class="fw-semibold text-dark mt-1">{{ $order->shipping_address }}</div>
                </div>
                @if($order->notes)
                    <div class="col-12">
                        <span class="text-muted">Catatan dari Pelanggan:</span>
                        <div class="fst-italic text-secondary mt-1">"{{ $order->notes }}"</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        @php
            $isCompleted = $isCompleted ?? ($order->order_status === 'Selesai');
            $isCancelled = ($order->order_status === 'Dibatalkan');
        @endphp

        <!-- Card Validasi Bukti Pembayaran -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 text-navy"><i class="bi bi-receipt-cutoff me-2 text-primary"></i>Bukti Pembayaran</h5>
                {!! renderPaymentStatusBadge($order->payment_status) !!}
            </div>

            @if($order->payment_proof_url)
                <div class="p-2 bg-light rounded-3 border text-center mb-3">
                    <a href="{{ $order->payment_proof_url }}" target="_blank" rel="noopener noreferrer" title="Buka gambar penuh">
                        <img src="{{ $order->payment_proof_url }}" alt="Bukti Pembayaran #{{ $order->order_number }}" class="img-fluid rounded-3 shadow-sm" style="max-height: 240px; object-fit: contain;">
                    </a>
                    <div class="mt-2">
                        <a href="{{ $order->payment_proof_url }}" target="_blank" rel="noopener noreferrer" class="small fw-semibold text-decoration-none">
                            <i class="bi bi-arrows-fullscreen me-1"></i> Lihat Ukuran Penuh
                        </a>
                    </div>
                </div>
            @else
                <div class="alert alert-warning border-0 rounded-3 small mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i> Belum ada file bukti pembayaran yang diunggah untuk pesanan ini.
                </div>
            @endif

            @if($order->payment_verified_at)
                <div class="alert alert-success border-0 rounded-3 small mb-0">
                    <i class="bi bi-patch-check-fill me-1"></i> Tervalidasi Lunas pada {{ $order->payment_verified_at->format('d M Y, H:i') }} WIB
                </div>
            @endif

            @if($order->payment_rejection_reason)
                <div class="alert alert-warning border-0 rounded-3 small mb-3">
                    <strong class="d-block">Alasan Penolakan Terakhir:</strong>
                    <span>{{ $order->payment_rejection_reason }}</span>
                </div>
            @endif

            @if(!$isCompleted && !$isCancelled && $order->payment_status !== 'Lunas')
                <div class="d-grid gap-2 mt-2">
                    @if($order->payment_proof)
                        <form method="POST" action="{{ route('admin.orders.approvePayment', $order->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-success rounded-pill py-2 fw-semibold w-100 shadow-sm">
                                <i class="bi bi-check-circle-fill me-1"></i> Validasi &amp; Setujui (Lunas)
                            </button>
                        </form>
                    @endif

                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill py-2 fw-semibold" data-bs-toggle="collapse" data-bs-target="#rejectPaymentBox">
                        <i class="bi bi-x-circle me-1"></i> Tolak Bukti Pembayaran
                    </button>
                </div>

                <div class="collapse mt-3 @error('payment_rejection_reason') show @enderror" id="rejectPaymentBox">
                    <form method="POST" action="{{ route('admin.orders.rejectPayment', $order->id) }}" class="p-3 bg-light rounded-3 border">
                        @csrf
                        <label class="form-label small fw-semibold text-danger">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="payment_rejection_reason" rows="2" class="form-control form-control-sm mb-2 @error('payment_rejection_reason') is-invalid @enderror" placeholder="Contoh: Nominal transfer tidak sesuai atau gambar buram" required>{{ old('payment_rejection_reason') }}</textarea>
                        @error('payment_rejection_reason')
                            <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                        @enderror
                        <button type="submit" class="btn btn-danger btn-sm rounded-3 w-100 fw-semibold">
                            Kirim Penolakan ke Pelanggan
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Card Update Status Pesanan -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h5 class="fw-bold mb-3">Pembaruan Status Pesanan</h5>

            @if($isCompleted)
                <!-- Notifikasi Pesanan Terkunci Selesai -->
                <div class="alert alert-success border-0 rounded-4 p-3 mb-4">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-lock-fill fs-4 text-success flex-shrink-0 mt-1"></i>
                        <div>
                            <strong class="d-block text-success">Pesanan Telah Selesai</strong>
                            <p class="small text-success-emphasis mb-0">
                                Status pengiriman pesanan ini sudah <strong>Selesai</strong> dan seluruh proses telah tuntas. Status tidak dapat diubah lagi.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted" for="paymentStatusSelect">Status Pembayaran</label>
                    <select name="payment_status" id="paymentStatusSelect" class="form-select {{ $isCompleted ? 'bg-light' : '' }}" {{ $isCompleted ? 'disabled' : '' }}>
                        <option value="Menunggu Pembayaran" {{ $order->payment_status === 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                        <option value="Sudah Dibayar (Menunggu Verifikasi)" {{ $order->payment_status === 'Sudah Dibayar (Menunggu Verifikasi)' ? 'selected' : '' }}>Sudah Dibayar (Menunggu Verifikasi)</option>
                        <option value="Lunas" {{ $order->payment_status === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Dibatalkan" {{ in_array($order->payment_status, ['Dibatalkan', 'Batal']) ? 'selected' : '' }}>Batal</option>
                    </select>
                    <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Pesanan hanya bisa dikirim/selesai jika pembayaran Lunas</small>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted" for="orderStatusSelect">Status Pengiriman / Pesanan</label>
                    <select name="order_status" id="orderStatusSelect" class="form-select {{ $isCompleted ? 'bg-light' : '' }}" {{ $isCompleted ? 'disabled' : '' }}>
                        <option value="Menunggu Konfirmasi" {{ $order->order_status === 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                        <option value="Sedang Diproses" {{ $order->order_status === 'Sedang Diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                        <option value="Sedang Dikirim" {{ $order->order_status === 'Sedang Dikirim' ? 'selected' : '' }}>Sedang Dikirim</option>
                        <option value="Selesai" {{ $order->order_status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Dibatalkan" {{ $order->order_status === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <!-- Notifikasi Smart Auto-Sync -->
                <div id="syncNotice" class="alert alert-info py-2 px-3 small rounded-3 d-none mb-3 border-0 bg-info-subtle text-info-emphasis">
                    <i class="bi bi-info-circle-fill me-1"></i> <span id="syncNoticeText"></span>
                </div>

                @if(!$isCompleted)
                    <button type="submit" class="btn btn-primary rounded-pill py-2 fw-semibold w-100 shadow-sm mb-3">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Pembaruan Status
                    </button>
                @else
                    <button type="button" class="btn btn-secondary rounded-pill py-2 fw-semibold w-100 shadow-sm mb-3" disabled>
                        <i class="bi bi-lock-fill me-1"></i> Terkunci (Selesai)
                    </button>
                @endif
            </form>

            <hr class="my-3">

            <div class="d-flex justify-content-between text-muted small mb-2">
                <span>Metode Pembayaran</span>
                <span class="text-dark fw-semibold text-end" style="max-width: 160px;">{{ $order->payment_method }}</span>
            </div>

            <div class="d-flex justify-content-between text-muted small mb-3">
                <span>Total Tagihan</span>
                <span class="fw-bold text-primary fs-5">{{ formatRupiah($order->total_amount) }}</span>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const paymentSelect = document.getElementById('paymentStatusSelect');
    const orderSelect = document.getElementById('orderStatusSelect');
    const noticeEl = document.getElementById('syncNotice');
    const noticeText = document.getElementById('syncNoticeText');

    if (!paymentSelect || !orderSelect || paymentSelect.disabled) {
        return;
    }

    function showNotice(msg) {
        if (!noticeEl || !noticeText) return;
        noticeText.textContent = msg;
        noticeEl.classList.remove('d-none');
    }

    function hideNotice() {
        if (!noticeEl) return;
        noticeEl.classList.add('d-none');
    }

    // Auto-sync ketika Status Pengiriman / Pesanan diubah
    orderSelect.addEventListener('change', function () {
        const val = this.value;
        if (val === 'Dibatalkan') {
            if (paymentSelect.value !== 'Dibatalkan') {
                paymentSelect.value = 'Dibatalkan';
                showNotice("Status pembayaran otomatis disinkronkan ke 'Batal' karena pesanan dibatalkan.");
            }
        } else if (val === 'Sedang Dikirim' || val === 'Selesai') {
            if (paymentSelect.value !== 'Lunas') {
                paymentSelect.value = 'Lunas';
                showNotice("Status pembayaran otomatis disinkronkan ke 'Lunas' agar pesanan dapat diproses ke tahap '" + val + "'.");
            } else {
                hideNotice();
            }
        } else if (['Menunggu Konfirmasi', 'Sedang Diproses'].includes(val)) {
            if (paymentSelect.value === 'Dibatalkan') {
                paymentSelect.value = 'Sudah Dibayar (Menunggu Verifikasi)';
                showNotice("Status pembayaran disesuaikan karena pesanan diaktifkan kembali.");
            } else {
                hideNotice();
            }
        }
    });

    // Auto-sync ketika Status Pembayaran diubah
    paymentSelect.addEventListener('change', function () {
        const val = this.value;
        if (val === 'Dibatalkan') {
            if (orderSelect.value !== 'Dibatalkan') {
                orderSelect.value = 'Dibatalkan';
                showNotice("Status pesanan otomatis disinkronkan ke 'Dibatalkan' karena pembayaran dibatalkan.");
            }
        } else if (val === 'Lunas') {
            if (orderSelect.value === 'Dibatalkan') {
                orderSelect.value = 'Sedang Diproses';
                showNotice("Status pesanan otomatis dialihkan ke 'Sedang Diproses' karena pembayaran kembali berstatus Lunas.");
            } else {
                hideNotice();
            }
        }
    });
});
</script>
@endsection
