-- CopyKuy - Modul Pengambilan | export/skema MySQL (MariaDB 10.x / MySQL 8)
CREATE DATABASE IF NOT EXISTS copykuy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE copykuy;

DROP TABLE IF EXISTS pengambilan, pembayaran, pesanan, pelanggan, pengguna;

CREATE TABLE pengguna (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  peran ENUM('admin','kasir') NOT NULL DEFAULT 'kasir'
);

CREATE TABLE pelanggan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  telepon VARCHAR(20) NULL
);

CREATE TABLE pesanan (
  id_pesanan CHAR(7) PRIMARY KEY,               -- format CK-0001
  id_pelanggan INT NOT NULL,
  nama_file VARCHAR(150) NOT NULL,
  jumlah_halaman INT NOT NULL CHECK (jumlah_halaman > 0),
  total INT NOT NULL,
  status ENUM('menunggu_pembayaran','pesanan_diterima','diproses','selesai','dibatalkan') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id)
);

CREATE TABLE pembayaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pesanan CHAR(7) NOT NULL UNIQUE,
  jumlah INT NOT NULL,
  status ENUM('belum','lunas') NOT NULL DEFAULT 'belum',
  dibayar_at DATETIME NULL,
  FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan)
);

CREATE TABLE pengambilan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pesanan CHAR(7) NOT NULL UNIQUE,           -- satu pesanan hanya sekali diambil
  nama_pengambil VARCHAR(100) NOT NULL,
  tanggal_ambil DATE NOT NULL,
  id_petugas INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan),
  FOREIGN KEY (id_petugas) REFERENCES pengguna(id)
);

-- Data awal. Login: admin / admin123  dan  kasir / kasir123
INSERT INTO pengguna (nama, username, password_hash, peran) VALUES
 ('Hilda Rizka Amrillah','admin','$2y$10$I4b3Qat3iYWJpERAWJxHJu76F0CQBKQTEnH.tOJhL4NIZSxfYpN3O','admin'),
 ('Kasir Toko','kasir','$2y$10$NttZ/ZeRn0eBVMn2wnECYuTgr6aaBPL.hobmMASyPxydqGV7M2DUO','kasir');

INSERT INTO pelanggan (id, nama, telepon) VALUES
 (1,'Rani Putri','081200000001'),(2,'Dimas Aditya','081200000002'),(3,'Salsa Nabila','081200000003'),
 (4,'Bayu Firmansyah','081200000004'),(5,'Citra Maharani','081200000005'),(6,'Eko Prasetyo','081200000006');

INSERT INTO pesanan (id_pesanan,id_pelanggan,nama_file,jumlah_halaman,total,status) VALUES
 ('CK-0001',1,'Laporan Praktikum.pdf',48,36000,'selesai'),
 ('CK-0002',2,'Proposal Skripsi.docx',92,78500,'selesai'),
 ('CK-0003',3,'Modul Statistika.pdf',30,15000,'selesai'),
 ('CK-0004',4,'Poster A3.png',2,30000,'diproses'),
 ('CK-0005',5,'Makalah Kelompok.pdf',25,12500,'selesai'),
 ('CK-0006',6,'Skripsi Bab 1-3.pdf',120,60000,'pesanan_diterima');

INSERT INTO pembayaran (id_pesanan,jumlah,status,dibayar_at) VALUES
 ('CK-0001',36000,'lunas',NOW()),('CK-0002',78500,'lunas',NOW()),('CK-0003',15000,'belum',NULL),
 ('CK-0004',30000,'lunas',NOW()),('CK-0005',12500,'lunas',NOW()),('CK-0006',60000,'belum',NULL);

INSERT INTO pengambilan (id_pesanan,nama_pengambil,tanggal_ambil,id_petugas) VALUES
 ('CK-0005','Citra Maharani',CURDATE(),1);
