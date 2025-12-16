# Sistem Inventory Barang - Laravel

Sistem Inventory Barang adalah aplikasi web berbasis Laravel untuk mengelola stok produk dengan fitur-fitur lengkap seperti manajemen produk, stok masuk, stok keluar, dan laporan dashboard.

## 📋 Fitur-Fitur

### 1. Sistem User & Role
- **2 Role User**: Admin dan Gudang
- **Admin**: Akses penuh (CRUD produk, stok masuk, stok keluar)
- **Gudang**: Read-only (hanya bisa melihat data)
- Middleware pembatasan akses berdasarkan role
- Seeder untuk membuat user default

### 2. Fitur Produk
- Tambah produk (Admin)
- Edit produk (Admin)
- Hapus produk (Admin)
- Lihat daftar produk (Semua)
- Tabel: id, nama_produk, kategori, satuan, stok, harga, keterangan, created_at

### 3. Fitur Stok Masuk
- Input stok masuk (Admin only)
- Otomatis menambah stok produk
- Tracking user yang input data
- Histori lengkap dengan tanggal dan keterangan

### 4. Fitur Stok Keluar
- Input stok keluar (Admin only)
- Validasi stok tidak boleh minus
- Otomatis mengurangi stok produk
- Tracking user dan histori transaksi

### 5. Dashboard
- Total produk
- Total stok
- Stok masuk hari ini
- Stok keluar hari ini
- Produk dengan stok rendah (< 10)
- Histori transaksi terbaru

### 6. UI/UX
- Layout responsif menggunakan Bootstrap 5
- Sidebar navigasi sesuai role
- Flash messages untuk feedback
- Form validation dengan error messages
- Dark mode navbar dan sidebar

## 🚀 Setup & Installation

### Prerequisites
- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js & npm

### 1. Clone Repository
```bash
cd c:\inventory-system
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Configuration
Edit file `.env` dan sesuaikan:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run Migrations & Seeders
```bash
php artisan migrate:fresh --seed
```

Ini akan membuat:
- **Roles**: admin, gudang
- **Admin User**: 
  - Email: `admin@inventory.com`
  - Password: `password`
- **Gudang User**:
  - Email: `gudang@inventory.com`
  - Password: `password`

### 6. Build Frontend Assets
```bash
npm run build
# atau untuk development:
npm run dev
```

### 7. Start Development Server
```bash
php artisan serve
```

Akses di: `http://localhost:8000`

## 📁 Struktur File

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── ProdukController.php
│   │   ├── StokMasukController.php
│   │   └── StokKeluarController.php
│   └── Middleware/
│       └── RoleMiddleware.php
├── Models/
│   ├── Product.php
│   ├── Role.php
│   ├── StokKeluar.php
│   ├── StokMasuk.php
│   └── User.php
database/
├── migrations/
│   ├── 0001_01_02_000000_create_roles_table.php
│   ├── 0001_01_02_000001_add_role_id_to_users_table.php
│   ├── 0001_01_02_000002_create_products_table.php
│   ├── 0001_01_02_000003_create_stok_masuk_table.php
│   └── 0001_01_02_000004_create_stok_keluar_table.php
└── seeders/
    ├── DatabaseSeeder.php
    └── RoleSeeder.php
resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── dashboard.blade.php
    ├── produk/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    ├── stok-masuk/
    │   ├── index.blade.php
    │   └── create.blade.php
    └── stok-keluar/
        ├── index.blade.php
        └── create.blade.php
routes/
└── web.php
```

## 🔐 Middleware & Security

### Role Middleware
- Mendefinisikan akses berdasarkan role
- Diatur di `app/Http/Middleware/RoleMiddleware.php`
- Terdaftar di `bootstrap/app.php`

### Route Protection
```php
// Admin only routes
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::resource('stok-masuk', StokMasukController::class, ...);
    Route::resource('stok-keluar', StokKeluarController::class, ...);
});
```

## 📊 Model Relationships

### User
```php
- hasMany('stok_masuk')
- hasMany('stok_keluar')
- belongsTo('role')
```

### Product
```php
- hasMany('stok_masuk')
- hasMany('stok_keluar')
```

### StokMasuk
```php
- belongsTo('product')
- belongsTo('user')
```

### StokKeluar
```php
- belongsTo('product')
- belongsTo('user')
```

### Role
```php
- hasMany('users')
```

## ✅ Validasi Data

### Produk
- Nama produk: unik, required, max 255
- Kategori: required, string
- Satuan: required, string
- Harga: required, numeric, min 0
- Stok awal: required, integer, min 0

### Stok Masuk
- Produk: required, exists
- Jumlah: required, integer, min 1
- Tanggal: required, date

### Stok Keluar
- Produk: required, exists
- Jumlah: required, integer, min 1
- Tanggal: required, date
- **Validasi Khusus**: Stok tidak boleh minus (sistem akan cek stok tersedia)

## 🎨 Fitur UI

### Navbar
- Logo & nama aplikasi
- User dropdown menu
- Logout button

### Sidebar
- Dashboard link
- Produk link (semua user)
- Admin Menu (hanya admin):
  - Stok Masuk
  - Stok Keluar
- Active state indicator

### Main Content
- Breadcrumb & judul halaman
- Flash messages (success/error)
- Responsive table
- Form dengan validasi client & server

## 🔄 Workflow Aplikasi

### 1. Login User
```
User -> Login Form -> Auth Check -> Redirect ke Dashboard
```

### 2. Admin Menambah Produk
```
Admin -> Produk -> Tambah -> Form -> Store -> Database -> Redirect ke List
```

### 3. Admin Input Stok Masuk
```
Admin -> Stok Masuk -> Input -> Form -> Store -> Update Stok -> Redirect
```

### 4. Admin Input Stok Keluar
```
Admin -> Stok Keluar -> Input -> Validasi Stok Cukup? 
-> Store -> Update Stok -> Redirect
```

### 5. Gudang Lihat Data (Read-Only)
```
Gudang -> Produk -> View (tanpa tombol CRUD)
Gudang -> Dashboard -> View (tanpa Admin Menu)
```

## 🧪 Testing

### Test Login Admin
```
Email: admin@inventory.com
Password: password
```

### Test Login Gudang
```
Email: gudang@inventory.com
Password: password
```

### Akses Admin
Setelah login sebagai admin, Anda akan melihat:
- Menu Stok Masuk dan Stok Keluar
- Tombol CRUD di halaman Produk

### Akses Gudang
Setelah login sebagai gudang, Anda akan melihat:
- Menu Admin tersembunyi
- Tombol CRUD tidak muncul
- Hanya bisa view data (read-only)

## 🛠️ Development Commands

```bash
# Development server
php artisan serve

# Build assets
npm run dev

# Production build
npm run build

# Database
php artisan migrate
php artisan migrate:fresh --seed
php artisan db:seed

# Cache
php artisan config:cache
php artisan view:clear

# Lint & Format
php artisan pint
```

## 📝 Catatan Penting

1. **Password Default**: Gunakan password "password" saat pertama kali login
2. **Stok Negatif**: Sistem akan mencegah stok keluar jika stok tidak cukup
3. **Role Middleware**: Akses routes dilindungi dengan middleware `role:admin`
4. **Audit Trail**: Setiap transaksi stok masuk/keluar mencatat user yang melakukan
5. **Dashboard Widget**: Menampilkan statistik real-time dari database

## 🐛 Troubleshooting

### Migration Error
```bash
php artisan migrate:fresh --seed
```

### Asset Not Loading
```bash
npm run build
php artisan view:clear
```

### Database Connection Error
Pastikan MySQL running dan `.env` sudah dikonfigurasi dengan benar

### Role Middleware Not Working
Pastikan middleware sudah terdaftar di `bootstrap/app.php`

## 📚 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Bootstrap 5](https://getbootstrap.com/docs/5.0)
- [Font Awesome](https://fontawesome.com/docs)
- [Blade Templates](https://laravel.com/docs/blade)

## 👨‍💻 Author

Sistem Inventory Barang - Laravel

## 📄 License

MIT License

---

**Versi**: 1.0.0
**Tanggal Update**: 7 Desember 2025
