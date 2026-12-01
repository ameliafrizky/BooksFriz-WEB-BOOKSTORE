<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - BooksFriz')</title>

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
<body class="admin-shell">

@php
    $unreadCount = \App\Models\ContactMessage::whereIn('status', ['Menunggu Tanggapan', 'Menunggu Respon'])->count();
    $pendingPaymentCount = \App\Models\Order::where('payment_status', 'Sudah Dibayar (Menunggu Verifikasi)')->count();
@endphp

<!-- Biru Dongker Top Command Workspace Bar -->
<header class="admin-command-bar">
    <div class="admin-command-top">
        <div class="container-fluid app-fluid-container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <!-- Admin Brand -->
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="bvy-brand">
                        <span class="bvy-brand-mark">
                            <i class="bi bi-shield-check"></i>
                        </span>
                        <span>
                            <span class="brand-title d-block">Books<span>Friz</span></span>
                            <span class="brand-tagline">Admin Command Center</span>
                        </span>
                    </a>
                    <span class="admin-badge-tag d-none d-sm-inline-block">ADMINISTRATOR</span>
                </div>

                <!-- Right Actions -->
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin.books.create') }}" class="btn btn-accent-sky btn-sm rounded-3 px-3 py-2 d-none d-md-inline-flex align-items-center gap-1">
                        <i class="bi bi-plus-lg"></i> Tambah Buku
                    </a>
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-nav-login btn-sm d-none d-sm-inline-flex align-items-center gap-1">
                        <i class="bi bi-shop"></i> Halaman Toko
                    </a>

                    <div class="d-none d-lg-flex align-items-center gap-2 px-3 py-1 rounded-3" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.14);">
                        <span class="admin-status-dot"></span>
                        <span class="small fw-semibold text-white text-truncate" style="max-width: 140px;">{{ Auth::user()->name ?? 'Administrator' }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" id="adminLogoutForm" class="form-confirm-logout m-0">
                        @csrf
                        <button type="submit" class="admin-btn-logout">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Horizontal Navigation Strip -->
    <nav class="admin-command-nav">
        <div class="container-fluid app-fluid-container">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-1 overflow-auto pb-1 pb-md-0">
                    <a href="{{ route('admin.dashboard') }}" class="admin-nav-pill {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.books.index') }}" class="admin-nav-pill {{ request()->routeIs('admin.books.*') && !request()->routeIs('admin.books.create') ? 'active' : '' }}">
                        <i class="bi bi-journal-bookmark"></i> Data Buku
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="admin-nav-pill {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i> Kategori
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="admin-nav-pill {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="bi bi-bag-check"></i> Pesanan
                        @if(($pendingPaymentCount ?? 0) > 0)
                            <span class="badge bg-info text-dark rounded-pill px-2">{{ $pendingPaymentCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="admin-nav-pill {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> Pengguna
                    </a>
                    <a href="{{ route('admin.messages.index') }}" class="admin-nav-pill {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                        <i class="bi bi-chat-left-text"></i> Pesan Masuk
                        @if(($unreadCount ?? 0) > 0)
                            <span class="badge bg-danger rounded-pill px-2">{{ $unreadCount }}</span>
                        @endif
                    </a>
                </div>

                <div class="small text-white-50 d-none xl-flex d-xl-block flex-shrink-0">
                    <i class="bi bi-calendar3 me-1 text-info"></i> {{ date('l, d F Y') }}
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Main Content Body -->
<main class="flex-grow-1 py-4">
    <div class="container-fluid app-fluid-container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4 d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5 me-2"></i>
                <div class="flex-grow-1">{{ session('success') }}</div>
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

<!-- Bootstrap 5.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('assets/js/main.js') }}?v={{ time() }}"></script>
@yield('scripts')
@stack('scripts')
</body>
</html>
