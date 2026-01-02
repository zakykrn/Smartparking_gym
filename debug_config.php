<?php
/**
 * Debug Config - Lihat nilai yang sebenarnya digunakan
 * Akses: http://localhost:8000/debug_config.php
 */

echo "<h2>Debug Konfigurasi Database</h2>";
echo "<pre>";

// Test dengan hardcoded values
echo "=== Test 1: Hardcoded 'root' (XAMPP default) ===\n";
$conn1 = @new mysqli("localhost", "root", "", "parkir_otomatis");
if ($conn1->connect_error) {
    echo "❌ ERROR: " . $conn1->connect_error . "\n";
} else {
    echo "✅ SUKSES dengan 'root' / kosong\n";
    $conn1->close();
}

echo "\n=== Test 2: Hardcoded 'admin' (jika ada) ===\n";
$conn2 = @new mysqli("localhost", "admin", "", "parkir_otomatis");
if ($conn2->connect_error) {
    echo "❌ ERROR: " . $conn2->connect_error . "\n";
} else {
    echo "✅ SUKSES dengan 'admin' / kosong\n";
    $conn2->close();
}

echo "\n=== Test 3: Menggunakan getConnection() dari config.php ===\n";
require_once 'config.php';
try {
    $conn3 = getConnection();
    echo "✅ SUKSES dengan getConnection()\n";
    $conn3->close();
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}

echo "\n</pre>";
echo "<p><a href='setup_admin.php'>← Kembali ke Setup Admin</a> | <a href='admin_login.php'>Login Admin</a></p>";
?>

