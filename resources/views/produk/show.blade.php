@extends('layouts.app')

@section('content')

<div class="container">

<div class="row">

<div class="col-md-6">

<img src="{{ asset('storage/'.$produk->foto) }}" class="img-fluid">

</div>

<div class="col-md-6">

<h2>{{ $produk->nama_produk }}</h2>

<p>{{ $produk->deskripsi }}</p>

</div>

</div>

<hr>

<h4>Komentar</h4>

<form action="{{ route('komentar.store') }}" method="POST">

@csrf

<input type="hidden" name="produk_id" value="{{ $produk->id }}">

<textarea name="komentar" class="form-control mb-2"></textarea>

<button class="btn btn-primary">Kirim Komentar</button>

</form>

</div>

@endsection