<?php
require_once 'admin_check.php';
require_once 'config.php';

$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = getConnection();
    
    if (isset($_POST['update_settings'])) {
        // Update settings
        $tarifPerJam = isset($_POST['tarif_per_jam']) ? floatval($_POST['tarif_per_jam']) : 5000;
        $totalSlot = isset($_POST['total_slot']) ? intval($_POST['total_slot']) : 20;
        
        // Update tarif
        $stmt = $conn->prepare("UPDATE t_settings SET setting_value = ? WHERE setting_key = 'tarif_per_jam'");
        $stmt->bind_param("s", $tarifPerJam);
        $stmt->execute();
        $stmt->close();
        
        // Update total slot
        $stmt = $conn->prepare("UPDATE t_settings SET setting_value = ? WHERE setting_key = 'total_slot'");
        $stmt->bind_param("s", $totalSlot);
        $stmt->execute();
        $stmt->close();
        
        $message = 'Pengaturan berhasil diperbarui!';
        $messageType = 'success';
    }
    
    if (isset($_POST['change_password'])) {
        // Change password
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $message = 'Mohon lengkapi semua field password!';
            $messageType = 'error';
        } else if ($newPassword !== $confirmPassword) {
            $message = 'Password baru dan konfirmasi password tidak cocok!';
            $messageType = 'error';
        } else if (strlen($newPassword) < 6) {
            $message = 'Password baru minimal 6 karakter!';
            $messageType = 'error';
        } else {
            // Verify current password
            $stmt = $conn->prepare("SELECT password FROM t_admin WHERE id = ?");
            $stmt->bind_param("i", $_SESSION['admin_id']);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $admin = $result->fetch_assoc();
                
                if (password_verify($currentPassword, $admin['password'])) {
                    // Update password
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    $updateStmt = $conn->prepare("UPDATE t_admin SET password = ? WHERE id = ?");
                    $updateStmt->bind_param("si", $hashedPassword, $_SESSION['admin_id']);
                    
                    if ($updateStmt->execute()) {
                        $message = 'Password berhasil diubah!';
                        $messageType = 'success';
                    } else {
                        $message = 'Gagal mengubah password!';
                        $messageType = 'error';
                    }
                    $updateStmt->close();
                } else {
                    $message = 'Password lama tidak benar!';
                    $messageType = 'error';
                }
            }
            $stmt->close();
        }
    }
    
    $conn->close();
}

// Get current settings
$conn = getConnection();
$settings = [];

$result = $conn->query("SELECT setting_key, setting_value FROM t_settings");
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$conn->close();

$tarifPerJam = $settings['tarif_per_jam'] ?? 5000;
$totalSlot = $settings['total_slot'] ?? 20;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <?php include 'admin_navbar.php'; ?>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>Pengaturan</h1>
            <p>Kelola pengaturan sistem parkir</p>
        </div>
        
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <!-- Settings Form -->
        <div class="admin-section">
            <div class="section-header">
                <h2>Pengaturan Sistem</h2>
            </div>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="tarif_per_jam">Tarif Parkir Per Jam (Rp):</label>
                    <input type="number" id="tarif_per_jam" name="tarif_per_jam" class="form-control" 
                           value="<?php echo htmlspecialchars($tarifPerJam); ?>" 
                           min="1000" step="500" required>
                    <small style="color: #7f8c8d; font-size: 14px;">Masukkan tarif parkir per jam dalam Rupiah</small>
                </div>
                
                <div class="form-group">
                    <label for="total_slot">Total Slot Parkir:</label>
                    <input type="number" id="total_slot" name="total_slot" class="form-control" 
                           value="<?php echo htmlspecialchars($totalSlot); ?>" 
                           min="1" max="100" required>
                    <small style="color: #7f8c8d; font-size: 14px;">Jumlah total slot parkir yang tersedia</small>
                </div>
                
                <button type="submit" name="update_settings" class="btn btn-primary">Simpan Pengaturan</button>
            </form>
        </div>
        
        <!-- Change Password -->
        <div class="admin-section">
            <div class="section-header">
                <h2>Ubah Password</h2>
            </div>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="current_password">Password Saat Ini:</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="new_password">Password Baru:</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" 
                           minlength="6" required>
                    <small style="color: #7f8c8d; font-size: 14px;">Minimal 6 karakter</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password Baru:</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                           minlength="6" required>
                </div>
                
                <button type="submit" name="change_password" class="btn btn-primary">Ubah Password</button>
            </form>
        </div>
        
        <!-- System Info -->
        <div class="admin-section">
            <div class="section-header">
                <h2>Informasi Sistem</h2>
            </div>
            
            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px;">
                <div style="margin-bottom: 15px;">
                    <strong>Versi PHP:</strong> <?php echo phpversion(); ?>
                </div>
                <div style="margin-bottom: 15px;">
                    <strong>Database:</strong> parkir_otomatis
                </div>
                <div style="margin-bottom: 15px;">
                    <strong>Admin Login:</strong> <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                </div>
                <div>
                    <strong>Waktu Server:</strong> <?php echo date('d/m/Y H:i:s'); ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

