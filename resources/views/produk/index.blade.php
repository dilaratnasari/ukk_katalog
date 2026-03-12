@extends('layouts.app')

@section('content')

<style>
    :root {
        --sage-main: #9daf91;
        --sage-dark: #7d8d73;
        --sage-soft: #e4ebe0;
        --sage-light: #f0f4ec;
    }

    .product-card {
        background: white;
        border: 1px solid var(--sage-soft);
        border-radius: 24px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(157, 175, 145, 0.2);
        border-color: var(--sage-main);
    }

    .img-wrapper {
        position: relative;
        height: 220px;
        overflow: hidden;
        background-color: var(--sage-light);
    }

    .product-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .product-card:hover .product-img {
        transform: scale(1.1);
    }

    .price-tag {
        color: var(--sage-dark);
        font-weight: 800;
        font-size: 1.1rem;
    }

    .btn-action-edit {
        background: var(--sage-light);
        color: var(--sage-dark);
        border: none;
        border-radius: 12px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-action-edit:hover {
        background: var(--sage-main);
        color: white;
    }

    .btn-action-delete {
        background: #fff1f1;
        color: #e53e3e;
        border: none;
        border-radius: 12px;
        transition: 0.3s;
    }

    .btn-action-delete:hover {
        background: #e53e3e;
        color: white;
    }

    .btn-add-product {
        background: var(--sage-main);
        color: white;
        border: none;
        border-radius: 15px;
        padding: 10px 24px;
        font-weight: 700;
        box-shadow: 0 4px 15px rgba(157, 175, 145, 0.3);
    }

    .btn-add-product:hover {
        background: var(--sage-dark);
        color: white;
        transform: scale(1.05);
    }
</style>

<div class="py-5">
    <div class="row mb-5 align-items-end">
        <div class="col-md-8">
            <h6 class="text-uppercase fw-bold text-sage-main mb-2" style="letter-spacing: 2px; font-size: 0.8rem; color: var(--sage-main);">Our Collection</h6>
            <h2 class="display-6 fw-bold text-dark mb-0">Katalog Produk</h2>
            <p class="text-muted mt-2">Daftar inventaris saat ini: <strong>{{ $produk->count() }} Item</strong></p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="{{ route('produk.create') }}" class="btn btn-add-product">
                <i class="bi bi-plus-lg me-2"></i> Tambah Produk
            </a>
        </div>
    </div>

    @if($produk->count() > 0)
    <div class="row g-4">
        @foreach($produk as $p)
        <div class="col-lg-4 col-md-6">
            <div class="product-card h-100">
                <div class="img-wrapper">
                    @if($p->foto)
                        <img src="{{ asset('storage/'.$p->foto) }}" alt="{{ $p->nama_produk }}" class="product-img">
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <i class="bi bi-wind text-muted" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    @endif
                    
                    <div class="position-absolute top-0 end-0 m-3">
                        @if($p->stok > 0)
                            <span class="badge px-3 py-2 shadow-sm" style="background: rgba(255,255,255,0.9); color: var(--sage-dark); border-radius: 10px;">
                                <i class="bi bi-archive me-1"></i> {{ $p->stok }} Pcs
                            </span>
                        @else
                            <span class="badge bg-danger px-3 py-2 shadow-sm" style="border-radius: 10px;">Habis</span>
                        @endif
                    </div>
                </div>

                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-2">{{ $p->nama_produk }}</h5>
                    <p class="text-muted small mb-4" style="line-height: 1.6;">{{ Str::limit($p->deskripsi, 85) }}</p>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="price-tag">
                            <span class="small fw-normal text-muted" style="font-size: 0.7rem; display: block; text-transform: uppercase;">Harga Satuan</span>
                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-action-edit flex-grow-1 py-2">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </a>
                        <form action="{{ route('produk.destroy', $p->id) }}" method="POST" class="flex-grow-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-action-delete py-2 px-3" onclick="return confirm('Hapus produk ini dari katalog?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-5 card-aesthetic" style="background: var(--sage-light); border-radius: 30px; border: 2px dashed var(--sage-soft);">
        <div class="py-5">
            <i class="bi bi-box2 text-sage-main" style="font-size: 4rem; opacity: 0.5;"></i>
            <h4 class="mt-4 fw-bold text-sage-dark">Katalog Masih Kosong</h4>
            <p class="text-muted">Mulailah dengan menambahkan produk pertama Anda ke dalam sistem.</p>
            <a href="{{ route('produk.create') }}" class="btn btn-add-product mt-3">Tambah Sekarang</a>
        </div>
    </div>
    @endif
</div>

@endsection