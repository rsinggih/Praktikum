-- Soal 1: buat database dan tabel
CREATE DATABASE IF NOT EXISTS db_praktikum;
USE db_praktikum;

CREATE TABLE IF NOT EXISTS matakuliah (
    kode_mk        VARCHAR(10)  NOT NULL,
    nama_mk        VARCHAR(100) NOT NULL,
    sks            INT          NOT NULL,
    semester       INT          NOT NULL,
    jenis          ENUM('Wajib','Pilihan') NOT NULL,
    dosen_pengampu VARCHAR(50)  NOT NULL,
    PRIMARY KEY (kode_mk),
    CONSTRAINT chk_sks CHECK (sks BETWEEN 1 AND 4),
    CONSTRAINT chk_semester CHECK (semester BETWEEN 1 AND 8)
);

-- Soal 2: 8 data dari 3 semester berbeda (1, 3, 5)
INSERT INTO matakuliah (kode_mk, nama_mk, sks, semester, jenis, dosen_pengampu) VALUES
('IF101', 'Algoritma dan Pemrograman', 3, 1, 'Wajib',   'Budi Santoso'),
('IF102', 'Pengantar Teknologi Informasi', 2, 1, 'Wajib', 'Siti Aminah'),
('IF103', 'Matematika Diskrit', 3, 1, 'Wajib',          'Agus Prasetyo'),
('IF301', 'Basis Data', 3, 3, 'Wajib',                  'Dewi Lestari'),
('IF302', 'Struktur Data', 3, 3, 'Wajib',               'Budi Santoso'),
('IF303', 'Desain Antarmuka Pengguna', 2, 3, 'Pilihan', 'Rina Wulandari'),
('IF501', 'Pemrograman Web', 4, 5, 'Wajib',             'Agus Prasetyo'),
('IF502', 'Keamanan Informasi', 2, 5, 'Pilihan',        'Dewi Lestari');