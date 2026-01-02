<?php
/**
 * API untuk mendapatkan riwayat parkir user berdasarkan nama dan plat nomor
 */
require_once 'config.php';

header('Content-Type: application/json');

// Get parameters from GET request
$nama = isset($_GET['nama']) ? trim($_GET['nama']) : '';
$plat_nomor = isset($_GET['plat_nomor']) ? trim($_GET['plat_nomor']) : '';

if (empty($nama) || empty($plat_nomor)) {
    echo json_encode([
        'success' => false,
        'message' => 'Nama dan plat nomor harus diisi',
        'data' => []
    ]);
    exit;
}

try {
    $conn = getConnection();
    
    // Get history (only completed parking with waktu_keluar)
    $sql = "SELECT id, id_sensor, nama, plat_nomor, waktu_masuk, waktu_keluar, biaya 
            FROM t_kendaraan 
            WHERE nama = ? AND plat_nomor = ? AND waktu_keluar IS NOT NULL AND biaya IS NOT NULL
            ORDER BY waktu_keluar DESC 
            LIMIT 50";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $nama, $plat_nomor);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        // Determine slot label
        $slotLabel = '';
        if ($row['id_sensor'] <= 10) {
            $slotLabel = 'A' . $row['id_sensor'];
        } else {
            $slotLabel = 'B' . ($row['id_sensor'] - 10);
        }
        
        $row['slot_label'] = $slotLabel;
        $data[] = $row;
    }
    
    $stmt->close();
    $conn->close();
    
    echo json_encode([
        'success' => true,
        'data' => $data,
        'count' => count($data)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'data' => []
    ]);
}
?>

