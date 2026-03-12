@extends('layouts.app')

@section('content')

<style>
    :root {
        --sage-main: #9daf91;
        --sage-dark: #7d8d73;
        --sage-soft: #e4ebe0;
        --bg-creme: #fcfaf7;
    }

    .card-aesthetic {
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid var(--sage-soft);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
    }

    .form-label-sage {
        color: var(--sage-dark);
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control-sage {
        border-radius: 12px;
        border: 1px solid var(--sage-soft);
        padding: 0.75rem 1rem;
        background-color: var(--bg-creme);
        transition: all 0.3s;
    }

    .form-control-sage:focus {
        border-color: var(--sage-main);
        box-shadow: 0 0 0 4px rgba(157, 175, 145, 0.1);
        background-color: #fff;
    }

    .img-current {
        border: 4px solid white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        object-fit: cover;
    }

    .btn-sage-update {
        background-color: var(--sage-main);
        color: white;
        border: none;
        padding: 0.8rem 2rem;
        border-radius: 12px;
        font-weight: 700;
        transition: all 0.3s;
    }

    .btn-sage-update:hover {
        background-color: var(--sage-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(157, 175, 145, 0.3);
        color: white;
    }

    .badge-edit {
        background: #fdf2f2;
        color: #e53e3e;
        border-radius: 8px;
        font-size: 0.75rem;
    }
</style>

<div class="py-5">
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h2 class="display-6 fw-bold text-dark mb-1">Perbarui Produk</h2>
            <p class="text-muted">Modifikasi informasi produk <span class="text-sage-dark fw-bold">#{{ $produk->id }}</span></p>
            <div style="width: 50px; height: 3px; background: var(--sage-main); margin: 15px auto; border-radius: 10px;"></div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card card-aesthetic border-0">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-7">
                                <div class="mb-4">
                                    <label for="nama_produk" class="form-label form-label-sage">Nama Produk</label>
                                    <input type="text" id="nama_produk" name="nama_produk" class="form-control form-control-sage @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                                    @error('nama_produk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="deskripsi" class="form-label form-label-sage">Deskripsi Lengkap</label>
                                    <textarea id="deskripsi" name="deskripsi" class="form-control form-control-sage @error('deskripsi') is-invalid @enderror" rows="5" required>{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                                    @error('deskripsi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row mb-4">
                                    <div class="col-6">
                                        <label for="harga" class="form-label form-label-sage">Harga</label>
                                        <input type="number" id="harga" name="harga" class="form-control form-control-sage" value="{{ old('harga', $produk->harga) }}" required>
                                    </div>
                                    <div class="col-6">
                                        <label for="stok" class="form-label form-label-sage">Stok</label>
                                        <input type="number" id="stok" name="stok" class="form-control form-control-sage" value="{{ old('stok', $produk->stok) }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-5 ps-md-5 border-start border-sage-soft">
                                <div class="mb-4 text-center text-md-start">
                                    <label class="form-label form-label-sage d-block">Visual Produk</label>
                                    
                                    @if($produk->foto)
                                        <div class="mb-3">
                                            <p class="small text-muted mb-2">Foto Saat Ini:</p>
                                            <img src="{{ asset('storage/' . $produk->foto) }}" class="img-current" style="width: 100%; height: 200px; object-fit: cover;">
                                        </div>
                                    @endif

                                    <div class="mt-4">
                                        <label for="foto" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                                            <i class="bi bi-camera me-1"></i> Ganti Foto
                                        </label>
                                        <input type="file" id="foto" name="foto" class="d-none @error('foto') is-invalid @enderror" accept="image/*">
                                        <p class="text-muted mt-2" style="font-size: 0.75rem;">Abaikan jika tidak ingin mengubah foto.</p>
                                    </div>
                                </div>

                                <div id="preview" class="mb-4 d-none">
                                    <div class="p-2 bg-white rounded-4 shadow-sm">
                                        <p class="small fw-bold text-sage-main mb-2"><i class="bi bi-stars"></i> Preview Baru:</p>
                                        <img id="previewImg" src="" alt="Preview" class="img-fluid rounded-3" style="max-height: 150px; width: 100%; object-fit: cover;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-top border-sage-soft d-flex justify-content-between align-items-center">
                            <a href="{{ route('produk.index') }}" class="text-decoration-none text-muted fw-semibold">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                            </a>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-sage-update px-5">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('foto').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('previewImg').src = event.target.result;
                document.getElementById('preview').classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }
    });
</script>

@endsection