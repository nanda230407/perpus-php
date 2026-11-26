# Sistem Informasi Perpustakaan (PHP Native)

Project CRUD dasar untuk praktikum Basis Data. Teknologi: PHP Native 8+, PDO, MySQL/MariaDB, Bootstrap 5.

## Fitur
- **Buku:** daftar + pencarian judul/pengarang, tambah, edit, hapus.
- **Peminjaman:** daftar transaksi dengan `INNER JOIN`, filter status dan penanda keterlambatan, tambah peminjaman, proses pengembalian, hapus transaksi.
- Validasi input, prepared statement PDO, token CSRF, pesan flash, dan transaksi database.
- Stok buku berkurang saat dipinjam dan bertambah saat dikembalikan. Peminjaman mengunci baris buku dengan `SELECT ... FOR UPDATE`.

## Persyaratan
- XAMPP atau Laragon
- PHP 8.1+ dengan ekstensi `pdo_mysql`
- MySQL/MariaDB
- Browser

## Cara menjalankan (XAMPP)
1. Ekstrak folder `perpus-php` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, lalu impor file `database/db_perpustakaan.sql`.
5. Periksa pengaturan koneksi di `config/config.php` (default XAMPP: host `127.0.0.1`, user `root`, password kosong).
6. Buka `http://localhost/perpus-php/`.

## Cara menjalankan (Laragon)
1. Ekstrak folder project ke folder `C:\laragon\www\perpus-php`.
2. Jalankan Apache/Nginx dan MySQL.
3. Impor `database/db_perpustakaan.sql` melalui phpMyAdmin atau HeidiSQL.
4. Sesuaikan `BASE_URL` dan konfigurasi database pada `config/config.php`.
5. Buka `http://localhost/perpus-php/`.

## Struktur folder
```text
perpus-php/
├── assets/css/style.css
├── buku/
│   ├── _form.php
│   ├── edit.php
│   ├── hapus.php
│   ├── index.php
│   └── tambah.php
├── config/config.php
├── database/db_perpustakaan.sql
├── includes/
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── peminjaman/
│   ├── hapus.php
│   ├── index.php
│   ├── kembalikan.php
│   └── tambah.php
└── index.php
```

## Catatan
- ID buku memakai format `Bxxx`, ID anggota memakai format `Axxx`.
- Data contoh sudah disediakan pada file SQL.
- Bootstrap dimuat dari CDN sehingga koneksi internet diperlukan untuk tampilan Bootstrap.
- Jangan unggah password database atau file rahasia ke repository publik.
