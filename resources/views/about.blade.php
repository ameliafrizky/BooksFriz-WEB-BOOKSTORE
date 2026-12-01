@extends('layouts.app')

@section('title', 'Tentang Kami - BooksFriz')

@section('content')

{{-- Editorial Navy Hero Banner --}}
<div class="bvy-editorial-band p-4 p-lg-5 mb-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="hero-slide-badge mb-3">
                <i class="bi bi-book-half"></i> Tentang BooksFriz
            </span>
            <h1 class="display-6 fw-bold text-white mb-3">
                Gerakan Literasi Modern untuk <span style="color: var(--bvy-sky);">Masa Depan Lebih Cerah</span>
            </h1>
            <p class="text-white-50 mb-4" style="line-height: 1.85;">
                <strong class="text-white">BooksFriz</strong> hadir sebagai toko buku online modern yang menghubungkan pembaca di seluruh Indonesia dengan buku fisik 100% original dari penerbit resmi dengan harga terjangkau dan layanan yang hangat.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('home') }}#katalog" class="btn btn-accent-sky rounded-3 px-4 py-2">
                    <i class="bi bi-grid-fill me-1"></i> Jelajahi Katalog
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light rounded-3 px-4 py-2">
                    <i class="bi bi-chat-dots me-1"></i> Hubungi Kami
                </a>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="d-flex flex-column gap-3">
                <div class="bvy-editorial-tile d-flex align-items-start gap-3">
                    <i class="bi bi-patch-check-fill text-info fs-4 mt-1"></i>
                    <div>
                        <strong class="d-block text-white">100% Buku Asli Penerbit Resmi</strong>
                        <small class="text-white-50">Bebas buku bajakan demi menghargai karya penulis dan penerbit.</small>
                    </div>
                </div>
                <div class="bvy-editorial-tile d-flex align-items-start gap-3">
                    <i class="bi bi-truck text-info fs-4 mt-1"></i>
                    <div>
                        <strong class="d-block text-white">Gratis Ongkir &amp; Pengemasan Aman</strong>
                        <small class="text-white-50">Setiap paket dilapisi bubble wrap tebal dan kardus pelindung.</small>
                    </div>
                </div>
                <div class="bvy-editorial-tile d-flex align-items-start gap-3">
                    <i class="bi bi-credit-card-2-front text-info fs-4 mt-1"></i>
                    <div>
                        <strong class="d-block text-white">Sistem Payment at Delivery</strong>
                        <small class="text-white-50">Verifikasi pembayaran instan sebelum pengemasan demi keamanan transaksi.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- FAQ Section --}}
<div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-5" id="faq">
    <div class="row g-4 align-items-start">
        <div class="col-lg-4">
            <span class="badge badge-navy rounded-pill px-3 py-2 fw-semibold mb-2">
                <i class="bi bi-question-circle me-1"></i> Pusat Informasi
            </span>
            <h3 class="fw-bold text-navy mb-2">Pertanyaan yang Sering Diajukan</h3>
            <p class="text-muted small mb-3">
                Jawaban singkat untuk pertanyaan umum seputar pemesanan, metode pembayaran, dan pengiriman di BooksFriz.
            </p>
            <a href="{{ route('contact') }}" class="btn btn-outline-navy btn-sm rounded-pill px-3">
                Tanya Admin Langsung <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="col-lg-8">
            <div class="accordion accordion-flush" id="faqAccordion">
                <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            <i class="bi bi-credit-card-2-front text-primary me-2"></i>
                            Apa yang dimaksud dengan sistem Payment at Delivery di BooksFriz?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-secondary small" style="line-height: 1.8;">
                            Sistem <em>Payment at Delivery</em> di BooksFriz adalah metode pembayaran aman di mana pelanggan menyelesaikan transfer pembayaran saat pemesanan selesai, dan status langsung diverifikasi lunas sehingga paket buku dapat segera dikemas dan diserahkan ke jasa kurir.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            <i class="bi bi-truck text-primary me-2"></i>
                            Berapa lama estimasi pengiriman paket buku sampai ke rumah saya?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-secondary small" style="line-height: 1.8;">
                            Untuk wilayah Jabodetabek, estimasi pengiriman adalah 1 – 2 hari kerja. Untuk kota-kota di pulau Jawa berkisar antara 2 – 3 hari kerja, sedangkan luar pulau Jawa berkisar 3 – 5 hari kerja tergantung jangkauan kurir ekspedisi.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border rounded-3 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            <i class="bi bi-shield-exclamation text-primary me-2"></i>
                            Bagaimana jika buku yang saya terima rusak atau cacat cetak?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-secondary small" style="line-height: 1.8;">
                            Kami memberikan garansi retur 100% ganti baru tanpa biaya tambahan. Anda cukup menghubungi admin melalui halaman <a href="{{ route('contact') }}" class="text-primary fw-semibold text-decoration-none">Hubungi Kami</a> dengan menyertakan foto/video kendala produk.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
