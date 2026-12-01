@extends('layouts.app')

@section('title', 'Hubungi Admin & Pusat Bantuan - BooksFriz')

@section('content')

{{-- Header Pusat Bantuan --}}
<div class="bvy-editorial-band p-4 p-lg-5 mb-4">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <span class="hero-slide-badge mb-2">
                <i class="bi bi-envelope-heart"></i> Layanan Bantuan &amp; Kontak Admin
            </span>
            <h2 class="fw-bold text-white mb-2">Hubungi Tim Administrator BooksFriz</h2>
            <p class="text-white-50 mb-0 small" style="max-width: 660px; line-height: 1.7;">
                Punya pertanyaan seputar ketersediaan buku, status pembayaran <em>Payment at Delivery</em>, atau konfirmasi pengiriman? Sampaikan langsung kepada tim kami atau pantau balasan tiket Anda.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="https://wa.me/6288225698608?text=Halo%20Admin%20BooksFriz,%20saya%20ingin%20berkonsultasi%20seputar%20buku." target="_blank" class="btn btn-accent-sky rounded-3 px-4 py-2 shadow-sm">
                <i class="bi bi-whatsapp me-1"></i> Chat WhatsApp Resmi
            </a>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    {{-- Kolom Utama: Tab Form Pesan Baru & Riwayat Balasan --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="card-header bg-white border-bottom p-3">
                <ul class="nav nav-pills card-header-pills gap-2" id="contactTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-3 px-4 fw-semibold {{ $activeTab !== 'my_messages' ? 'active' : '' }}" id="new-message-tab" data-bs-toggle="pill" data-bs-target="#new-message-pane" type="button" role="tab" aria-controls="new-message-pane" aria-selected="{{ $activeTab !== 'my_messages' ? 'true' : 'false' }}">
                            <i class="bi bi-pencil-square me-1"></i> Kirim Pesan Baru
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-3 px-4 fw-semibold {{ $activeTab === 'my_messages' ? 'active' : '' }}" id="my-messages-tab" data-bs-toggle="pill" data-bs-target="#my-messages-pane" type="button" role="tab" aria-controls="my-messages-pane" aria-selected="{{ $activeTab === 'my_messages' ? 'true' : 'false' }}">
                            <i class="bi bi-inbox me-1"></i> Riwayat Pesan Saya
                            @if(!empty($myMessages) && count($myMessages) > 0)
                                <span class="badge bg-danger rounded-pill ms-1">{{ count($myMessages) }}</span>
                            @endif
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body p-4 p-md-5">
                <div class="tab-content" id="contactTabsContent">
                    {{-- Tab 1: Formulir Kirim Pesan Baru --}}
                    <div class="tab-pane fade {{ $activeTab !== 'my_messages' ? 'show active' : '' }}" id="new-message-pane" role="tabpanel" aria-labelledby="new-message-tab" tabindex="0">
                        <div class="mb-4">
                            <h4 class="fw-bold mb-1 text-navy"><i class="bi bi-send text-primary me-2"></i>Formulir Kirim Pesan</h4>
                            <p class="text-muted small mb-0">Pilih topik pertanyaan agar Admin BooksFriz dapat memberikan tanggapan dengan tepat</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3 mb-4 shadow-sm">
                                <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon lengkapi formulir:</div>
                                <ul class="mb-0 ps-3 small">
                                    @foreach ($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.store') }}">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-dark d-block mb-2">Pilih Topik Pesan <span class="text-danger">*</span></label>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="p-3 border rounded-3 d-flex align-items-center gap-2 cursor-pointer bg-light h-100 hover-bg-light">
                                            <input type="radio" name="topic" value="Pertanyaan Stok & Rekomendasi Buku" {{ old('topic', 'Pertanyaan Stok & Rekomendasi Buku') === 'Pertanyaan Stok & Rekomendasi Buku' ? 'checked' : '' }} class="form-check-input mt-0" required>
                                            <div class="small">
                                                <strong class="d-block text-dark"><i class="bi bi-book me-1 text-primary"></i> Info Stok &amp; Buku</strong>
                                                <span class="text-muted">Ketersediaan judul &amp; edisi buku</span>
                                            </div>
                                        </label>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="p-3 border rounded-3 d-flex align-items-center gap-2 cursor-pointer bg-light h-100 hover-bg-light">
                                            <input type="radio" name="topic" value="Lainnya" {{ old('topic') === 'Lainnya' ? 'checked' : '' }} class="form-check-input mt-0">
                                            <div class="small">
                                                <strong class="d-block text-dark"><i class="bi bi-three-dots me-1 text-primary"></i> Lainnya</strong>
                                                <span class="text-muted">Pertanyaan umum atau kendala lainnya</span>
                                            </div>
                                        </label>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="p-3 border rounded-3 d-flex align-items-center gap-2 cursor-pointer bg-light h-100 hover-bg-light">
                                            <input type="radio" name="topic" value="Status Pengiriman & Cek Resi" {{ old('topic') === 'Status Pengiriman & Cek Resi' ? 'checked' : '' }} class="form-check-input mt-0">
                                            <div class="small">
                                                <strong class="d-block text-dark"><i class="bi bi-truck me-1 text-primary"></i> Cek Pengiriman &amp; Resi</strong>
                                                <span class="text-muted">Pelacakan paket pesanan</span>
                                            </div>
                                        </label>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="p-3 border rounded-3 d-flex align-items-center gap-2 cursor-pointer bg-light h-100 hover-bg-light">
                                            <input type="radio" name="topic" value="Kritik & Saran" {{ old('topic') === 'Kritik & Saran' ? 'checked' : '' }} class="form-check-input mt-0">
                                            <div class="small">
                                                <strong class="d-block text-dark"><i class="bi bi-chat-heart me-1 text-primary"></i> Kritik &amp; Saran</strong>
                                                <span class="text-muted">Umpan balik &amp; masukan layanan</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-muted">Kaitkan Nomor Pesanan (Opsional)</label>
                                    @if (!empty($userOrders) && count($userOrders) > 0)
                                        <select name="order_number" class="form-select bg-light">
                                            <option value="">-- Tidak Terkait Pesanan Tertentu --</option>
                                            @foreach ($userOrders as $uo)
                                                <option value="{{ $uo->order_number }}" {{ old('order_number') === $uo->order_number ? 'selected' : '' }}>
                                                    Pesanan #{{ $uo->order_number }} ({{ formatRupiah($uo->total_amount) }} - {{ $uo->order_status }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Pilih nomor transaksi Anda jika ingin menanyakan status pesanan atau kendala terkait.</small>
                                    @else
                                        <input type="text" name="order_number" class="form-control bg-light" placeholder="Contoh: BFR-20261201-ABCDE" value="{{ old('order_number') }}">
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-muted">Nama Pengirim (Akun Anda)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person-circle"></i></span>
                                        <input type="text" name="name" class="form-control bg-light border-start-0" value="{{ $user->name }}" required readonly>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-muted">Alamat Email Terdaftar</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                        <input type="email" name="email" class="form-control bg-light border-start-0" value="{{ $user->email }}" required readonly>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-muted">Subjek / Inti Pesan <span class="text-danger">*</span></label>
                                    <input type="text" name="subject" class="form-control bg-light" placeholder="Contoh: Kapan buku Clean Code restock kembali?" value="{{ old('subject') }}" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-muted">Rincian Pertanyaan / Pesan <span class="text-danger">*</span></label>
                                    <textarea name="message" class="form-control bg-light" rows="5" placeholder="Tuliskan pertanyaan atau kendala yang Anda hadapi secara rinci..." required>{{ old('message') }}</textarea>
                                </div>

                                <div class="col-12 pt-2">
                                    <button type="submit" class="btn btn-navy rounded-3 px-4 py-2 w-100 fw-semibold shadow-sm">
                                        <i class="bi bi-send-fill me-1"></i> Kirim Pesan ke Admin
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    {{-- Tab 2: Riwayat Pesan Saya --}}
                    <div class="tab-pane fade {{ $activeTab === 'my_messages' ? 'show active' : '' }}" id="my-messages-pane" role="tabpanel" aria-labelledby="my-messages-tab" tabindex="0">
                        <div class="mb-4">
                            <h4 class="fw-bold mb-1 text-navy"><i class="bi bi-chat-square-text text-primary me-2"></i>Riwayat Pesan &amp; Balasan</h4>
                            <p class="text-muted small mb-0">Pantau status tanggapan dan baca pesan balasan langsung dari Administrator</p>
                        </div>

                        @if (empty($myMessages) || count($myMessages) === 0)
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-chat-left-dots display-4 d-block mb-3 text-secondary"></i>
                                <h5 class="fw-bold">Belum Ada Riwayat Pesan</h5>
                                <p class="small text-muted mb-0">Anda belum pernah mengirimkan pesan pertanyaan ke administrator.</p>
                            </div>
                        @else
                            <div class="d-flex flex-column gap-3">
                                @foreach ($myMessages as $t)
                                    <div class="card border rounded-4 p-3 bg-light">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                <span class="badge bg-navy text-white rounded-pill px-3 py-1 fw-bold">
                                                    #{{ $t->ticket_number ?: 'PSN-' . $t->id }}
                                                </span>
                                                <span class="badge badge-navy rounded-pill px-2 py-1 small">
                                                    {{ $t->topic }}
                                                </span>
                                                @if (!empty($t->order_number))
                                                    <span class="badge bg-white text-dark border rounded-pill">
                                                        <i class="bi bi-box-seam me-1 text-primary"></i>Pesanan: {{ $t->order_number }}
                                                    </span>
                                                @endif
                                            </div>

                                            <div>
                                                @if ($t->status === 'Sudah Dibalas')
                                                    <span class="badge bg-success rounded-pill px-3 py-1">
                                                        <i class="bi bi-check2-circle me-1"></i> Sudah Dibalas
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1">
                                                        <i class="bi bi-hourglass-split me-1"></i> Menunggu Tanggapan
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <h6 class="fw-bold text-dark mb-1">{{ $t->subject }}</h6>
                                        <p class="small text-secondary mb-2" style="line-height: 1.6; white-space: pre-line;">{{ $t->message }}</p>
                                        <small class="text-muted d-block mb-2" style="font-size: 0.75rem;">
                                            Dikirim pada: {{ $t->created_at ? $t->created_at->format('d M Y, H:i') : '-' }} WIB
                                        </small>

                                        @if (!empty($t->reply))
                                            <div class="bg-white p-3 rounded-3 border-start border-primary border-4 shadow-sm mt-2">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <strong class="text-navy small d-flex align-items-center gap-1">
                                                        <i class="bi bi-shield-check fs-5"></i> Balasan Resmi Administrator BooksFriz
                                                    </strong>
                                                    <small class="text-muted" style="font-size: 0.72rem;">
                                                        {{ $t->replied_at ? $t->replied_at->format('d M Y, H:i') . ' WIB' : '' }}
                                                    </small>
                                                </div>
                                                <p class="small text-dark mb-0" style="line-height: 1.7; white-space: pre-line;">{{ $t->reply }}</p>
                                            </div>
                                        @else
                                            <div class="p-2 bg-white rounded-2 small text-muted border">
                                                <i class="bi bi-info-circle me-1 text-primary"></i>
                                                Pesan Anda sedang ditinjau oleh Administrator. Balasan akan segera muncul di sini.
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Samping: Quick FAQ & Info Lokasi --}}
    <div class="col-lg-4">
        <div class="d-flex flex-column gap-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-white" style="background: linear-gradient(145deg, var(--bvy-navy-900) 0%, var(--bvy-navy-700) 100%);">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="p-3 bg-white text-navy rounded-3 shadow-sm">
                        <i class="bi bi-whatsapp fs-4"></i>
                    </span>
                    <div>
                        <h6 class="fw-bold mb-0 text-white">Respon Cepat via WhatsApp</h6>
                        <small class="text-white-50">Chat langsung dengan staf toko</small>
                    </div>
                </div>
                <p class="small text-white-50 mb-3" style="line-height: 1.6;">
                    Butuh konfirmasi instan pembayaran atau pengecekan stok darurat? Hubungi nomor resmi customer service kami.
                </p>
                <a href="https://wa.me/6288225698608?text=Halo%20Admin%20BooksFriz,%20saya%20ingin%20berkonsultasi%20seputar%20buku." target="_blank" class="btn btn-accent-sky fw-bold rounded-3 w-100 shadow-sm">
                    <i class="bi bi-chat-dots-fill me-1"></i> Mulai Chat WhatsApp
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2 text-navy">
                    <i class="bi bi-question-circle text-primary"></i> Pertanyaan Populer (FAQ)
                </h6>

                <div class="accordion accordion-flush small" id="faqQuickAccordion">
                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed px-0 py-2 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#fq1">
                                Kapan pesanan saya dikirim?
                            </button>
                        </h2>
                        <div id="fq1" class="accordion-collapse collapse" data-bs-parent="#faqQuickAccordion">
                            <div class="accordion-body px-0 text-muted">
                                Pesanan diproses setelah transfer pembayaran terverifikasi. Paket dikirim dalam 1x24 jam kerja.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed px-0 py-2 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#fq2">
                                Bagaimana cara bayar Payment at Delivery?
                            </button>
                        </h2>
                        <div id="fq2" class="accordion-collapse collapse" data-bs-parent="#faqQuickAccordion">
                            <div class="accordion-body px-0 text-muted">
                                Transfer tagihan sesuai invoice ke rekening resmi BCA/Mandiri/BRI atau scan QRIS BooksFriz, lalu tekan tombol konfirmasi transfer.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed px-0 py-2 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#fq3">
                                Apakah buku dijamin original?
                            </button>
                        </h2>
                        <div id="fq3" class="accordion-collapse collapse" data-bs-parent="#faqQuickAccordion">
                            <div class="accordion-body px-0 text-muted">
                                Seluruh buku di BooksFriz 100% asli dari penerbit resmi dengan garansi penggantian jika cacat produksi.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2 text-navy">
                    <i class="bi bi-clock-history text-primary"></i> Jam Operasional &amp; Alamat
                </h6>
                <div class="small text-secondary d-flex flex-column gap-2 mb-0">
                    <div><strong>Senin - Jumat:</strong> 08.00 - 17.00 WIB</div>
                    <div><strong>Sabtu:</strong> 08.00 - 14.00 WIB</div>
                    <div class="text-danger"><strong>Minggu &amp; Hari Libur:</strong> Tutup</div>
                    <hr class="my-2">
                    <div class="text-muted">
                        <i class="bi bi-geo-alt-fill text-primary me-1"></i> Jl. Siaga No. 9, RT.9/RW.6, Kel. Kebon Kosong, Kec. Kemayoran, Kota Jakarta Pusat
                    </div>
                    <div class="text-muted">
                        <i class="bi bi-envelope-fill text-primary me-1"></i> support@booksfriz.com
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection