# BookNest - Toko Buku Online
### Proyek UAS Pemrograman Web | Kelompok 1 | 2B | 2026

---

## 📋 Deskripsi Proyek
**BookNest** adalah aplikasi web toko buku online berbasis **PHP & MySQL** yang mencakup:
- Sistem autentikasi (Login/Register) dengan **password hashing** (`password_hash()`)
- **CRUD** pada tabel `books`, `categories`, `orders`, dan `users`
- **Relasi antar tabel** (books → categories, orders → users, orders → books)
- Panel Admin dan halaman toko untuk User
- Desain antarmuka responsif & modern

---

## 👥 Anggota Kelompok
| No | Nama | NIM |
|----|------|-----|
| 1  | [Nama Anggota 1] | [NIM 1] |
| 2  | [Nama Anggota 2] | [NIM 2] |
| 3  | [Nama Anggota 3] | [NIM 3] |
| 4  | [Nama Anggota 4] | [NIM 4] |
| 5  | [Nama Anggota 5] | [NIM 5] |

---

## 🗂️ Struktur Folder
```
BookNest/
├── index.php              # Halaman utama / katalog buku
├── login.php              # Halaman login
├── register.php           # Halaman registrasi
├── logout.php             # Handler logout
├── dashboard.php          # Dashboard user (riwayat pesanan & profil)
├── order.php              # Form pemesanan buku
├── admin/
│   ├── index.php          # Dashboard admin (statistik)
│   ├── sidebar.php        # Komponen sidebar admin (reusable)
│   ├── books.php          # CRUD buku (tambah/edit/hapus)
│   ├── categories.php     # CRUD kategori
│   ├── orders.php         # Kelola & update status pesanan
│   └── users.php          # Kelola akun pengguna
├── includes/
│   ├── db.php             # Koneksi database (PDO)
│   ├── auth.php           # Fungsi autentikasi & helper
│   ├── header.php         # Template header (navbar)
│   └── footer.php         # Template footer
├── assets/
│   ├── css/style.css      # Stylesheet utama (dark theme)
│   └── js/main.js         # JavaScript interaktif
└── database/
    └── booknest.sql       # Script SQL (schema + data awal)
```

---

## 🗄️ Struktur Database
```sql
users       → id, name, email, password, role, phone, address
categories  → id, name, description
books       → id, category_id (FK), title, author, isbn, price, stock, description
orders      → id, user_id (FK), book_id (FK), quantity, total_price, status, notes
```

**Relasi:**
- `books.category_id` → `categories.id`
- `orders.user_id`    → `users.id`
- `orders.book_id`    → `books.id`

---

## ⚙️ Cara Instalasi

### Persyaratan
- **Laragon / XAMPP / WAMPP** (PHP 8.0+, MySQL 5.7+)
- Browser modern (Chrome, Firefox, Edge)

### Langkah Instalasi

1. **Salin folder proyek** ke direktori web server:
   - Laragon: `C:\laragon\www\BookNest\`
   - XAMPP: `C:\xampp\htdocs\BookNest\`

2. **Import Database:**
   - Buka browser → `http://localhost/phpmyadmin`
   - Buat database baru bernama `booknest`
   - Klik tab **Import** → pilih file `database/booknest.sql`
   - Klik **Go / Import**

3. **Konfigurasi Database** (jika perlu):
   - Buka `includes/db.php`
   - Sesuaikan `DB_USER` dan `DB_PASS` dengan konfigurasi MySQL Anda:
   ```php
   define('DB_USER', 'root');  // username MySQL
   define('DB_PASS', '');      // password MySQL (kosong di Laragon)
   ```

4. **Akses Aplikasi:**
   - Buka browser → `http://localhost/BookNest`

---

## 🔐 Akun Demo

| Role  | Email                 | Password  |
|-------|-----------------------|-----------|
| Admin | admin@booknest.com    | password  |
| User  | budi@email.com        | password  |
| User  | sari@email.com        | password  |

> ⚠️ **Catatan:** Password disimpan dalam format hash bcrypt menggunakan `password_hash()` PHP.

---

## ✨ Fitur Lengkap

### 🌐 Halaman Publik
- **Beranda** — Hero section, statistik toko, shortcut kategori
- **Katalog Buku** — Grid buku dengan filter pencarian & kategori
- **Login** — Dengan toggle password & loading state
- **Register** — Dengan indikator kekuatan password & validasi real-time

### 👤 Halaman User (Login Required)
- **Dashboard** — Statistik pesanan, riwayat pembelian
- **Order Buku** — Pilih jumlah, kalkulasi total otomatis
- **Edit Profil** — Ubah nama, HP, alamat
- **Ubah Password** — Verifikasi password lama

### 🛡️ Panel Admin
- **Dashboard Admin** — Statistik toko, pesanan terbaru, stok menipis
- **Kelola Buku** — CRUD lengkap dengan modal form
- **Kelola Kategori** — CRUD dengan tampilan kartu
- **Kelola Pesanan** — Filter status, update status inline
- **Kelola Pengguna** — Ubah role, hapus akun, statistik per user

---

## 🔒 Keamanan
- Password di-hash dengan `password_hash()` (bcrypt)
- Password diverifikasi dengan `password_verify()`
- Semua query menggunakan **PDO Prepared Statements** (anti SQL Injection)
- Output di-sanitasi dengan `htmlspecialchars()` (anti XSS)
- Session regeneration saat login (anti Session Fixation)
- Validasi role pada setiap halaman admin

---

## 🛠️ Teknologi
- **Backend:** PHP 8.x
- **Database:** MySQL (PDO)
- **Frontend:** Bootstrap 5.3, Custom CSS (Dark Theme), Vanilla JS
- **Font:** Google Fonts (Inter, Playfair Display)
- **Icons:** Bootstrap Icons

---

*© 2026 BookNest — Kelompok 1 Pemrograman Web 2B*
