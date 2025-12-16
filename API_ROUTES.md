# API Routes Documentation

## 📍 Route Structure

### Public Routes (No Auth Required)
```
GET  /                          # Welcome page
GET  /login                     # Login form
POST /login                     # Process login
GET  /register                  # Register form
POST /register                  # Process registration
POST /forgot-password           # Forgot password
```

### Authenticated Routes

#### Dashboard
```
GET  /dashboard                 # Dashboard dengan statistik (auth, verified)
```

#### Profile
```
GET  /profile                   # Edit profile form
PATCH /profile                  # Update profile
DELETE /profile                 # Delete account
```

#### Produk (Semua User Authenticated)
```
GET    /produk                  # List semua produk
GET    /produk/create           # Form tambah produk (admin only)
POST   /produk                  # Store produk (admin only)
GET    /produk/{id}/edit        # Form edit produk (admin only)
PUT    /produk/{id}             # Update produk (admin only)
DELETE /produk/{id}             # Delete produk (admin only)
```

#### Stok Masuk (Admin Only)
```
GET    /stok-masuk              # List stok masuk (role:admin)
GET    /stok-masuk/create       # Form input stok masuk (role:admin)
POST   /stok-masuk              # Store stok masuk (role:admin)
```

#### Stok Keluar (Admin Only)
```
GET    /stok-keluar             # List stok keluar (role:admin)
GET    /stok-keluar/create      # Form input stok keluar (role:admin)
POST   /stok-keluar             # Store stok keluar (role:admin)
```

---

## 🔐 Middleware & Protection

### Middleware Stack
1. **auth**: Memastikan user sudah login
2. **verified**: Memastikan email sudah verified (jika diaktifkan)
3. **role:admin**: Memastikan user memiliki role admin
4. **role:gudang**: Memastikan user memiliki role gudang

### Contoh Penggunaan Route Middleware
```php
// Protected by auth & verified
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    
    // Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('stok-masuk', StokMasukController::class, ['except' => ['show', 'edit', 'update', 'destroy']]);
        Route::resource('stok-keluar', StokKeluarController::class, ['except' => ['show', 'edit', 'update', 'destroy']]);
    });
});
```

---

## 🎯 Controller Actions

### ProdukController
```
index()     → GET /produk          | View semua produk
create()    → GET /produk/create   | Tampil form tambah (admin)
store()     → POST /produk         | Simpan produk baru (admin)
edit()      → GET /produk/{id}     | Tampil form edit (admin)
update()    → PUT /produk/{id}     | Update produk (admin)
destroy()   → DELETE /produk/{id}  | Hapus produk (admin)
```

### DashboardController
```
index()     → GET /dashboard       | Tampil dashboard dengan stats
```

### StokMasukController
```
index()     → GET /stok-masuk                  | List stok masuk (admin)
create()    → GET /stok-masuk/create           | Form input (admin)
store()     → POST /stok-masuk                 | Simpan stok masuk (admin)
            | - Increment stok produk otomatis
```

### StokKeluarController
```
index()     → GET /stok-keluar                 | List stok keluar (admin)
create()    → GET /stok-keluar/create          | Form input (admin)
store()     → POST /stok-keluar                | Simpan stok keluar (admin)
            | - Validasi stok cukup
            | - Decrement stok produk otomatis
```

---

## 📝 Request/Response Examples

### POST /login
**Request:**
```json
{
    "email": "admin@inventory.com",
    "password": "password",
    "remember": false
}
```

**Response:**
```
Redirect to /dashboard
```

### POST /produk (Admin)
**Request:**
```json
{
    "nama_produk": "Laptop ASUS VivoBook",
    "kategori": "Elektronik",
    "satuan": "pcs",
    "harga": "7500000",
    "stok": "10",
    "keterangan": "Laptop gaming terbaik"
}
```

**Response:**
```
Redirect to /produk with success message
```

### POST /stok-masuk (Admin)
**Request:**
```json
{
    "product_id": "1",
    "jumlah": "5",
    "tanggal": "2025-12-07",
    "keterangan": "Pengiriman dari supplier ABC"
}
```

**Response:**
```
- Create StokMasuk record
- Increment Product stok by 5
- Redirect to /stok-masuk with success message
```

### POST /stok-keluar (Admin)
**Request:**
```json
{
    "product_id": "1",
    "jumlah": "3",
    "tanggal": "2025-12-07",
    "keterangan": "Penjualan ke customer"
}
```

**Validation:**
```
IF product.stok < jumlah:
    Return error: "Stok tidak cukup. Stok tersedia: {stok}"
ELSE:
    - Create StokKeluar record
    - Decrement Product stok by 3
    - Redirect to /stok-keluar with success message
```

---

## ❌ Error Handling

### 400 Bad Request
- Validasi form gagal
- Required field kosong
- Format data tidak sesuai

**Response:**
```
Redirect back dengan error messages
```

### 403 Forbidden
- User tidak memiliki role yang sesuai
- Akses route tanpa middleware yang tepat

**Response:**
```
abort(403, 'Unauthorized access')
```

### 404 Not Found
- Resource tidak ditemukan
- URL tidak sesuai

**Response:**
```
404 Page Not Found
```

### 500 Internal Server Error
- Database error
- Logic error

**Response:**
```
Log error dan tampilkan error page
```

---

## 🔄 Data Flow

### Stok Masuk Flow
```
Form Input Stok Masuk
    ↓
Validasi (product_id, jumlah, tanggal)
    ↓
Create StokMasuk Record
    ↓
Get Product berdasarkan product_id
    ↓
Product.increment('stok', jumlah)
    ↓
Redirect with success message
```

### Stok Keluar Flow
```
Form Input Stok Keluar
    ↓
Validasi (product_id, jumlah, tanggal)
    ↓
Get Product berdasarkan product_id
    ↓
Check: if product.stok < jumlah
    ├─ YES → Return error & redirect
    ├─ NO → Continue
    ↓
Create StokKeluar Record
    ↓
Product.decrement('stok', jumlah)
    ↓
Redirect with success message
```

---

## 🧪 Testing Routes

### Test sebagai Admin
```bash
# Login
curl -X POST http://localhost:8000/login \
  -d "email=admin@inventory.com&password=password"

# View produk
curl http://localhost:8000/produk

# Tambah produk
curl -X POST http://localhost:8000/produk \
  -d "nama_produk=Laptop&kategori=Elektronik&satuan=pcs&harga=7500000&stok=10"

# Input stok masuk
curl -X POST http://localhost:8000/stok-masuk \
  -d "product_id=1&jumlah=5&tanggal=2025-12-07"
```

### Test sebagai Gudang
```bash
# Login
curl -X POST http://localhost:8000/login \
  -d "email=gudang@inventory.com&password=password"

# View produk (allowed)
curl http://localhost:8000/produk

# Akses stok masuk (forbidden)
curl http://localhost:8000/stok-masuk
# Result: 403 Unauthorized access
```

---

## 📊 Response Status Codes

| Code | Meaning |
|------|---------|
| 200  | OK - Request berhasil |
| 301  | Moved Permanently - Redirect permanen |
| 302  | Found - Redirect temporary |
| 400  | Bad Request - Validasi gagal |
| 403  | Forbidden - Unauthorized |
| 404  | Not Found - Resource tidak ada |
| 500  | Internal Server Error |

---

## 🔗 Resource Links

- **Dokumentasi Laravel Routes**: https://laravel.com/docs/routing
- **Validasi Laravel**: https://laravel.com/docs/validation
- **Middleware Laravel**: https://laravel.com/docs/middleware
- **Database Queries**: https://laravel.com/docs/queries

---

Untuk informasi lebih lanjut, lihat INVENTORY_DOCS.md
