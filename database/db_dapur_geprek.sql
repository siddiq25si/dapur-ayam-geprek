-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_dapur_geprek
CREATE DATABASE IF NOT EXISTS `db_dapur_geprek` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_dapur_geprek`;

-- Dumping structure for table db_dapur_geprek.cache
DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.cache: ~2 rows (approximately)

-- Dumping structure for table db_dapur_geprek.cache_locks
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.cache_locks: ~0 rows (approximately)

-- Dumping structure for table db_dapur_geprek.detail_pesanan
DROP TABLE IF EXISTS `detail_pesanan`;
CREATE TABLE IF NOT EXISTS `detail_pesanan` (
  `id_detail` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pesanan` bigint unsigned NOT NULL,
  `id_menu` bigint unsigned NOT NULL,
  `jumlah` int NOT NULL,
  `harga_satuan` int NOT NULL,
  `subtotal` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `detail_pesanan_id_pesanan_foreign` (`id_pesanan`),
  KEY `detail_pesanan_id_menu_foreign` (`id_menu`),
  CONSTRAINT `detail_pesanan_id_menu_foreign` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`) ON DELETE CASCADE,
  CONSTRAINT `detail_pesanan_id_pesanan_foreign` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.detail_pesanan: ~2 rows (approximately)
INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_menu`, `jumlah`, `harga_satuan`, `subtotal`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, 1, 18000, 18000, '2026-11-27 11:03:48', '2026-11-27 11:03:48'),
	(2, 1, 6, 1, 5000, 5000, '2026-11-27 11:03:48', '2026-11-27 11:03:48'),
	(3, 1, 5, 1, 8000, 8000, '2026-11-27 11:03:48', '2026-11-27 11:03:48');

-- Dumping structure for table db_dapur_geprek.failed_jobs
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table db_dapur_geprek.galeri_katering
DROP TABLE IF EXISTS `galeri_katering`;
CREATE TABLE IF NOT EXISTS `galeri_katering` (
  `id_galeri` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul_foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_galeri`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.galeri_katering: ~2 rows (approximately)
INSERT INTO `galeri_katering` (`id_galeri`, `judul_foto`, `file_foto`, `created_at`, `updated_at`) VALUES
	(3, 'Menu Dapur Ayam Geprek', 'galeri/zdrYewqIxtIFpdled58ZtsDEHYktT7gRuaZNNjSL.png', '2026-12-06 23:03:41', '2026-12-06 23:03:41');

-- Dumping structure for table db_dapur_geprek.jobs
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.jobs: ~0 rows (approximately)

-- Dumping structure for table db_dapur_geprek.job_batches
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.job_batches: ~0 rows (approximately)

-- Dumping structure for table db_dapur_geprek.menu
DROP TABLE IF EXISTS `menu`;
CREATE TABLE IF NOT EXISTS `menu` (
  `id_menu` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_menu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_menu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int NOT NULL,
  `stok_porsi` int NOT NULL DEFAULT '0',
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_menu` enum('Tersedia','Habis') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tersedia',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_menu`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.menu: ~6 rows (approximately)
INSERT INTO `menu` (`id_menu`, `nama_menu`, `kategori_menu`, `harga`, `stok_porsi`, `deskripsi`, `foto`, `status_menu`, `created_at`, `updated_at`, `is_active`) VALUES
	(1, 'Paket Kotak Ayam Geprek Original', 'Paket Kotak', 18000, 99, 'Nasi putih hangat, ayam geprek krispi sambal bawang khas (Level 1-5), lalapan segar, dan tahu/tempe goreng.', 'menu/ohvDjxQbcUsgncYVFal7e88fOz2mqLKJQzuNVrF4.jpg', 'Tersedia', '2026-11-27 06:53:42', '2026-12-06 23:16:11', 0),
	(2, 'Paket Kotak Ayam Geprek Mozzarella', 'Paket Kotak', 24000, 75, 'Ayam geprek pedas gurih dengan lelehan keju mozzarella bakar di atasnya, lengkap dengan nasi dan lalapan.', 'menu/6YRVy9gszxxFrbwSvtitDVuceMaSDfdPqVaDVVqN.jpg', 'Tersedia', '2026-11-27 06:53:42', '2026-12-06 23:16:11', 0),
	(3, 'Paket Kotak Ayam Geprek Sambal Matah', 'Paket Kotak', 20000, 80, 'Perpaduan ayam geprek renyah dengan irisan segar sambal matah kecombrang khas Bali.', 'menu/vbahiAtZ4y3biqIjxazp0wPTHmHRqLkN32UIq2uS.jpg', 'Tersedia', '2026-11-27 06:53:42', '2026-12-06 23:16:11', 0),
	(4, 'Paket Tumpeng Mini Ayam Geprek', 'Paket Acara', 32000, 40, 'Nasi kuning tumpeng mini dengan lauk ayam geprek suwir pedas, perkedel, telur balado, dan urap sayur.', 'menu/MSEnhhJCeJbWxgFYiyhzUafMTuqCXSO5ZfKmUeNA.jpg', 'Tersedia', '2026-11-27 06:53:42', '2026-12-06 23:16:11', 0),
	(5, 'Tahu & Tempe Geprek Krispi (Isi 4)', 'Lauk Tambahan', 8000, 119, 'Tahu dan tempe goreng tepung krispi digeprek dengan sambal bawang pedas.', 'menu/d1dHhjpX2ErvKwDv54jIql1kIhg7R3PBwFQZbTGp.jpg', 'Tersedia', '2026-11-27 06:53:42', '2026-12-06 23:16:11', 0),
	(6, 'Es Teh Manis', 'Minuman', 5000, 149, 'Teh manis dingin segar pelepas dahaga.', 'menu/qiRD4wc7f5wxhFxAQInVNxJVjIawzbLR7guC2iv5.jpg', 'Tersedia', '2026-11-27 06:53:42', '2026-12-06 23:16:11', 1),
	(7, 'Jeruk Peras Cup', 'Minuman', 7000, 150, 'Minuman segar berkualitas', 'menu/4IiGw6cPR3zE7mzCHyyfj4EjaH2xQ1jiOBJGCKbE.jpg', 'Tersedia', '2026-11-27 09:18:25', '2026-12-06 23:16:11', 0),
	(8, 'Paket 1 (Nasi, Ayam Geprek Original, Es Teh Manis)', 'Paket Hemat', 18000, 25, 'Paket hemat lengkap nasi putih hangat, ayam geprek original sambal bawang, dan es teh manis segar.', 'menu/1uxF4fewWodo6vRvfTaWn1pNQyFJyF6Olzkb4QJO.png', 'Tersedia', '2026-12-06 23:16:11', '2026-12-07 00:02:19', 1),
	(9, 'Paket 2 (Nasi, Ayam Geprek Mozzarella, Es Jeruk)', 'Paket Hemat', 23000, 25, 'Paket komplit nasi putih, ayam geprek lelehan keju mozzarella, dan es jeruk segar.', 'menu/BUkLJdt1dl4BxmvKwzIprqvdV0qviwnQz2mI0NzV.png', 'Tersedia', '2026-12-06 23:16:11', '2026-12-07 00:02:01', 1),
	(10, 'Nasi Ayam Geprek Original', 'Paket Geprek', 15000, 25, 'Ayam goreng krispi dengan sambal bawang khas, disajikan dengan nasi hangat, timun, dan selada segar.', 'menu/Rhz97ltm0J33WdU4EmJrMgsncm0vCc2CEaItWigr.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-07 00:01:37', 1),
	(11, 'Nasi Ayam Geprek Sambal Ijo', 'Paket Geprek', 16000, 25, 'Ayam geprek krispi berpadu sambal cabai hijau segar yang gurih dan pedas nikmat.', 'menu/7pnzAVXaHGEj2mcsN5VPBQ2qAHvnvtlkzX5qk34r.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-07 00:01:20', 1),
	(12, 'Nasi Ayam Geprek Mozzarella', 'Paket Geprek', 20000, 25, 'Ayam geprek pedas gurih dengan topping lelehan keju mozzarella panggang yang lumer.', 'menu/K2imHgYgkfKvsdOmvfPtAa4AJSDVvlngpXQBq7RQ.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-07 00:01:06', 1),
	(13, 'Nasi Ayam Geprek Kremes', 'Paket Geprek', 17000, 25, 'Nasi hangat dengan ayam geprek sambal bawang ditambah taburan kremesan renyah gurih.', 'menu/N4erMzxu9aF9ayFIVQ24X5JAME7JFPD97YpEZrGa.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-07 00:00:54', 1),
	(14, 'Nasi Telur Geprek Krispi', 'Paket Geprek', 12000, 25, 'Telur dadar krispi digeprek dengan sambal bawang dadak dan nasi putih hangat.', 'menu/33n2ENWrCdoGu4L1cBnIQBSISdRiWmc3UZEhbjkH.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-07 00:00:40', 1),
	(15, 'Kulit Ayam Crispy', 'Lauk Tambahan', 10000, 25, 'Kulit ayam goreng tepung super renyah dan gurih.', 'menu/6aEbhxLSLY31vLIcV7IKVebTkbEw41agB45JQ60o.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-07 00:00:25', 1),
	(16, 'Tempe Mendoan', 'Lauk Tambahan', 8000, 25, 'Tempe mendoan hangat digoreng garing di luar dan lembut di dalam.', 'menu/YsqjhHc9vgjOhyMJYK126YZhLW8FskZc1mvkJSAD.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-07 00:00:15', 1),
	(17, 'Tahu Crispy', 'Lauk Tambahan', 8000, 25, 'Potongan tahu goreng renyah cocok sebagai pendamping makan.', 'menu/zvcI3RVF1SklvjfdeIpLYjIuMAbCHe0MpXoIaE6w.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-07 00:00:06', 1),
	(18, 'Telur Dadar / Ceplok', 'Lauk Tambahan', 5000, 25, 'Pilihan telur dadar gurih atau telur mata sapi.', 'menu/SSm46hA0KEz4M4NRZxTkOpPL4xH9F3HxHsqU2hHh.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-06 23:59:56', 1),
	(19, 'Es Jeruk Segar', 'Minuman', 7000, 25, 'Perasan jeruk asli dingin yang manis dan menyegarkan.', 'menu/Ay6KhSR4XxgkNG7iBXNZGtKvYKibnp43RPMrEHeg.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-06 23:58:25', 1),
	(20, 'Es Lemon Tea', 'Minuman', 8000, 25, 'Perpaduan teh pilihan dan kesegaran perasan lemon.', 'menu/vLtT4ovwoQbDcUXYJty8pmgJP27mGj1dk6joyFE3.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-06 23:58:17', 1),
	(21, 'Air Mineral', 'Minuman', 4000, 25, 'Air mineral kemasan dingin/normal.', 'menu/9Kpkn9IFijqoNsfk1ocrsDTRM6qQvQNNDYFYVwpl.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-06 23:58:06', 1),
	(22, 'Nasi Putih', 'Add On', 4000, 25, 'Tambahan 1 porsi nasi putih hangat tabur bawang goreng.', 'menu/sFhuKFjjqSQ9pb240B9pr4nbObKAY0DxWomiUkWn.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-06 23:57:50', 1),
	(23, 'Ekstra Sambal Bawang / Ijo', 'Add On', 3000, 25, 'Tambahan porsi sambal ulek dadakan pilihan (bawang atau cabai hijau).', 'menu/KvoiItge4JdlmYISE6gD4viOMIgfvnjyUiwbQu5X.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-06 23:57:41', 1),
	(24, 'Ekstra Kremesan', 'Add On', 3000, 25, 'Tambahan taburan kremesan renyah khas Dapur Ayam Geprek.', 'menu/GrMx6Xfm3WLp1CYquhxFc1C6MNXH1JUsnDaKlrDp.jpg', 'Tersedia', '2026-12-06 23:16:11', '2026-12-06 23:57:26', 1);

-- Dumping structure for table db_dapur_geprek.migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.migrations: ~0 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_11_16_005728_create_pelanggan_table', 1),
	(5, '2026_11_16_005734_create_menu_table', 1),
	(6, '2026_11_16_005742_create_pesanan_table', 1),
	(7, '2026_11_16_005749_create_detail_pesanan_table', 1),
	(8, '2026_11_16_005754_create_pembayaran_table', 1),
	(9, '2026_11_16_005758_create_pengaturan_web_table', 1),
	(10, '2026_11_27_140239_create_galeri_katerings_table', 2),
	(11, '2026_12_07_061053_add_is_active_to_menu_table', 3);

-- Dumping structure for table db_dapur_geprek.password_reset_tokens
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table db_dapur_geprek.pelanggan
DROP TABLE IF EXISTS `pelanggan`;
CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id_pelanggan` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pelanggan`),
  KEY `pelanggan_id_user_foreign` (`id_user`),
  CONSTRAINT `pelanggan_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.pelanggan: ~0 rows (approximately)
INSERT INTO `pelanggan` (`id_pelanggan`, `id_user`, `no_hp`, `alamat`, `created_at`, `updated_at`) VALUES
	(1, 2, '081234567890', 'Jl. Umban Sari No. 15, Rumbai, Pekanbaru', '2026-11-27 06:53:42', '2026-11-27 06:53:42'),
	(2, 3, '0812345678', 'Jl kayangan Belakang Pos Polisi', '2026-11-27 09:56:44', '2026-11-27 11:03:48');

-- Dumping structure for table db_dapur_geprek.pembayaran
DROP TABLE IF EXISTS `pembayaran`;
CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id_pembayaran` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pesanan` bigint unsigned NOT NULL,
  `tanggal_bayar` datetime NOT NULL,
  `jumlah_bayar` int NOT NULL,
  `bukti_transfer` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_verifikasi` enum('Menunggu Verifikasi','Terverifikasi','Ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu Verifikasi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pembayaran`),
  KEY `pembayaran_id_pesanan_foreign` (`id_pesanan`),
  CONSTRAINT `pembayaran_id_pesanan_foreign` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.pembayaran: ~0 rows (approximately)
INSERT INTO `pembayaran` (`id_pembayaran`, `id_pesanan`, `tanggal_bayar`, `jumlah_bayar`, `bukti_transfer`, `status_verifikasi`, `created_at`, `updated_at`) VALUES
	(1, 1, '2026-11-27 18:04:35', 31000, 'pembayaran/uXL78P7gahH9LSTqnEc3J8V0aOD6ozNfQiVB5XhU.jpg', 'Terverifikasi', '2026-11-27 11:04:35', '2026-11-27 11:05:03');

-- Dumping structure for table db_dapur_geprek.pengaturan_web
DROP TABLE IF EXISTS `pengaturan_web`;
CREATE TABLE IF NOT EXISTS `pengaturan_web` (
  `id_pengaturan` bigint unsigned NOT NULL AUTO_INCREMENT,
  `jam_buka` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_whatsapp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_halal` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tersertifikasi Halal',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pengaturan`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.pengaturan_web: ~0 rows (approximately)
INSERT INTO `pengaturan_web` (`id_pengaturan`, `jam_buka`, `no_whatsapp`, `status_halal`, `created_at`, `updated_at`) VALUES
	(1, '08:00 - 20:00 WIB (Setiap Hari)', '6281234567890', 'Tersertifikasi Halal MUI', '2026-11-27 06:53:42', '2026-11-27 06:53:42');

-- Dumping structure for table db_dapur_geprek.pesanan
DROP TABLE IF EXISTS `pesanan`;
CREATE TABLE IF NOT EXISTS `pesanan` (
  `id_pesanan` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pelanggan` bigint unsigned NOT NULL,
  `tanggal_pesan` datetime NOT NULL,
  `tanggal_pengantaran` datetime NOT NULL,
  `alamat_pengantaran` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_harga` int NOT NULL,
  `status_pesanan` enum('Menunggu Konfirmasi','Sedang Dimasak','Dalam Pengiriman','Selesai','Dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu Konfirmasi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_pesanan`),
  KEY `pesanan_id_pelanggan_foreign` (`id_pelanggan`),
  CONSTRAINT `pesanan_id_pelanggan_foreign` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.pesanan: ~0 rows (approximately)
INSERT INTO `pesanan` (`id_pesanan`, `id_pelanggan`, `tanggal_pesan`, `tanggal_pengantaran`, `alamat_pengantaran`, `total_harga`, `status_pesanan`, `created_at`, `updated_at`) VALUES
	(1, 2, '2026-11-27 18:03:48', '2026-11-29 13:00:00', 'Jl kayangan Belakang Pos Polisi', 31000, 'Selesai', '2026-11-27 11:03:48', '2026-11-27 11:05:43');

-- Dumping structure for table db_dapur_geprek.sessions
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.sessions: ~2 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('Cokn7WKPaQlDk8GB9frkW3Ro937iACX92lnKPim0', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ6NVM2Rk5XWmxURGVMVXpxb051UkJKVXFibHdMN3VaOENzUU1ENjUwIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvcGVzYW5hbiIsInJvdXRlIjoiYWRtaW4ucGVzYW5hbi5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfYWRtaW4iOiJiMzA5ZjU2ZmEzYTMzYWM2MmMxNzUzODEwYmExZDRmZDQ1MzYyMTE4Njg5ZjIxNDVhOWUzMzE1MjMxMmM3ZDBiIn0=', 1796627533),
	('j9DkoirDD2AkHgkIsATVxZtPooieOCX3ShLPdpJs', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9818', 'eyJfdG9rZW4iOiJpcGg3WUh2RTVxWlMxOTd4clhDYU1vZ3hPdHdTZDJGT0FNdTVkZlRlIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796621015),
	('oTb28nIv8S5RZhEX9CTLEw2WSozrA6o7sDJFKRUY', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.148.0 Chrome/150.0.7871.250 Electron/43.8.10 Safari/537.36', 'eyJfdG9rZW4iOiJIRlVXelQ5S3BySFFtZXJnOHVjQ1VHU1JtZ3FiZHM3bnRzNkYzNFNmIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwia2VyYW5qYW5nIjpbXSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2NoZWNrb3V0In0sInBhc3N3b3JkX2hhc2hfYWRtaW4iOiJiMzA5ZjU2ZmEzYTMzYWM2MmMxNzUzODEwYmExZDRmZDQ1MzYyMTE4Njg5ZjIxNDVhOWUzMzE1MjMxMmM3ZDBiIn0=', 1796624517);

-- Dumping structure for table db_dapur_geprek.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','pelanggan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pelanggan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_dapur_geprek.users: ~2 rows (approximately)
INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
	(1, 'Admin Dapur Geprek', 'admin@dapurgeprek.com', '$2y$12$CeVMnDSaLXwrGdpMOvzTUuFEEy1PAO6RobyKUXgxZFLJCxyKAc.mO', 'admin', '2026-11-27 06:53:42', '2026-11-27 06:53:42'),
	(2, 'Budi Santoso', 'budi@gmail.com', '$2y$12$nNCSAfW4FKtBVwAy1CsMx.Yae2pqTjmCXFgAnybr5lU2yiuSVnlVe', 'pelanggan', '2026-11-27 06:53:42', '2026-11-27 06:53:42'),
	(3, 'Dapa', 'dapa@gmail.com', '$2y$12$okdzZFBx0KIVpaCDDljN3el8jJklmrEFpXcULdvgl5aGyLY.62WDa', 'pelanggan', '2026-11-27 09:56:44', '2026-11-27 09:56:44');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
