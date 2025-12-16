@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">{{ $product->nama_produk }}</h3>
                    <p class="text-muted">Kategori: {{ $product->kategori }} &middot; Satuan: {{ $product->satuan }}</p>

                    <dl class="row">
                        <dt class="col-sm-3">Stok</dt>
                        <dd class="col-sm-9">{{ $product->stok }}</dd>

                        <dt class="col-sm-3">Harga</dt>
                        <dd class="col-sm-9">Rp {{ number_format($product->harga, 0, ',', '.') }}</dd>

                        <dt class="col-sm-3">Keterangan</dt>
                        <dd class="col-sm-9">{{ $product->keterangan ?? '-' }}</dd>
                    </dl>

                    <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    @if(optional($user->role)->name === 'admin')
                        <a href="{{ route('produk.edit', $product) }}" class="btn btn-primary">Edit</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
