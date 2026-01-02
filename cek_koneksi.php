<?php
/**
 * Script untuk test koneksi database
 * Akses: http://localhost:8000/cek_koneksi.php
 */

echo "<h2>Test Koneksi Database</h2>";
echo "<pre>";

// Test dengan konfigurasi default XAMPP
$configs = [
    ['username' => 'root', 'password' => '', 'label' => 'XAMPP Default (root, kosong)'],
    ['username' => 'root', 'password' => 'root', 'label' => 'XAMPP dengan password root'],
];

$servername = "localhost";
$dbname = "parkir_otomatis";

foreach ($configs as $config) {
    echo "\n=== Test: {$config['label']} ===\n";
    echo "Server: $servername\n";
    echo "Username: {$config['username']}\n";
    echo "Password: " . (empty($config['password']) ? '(kosong)' : str_repeat('*', strlen($config['password']))) . "\n";
    echo "Database: $dbname\n";
    
    $conn = @new mysqli($servername, $config['username'], $config['password'], $dbname);
    
    if ($conn->connect_error) {
        echo "❌ ERROR: " . $conn->connect_error . "\n";
    } else {
        echo "✅ SUKSES! Koneksi berhasil!\n";
        $conn->close();
        echo "\n✅ Gunakan konfigurasi ini di config.php:\n";
        echo "   \$username = \"{$config['username']}\";\n";
        echo "   \$password = \"" . (empty($config['password']) ? '' : $config['password']) . "\";\n";
        break;
    }
    echo "\n";
}

echo "\n</pre>";
echo "<p><a href='setup_admin.php'>← Kembali ke Setup Admin</a></p>";
?>

