-- Kaganga: skema dan data contoh. Impor lewat phpMyAdmin atau: mysql -u root < kaganga_db.sql
-- PENTING: semua data materi di bawah hanya CONTOH. Periksa kebenarannya (ke penutur
-- atau dosen Bahasa Lampung) sebelum dipakai sebagai materi sungguhan.

CREATE DATABASE IF NOT EXISTS kaganga_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kaganga_db;

CREATE TABLE pengguna (
  id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('pengguna','admin') NOT NULL DEFAULT 'pengguna',
  token VARCHAR(80) NULL,
  INDEX (token)
);

CREATE TABLE huruf (
  id_huruf INT AUTO_INCREMENT PRIMARY KEY,
  aksara VARCHAR(10) NULL,
  nama_huruf VARCHAR(30) NOT NULL,
  bunyi VARCHAR(20) NOT NULL,
  contoh_kata VARCHAR(100) NULL,
  gambar VARCHAR(255) NULL,
  gambar_langkah VARCHAR(255) NULL,
  audio VARCHAR(255) NULL
);

CREATE TABLE kata (
  id_kata INT AUTO_INCREMENT PRIMARY KEY,
  kata_lampung VARCHAR(100) NOT NULL,
  tulisan_aksara VARCHAR(255) NULL,
  arti VARCHAR(150) NOT NULL,
  kategori VARCHAR(50) NULL,
  gambar VARCHAR(255) NULL,
  audio VARCHAR(255) NULL
);

CREATE TABLE kalimat (
  id_kalimat INT AUTO_INCREMENT PRIMARY KEY,
  kalimat_lampung VARCHAR(255) NOT NULL,
  terjemahan VARCHAR(255) NOT NULL,
  pengecoh_1 VARCHAR(255) NULL,
  pengecoh_2 VARCHAR(255) NULL,
  pengecoh_3 VARCHAR(255) NULL
);

CREATE TABLE soal_ujian (
  id_soal INT AUTO_INCREMENT PRIMARY KEY,
  jenis VARCHAR(20) NOT NULL,
  pertanyaan VARCHAR(255) NOT NULL,
  pilihan_a VARCHAR(150) NOT NULL,
  pilihan_b VARCHAR(150) NOT NULL,
  pilihan_c VARCHAR(150) NOT NULL,
  pilihan_d VARCHAR(150) NOT NULL,
  jawaban_benar ENUM('a','b','c','d') NOT NULL
);

CREATE TABLE skor (
  id_skor INT AUTO_INCREMENT PRIMARY KEY,
  id_pengguna INT NOT NULL,
  jenis ENUM('kuis','ujian') NOT NULL,
  nilai INT NOT NULL,
  status ENUM('lulus','belum') NOT NULL DEFAULT 'belum',
  tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
);

CREATE TABLE latihan_menulis (  -- dipakai pada tahap lanjutan (modul Belajar menulis)
  id_latihan INT AUTO_INCREMENT PRIMARY KEY,
  id_pengguna INT NOT NULL,
  id_huruf INT NOT NULL,
  nilai INT NOT NULL,
  tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE,
  FOREIGN KEY (id_huruf) REFERENCES huruf(id_huruf) ON DELETE CASCADE
);

-- 20 huruf induk. Kolom gambar menunjuk ke public/uploads/huruf/<nama>.png
-- (sementara berisi gambar pengganti bertuliskan latin; ganti dengan gambar aksara asli).
INSERT INTO huruf (nama_huruf, bunyi, contoh_kata, gambar) VALUES
('Ka','ka',NULL,'huruf/ka.png'),('Ga','ga',NULL,'huruf/ga.png'),('Nga','nga',NULL,'huruf/nga.png'),
('Pa','pa','pekon','huruf/pa.png'),('Ba','ba',NULL,'huruf/ba.png'),('Ma','ma','mak','huruf/ma.png'),
('Ta','ta',NULL,'huruf/ta.png'),('Da','da',NULL,'huruf/da.png'),('Na','na',NULL,'huruf/na.png'),
('Ca','ca',NULL,'huruf/ca.png'),('Ja','ja',NULL,'huruf/ja.png'),('Nya','nya','nyak','huruf/nya.png'),
('Ya','ya',NULL,'huruf/ya.png'),('A','a',NULL,'huruf/a.png'),('La','la','lamban','huruf/la.png'),
('Ra','ra',NULL,'huruf/ra.png'),('Sa','sa',NULL,'huruf/sa.png'),('Wa','wa','way','huruf/wa.png'),
('Ha','ha',NULL,'huruf/ha.png'),('Gha','gha',NULL,'huruf/gha.png');

-- Kosakata contoh (gambar pengganti di public/uploads/kata/).
INSERT INTO kata (kata_lampung, arti, kategori, gambar) VALUES
('lamban','rumah','benda','kata/lamban.png'),
('way','air','benda','kata/way.png'),
('pekon','desa','tempat','kata/pekon.png'),
('mengan','makan','kerja','kata/mengan.png'),
('nyak','saya','kata ganti','kata/nyak.png'),
('niku','kamu','kata ganti','kata/niku.png'),
('mak','tidak','penanda',NULL),
('kupi','kopi','benda',NULL);

-- Kalimat contoh. Pengecoh diisi dengan terjemahan kalimat lain.
INSERT INTO kalimat (kalimat_lampung, terjemahan, pengecoh_1, pengecoh_2, pengecoh_3) VALUES
('Nyak mengan','Saya makan','Kamu makan','Saya tidak makan','Rumah saya'),
('Niku mengan','Kamu makan','Saya makan','Saya tidak makan','Rumah saya'),
('Mak nyak mengan','Saya tidak makan','Saya makan','Kamu makan','Rumah saya'),
('Lamban nyak','Rumah saya','Saya makan','Kamu makan','Saya tidak makan');
