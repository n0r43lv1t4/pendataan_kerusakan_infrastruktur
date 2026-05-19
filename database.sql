-- DATABASE SISTEM PENDATAAN KERUSAKAN INFRASTRUKTUR PIDIE
CREATE DATABASE IF NOT EXISTS db_pidie_infrastruktur CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_pidie_infrastruktur;

-- Tabel User
CREATE TABLE `user` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `level` enum('Admin','Petugas','Pimpinan') NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample users (password: admin, petugas, pimpinan)
INSERT INTO `user` VALUES
(1, 'admin', MD5('admin'), 'Administrator Utama', 'Admin', NOW()),
(2, 'petugas', MD5('petugas'), 'Petugas Lapangan', 'Petugas', NOW()),
(3, 'pimpinan', MD5('pimpinan'), 'Kepala Dinas PUPR', 'Pimpinan', NOW());

-- Tabel Kecamatan
CREATE TABLE `kecamatan` (
  `id_kecamatan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kecamatan` varchar(100) NOT NULL,
  PRIMARY KEY (`id_kecamatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kecamatan` (`nama_kecamatan`) VALUES
('Batee'),
('Delima'),
('Geulumpang Baro'),
('Geulumpang Tiga'),
('Geumpang Mila'),
('Grong-grong'),
('Indra Jaya'),
('Kembang Tanjong'),
('Kota Sigli'),
('Mane'),
('Mila'),
('Muara Tiga'),
('Mutiara Barat'),
('Mutiara Timur'),
('Padang Tiji'),
('Peukan Baro'),
('Pidie'),
('Sakti'),
('Simpang Tiga'),
('Tangse'),
('Tiro'),
('Titue Keumala (Titeue)'),
('Peukan Tiro');

-- Tabel Infrastruktur
CREATE TABLE `infrastruktur` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `nama_infrastruktur` varchar(200) NOT NULL,
  `jenis_infrastruktur` enum('Jalan','Jembatan','Sekolah','Rumah','Rumah sakit','Kantor','Tempat Ibadah','Fasilitas umum') NOT NULL,
  `lokasi` text NOT NULL,
  `desa` varchar(100) NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `latitude` varchar(20) DEFAULT NULL,
  `longitude` varchar(20) DEFAULT NULL,
  `tingkat_kerusakan` enum('Ringan','Sedang','Berat') NOT NULL,
  `status_perbaikan` enum('Rusak','Dalam perbaikan','Selesai') NOT NULL,
  `tahun_anggaran` year(4) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `keterangan` text,
  -- Data Pemilik Rumah (untuk jenis_infrastruktur = 'Rumah')
  `no_kk` varchar(20) DEFAULT NULL,
  `nama_kepala_keluarga` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `jumlah_anggota_keluarga` int(11) DEFAULT NULL,
  `status_kepemilikan` enum('Milik sendiri','Sewa','Kontrak','Lainnya') DEFAULT NULL,
  `alamat_lengkap` text DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data
INSERT INTO `infrastruktur` VALUES
(1, '2024-03-01', 'Jalan Lintas Pidie', 'Jalan', 'Jln Meureudu-Barat Daya', 'Meureudu', 'Pidie', '5.15', '96.25', 'Berat', 'Rusak', 2024, NULL, 'Longsor pasca hujan deras', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NOW()),
(2, '2024-03-05', 'SDN 1 Grong Grong', 'Sekolah', 'Jln Sekolah Dasar', 'Grong Grong', 'Grong Grong', NULL, NULL, 'Sedang', 'Dalam perbaikan', 2024, NULL, 'Retak dinding', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, NOW());
