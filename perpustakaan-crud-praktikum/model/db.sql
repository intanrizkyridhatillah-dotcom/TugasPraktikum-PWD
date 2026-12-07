CREATE DATABASE IF NOT EXISTS perpustakaan_praktikum;
USE perpustakaan_praktikum;

CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(120) NOT NULL,
    edisi VARCHAR(50) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO buku (judul, penulis, edisi, stok, gambar) VALUES
('Dasar-Dasar Pemrograman Web', 'Rizky Pratama', 'Edisi 2 (2025)', 10, NULL),
('Struktur Data & Algoritma', 'Ilyas Rifqi', 'Edisi 3 (2024)', 7, NULL),
('Sistem Basis Data', 'Intan Rizky', 'Edisi 1 (2026)', 6, NULL);