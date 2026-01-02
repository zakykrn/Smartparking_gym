<?php
/**
 * Script Setup Admin - Jalankan sekali untuk setup admin
 * Akses: http://localhost:8000/setup_admin.php
 */

require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = getConnection();
    
    // Create tables first if not exist
    $conn->query("CREATE TABLE IF NOT EXISTS `t_admin` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `username` varchar(50) NOT NULL,
        `password` varchar(255) NOT NULL,
        `nama` varchar(100) NOT NULL,
        `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `username` (`username`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    
    // Check if admin already exists
    $checkSql = "SELECT COUNT(*) as count FROM t_admin";
    $result = $conn->query($checkSql);
    $adminExists = $result ? $result->fetch_assoc()['count'] > 0 : false;
    
    if ($adminExists && !isset($_POST['force'])) {
        $error = "Admin sudah ada! Gunakan checkbox 'Force Setup' jika ingin membuat ulang.";
    } else {
        $username = trim($_POST['username'] ?? 'admin');
        $password = $_POST['password'] ?? 'admin123';
        $nama = trim($_POST['nama'] ?? 'Administrator');
        
        if (empty($username) || empty($password) || empty($nama)) {
            $error = "Semua field harus diisi!";
        } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            if (isset($_POST['force'])) {
                // Delete existing admin
                $conn->query("DELETE FROM t_admin");
                $conn->query("ALTER TABLE t_admin AUTO_INCREMENT = 1");
            }
            
            // Insert admin
            $stmt = $conn->prepare("INSERT INTO t_admin (username, password, nama) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashedPassword, $nama);
            
            if ($stmt->execute()) {
                $success = "Admin berhasil dibuat! Username: $username";
            } else {
                $error = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
    
    // Create t_admin table if not exists
    $conn->query("CREATE TABLE IF NOT EXISTS `t_admin` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `username` varchar(50) NOT NULL,
        `password` varchar(255) NOT NULL,
        `nama` varchar(100) NOT NULL,
        `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `username` (`username`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    
    // Create t_settings table if not exists
    $conn->query("CREATE TABLE IF NOT EXISTS `t_settings` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `setting_key` varchar(50) NOT NULL,
        `setting_value` text NOT NULL,
        `description` varchar(255) DEFAULT NULL,
        `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `setting_key` (`setting_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    
    // Setup settings if not exists
    $settingsCheck = "SELECT COUNT(*) as count FROM t_settings";
    $settingsResult = $conn->query($settingsCheck);
    $settingsExists = $settingsResult->fetch_assoc()['count'] > 0;
    
    if (!$settingsExists) {
        $conn->query("INSERT INTO t_settings (setting_key, setting_value, description) VALUES 
            ('tarif_per_jam', '5000', 'Tarif parkir per jam dalam Rupiah'),
            ('total_slot', '20', 'Total slot parkir yang tersedia')");
    }
    
    // Check and add biaya column if not exists
    $columnCheck = $conn->query("SHOW COLUMNS FROM t_kendaraan LIKE 'biaya'");
    if ($columnCheck && $columnCheck->num_rows == 0) {
        $conn->query("ALTER TABLE t_kendaraan ADD COLUMN biaya decimal(10,2) DEFAULT NULL AFTER waktu_keluar");
    }
    
    $conn->close();
}

// Check database structure
$conn = getConnection();
$tables = [];
$tablesResult = $conn->query("SHOW TABLES");
while ($row = $tablesResult->fetch_array()) {
    $tables[] = $row[0];
}

$adminTableExists = in_array('t_admin', $tables);
$settingsTableExists = in_array('t_settings', $tables);
$biayaColumnExists = false;

if (in_array('t_kendaraan', $tables)) {
    $columnCheck = $conn->query("SHOW COLUMNS FROM t_kendaraan LIKE 'biaya'");
    $biayaColumnExists = $columnCheck->num_rows > 0;
}

$adminExists = false;
if ($adminTableExists) {
    $adminCheck = $conn->query("SELECT COUNT(*) as count FROM t_admin");
    $adminExists = $adminCheck->fetch_assoc()['count'] > 0;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Admin - Sistem Parkir</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .setup-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 500px;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .status {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .status-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .status-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        input[type="checkbox"] {
            margin-right: 8px;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            font-weight: 600;
        }
        .btn:hover {
            background: #5568d3;
        }
        .checklist {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .checklist-item {
            padding: 5px 0;
            color: #555;
        }
        .checklist-item:before {
            content: "✓ ";
            color: #27ae60;
            font-weight: bold;
            margin-right: 5px;
        }
        .checklist-item.missing:before {
            content: "✗ ";
            color: #e74c3c;
        }
        .link {
            text-align: center;
            margin-top: 20px;
        }
        .link a {
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <h1>Setup Admin</h1>
        <p class="subtitle">Konfigurasi admin untuk sistem parkir</p>
        
        <!-- Database Status -->
        <div class="checklist">
            <div class="checklist-item <?php echo $adminTableExists ? '' : 'missing'; ?>">
                Tabel t_admin: <?php echo $adminTableExists ? 'Ada' : 'Tidak ada (akan dibuat)'; ?>
            </div>
            <div class="checklist-item <?php echo $settingsTableExists ? '' : 'missing'; ?>">
                Tabel t_settings: <?php echo $settingsTableExists ? 'Ada' : 'Tidak ada (akan dibuat)'; ?>
            </div>
            <div class="checklist-item <?php echo $biayaColumnExists ? '' : 'missing'; ?>">
                Kolom biaya: <?php echo $biayaColumnExists ? 'Ada' : 'Tidak ada (akan ditambahkan)'; ?>
            </div>
        </div>
        
        <?php if (!empty($error)): ?>
            <div class="status status-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="status status-success">
                <?php echo htmlspecialchars($success); ?>
                <br><br>
                <a href="admin_login.php" style="color: #155724; font-weight: bold;">Klik di sini untuk login →</a>
            </div>
        <?php else: ?>
            <?php if ($adminExists): ?>
                <div class="status status-info">
                    Admin sudah ada di database. Centang "Force Setup" jika ingin membuat ulang.
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" value="admin" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" value="admin123" required>
                </div>
                
                <div class="form-group">
                    <label for="nama">Nama Admin:</label>
                    <input type="text" id="nama" name="nama" value="Administrator" required>
                </div>
                
                <?php if ($adminExists): ?>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="force" value="1">
                        Force Setup (Hapus admin lama dan buat baru)
                    </label>
                </div>
                <?php endif; ?>
                
                <button type="submit" class="btn">Setup Admin</button>
            </form>
        <?php endif; ?>
        
        <div class="link">
            <a href="index.php">← Kembali ke Halaman Utama</a>
        </div>
    </div>
</body>
</html>

