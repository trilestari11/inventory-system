<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'nama_produk',
        'kategori',
        'satuan',
        'stok',
        'harga',
        'keterangan',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    /**
     * Get the stok masuk records for this product.
     */
    public function stokMasuk(): HasMany
    {
        return $this->hasMany(StokMasuk::class, 'product_id');
    }

    /**
     * Get the stok keluar records for this product.
     */
    public function stokKeluar(): HasMany
    {
        return $this->hasMany(StokKeluar::class, 'product_id');
    }
}
