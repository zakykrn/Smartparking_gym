-- Menambahkan kolom metode_pembayaran ke tabel t_kendaraan
-- Jalankan query ini di phpMyAdmin atau MySQL

ALTER TABLE `t_kendaraan` 
ADD COLUMN `metode_pembayaran` VARCHAR(20) DEFAULT NULL AFTER `biaya`;

-- Metode pembayaran yang tersedia:
-- 'tunai' - Pembayaran tunai
-- 'kartu_debit' - Kartu Debit
-- 'kartu_kredit' - Kartu Kredit  
-- 'e_wallet' - E-Wallet (GoPay, OVO, DANA, dll)

