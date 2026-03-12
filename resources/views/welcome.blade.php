@extends('layouts.app')

@section('title', 'Beranda - UKK Katalog')

@section('content')
    <style>
        /* ===== HERO SECTION ===== */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 2rem;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 4rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .hero-btn {
            padding: 0.8rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s;
            border: 2px solid white;
        }

        .hero-btn-primary {
            background: white;
            color: #667eea;
        }

        .hero-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .hero-btn-secondary {
            background: transparent;
            color: white;
        }

        .hero-btn-secondary:hover {
            background: white;
            color: #667eea;
            transform: translateY(-2px);
        }

        /* ===== FEATURES SECTION ===== */
        .features-section {
            margin: 4rem 0;
        }

        .section-title {
            font-size: 2rem;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 3rem;
            font-weight: 700;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s;
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .feature-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            font-size: 1.3rem;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .feature-card p {
            color: #95a5a6;
            font-size: 0.95rem;
        }

        /* ===== PRODUCTS SHOWCASE ===== */
        .products-showcase {
            margin: 4rem 0;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }

        .product-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .product-desc {
            color: #95a5a6;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-comments {
            color: #667eea;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* ===== CTA SECTION ===== */
        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 2rem;
            border-radius: 12px;
            text-align: center;
            margin: 4rem 0;
        }

        .cta-section h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .cta-section p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hero h1 { font-size: 2rem; }
            .hero p { font-size: 1rem; }
            .section-title { font-size: 1.5rem; }
            .feature-icon { font-size: 2rem; }
        }
    </style>

    <!-- ===== HERO SECTION ===== -->
    <section class="hero">
        <h1>Selamat Datang di UKK Katalog</h1>
        <p>Temukan dan jelajahi koleksi produk terlengkap dengan mudah</p>
        <div class="hero-buttons">
            @if(Auth::check())
                <a href="{{ route('koleksi.index') }}" class="hero-btn hero-btn-primary">
                    <i class="fas fa-eye"></i> Lihat Katalog
                </a>
                <a href="{{ route('dashboard') }}" class="hero-btn hero-btn-secondary">
                    <i class="fas fa-user"></i> Dashboard Saya
                </a>
            @else
                <a href="{{ route('koleksi.index') }}" class="hero-btn hero-btn-primary">
                    <i class="fas fa-eye"></i> Lihat Katalog
                </a>
                <a href="{{ route('register') }}" class="hero-btn hero-btn-secondary">
                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                </a>
            @endif
        </div>
    </section>

    <!-- ===== FEATURES SECTION ===== -->
    <section class="features-section">
        <h2 class="section-title">Mengapa Memilih Kami?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <h3>Koleksi Lengkap</h3>
                <p>Ribuan produk berkualitas dengan berbagai kategori untuk memenuhi kebutuhan Anda.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <h3>Ulasan Produk</h3>
                <p>Baca ulasan dari pengguna lain untuk membuat keputusan pembelian yang tepat.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <h3>Aman & Terpercaya</h3>
                <p>Platform aman dengan sistem autentikasi modern untuk melindungi data Anda.</p>
            </div>
        </div>
    </section>

    <!-- ===== PRODUCTS SHOWCASE ===== -->
    <section class="products-showcase">
        <h2 class="section-title">Produk Unggulan</h2>
        @if($featuredProducts && $featuredProducts->count() > 0)
            <div class="products-grid">
                @foreach($featuredProducts as $product)
                    <div class="product-card">
                        <div class="product-image">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="product-info">
                            <h3 class="product-name">{{ $product->nama_produk }}</h3>
                            <p class="product-desc">{{ Str::limit($product->deskripsi, 80) }}</p>
                            <div class="product-footer">
                                <span class="product-comments">
                                    <i class="fas fa-comments"></i> {{ $product->komentar->count() }} Komentar
                                </span>
                                <a href="{{ route('produk.detail', $product->id) }}" class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">
                                    Lihat
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card" style="text-align: center; padding: 3rem;">
                <i class="fas fa-inbox" style="font-size: 3rem; color: #95a5a6; margin-bottom: 1rem;"></i>
                <p style="color: #95a5a6; font-size: 1.1rem;">Belum ada produk yang tersedia saat ini.</p>
            </div>
        @endif
    </section>

    <!-- ===== CTA SECTION ===== -->
    @if(!Auth::check())
        <section class="cta-section">
            <h2>Siap Memulai?</h2>
            <p>Daftar sekarang dan nikmati pengalaman berbelanja yang lebih baik</p>
            <div class="hero-buttons">
                <a href="{{ route('register') }}" class="hero-btn hero-btn-primary">
                    <i class="fas fa-sign-up-alt"></i> Buat Akun Gratis
                </a>
                <a href="{{ route('login') }}" class="hero-btn hero-btn-secondary">
                    <i class="fas fa-sign-in-alt"></i> Sudah Punya Akun? Masuk
                </a>
            </div>
        </section>
    @endif
@endsection
