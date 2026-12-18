CREATE DATABASE IF NOT EXISTS db_beautycare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_beautycare;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(100) NOT NULL,
 email VARCHAR(120) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kategori (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama_kategori VARCHAR(100) NOT NULL UNIQUE,
 deskripsi TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE layanan (
 id INT AUTO_INCREMENT PRIMARY KEY,
 kategori_id INT NOT NULL,
 nama_layanan VARCHAR(120) NOT NULL,
 deskripsi TEXT NULL,
 harga DECIMAL(12,2) NOT NULL DEFAULT 0,
 gambar VARCHAR(255) NULL,
 aktif TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_layanan_kategori FOREIGN KEY(kategori_id) REFERENCES kategori(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE booking (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 tanggal DATE NOT NULL,
 jam TIME NOT NULL,
 status ENUM('Pending','Diproses','Selesai','Dibatalkan') NOT NULL DEFAULT 'Pending',
 total_harga DECIMAL(12,2) NOT NULL DEFAULT 0,
 catatan TEXT NULL,
 foto_referensi VARCHAR(255) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_booking_user FOREIGN KEY(user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE detail_booking (
 id INT AUTO_INCREMENT PRIMARY KEY,
 booking_id INT NOT NULL,
 layanan_id INT NOT NULL,
 harga DECIMAL(12,2) NOT NULL,
 CONSTRAINT fk_detail_booking FOREIGN KEY(booking_id) REFERENCES booking(id) ON UPDATE CASCADE ON DELETE CASCADE,
 CONSTRAINT fk_detail_layanan FOREIGN KEY(layanan_id) REFERENCES layanan(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO kategori(nama_kategori,deskripsi) VALUES
('Perawatan Rambut','Layanan perawatan dan penataan rambut'),
('Perawatan Wajah','Layanan perawatan wajah'),
('Nail Art','Perawatan kuku tangan dan kaki');

INSERT INTO layanan(kategori_id,nama_layanan,deskripsi,harga) VALUES
(1,'Haircut & Styling','Potong dan tata rambut sesuai gaya pilihan.',75000),
(1,'Hair Spa','Perawatan rambut untuk membantu rambut terasa lebih lembut.',120000),
(2,'Basic Facial','Perawatan wajah dasar untuk membersihkan kulit.',150000),
(3,'Manicure','Perawatan dan merapikan kuku tangan.',85000);
