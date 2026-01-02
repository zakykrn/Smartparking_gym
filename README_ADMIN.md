# Panduan Setup Admin Panel - Sistem Parkir

## Langkah-langkah Setup

### 1. Import Database Admin

1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Pilih database `parkir_otomatis`
3. Klik tab **Import**
4. Pilih file `admin_tables.sql`
5. Klik **Go** untuk import

**ATAU** jalankan query berikut di phpMyAdmin:

```sql
-- Buat tabel admin
CREATE TABLE IF NOT EXISTS `t_admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Buat tabel settings
CREATE TABLE IF NOT EXISTS `t_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tambahkan kolom biaya jika belum ada
ALTER TABLE `t_kendaraan` 
ADD COLUMN IF NOT EXISTS `biaya` decimal(10,2) DEFAULT NULL AFTER `waktu_keluar`;
```

### 2. Generate Password Admin (PENTING!)

Untuk keamanan, generate password hash baru:

1. Buka file `generate_admin_password.php` di browser: `http://localhost:8000/generate_admin_password.php`
2. Copy hash yang dihasilkan
3. Atau jalankan di terminal:
   ```bash
   php generate_admin_password.php
   ```

### 3. Insert Admin ke Database

Jalankan query berikut di phpMyAdmin (ganti HASH_PASSWORD dengan hash yang di-generate):

```sql
INSERT INTO `t_admin` (`username`, `password`, `nama`) VALUES
('admin', 'HASH_PASSWORD', 'Administrator');

-- Insert default settings
INSERT INTO `t_settings` (`setting_key`, `setting_value`, `description`) VALUES
('tarif_per_jam', '5000', 'Tarif parkir per jam dalam Rupiah'),
('total_slot', '20', 'Total slot parkir yang tersedia');
```

**ATAU** jika ingin menggunakan password hash yang sudah ada di `admin_tables.sql`:
- Username: `admin`
- Password: `admin123`

⚠️ **PENTING**: Setelah login pertama kali, segera ubah password di halaman Pengaturan!

### 4. Akses Admin Panel

1. Buka browser
2. Akses: `http://localhost:8000/admin_login.php`
3. Login dengan:
   - Username: `admin`
   - Password: `admin123` (atau password yang Anda set)

## Fitur Admin Panel

### 1. Dashboard (`admin_dashboard.php`)
- Statistik real-time: Total slot, terisi, kosong
- Pendapatan hari ini dan bulan ini
- Transaksi hari ini
- Daftar parkir aktif
- Quick actions

### 2. Data Parkir (`admin_data.php`)
- Lihat semua data parkir
- Filter berdasarkan status (terisi/kosong)
- Filter berdasarkan tanggal
- Pencarian nama/plat nomor
- Pagination
- Statistik data

### 3. Pengaturan (`admin_settings.php`)
- Ubah tarif parkir per jam
- Ubah total slot parkir
- Ubah password admin
- Informasi sistem

## File-file Admin

- `admin_login.php` - Halaman login admin
- `admin_dashboard.php` - Dashboard admin
- `admin_data.php` - Data dan laporan parkir
- `admin_settings.php` - Pengaturan sistem
- `admin_logout.php` - Logout admin
- `admin_check.php` - Helper untuk cek session
- `admin_navbar.php` - Navigation bar admin
- `admin.css` - Stylesheet admin panel
- `config.php` - Konfigurasi database (shared)

## Keamanan

1. **Ganti Password Default**: Segera ubah password setelah login pertama
2. **Backup Database**: Lakukan backup database secara rutin
3. **Session Security**: Session admin akan expired jika browser ditutup
4. **Password Hash**: Password disimpan dengan `password_hash()` (bcrypt)

## Troubleshooting

### Error: "Table 't_admin' doesn't exist"
- Pastikan file `admin_tables.sql` sudah di-import

### Error: "Access denied" saat login
- Pastikan password hash sudah benar
- Generate password hash baru dengan `generate_admin_password.php`

### Error: "Column 'biaya' doesn't exist"
- Jalankan query: `ALTER TABLE t_kendaraan ADD COLUMN biaya decimal(10,2) DEFAULT NULL AFTER waktu_keluar;`

### Biaya tidak tersimpan saat keluar parkir
- Pastikan kolom `biaya` sudah ada di tabel `t_kendaraan`
- Pastikan `keluarparkir.php` sudah di-update

## Catatan

- Admin panel menggunakan session PHP untuk authentication
- Password disimpan dengan bcrypt hashing
- Semua query menggunakan prepared statements untuk keamanan
- Admin panel responsive untuk mobile dan desktop

