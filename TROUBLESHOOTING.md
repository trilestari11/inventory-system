# 🆘 Troubleshooting Guide - Sistem Inventory Barang

## 🔧 Common Issues & Solutions

### 1. Database Connection Error

**Problem**: `SQLSTATE[HY000]: General error: 1030 Got error...`

**Solutions**:
```bash
# 1. Cek MySQL sudah running
# Windows: Buka Services dan pastikan MySQL running

# 2. Cek .env configuration
# Buka .env dan pastikan:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory
DB_USERNAME=root
DB_PASSWORD=

# 3. Create database jika belum ada
# Di MySQL console:
CREATE DATABASE inventory;

# 4. Run migrations
php artisan migrate:fresh --seed
```

---

### 2. Migrations Error: "already exists"

**Problem**: `Error: Table 'roles' already exists`

**Solutions**:
```bash
# Reset database completely
php artisan migrate:fresh --seed

# OR jika ingin refresh dan seed
php artisan migrate:refresh --seed
```

---

### 3. View Not Found Error

**Problem**: `View [produk.index] not found`

**Solutions**:
```bash
# 1. Clear all cache
php artisan view:clear
php artisan cache:clear
php artisan config:clear

# 2. Check view file exists
# Pastikan file ada di: resources/views/produk/index.blade.php

# 3. Check spelling
# Controller: return view('produk.index');
# File: resources/views/produk/index.blade.php
```

---

### 4. Middleware Not Working

**Problem**: Akses admin routes tanpa menjadi admin (tidak ada error)

**Solutions**:
```bash
# 1. Verify middleware registered di bootstrap/app.php
# Pastikan ada:
$middleware->alias([
    'role' => \App\Http\Middleware\RoleMiddleware::class,
]);

# 2. Check role_id di users table
php artisan tinker
User::first()->role; // Harus return role object

# 3. Clear route cache
php artisan route:clear
```

---

### 5. 403 Unauthorized Access

**Problem**: Mendapat error "403 Unauthorized access"

**Solutions**:
```bash
# 1. Pastikan Anda login sebagai admin
# Login ke: admin@inventory.com / password

# 2. Cek role di database
# Login dan cek: auth()->user()->role

# 3. Verify routes protected dengan middleware
# Routes stok masuk/keluar harus punya: role:admin
```

---

### 6. Assets Not Loading (CSS/JS)

**Problem**: Page terbuka tapi styling tidak ada (plain HTML)

**Solutions**:
```bash
# 1. Build assets
npm install
npm run build

# 2. Jika development, gunakan:
npm run dev
# Buka terminal baru dan keep running

# 3. Clear cache
php artisan config:clear
php artisan view:clear

# 4. Verify vite.config.js
# Check bahwa resources/css/app.css ada
# Check bahwa resources/js/app.js ada

# 5. Hard refresh browser
# Ctrl + Shift + R (Windows)
# Cmd + Shift + R (Mac)
```

---

### 7. Login Not Working

**Problem**: Credentials benar tapi login gagal

**Solutions**:
```bash
# 1. Verify user ada di database
php artisan tinker
User::where('email', 'admin@inventory.com')->first();

# 2. Check password (harus di-hash)
php artisan tinker
$user = User::first();
Hash::check('password', $user->password); // Should return true

# 3. Reset user password
php artisan tinker
$user = User::find(1);
$user->password = bcrypt('password');
$user->save();

# 4. Check .env APP_KEY tidak kosong
php artisan key:generate
```

---

### 8. Can't Add Product

**Problem**: "Duplicate entry" error saat tambah produk

**Solutions**:
```bash
# 1. Nama produk harus unik
# Jika error "Duplicate entry 'Laptop' for key 'products_nama_produk_unique'"
# Artinya sudah ada produk dengan nama yang sama

# 2. Gunakan nama lain atau hapus produk lama
# Jika mau delete:
Product::where('nama_produk', 'Laptop')->delete();

# 3. Check database
php artisan tinker
Product::all(); // Lihat semua produk
```

---

### 9. Stock Out of Stock Validation

**Problem**: Bisa jadi stok keluar meski stok tidak cukup

**Solutions**:
```bash
# 1. Verify StokKeluarController validation
# Check di app/Http/Controllers/StokKeluarController.php

# Harus ada code:
if ($product->stok < $validated['jumlah']) {
    return redirect()->back()->withErrors([...]);
}

# 2. Verify product stok updated
php artisan tinker
Product::find(1)->stok; // Check stok produk

# 3. Verify stok_keluar records
StokKeluar::where('product_id', 1)->sum('jumlah'); // Total keluar
```

---

### 10. Dashboard Statistics Wrong

**Problem**: Statistik menunjukkan 0 atau angka salah

**Solutions**:
```bash
# 1. Add test data
php artisan tinker

# Create product
$product = Product::create([
    'nama_produk' => 'Laptop',
    'kategori' => 'Elektronik',
    'satuan' => 'pcs',
    'stok' => 10,
    'harga' => 7500000,
]);

# Create stok masuk
$user = User::first();
$product->increment('stok', 5);
StokMasuk::create([
    'product_id' => $product->id,
    'jumlah' => 5,
    'tanggal' => now(),
    'user_id' => $user->id,
]);

# 2. Check query di DashboardController
# Verify calculations

# 3. Clear cache
php artisan cache:clear
```

---

### 11. Seeder Not Running

**Problem**: `php artisan db:seed` tidak buat user

**Solutions**:
```bash
# 1. Check DatabaseSeeder
# Verify ada:
$this->call(RoleSeeder::class);

# 2. Run specific seeder
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=DatabaseSeeder

# 3. Verify seeder syntax
# DatabaseSeeder.php harus valid PHP

# 4. Check for errors
php artisan tinker
Role::all(); // Harus ada 2 roles
User::all(); // Harus ada 2 users
```

---

### 12. Form Validation Not Showing

**Problem**: Validasi error tidak ditampilkan di form

**Solutions**:
```bash
# 1. Check layout template
# resources/views/layouts/app.blade.php harus punya:
@if($errors->any())
    <div class="alert alert-danger">
        ...
    </div>
@endif

# 2. Check form input
# Input harus punya class:
class="form-control @error('nama_field') is-invalid @enderror"

# 3. Check error display
# Harus ada:
@error('nama_field')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror
```

---

### 13. Can't Delete Product

**Problem**: "Foreign key constraint fails" saat hapus produk

**Solutions**:
```bash
# 1. Ada stok masuk/keluar terkait produk
# Harus delete stok history dulu:

php artisan tinker
StokMasuk::where('product_id', 1)->delete();
StokKeluar::where('product_id', 1)->delete();
Product::find(1)->delete();

# 2. Atau modify migration cascade
# Edit migration: 0001_01_02_000003_create_stok_masuk_table.php
# Ubah: ->onDelete('cascade')
```

---

### 14. Page Loading Slow

**Problem**: Dashboard/List page loading lambat

**Solutions**:
```bash
# 1. Check database indexes
# Pastikan ada index di foreign keys:
Schema::table('stok_masuk', function (Blueprint $table) {
    $table->index('product_id');
    $table->index('user_id');
});

# 2. Add pagination
// Di controller:
$products = Product::paginate(15);

# 3. Eager load relationships
// Di controller:
$stokMasuk = StokMasuk::with('product', 'user')->latest()->paginate(15);

# 4. Clear cache
php artisan cache:clear
```

---

### 15. Composer/npm Issues

**Problem**: `composer install` atau `npm install` error

**Solutions**:
```bash
# 1. Clear composer cache
composer clear-cache

# 2. Update composer
composer self-update

# 3. Remove lock file dan install fresh
rm composer.lock
composer install

# 4. For npm:
rm -r node_modules package-lock.json
npm install
```

---

## 🐛 Debug Commands

```bash
# Check all users
php artisan tinker
User::with('role')->get();

# Check all products
Product::all();

# Check stok transactions
StokMasuk::with('product', 'user')->latest()->limit(10)->get();
StokKeluar::with('product', 'user')->latest()->limit(10)->get();

# Check routes
php artisan route:list

# Check middleware
php artisan middleware:list

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Check database connection
php artisan tinker
DB::connection()->getPDO(); // Should not error
```

---

## 🔍 How to Debug

### 1. Check Laravel Logs
```bash
# Real-time log viewing
tail -f storage/logs/laravel.log

# Windows:
Get-Content storage/logs/laravel.log -Tail 50 -Wait
```

### 2. Use Tinker
```bash
php artisan tinker

# Test query
User::where('email', 'admin@inventory.com')->first();

# Test model
$user->role->name;

# Test calculation
Product::sum('stok');

# Test validation
$v = Validator::make(['email' => 'test'], ['email' => 'email']);
$v->fails();

exit; // Keluar tinker
```

### 3. Browser DevTools
- F12 untuk buka DevTools
- Console tab untuk JavaScript errors
- Network tab untuk API calls
- Application tab untuk cookies/storage

### 4. Add Debug Code
```php
// Di controller:
\Log::info('Debug message', ['data' => $variable]);

// Baca log di: storage/logs/laravel.log
```

---

## ⚡ Quick Fixes Checklist

- [ ] Database running?
- [ ] .env configured correctly?
- [ ] `php artisan migrate:fresh --seed` ran?
- [ ] Assets built? (`npm run build`)
- [ ] Route registered? (`php artisan route:list`)
- [ ] Middleware registered? (check bootstrap/app.php)
- [ ] View files exist?
- [ ] Model relationships correct?
- [ ] Validation logic correct?

---

## 📞 Get Help

1. **Check Documentation**
   - INVENTORY_DOCS.md
   - QUICK_START.md
   - API_ROUTES.md

2. **Check Laravel Docs**
   - https://laravel.com/docs

3. **Check Database**
   - Use MySQL client to verify data

4. **Enable Debug Mode**
   - Set APP_DEBUG=true in .env

5. **Check Browser Console**
   - F12 → Console tab for JS errors

---

## ✅ After Fixing

Always run after fix:
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

Good Luck! 🍀 You've got this! 💪
