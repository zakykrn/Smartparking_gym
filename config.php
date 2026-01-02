<?php
// Konfigurasi Database
// Untuk XAMPP default: username = "root", password = "" (kosong)
// Jika Anda menggunakan konfigurasi MySQL berbeda, ubah di bawah ini:

// PASTIKAN KONFIGURASI DI BAWAH INI BENAR!
$servername = "localhost";
$db_username = "root";        // Default XAMPP: root (BUKAN 'admin'!)
$db_password = "";            // Default XAMPP: kosong (tidak ada password)
$dbname = "parkir_otomatis";

// Membuat koneksi
function getConnection() {
    // Gunakan variabel langsung, tidak pakai global untuk menghindari konflik
    $servername = "localhost";
    $username = "root";        // PASTIKAN INI 'root', BUKAN 'admin'!
    $password = "";            // Kosong untuk XAMPP default
    $dbname = "parkir_otomatis";
    
    // Debug - uncomment untuk melihat nilai yang digunakan
    // die("DEBUG: Connecting with username='$username', password='" . (empty($password) ? 'EMPTY' : 'SET') . "', dbname='$dbname'");
    
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        // Jangan gunakan die() jika sudah ada header JSON
        // Throw exception atau return false
        throw new Exception("Koneksi database gagal: " . $conn->connect_error);
    }
    
    return $conn;
}

// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
