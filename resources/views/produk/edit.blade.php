@extends('layouts.app')

@section('title', 'Edit Produk - Sistem Inventory')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h1 style="color: #2d3436; font-weight: 700;">
            <i class="fas fa-edit" style="color: #667eea;"></i> Edit Produk
        </h1>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="mb-0"><i class="fas fa-pencil-alt"></i> Form Edit Produk</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('produk.update', ['produk' => $product->id]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama_produk" class="form-label" style="color: #2d3436; font-weight: 600;">
                            Nama Produk <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('nama_produk') is-invalid @enderror" 
                               id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}" 
                               required style="border-radius: 8px;">
                        @error('nama_produk')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label" style="color: #2d3436; font-weight: 600;">
                            Kategori <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('kategori') is-invalid @enderror" 
                               id="kategori" name="kategori" value="{{ old('kategori', $product->kategori) }}" 
                               required style="border-radius: 8px;">
                        @error('kategori')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="satuan" class="form-label" style="color: #2d3436; font-weight: 600;">
                            Satuan <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('satuan') is-invalid @enderror" 
                               id="satuan" name="satuan" value="{{ old('satuan', $product->satuan) }}" 
                               required style="border-radius: 8px;">
                        @error('satuan')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="harga" class="form-label" style="color: #2d3436; font-weight: 600;">
                                    Harga <span class="text-danger">*</span>
                                </label>
                                <div class="input-group" style="border-radius: 8px;">
                                    <span class="input-group-text" style="background-color: #f8f9fa; border-radius: 8px 0 0 8px;">Rp</span>
                                    <input type="number" class="form-control @error('harga') is-invalid @enderror" 
                                           id="harga" name="harga" value="{{ old('harga', $product->harga) }}" 
                                           required step="0.01" min="0" style="border-radius: 0 8px 8px 0;">
                                </div>
                                @error('harga')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="stok" class="form-label" style="color: #2d3436; font-weight: 600;">
                                    Stok Saat Ini
                                </label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="stok" value="{{ $product->stok }}" disabled style="border-radius: 8px;">
                                    <span class="input-group-text" style="border-radius: 0 8px 8px 0; background-color: #e8f5e9; color: #00b894; font-weight: 600;">
                                        Tidak dapat diubah
                                    </span>
                                </div>
                                <small class="text-muted d-block mt-2">Gunakan <strong>Stok Masuk/Keluar</strong> untuk mengubah stok</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label" style="color: #2d3436; font-weight: 600;">
                            Keterangan
                        </label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan" name="keterangan" rows="4" style="border-radius: 8px;">{{ old('keterangan', $product->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);">
            <div class="card-body">
                <h5 class="mb-3" style="color: #2d3436; font-weight: 700;">
                    <i class="fas fa-info-circle" style="color: #667eea;"></i> Informasi Produk
                </h5>
                <div style="color: #636e72; font-size: 0.9rem;">
                    <p class="mb-2">
                        <strong>ID Produk:</strong><br>
                        <span class="badge bg-secondary">#{{ $product->id }}</span>
                    </p>
                    <p class="mb-2">
                        <strong>Dibuat:</strong><br>
                        {{ $product->created_at->format('d/m/Y H:i') }}
                    </p>
                    <p class="mb-2">
                        <strong>Diubah:</strong><br>
                        {{ $product->updated_at->format('d/m/Y H:i') }}
                    </p>
                    <hr>
                    <div class="alert alert-info" style="border-radius: 8px; font-size: 0.85rem;">
                        <i class="fas fa-lightbulb"></i> <strong>Catatan:</strong> Stok tidak dapat diubah langsung di halaman ini. Gunakan menu <strong>Stok Masuk</strong> untuk menambah atau <strong>Stok Keluar</strong> untuk mengurangi stok.
                    </div>

                    @if(optional(auth()->user()->role)->name === 'admin')
                        <form action="{{ route('produk.destroy', ['produk' => $product->id]) }}" method="POST" onsubmit="return confirm('Hapus produk ini? Aksi tidak dapat dibatalkan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100 mt-3">
                                <i class="fas fa-trash"></i> Hapus Produk
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
