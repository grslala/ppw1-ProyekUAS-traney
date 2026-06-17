-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table db_pencatat_keuangan.anggaran
DROP TABLE IF EXISTS `anggaran`;
CREATE TABLE IF NOT EXISTS `anggaran` (
  `id_anggaran` int unsigned NOT NULL AUTO_INCREMENT,
  `id_pengguna` int unsigned NOT NULL,
  `id_kategori` int unsigned NOT NULL,
  `bulan` int NOT NULL,
  `tahun` int NOT NULL,
  `nominal_target` decimal(15,2) NOT NULL,
  PRIMARY KEY (`id_anggaran`),
  KEY `anggaran_id_kategori_foreign` (`id_kategori`),
  KEY `anggaran_id_pengguna_foreign` (`id_pengguna`),
  CONSTRAINT `anggaran_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`),
  CONSTRAINT `anggaran_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_pencatat_keuangan.anggaran: ~3 rows (approximately)
INSERT INTO `anggaran` (`id_anggaran`, `id_pengguna`, `id_kategori`, `bulan`, `tahun`, `nominal_target`) VALUES
	(1, 1, 1, 6, 2026, 1500000.00),
	(2, 1, 2, 6, 2026, 500000.00),
	(3, 1, 4, 6, 2026, 300000.00);

-- Dumping structure for function db_pencatat_keuangan.cek_saldo_cukup
DROP FUNCTION IF EXISTS `cek_saldo_cukup`;
DELIMITER //
CREATE FUNCTION `cek_saldo_cukup`(id_dompet INT, jumlah DECIMAL(15,2)) RETURNS tinyint(1)
    DETERMINISTIC
BEGIN
    DECLARE saldo_sekarang DECIMAL(15,2);
    SELECT `saldo_saat_ini` INTO saldo_sekarang FROM `Sumber_Dana` WHERE `id_sumber` = id_dompet;
    RETURN (saldo_sekarang >= jumlah);
END//
DELIMITER ;

-- Dumping structure for table db_pencatat_keuangan.kategori
DROP TABLE IF EXISTS `kategori`;
CREATE TABLE IF NOT EXISTS `kategori` (
  `id_kategori` int unsigned NOT NULL AUTO_INCREMENT,
  `id_pengguna` int unsigned NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `jenis` varchar(20) NOT NULL,
  `warna` varchar(7) DEFAULT NULL,
  PRIMARY KEY (`id_kategori`),
  KEY `fk_kategori_pengguna` (`id_pengguna`),
  CONSTRAINT `fk_kategori_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_pencatat_keuangan.kategori: ~5 rows (approximately)
INSERT INTO `kategori` (`id_kategori`, `id_pengguna`, `nama_kategori`, `jenis`, `warna`) VALUES
	(1, 1, 'Makanan', 'Pengeluaran', '#FFA9CB'),
	(2, 1, 'Transportasi', 'Pengeluaran', '#FAEDA6'),
	(3, 1, 'Lain-lain', 'Pengeluaran', '#D2B3D6'),
	(4, 1, 'Hiburan', 'Pengeluaran', '#B5DCEB'),
	(5, 1, 'Uang Bulanan', 'Pemasukan', '#C8E777'),
	(11, 1, 'Harian', 'Pengeluaran', '#B5DCEB');

-- Dumping structure for table db_pencatat_keuangan.pengguna
DROP TABLE IF EXISTS `pengguna`;
CREATE TABLE IF NOT EXISTS `pengguna` (
  `id_pengguna` int unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id_pengguna`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_pencatat_keuangan.pengguna: ~0 rows (approximately)
INSERT INTO `pengguna` (`id_pengguna`, `nama`, `email`, `password`) VALUES
	(1, 'Grisella Aurelia', 'grisella@example.com', 'password_sementara_123'),
	(3, 'Sella', 'sella@gmail.com', '123456');

-- Dumping structure for table db_pencatat_keuangan.sumber_dana
DROP TABLE IF EXISTS `sumber_dana`;
CREATE TABLE IF NOT EXISTS `sumber_dana` (
  `id_sumber` int unsigned NOT NULL AUTO_INCREMENT,
  `id_pengguna` int unsigned NOT NULL,
  `nama_sumber` varchar(50) NOT NULL,
  `saldo_saat_ini` decimal(15,2) NOT NULL,
  PRIMARY KEY (`id_sumber`),
  KEY `sumber_dana_id_pengguna_foreign` (`id_pengguna`),
  CONSTRAINT `sumber_dana_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_pencatat_keuangan.sumber_dana: ~3 rows (approximately)
INSERT INTO `sumber_dana` (`id_sumber`, `id_pengguna`, `nama_sumber`, `saldo_saat_ini`) VALUES
	(1, 1, 'BCA', 4910000.00),
	(2, 1, 'GoPay', 65000.00),
	(3, 1, 'Uang Tunai', 35000.00);

-- Dumping structure for function db_pencatat_keuangan.total_pengeluaran_kategori
DROP FUNCTION IF EXISTS `total_pengeluaran_kategori`;
DELIMITER //
CREATE FUNCTION `total_pengeluaran_kategori`(id_kat INT) RETURNS decimal(15,2)
    DETERMINISTIC
BEGIN
    DECLARE total DECIMAL(15,2);
    SELECT SUM(nominal) INTO total FROM `Transaksi` 
    WHERE `id_kategori` = id_kat 
      AND MONTH(`tanggal_transaksi`) = MONTH(CURRENT_DATE()) 
      AND YEAR(`tanggal_transaksi`) = YEAR(CURRENT_DATE());
    RETURN IFNULL(total, 0);
END//
DELIMITER ;

-- Dumping structure for table db_pencatat_keuangan.transaksi
DROP TABLE IF EXISTS `transaksi`;
CREATE TABLE IF NOT EXISTS `transaksi` (
  `id_transaksi` int unsigned NOT NULL AUTO_INCREMENT,
  `id_pengguna` int unsigned NOT NULL,
  `id_kategori` int unsigned NOT NULL,
  `id_sumber` int unsigned NOT NULL,
  `tanggal_transaksi` datetime NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `deskripsi` text NOT NULL,
  PRIMARY KEY (`id_transaksi`),
  KEY `transaksi_id_pengguna_foreign` (`id_pengguna`),
  KEY `transaksi_id_sumber_foreign` (`id_sumber`),
  KEY `transaksi_id_kategori_foreign` (`id_kategori`),
  CONSTRAINT `transaksi_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`),
  CONSTRAINT `transaksi_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`),
  CONSTRAINT `transaksi_id_sumber_foreign` FOREIGN KEY (`id_sumber`) REFERENCES `sumber_dana` (`id_sumber`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_pencatat_keuangan.transaksi: ~7 rows (approximately)
INSERT INTO `transaksi` (`id_transaksi`, `id_pengguna`, `id_kategori`, `id_sumber`, `tanggal_transaksi`, `nominal`, `deskripsi`) VALUES
	(1, 1, 5, 1, '2026-05-25 00:00:00', 4500000.00, 'Gaji Bulan Mei'),
	(2, 1, 1, 2, '2026-05-28 00:00:00', 120000.00, 'Makan malam bersama teman'),
	(3, 1, 3, 1, '2026-06-02 00:00:00', 350000.00, 'Bayar tagihan listrik dan WiFi'),
	(4, 1, 2, 3, '2026-06-05 00:00:00', 40000.00, 'Isi bensin motor'),
	(5, 1, 1, 2, '2026-06-10 00:00:00', 85000.00, 'Belanja cemilan minimarket'),
	(6, 1, 4, 1, '2026-06-12 00:00:00', 150000.00, 'Beli tiket konser online'),
	(7, 1, 1, 3, '2026-06-14 00:00:00', 25000.00, 'Makan siang soto ayam'),
	(11, 1, 2, 1, '2026-06-16 13:17:10', 50000.00, 'Beli Bensin'),
	(13, 1, 1, 1, '2026-06-17 00:00:00', 20000.00, 'makan penyetan'),
	(14, 1, 11, 1, '2026-06-17 00:00:00', 20000.00, 'laundry');

-- Dumping structure for view db_pencatat_keuangan.v_riwayat_transaksi
DROP VIEW IF EXISTS `v_riwayat_transaksi`;
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_riwayat_transaksi` (
	`id_transaksi` INT UNSIGNED NOT NULL,
	`tanggal_transaksi` DATETIME NOT NULL,
	`nominal` DECIMAL(15,2) NOT NULL,
	`nama_kategori` VARCHAR(1) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`jenis` VARCHAR(1) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`nama_sumber` VARCHAR(1) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`deskripsi` TEXT NOT NULL COLLATE 'utf8mb4_0900_ai_ci'
) ENGINE=MyISAM;

-- Dumping structure for view db_pencatat_keuangan.v_status_dompet
DROP VIEW IF EXISTS `v_status_dompet`;
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_status_dompet` (
	`id_sumber` INT UNSIGNED NOT NULL,
	`nama_sumber` VARCHAR(1) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`saldo_saat_ini` DECIMAL(15,2) NOT NULL
) ENGINE=MyISAM;

-- Dumping structure for trigger db_pencatat_keuangan.after_delete_transaksi
DROP TRIGGER IF EXISTS `after_delete_transaksi`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `after_delete_transaksi` AFTER DELETE ON `transaksi` FOR EACH ROW BEGIN
    DECLARE jenis_kat VARCHAR(20);
    SELECT jenis INTO jenis_kat FROM `Kategori` WHERE `id_kategori` = OLD.id_kategori;
    
    IF jenis_kat = 'Pemasukan' THEN
        UPDATE `Sumber_Dana` SET `saldo_saat_ini` = `saldo_saat_ini` - OLD.nominal WHERE `id_sumber` = OLD.id_sumber;
    ELSE
        UPDATE `Sumber_Dana` SET `saldo_saat_ini` = `saldo_saat_ini` + OLD.nominal WHERE `id_sumber` = OLD.id_sumber;
    END IF;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db_pencatat_keuangan.after_insert_transaksi
DROP TRIGGER IF EXISTS `after_insert_transaksi`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `after_insert_transaksi` AFTER INSERT ON `transaksi` FOR EACH ROW BEGIN
    -- Ambil jenis kategori apakah Pemasukan atau Pengeluaran
    DECLARE jenis_kat VARCHAR(20);
    SELECT jenis INTO jenis_kat FROM `Kategori` WHERE `id_kategori` = NEW.id_kategori;
    
    IF jenis_kat = 'Pemasukan' THEN
        UPDATE `Sumber_Dana` SET `saldo_saat_ini` = `saldo_saat_ini` + NEW.nominal WHERE `id_sumber` = NEW.id_sumber;
    ELSE
        UPDATE `Sumber_Dana` SET `saldo_saat_ini` = `saldo_saat_ini` - NEW.nominal WHERE `id_sumber` = NEW.id_sumber;
    END IF;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger db_pencatat_keuangan.after_update_transaksi
DROP TRIGGER IF EXISTS `after_update_transaksi`;
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `after_update_transaksi` AFTER UPDATE ON `transaksi` FOR EACH ROW BEGIN
    DECLARE jenis_kat VARCHAR(20);
    SELECT jenis INTO jenis_kat FROM `Kategori` WHERE `id_kategori` = NEW.id_kategori;
    
    -- Kembalikan saldo ke kondisi sebelum transaksi lama
    IF jenis_kat = 'Pemasukan' THEN
        UPDATE `Sumber_Dana` SET `saldo_saat_ini` = `saldo_saat_ini` - OLD.nominal WHERE `id_sumber` = OLD.id_sumber;
        UPDATE `Sumber_Dana` SET `saldo_saat_ini` = `saldo_saat_ini` + NEW.nominal WHERE `id_sumber` = NEW.id_sumber;
    ELSE
        UPDATE `Sumber_Dana` SET `saldo_saat_ini` = `saldo_saat_ini` + OLD.nominal WHERE `id_sumber` = OLD.id_sumber;
        UPDATE `Sumber_Dana` SET `saldo_saat_ini` = `saldo_saat_ini` - NEW.nominal WHERE `id_sumber` = NEW.id_sumber;
    END IF;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_riwayat_transaksi`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_riwayat_transaksi` AS select `t`.`id_transaksi` AS `id_transaksi`,`t`.`tanggal_transaksi` AS `tanggal_transaksi`,`t`.`nominal` AS `nominal`,`k`.`nama_kategori` AS `nama_kategori`,`k`.`jenis` AS `jenis`,`s`.`nama_sumber` AS `nama_sumber`,`t`.`deskripsi` AS `deskripsi` from ((`transaksi` `t` join `kategori` `k` on((`t`.`id_kategori` = `k`.`id_kategori`))) join `sumber_dana` `s` on((`t`.`id_sumber` = `s`.`id_sumber`)));

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_status_dompet`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_status_dompet` AS select `sumber_dana`.`id_sumber` AS `id_sumber`,`sumber_dana`.`nama_sumber` AS `nama_sumber`,`sumber_dana`.`saldo_saat_ini` AS `saldo_saat_ini` from `sumber_dana`;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;

