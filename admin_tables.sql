-- File untuk menambahkan tabel admin dan settings
-- Import file ini ke database parkir_otomatis

-- Tabel admin untuk menyimpan data admin
CREATE TABLE IF NOT EXISTS `t_admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert admin default
-- Username: admin
-- Password: admin123
-- CATATAN: Password hash di bawah adalah contoh. 
-- Untuk keamanan, jalankan file generate_admin_password.php untuk generate hash baru
-- atau gunakan password_hash('admin123', PASSWORD_DEFAULT) di PHP
INSERT INTO `t_admin` (`username`, `password`, `nama`) VALUES
('admin', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy', 'Administrator');

-- Tabel settings untuk pengaturan sistem
CREATE TABLE IF NOT EXISTS `t_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert default settings
INSERT INTO `t_settings` (`setting_key`, `setting_value`, `description`) VALUES
('tarif_per_jam', '5000', 'Tarif parkir per jam dalam Rupiah'),
('total_slot', '20', 'Total slot parkir yang tersedia');

-- Tambahkan kolom biaya ke tabel t_kendaraan jika belum ada
ALTER TABLE `t_kendaraan` 
ADD COLUMN IF NOT EXISTS `biaya` decimal(10,2) DEFAULT NULL AFTER `waktu_keluar`;

