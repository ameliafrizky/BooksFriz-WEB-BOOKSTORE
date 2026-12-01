@extends('layouts.app')

@section('title', 'Masuk ke Akun - BooksFriz')

@section('content')

<div class="row justify-content-center my-4">
    <div class="col-xl-9 col-lg-10">
        <div class="bvy-auth-card row g-0">
            {{-- Left Biru Dongker Editorial Side --}}
            <div class="col-lg-5 bvy-auth-aside p-4 p-md-5 d-flex flex-column justify-content-between">
                <div>
                    <span class="hero-slide-badge mb-3">
                        <i class="bi bi-journal-bookmark-fill"></i> BooksFriz Member
                    </span>
                    <h3 class="fw-bold text-white mb-3">Selamat Datang Kembali</h3>
                    <p class="small text-white-50 mb-4" style="line-height: 1.75;">
                        Masuk ke akun Anda untuk mengelola keranjang belanja, memantau status pesanan, dan menghubungi admin toko secara langsung.
                    </p>
                </div>

                <div class="d-flex flex-column gap-2 small">
                    <div class="d-flex align-items-center gap-2 text-white-50">
                        <i class="bi bi-check-circle-fill text-info"></i> 100% Buku Asli Penerbit Resmi
                    </div>
                    <div class="d-flex align-items-center gap-2 text-white-50">
                        <i class="bi bi-check-circle-fill text-info"></i> Transaksi Aman Payment at Delivery
                    </div>
                    <div class="d-flex align-items-center gap-2 text-white-50">
                        <i class="bi bi-check-circle-fill text-info"></i> Gratis Ongkir ke Seluruh Indonesia
                    </div>
                </div>
            </div>

            {{-- Right Form Side --}}
            <div class="col-lg-7 p-4 p-md-5 bg-white">
                <div class="mb-4">
                    <h4 class="fw-bold text-navy mb-1">Masuk ke Akun</h4>
                    <p class="text-muted small mb-0">Silakan masukkan email dan kata sandi Anda</p>
                </div>

                @if(session('warning'))
                    <div class="alert alert-warning rounded-3 border-0 small p-3 mb-4 shadow-sm">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-shield-lock-fill fs-5 me-2 text-warning-emphasis"></i>
                            <div>{{ session('warning') }}</div>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 border-0 small p-3 mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" name="email" class="form-control bg-light border-start-0" value="{{ old('email') }}" placeholder="Masukkan alamat email Anda" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                            <input type="password" name="password" id="loginPassword" class="form-control bg-light border-start-0 border-end-0" placeholder="Masukkan kata sandi Anda" required>
                            <button class="btn btn-light border border-start-0 text-muted" type="button" onclick="togglePasswordVisibility('loginPassword', this)" title="Tampilkan / Sembunyikan Kata Sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-navy rounded-3 py-2 fw-semibold w-100 shadow-sm mb-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                    </button>

                    <div class="text-center small text-muted">
                        Belum memiliki akun?
                        <a href="{{ route('register') }}" class="text-navy text-decoration-none fw-bold">
                            Daftar Akun Baru
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
