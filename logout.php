<?php
/**
 * BookNest - Logout Handler
 * Menghancurkan sesi dan mengarahkan ke halaman login
 * 
 * @author  Kelompok 1 Pemrograman Web 2026
 */

require_once 'includes/auth.php';
logoutUser(); // Fungsi ini otomatis redirect ke login
