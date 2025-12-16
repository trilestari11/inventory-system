@extends('layouts.app')

@section('title', 'Tambah Produk - Sistem Inventory')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h1 style="color: #2d3436; font-weight: 700;">
            <i class="fas fa-plus-circle" style="color: #667eea;"></i> Tambah Produk Baru
        </h1>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="mb-0"><i class="fas fa-pencil-alt"></i> Form Input Produk</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('produk.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_produk" class="form-label" style="color: #2d3436; font-weight: 600;">
                            Nama Produk <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('nama_produk') is-invalid @enderror" 
                               id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}" 
                               placeholder="Masukkan nama produk" required style="border-radius: 8px;">
                        @error('nama_produk')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label" style="color: #2d3436; font-weight: 600;">
                            Kategori <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('kategori') is-invalid @enderror" 
                               id="kategori" name="kategori" value="{{ old('kategori') }}" 
                               placeholder="Misal: Elektronik, Pakaian, Makanan" required style="border-radius: 8px;">
                        @error('kategori')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="satuan" class="form-label" style="color: #2d3436; font-weight: 600;">
                            Satuan <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('satuan') is-invalid @enderror" 
                               id="satuan" name="satuan" value="{{ old('satuan', 'pcs') }}" 
                               placeholder="Misal: pcs, kg, liter, box" required style="border-radius: 8px;">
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
                                           id="harga" name="harga" value="{{ old('harga') }}" 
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
                                    Stok Awal <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control @error('stok') is-invalid @enderror" 
                                       id="stok" name="stok" value="{{ old('stok', 0) }}" 
                                       required min="0" style="border-radius: 8px;">
                                @error('stok')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label" style="color: #2d3436; font-weight: 600;">
                            Keterangan
                        </label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan" name="keterangan" rows="4" 
                                  placeholder="Informasi tambahan tentang produk..." style="border-radius: 8px;">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Simpan Produk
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
                    <i class="fas fa-lightbulb" style="color: #667eea;"></i> Tips Input
                </h5>
                <ul style="color: #636e72; font-size: 0.9rem;">
                    <li class="mb-2"><strong>Nama Produk:</strong> Berikan nama yang jelas dan unik</li>
                    <li class="mb-2"><strong>Kategori:</strong> Gunakan kategori yang konsisten</li>
                    <li class="mb-2"><strong>Satuan:</strong> Pilih satuan sesuai dengan produk</li>
                    <li class="mb-2"><strong>Harga:</strong> Masukkan harga dalam rupiah</li>
                    <li class="mb-2"><strong>Stok:</strong> Jumlah stok saat pertama kali ditambahkan</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection
