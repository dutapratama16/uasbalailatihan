SET NAMES utf8mb4;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pelatihan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(120) NOT NULL,
    bidang ENUM('Menjahit', 'Las', 'Komputer') NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tempat VARCHAR(120) NOT NULL,
    kuota INT UNSIGNED NOT NULL,
    terdaftar INT UNSIGNED NOT NULL DEFAULT 0,
    CHECK (terdaftar <= kuota)
) ENGINE=InnoDB;

CREATE TABLE tim (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    peran VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

INSERT INTO pelatihan (nama, bidang, tanggal_mulai, tempat, kuota, terdaftar) VALUES
('Menjahit Dasar A', 'Menjahit', CURDATE() - INTERVAL 30 DAY, 'Ruang Praktik 1', 15, 12),
('Las Dasar A', 'Las', CURDATE() - INTERVAL 14 DAY, 'Bengkel Las', 12, 12),
('Komputer Perkantoran A', 'Komputer', CURDATE() - INTERVAL 7 DAY, 'Lab Komputer', 20, 18),
('Pola Busana Pemula', 'Menjahit', CURDATE() + INTERVAL 3 DAY, 'Ruang Praktik 1', 15, 9),
('Pengelasan MIG Pemula', 'Las', CURDATE() + INTERVAL 8 DAY, 'Bengkel Las', 12, 12),
('Microsoft Office Dasar', 'Komputer', CURDATE() + INTERVAL 12 DAY, 'Lab Komputer', 20, 14),
('Menjahit Produk Rumah', 'Menjahit', CURDATE() + INTERVAL 20 DAY, 'Ruang Praktik 2', 15, 0),
('Las Fabrikasi Ringan', 'Las', CURDATE() + INTERVAL 27 DAY, 'Bengkel Las', 12, 4),
('Komputer Administrasi', 'Komputer', CURDATE() + INTERVAL 35 DAY, 'Lab Komputer', 20, 20),
('Desain Busana Sederhana', 'Menjahit', CURDATE() + INTERVAL 45 DAY, 'Ruang Praktik 2', 15, 2);

INSERT INTO tim (nama, peran) VALUES
('Sinta Pratama', 'Pengelola balai'),
('Dewi Anggraini', 'Instruktur Menjahit'),
('Budi Santoso', 'Instruktur Las'),
('Raka Wijaya', 'Instruktur Komputer');
