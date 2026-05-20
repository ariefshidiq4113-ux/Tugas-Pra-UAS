<?php
// =============================================
// config/database.php
// Konfigurasi Koneksi Database
// =============================================
 
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // Kosong untuk XAMPP default
define('DB_NAME', 'university_admissions');
define('DB_CHARSET', 'utf8mb4');
 
// Koneksi MySQLi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
 
// Cek koneksi
if ($conn->connect_error) {
    die(json_encode([
        'error' => true,
        'message' => 'Koneksi database gagal: ' . $conn->connect_error
    ]));
}
 
// Set charset
$conn->set_charset(DB_CHARSET);