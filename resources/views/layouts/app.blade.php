<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BooksFriz - Toko Buku Online Modern')</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- BooksVy Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ time() }}">
    @stack('styles')
    <script>
        window.BASE_URL = '{{ url('/') }}';
        window.CSRF_TOKEN = '{{ csrf_token() }}';
    </script>
</head>
<body>

@php
    $cart = session('cart', []);
    $navCartCount = is_array($cart) ? array_sum(array_column($cart, 'qty')) : 0;
@endphp

<!-- Two-Tier Biru Dongker Command Header -->
<header class="bvy-header-wrapper">
    <div class="bvy-header-main">
        <div class="container-fluid app-fluid-container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <!-- Brand -->
                <a class="bvy-brand" href="{{ route('home') }}">
                    <span class="bvy-brand-mark">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </span>
                    <span>
                        <span class="brand-title d-block">Books<span>Friz</span></span>
                        <span class="brand-tagline">Kurasi Literasi Modern</span>
                    </span>
                </a>

                <!-- Integrated Navbar Search (Desktop) -->
                <form method="GET" action="{{ route('home') }}#katalog" class="bvy-nav-search d-none d-lg-block">
                    @if(request()->filled('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <div class="bvy-nav-search-box">
                        <i class="bi bi-search search-ico"></i>
                        <input type="text" name="q" placeholder="Cari judul buku, penulis, atau penerbit..." value="{{ request('q', '') }}">
                        <button type="submit" class="bvy-nav-search-btn">Cari</button>
                    </div>
                </form>

                <!-- Right Controls -->
                <div class="d-flex align-items-center gap-2 ms-auto ms-lg-0">
                    @if(!request()->routeIs('login') && !request()->routeIs('register') && (!Auth::check() || !Auth::user()->isAdmin()))
                        <a class="btn nav-cart-btn d-inline-flex align-items-center gap-2 position-relative" href="{{ route('cart.index') }}">
                            <i class="bi bi-bag-check fs-6"></i>
                            <span class="d-none d-sm-inline">Keranjang</span>
                            <span class="position-absolute top-0 start-100 translate-middle bg-info border border-2 border-dark rounded-circle nav-cart-badge {{ $navCartCount > 0 ? '' : 'd-none' }}" style="width: 12px; height: 12px;"></span>
                        </a>
                    @endif

                    @auth
                        @if(Auth::user()->isAdmin())
                            <a class="btn btn-accent-sky btn-sm rounded-3 px-3 py-2 d-none d-md-inline-flex align-items-center gap-1" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Panel Admin
                            </a>
                        @endif

                        <div class="dropdown">
                            <a class="nav-user-pill dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle fs-6 text-info"></i>
                                <span class="d-none d-sm-inline text-truncate" style="max-width: 120px;">{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-2" aria-labelledby="userMenu">
                                <li class="dropdown-header">
                                    <span class="d-block text-muted small">Masuk Sebagai:</span>
                                    <strong class="text-dark">{{ Auth::user()->name }}</strong>
                                    <small class="d-block text-muted">{{ Auth::user()->email }}</small>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                @if(Auth::user()->isAdmin())
                                    <li class="d-md-none">
                                        <a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2 text-primary me-2"></i> Panel Admin
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                                            <i class="bi bi-person-gear text-primary me-2"></i> Edit Profil
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('orders.index') }}">
                                            <i class="bi bi-bag-check text-primary me-2"></i> Riwayat Pesanan
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('about') }}">
                                        <i class="bi bi-info-circle text-secondary me-2"></i> Tentang BooksFriz
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" id="logoutForm" class="form-confirm-logout">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger border-0 bg-transparent">
                                            <i class="bi bi-box-arrow-right me-2"></i> Keluar (Logout)
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a class="btn btn-nav-login" href="{{ route('login') }}">Masuk</a>
                        <a class="btn btn-nav-register" href="{{ route('register') }}">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Navigation Strip -->
    <nav class="bvy-subnav">
        <div class="container-fluid app-fluid-container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex flex-wrap align-items-center gap-1">
                    <a class="bvy-subnav-link {{ request()->routeIs('home') || request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-grid-1x2"></i> Katalog Buku
                    </a>
                    <a class="bvy-subnav-link {{ request()->routeIs('about*') ? 'active' : '' }}" href="{{ route('about') }}">
                        <i class="bi bi-compass"></i> Tentang Kami
                    </a>
                    <a class="bvy-subnav-link {{ request()->routeIs('contact*') ? 'active' : '' }}" href="{{ route('contact') }}">
                        <i class="bi bi-chat-square-text"></i> Hubungi Admin
                    </a>
                    @auth
                        @if(!Auth::user()->isAdmin())
                            <a class="bvy-subnav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                                <i class="bi bi-receipt"></i> Pesanan Saya
                            </a>
                        @endif
                    @endauth
                </div>

                <div class="bvy-subnav-meta d-none d-xl-flex align-items-center gap-3">
                    <span><i class="bi bi-patch-check-fill text-info me-1"></i>100% Buku Original</span>
                    <span class="opacity-50">&bull;</span>
                    <span><i class="bi bi-truck text-info me-1"></i>Gratis Ongkir Indonesia</span>
                    <span class="opacity-50">&bull;</span>
                    <span><i class="bi bi-shield-check text-info me-1"></i>Payment at Delivery</span>
                </div>
            </div>
        </div>
    </nav>
</header>

<main class="main-content py-4 py-lg-5">
    <div class="container-fluid app-fluid-container">
        <!-- Flash Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4 d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5 me-2"></i>
                <div class="flex-grow-1">{!! session('success') !!}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('danger'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-4 d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                <div class="flex-grow-1">{{ session('danger') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show shadow-sm border-0 rounded-4 d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-circle-fill fs-5 me-2"></i>
                <div class="flex-grow-1">{{ session('warning') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show shadow-sm border-0 rounded-4 d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-info-circle-fill fs-5 me-2"></i>
                <div class="flex-grow-1">{{ session('info') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<!-- Midnight Dongker Editorial Footer -->
<footer class="app-footer">
    <div class="container-fluid app-fluid-container pb-4">
        <div class="bvy-footer-cta d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3 mb-5">
            <div>
                <h5 class="text-white fw-bold mb-1">Butuh Rekomendasi Bacaan atau Cek Status Pesanan?</h5>
                <p class="small mb-0 text-white-50">Tim admin BooksFriz siap membantu pencarian edisi original dan konfirmasi pengiriman Anda.</p>
            </div>
            <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                <a href="{{ route('contact') }}" class="btn btn-accent-sky rounded-3 px-4 py-2">
                    <i class="bi bi-chat-dots-fill me-1"></i> Hubungi Admin
                </a>
                <a href="{{ route('about') }}" class="btn btn-outline-light rounded-3 px-4 py-2">
                    Tentang BooksFriz
                </a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="bvy-brand-mark" style="width:34px;height:34px;font-size:1rem;">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </span>
                    <span class="brand-title">Books<span>Friz</span></span>
                </div>
                <p class="small mb-3 text-white-50" style="line-height: 1.7;">
                    Toko buku online modern dengan kurasi koleksi original dari penerbit resmi — pemrograman, bisnis, sastra, hingga pengembangan diri.
                </p>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="mb-3">Eksplorasi</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('home') }}#katalog">Katalog Buku</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('contact') }}">Pusat Bantuan</a></li>
                    <li><a href="{{ route('cart.index') }}">Keranjang Belanja</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <h6 class="mb-3">Layanan Akun</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                    @auth
                        @if(!Auth::user()->isAdmin())
                            <li><a href="{{ route('orders.index') }}">Riwayat Pesanan</a></li>
                            <li><a href="{{ route('profile.edit') }}">Pengaturan Profil</a></li>
                        @else
                            <li><a href="{{ route('admin.dashboard') }}">Panel Administrator</a></li>
                        @endif
                        <li><a href="{{ route('contact') }}">Kirim Pesan Admin</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Masuk Akun</a></li>
                        <li><a href="{{ route('register') }}">Daftar Pelanggan Baru</a></li>
                    @endauth
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="mb-3">Kontak Toko</h6>
                <div class="d-flex flex-column gap-2 small text-white-50">
                    <div><i class="bi bi-geo-alt-fill text-info me-2"></i>Jl. Siaga No. 9, Kemayoran, Jakarta Pusat</div>
                    <div><i class="bi bi-envelope-fill text-info me-2"></i>support@booksfriz.com</div>
                    <div><i class="bi bi-whatsapp text-info me-2"></i>+62 857-8188-0279</div>
                    <div><i class="bi bi-clock text-info me-2"></i>Senin – Jumat, 08.00 – 17.00 WIB</div>
                </div>
            </div>
        </div>

        <hr style="border-color: rgba(148, 163, 184, 0.18); margin: 2.25rem 0 1.25rem;">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-white-50">
            <div>&copy; {{ date('Y') }} <strong class="text-white">BooksFriz</strong>. Semua hak cipta dilindungi.</div>
            <div class="mt-2 mt-md-0">BooksFriz Midnight Navy Edition &bull; Toko Buku Digital Terpercaya</div>
        </div>
    </div>
</footer>

<!-- Toast Container untuk Notifikasi Tambah Keranjang -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090;">
    <div id="cartToast" class="toast align-items-center text-white border-0 shadow-lg toast-cart-smooth" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex p-1">
            <div class="toast-body d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill text-info fs-5"></i>
                <div id="cartToastMsg" class="small fw-medium">Buku berhasil ditambahkan ke keranjang!</div>
            </div>
            <a href="{{ route('cart.index') }}" class="btn btn-accent-sky btn-sm align-self-center me-2 fw-bold rounded-pill px-3 py-1 text-nowrap shadow-sm">
                Lihat <i class="bi bi-arrow-right ms-1"></i>
            </a>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Bootstrap 5.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- BooksVy Main JS -->
<script src="{{ asset('assets/js/main.js') }}?v={{ time() }}"></script>
@yield('scripts')
</body>
</html>
