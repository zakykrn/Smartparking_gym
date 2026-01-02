<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $conn = getConnection();
    } catch (Exception $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
        exit;
    }
    
    $id_sensor = isset($_POST["id_sensor"]) ? intval($_POST["id_sensor"]) : 0;
    $metode_pembayaran = isset($_POST["metode_pembayaran"]) ? trim($_POST["metode_pembayaran"]) : 'tunai';
    
    // Validasi input
    if ($id_sensor <= 0 || $id_sensor > 20) {
        echo json_encode(["success" => false, "message" => "ID sensor tidak valid"]);
        $conn->close();
        exit;
    }
    
    // Validasi metode pembayaran
    $allowedMethods = ['tunai', 'kartu_debit', 'kartu_kredit', 'e_wallet'];
    if (!in_array($metode_pembayaran, $allowedMethods)) {
        $metode_pembayaran = 'tunai'; // Default
    }
    
    // Cek apakah slot terisi dan ambil data waktu masuk
    $checkSql = "SELECT * FROM t_kendaraan WHERE id_sensor = ? AND status = 1";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("i", $id_sensor);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if (!$checkResult || $checkResult->num_rows == 0) {
        echo json_encode(["success" => false, "message" => "Slot parkir sudah kosong"]);
        $checkStmt->close();
        $conn->close();
        exit;
    }
    
    $parkirData = $checkResult->fetch_assoc();
    $checkStmt->close();
    
    // SELALU hitung biaya dari settings (tidak menggunakan biaya dari frontend untuk keamanan)
    // Ambil tarif dari settings
    $settingsSql = "SELECT setting_value FROM t_settings WHERE setting_key = 'tarif_per_jam'";
    $settingsResult = $conn->query($settingsSql);
    $tarifPerJam = 5000; // Default
    if ($settingsResult && $settingsResult->num_rows > 0) {
        $tarifPerJam = floatval($settingsResult->fetch_assoc()['setting_value']);
    }
    
    // Hitung durasi (sama seperti di frontend: menggunakan Math.ceil equivalent)
    $waktuMasuk = new DateTime($parkirData['waktu_masuk']);
    $waktuKeluar = new DateTime();
    
    // Hitung selisih dalam detik
    $durasiDetik = $waktuKeluar->getTimestamp() - $waktuMasuk->getTimestamp();
    $durasiJam = ceil($durasiDetik / 3600); // Bulatkan ke atas (sama seperti Math.ceil di JavaScript)
    if ($durasiJam < 1) $durasiJam = 1; // Minimum 1 jam
    
    // Hitung biaya menggunakan tarif dari settings
    $biaya = $durasiJam * $tarifPerJam;
    
    // Update status menjadi kosong (0), set waktu keluar, biaya, dan metode pembayaran
    // Check if metode_pembayaran column exists
    $columnCheck = $conn->query("SHOW COLUMNS FROM t_kendaraan LIKE 'metode_pembayaran'");
    $hasPaymentMethod = $columnCheck && $columnCheck->num_rows > 0;
    
    if ($hasPaymentMethod) {
        $updateSql = "UPDATE t_kendaraan SET status = 0, waktu_keluar = NOW(), biaya = ?, metode_pembayaran = ? WHERE id_sensor = ? AND status = 1";
        $stmt = $conn->prepare($updateSql);
        $stmt->bind_param("dsi", $biaya, $metode_pembayaran, $id_sensor);
    } else {
        // Fallback if column doesn't exist yet
        $updateSql = "UPDATE t_kendaraan SET status = 0, waktu_keluar = NOW(), biaya = ? WHERE id_sensor = ? AND status = 1";
        $stmt = $conn->prepare($updateSql);
        $stmt->bind_param("di", $biaya, $id_sensor);
    }
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(["success" => true, "message" => "Slot parkir berhasil dikosongkan", "biaya" => $biaya]);
        } else {
            echo json_encode(["success" => false, "message" => "Tidak ada perubahan data"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Error: " . $stmt->error]);
    }
    $stmt->close();
    $conn->close();
    
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
}
?>

