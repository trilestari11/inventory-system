@extends('layouts.app')

@section('title', 'Daftar Produk - Sistem Inventory')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h1 style="color: #2d3436; font-weight: 700;">
            <i class="fas fa-box" style="color: #0984e3;"></i> Daftar Produk
        </h1>
    </div>

    @if($user->isAdmin())
    <div class="col-md-4 text-end">
        <a href="{{ route('produk.create') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-plus-circle"></i> Tambah Produk
        </a>
    </div>
    @endif
</div>

<div class="card">
    <div class="card-body">
        @if($products->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th style="color: #2d3436;">Nama Produk</th>
                        <th style="color: #2d3436;">Kategori</th>
                        <th style="color: #2d3436;">Satuan</th>
                        <th style="color: #2d3436;">Stok</th>
                        <th style="color: #2d3436;">Harga</th>

                        @if($user->isAdmin())
                        <th style="width: 150px; color: #2d3436;">Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>
                            <strong style="color: #2d3436;">{{ $product->nama_produk }}</strong>
                        </td>
                        <td>
                            <span class="badge" style="background-color: #667eea;">{{ $product->kategori }}</span>
                        </td>
                        <td>{{ $product->satuan }}</td>
                        <td>
                            @if($product->stok < 10)
                                <span class="badge bg-warning text-dark" style="font-weight: 600;">{{ $product->stok }}</span>
                            @elseif($product->stok < 5)
                                <span class="badge bg-danger" style="font-weight: 600;">{{ $product->stok }}</span>
                            @else
                                <span class="badge bg-success" style="font-weight: 600;">{{ $product->stok }}</span>
                            @endif
                        </td>
                        <td>
                            <strong style="color: #00b894;">Rp {{ number_format($product->harga, 0, ',', '.') }}</strong>
                        </td>

                        @if($user->isAdmin())
                        <td>
                            <a href="{{ route('produk.edit', $product) }}" class="btn btn-sm btn-info" title="Edit Produk">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form method="POST" action="{{ route('produk.destroy', $product) }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')" title="Hapus Produk">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
        @else
        <div class="alert alert-info alert-lg" style="border-radius: 10px; padding: 30px; text-align: center;">
            <i class="fas fa-info-circle" style="font-size: 2rem; color: #0984e3; margin-bottom: 10px;"></i>
            <h5 style="color: #2d3436; margin-top: 10px;">Belum ada data produk</h5>
            @if($user->isAdmin())
            <p style="color: #636e72; margin-bottom: 10px;">Mulai tambahkan produk baru untuk memulai manajemen inventory</p>
            <a href="{{ route('produk.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Produk Pertama
            </a>
            @endif
        </div>
        @endif
    </div>
</div>

@endsection
