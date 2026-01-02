<?php
/**
 * API untuk mendapatkan tarif parkir per jam dari settings
 */
require_once 'config.php';

header('Content-Type: application/json');

try {
    $conn = getConnection();
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage(), "tarif_per_jam" => 5000]);
    exit;
}

// Ambil tarif dari settings
$sql = "SELECT setting_value FROM t_settings WHERE setting_key = 'tarif_per_jam'";
$result = $conn->query($sql);

$tarifPerJam = 5000; // Default fallback
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $tarifPerJam = floatval($row['setting_value']);
}

$conn->close();

echo json_encode([
    'success' => true,
    'tarif_per_jam' => $tarifPerJam
]);
?>

