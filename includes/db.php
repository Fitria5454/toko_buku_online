<?php
/**
 * BookNest - Koneksi Database
 * Menggunakan PDO untuk koneksi yang aman ke MySQL
 * 
 * @author  Kelompok 1 Pemrograman Web 2026
 */

// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_NAME', 'booknest');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Membuat koneksi PDO ke database
 * Mengembalikan instance PDO jika berhasil
 */
function getDB(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Tampilkan pesan error yang ramah (jangan tampilkan detail di produksi)
            die('<div style="text-align:center;padding:50px;font-family:sans-serif;">
                    <h2><iconify-icon icon="ph:warning"></iconify-icon> Koneksi Database Gagal</h2>
                    <p>Pastikan server MySQL (Laragon/XAMPP) berjalan dan konfigurasi database sudah benar.</p>
                 </div>');
        }
        
    }

    return $pdo;
}
