-- =====================================================
-- Healtask - database (MySQL / MariaDB XAMPP)
-- Cara pakai: phpMyAdmin > Import > pilih file ini > Kirim
-- Akun demo: demo@healtask.com / demo1234
-- =====================================================
CREATE DATABASE IF NOT EXISTS healtask_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE healtask_db;
SET NAMES utf8mb4;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS riwayat_aktivitas;
DROP TABLE IF EXISTS log_kesehatan;
DROP TABLE IF EXISTS tugas;
DROP TABLE IF EXISTS rekomendasi;
DROP TABLE IF EXISTS pengguna;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE pengguna (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password VARCHAR(255) NOT NULL,
  target_air TINYINT UNSIGNED NOT NULL DEFAULT 8,
  target_aktivitas SMALLINT UNSIGNED NOT NULL DEFAULT 30,
  dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tugas (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  nama_tugas VARCHAR(150) NOT NULL,
  deskripsi TEXT NULL,
  deadline DATE NOT NULL,
  waktu TIME NULL,
  prioritas ENUM('Tinggi','Sedang','Rendah') NOT NULL DEFAULT 'Sedang',
  selesai TINYINT(1) NOT NULL DEFAULT 0,
  selesai_pada DATETIME NULL,
  dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_user_deadline (user_id, deadline),
  CONSTRAINT fk_tugas_user FOREIGN KEY (user_id) REFERENCES pengguna (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE rekomendasi (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  judul VARCHAR(100) NOT NULL,
  deskripsi VARCHAR(255) NOT NULL,
  jenis ENUM('aktivitas','air','istirahat') NOT NULL DEFAULT 'aktivitas',
  durasi_menit SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  ikon VARCHAR(16) NOT NULL DEFAULT '✨',
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE log_kesehatan (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  gelas_air TINYINT UNSIGNED NOT NULL DEFAULT 0,
  menit_aktivitas SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uk_user_tanggal (user_id, tanggal),
  CONSTRAINT fk_log_user FOREIGN KEY (user_id) REFERENCES pengguna (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE riwayat_aktivitas (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  rekomendasi_id INT UNSIGNED NULL,
  menit SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  dibuat_pada DATETIME NOT NULL,
  PRIMARY KEY (id),
  KEY idx_user_waktu (user_id, dibuat_pada),
  CONSTRAINT fk_riw_user FOREIGN KEY (user_id) REFERENCES pengguna (id) ON DELETE CASCADE,
  CONSTRAINT fk_riw_rek FOREIGN KEY (rekomendasi_id) REFERENCES rekomendasi (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Data awal: rekomendasi aktivitas ----------
INSERT INTO rekomendasi (judul, deskripsi, jenis, durasi_menit, ikon) VALUES
('Stretching Ringan', 'Lakukan peregangan selama 5–10 menit setiap 1 jam duduk.', 'aktivitas', 10, '🧘'),
('Jalan Kaki', 'Berjalan kaki selama 15–30 menit untuk meningkatkan kesehatan.', 'aktivitas', 20, '🚶'),
('Minum Air Putih', 'Penuhi target minum air sebanyak 8 gelas per hari.', 'air', 0, '💧'),
('Istirahat Cukup', 'Pastikan tidur selama 7–8 jam setiap malam.', 'istirahat', 0, '😴'),
('Napas Dalam', 'Tarik dan buang napas perlahan selama 3 menit untuk meredakan stres.', 'aktivitas', 3, '🌬️'),
('Istirahatkan Mata', 'Setiap 20 menit menatap layar, lihat objek sejauh 6 meter selama 2 menit.', 'aktivitas', 2, '👀');

-- ---------- Data demo ----------
INSERT INTO pengguna (id, nama, email, password, target_air, target_aktivitas) VALUES
(1, 'Dzikri', 'demo@healtask.com', '$2y$10$hqqJnJkiaSuVCkg5MJ.z9OoMd0.bzu82eGBUuwSFkbebbuxVg/jkm', 8, 30);

INSERT INTO tugas (user_id, nama_tugas, deskripsi, deadline, waktu, prioritas, selesai, selesai_pada) VALUES
(1, 'Baca jurnal HCI', 'Ringkas 2 jurnal untuk bahan diskusi.', CURDATE(), '09:00:00', 'Sedang', 1, NOW()),
(1, 'Latihan SQL Join', 'Kerjakan soal latihan bab 5.', CURDATE(), '11:00:00', 'Sedang', 1, NOW()),
(1, 'Rapat kelompok proyek', 'Bahas pembagian tugas minggu ini.', CURDATE(), '16:00:00', 'Tinggi', 0, NULL),
(1, 'Kirim revisi proposal', NULL, CURDATE(), '21:00:00', 'Tinggi', 0, NULL),
(1, 'Mata Kuliah Basis Data', 'Persiapan kuis ERD dan normalisasi.', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00', 'Tinggi', 0, NULL),
(1, 'Laporan Desain UI', 'Susun laporan hasil wireframe dan usability test.', DATE_ADD(CURDATE(), INTERVAL 4 DAY), NULL, 'Sedang', 0, NULL),
(1, 'Merapikan catatan kuliah', NULL, DATE_ADD(CURDATE(), INTERVAL 6 DAY), NULL, 'Rendah', 0, NULL);

INSERT INTO log_kesehatan (user_id, tanggal, gelas_air, menit_aktivitas) VALUES
(1, DATE_SUB(CURDATE(), INTERVAL 6 DAY), 5, 15),
(1, DATE_SUB(CURDATE(), INTERVAL 5 DAY), 7, 30),
(1, DATE_SUB(CURDATE(), INTERVAL 4 DAY), 8, 25),
(1, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 4, 10),
(1, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 8, 35),
(1, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 6, 20),
(1, CURDATE(), 6, 20);
