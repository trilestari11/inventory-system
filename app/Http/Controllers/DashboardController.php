<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with statistics.
     */
    public function index(): View
    {
        $totalProducts = Product::count();
        $totalStok = Product::sum('stok');
        
        $today = Carbon::today();
        $stokMasukHariIni = StokMasuk::whereDate('tanggal', $today)->sum('jumlah');
        $stokKeluarHariIni = StokKeluar::whereDate('tanggal', $today)->sum('jumlah');
        
        // Get products with low stock (less than 10)
        $lowStockProducts = Product::where('stok', '<', 10)->get();
        
        // Get recent transactions
        $recentTransactions = [];
        
        $recentMasuk = StokMasuk::with('product', 'user')
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($item) {
                $item->type = 'masuk';
                return $item;
            });
        
        $recentKeluar = StokKeluar::with('product', 'user')
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($item) {
                $item->type = 'keluar';
                return $item;
            });
        
        $recentTransactions = $recentMasuk->merge($recentKeluar)
            ->sortByDesc('created_at')
            ->take(10);

        return view('dashboard', compact(
            'totalProducts',
            'totalStok',
            'stokMasukHariIni',
            'stokKeluarHariIni',
            'lowStockProducts',
            'recentTransactions'
        ));
    }
}
