# Panduan Menjalankan Website Monitoring Parkir

## Persyaratan
- PHP (versi 7.4 atau lebih baru)
- MySQL/MariaDB
- Web Server (XAMPP, WAMP, atau PHP built-in server)

## Cara 1: Menggunakan XAMPP (Disarankan untuk Windows)

### Langkah 1: Install XAMPP
1. Download XAMPP dari https://www.apachefriends.org/
2. Install XAMPP di komputer Anda
3. Jalankan XAMPP Control Panel

### Langkah 2: Setup Database
1. Buka XAMPP Control Panel
2. Start **Apache** dan **MySQL**
3. Buka browser dan akses: `http://localhost/phpmyadmin`
4. Buat database baru dengan nama: `db_parkir`
5. Import file `db_parkir.sql` yang ada di folder parent:
   - Klik database `db_parkir`
   - Pilih tab "Import"
   - Klik "Choose File" dan pilih file `db_parkir.sql`
   - Klik "Go"

### Langkah 3: Konfigurasi Koneksi Database
1. Edit file `getkendaraan.php` dan `kirimdata.php`
2. Ubah konfigurasi database:
   ```php
   $servername = "localhost";  // atau "127.0.0.1"
   $username = "root";
   $password = "";  // kosongkan jika default XAMPP
   $dbname = "db_parkir";
   ```

### Langkah 4: Menjalankan Website
1. Copy folder `parkir` ke folder `C:\xampp\htdocs\`
2. Buka browser dan akses: `http://localhost/parkir/`
3. Website akan otomatis refresh setiap 1 detik untuk menampilkan status parkir

## Cara 2: Menggunakan PHP Built-in Server

### Langkah 1: Setup Database
1. Pastikan MySQL sudah berjalan
2. Import database `db_parkir.sql` ke MySQL Anda
3. Edit konfigurasi database di `getkendaraan.php` dan `kirimdata.php`

### Langkah 2: Menjalankan Server
1. Buka Command Prompt atau PowerShell
2. Masuk ke folder project:
   ```bash
   cd C:\Users\Zaky\Downloads\monitoringparkir-main\monitoringparkir-main\php\php\parkir
   ```
3. Jalankan PHP server:
   ```bash
   php -S localhost:8000
   ```

### Langkah 3: Akses Website
- Buka browser dan akses: `http://localhost:8000`

## Catatan Penting

1. **Konfigurasi Database**: 
   - File `getkendaraan.php` dan `kirimdata.php` saat ini menggunakan IP `192.168.145.154`
   - Untuk development lokal, ubah menjadi `localhost` atau `127.0.0.1`

2. **Struktur Database**:
   - Database: `db_parkir`
   - Tabel: `t_kendaraan` dengan kolom:
     - `id` (int, primary key)
     - `id_sensor` (int)
     - `status` (int: 0 = kosong, 1 = terisi)

3. **Fitur Website**:
   - Menampilkan status parkir real-time
   - Auto-refresh setiap 1 detik
   - Mendukung 4 sensor parkir (id_sensor 1-4)

## Troubleshooting

- **Error koneksi database**: Pastikan MySQL berjalan dan konfigurasi database benar
- **Halaman tidak muncul**: Pastikan Apache/PHP server berjalan
- **Data tidak muncul**: Pastikan database sudah di-import dan tabel `t_kendaraan` ada

