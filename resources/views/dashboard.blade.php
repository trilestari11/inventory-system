@extends('layouts.app')

@section('title', 'Dashboard - Sistem Inventory')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="mb-4" style="color: #2d3436; font-weight: 700;">
            <i class="fas fa-tachometer-alt" style="color: #667eea;"></i> Dashboard Inventory
        </h1>
    </div>
</div>

<!-- Statistics Row -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card produk">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Produk</h6>
                        <h3 class="mb-0">{{ $totalProducts }}</h3>
                    </div>
                    <i class="fas fa-box" style="font-size: 2.5rem; color: #0984e3; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Stok</h6>
                        <h3 class="mb-0">{{ $totalStok }}</h3>
                    </div>
                    <i class="fas fa-cubes" style="font-size: 2.5rem; color: #667eea; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card stat-card masuk">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Stok Masuk Hari Ini</h6>
                        <h3 class="mb-0">{{ $stokMasukHariIni }}</h3>
                    </div>
                    <i class="fas fa-arrow-down" style="font-size: 2.5rem; color: #00b894; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card stat-card keluar">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Stok Keluar Hari Ini</h6>
                        <h3 class="mb-0">{{ $stokKeluarHariIni }}</h3>
                    </div>
                    <i class="fas fa-arrow-up" style="font-size: 2.5rem; color: #d63031; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Low Stock Products -->
@if($lowStockProducts->count() > 0)
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #f09433 0%, #ea1e63 100%); color: white;">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Produk Stok Rendah (< 10)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Stok Saat Ini</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockProducts as $product)
                            <tr>
                                <td><strong>{{ $product->nama_produk }}</strong></td>
                                <td>{{ $product->kategori }}</td>
                                <td><span class="badge bg-warning">{{ $product->stok }}</span></td>
                                <td>
                                    @if(auth()->user()->isAdmin())
                                    <a href="{{ route('stok-masuk.create') }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-plus"></i> Tambah Stok
                                    </a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Recent Transactions -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="mb-0"><i class="fas fa-history"></i> Transaksi Terbaru</h5>
            </div>
            <div class="card-body">
                @if($recentTransactions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tipe</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Tanggal</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTransactions as $transaction)
                            <tr>
                                <td>
                                    @if($transaction->type === 'masuk')
                                        <span class="badge bg-success">Masuk</span>
                                    @else
                                        <span class="badge bg-danger">Keluar</span>
                                    @endif
                                </td>
                                <td>{{ $transaction->product->nama_produk }}</td>
                                <td>{{ $transaction->jumlah }} {{ $transaction->product->satuan }}</td>
                                <td>{{ $transaction->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $transaction->user->name }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted mb-0">Tidak ada transaksi</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
