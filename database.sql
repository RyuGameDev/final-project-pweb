CREATE DATABASE IF NOT EXISTS db_peminjaman_barang
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_peminjaman_barang;

DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS barang;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(30) NOT NULL UNIQUE,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(80) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    kondisi VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    barang_id INT NOT NULL,
    jumlah INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NOT NULL,
    keperluan TEXT NOT NULL,
    status ENUM('diajukan', 'disetujui', 'ditolak', 'dikembalikan') NOT NULL DEFAULT 'diajukan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_peminjaman_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_peminjaman_barang FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (nama, username, password, role) VALUES
('Administrator', 'admin', '$2y$10$U1WFrFdRUwJFL/imfEHfcOgJUfrbU5413bdgUglCDEuO9B3VBz6Pq', 'admin'),
('User Demo', 'user', '$2y$10$dCWxUefAtckC8n/JY2g2lOS0cN72wrBFsvbFIIsXT9gOu5iJTKPWq', 'user');

INSERT INTO barang (kode_barang, nama_barang, kategori, stok, kondisi) VALUES
('BRG001', 'Proyektor Epson', 'Elektronik', 3, 'Baik'),
('BRG002', 'Kabel HDMI', 'Aksesoris', 8, 'Baik'),
('BRG003', 'Speaker Portable', 'Elektronik', 4, 'Baik'),
('BRG004', 'Tripod Kamera', 'Perlengkapan', 2, 'Rusak Ringan');

INSERT INTO peminjaman (user_id, barang_id, jumlah, tanggal_pinjam, tanggal_kembali, keperluan, status) VALUES
(2, 1, 1, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'Presentasi kelompok di kelas.', 'diajukan');
