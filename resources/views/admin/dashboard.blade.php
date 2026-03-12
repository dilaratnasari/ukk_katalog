@extends('layouts.app')

@section('content')
<div class="dashboard-wrapper">
    <div class="container-fluid py-4">
        <div class="row mb-5 align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="icon-shape">
                        <i class="bi bi-stars text-sage"></i>
                    </div>
                    <h1 class="h2 fw-bold text-dark mb-0">Halo, {{ auth()->user()->name }} 👋</h1>
                </div>
                <p class="text-muted ms-5 ps-2">Selamat datang kembali di pusat kendali tokomu hari ini.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="date-display shadow-sm">
                    <i class="bi bi-calendar3 me-2"></i> {{ now()->format('d F Y') }}
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <div class="sage-card h-100 p-4 border-0 shadow-sm">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Total Produk</span>
                        <div class="metric-icon bg-blue-soft"><i class="bi bi-box-seam"></i></div>
                    </div>
                    <h2 class="fw-bold mb-1">{{ $totalProduk }}</h2>
                    <span class="text-success small fw-medium"><i class="bi bi-arrow-up"></i> Item Tersedia</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="sage-card h-100 p-4 border-0 shadow-sm">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Pengguna</span>
                        <div class="metric-icon bg-green-soft"><i class="bi bi-people"></i></div>
                    </div>
                    <h2 class="fw-bold mb-1">{{ $totalUser }}</h2>
                    <span class="text-success small fw-medium"><i class="bi bi-check-circle"></i> Akun Aktif</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="sage-card h-100 p-4 border-0 shadow-sm">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Komentar</span>
                        <div class="metric-icon bg-yellow-soft"><i class="bi bi-chat-left-dots"></i></div>
                    </div>
                    <h2 class="fw-bold mb-1">{{ $totalKomentar ?? 0 }}</h2>
                    <span class="text-muted small">Feedback Pelanggan</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="sage-card h-100 p-4 border-0 shadow-sm bg-sage-gradient">
                    <div class="d-flex justify-content-between mb-3 text-white">
                        <span class="small fw-bold text-uppercase opacity-75">Status Sistem</span>
                        <div class="metric-icon bg-white-soft"><i class="bi bi-shield-check"></i></div>
                    </div>
                    <h2 class="fw-bold mb-1 text-white">Aktif</h2>
                    <span class="text-white small opacity-75">Akses Admin Terbuka</span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="sage-card p-4 border-0 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Aksi Cepat</h5>
                        <i class="bi bi-lightning-charge text-sage"></i>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ route('produk.index') }}" class="tool-btn w-100">
                                <div class="btn-content">
                                    <i class="bi bi-collection"></i>
                                    <span>Katalog Produk</span>
                                </div>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('produk.create') }}" class="tool-btn w-100 primary">
                                <div class="btn-content">
                                    <i class="bi bi-plus-lg"></i>
                                    <span>Produk Baru</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="sage-card p-4 border-0 shadow-sm">
                    <h5 class="fw-bold mb-4 text-dark">Informasi Sesi</h5>
                    <div class="session-info">
                        <div class="info-item border-bottom pb-2 mb-2">
                            <span class="text-muted small">Level Akses</span>
                            <span class="badge badge-sage">Full Administrator</span>
                        </div>
                        <div class="info-item">
                            <span class="text-muted small">Update Terakhir</span>
                            <span class="text-dark small fw-medium">{{ now()->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Global Background */
    .dashboard-wrapper {
        background-color: #fcfaf7; /* Warna krem kalem */
        min-height: 100vh;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Sage Color Palette */
    :root {
        --sage-main: #9daf91;
        --sage-dark: #829477;
        --sage-light: #f0f4ec;
        --soft-text: #555e50;
    }

    .text-sage { color: var(--sage-main); }
    
    /* Card Styling */
    .sage-card {
        background: white;
        border-radius: 24px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .sage-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(157, 175, 145, 0.15) !important;
    }

    .bg-sage-gradient {
        background: linear-gradient(135deg, #9daf91 0%, #829477 100%);
    }

    /* Icons */
    .icon-shape {
        width: 45px;
        height: 45px;
        background: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        font-size: 1.5rem;
    }

    .metric-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .bg-blue-soft { background: #eef5ff; color: #6196e4; }
    .bg-green-soft { background: #f0f9f4; color: #69b48e; }
    .bg-yellow-soft { background: #fffaf0; color: #d4a017; }
    .bg-white-soft { background: rgba(255,255,255,0.2); color: white; }

    /* Custom Elements */
    .date-display {
        background: white;
        padding: 10px 20px;
        border-radius: 50px;
        display: inline-block;
        color: var(--soft-text);
        font-weight: 600;
        font-size: 0.9rem;
    }

    .tool-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 24px;
        border-radius: 18px;
        text-decoration: none;
        color: var(--soft-text);
        border: 1px solid #eee;
        transition: all 0.2s;
    }

    .tool-btn:hover {
        background: var(--sage-light);
        border-color: var(--sage-main);
        color: var(--sage-dark);
    }

    .tool-btn.primary {
        background: var(--sage-main);
        color: white;
        border: none;
    }

    .tool-btn.primary:hover {
        background: var(--sage-dark);
    }

    .btn-content {
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 600;
    }

    .badge-sage {
        background-color: var(--sage-light);
        color: var(--sage-dark);
        border-radius: 8px;
        padding: 5px 12px;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
</style>
@endsection