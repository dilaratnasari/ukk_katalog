@extends('layouts.app')

@section('content')

<style>
    :root {
        --sage-main: #9daf91;
        --sage-dark: #7d8d73;
        --sage-soft: #e4ebe0;
        --sage-light: #f8faf7;
        --accent-warm: #d4a373;
    }

    .welcome-banner {
        background: linear-gradient(135deg, var(--sage-main) 0%, var(--sage-dark) 100%);
        border-radius: 30px;
        padding: 40px;
        color: white;
        margin-bottom: 40px;
        box-shadow: 0 15px 35px rgba(157, 175, 145, 0.25);
    }

    .stat-card {
        background: white;
        border-radius: 20px;
        border: 1px solid var(--sage-soft);
        padding: 24px;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }

    .icon-box {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 15px;
    }

    .table-aesthetic {
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid var(--sage-soft);
    }

    .table-aesthetic thead {
        background-color: var(--sage-light);
        color: var(--sage-dark);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
    }

    .btn-sage-primary {
        background-color: var(--sage-main);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 8px 20px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-sage-primary:hover {
        background-color: var(--sage-dark);
        color: white;
    }

    .account-card {
        border-radius: 24px;
        background: var(--sage-light);
        border: 1px solid var(--sage-soft);
    }
</style>

<div class="py-5">
    <div class="welcome-banner d-flex align-items-center justify-content-between flex-wrap">
        <div>
            <h1 class="fw-bold mb-2">Selamat Datang, {{ Auth::user()->name }}! ✨</h1>
            <p class="mb-0 opacity-75">Kelola produk dan konten Anda dengan mudah hari ini.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('produk.create') }}" class="btn btn-light fw-bold px-4 py-2" style="border-radius: 12px; color: var(--sage-dark);">
                <i class="bi bi-plus-lg me-2"></i> Produk Baru
            </a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="icon-box" style="background: #eef2eb; color: var(--sage-main);">
                    <i class="bi bi-box-seam"></i>
                </div>
                <p class="text-muted small mb-1 fw-bold text-uppercase">Total Produk</p>
                <h3 class="fw-bold mb-0">{{ \App\Models\Produk::count() }}</h3>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="icon-box" style="background: #fff8f0; color: var(--accent-warm);">
                    <i class="bi bi-people"></i>
                </div>
                <p class="text-muted small mb-1 fw-bold text-uppercase">Pengguna</p>
                <h3 class="fw-bold mb-0">{{ \App\Models\User::count() }}</h3>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="icon-box" style="background: #f0f7ff; color: #3182ce;">
                    <i class="bi bi-chat-left-text"></i>
                </div>
                <p class="text-muted small mb-1 fw-bold text-uppercase">Komentar</p>
                <h3 class="fw-bold mb-0">{{ \App\Models\Komentar::count() }}</h3>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="icon-box" style="background: #fdf2f2; color: #e53e3e;">
                    <i class="bi bi-shield-check"></i>
                </div>
                <p class="text-muted small mb-1 fw-bold text-uppercase">Status Akun</p>
                <h3 class="fw-bold mb-0" style="font-size: 1.4rem;">Aktif</h3>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0 text-dark">Aktivitas Terakhir</h4>
                <a href="{{ route('produk.index') }}" class="text-sage-dark text-decoration-none small fw-bold">Lihat Semua <i class="bi bi-arrow-right"></i></a>
            </div>
            
            <div class="card border-0 shadow-sm table-aesthetic">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Produk</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th class="pe-4 text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentProducts as $produk)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            @if($produk->foto)
                                                <img src="{{ asset('storage/' . $produk->foto) }}" class="rounded-3 me-3" style="width: 45px; height: 45px; object-fit: cover;">
                                            @else
                                                <div class="rounded-3 me-3 bg-light d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold text-dark">{{ $produk->nama_produk }}</div>
                                                <div class="text-muted small">{{ $produk->created_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="fw-bold">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span></td>
                                    <td>
                                        @if($produk->stok <= 0)
                                        <span class="badge bg-danger-subtle text-danger">Habis</span>
                                        @else
                                        <span class="badge bg-success-subtle text-success">{{ $produk->stok }}</span>
                                        @endif
                                    </td>
                                        @if($produk->stok > 10)
                                            <span class="badge rounded-pill bg-success-subtle text-success px-3">Tersedia</span>
                                        @elseif($produk->stok > 0)
                                            <span class="badge rounded-pill bg-warning-subtle text-warning px-3">Menipis</span>
                                        @else
                                            <span class="badge rounded-pill bg-danger-subtle text-danger px-3">Habis</span>
                                        @endif
                                    </td>
                                    <td class="pe-4 text-end">
                                        <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-light btn-sm rounded-pill px-3">Edit</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">Belum ada data produk terbaru.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <h4 class="fw-bold mb-4 text-dark">Profil & Sesi</h4>
            
            <div class="card account-card mb-4 border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="mx-auto mb-3 bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 80px; height: 80px;">
                            <i class="bi bi-person-fill text-sage-main" style="font-size: 2.5rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-1">{{ Auth::user()->name }}</h5>
                        <p class="text-muted small mb-0">{{ Auth::user()->email }}</p>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('profile.edit') }}" class="btn btn-white bg-white border-sage-soft rounded-pill fw-bold text-sage-dark btn-sm py-2">
                            <i class="bi bi-gear me-2"></i> Pengaturan Akun
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100 rounded-pill fw-bold btn-sm py-2" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-dark text-white p-2">
                <div class="card-body">
                    <h6 class="fw-bold"><i class="bi bi-lightbulb text-warning me-2"></i>Tips Cepat</h6>
                    <p class="small opacity-75 mb-0">Pastikan stok produk selalu diperbarui setiap pagi untuk menjaga kepercayaan pelanggan!</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection