# 🏗️ Sistem Inventory Barang - Architecture & Flow Diagram

## System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                     WEB BROWSER                              │
│          (Admin / Gudang / Public User)                     │
└────────────────┬────────────────────────────────────────────┘
                 │ HTTP/HTTPS
                 ▼
┌─────────────────────────────────────────────────────────────┐
│                   LARAVEL APPLICATION                        │
│                                                              │
│  ┌──────────────────────────────────────────────────────┐   │
│  │ ROUTING LAYER (routes/web.php)                       │   │
│  │                                                       │   │
│  │  / → welcome page                                    │   │
│  │  /login → login                                      │   │
│  │  /dashboard → DashboardController@index              │   │
│  │  /produk/* → ProdukController (CRUD)                │   │
│  │  /stok-masuk/* → StokMasukController (admin)        │   │
│  │  /stok-keluar/* → StokKeluarController (admin)      │   │
│  └──────────────────────────────────────────────────────┘   │
│         │                                                     │
│         ▼                                                     │
│  ┌──────────────────────────────────────────────────────┐   │
│  │ MIDDLEWARE STACK                                     │   │
│  │                                                       │   │
│  │  1. Auth (Authenticate user)                         │   │
│  │  2. Verified (Email verified)                        │   │
│  │  3. RoleMiddleware (Check user role)                │   │
│  └──────────────────────────────────────────────────────┘   │
│         │                                                     │
│         ▼                                                     │
│  ┌──────────────────────────────────────────────────────┐   │
│  │ CONTROLLER LAYER                                     │   │
│  │                                                       │   │
│  │  ├─ ProdukController                                 │   │
│  │  │  ├─ index()    → Get all products                 │   │
│  │  │  ├─ create()   → Show create form                 │   │
│  │  │  ├─ store()    → Save new product                 │   │
│  │  │  ├─ edit()     → Show edit form                   │   │
│  │  │  ├─ update()   → Update product                   │   │
│  │  │  └─ destroy()  → Delete product                   │   │
│  │  │                                                    │   │
│  │  ├─ StokMasukController                              │   │
│  │  │  ├─ index()    → List stok masuk                  │   │
│  │  │  ├─ create()   → Show form                        │   │
│  │  │  └─ store()    → Save & increment stock           │   │
│  │  │                                                    │   │
│  │  ├─ StokKeluarController                             │   │
│  │  │  ├─ index()    → List stok keluar                 │   │
│  │  │  ├─ create()   → Show form                        │   │
│  │  │  └─ store()    → Validate & decrement stock       │   │
│  │  │                                                    │   │
│  │  └─ DashboardController                              │   │
│  │     └─ index()    → Show statistics                  │   │
│  │                                                       │   │
│  └──────────────────────────────────────────────────────┘   │
│         │                                                     │
│         ▼                                                     │
│  ┌──────────────────────────────────────────────────────┐   │
│  │ MODEL LAYER (Eloquent ORM)                           │   │
│  │                                                       │   │
│  │  ├─ User                                              │   │
│  │  │  ├─ belongsTo(Role)                               │   │
│  │  │  ├─ hasMany(StokMasuk)                            │   │
│  │  │  └─ hasMany(StokKeluar)                           │   │
│  │  │                                                    │   │
│  │  ├─ Role                                              │   │
│  │  │  └─ hasMany(User)                                 │   │
│  │  │                                                    │   │
│  │  ├─ Product                                           │   │
│  │  │  ├─ hasMany(StokMasuk)                            │   │
│  │  │  └─ hasMany(StokKeluar)                           │   │
│  │  │                                                    │   │
│  │  ├─ StokMasuk                                         │   │
│  │  │  ├─ belongsTo(Product)                            │   │
│  │  │  └─ belongsTo(User)                               │   │
│  │  │                                                    │   │
│  │  └─ StokKeluar                                        │   │
│  │     ├─ belongsTo(Product)                            │   │
│  │     └─ belongsTo(User)                               │   │
│  │                                                       │   │
│  └──────────────────────────────────────────────────────┘   │
│         │                                                     │
│         ▼                                                     │
│  ┌──────────────────────────────────────────────────────┐   │
│  │ VALIDATION LAYER                                     │   │
│  │                                                       │   │
│  │  ├─ Produk: nama harus unik                          │   │
│  │  ├─ Stok masuk: jumlah > 0                           │   │
│  │  ├─ Stok keluar: jumlah > 0 & stok cukup           │   │
│  │  └─ Semua field: required, proper types             │   │
│  │                                                       │   │
│  └──────────────────────────────────────────────────────┘   │
│         │                                                     │
│         ▼                                                     │
│  ┌──────────────────────────────────────────────────────┐   │
│  │ VIEW LAYER (Blade Templates)                         │   │
│  │                                                       │   │
│  │  ├─ layouts/app.blade.php                            │   │
│  │  │  ├─ Navbar (top)                                  │   │
│  │  │  ├─ Sidebar (left)                                │   │
│  │  │  │  ├─ Dashboard link                             │   │
│  │  │  │  ├─ Produk link                                │   │
│  │  │  │  └─ [Admin Menu]                               │   │
│  │  │  │     ├─ Stok Masuk link                         │   │
│  │  │  │     └─ Stok Keluar link                        │   │
│  │  │  └─ Main content (@yield)                         │   │
│  │  │                                                    │   │
│  │  ├─ dashboard.blade.php                              │   │
│  │  │  ├─ Statistics cards                              │   │
│  │  │  ├─ Low stock warning                             │   │
│  │  │  └─ Recent transactions                           │   │
│  │  │                                                    │   │
│  │  ├─ produk/                                          │   │
│  │  │  ├─ index.blade.php (list)                        │   │
│  │  │  ├─ create.blade.php (form)                       │   │
│  │  │  └─ edit.blade.php (form)                         │   │
│  │  │                                                    │   │
│  │  ├─ stok-masuk/                                      │   │
│  │  │  ├─ index.blade.php (list)                        │   │
│  │  │  └─ create.blade.php (form)                       │   │
│  │  │                                                    │   │
│  │  └─ stok-keluar/                                     │   │
│  │     ├─ index.blade.php (list)                        │   │
│  │     └─ create.blade.php (form)                       │   │
│  │                                                       │   │
│  └──────────────────────────────────────────────────────┘   │
│                                                              │
└──────────────────────┬───────────────────────────────────────┘
                       │ Query
                       ▼
      ┌─────────────────────────────────┐
      │    MYSQL DATABASE               │
      │                                 │
      │  Tables:                        │
      │  ├─ users                       │
      │  ├─ roles                       │
      │  ├─ products                    │
      │  ├─ stok_masuk                  │
      │  └─ stok_keluar                 │
      │                                 │
      └─────────────────────────────────┘
```

---

## Data Flow Diagrams

### 1. User Login Flow

```
┌─────────┐
│ Browser │
└────┬────┘
     │ POST /login
     ▼
┌──────────────┐
│ Auth Routes  │  Verify credentials
│ (Breeze)     │
└────┬─────────┘
     │ ✓ Valid
     ▼
┌──────────────┐
│ Redirect     │  
│ /dashboard   │  
└──────────────┘
```

### 2. Produk Create Flow

```
┌─────────────────────────────────────────────────┐
│ Admin clicks "Tambah Produk"                    │
└────────────────┬────────────────────────────────┘
                 │
                 ▼
        ┌────────────────────┐
        │ GET /produk/create │
        └────────┬───────────┘
                 │
                 ▼
        ┌────────────────────┐
        │ ProdukController   │
        │ create()           │
        └────────┬───────────┘
                 │
                 ▼
        ┌────────────────────┐
        │ View: create form  │
        │ Submit to POST     │
        └────────┬───────────┘
                 │
                 ▼
        ┌────────────────────┐
        │ POST /produk       │
        │ with form data     │
        └────────┬───────────┘
                 │
                 ▼
        ┌────────────────────────────┐
        │ ProdukController@store()   │
        └────────┬───────────────────┘
                 │
                 ▼
        ┌────────────────────┐
        │ Validate Input     │
        │ - nama: required,  │
        │         unique     │
        │ - harga: numeric   │
        │ - etc...           │
        └────────┬───────────┘
                 │
        ┌────────┴─────────┐
        │ ✓ Valid          │
        ▼                  ▼
    ┌───────┐         ┌──────────────────┐
    │ Store │         │ Return Errors    │
    │ to DB │         │ Redirect Back    │
    └───┬───┘         └──────────────────┘
        │
        ▼
   ┌─────────────────────┐
   │ Product saved to DB │
   └────┬────────────────┘
        │
        ▼
   ┌──────────────────────────┐
   │ Redirect with success    │
   │ /produk                  │
   └──────────────────────────┘
```

### 3. Stok Masuk Flow

```
┌──────────────────────────────┐
│ Admin: Input Stok Masuk      │
│ - Produk: Laptop (stok: 10)  │
│ - Jumlah: 5                  │
│ - Tanggal: 7/12/2025         │
└────────────┬─────────────────┘
             │
             ▼
    ┌────────────────────┐
    │ POST /stok-masuk   │
    │ Middleware: role   │
    │ Validate:          │
    │ - product exists   │
    │ - jumlah > 0       │
    └────────┬───────────┘
             │
             ▼
    ┌─────────────────────────┐
    │ Get Product (id=1)      │
    │ Current stok: 10        │
    └────────┬────────────────┘
             │
             ▼
    ┌─────────────────────────┐
    │ Create StokMasuk        │
    │ Record in DB            │
    │ user_id: auth()->id()   │
    └────────┬────────────────┘
             │
             ▼
    ┌──────────────────────────┐
    │ Product.increment        │
    │ ('stok', 5)              │
    │                          │
    │ 10 + 5 = 15             │
    └────────┬─────────────────┘
             │
             ▼
    ┌─────────────────────────────┐
    │ Database Update:            │
    │ products.stok = 15          │
    │                             │
    │ stok_masuk (new record):    │
    │ - product_id: 1            │
    │ - jumlah: 5                │
    │ - tanggal: 2025-12-07      │
    │ - user_id: 1               │
    └────────┬────────────────────┘
             │
             ▼
    ┌──────────────────────────┐
    │ Redirect /stok-masuk     │
    │ Success message!         │
    └──────────────────────────┘
```

### 4. Stok Keluar Flow (with Validation)

```
┌──────────────────────────────┐
│ Admin: Input Stok Keluar     │
│ - Produk: Laptop (stok: 15)  │
│ - Jumlah: 20                 │
│ - Tanggal: 7/12/2025         │
└────────────┬─────────────────┘
             │
             ▼
    ┌────────────────────┐
    │ POST /stok-keluar  │
    │ Middleware: role   │
    │ Validate:          │
    │ - product exists   │
    │ - jumlah > 0       │
    └────────┬───────────┘
             │
             ▼
    ┌──────────────────────┐
    │ Get Product (id=1)   │
    │ Current stok: 15     │
    └────────┬─────────────┘
             │
             ▼
    ┌──────────────────────────┐
    │ Check: stok >= jumlah?   │
    │ 15 >= 20?                │
    │ ✗ NO                     │
    └────────┬──────────────────┘
             │
             ▼
    ┌──────────────────────────────┐
    │ Error: Stok tidak cukup      │
    │ Stok tersedia: 15            │
    │                              │
    │ Redirect back dengan error   │
    └──────────────────────────────┘
```

### 5. Dashboard Statistics Flow

```
┌──────────────────────────┐
│ User access /dashboard   │
└────────────┬─────────────┘
             │
             ▼
    ┌──────────────────────────┐
    │ DashboardController      │
    │ @index()                 │
    └────────┬─────────────────┘
             │
             ▼
    ┌──────────────────────────┐
    │ Database Queries:        │
    │                          │
    │ totalProducts =          │
    │ Product::count()         │
    │                          │
    │ totalStok =              │
    │ Product::sum('stok')     │
    │                          │
    │ stokMasukHariIni =       │
    │ StokMasuk::where(        │
    │   'tanggal', today()     │
    │ )->sum('jumlah')         │
    │                          │
    │ stokKeluarHariIni =      │
    │ StokKeluar::where(       │
    │   'tanggal', today()     │
    │ )->sum('jumlah')         │
    │                          │
    │ lowStockProducts =       │
    │ Product::where(          │
    │   'stok', '<', 10        │
    │ )->get()                 │
    │                          │
    │ recentTransactions =     │
    │ Merge StokMasuk +        │
    │ StokKeluar, sort,        │
    │ take top 10              │
    └────────┬─────────────────┘
             │
             ▼
    ┌──────────────────────┐
    │ Return data to view  │
    │ view('dashboard',    │
    │   compact(stats)     │
    │ )                    │
    └────────┬─────────────┘
             │
             ▼
    ┌──────────────────────────┐
    │ Blade template renders:  │
    │                          │
    │ - Statistics Cards       │
    │ - Low Stock Warning      │
    │ - Recent Transactions    │
    │                          │
    │ Sent to Browser          │
    └──────────────────────────┘
```

---

## Role-Based Access Control Flow

```
User Request
     │
     ▼
┌──────────────────────────┐
│ Auth Middleware          │
│ Is user logged in?       │
└────┬──────────────────┬──┘
     │ ✓ Yes            │ ✗ No
     ▼                  ▼
   Continue    ┌───────────────┐
              │ Redirect       │
              │ /login         │
              └───────────────┘
     │
     ▼
┌──────────────────────────┐
│ Verified Middleware      │
│ Is email verified?       │
└────┬──────────────────┬──┘
     │ ✓ Yes            │ ✗ No
     ▼                  ▼
   Continue    ┌───────────────┐
              │ Show notice    │
              │ verify email   │
              └───────────────┘
     │
     ▼
┌──────────────────────────┐
│ RoleMiddleware           │
│ Check user role          │
└────┬──────────────────┬──┘
     │                  │
┌────▼──────────┐   ┌──▼────────────────┐
│ Is admin?      │   │ Is gudang?         │
└────┬──────────┘   └──┬────────────────┘
     │                 │
┌────▼──────────┐   ┌──▼────────────────┐
│ ✓ Allow       │   │ ✓ Allow            │
│ Access to all │   │ Access read-only   │
│ routes        │   │ routes only        │
└───────────────┘   └────────────────────┘
```

---

## Database Schema Diagram

```
┌─────────────────────┐
│      USERS          │
├─────────────────────┤
│ id (PK)             │
│ name                │
│ email (UNIQUE)      │
│ password            │
│ role_id (FK) ─────┐ │
│ timestamps          │ │
└─────────────────────┘ │
                        │
        ┌───────────────┘
        │
        ▼
┌─────────────────────┐
│      ROLES          │
├─────────────────────┤
│ id (PK)             │
│ name (UNIQUE)       │
│ description         │
│ timestamps          │
└─────────────────────┘


┌──────────────────────────┐
│      PRODUCTS            │
├──────────────────────────┤
│ id (PK)                  │
│ nama_produk (UNIQUE)     │
│ kategori                 │
│ satuan                   │
│ stok                     │
│ harga                    │
│ keterangan               │
│ timestamps               │
└────┬───────────────┬─────┘
     │               │
     │               │
     │       ┌───────┴──────────────┐
     │       │                      │
     ▼       ▼                      ▼
┌──────────────────────────┐ ┌──────────────────────────┐
│    STOK_MASUK            │ │    STOK_KELUAR           │
├──────────────────────────┤ ├──────────────────────────┤
│ id (PK)                  │ │ id (PK)                  │
│ product_id (FK) ─────┐   │ │ product_id (FK) ─────┐   │
│ jumlah               │   │ │ jumlah               │   │
│ tanggal              │   │ │ tanggal              │   │
│ keterangan           │   │ │ keterangan           │   │
│ user_id (FK) ────┐   │   │ │ user_id (FK) ────┐   │   │
│ timestamps       │   │   │ │ timestamps       │   │   │
└──────────────────┼───┼───┘ └──────────────────┼───┼───┘
                   │   │                        │   │
                   │   └────────────────────────┘   │
                   │ (one-to-many)                  │
                   │                                │
                   └────────────────┬────────────────┘
                                    │ (one-to-many)
                                    ▼
                        ┌─────────────────────┐
                        │      USERS          │
                        │ (references user    │
                        │  who made the       │
                        │  transaction)       │
                        └─────────────────────┘
```

---

## Request Lifecycle

```
1. Request Browser
   │
   ├─ GET /produk
   │ POST /produk
   │ PUT /produk/{id}
   │ DELETE /produk/{id}
   │ etc...
   │
   ▼
2. Route Matching (routes/web.php)
   │
   ├─ Find matching route
   ├─ Extract parameters
   │
   ▼
3. Middleware Processing
   │
   ├─ Auth: Check user logged in
   ├─ Verified: Check email verified
   ├─ RoleMiddleware: Check user role
   │
   ▼
4. Controller Execution
   │
   ├─ Call appropriate method
   ├─ Input validation
   ├─ Database operations
   │
   ▼
5. Response Generation
   │
   ├─ View rendering (Blade)
   ├─ Flash messages
   │
   ▼
6. Send to Browser
   │
   └─ HTML/JSON response
```

---

## Summary

Sistem Inventory Barang menggunakan arsitektur **MVC (Model-View-Controller)** yang solid dengan:

- ✅ **Models**: Eloquent ORM dengan relationships
- ✅ **Views**: Blade templates dengan Bootstrap 5
- ✅ **Controllers**: Business logic dengan validation
- ✅ **Middleware**: Authentication & role-based access
- ✅ **Database**: MySQL dengan proper schema
- ✅ **Security**: CSRF, validation, hashing

---

Untuk dokumentasi lebih lanjut, lihat file-file dokumentasi yang tersedia!
