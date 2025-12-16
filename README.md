# 📦 Sistem Inventory Barang - Laravel

![Laravel](https://img.shields.io/badge/Laravel-11.0-red?style=for-the-badge&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue?style=for-the-badge&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-blue?style=for-the-badge&logo=mysql)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple?style=for-the-badge&logo=bootstrap)
![Status](https://img.shields.io/badge/Status-Production%20Ready-brightgreen?style=for-the-badge)

---

## 🎯 Overview

**Sistem Inventory Barang** adalah aplikasi web berbasis Laravel untuk mengelola stok produk dengan fitur lengkap, termasuk manajemen produk, stok masuk, stok keluar, dan dashboard analitik real-time.

### ✨ Key Features
- ✅ User & Role Management (Admin + Gudang)
- ✅ Product Management (CRUD)
- ✅ Stock In/Out dengan validasi otomatis
- ✅ Real-time Dashboard
- ✅ Role-based Access Control
- ✅ Responsive Bootstrap 5 UI
- ✅ Complete Documentation (9 guides)

---

## 🚀 Quick Start

### Prerequisites
- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js & npm

### Installation

```bash
# 1. Clone and enter project
cd c:\inventory-system

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Configure database in .env
# DB_DATABASE=inventory
# DB_USERNAME=root

# 5. Run migrations and seeders
php artisan migrate:fresh --seed

# 6. Build frontend assets
npm run build

# 7. Start development server
php artisan serve
```

### Default Login Credentials
- **Admin**: `admin@inventory.com` / `password`
- **Gudang**: `gudang@inventory.com` / `password`

Access: **http://localhost:8000**

---

## 📚 Documentation

Kami menyediakan 9 dokumentasi lengkap:

| Dokumen | Deskripsi | Untuk |
|---------|-----------|--------|
| **[QUICK_START.md](QUICK_START.md)** | Setup cepat & workflow demo | Pengguna Baru |
| **[INVENTORY_DOCS.md](INVENTORY_DOCS.md)** | Dokumentasi lengkap sistem | Semua |
| **[API_ROUTES.md](API_ROUTES.md)** | Routes & endpoints info | Developer |
| **[DEVELOPER_GUIDE.md](DEVELOPER_GUIDE.md)** | Architecture & development | Developer |
| **[TROUBLESHOOTING.md](TROUBLESHOOTING.md)** | Common issues & solutions | Semua |
| **[PROJECT_SUMMARY.md](PROJECT_SUMMARY.md)** | Overview & file list | Manager |
| **[IMPLEMENTATION_CHECKLIST.md](IMPLEMENTATION_CHECKLIST.md)** | Requirements verification | QA/Manager |
| **[ARCHITECTURE_DIAGRAM.md](ARCHITECTURE_DIAGRAM.md)** | System architecture & flow | Developer |
| **[DOCUMENTATION_INDEX.md](DOCUMENTATION_INDEX.md)** | Doc navigation guide | Semua |

👉 **Mulai dengan**: [QUICK_START.md](QUICK_START.md)

---

## 🏗️ Project Structure

```
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ProdukController.php
│   │   │   ├── StokMasukController.php
│   │   │   ├── StokKeluarController.php
│   │   │   └── DashboardController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   └── Models/
│       ├── Product.php
│       ├── StokMasuk.php
│       ├── StokKeluar.php
│       ├── Role.php
│       └── User.php
├── database/
│   ├── migrations/
│   │   ├── ...create_roles_table.php
│   │   ├── ...add_role_id_to_users_table.php
│   │   ├── ...create_products_table.php
│   │   ├── ...create_stok_masuk_table.php
│   │   └── ...create_stok_keluar_table.php
│   └── seeders/
│       ├── RoleSeeder.php
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── layouts/app.blade.php
│       ├── dashboard.blade.php
│       ├── produk/
│       ├── stok-masuk/
│       └── stok-keluar/
├── routes/
│   └── web.php
└── [Documentation Files]
    ├── QUICK_START.md
    ├── INVENTORY_DOCS.md
    ├── API_ROUTES.md
    └── ... (9 files total)
```

---

## 🎓 Features

### User Management
- **2 Roles**: Admin (full access) & Gudang (read-only)
- **Authentication**: Login, Register, Forgot Password
- **Authorization**: Role-based middleware protection

### Product Management
- Admin dapat: Tambah, Edit, Hapus Produk
- Gudang dapat: Lihat Produk (read-only)
- Validasi: Nama produk harus unik

### Stock Management
- **Stok Masuk**: Auto increment stok (admin only)
- **Stok Keluar**: Auto decrement stok + validasi (admin only)
- **Tracking**: User audit trail untuk setiap transaksi

### Dashboard
- Total produk & stok overview
- Stok masuk/keluar hari ini
- Produk dengan stok rendah warning
- Recent transactions history

---

## 🔐 Security

✅ Authentication (Login/Register/Logout)
✅ Authorization (Role-based access)
✅ CSRF Protection
✅ Password Hashing (bcrypt)
✅ Input Validation
✅ SQL Injection Prevention
✅ Foreign Key Constraints

---

## 📊 Technology Stack

| Layer | Technology |
|-------|-----------|
| **Backend** | Laravel 11 |
| **Database** | MySQL 8.0+ |
| **Frontend** | Blade + Bootstrap 5 |
| **ORM** | Eloquent |
| **Auth** | Laravel Breeze |
| **Build** | Vite + npm |

---

## 📈 Project Statistics

- **Files Created**: 39+
- **Controllers**: 4
- **Models**: 5
- **Migrations**: 5
- **Views**: 10+
- **Documentation**: 9 guides (50+ pages)
- **Lines of Code**: 2000+

---

## ✅ Implemented Requirements

- [x] Sistem User & Role Management
- [x] Product CRUD Management
- [x] Stock In (Stok Masuk) dengan auto increment
- [x] Stock Out (Stok Keluar) dengan validasi
- [x] Dashboard dengan statistik real-time
- [x] Role-based Access Control
- [x] Responsive Bootstrap 5 UI
- [x] Complete Documentation
- [x] Input Validation & Error Handling
- [x] Security & Authorization

---

## 🚀 Production Ready

Status: **✅ PRODUCTION READY**

Pre-deployment checklist:
```bash
php artisan config:cache
npm run build
php artisan migrate:fresh --seed
composer install --optimize-autoloader --no-dev
```

---

## 🆘 Need Help?

1. **First time?** → Read [QUICK_START.md](QUICK_START.md)
2. **Want details?** → Read [INVENTORY_DOCS.md](INVENTORY_DOCS.md)
3. **Have issues?** → Check [TROUBLESHOOTING.md](TROUBLESHOOTING.md)
4. **Developer?** → See [DEVELOPER_GUIDE.md](DEVELOPER_GUIDE.md)
5. **Not sure where to start?** → Read [DOCUMENTATION_INDEX.md](DOCUMENTATION_INDEX.md)

---

## 🙏 Credits

Dikembangkan dengan ❤️ menggunakan **Laravel 11** dan **Bootstrap 5**

---

## 📄 License

MIT License - Feel free to use for personal or commercial projects.

---

## 🎉 Thank You!

Terima kasih telah menggunakan **Sistem Inventory Barang**!

Untuk feedback atau saran, silakan hubungi tim developer.

---

**Version**: 1.0.0
**Released**: 7 Desember 2025
**Status**: ✅ Production Ready

---

*"Manajemen Inventory yang Efisien, Dimulai dari Sini!"* 📦✨

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
