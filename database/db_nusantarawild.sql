-- ============================================================
--  NusantaraWild — Database MySQL / MariaDB
--  Database : db_nusantarawild
--  Import   : phpMyAdmin > Import, atau
--             mysql -u root -p < db_nusantarawild.sql
--  Akun demo (GANTI setelah login pertama):
--    admin : admin@nusantarawild.test / admin123
--    user  : budi@example.com         / user123
-- ============================================================

CREATE DATABASE IF NOT EXISTS `db_nusantarawild`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_nusantarawild`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `booking`;
DROP TABLE IF EXISTS `kontak`;
DROP TABLE IF EXISTS `staf`;
DROP TABLE IF EXISTS `destinasi`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- users
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama`           VARCHAR(100) NOT NULL,
  `email`          VARCHAR(150) NOT NULL,
  `no_hp`          VARCHAR(20)  DEFAULT NULL,
  `provinsi`       VARCHAR(60)  DEFAULT NULL,
  `password`       VARCHAR(255) NOT NULL,
  `role`           ENUM('user','admin') NOT NULL DEFAULT 'user',
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `created_at`     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- destinasi
-- ------------------------------------------------------------
CREATE TABLE `destinasi` (
  `id`                 INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama`               VARCHAR(120) NOT NULL,
  `lokasi`             VARCHAR(150) NOT NULL,
  `kategori`           ENUM('Pantai','Gunung','Hutan','Bahari','Danau','Taman Nasional') NOT NULL,
  `harga`              INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Harga tiket per orang (Rupiah)',
  `rating`             DECIMAL(2,1) NOT NULL DEFAULT 0.0,
  `terbaik_dikunjungi` VARCHAR(100) DEFAULT NULL,
  `deskripsi`          TEXT NOT NULL,
  `foto`               VARCHAR(255) DEFAULT NULL COMMENT 'Nama file di public/images/destinasi',
  `created_at`         TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`         TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_destinasi_kategori` (`kategori`),
  KEY `idx_destinasi_rating` (`rating`),
  CONSTRAINT `chk_destinasi_rating` CHECK (`rating` >= 0 AND `rating` <= 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- booking
-- ------------------------------------------------------------
CREATE TABLE `booking` (
  `id_booking`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_booking`      VARCHAR(12) NOT NULL,
  `id_user`           INT UNSIGNED DEFAULT NULL COMMENT 'NULL = pemesan tamu (belum login)',
  `id_destinasi`      INT UNSIGNED NOT NULL,
  `lokasi`            VARCHAR(150) DEFAULT NULL COMMENT 'Salinan lokasi saat pemesanan',
  `nama_pemesan`      VARCHAR(100) NOT NULL,
  `email`             VARCHAR(150) NOT NULL,
  `tanggal_kunjungan` DATE NOT NULL,
  `jumlah_orang`      SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `metode_pembayaran` ENUM('Transfer Bank','QRIS','Virtual Account','Kartu Kredit') NOT NULL DEFAULT 'Transfer Bank',
  `catatan`           TEXT DEFAULT NULL,
  `total_harga`       BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `status`            ENUM('Menunggu','Dikonfirmasi','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
  `created_at`        TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_booking`),
  UNIQUE KEY `uq_booking_kode` (`kode_booking`),
  KEY `idx_booking_user` (`id_user`),
  KEY `idx_booking_destinasi` (`id_destinasi`),
  KEY `idx_booking_status` (`status`),
  KEY `idx_booking_tanggal` (`tanggal_kunjungan`),
  CONSTRAINT `fk_booking_user`
    FOREIGN KEY (`id_user`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_booking_destinasi`
    FOREIGN KEY (`id_destinasi`) REFERENCES `destinasi` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `chk_booking_jumlah` CHECK (`jumlah_orang` BETWEEN 1 AND 50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- kontak (pesan dari formulir "Hubungi Kami")
-- ------------------------------------------------------------
CREATE TABLE `kontak` (
  `id_kontak` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama`      VARCHAR(100) NOT NULL,
  `email`     VARCHAR(150) NOT NULL,
  `no_hp`     VARCHAR(20)  DEFAULT NULL,
  `subjek`    VARCHAR(150) NOT NULL,
  `kategori`  ENUM('Informasi Destinasi','Pemesanan & Tiket','Kemitraan','Saran & Masukan','Lainnya') NOT NULL DEFAULT 'Lainnya',
  `pesan`     TEXT NOT NULL,
  `tanggal`   TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kontak`),
  KEY `idx_kontak_tanggal` (`tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- staf
-- ------------------------------------------------------------
CREATE TABLE `staf` (
  `id_staf`   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_staf` VARCHAR(100) NOT NULL,
  `jabatan`   VARCHAR(100) NOT NULL,
  `email`     VARCHAR(150) DEFAULT NULL,
  `no_hp`     VARCHAR(20)  DEFAULT NULL,
  `foto`      VARCHAR(255) DEFAULT NULL COMMENT 'Nama file di public/images/staf',
  `deskripsi` TEXT DEFAULT NULL,
  PRIMARY KEY (`id_staf`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  DATA AWAL
-- ============================================================

INSERT INTO `users` (`id`,`nama`,`email`,`no_hp`,`provinsi`,`password`,`role`) VALUES
(1,'Administrator','admin@nusantarawild.test','081200000001','DKI Jakarta','$2y$10$7Hg6ATvwsOv7SeWwth7/1uDrj8NT8.8TpC/.MkTCVWRl92qTBDVqy','admin'),
(2,'Budi Santoso','budi@example.com','081200000002','Jawa Barat','$2y$10$MPnPlnWCnoZ46WXWYhk9YuYWtinbYZ9ItD/scO7xPA55DDCKdG0QO','user'),
(3,'Siti Aminah','siti@example.com','081200000003','Jawa Timur','$2y$10$MPnPlnWCnoZ46WXWYhk9YuYWtinbYZ9ItD/scO7xPA55DDCKdG0QO','user');

-- Catatan: id 10-13, 17, 18 mengikuti data di website lama.
-- id 1-6 adalah data contoh tambahan; silakan ubah dari panel admin.
INSERT INTO `destinasi` (`id`,`nama`,`lokasi`,`kategori`,`harga`,`rating`,`terbaik_dikunjungi`,`deskripsi`,`foto`) VALUES
(1,'Gunung Bromo','Jawa Timur','Gunung',35000,4.8,'April - Oktober','Lautan pasir, kawah aktif, dan matahari terbit dari Penanjakan menjadikan Bromo salah satu panorama gunung paling ikonik di Indonesia.','bromo.jpg'),
(2,'Danau Toba','Sumatera Utara','Danau',50000,4.7,'Juni - September','Danau vulkanik terbesar di Asia Tenggara dengan Pulau Samosir di tengahnya dan budaya Batak yang masih terjaga.','danau-toba.jpg'),
(3,'Green Canyon','Pangandaran, Jawa Barat','Bahari',150000,4.6,'Mei - Oktober','Susuri sungai berair hijau toska di antara tebing batu dan stalaktit, lalu berenang di sela-sela dinding ngarai yang sempit.','green-canyon.jpg'),
(4,'Pantai Lombok','Nusa Tenggara Barat','Pantai',75000,4.7,'Mei - September','Pantai berpasir lembut dengan air jernih dan ombak bersahabat, cocok untuk berenang, berselancar, dan menikmati senja.','lombok.jpg'),
(5,'Gunung Ciremai','Kuningan, Jawa Barat','Gunung',45000,4.5,'Mei - September','Gunung tertinggi di Jawa Barat dengan jalur pendakian menantang dan hamparan lautan awan dari puncaknya.','gunung-ciremai.jpg'),
(6,'Hutan Pinus dan Danau','Jawa Barat','Hutan',25000,4.4,'Sepanjang tahun','Hutan pinus yang rindang di tepi danau tenang, tempat yang pas untuk berkemah, piknik keluarga, dan fotografi.','hutan-pinus.jpg'),
(10,'Raja Ampat','Papua Barat','Bahari',1500000,4.9,'Oktober - April','Surga keanekaragaman hayati laut dunia: ratusan pulau karang, ribuan jenis ikan, dan spot selam kelas dunia.','raja-ampat.jpg'),
(11,'Wakatobi','Sulawesi Tenggara','Bahari',900000,4.9,'Maret - November','Taman nasional laut dengan terumbu karang yang sangat terjaga, destinasi favorit para penyelam dan pecinta snorkeling.','wakatobi.jpg'),
(12,'Kawah Ijen','Jawa Timur','Gunung',200000,4.7,'April - Oktober','Dikenal dengan api biru yang menyala di malam hari dan danau kawah berwarna tosca yang memukau.','kawah-ijen.jpg'),
(13,'Lembah Harau','Sumatera Barat','Taman Nasional',30000,4.8,'Mei - September','Lembah dengan tebing granit menjulang dan air terjun di sela-selanya, cocok untuk berkemah dan panjat tebing.','lembah-harau.jpg'),
(17,'Curug Ngelay','Jawa Barat','Gunung',100000,4.5,'Mei - Oktober','Air terjun bertingkat yang sejuk di tengah hutan, tempat nyaman untuk berkemah dan menikmati suasana alam yang tenang.','curug-ngelay.jpg'),
(18,'Pemandian Air Panas Ciater Subang','Subang, Jawa Barat','Gunung',120000,4.8,'Sepanjang tahun','Pemandian air panas alami di lereng Tangkuban Parahu yang menawarkan relaksasi dengan udara pegunungan yang segar.',NULL);

INSERT INTO `booking`
(`id_booking`,`kode_booking`,`id_user`,`id_destinasi`,`lokasi`,`nama_pemesan`,`email`,`tanggal_kunjungan`,`jumlah_orang`,`metode_pembayaran`,`catatan`,`total_harga`,`status`) VALUES
(1,'NW7A21C9',2,1,'Jawa Timur','Budi Santoso','budi@example.com','2027-01-10',4,'QRIS','Berangkat dini hari untuk melihat matahari terbit.',140000,'Dikonfirmasi'),
(2,'NW3F8B10',2,10,'Papua Barat','Budi Santoso','budi@example.com','2027-03-05',2,'Transfer Bank',NULL,3000000,'Menunggu'),
(3,'NW90D4E2',3,12,'Jawa Timur','Siti Aminah','siti@example.com','2026-11-20',3,'Virtual Account','Ada satu peserta vegetarian.',600000,'Selesai'),
(4,'NW1C5A77',NULL,4,'Nusa Tenggara Barat','Rina Wulandari','rina@example.com','2027-02-14',2,'Kartu Kredit',NULL,150000,'Dibatalkan');

INSERT INTO `kontak` (`id_kontak`,`nama`,`email`,`no_hp`,`subjek`,`kategori`,`pesan`) VALUES
(1,'Andi Pratama','andi@example.com','081311112222','Tanya paket ke Raja Ampat','Informasi Destinasi','Halo, apakah tersedia paket perjalanan ke Raja Ampat untuk rombongan 10 orang pada bulan Maret?'),
(2,'Dewi Lestari','dewi@example.com','081322223333','Kerja sama homestay','Kemitraan','Kami pengelola homestay di sekitar Lembah Harau dan tertarik untuk bekerja sama dengan NusantaraWild.'),
(3,'Rudi Hartono','rudi@example.com','081333334444','Saran fitur ulasan','Saran & Masukan','Sebaiknya ditambahkan fitur ulasan dan foto dari pengunjung di setiap halaman destinasi.');

INSERT INTO `staf` (`id_staf`,`nama_staf`,`jabatan`,`email`,`no_hp`,`foto`,`deskripsi`) VALUES
(1,'Fajar','CEO & Founder','fajar@nusantarawild.test',NULL,NULL,'Pecinta alam dan entrepreneur berpengalaman di industri pariwisata.'),
(2,'Raffifah','Head of Content','raffifah@nusantarawild.test',NULL,'raffifah.jpg','Fotografer dan penulis perjalanan yang telah mengunjungi ratusan destinasi.'),
(3,'Dadan Ramdani','CTO','dadanramdani@gmail.com','082246659712','dadan-ramdani.jpg','Software engineer dengan passion pada teknologi untuk pariwisata berkelanjutan.'),
(4,'Nadia','Community Manager',NULL,NULL,NULL,'Mengelola komunitas wisatawan aktif di seluruh Indonesia.');

ALTER TABLE `users`     AUTO_INCREMENT = 100;
ALTER TABLE `destinasi` AUTO_INCREMENT = 100;
ALTER TABLE `booking`   AUTO_INCREMENT = 100;
ALTER TABLE `kontak`    AUTO_INCREMENT = 100;
ALTER TABLE `staf`      AUTO_INCREMENT = 100;
