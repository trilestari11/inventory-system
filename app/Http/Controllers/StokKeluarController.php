<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StokKeluar;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class StokKeluarController extends Controller
{
    /**
     * Display a listing of stok keluar records.
     */
    public function index(): View
    {
        $stokKeluar = StokKeluar::with('product', 'user')->latest()->paginate(15);
        return view('stok-keluar.index', compact('stokKeluar'));
    }

    /**
     * Show the form for creating a new stok keluar record.
     */
    public function create(): View
    {
        $products = Product::all();
        return view('stok-keluar.create', compact('products'));
    }

    /**
     * Store a newly created stok keluar record in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        // Check if stock is sufficient
        $product = Product::find($validated['product_id']);
        if ($product->stok < $validated['jumlah']) {
            return redirect()->back()->withErrors(['jumlah' => 'Stok tidak cukup. Stok tersedia: ' . $product->stok]);
        }

        $validated['user_id'] = auth()->id();

        // Create the stok keluar record
        StokKeluar::create($validated);

        // Update the product stock
        $product->decrement('stok', $validated['jumlah']);

        return redirect()->route('stok-keluar.index')->with('success', 'Stok keluar berhasil dicatat');
    }
}
