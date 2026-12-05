CREATE DATABASE db_praktikum;
USE db_praktikum; 

CREATE TABLE matakuliah (
    kode_mk VARCHAR(10) PRIMARY KEY,
    nama_mk VARCHAR(100),
    sks INT,
    semester INT,
    jenis ENUM('Wajib', 'Pilihan'),
    dosen_pengampu VARCHAR(50)
);

INSERT INTO matakuliah
(kode_mk, nama_mk, sks, semester, jenis, dosen_pengampu)
VALUES
('IF101', 'Algoritma dan Pemrograman', 3, 1, 'Wajib', 'Budi Santoso'),
('IF102', 'Pengantar Teknologi Informasi', 3, 1, 'Wajib', 'Andi Wijaya'),
('IF103', 'Matematika Dasar', 2, 1, 'Wajib', 'Siti Aminah'),
('IF201', 'Basis Data', 3, 2, 'Wajib', 'Dewi Lestari'),
('IF202', 'Pemrograman Web', 2, 2, 'Wajib', 'Rudi Hartono'),
('IF203', 'Sistem Operasi', 3, 2, 'Wajib', 'Agus Setiawan'),
('IF301', 'Jaringan Komputer', 3, 3, 'Wajib', 'Dedi Kurniawan'),
('IF302', 'Desain Antarmuka Pengguna', 2, 3, 'Pilihan', 'Maya Putri');

SELECT * FROM matakuliah
ORDER BY semester ASC, kode_mk ASC;