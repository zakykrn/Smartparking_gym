<?php
// Script untuk generate password hash admin
// Jalankan file ini untuk mendapatkan hash password admin123

$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: admin123\n";
echo "Hash: " . $hash . "\n";
echo "\n";
echo "SQL untuk insert admin:\n";
echo "INSERT INTO t_admin (username, password, nama) VALUES ('admin', '" . $hash . "', 'Administrator');\n";
?>

