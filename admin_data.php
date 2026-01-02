<?php
require_once 'admin_check.php';
require_once 'config.php';

$conn = getConnection();

// Get filter parameters
$filterStatus = isset($_GET['status']) ? $_GET['status'] : 'all';
$filterDate = isset($_GET['date']) ? $_GET['date'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query - simplified approach
$whereConditions = [];
$whereParams = [];
$whereTypes = '';

if ($filterStatus !== 'all') {
    $whereConditions[] = "status = " . intval($filterStatus);
}

if (!empty($filterDate)) {
    $whereConditions[] = "DATE(waktu_masuk) = '" . $conn->real_escape_string($filterDate) . "'";
}

if (!empty($search)) {
    $searchEscaped = $conn->real_escape_string($search);
    $whereConditions[] = "(nama LIKE '%$searchEscaped%' OR plat_nomor LIKE '%$searchEscaped%')";
}

$whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';

// Get total count for pagination
$countSql = "SELECT COUNT(*) as total FROM t_kendaraan $whereClause";
$countResult = $conn->query($countSql);
$totalRecords = $countResult->fetch_assoc()['total'];

// Pagination
$recordsPerPage = 20;
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$totalPages = ceil($totalRecords / $recordsPerPage);
$offset = ($currentPage - 1) * $recordsPerPage;

// Get data
$sql = "SELECT * FROM t_kendaraan $whereClause ORDER BY id DESC LIMIT $recordsPerPage OFFSET $offset";
$result = $conn->query($sql);

// Get statistics
$sqlStats = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as terisi,
    SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as kosong,
    COALESCE(SUM(biaya), 0) as total_pendapatan
    FROM t_kendaraan $whereClause";
$statsResult = $conn->query($sqlStats);
$stats = $statsResult->fetch_assoc();
$conn->close();

// Function to get slot label
function getSlotLabel($id_sensor) {
    if ($id_sensor <= 10) {
        return 'A' . $id_sensor;
    } else {
        return 'B' . ($id_sensor - 10);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Parkir - Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <?php include 'admin_navbar.php'; ?>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>Data Parkir</h1>
            <p>Kelola dan lihat semua data parkir</p>
        </div>
        
        <!-- Statistics Summary -->
        <div class="stats-grid" style="margin-bottom: 30px;">
            <div class="stat-card">
                <div class="stat-icon" style="background: #3498db;">
                    <span>📋</span>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Total Data</div>
                    <div class="stat-value"><?php echo $stats['total']; ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #e74c3c;">
                    <span>🔴</span>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Terisi</div>
                    <div class="stat-value"><?php echo $stats['terisi']; ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #27ae60;">
                    <span>🟢</span>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Kosong</div>
                    <div class="stat-value"><?php echo $stats['kosong']; ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #f39c12;">
                    <span>💰</span>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value">Rp <?php echo number_format($stats['total_pendapatan'] ?? 0, 0, ',', '.'); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Filter Section -->
        <div class="admin-section">
            <form method="GET" action="" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end;">
                <div class="form-group">
                    <label for="status">Filter Status:</label>
                    <select id="status" name="status" class="form-control">
                        <option value="all" <?php echo $filterStatus === 'all' ? 'selected' : ''; ?>>Semua</option>
                        <option value="1" <?php echo $filterStatus === '1' ? 'selected' : ''; ?>>Terisi</option>
                        <option value="0" <?php echo $filterStatus === '0' ? 'selected' : ''; ?>>Kosong</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="date">Filter Tanggal:</label>
                    <input type="date" id="date" name="date" class="form-control" value="<?php echo htmlspecialchars($filterDate); ?>">
                </div>
                
                <div class="form-group">
                    <label for="search">Cari (Nama/Plat):</label>
                    <input type="text" id="search" name="search" class="form-control" placeholder="Nama atau plat nomor..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Filter</button>
                </div>
                
                <?php if ($filterStatus !== 'all' || !empty($filterDate) || !empty($search)): ?>
                <div class="form-group">
                    <a href="admin_data.php" class="btn btn-secondary" style="display: block; text-align: center; text-decoration: none; width: 100%;">Reset</a>
                </div>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Data Table -->
        <div class="admin-section">
            <div class="section-header">
                <h2>Daftar Parkir</h2>
            </div>
            
            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Sensor ID</th>
                            <th>Slot</th>
                            <th>Status</th>
                            <th>Nama</th>
                            <th>Plat Nomor</th>
                            <th>Waktu Masuk</th>
                            <th>Waktu Keluar</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): 
                                $waktuMasuk = $row['waktu_masuk'] ? new DateTime($row['waktu_masuk']) : null;
                                $waktuKeluar = $row['waktu_keluar'] ? new DateTime($row['waktu_keluar']) : null;
                            ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo $row['id_sensor']; ?></td>
                                    <td><strong><?php echo getSlotLabel($row['id_sensor']); ?></strong></td>
                                    <td>
                                        <?php if ($row['status'] == 1): ?>
                                            <span style="background: #e74c3c; color: white; padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: bold;">TERISI</span>
                                        <?php else: ?>
                                            <span style="background: #27ae60; color: white; padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: bold;">KOSONG</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['nama'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($row['plat_nomor'] ?? '-'); ?></td>
                                    <td><?php echo $waktuMasuk ? $waktuMasuk->format('d/m/Y H:i:s') : '-'; ?></td>
                                    <td><?php echo $waktuKeluar ? $waktuKeluar->format('d/m/Y H:i:s') : '-'; ?></td>
                                    <td>
                                        <?php if ($row['biaya']): ?>
                                            <strong>Rp <?php echo number_format($row['biaya'], 0, ',', '.'); ?></strong>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center">Tidak ada data ditemukan</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div style="margin-top: 30px; display: flex; justify-content: center; gap: 10px; align-items: center;">
                    <?php if ($currentPage > 1): ?>
                        <a href="?page=<?php echo $currentPage - 1; ?>&status=<?php echo $filterStatus; ?>&date=<?php echo $filterDate; ?>&search=<?php echo urlencode($search); ?>" class="btn btn-secondary">← Sebelumnya</a>
                    <?php endif; ?>
                    
                    <span style="padding: 10px 20px; background: #ecf0f1; border-radius: 5px;">
                        Halaman <?php echo $currentPage; ?> dari <?php echo $totalPages; ?>
                    </span>
                    
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?page=<?php echo $currentPage + 1; ?>&status=<?php echo $filterStatus; ?>&date=<?php echo $filterDate; ?>&search=<?php echo urlencode($search); ?>" class="btn btn-secondary">Selanjutnya →</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

