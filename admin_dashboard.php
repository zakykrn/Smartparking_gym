<?php
require_once 'admin_check.php';
require_once 'config.php';

$conn = getConnection();

// Ambil statistik
// Total slot
$totalSlot = 20; // Default, bisa diambil dari settings

// Slot terisi
$sqlTerisi = "SELECT COUNT(*) as total FROM t_kendaraan WHERE status = 1";
$resultTerisi = $conn->query($sqlTerisi);
$slotTerisi = $resultTerisi->fetch_assoc()['total'];

// Slot kosong
$slotKosong = $totalSlot - $slotTerisi;

// Total transaksi hari ini
$sqlTransaksi = "SELECT COUNT(*) as total FROM t_kendaraan WHERE DATE(waktu_masuk) = CURDATE() AND waktu_keluar IS NOT NULL";
$resultTransaksi = $conn->query($sqlTransaksi);
$transaksiHariIni = $resultTransaksi->fetch_assoc()['total'];

// Total pendapatan hari ini
$sqlPendapatan = "SELECT SUM(biaya) as total FROM t_kendaraan WHERE DATE(waktu_keluar) = CURDATE() AND biaya IS NOT NULL";
$resultPendapatan = $conn->query($sqlPendapatan);
$pendapatanHariIni = $resultPendapatan->fetch_assoc()['total'] ?? 0;

// Total pendapatan bulan ini
$sqlPendapatanBulan = "SELECT SUM(biaya) as total FROM t_kendaraan WHERE MONTH(waktu_keluar) = MONTH(CURDATE()) AND YEAR(waktu_keluar) = YEAR(CURDATE()) AND biaya IS NOT NULL";
$resultPendapatanBulan = $conn->query($sqlPendapatanBulan);
$pendapatanBulanIni = $resultPendapatanBulan->fetch_assoc()['total'] ?? 0;

// Parkir aktif saat ini (dengan detail)
$sqlAktif = "SELECT id, id_sensor, nama, plat_nomor, waktu_masuk FROM t_kendaraan WHERE status = 1 ORDER BY waktu_masuk DESC LIMIT 10";
$resultAktif = $conn->query($sqlAktif);

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Parkir</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <?php include 'admin_navbar.php'; ?>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>Dashboard</h1>
            <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['admin_nama']); ?>!</p>
        </div>
        
        <!-- Statistik Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: #3498db;">
                    <span>📊</span>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Total Slot</div>
                    <div class="stat-value"><?php echo $totalSlot; ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #e74c3c;">
                    <span>🔴</span>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Slot Terisi</div>
                    <div class="stat-value"><?php echo $slotTerisi; ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #27ae60;">
                    <span>🟢</span>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Slot Kosong</div>
                    <div class="stat-value"><?php echo $slotKosong; ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #f39c12;">
                    <span>💰</span>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Pendapatan Hari Ini</div>
                    <div class="stat-value">Rp <?php echo number_format($pendapatanHariIni, 0, ',', '.'); ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #9b59b6;">
                    <span>📈</span>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Pendapatan Bulan Ini</div>
                    <div class="stat-value">Rp <?php echo number_format($pendapatanBulanIni, 0, ',', '.'); ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #1abc9c;">
                    <span>🚗</span>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Transaksi Hari Ini</div>
                    <div class="stat-value"><?php echo $transaksiHariIni; ?></div>
                </div>
            </div>
        </div>
        
        <!-- Parkir Aktif -->
        <div class="admin-section">
            <div class="section-header">
                <h2>Parkir Aktif Saat Ini</h2>
                <a href="admin_data.php" class="btn-link">Lihat Semua Data →</a>
            </div>
            
            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID Sensor</th>
                            <th>Slot</th>
                            <th>Nama</th>
                            <th>Plat Nomor</th>
                            <th>Waktu Masuk</th>
                            <th>Durasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultAktif->num_rows > 0): ?>
                            <?php while ($row = $resultAktif->fetch_assoc()): 
                                $waktuMasuk = new DateTime($row['waktu_masuk']);
                                $sekarang = new DateTime();
                                $durasi = $waktuMasuk->diff($sekarang);
                                $durasiText = '';
                                if ($durasi->days > 0) {
                                    $durasiText = $durasi->days . ' hari ' . $durasi->h . ' jam';
                                } else if ($durasi->h > 0) {
                                    $durasiText = $durasi->h . ' jam ' . $durasi->i . ' menit';
                                } else {
                                    $durasiText = $durasi->i . ' menit';
                                }
                                
                                // Determine slot label
                                $slotLabel = '';
                                if ($row['id_sensor'] <= 10) {
                                    $slotLabel = 'A' . $row['id_sensor'];
                                } else {
                                    $slotLabel = 'B' . ($row['id_sensor'] - 10);
                                }
                            ?>
                                <tr>
                                    <td><?php echo $row['id_sensor']; ?></td>
                                    <td><strong><?php echo $slotLabel; ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($row['plat_nomor']); ?></td>
                                    <td><?php echo $waktuMasuk->format('d/m/Y H:i:s'); ?></td>
                                    <td><?php echo $durasiText; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada parkir aktif saat ini</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="admin-section">
            <h2>Quick Actions</h2>
            <div class="quick-actions">
                <a href="admin_data.php" class="action-btn">
                    <span class="action-icon">📋</span>
                    <span class="action-text">Lihat Semua Data</span>
                </a>
                <a href="admin_settings.php" class="action-btn">
                    <span class="action-icon">⚙️</span>
                    <span class="action-text">Pengaturan</span>
                </a>
                <a href="index.php" target="_blank" class="action-btn">
                    <span class="action-icon">👁️</span>
                    <span class="action-text">Lihat Website</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>

