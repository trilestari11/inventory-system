<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
 public function index()
{
    $user = auth()->user()->load('role'); // Load role biar tidak null
    $products = Product::all();

    return view('produk.index', compact('products', 'user'));
}



    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required',
            'kategori' => 'required',
            'satuan' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
        ]);

        Product::create($validated);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(Product $produk)
{
    $product = $produk;
    return view('produk.edit', compact('product'));
}

public function update(Request $request, Product $produk)
{
    $validated = $request->validate([
        'nama_produk' => 'required',
        'kategori' => 'required',
        'satuan' => 'required',
        'harga' => 'required|numeric',
        'stok' => 'required|integer',
    ]);

    $produk->update($validated);

    return redirect()->route('produk.index')
        ->with('success', 'Produk berhasil diperbarui');
}

public function destroy(Product $produk)
{
    $produk->delete();
    return redirect()->route('produk.index')
        ->with('success', 'Produk berhasil dihapus');
}

public function show(Product $produk)
{
    $product = $produk; // supaya view tetap pakai $product
    $user = auth()->user()->load('role');
    return view('produk.show', compact('product', 'user'));
}
}
