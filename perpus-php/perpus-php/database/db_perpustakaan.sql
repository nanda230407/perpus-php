CREATE DATABASE IF NOT EXISTS db_perpustakaan
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_perpustakaan;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS anggota;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE anggota (
    id_anggota CHAR(4) PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    alamat VARCHAR(100),
    tgl_daftar DATE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE buku (
    id_buku CHAR(4) PRIMARY KEY,
    judul VARCHAR(100) NOT NULL,
    pengarang VARCHAR(50) NOT NULL,
    penerbit VARCHAR(50),
    tahun_terbit INT,
    stok INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE peminjaman (
    id_pinjam INT AUTO_INCREMENT PRIMARY KEY,
    id_anggota CHAR(4) NOT NULL,
    id_buku CHAR(4) NOT NULL,
    tgl_pinjam DATE NOT NULL,
    tgl_kembali DATE,
    status ENUM('dipinjam','kembali') NOT NULL DEFAULT 'dipinjam',
    CONSTRAINT fk_peminjaman_anggota FOREIGN KEY (id_anggota)
        REFERENCES anggota(id_anggota),
    CONSTRAINT fk_peminjaman_buku FOREIGN KEY (id_buku)
        REFERENCES buku(id_buku)
) ENGINE=InnoDB;

INSERT INTO anggota (id_anggota, nama, alamat, tgl_daftar) VALUES
('A001', 'Andi Pratama', 'Jl. Kenanga 12', '2025-08-15'),
('A002', 'Siti Rahmawati', 'Jl. Melati 5', '2025-08-20'),
('A003', 'Rizky Maulana', 'Jl. Mawar 21', '2025-09-01'),
('A004', 'Dewi Lestari', 'Jl. Anggrek 8', '2025-09-10'),
('A005', 'Budi Santoso', 'Jl. Cempaka 3', '2025-10-02'),
('A006', 'Nadia Putri', 'Jl. Flamboyan 17', '2025-10-15');

INSERT INTO buku (id_buku, judul, pengarang, penerbit, tahun_terbit, stok) VALUES
('B001', 'Sistem Basis Data', 'Fathansyah', 'Informatika', 2018, 5),
('B002', 'Pemrograman Python Dasar', 'Abdul Kadir', 'Andi', 2022, 4),
('B003', 'Algoritma dan Struktur Data', 'Rinaldi Munir', 'Informatika', 2021, 3),
('B004', 'Rekayasa Perangkat Lunak', 'Rosa A.S.', 'Informatika', 2020, 2),
('B005', 'Jaringan Komputer', 'Andrew S. Tanenbaum', 'Pearson', 2021, 4),
('B006', 'Kecerdasan Buatan', 'Sri Kusumadewi', 'Graha Ilmu', 2020, 3),
('B007', 'Matematika Diskrit', 'Rinaldi Munir', 'Informatika', 2019, 7);

INSERT INTO peminjaman (id_anggota, id_buku, tgl_pinjam, tgl_kembali, status) VALUES
('A001', 'B001', DATE_SUB(CURDATE(), INTERVAL 2 DAY), NULL, 'dipinjam'),
('A002', 'B002', DATE_SUB(CURDATE(), INTERVAL 10 DAY), NULL, 'dipinjam'),
('A003', 'B003', DATE_SUB(CURDATE(), INTERVAL 4 DAY), CURDATE(), 'kembali');

UPDATE buku SET stok = stok - 1 WHERE id_buku = 'B001';
UPDATE buku SET stok = stok - 1 WHERE id_buku = 'B002';
