# Sistem Peminjaman Barang

Project PHP native untuk tugas aplikasi web dinamis. Aplikasi ini menyediakan login/logout berbasis session, role admin/user, CRUD data barang, dan pengelolaan peminjaman barang.

## Akun Demo

- Admin: `admin` / `admin123`
- User: `user` / `user123`

## Cara Menjalankan

1. Import `database.sql` ke MySQL/MariaDB.
2. Sesuaikan konfigurasi database di `config/database.php`.
3. Jalankan melalui server PHP/Apache, misalnya `http://localhost/`.

## Fitur

- Login dan logout menggunakan session.
- Role admin dan user.
- CRUD data barang untuk admin.
- Pembuatan, pembaruan status, dan penghapusan data peminjaman.
- Query menggunakan prepared statement PDO.
- Password disimpan dengan hash.
- Validasi input wajib di sisi server.
