<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "parkir_otomatis";

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Koneksi gagal: " . $conn->connect_error]));
}

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_sensor = isset($_POST["id_sensor"]) ? intval($_POST["id_sensor"]) : 0;
    $nama = isset($_POST["nama"]) ? trim($_POST["nama"]) : "";
    $plat_nomor = isset($_POST["plat_nomor"]) ? trim($_POST["plat_nomor"]) : "";
    
    // Validasi input
    if ($id_sensor <= 0 || $id_sensor > 20) {
        echo json_encode(["success" => false, "message" => "ID sensor tidak valid"]);
        $conn->close();
        exit;
    }
    
    if (empty($nama)) {
        echo json_encode(["success" => false, "message" => "Nama tidak boleh kosong"]);
        $conn->close();
        exit;
    }
    
    if (empty($plat_nomor)) {
        echo json_encode(["success" => false, "message" => "Plat nomor tidak boleh kosong"]);
        $conn->close();
        exit;
    }
    
    // Cek apakah slot sudah terisi
    $checkSql = "SELECT * FROM t_kendaraan WHERE id_sensor = $id_sensor AND status = 1";
    $checkResult = $conn->query($checkSql);
    
    if ($checkResult && $checkResult->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Slot parkir sudah terisi"]);
        $conn->close();
        exit;
    }
    
    // Cek apakah record sudah ada untuk sensor ini
    $checkExist = "SELECT * FROM t_kendaraan WHERE id_sensor = $id_sensor";
    $existResult = $conn->query($checkExist);
    
    if ($existResult && $existResult->num_rows > 0) {
        // Update existing record
        $updateSql = "UPDATE t_kendaraan SET status = 1, nama = ?, plat_nomor = ?, waktu_masuk = NOW() WHERE id_sensor = ?";
        $stmt = $conn->prepare($updateSql);
        $stmt->bind_param("ssi", $nama, $plat_nomor, $id_sensor);
        
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Data parkir berhasil diupdate"]);
        } else {
            echo json_encode(["success" => false, "message" => "Error: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        // Insert new record
        $insertSql = "INSERT INTO t_kendaraan (id_sensor, status, nama, plat_nomor, waktu_masuk) VALUES (?, 1, ?, ?, NOW())";
        $stmt = $conn->prepare($insertSql);
        $stmt->bind_param("iss", $id_sensor, $nama, $plat_nomor);
        
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Data parkir berhasil ditambahkan"]);
        } else {
            echo json_encode(["success" => false, "message" => "Error: " . $stmt->error]);
        }
        $stmt->close();
    }
    
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
}

$conn->close();
?>

