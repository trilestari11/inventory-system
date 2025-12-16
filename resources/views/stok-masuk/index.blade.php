@extends('layouts.app')

@section('title', 'Daftar Stok Masuk - Sistem Inventory')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1><i class="fas fa-arrow-down"></i> Stok Masuk</h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('stok-masuk.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Input Stok Masuk
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($stokMasuk->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>User Input</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stokMasuk as $item)
                    <tr>
                        <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td><strong>{{ $item->product->nama_produk }}</strong></td>
                        <td><span class="badge bg-success">{{ $item->jumlah }} {{ $item->product->satuan }}</span></td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                        <td>{{ $item->user->name }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <nav aria-label="Page navigation">
            {{ $stokMasuk->links('pagination::bootstrap-5') }}
        </nav>
        @else
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Belum ada data stok masuk
        </div>
        @endif
    </div>
</div>

@endsection
