# LAPORAN UJIAN AKHIR SEMESTER
# PEMROGRAMAN WEB

**JUDUL PROYEK UJIAN AKHIR SEMESTER:**
BOOKNEST — SISTEM TOKO BUKU ONLINE BERBASIS PHP & MYSQL

**NAMA KELOMPOK DAN ANGGOTA:**
Kelompok 1 — Kelas 2B
| No | Nama | NIM |
|----|------|-----|
| 1  | Shabrina Khairani | 23302001 |
| 2  | Ela Nur Islamiah | 23302004 |
| 3  | Dina Ramadana | 23302036 |
| 4  | Muhammad Samsul Nurbahris | 23302030 |

**DOSEN PENGAMPU:** Yazid Aufar, M.Kom
**PROGRAM STUDI:** Teknik Informatika | **INSTITUSI:** Politeknik Hasnur, Barito Kuala | **TAHUN:** 2026

---

## ABSTRAK

Proyek ini bertujuan untuk mengembangkan sebuah sistem toko buku online bernama **BookNest** yang dirancang untuk memudahkan pengguna dalam mencari dan membeli buku secara daring menggunakan teknologi **PHP 8 dan MySQL**. Sistem ini dibangun sebagai proyek Ujian Akhir Semester mata kuliah Pemrograman Web dan mencakup fitur-fitur utama meliputi sistem autentikasi pengguna (login dan registrasi) dengan enkripsi kata sandi menggunakan `password_hash()`, katalog buku dengan fitur pencarian dan filter kategori, sistem pemesanan buku dengan kalkulasi harga otomatis, serta panel administrasi untuk pengelolaan data secara menyeluruh.

Database sistem ini terdiri dari empat tabel utama yang saling berelasi: `users`, `categories`, `books`, dan `orders`, dengan implementasi *Foreign Key* untuk menjaga integritas data. Koneksi database menggunakan **PDO (PHP Data Objects)** dengan *Prepared Statements* untuk mencegah serangan SQL Injection. Antarmuka pengguna dibangun menggunakan **Bootstrap 5.3** dan Custom CSS bertema gelap (*dark theme*) yang responsif dan modern, serta dilengkapi dengan ikon dari Bootstrap Icons dan tipografi Google Fonts.

Hasil akhir dari proyek ini adalah aplikasi web e-commerce buku yang fungsional dan aman, dengan dua level akses pengguna: **User** (dapat menelusuri katalog, melakukan pemesanan, dan mengelola profil) dan **Admin** (memiliki akses penuh terhadap operasi CRUD seluruh data toko). BookNest diharapkan dapat menjadi solusi digitalisasi bagi toko buku konvensional sekaligus menjadi referensi implementasi konsep pemrograman web yang baik dan terstruktur.

---

## BAB I — PENDAHULUAN

### 1.1 Latar Belakang

Di era digitalisasi ini, kemudahan akses dalam bertransaksi secara online menjadi kebutuhan yang esensial. Banyak pembaca dan penikmat buku yang mencari platform praktis untuk menemukan dan membeli buku tanpa harus mengunjungi toko fisik. Pergeseran perilaku konsumen dari belanja konvensional ke belanja daring mendorong kebutuhan akan platform e-commerce yang handal, aman, dan mudah digunakan.

Aplikasi **BookNest** hadir untuk menjawab kebutuhan ini. Sistem dikembangkan menggunakan **PHP 8** sebagai bahasa pemrograman *server-side*, **MySQL** sebagai sistem manajemen basis data, dan **Bootstrap 5.3** untuk tampilan antarmuka yang responsif. Seluruh interaksi dengan database menggunakan **PDO Prepared Statements** untuk memastikan keamanan dari ancaman SQL Injection, sementara kata sandi pengguna disimpan dalam format *hash* bcrypt menggunakan fungsi `password_hash()` bawaan PHP.

Pengembangan sistem ini dilatarbelakangi oleh beberapa permasalahan yang umum terjadi pada penjualan buku konvensional:
1. **Keterbatasan Jangkauan Pasar:** Toko buku fisik hanya dapat melayani pelanggan di area terdekat secara geografis.
2. **Ketidakefisienan Pencatatan Pesanan:** Proses pencatatan pesanan secara manual rentan terhadap kesalahan dan sulit dilacak.
3. **Sulitnya Pengelolaan Stok:** Pemantauan stok buku secara manual membutuhkan waktu dan sumber daya yang tidak sedikit.
4. **Minimnya Transparansi Status Pesanan:** Pelanggan kesulitan mengetahui status pesanan mereka secara real-time.

### 1.2 Tujuan

Proyek pengembangan sistem **BookNest** ini memiliki beberapa tujuan spesifik, antara lain:

1. **Membangun Sistem Autentikasi yang Aman:** Mengimplementasikan sistem login dan registrasi pengguna dengan validasi data, enkripsi kata sandi menggunakan `password_hash()` / `password_verify()`, dan manajemen sesi yang aman.
2. **Mengimplementasikan Operasi CRUD:** Menerapkan operasi *Create, Read, Update, Delete* pada seluruh entitas data (Buku, Kategori, Pesanan, dan Pengguna) sesuai dengan kaidah pemrograman web yang baik.
3. **Merancang Struktur Database Relasional:** Membangun skema database dengan relasi antar tabel (*Foreign Key*) yang tepat menggunakan MySQL InnoDB.
4. **Membangun Antarmuka yang Responsif dan Modern:** Mengembangkan tampilan yang menarik, responsif di berbagai perangkat, dan memberikan pengalaman pengguna (*User Experience*) yang nyaman.
5. **Menerapkan Keamanan Aplikasi Web:** Mengimplementasikan berbagai lapisan keamanan seperti anti SQL Injection (PDO), anti XSS (`htmlspecialchars()`), dan proteksi akses halaman berdasarkan peran pengguna.

### 1.3 Manfaat

Manfaat yang diharapkan dari pengembangan sistem BookNest adalah sebagai berikut:

1. **Bagi Pelanggan (User):** Kemudahan berbelanja buku kapan saja dan dari mana saja melalui antarmuka yang intuitif dan responsif, dilengkapi dengan fitur pencarian, filter kategori, dan riwayat pemesanan yang transparan.
2. **Bagi Pengelola Toko (Admin):** Efisiensi pengelolaan toko melalui panel admin terpadu yang menyediakan statistik real-time, manajemen inventaris buku, pemrosesan pesanan, dan pengelolaan akun pengguna dalam satu dasbor.
3. **Bagi Pengembang:** Menjadi wadah penerapan konsep-konsep pemrograman web yang telah dipelajari, meliputi pemrograman PHP berbasis prosedural dan OOP, manajemen database MySQL, keamanan aplikasi web, dan desain antarmuka responsif.

---

## BAB II — HASIL DAN PEMBAHASAN

### 2.1 Deskripsi Sistem

**BookNest** adalah aplikasi web e-commerce toko buku online yang dibangun dengan arsitektur berbasis PHP prosedural dengan pemisahan yang jelas antara lapisan logika (*backend*) dan tampilan (*frontend*). Sistem ini memiliki dua peran pengguna yang berbeda dengan hak akses yang terpisah:

- **Pengguna Umum (User):** Dapat mengakses halaman katalog publik, melakukan registrasi dan login, melakukan pemesanan buku, serta mengelola profil dan melihat riwayat pesanan melalui dashboard.
- **Administrator (Admin):** Memiliki akses eksklusif ke Panel Admin dengan kemampuan penuh untuk mengelola seluruh data toko (CRUD buku, kategori, pesanan, dan pengguna).

### 2.2 Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| **Backend** | PHP 8.x (Prosedural + PDO) |
| **Database** | MySQL 5.7+ (InnoDB Engine) |
| **Frontend** | Bootstrap 5.3.2, Custom CSS (Dark Theme), Vanilla JavaScript |
| **Icons** | Bootstrap Icons 1.11.3 |
| **Font** | Google Fonts (Inter, Playfair Display) |
| **Web Server** | Laragon / XAMPP (Apache + PHP + MySQL) |

### 2.3 Struktur Folder Proyek

Proyek diorganisir dalam struktur folder yang rapi dan modular:

```
BookNest/
├── index.php              # Halaman utama: Hero Section + Katalog Buku
├── login.php              # Halaman autentikasi pengguna
├── register.php           # Halaman pendaftaran akun baru
├── logout.php             # Handler untuk mengakhiri sesi
├── dashboard.php          # Dashboard user: riwayat pesanan & profil
├── order.php              # Form pemesanan buku
│
├── admin/                 # Direktori Panel Administrasi
│   ├── index.php          # Dashboard admin (statistik & ringkasan)
│   ├── sidebar.php        # Komponen sidebar navigasi (reusable)
│   ├── books.php          # CRUD buku (tambah/edit/hapus + modal form)
│   ├── categories.php     # CRUD kategori buku
│   ├── orders.php         # Kelola & update status pesanan
│   └── users.php          # Kelola akun pengguna & ubah role
│
├── includes/              # Komponen yang digunakan bersama (shared)
│   ├── db.php             # Koneksi database menggunakan PDO
│   ├── auth.php           # Fungsi autentikasi, helper, & filter
│   ├── header.php         # Template header dengan navbar responsif
│   └── footer.php         # Template footer
│
├── assets/                # Aset statis
│   ├── css/style.css      # Stylesheet utama (Dark Theme Custom)
│   ├── js/main.js         # JavaScript interaktif (animasi, validasi)
│   └── images/covers/     # Direktori gambar cover buku
│
└── database/
    └── booknest.sql       # Skrip SQL lengkap (skema + data awal)
```

### 2.4 Perancangan Database

Database `booknest` menggunakan **MySQL dengan Engine InnoDB** untuk mendukung *Foreign Key* dan *Transaction*. Database terdiri dari empat tabel utama dengan relasi sebagai berikut:

#### 2.4.1 Diagram Relasi Antar Tabel (ERD)

![ERD Database BookNest](C:\Users\ASUS\.gemini\antigravity-ide\brain\e2f5bd02-3e58-4009-95fd-ced77ad35f9a\erd_booknest_1784114629576.png)

**Keterangan Relasi:**
- `categories.id` → `books.category_id` : One-to-Many (satu kategori punya banyak buku)
- `users.id` → `orders.user_id` : One-to-Many (satu user punya banyak pesanan)
- `books.id` → `orders.book_id` : One-to-Many (satu buku bisa dipesan berkali-kali)

#### 2.4.2 Detail Tabel

**Tabel `users`** — Menyimpan data akun pengguna:
- `id`: INT, Primary Key, Auto Increment
- `name`: VARCHAR(100), nama lengkap pengguna
- `email`: VARCHAR(150), UNIQUE, alamat email untuk login
- `password`: VARCHAR(255), kata sandi dalam format hash bcrypt
- `role`: ENUM('admin','user'), menentukan hak akses pengguna
- `phone`: VARCHAR(20), nomor telepon (opsional)
- `address`: TEXT, alamat pengiriman (opsional)

**Tabel `categories`** — Menyimpan kategori buku:
- `id`: INT, Primary Key, Auto Increment
- `name`: VARCHAR(100), nama kategori (Fiksi, Teknologi, Bisnis, dll.)
- `description`: TEXT, deskripsi singkat kategori

**Tabel `books`** — Menyimpan inventaris buku:
- `id`: INT, Primary Key, Auto Increment
- `category_id`: INT, *Foreign Key* → `categories.id` (CASCADE UPDATE, RESTRICT DELETE)
- `title`, `author`, `isbn`: informasi bibliografi buku
- `price`: DECIMAL(10,2), harga buku dalam Rupiah
- `stock`: INT, jumlah stok yang tersedia
- `cover_img`: VARCHAR(255), nama file gambar cover buku

**Tabel `orders`** — Menyimpan data transaksi pesanan:
- `id`: INT, Primary Key, Auto Increment
- `user_id`: INT, *Foreign Key* → `users.id` (CASCADE DELETE & UPDATE)
- `book_id`: INT, *Foreign Key* → `books.id` (RESTRICT DELETE, CASCADE UPDATE)
- `quantity`: INT, jumlah buku yang dipesan
- `total_price`: DECIMAL(10,2), total harga pesanan
- `status`: ENUM dengan 5 nilai: `pending` → `confirmed` → `shipped` → `delivered` / `cancelled`

#### 2.4.3 Data Awal (Seeding)

Database diinisialisasi dengan data awal yang mencakup:
- **3 akun pengguna**: 1 Admin, 2 User biasa
- **6 kategori buku**: Fiksi, Non-Fiksi, Teknologi, Pendidikan, Bisnis, Sains
- **12 judul buku** dari berbagai kategori dengan harga antara Rp 75.000 – Rp 150.000
- **5 data pesanan** dengan berbagai status (pending, confirmed, shipped, delivered)

### 2.5 Implementasi Fitur

#### 2.5.1 Halaman Beranda & Katalog Buku (`index.php`)

![Halaman Beranda BookNest](C:\Users\ASUS\.gemini\antigravity-ide\brain\e2f5bd02-3e58-4009-95fd-ced77ad35f9a\ss_beranda_1784117058177.png)

Halaman utama menampilkan dua bagian utama:

**Hero Section:** Menampilkan tagline "Temukan Buku Favoritmu di Sini" disertai statistik toko secara dinamis (total judul buku, total pembaca, total kategori) yang diambil langsung dari database menggunakan query `COUNT(*)`. Terdapat tombol "Jelajahi Katalog" dan "Daftar Gratis" (hanya tampil jika belum login).

**Katalog Buku:** Menampilkan seluruh koleksi buku dalam format *grid card* dengan informasi cover, kategori, judul, penulis, harga, dan status stok. Sistem filter diterapkan menggunakan query SQL dinamis dengan `PDO Prepared Statements`:
- Filter pencarian berdasarkan judul ATAU penulis (`LIKE ? OR LIKE ?`)
- Filter berdasarkan kategori (`category_id = ?`)
- Logika kondisional untuk indikator stok: `Tersedia` (stok > 10), `Stok Terbatas` (1-10), `Habis` (0)

**Potongan kode logika filter:**
```php
$sql = "SELECT b.*, c.name AS category_name 
        FROM books b JOIN categories c ON b.category_id = c.id
        WHERE 1=1";
if ($search !== '') {
    $sql    .= " AND (b.title LIKE ? OR b.author LIKE ?)";
    $params[] = "%$search%";
}
if ($catId > 0) {
    $sql    .= " AND b.category_id = ?";
    $params[] = $catId;
}
$stmt = $db->prepare($sql);
$stmt->execute($params);
```

#### 2.5.2 Sistem Autentikasi (`login.php`, `register.php`, `includes/auth.php`)

**Tampilan Halaman Login:**

![Halaman Login BookNest](C:\Users\ASUS\.gemini\antigravity-ide\brain\e2f5bd02-3e58-4009-95fd-ced77ad35f9a\ss_login_1784117073662.png)

**Tampilan Halaman Registrasi:**

![Halaman Registrasi BookNest](C:\Users\ASUS\.gemini\antigravity-ide\brain\e2f5bd02-3e58-4009-95fd-ced77ad35f9a\ss_register_1784117078915.png)

**Login:** Pengguna memasukkan email dan kata sandi. Sistem melakukan verifikasi menggunakan `password_verify()` PHP yang membandingkan input dengan hash bcrypt yang tersimpan di database. Fitur tambahan: toggle visibilitas kata sandi (JavaScript) dan animasi *loading state* pada tombol submit.

**Registrasi:** Form pendaftaran dilengkapi validasi real-time menggunakan JavaScript, termasuk indikator kekuatan kata sandi dan pengecekan kesesuaian konfirmasi kata sandi. Di sisi server, kata sandi di-hash menggunakan `password_hash($password, PASSWORD_DEFAULT)` sebelum disimpan ke database.

**Manajemen Sesi:** Setelah login berhasil, data pengguna disimpan dalam `$_SESSION`. Fungsi pembantu dalam `auth.php` menyediakan:
- `isLoggedIn()`: mengecek apakah sesi aktif
- `isAdmin()`: mengecek apakah pengguna memiliki role admin
- `requireLogin()`: redirect ke halaman login jika belum login
- `requireAdmin()`: redirect jika bukan admin (proteksi halaman panel admin)

**Potongan kode koneksi database (PDO):**
```php
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=localhost;dbname=booknest;charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // Penting untuk keamanan!
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }
    return $pdo;
}
```

#### 2.5.3 Dashboard Pengguna (`dashboard.php`)

![Dashboard Pengguna BookNest](C:\Users\ASUS\.gemini\antigravity-ide\brain\e2f5bd02-3e58-4009-95fd-ced77ad35f9a\ss_user_dashboard_1784117024644.png)

Dashboard pengguna (memerlukan login) menampilkan tiga bagian utama:

**Kartu Statistik:** Ringkasan aktivitas pengguna berupa 4 kartu: Total Pesanan, Pesanan Selesai, Pesanan Aktif, dan Total Pembelian (dalam Rupiah). Data dihitung menggunakan satu query SQL agregat dengan `COUNT(*) AS total`, `SUM(CASE WHEN ... THEN 1 ELSE 0 END)`, dan `SUM(total_price)`.

**Tabel Riwayat Pesanan:** Menampilkan seluruh riwayat pesanan milik pengguna yang sedang login, dengan informasi cover buku, judul, penulis, kuantitas, total harga, status pesanan berwarna, dan tanggal pemesanan. Query menggunakan `JOIN` ke tabel `books` dan `categories`.

**Formulir Profil & Ubah Kata Sandi:** Dua formulir terpisah di kolom samping:
- *Edit Profil*: memungkinkan pengguna mengubah nama, nomor HP, dan alamat.
- *Ubah Kata Sandi*: verifikasi kata sandi lama dengan `password_verify()` sebelum mengizinkan perubahan kata sandi baru.

#### 2.5.4 Panel Administrasi (`admin/`)

Panel admin hanya dapat diakses oleh pengguna dengan `role = 'admin'`. Setiap halaman admin memanggil `requireAdmin()` di baris pertama sebagai lapisan perlindungan.

**Dashboard Admin (`admin/index.php`):**

![Dashboard Admin BookNest](C:\Users\ASUS\.gemini\antigravity-ide\brain\e2f5bd02-3e58-4009-95fd-ced77ad35f9a\ss_admin_dashboard_1784117032058.png)

Menampilkan statistik toko secara real-time:
- Total Buku, Total Pengguna, Total Pesanan, Total Pendapatan
- Widget Status Pesanan (Menunggu / Dikonfirmasi / Dikirim / Selesai / Dibatalkan)
- Tabel 5 Pesanan Terbaru dengan nama pembeli, judul buku, dan status
- Tabel Stok Menipis (buku dengan stok ≤ 5)

**Kelola Buku (`admin/books.php`):**

![Kelola Buku Admin](C:\Users\ASUS\.gemini\antigravity-ide\brain\e2f5bd02-3e58-4009-95fd-ced77ad35f9a\ss_admin_books_1784117037673.png)

Halaman CRUD buku dengan fitur:
- Tabel daftar buku dengan cover, judul, penulis, kategori, harga, dan stok
- Formulir tambah buku baru dalam modal dialog Bootstrap
- Formulir edit buku dengan pre-filled data (melalui modal yang sama)
- Fitur hapus buku dengan konfirmasi JavaScript
- Upload gambar cover buku

**Kelola Kategori (`admin/categories.php`):**

![Kelola Kategori Admin](C:\Users\ASUS\.gemini\antigravity-ide\brain\e2f5bd02-3e58-4009-95fd-ced77ad35f9a\ss_admin_categories_1784117049823.png)

Manajemen kategori dengan tampilan kartu dan modal form untuk tambah/edit/hapus kategori.

**Kelola Pesanan (`admin/orders.php`):**

![Kelola Pesanan Admin](C:\Users\ASUS\.gemini\antigravity-ide\brain\e2f5bdhhbbbbbbbbbbhyhhhhhhhh02-3e58-4009-95fd-ced77ad35f9a\ss_admin_orders_1784117044085.png)

Halaman manajemen pesanan dengan fitur:
- Filter pesanan berdasarkan status
- Tombol *Update Status* inline untuk memperbarui status pesanan pelanggan
- Tampilan ringkas informasi pembeli dan buku yang dipesan

**Kelola Pengguna (`admin/users.php`):**
Halaman manajemen akun pengguna dengan fitur:
- Daftar seluruh pengguna beserta statistik pesanan per pengguna
- Fitur ubah role pengguna (user ↔ admin)
- Fitur hapus akun pengguna

### 2.6 Implementasi Keamanan

Sistem BookNest menerapkan beberapa lapisan keamanan aplikasi web:

| Ancaman | Mitigasi yang Diterapkan |
|---|---|
| **SQL Injection** | Seluruh query menggunakan PDO Prepared Statements dengan parameter binding. `PDO::ATTR_EMULATE_PREPARES => false` untuk memastikan prepared statement nyata. |
| **XSS (Cross-Site Scripting)** | Seluruh output data ke HTML disanitasi menggunakan fungsi `htmlspecialchars()` yang di-*wrap* dalam fungsi helper `e()`. |
| **Password Cracking** | Kata sandi tidak disimpan dalam bentuk teks biasa, melainkan di-hash menggunakan algoritma bcrypt melalui `password_hash($pwd, PASSWORD_DEFAULT)`. |
| **Unauthorized Access** | Setiap halaman yang memerlukan autentikasi memanggil `requireLogin()` atau `requireAdmin()` di awal file untuk memeriksa sesi dan role pengguna. |
| **Session Fixation** | Session di-regenerasi saat proses login menggunakan `session_regenerate_id(true)`. |

### 2.7 Tampilan Antarmuka

Antarmuka BookNest dirancang dengan menggunakan tema gelap (*dark theme*) yang modern dan elegan. Beberapa elemen desain yang diterapkan:

- **Warna utama:** Palet ungu-biru (`#6C63FF`) sebagai warna aksen utama dengan latar belakang gelap (`#0D0D1A`)
- **Tipografi:** Google Fonts — *Playfair Display* untuk judul dan *Inter* untuk teks isi
- **Komponen:** *Card* buku dengan *hover effect*, badge status berwarna, tombol dengan transisi animasi halus
- **Responsivitas:** Layout menggunakan sistem grid Bootstrap 5 dengan breakpoint yang disesuaikan untuk tampilan mobile, tablet, dan desktop

Halaman-halaman utama yang tersedia:
1. **Beranda** — Hero section, statistik toko, katalog buku dengan filter
2. **Login** — Form login dengan toggle password dan loading state
3. **Registrasi** — Form registrasi dengan indikator kekuatan password real-time
4. **Dashboard User** — Statistik pesanan, riwayat pembelian, edit profil, ubah password
5. **Formulir Order** — Pilih kuantitas, kalkulasi total otomatis
6. **Dashboard Admin** — Statistik toko, pesanan terbaru, stok menipis
7. **Halaman CRUD Admin** — Kelola Buku, Kategori, Pesanan, Pengguna

---

## BAB III — KESIMPULAN DAN SARAN

### 3.1 Kesimpulan

Proyek Ujian Akhir Semester ini telah berhasil menghasilkan aplikasi web toko buku online **BookNest** yang memenuhi seluruh kriteria yang telah ditetapkan:

1. **Sistem Autentikasi Lengkap:** Login dan registrasi berjalan dengan baik, dengan kata sandi yang di-enkripsi menggunakan bcrypt dan manajemen sesi yang aman.
2. **Operasi CRUD Penuh:** Operasi *Create, Read, Update, Delete* berhasil diimplementasikan pada semua entitas data (Buku, Kategori, Pesanan, Pengguna) menggunakan PDO Prepared Statements.
3. **Relasi Database:** Struktur database dengan empat tabel yang saling berelasi menggunakan *Foreign Key* berhasil dirancang dan diimplementasikan dengan baik.
4. **Dua Level Akses:** Pemisahan hak akses antara User dan Admin berhasil diterapkan dengan sistem proteksi halaman yang efektif.
5. **Tampilan Modern & Responsif:** Antarmuka pengguna yang menarik dan responsif berhasil dibangun menggunakan Bootstrap 5 dan Custom CSS dark theme.
6. **Keamanan Terjaga:** Berbagai lapisan keamanan (anti SQL Injection, anti XSS, password hashing) berhasil diimplementasikan sesuai standar keamanan web modern.

### 3.2 Saran

Berikut adalah beberapa saran pengembangan untuk versi selanjutnya dari sistem BookNest:

1. **Integrasi Payment Gateway:** Mengintegrasikan API pembayaran seperti Midtrans atau Xendit agar transaksi dapat diselesaikan secara cashless langsung di dalam aplikasi.
2. **Fitur Keranjang Belanja (Shopping Cart):** Memungkinkan pengguna untuk menambahkan beberapa judul buku ke keranjang dan menyelesaikan semua pembelian dalam satu transaksi pesanan.
3. **Sistem Ulasan dan Rating:** Menambahkan fitur bagi pembeli untuk memberikan penilaian bintang dan ulasan teks terhadap buku yang telah dibeli, guna membantu calon pembeli lainnya.
4. **Notifikasi Email:** Mengirimkan email konfirmasi otomatis kepada pelanggan setiap kali ada pembaruan status pesanan menggunakan PHPMailer.
5. **Laporan & Ekspor Data:** Melengkapi panel admin dengan fitur mengunduh laporan penjualan bulanan dalam format PDF atau Excel menggunakan library seperti FPDF atau PhpSpreadsheet.
6. **Optimasi Performa:** Menerapkan teknik *caching* dan *pagination* pada halaman katalog untuk meningkatkan performa saat jumlah data buku bertambah banyak.

---

## DAFTAR PUSTAKA

1. Welling, L., & Thomson, L. (2017). *PHP and MySQL Web Development* (5th ed.). Addison-Wesley.
2. Nixon, R. (2021). *Learning PHP, MySQL & JavaScript* (6th ed.). O'Reilly Media.
3. Bootstrap Team. (2023). *Bootstrap 5.3 Documentation*. https://getbootstrap.com/docs/5.3/
4. The PHP Group. (2024). *PHP Manual — PDO*. https://www.php.net/manual/en/book.pdo.php
5. OWASP Foundation. (2023). *OWASP Top 10 — Web Application Security Risks*. https://owasp.org/www-project-top-ten/

---

*© 2026 BookNest — Kelompok 1 Pemrograman Web 2B*
*Laporan ini dibuat sebagai pemenuhan tugas Ujian Akhir Semester mata kuliah Pemrograman Web*
