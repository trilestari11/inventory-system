<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StokMasuk;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class StokMasukController extends Controller
{
    /**
     * Display a listing of stok masuk records.
     */
    public function index(): View
    {
        $stokMasuk = StokMasuk::with('product', 'user')->latest()->paginate(15);
        return view('stok-masuk.index', compact('stokMasuk'));
    }

    /**
     * Show the form for creating a new stok masuk record.
     */
    public function create(): View
    {
        $products = Product::all();
        return view('stok-masuk.create', compact('products'));
    }

    /**
     * Store a newly created stok masuk record in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        // Create the stok masuk record
        StokMasuk::create($validated);

        // Update the product stock
        $product = Product::find($validated['product_id']);
        $product->increment('stok', $validated['jumlah']);

        return redirect()->route('stok-masuk.index')->with('success', 'Stok masuk berhasil dicatat');
    }
}
