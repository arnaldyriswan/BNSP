# Dokumentasi Sistem Role - Admin & User

## Deskripsi

Sistem ini sekarang memiliki dua role:
- **Admin**: Dapat melakukan CRUD (Create, Read, Update, Delete) produk
- **User**: Hanya dapat melihat katalog produk (Read-only)

---

## User Account

### Admin Account
- **Email**: `admin@toko.com`
- **Password**: `admin123`
- **Role**: Admin
- **Akses**: Dashboard admin dengan semua fitur CRUD dan export

### User Account 1
- **Email**: `rudi@toko.com`
- **Password**: `password123`
- **Role**: User
- **Akses**: Katalog produk (view-only)

### User Account 2
- **Email**: `siti@toko.com`
- **Password**: `password123`
- **Role**: User
- **Akses**: Katalog produk (view-only)

---

## Fitur Per Role

### Admin
✅ Login & Logout
✅ Dashboard dengan statistik (Total Produk, Total Stok, Nilai Inventaris, Stok Menipis)
✅ View semua produk (dengan pagination 5 per halaman)
✅ Search produk
✅ Sort produk (ID, Nama, Harga, Stok, Tanggal Dibuat)
✅ Tambah produk (Create)
✅ Edit produk (Update)
✅ Hapus produk (Delete)
✅ Export ke CSV, Excel, PDF

**Route**: `/` atau `/produk`

### User
✅ Login & Logout
✅ Dashboard dengan statistik (Total Produk, Total Stok, Produk Tersedia, Peran Anda)
✅ View katalog produk (read-only)
✅ Search produk
✅ Sort produk
✅ View detail produk dengan modal
✅ Lihat deskripsi produk di tabel dan modal
✅ Export (CSV, Excel, PDF)
❌ Tidak bisa tambah/edit/hapus produk

**Route**: `/` atau `/katalog`

---

## Database Changes

### Migration: `2026_04_25_add_role_to_users.php`
Menambahkan kolom `role` ke tabel `users`:
```sql
ALTER TABLE users ADD COLUMN role VARCHAR(255) DEFAULT 'user' AFTER email;
```

Nilai yang valid:
- `admin` - Administrator
- `user` - User biasa

---

## File Yang Ditambahkan/Diubah

### Dibuat Baru:
1. **`database/migrations/2026_04_25_add_role_to_users.php`** - Migration untuk role column
2. **`app/Http/Middleware/AdminMiddleware.php`** - Middleware untuk proteksi admin routes
3. **`app/Http/Middleware/UserMiddleware.php`** - Middleware untuk proteksi user routes
4. **`resources/views/katalog/index.blade.php`** - View katalog untuk user biasa

### Diubah:
1. **`app/Models/User.php`** - Tambah role di `$fillable`
2. **`app/Http/Controllers/ProdukController.php`** - Tambah method `katalog()` dan `showKatalog()`
3. **`routes/web.php`** - Tambah routes untuk admin dan user dengan middleware
4. **`bootstrap/app.php`** - Register middleware aliases
5. **`database/seeders/UserSeeder.php`** - Tambah user dengan role dan buat 2 user biasa

---

## Panduan Setup

### 1. Run Migration
```bash
php artisan migrate
```

### 2. Run Seeders (untuk test data)
```bash
php artisan db:seed
```

Atau jika sudah ada data dan ingin reset:
```bash
php artisan migrate:fresh --seed
```

### 3. Start Server
```bash
php artisan serve
```

---

## Login & Testing

### Test Login Admin
```
URL: http://localhost:8000/login
Email: admin@toko.com
Password: admin123
Expected: Dashboard admin dengan CRUD features
```

### Test Login User
```
URL: http://localhost:8000/login
Email: rudi@toko.com
Password: password123
Expected: Katalog produk view-only
```

---

## Perbedaan UI

### Admin Dashboard
- **Header**: "Sistem Manajemen Inventaris Produk"
- **Stats Cards**: 4 card (Total Produk, Total Stok, Nilai Inventaris, Stok Menipis)
- **Toolbar**:
  - Search box
  - Tombol "Tambah Produk" (biru)
  - 3 tombol export (CSV, Excel, PDF)
- **Table Actions**:
  - Edit button (biru)
  - Hapus button (merah)
- **Features**:
  - Full CRUD operations
  - Advanced sorting & pagination

### User Katalog
- **Header**: "Sistem Manajemen Inventaris Produk" (sama seperti admin)
- **Stats Cards**: 4 card (Total Produk, Total Stok, Produk Tersedia, Peran Anda)
- **Toolbar**:
  - Search box untuk cari produk
  - Export buttons (CSV, Excel, PDF)
  - TIDAK ada tombol "Tambah Produk"
- **Table**:
  - Kolom: ID, Nama Produk, Harga, Stok, Tanggal Dibuat, Deskripsi
  - Deskripsi ditampilkan dengan max 50 karakter (truncate dengan "...")
  - Hover untuk melihat full deskripsi
  - Click row untuk view detail lengkap di modal
  - TIDAK ada tombol Edit/Hapus
  - Hanya bisa lihat (read-only)
- **Features**:
  - Read-only access
  - Search & sort
  - View detail dengan modal lengkap
  - Export semua data (sama seperti admin)

---

## Security Notes

✅ Admin routes dilindungi middleware `admin`
✅ User routes dilindungi middleware `user`
✅ CSRF token protection on all forms
✅ Password hashed dengan bcrypt
✅ Role-based access control (RBAC)

---

## Migrasi Dari Old System

Jika sudah ada data sebelumnya:

```bash
# 1. Backup database (optional)
# mysqldump -u root -p example_app > backup.sql

# 2. Run migration untuk add role column
php artisan migrate

# 3. Update existing users ke role 'admin' atau 'user'
php artisan tinker
>>> DB::table('users')->update(['role' => 'admin']);
>>> exit
```

---

## Troubleshooting

**Q: User admin tidak bisa akses katalog**
A: Role user harus 'admin' di database. Check dengan: `SELECT * FROM users WHERE email='admin@toko.com';`

**Q: User biasa di-redirect ke login**
A: Pastikan role user adalah 'user' (lowercase) di database.

**Q: Middleware error**
A: Pastikan middleware sudah di-register di `bootstrap/app.php`

**Q: Route not found**
A: Clear cache dengan: `php artisan route:cache` atau `php artisan route:clear`

---

## Next Steps (Optional Enhancements)

1. **Permission-based access** - Tambah tabel permissions
2. **User management** - Buat halaman untuk admin manage users
3. **Audit log** - Track siapa yang edit produk
4. **Profile edit** - User bisa ubah profile mereka sendiri
5. **Wishlist** - User bisa simpan produk favorit
