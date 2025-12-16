# Quick Start Guide - Sistem Inventory Barang

## 🚀 Memulai Dengan Cepat

### Step 1: Setup Database
```bash
# Buat database MySQL bernama 'inventory'
# Edit .env dengan kredensial database Anda
```

### Step 2: Jalankan Migrations & Seeders
```bash
php artisan migrate:fresh --seed
```

Otomatis membuat:
- Tabel: roles, users, products, stok_masuk, stok_keluar
- 2 User Demo:
  - **Admin**: admin@inventory.com / password
  - **Gudang**: gudang@inventory.com / password

### Step 3: Jalankan Development Server
```bash
php artisan serve
```

Akses: http://localhost:8000

### Step 4: Login & Testing

#### Login sebagai Admin
- Email: `admin@inventory.com`
- Password: `password`
- Akses penuh: Dashboard, Produk (CRUD), Stok Masuk, Stok Keluar

#### Login sebagai Gudang
- Email: `gudang@inventory.com`
- Password: `password`
- Akses terbatas: Dashboard (limited), Produk (view only)

---

## 📋 Demo Workflow

### 1. Admin Menambah Produk
1. Login sebagai admin
2. Klik menu "Produk"
3. Klik tombol "Tambah Produk"
4. Isi form:
   - Nama Produk: "Laptop ASUS VivoBook"
   - Kategori: "Elektronik"
   - Satuan: "pcs"
   - Harga: "7500000"
   - Stok Awal: "10"
5. Klik "Simpan"

### 2. Admin Input Stok Masuk
1. Dari Dashboard, lihat "Stok Masuk Hari Ini"
2. Klik menu "Stok Masuk"
3. Klik tombol "Input Stok Masuk"
4. Isi form:
   - Produk: "Laptop ASUS VivoBook"
   - Jumlah Masuk: "5"
   - Tanggal: [pilih tanggal]
   - Keterangan: "Pengiriman dari supplier ABC"
5. Klik "Simpan Stok Masuk"
6. Stok otomatis bertambah menjadi 15

### 3. Admin Input Stok Keluar
1. Klik menu "Stok Keluar"
2. Klik tombol "Input Stok Keluar"
3. Isi form:
   - Produk: "Laptop ASUS VivoBook"
   - Jumlah Keluar: "3"
   - Tanggal: [pilih tanggal]
   - Keterangan: "Penjualan ke customer"
4. Klik "Simpan Stok Keluar"
5. Stok otomatis berkurang menjadi 12

### 4. Gudang Lihat Laporan
1. Login sebagai gudang@inventory.com
2. Lihat Dashboard (statistik hanya read-only)
3. Klik menu "Produk" (tidak ada tombol CRUD)
4. Lihat daftar produk dengan stok saat ini

### 5. Cek Dashboard
- Kembali ke admin dashboard
- Lihat update:
  - Total Produk: 1
  - Total Stok: 12
  - Stok Masuk Hari Ini: 5
  - Stok Keluar Hari Ini: 3
  - Transaksi Terbaru: Menampilkan 2 transaksi

---

## 🎯 Menu & Fitur

### Untuk Admin
```
Dashboard
├── Statistik real-time
├── Produk dengan stok rendah
└── Histori transaksi

Produk
├── Lihat semua produk
├── Tambah produk ✓
├── Edit produk ✓
└── Hapus produk ✓

Stok Masuk
├── Lihat histori stok masuk
└── Input stok masuk baru ✓

Stok Keluar
├── Lihat histori stok keluar
└── Input stok keluar baru ✓

Profile
└── Edit profile & password
```

### Untuk Gudang
```
Dashboard
├── Statistik (read-only)
└── Histori transaksi (read-only)

Produk
├── Lihat semua produk (read-only)
└── Tanpa tombol CRUD

Profile
└── Edit profile & password
```

---

## 📊 Database Schema

### Tabel: roles
```
id (int, primary key)
name (string, unique)
description (string, nullable)
timestamps
```

### Tabel: users
```
id (int, primary key)
name (string)
email (string, unique)
password (string)
role_id (foreign key ke roles)
timestamps
```

### Tabel: products
```
id (int, primary key)
nama_produk (string)
kategori (string)
satuan (string)
stok (int)
harga (decimal)
keterangan (text, nullable)
timestamps
```

### Tabel: stok_masuk
```
id (int, primary key)
product_id (foreign key ke products)
jumlah (int)
tanggal (date)
keterangan (text, nullable)
user_id (foreign key ke users)
timestamps
```

### Tabel: stok_keluar
```
id (int, primary key)
product_id (foreign key ke products)
jumlah (int)
tanggal (date)
keterangan (text, nullable)
user_id (foreign key ke users)
timestamps
```

---

## 🔑 Key Features Explained

### 1. Middleware Role
- Protect routes dengan role middleware
- Akses default: public (login/register)
- Akses authenticated: semua halaman yang memerlukan login
- Akses admin: stok masuk/keluar hanya untuk admin

### 2. Validasi Data
- Input validasi di server-side
- Stok keluar: cek stok cukup sebelum proses
- Nama produk: harus unik
- Form error handling dengan flash messages

### 3. Audit Trail
- Setiap transaksi stok masuk/keluar mencatat user_id
- Dapat tracking siapa yang melakukan transaksi
- Histori lengkap dengan timestamps

### 4. Dashboard Analytics
- Real-time statistics dari database
- Produk stok rendah (<10) ditampilkan dengan warning
- Recent transactions dari stok masuk & keluar

---

## 🆘 Troubleshooting

### Q: Lupa password?
A: Reset password melalui link "Forgot Password" di login page

### Q: Akses denied saat buka Stok Masuk?
A: Pastikan Anda login sebagai admin

### Q: Stok keluar gagal disimpan?
A: Kemungkinan stok tidak cukup. Lihat pesan error di halaman

### Q: Dashboard menunjukkan 0 untuk semua?
A: Belum ada data produk atau transaksi. Mulai dengan menambah produk

### Q: Form tidak bisa di-submit?
A: Periksa apakah ada error validation. Isi semua field yang required (*)

---

## 💡 Tips & Tricks

1. **Bulk Operations**: Untuk operasi besar, gunakan Excel export (fitur future)
2. **Stok Opname**: Gunakan fitur stok masuk/keluar untuk stok opname
3. **Backup**: Backup database secara berkala
4. **Update Harga**: Edit produk untuk update harga (tidak history)
5. **Report**: Gunakan dashboard untuk lihat trends

---

## 📱 Responsive Design

Sistem ini responsif untuk:
- Desktop (1024px+)
- Tablet (768px - 1023px)
- Mobile (< 768px)

---

## 🔗 Links

- **Application**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/dashboard
- **Produk List**: http://localhost:8000/produk
- **Stok Masuk**: http://localhost:8000/stok-masuk
- **Stok Keluar**: http://localhost:8000/stok-keluar

---

Happy Inventory Management! 📦✨
