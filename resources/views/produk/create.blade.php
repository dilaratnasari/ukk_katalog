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
        font-size: 0.9rem;
        margin-left: 4px;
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

    .btn-sage-submit {
        background-color: var(--sage-main);
        color: white;
        border: none;
        padding: 0.8rem 2rem;
        border-radius: 12px;
        font-weight: 700;
        transition: all 0.3s;
    }

    .btn-sage-submit:hover {
        background-color: var(--sage-dark);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(157, 175, 145, 0.3);
        color: white;
    }

    .btn-sage-cancel {
        background-color: transparent;
        color: var(--sage-dark);
        border: 1px solid var(--sage-soft);
        padding: 0.8rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-sage-cancel:hover {
        background-color: var(--sage-soft);
        color: var(--sage-dark);
    }

    .preview-container {
        border: 2px dashed var(--sage-soft);
        border-radius: 15px;
        padding: 10px;
        display: inline-block;
        background: white;
    }
</style>

<div class="py-5">
    <div class="row mb-5 justify-content-center">
        <div class="col-lg-8 text-center">
            <span class="badge px-3 py-2 mb-3" style="background: var(--sage-soft); color: var(--sage-dark); border-radius: 50px;">
                <i class="bi bi-tag-fill me-1"></i> Inventory System
            </span>
            <h2 class="display-6 fw-bold text-dark mb-2" style="letter-spacing: -1px;">Tambah Produk Baru</h2>
            <p class="text-muted">Lengkapi detail di bawah untuk memperbarui koleksi katalog Anda.</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-aesthetic border-0">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="nama_produk" class="form-label form-label-sage">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" id="nama_produk" name="nama_produk" class="form-control form-control-sage @error('nama_produk') is-invalid @enderror" placeholder="Contoh: Kopi Arabika Gayo" value="{{ old('nama_produk') }}" required>
                            @error('nama_produk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="form-label form-label-sage">Deskripsi Produk <span class="text-danger">*</span></label>
                            <textarea id="deskripsi" name="deskripsi" class="form-control form-control-sage @error('deskripsi') is-invalid @enderror" rows="4" placeholder="Ceritakan keunggulan produk ini..." required>{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="mb-3 mb-md-0">
                                    <label for="harga" class="form-label form-label-sage">Harga (Rp) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-white text-muted">Rp</span>
                                        <input type="number" id="harga" name="harga" class="form-control form-control-sage @error('harga') is-invalid @enderror" placeholder="0" min="0" step="0.01" value="{{ old('harga') }}" required>
                                    </div>
                                    @error('harga')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    <label for="stok" class="form-label form-label-sage">Jumlah Stok <span class="text-danger">*</span></label>
                                    <input type="number" id="stok" name="stok" class="form-control form-control-sage @error('stok') is-invalid @enderror" placeholder="0" min="0" value="{{ old('stok') }}" required>
                                    @error('stok')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="foto" class="form-label form-label-sage">Unggah Foto Produk</label>
                            <input type="file" id="foto" name="foto" class="form-control form-control-sage @error('foto') is-invalid @enderror" accept="image/*">
                            <div class="form-text text-muted mt-2" style="font-size: 0.8rem;">
                                <i class="bi bi-info-circle me-1"></i> Gunakan format JPG/PNG dengan ukuran maksimal 2MB.
                            </div>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="preview" class="mb-5 d-none">
                            <label class="form-label form-label-sage">Pratinjau Gambar</label>
                            <div class="preview-container">
                                <img id="previewImg" src="" alt="Preview" style="max-width: 100%; height: 180px; border-radius: 10px; object-fit: cover;">
                            </div>
                        </div>

                        <hr class="mb-4" style="border-color: var(--sage-soft);">
                        <div class="d-flex flex-column flex-md-row gap-3">
                            <button type="submit" class="btn btn-sage-submit">
                                <i class="bi bi-cloud-arrow-up-fill me-2"></i> Simpan Produk
                            </button>
                            <a href="{{ route('produk.index') }}" class="btn btn-sage-cancel">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Image preview logic
    document.getElementById('foto').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('previewImg').src = event.target.result;
                document.getElementById('preview').classList.remove('d-none');
                document.getElementById('preview').classList.add('animate__animated', 'animate__fadeIn');
            };
            reader.readAsDataURL(file);
        }
    });
</script>

@endsection