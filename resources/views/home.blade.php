@extends('layouts.app')

@section('title', 'Katalog Toko Buku Online Modern - BooksFriz')

@section('content')

{{-- Split Bento Hero Showcase --}}
@if(!empty($banners) && count($banners) > 0)
<section class="bvy-hero-grid mb-5">
    {{-- Left Main Carousel --}}
    <div id="booksVyHeroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="5000">
        @if (count($banners) > 1)
            <div class="carousel-indicators carousel-indicators-custom">
                @foreach ($banners as $bi => $bn)
                    <button type="button" data-bs-target="#booksVyHeroCarousel" data-bs-slide-to="{{ $bi }}"
                            class="{{ $bi === 0 ? 'active' : '' }}"
                            aria-current="{{ $bi === 0 ? 'true' : 'false' }}"
                            aria-label="Slide {{ $bi + 1 }}"></button>
                @endforeach
            </div>
        @endif

        <div class="carousel-inner">
            @foreach ($banners as $bi => $bn)
            @php
                $bannerImg = !empty($bn->image) ? $bn->image : null;
                $hasValidBannerImage = $bannerImg
                    && file_exists(public_path('uploads/' . $bannerImg))
                    && !str_starts_with($bannerImg, 'book_')
                    && $bannerImg !== 'default_book.png';
            @endphp
            <div class="carousel-item {{ $bi === 0 ? 'active' : '' }}">
                <div class="carousel-slide-item {{ $bn->bg_class ?? '' }} text-white">
                    <div class="container-fluid px-0">
                        <div class="row align-items-center g-4">
                            <div class="{{ $hasValidBannerImage ? 'col-lg-7 col-md-12' : 'col-12 col-lg-10' }}">
                                @if($bn->badge_text)
                                    <span class="hero-slide-badge mb-3">
                                        <i class="bi bi-stars"></i> {{ $bn->badge_text }}
                                    </span>
                                @endif
                                <h1 class="hero-slide-title mb-3">{{ $bn->title }}</h1>
                                @if($bn->subtitle)
                                    <p class="hero-slide-subtitle mb-4">{{ $bn->subtitle }}</p>
                                @endif
                                <div class="d-flex flex-wrap gap-2">
                                    @if($bn->btn1_label)
                                        <a href="{{ $bn->btn1_url ?? $bn->link ?? '#katalog' }}" class="btn hero-banner-btn hero-banner-btn-primary">
                                            <i class="bi bi-grid-fill"></i> {{ $bn->btn1_label }}
                                        </a>
                                    @endif
                                    @if($bn->btn2_label)
                                        <a href="{{ $bn->btn2_url ?? '#katalog' }}" class="btn hero-banner-btn hero-banner-btn-secondary">
                                            <i class="bi bi-book"></i> {{ $bn->btn2_label }}
                                        </a>
                                    @endif
                                </div>
                            </div>

                            @if ($hasValidBannerImage)
                                <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                                    <div class="hero-slide-img-box">
                                        <a href="{{ $bn->btn1_url ?? $bn->link ?? '#katalog' }}" class="d-inline-block text-decoration-none" title="{{ $bn->btn1_label ?? 'Lihat Buku' }}">
                                            <img src="{{ asset('uploads/' . $bannerImg) }}" alt="{{ $bn->title }}" class="img-fluid hero-banner-photo">
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if (count($banners) > 1)
            <button class="carousel-control-prev carousel-btn-nav" type="button" data-bs-target="#booksVyHeroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Sebelumnya</span>
            </button>
            <button class="carousel-control-next carousel-btn-nav" type="button" data-bs-target="#booksVyHeroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Selanjutnya</span>
            </button>
        @endif
    </div>

    {{-- Right Bento Summary & Quick Pillars --}}
    <aside class="bvy-hero-bento">
        <div class="bvy-bento-card bvy-bento-navy flex-grow-1 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="badge rounded-pill px-3 py-1" style="background: rgba(56, 189, 248, 0.18); color: #BAE6FD;">
                        <i class="bi bi-compass me-1"></i> Keunggulan BooksFriz
                    </span>
                    <span class="small text-white-50">{{ $categories->count() }} Kategori</span>
                </div>
                <h5 class="fw-bold text-white mb-3">Belanja Buku Original Lebih Praktis &amp; Terjamin</h5>

                <div class="bvy-pillar-list">
                    <div class="bvy-pillar-tile">
                        <i class="bi bi-patch-check-fill"></i>
                        <strong>100% Asli</strong>
                        <span>Langsung penerbit resmi</span>
                    </div>
                    <div class="bvy-pillar-tile">
                        <i class="bi bi-truck"></i>
                        <strong>Gratis Ongkir</strong>
                        <span>Seluruh Indonesia</span>
                    </div>
                    <div class="bvy-pillar-tile">
                        <i class="bi bi-shield-check"></i>
                        <strong>Payment Safe</strong>
                        <span>Verifikasi instan</span>
                    </div>
                    <div class="bvy-pillar-tile">
                        <i class="bi bi-headset"></i>
                        <strong>Admin Siaga</strong>
                        <span>Bantuan responsif</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bvy-bento-card d-flex align-items-center justify-content-between gap-3">
            <div>
                <span class="d-block small text-muted fw-semibold">Butuh Rekomendasi Judul?</span>
                <strong class="text-navy">Konsultasi Langsung dengan Admin</strong>
            </div>
            <a href="{{ route('contact') }}" class="btn btn-navy btn-sm rounded-3 px-3 py-2 flex-shrink-0">
                Hubungi <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </aside>
</section>
@endif

{{-- Sidebar-Catalog Architecture --}}
<section class="bvy-catalog-layout mb-5" id="katalog">
    {{-- Left Sticky Filter Sidebar --}}
    <aside class="bvy-filter-sidebar">
        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
            <h6 class="fw-bold mb-0 text-navy"><i class="bi bi-sliders me-2"></i>Filter Katalog</h6>
            @if (!empty($search) || !empty($categoryId) || $sortBy !== 'latest')
                <a href="{{ route('home') }}#katalog" class="small text-decoration-none fw-semibold text-primary">
                    Reset
                </a>
            @endif
        </div>

        <form method="GET" action="{{ route('home') }}#katalog" class="mb-4">
            @if (!empty($categoryId))
                <input type="hidden" name="category" value="{{ $categoryId }}">
            @endif

            <div class="mb-3">
                <label class="bvy-filter-heading d-block">Pencarian</label>
                <div class="input-group input-group-sm">
                    <input type="text" name="q" class="form-control bg-light"
                           placeholder="Judul, penulis, penerbit..."
                           value="{{ $search }}">
                    <button class="btn btn-navy px-3" type="submit" title="Cari">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>

            <div>
                <label class="bvy-filter-heading d-block">Urutkan</label>
                <select name="sort" class="form-select form-select-sm bg-light" onchange="this.form.submit()">
                    <option value="latest" {{ $sortBy === 'latest' ? 'selected' : '' }}>Terbaru Ditambahkan</option>
                    <option value="price_low" {{ $sortBy === 'price_low' ? 'selected' : '' }}>Harga: Terendah ke Tertinggi</option>
                    <option value="price_high" {{ $sortBy === 'price_high' ? 'selected' : '' }}>Harga: Tertinggi ke Terendah</option>
                    <option value="title_asc" {{ $sortBy === 'title_asc' ? 'selected' : '' }}>Abjad: A ke Z</option>
                </select>
            </div>
        </form>

        <div>
            <div class="bvy-filter-heading">Kategori Buku</div>
            <div class="bvy-cat-list" id="categoryChips">
                <a href="{{ route('home', array_filter(['q' => $search ?? '', 'sort' => $sortBy !== 'latest' ? $sortBy : null])) }}#katalog"
                   class="bvy-cat-item {{ empty($categoryId ?? null) ? 'active' : '' }}">
                    <span><i class="bi bi-collection me-2"></i>Semua Koleksi</span>
                    <span class="bvy-cat-count">{{ $categories->sum('books_count') }}</span>
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('home', array_filter(['category' => $cat->id, 'q' => $search ?? '', 'sort' => $sortBy !== 'latest' ? $sortBy : null])) }}#katalog"
                       class="bvy-cat-item {{ ($categoryId ?? null) == $cat->id ? 'active' : '' }}">
                        <span class="text-truncate me-2">{{ $cat->name }}</span>
                        <span class="bvy-cat-count">{{ $cat->books_count }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </aside>

    {{-- Right Main Book Catalog --}}
    <div>
        {{-- Catalog Top Info Bar --}}
        <div class="bvy-catalog-topbar d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-4">
            <div>
                <h4 class="fw-bold mb-1 text-navy" id="catalogHeading">
                    @if (!empty($search ?? ''))
                        Hasil Pencarian: "{{ $search }}"
                    @elseif (!empty($categoryId ?? null))
                        @php $currCat = $categories->firstWhere('id', $categoryId); @endphp
                        Kategori: {{ $currCat ? $currCat->name : 'Kategori' }}
                    @else
                        Semua Koleksi Buku
                    @endif
                </h4>
                <p class="text-muted small mb-0" id="catalogCount">
                    Menampilkan {{ $books->total() > 0 ? ($books->firstItem() . ' - ' . $books->lastItem() . ' dari ' . $books->total()) : '0' }} koleksi buku di BooksFriz
                </p>
            </div>
            @if (!empty($search) || !empty($categoryId) || $sortBy !== 'latest')
                <a href="{{ route('home') }}#katalog" class="btn btn-outline-navy btn-sm rounded-pill px-3">
                    <i class="bi bi-x-circle me-1"></i> Reset Filter
                </a>
            @endif
        </div>

        <div id="noBooksFound" class="card border-0 shadow-sm rounded-4 text-center py-5 my-4 d-none w-100">
            <div class="card-body">
                <i class="bi bi-search text-muted" style="font-size: 3.5rem;"></i>
                <h5 class="fw-bold mt-3">Tidak Ada Buku dalam Kategori Ini</h5>
                <p class="text-muted small mb-3">Belum ada buku yang tersedia untuk kategori yang dipilih.</p>
                <a href="{{ route('home') }}#katalog" class="btn btn-navy rounded-pill px-4">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Tampilkan Semua Koleksi
                </a>
            </div>
        </div>

        @if (empty($books) || count($books) === 0)
            <div class="card border-0 shadow-sm rounded-4 text-center py-5 my-4 bg-white">
                <div class="card-body">
                    <i class="bi bi-search text-muted" style="font-size: 4rem;"></i>
                    <h5 class="fw-bold mt-3">Tidak Ada Buku yang Ditemukan</h5>
                    <p class="text-muted small mb-3">Coba gunakan kata kunci pencarian yang lain atau reset filter kategori.</p>
                    <a href="{{ route('home') }}" class="btn btn-navy rounded-pill px-4">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Pencarian
                    </a>
                </div>
            </div>
        @else
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-4 mb-4" id="booksGrid">
                @foreach ($books as $b)
                    @php $isBookOutOfStock = ($b->stock <= 0); @endphp
                    <div class="col book-item" id="book-{{ $b->id }}" data-category="{{ $b->category_id }}">
                        <div class="book-card h-100 {{ $isBookOutOfStock ? 'book-card-out-of-stock' : '' }}">
                            <div class="book-cover-wrapper">
                                {!! bookCoverHtml($b->cover_image, $b->title, 'card') !!}
                                <span class="book-category-badge {{ $isBookOutOfStock ? 'bg-secondary' : '' }}">
                                    {{ $b->category->name ?? 'Umum' }}
                                </span>
                                <span class="book-stock-badge">
                                    @if ($b->stock > 5)
                                        <span class="badge bg-white text-navy border shadow-sm rounded-pill px-2 py-1">
                                            <i class="bi bi-check-circle-fill text-primary me-1"></i> Stok {{ $b->stock }}
                                        </span>
                                    @elseif ($b->stock > 0)
                                        <span class="badge bg-warning text-dark rounded-pill px-2 py-1 shadow-sm">
                                            Sisa {{ $b->stock }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary text-white rounded-pill px-2 py-1 shadow-sm">
                                            Habis
                                        </span>
                                    @endif
                                </span>
                            </div>

                            <div class="book-card-body">
                                <div class="book-format-tag">
                                    {{ $b->publisher ?? 'Penerbit Resmi' }} @if($b->year) &bull; {{ $b->year }} @endif
                                </div>
                                <h6 class="book-title" title="{{ $b->title }}">
                                    <a href="{{ route('books.show', $b->id) }}" class="text-decoration-none {{ $isBookOutOfStock ? 'text-secondary' : 'text-navy' }}">
                                        {{ $b->title }}
                                    </a>
                                </h6>
                                <div class="book-author text-truncate">
                                    oleh <span class="fw-medium {{ $isBookOutOfStock ? 'text-secondary' : 'text-dark' }}">{{ $b->author }}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between pt-2 mt-auto border-top">
                                    <div class="book-price {{ $isBookOutOfStock ? 'text-muted' : 'text-navy' }}">
                                        {{ formatRupiah($b->price) }}
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('books.show', $b->id) }}"
                                           class="btn btn-sm {{ $isBookOutOfStock ? 'btn-outline-secondary' : 'btn-outline-navy' }} rounded-3 px-2"
                                           title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if ($b->stock > 0)
                                            @auth
                                                @if(Auth::user()->isAdmin())
                                                    <a href="{{ route('admin.books.edit', $b->id) }}" class="btn btn-navy btn-sm rounded-3 px-2 shadow-sm" title="Edit di Admin">
                                                        <i class="bi bi-pencil me-1"></i> Edit
                                                    </a>
                                                @else
                                                    <button type="button"
                                                            class="btn btn-navy btn-sm rounded-3 px-3 shadow-sm btn-submit-cart"
                                                            onclick="quickAddToCart({{ $b->id }}, this)"
                                                            title="Tambah ke Keranjang">
                                                        <i class="bi bi-cart-plus-fill me-1"></i> Beli
                                                    </button>
                                                @endif
                                            @else
                                                <a href="{{ route('login') }}" class="btn btn-navy btn-sm rounded-3 px-3 shadow-sm" title="Masuk untuk beli">
                                                    <i class="bi bi-cart-plus-fill me-1"></i> Beli
                                                </a>
                                            @endauth
                                        @else
                                            <button class="btn btn-secondary btn-sm rounded-3 px-2 opacity-75" disabled>
                                                Habis
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($books->hasPages())
                <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white">
                    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                        <div class="small text-muted d-flex align-items-center gap-2">
                            <span class="badge badge-navy rounded-pill px-3 py-1 fw-semibold">
                                <i class="bi bi-book me-1"></i> Hal. {{ $books->currentPage() }} / {{ $books->lastPage() }}
                            </span>
                            <span>Menampilkan <strong>{{ $books->firstItem() }} - {{ $books->lastItem() }}</strong> dari <strong>{{ $books->total() }}</strong> buku</span>
                        </div>
                        <div>{{ $books->links() }}</div>
                    </div>
                </div>
            @endif
        @endif
    </div>
</section>

{{-- Midnight Dongker Editorial Brand Band --}}
<section class="bvy-editorial-band p-4 p-lg-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-5">
            <span class="hero-slide-badge mb-3">
                <i class="bi bi-book-half"></i> Mengenal BooksFriz
            </span>
            <h3 class="fw-bold text-white mb-3">Ruang Kurasi Literasi Digital yang Modern &amp; Terpercaya</h3>
            <p class="small text-white-50 mb-4" style="line-height: 1.8;">
                BooksFriz bermitra langsung dengan penerbit resmi untuk menghadirkan buku fisik 100% original dengan sistem verifikasi <em>Payment at Delivery</em> yang aman dan pengiriman cepat ke seluruh Indonesia.
            </p>
            <a href="{{ route('about') }}" class="btn btn-accent-sky rounded-3 px-4 py-2">
                Pelajari Tentang Kami <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="col-lg-7">
            <div class="row g-3">
                @php
                    $features = [
                        ['icon' => 'bi-patch-check-fill', 'title' => 'Garansi 100% Buku Asli', 'desc' => 'Setiap judul didistribusikan langsung dari penerbit resmi tanpa barang bajakan.'],
                        ['icon' => 'bi-shield-check', 'title' => 'Transaksi Payment at Delivery', 'desc' => 'Verifikasi pembayaran instan sehingga pesanan langsung dikemas.'],
                        ['icon' => 'bi-truck', 'title' => 'Pengiriman Nasional', 'desc' => 'Gratis ongkir promo dengan pengemasan bubble wrap dan kardus pelindung.'],
                        ['icon' => 'bi-headset', 'title' => 'Layanan Admin Responsif', 'desc' => 'Tim kami siap membantu cek stok, resi, dan rekomendasi buku.'],
                    ];
                @endphp
                @foreach ($features as $f)
                    <div class="col-sm-6">
                        <div class="bvy-editorial-tile">
                            <i class="bi {{ $f['icon'] }} text-info fs-4 mb-2 d-block"></i>
                            <h6 class="fw-bold text-white mb-1">{{ $f['title'] }}</h6>
                            <small class="text-white-50">{{ $f['desc'] }}</small>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@endsection
