# 👨‍💻 Developer Guide - Sistem Inventory Barang

## Overview

Panduan lengkap untuk developer yang ingin memahami, memodifikasi, atau mengembangkan sistem inventory barang ini.

---

## 🏗️ Project Architecture

### MVC Pattern
```
Request
  ↓
Route (routes/web.php)
  ↓
Middleware (RoleMiddleware, auth)
  ↓
Controller (ProdukController, etc.)
  ↓
Model (Product, StokMasuk, etc.)
  ↓
Database (MySQL)
  ↓
View (Blade templates)
  ↓
Response
```

### Folder Structure
```
app/
├── Http/
│   ├── Controllers/      # Business logic
│   ├── Middleware/       # Request filtering
│   └── Requests/         # Form requests (optional)
├── Models/               # Database models
└── Providers/            # Service providers

database/
├── migrations/           # Database schema
└── seeders/             # Data seeding

resources/
└── views/               # Blade templates

routes/
└── web.php              # Route definitions
```

---

## 🔧 Key Components Explanation

### 1. Models & Relationships

#### Product Model
```php
class Product extends Model
{
    protected $fillable = [
        'nama_produk', 'kategori', 'satuan', 'stok', 'harga', 'keterangan'
    ];

    // Get stok masuk records
    public function stokMasuk(): HasMany {
        return $this->hasMany(StokMasuk::class, 'product_id');
    }

    // Get stok keluar records
    public function stokKeluar(): HasMany {
        return $this->hasMany(StokKeluar::class, 'product_id');
    }
}
```

#### StokMasuk Model
```php
class StokMasuk extends Model
{
    protected $table = 'stok_masuk';
    protected $fillable = ['product_id', 'jumlah', 'tanggal', 'keterangan', 'user_id'];
    protected $casts = ['tanggal' => 'date'];

    public function product(): BelongsTo {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
```

### 2. Controllers

#### Flow: Create Produk
```php
public function store(Request $request): RedirectResponse
{
    // 1. Validate input
    $validated = $request->validate([
        'nama_produk' => 'required|unique:products',
        'kategori' => 'required|string|max:255',
        'satuan' => 'required|string|max:100',
        'harga' => 'required|numeric|min:0',
        'stok' => 'required|integer|min:0',
        'keterangan' => 'nullable|string',
    ]);

    // 2. Create record
    Product::create($validated);

    // 3. Redirect with message
    return redirect()->route('produk.index')
        ->with('success', 'Produk berhasil ditambahkan');
}
```

#### Flow: Input Stok Keluar
```php
public function store(Request $request): RedirectResponse
{
    // 1. Validate basic input
    $validated = $request->validate([
        'product_id' => 'required|exists:products,id',
        'jumlah' => 'required|integer|min:1',
        'tanggal' => 'required|date',
        'keterangan' => 'nullable|string',
    ]);

    // 2. Get product & check stock
    $product = Product::find($validated['product_id']);
    if ($product->stok < $validated['jumlah']) {
        return redirect()->back()
            ->withErrors(['jumlah' => 'Stok tidak cukup']);
    }

    // 3. Add user_id
    $validated['user_id'] = auth()->id();

    // 4. Create stok keluar record
    StokKeluar::create($validated);

    // 5. Update product stock
    $product->decrement('stok', $validated['jumlah']);

    // 6. Redirect with success
    return redirect()->route('stok-keluar.index')
        ->with('success', 'Stok keluar berhasil dicatat');
}
```

### 3. Middleware

#### RoleMiddleware
```php
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user()) {
            return redirect('login');
        }

        foreach ($roles as $role) {
            if ($request->user()->role && $request->user()->role->name === $role) {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized access');
    }
}
```

**Penggunaan:**
```php
Route::middleware('role:admin')->group(function () {
    // Hanya admin yang bisa akses
});

Route::middleware('role:admin,supervisor')->group(function () {
    // Admin dan supervisor bisa akses
});
```

### 4. Routes & Protection

#### Current Routes
```php
// Public
GET /                    # Welcome
GET /login              # Login form
POST /login             # Process login

// Protected by auth & verified
GET /dashboard          # Dashboard
GET /produk             # List produk
GET /produk/create      # Create form
POST /produk            # Store
GET /produk/{id}/edit   # Edit form
PUT /produk/{id}        # Update
DELETE /produk/{id}     # Delete

// Protected by auth, verified & role:admin
GET /stok-masuk                 # List
GET /stok-masuk/create          # Create form
POST /stok-masuk                # Store

GET /stok-keluar                # List
GET /stok-keluar/create         # Create form
POST /stok-keluar               # Store
```

---

## 📝 How to Add New Features

### Example: Add Edit Stok Masuk

#### 1. Create Migration
```php
// Tidak diperlukan, table sudah ada
```

#### 2. Update Controller
```php
// app/Http/Controllers/StokMasukController.php

public function edit(StokMasuk $stokMasuk): View
{
    return view('stok-masuk.edit', compact('stokMasuk'));
}

public function update(Request $request, StokMasuk $stokMasuk): RedirectResponse
{
    $validated = $request->validate([
        'jumlah' => 'required|integer|min:1',
        'keterangan' => 'nullable|string',
    ]);

    // Update stok diff
    $diff = $validated['jumlah'] - $stokMasuk->jumlah;
    $stokMasuk->product->increment('stok', $diff);

    $stokMasuk->update($validated);

    return redirect()->route('stok-masuk.index')
        ->with('success', 'Stok masuk berhasil diperbarui');
}
```

#### 3. Update Routes
```php
// routes/web.php
Route::middleware('role:admin')->group(function () {
    Route::resource('stok-masuk', StokMasukController::class);
    // Now edit & update will be available
});
```

#### 4. Create View
```blade
<!-- resources/views/stok-masuk/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Edit Stok Masuk')

@section('content')
<form action="{{ route('stok-masuk.update', $stokMasuk) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="mb-3">
        <label class="form-label">Produk</label>
        <input class="form-control" value="{{ $stokMasuk->product->nama_produk }}" disabled>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Jumlah Baru</label>
        <input type="number" name="jumlah" class="form-control" 
               value="{{ $stokMasuk->jumlah }}" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <textarea name="keterangan" class="form-control">{{ $stokMasuk->keterangan }}</textarea>
    </div>
    
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('stok-masuk.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
```

---

## 🧪 Testing

### Unit Testing

```php
// tests/Unit/ProductTest.php

namespace Tests\Unit;

use App\Models\Product;
use Tests\TestCase;

class ProductTest extends TestCase
{
    public function test_create_product()
    {
        $product = Product::create([
            'nama_produk' => 'Laptop',
            'kategori' => 'Elektronik',
            'satuan' => 'pcs',
            'stok' => 10,
            'harga' => 7500000,
        ]);

        $this->assertInstanceOf(Product::class, $product);
        $this->assertEquals('Laptop', $product->nama_produk);
    }

    public function test_product_has_stok_masuk()
    {
        $product = Product::factory()->create();
        $this->assertTrue($product->stokMasuk()->exists());
    }
}
```

### Feature Testing

```php
// tests/Feature/ProdukTest.php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Tests\TestCase;

class ProdukTest extends TestCase
{
    public function test_admin_can_create_product()
    {
        $admin = User::factory()->create([
            'role_id' => 1 // admin role
        ]);

        $response = $this->actingAs($admin)->post('/produk', [
            'nama_produk' => 'Test Laptop',
            'kategori' => 'Elektronik',
            'satuan' => 'pcs',
            'harga' => 7500000,
            'stok' => 10,
        ]);

        $response->assertRedirect('/produk');
        $this->assertDatabaseHas('products', ['nama_produk' => 'Test Laptop']);
    }

    public function test_guest_cannot_create_product()
    {
        $response = $this->post('/produk', [
            'nama_produk' => 'Test Laptop',
        ]);

        $response->assertRedirect('/login');
    }
}
```

### Run Tests
```bash
php artisan test
php artisan test tests/Unit/ProductTest.php
php artisan test tests/Feature/ProdukTest.php
```

---

## 🔒 Security Best Practices

### 1. CSRF Protection
```blade
<!-- Selalu include CSRF token di form -->
<form method="POST" action="/produk">
    @csrf
    <!-- form fields -->
</form>
```

### 2. Authorization
```php
// Gunakan middleware untuk protect routes
Route::middleware('role:admin')->post('/produk', [ProdukController::class, 'store']);

// Atau gunakan policy
$this->authorize('create', Product::class);
```

### 3. Mass Assignment Protection
```php
// Model harus punya fillable atau guarded
class Product extends Model {
    protected $fillable = ['nama_produk', 'kategori', ...];
    // Tidak termasuk protected fields seperti 'id', 'created_at'
}
```

### 4. Input Validation
```php
// Selalu validate input
$request->validate([
    'nama_produk' => 'required|string|max:255|unique:products',
    'harga' => 'required|numeric|min:0',
]);
```

### 5. SQL Injection Prevention
```php
// Gunakan Eloquent, jangan raw queries
// ✅ SAFE
User::where('email', $email)->first();

// ❌ DANGEROUS
User::whereRaw("email = '$email'")->first();
```

---

## 📊 Performance Optimization

### 1. Database Indexing
```php
// Buat index di foreign keys & frequently searched columns
Schema::create('stok_masuk', function (Blueprint $table) {
    $table->id();
    $table->foreignId('product_id')->constrained();
    $table->foreignId('user_id')->constrained();
    $table->index('product_id');
    $table->index('user_id');
    $table->index('tanggal');
});
```

### 2. Eager Loading
```php
// ❌ Lazy loading (N+1 problem)
$stokMasuk = StokMasuk::all();
foreach ($stokMasuk as $item) {
    echo $item->product->nama_produk; // Query untuk setiap item
}

// ✅ Eager loading
$stokMasuk = StokMasuk::with('product', 'user')->get();
foreach ($stokMasuk as $item) {
    echo $item->product->nama_produk; // Sudah di-load
}
```

### 3. Pagination
```php
// ✅ Gunakan pagination untuk list besar
$products = Product::paginate(15);

// View: {{ $products->links() }}
```

### 4. Caching
```php
// Cache query results
$products = Cache::remember('all_products', 3600, function () {
    return Product::all();
});

// Clear cache saat data berubah
Cache::forget('all_products');
```

---

## 🐛 Debugging Techniques

### 1. Log Messages
```php
\Log::info('User logged in', ['user_id' => $user->id]);
\Log::error('Database error', ['error' => $e->getMessage()]);

// Baca di: storage/logs/laravel.log
```

### 2. Dump & Die
```php
dd($variable); // Dump variable dan stop execution

dump($variable); // Dump variable, continue execution
```

### 3. Use Tinker
```bash
php artisan tinker

# Test queries
User::where('role_id', 1)->get();
Product::where('stok', '<', 10)->pluck('nama_produk');

# Test calculations
StokMasuk::whereDate('tanggal', today())->sum('jumlah');
```

### 4. Ray Debugger
```php
// Require ray package dulu
ray('Debug message');
ray($variable)->debugFile();
```

---

## 📚 Code Standards

### Naming Conventions
```php
// Tables: plural, snake_case
stok_masuk, stok_keluar, products, users

// Models: singular, PascalCase
Product, StokMasuk, StokKeluar, User

// Methods: camelCase
index(), create(), store(), update()

// Variables: camelCase
$totalProducts, $stokMasukHariIni

// Constants: CONSTANT_CASE
const MAX_STOCK = 1000;
```

### Code Style
```php
// Use IDE formatter
php artisan pint

// Check coding standards
php artisan pint --test
```

### Comments
```php
/**
 * Create a new product.
 *
 * @param Request $request
 * @return RedirectResponse
 */
public function store(Request $request): RedirectResponse
{
    // Validate input
    $validated = $request->validate([...]);

    // Create product
    Product::create($validated);

    return redirect()->route('produk.index');
}
```

---

## 📈 Extending the Project

### Add New Role
```php
// 1. Create role di seeder
Role::create(['name' => 'supervisor']);

// 2. Assign to user
$user->role_id = Role::where('name', 'supervisor')->first()->id;
$user->save();

// 3. Protect route
Route::middleware('role:supervisor')->group(...);
```

### Add New Feature
1. Create migration (if new table)
2. Create model & relationships
3. Create controller with CRUD methods
4. Create routes
5. Create views
6. Add tests
7. Document changes

---

## 🚀 Deployment

### Build for Production
```bash
# Build assets
npm run build

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Clear caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations
php artisan migrate --force
```

### Environment Setup
```bash
# .env
APP_ENV=production
APP_DEBUG=false
APP_LOG=stack

# Database
DB_CONNECTION=mysql
DB_DATABASE=inventory_prod

# Cache
CACHE_DRIVER=redis
SESSION_DRIVER=cookie
QUEUE_CONNECTION=database
```

---

## 💡 Tips for Developers

1. **Use Type Hints**: Always specify return types
   ```php
   public function store(Request $request): RedirectResponse
   ```

2. **Use Model Events**: For auto-operations
   ```php
   protected static function booted()
   {
       static::saving(function ($model) {
           // Auto logic
       });
   }
   ```

3. **Use Scopes**: For common queries
   ```php
   // Model
   public function scopeActive($query)
   {
       return $query->where('active', true);
   }

   // Usage
   Product::active()->get();
   ```

4. **Use Factories**: For testing
   ```php
   Product::factory()->count(100)->create();
   ```

5. **Use Seeders**: For data management
   ```php
   php artisan db:seed
   php artisan db:seed --class=ProductSeeder
   ```

---

## 🔗 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Best Practices](https://www.laravelbestpractices.com/)
- [Design Patterns](https://refactoring.guru/design-patterns)
- [REST API Design](https://restfulapi.net/)

---

Happy Coding! 💻✨
