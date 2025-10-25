-- Membuat database (kalau belum ada)
CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

-- Membuat tabel utama
CREATE TABLE perpustakaan (
  id_buku INT(11) AUTO_INCREMENT PRIMARY KEY,
  penulis VARCHAR(100) NOT NULL,
  deskripsi TEXT NOT NULL
);

-- Tambahkan contoh data
INSERT INTO perpustakaan (penulis, deskripsi) VALUES
('Andi Pratama', 'Panduan dasar pemrograman PHP untuk pemula.'),
('Sinta Lestari', 'Membahas tentang jaringan komputer modern.'),
('Dewi Anggraini', 'Buku panduan belajar MySQL dan manajemen basis data.');