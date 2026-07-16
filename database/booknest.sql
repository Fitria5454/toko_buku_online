-- =============================================
-- BookNest - Sistem Manajemen Toko Buku Online
-- Database Schema
-- Kelompok 1 | Pemrograman Web 2026
-- =============================================

CREATE DATABASE IF NOT EXISTS booknest CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE booknest;

-- =============================================
-- Tabel: users
-- Menyimpan data pengguna aplikasi
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL COMMENT 'Disimpan dalam format hash (password_hash)',
    role        ENUM('admin','user') NOT NULL DEFAULT 'user',
    phone       VARCHAR(20),
    address     TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- Tabel: categories
-- Menyimpan kategori buku
-- =============================================
CREATE TABLE IF NOT EXISTS categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    description TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- Tabel: books
-- Menyimpan data buku (berelasi dengan categories)
-- =============================================
CREATE TABLE IF NOT EXISTS books (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    category_id  INT NOT NULL,
    title        VARCHAR(200) NOT NULL,
    author       VARCHAR(150) NOT NULL,
    isbn         VARCHAR(20),
    price        DECIMAL(10,2) NOT NULL,
    stock        INT NOT NULL DEFAULT 0,
    cover_img    VARCHAR(255) DEFAULT 'default.jpg',
    description  TEXT,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- Tabel: orders
-- Menyimpan data pesanan (berelasi dengan users & books)
-- =============================================
CREATE TABLE IF NOT EXISTS orders (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    book_id     INT NOT NULL,
    quantity    INT NOT NULL DEFAULT 1,
    total_price DECIMAL(10,2) NOT NULL,
    status      ENUM('pending','confirmed','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
    notes       TEXT,
    ordered_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- Data Awal: Admin
-- Password: admin123 (di-hash dengan PASSWORD_BCRYPT)
-- =============================================
INSERT INTO users (name, email, password, role, phone, address) VALUES
('Administrator', 'admin@booknest.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '081234567890', 'Jl. Pustaka No. 1, Kota Buku'),
('Budi Santoso', 'budi@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '082345678901', 'Jl. Melati No. 5, Jakarta'),
('Sari Dewi', 'sari@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '083456789012', 'Jl. Mawar No. 10, Bandung');

-- =============================================
-- Data Awal: Kategori
-- =============================================
INSERT INTO categories (name, description) VALUES
('Fiksi', 'Novel, cerpen, dan karya fiksi lainnya'),
('Non-Fiksi', 'Biografi, sejarah, dan karya non-fiksi'),
('Teknologi', 'Pemrograman, jaringan, dan buku teknologi'),
('Pendidikan', 'Buku pelajaran dan referensi akademik'),
('Bisnis', 'Manajemen, kewirausahaan, dan ekonomi'),
('Sains', 'Fisika, kimia, biologi, dan matematika');

-- =============================================
-- Data Awal: Buku
-- =============================================
INSERT INTO books (category_id, title, author, isbn, price, stock, description) VALUES
(3, 'PHP & MySQL untuk Pemula', 'Budi Raharjo', '978-602-1234-01-1', 89000, 50, 'Panduan lengkap belajar PHP dan MySQL dari nol hingga mahir. Cocok untuk mahasiswa dan pemula.'),
(3, 'Belajar Python Modern', 'Wahyu Hidayat', '978-602-1234-02-2', 95000, 35, 'Menguasai Python 3 dengan pendekatan modern. Mencakup OOP, web scraping, dan data science dasar.'),
(3, 'JavaScript ES6+ Mastery', 'Rizky Pratama', '978-602-1234-03-3', 110000, 28, 'Kuasai JavaScript modern dengan ES6, async/await, dan framework populer.'),
(1, 'Laskar Pelangi', 'Andrea Hirata', '978-602-0001-01-1', 75000, 100, 'Novel inspiratif tentang semangat belajar anak-anak Belitung. Karya legendaris sastra Indonesia.'),
(1, 'Bumi Manusia', 'Pramoedya Ananta Toer', '978-602-0001-02-2', 85000, 60, 'Karya masterpiece sastra Indonesia yang mengisahkan perjuangan di era kolonial Belanda.'),
(2, 'Filosofi Teras', 'Henry Manampiring', '978-602-0002-01-1', 79000, 45, 'Penerapan filsafat Stoa dalam kehidupan modern Indonesia. Bestseller nasional.'),
(2, 'Atomic Habits', 'James Clear', '978-602-0002-02-2', 99000, 30, 'Cara membangun kebiasaan baik dan menghilangkan kebiasaan buruk dengan metode ilmiah.'),
(5, 'Zero to One', 'Peter Thiel', '978-602-0003-01-1', 89000, 25, 'Pelajaran tentang startup dan cara membangun masa depan dari salah satu pendiri PayPal.'),
(5, 'Rich Dad Poor Dad', 'Robert Kiyosaki', '978-602-0003-02-2', 79000, 40, 'Panduan literasi keuangan yang mengubah cara pandang tentang uang dan investasi.'),
(4, 'Matematika Diskrit', 'Rinaldi Munir', '978-602-0004-01-1', 120000, 20, 'Buku teks matematika diskrit untuk mahasiswa informatika dan teknik.'),
(6, 'Fisika Dasar Jilid 1', 'Halliday & Resnick', '978-602-0005-01-1', 150000, 15, 'Referensi fisika dasar untuk mahasiswa sains dan teknik. Edisi terjemahan lengkap.'),
(1, 'Harry Potter dan Batu Bertuah', 'J.K. Rowling', '978-602-0001-03-3', 95000, 55, 'Petualangan seorang penyihir muda di sekolah sihir Hogwarts. Seri fantasi paling populer dunia.');

-- =============================================
-- Data Awal: Pesanan
-- =============================================
INSERT INTO orders (user_id, book_id, quantity, total_price, status) VALUES
(2, 1, 2, 178000, 'delivered'),
(2, 4, 1, 75000, 'delivered'),
(3, 7, 1, 99000, 'confirmed'),
(2, 3, 1, 110000, 'pending'),
(3, 5, 2, 170000, 'shipped');
