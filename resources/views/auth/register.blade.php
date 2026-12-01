@extends('layouts.app')

@section('title', 'Daftar Akun Baru - BooksFriz')

@section('content')

<div class="row justify-content-center my-4">
    <div class="col-xl-10 col-lg-11">
        <div class="bvy-auth-card row g-0">
            {{-- Left Biru Dongker Editorial Side --}}
            <div class="col-lg-5 bvy-auth-aside p-4 p-md-5 d-flex flex-column justify-content-between">
                <div>
                    <span class="hero-slide-badge mb-3">
                        <i class="bi bi-person-plus-fill"></i> Gabung BooksFriz
                    </span>
                    <h3 class="fw-bold text-white mb-3">Mulai Koleksi Buku Terbaik Anda</h3>
                    <p class="small text-white-50 mb-4" style="line-height: 1.75;">
                        Buat akun pelanggan untuk menyimpan alamat pengiriman, melacak pesanan secara real-time, dan menikmati checkout instan.
                    </p>
                </div>

                <div class="bvy-editorial-tile">
                    <small class="text-info fw-bold d-block mb-2"><i class="bi bi-shield-lock-fill me-1"></i> Ketentuan Kata Sandi Aman</small>
                    <ul class="mb-0 ps-3 small text-white-50" style="line-height: 1.7;">
                        <li>Minimal <strong class="text-white">8 karakter</strong></li>
                        <li>Minimal 1 <strong class="text-white">huruf besar (kapital)</strong></li>
                        <li>Minimal 1 <strong class="text-white">angka (0-9)</strong></li>
                        <li>Minimal 1 <strong class="text-white">simbol unik</strong> (!@#$%^&amp;*...)</li>
                    </ul>
                </div>
            </div>

            {{-- Right Registration Form --}}
            <div class="col-lg-7 p-4 p-md-5 bg-white">
                <div class="mb-4">
                    <h4 class="fw-bold text-navy mb-1">Daftar Akun Baru</h4>
                    <p class="text-muted small mb-0">Lengkapi data di bawah ini untuk membuat akun</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 border-0 small p-3 mb-4">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control bg-light" value="{{ old('name') }}" required autofocus>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control bg-light" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Nomor WhatsApp / HP Aktif</label>
                        <input type="tel" name="phone" class="form-control bg-light" value="{{ old('phone') }}" maxlength="15" inputmode="numeric" oninput="validateNumberInput(this, 15, 'Nomor WhatsApp')">
                        <div class="input-notice text-danger small mt-1 d-none" style="font-size: 0.78rem;"></div>
                        @error('phone')
                            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle-fill me-1"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Kata Sandi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" name="password" id="regPassword" class="form-control bg-light border-start-0 border-end-0" placeholder="Buat kata sandi" required>
                                <button class="btn btn-light border border-start-0 text-muted" type="button" onclick="togglePasswordVisibility('regPassword', this)" title="Tampilkan / Sembunyikan Kata Sandi">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-shield-check text-muted"></i></span>
                                <input type="password" name="password_confirmation" id="regPasswordConfirm" class="form-control bg-light border-start-0 border-end-0" placeholder="Ulangi kata sandi" required>
                                <button class="btn btn-light border border-start-0 text-muted" type="button" onclick="togglePasswordVisibility('regPasswordConfirm', this)" title="Tampilkan / Sembunyikan Kata Sandi">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-navy rounded-3 py-2 fw-semibold w-100 shadow-sm mb-3">
                        <i class="bi bi-person-plus-fill me-1"></i> Daftar Sekarang
                    </button>

                    <div class="text-center small text-muted">
                        Sudah memiliki akun?
                        <a href="{{ route('login') }}" class="text-navy text-decoration-none fw-bold">
                            Masuk ke Akun
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
