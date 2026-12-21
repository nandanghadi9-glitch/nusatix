CREATE DATABASE IF NOT EXISTS nusatix;
USE nusatix;
CREATE TABLE destinasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  kuota INT UNSIGNED NOT NULL,
  gambar VARCHAR(100) NOT NULL
);
CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  destinasi_id INT NOT NULL,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  telepon VARCHAR(20) NOT NULL,
  jumlah INT UNSIGNED NOT NULL,
  total BIGINT NOT NULL,
  bukti VARCHAR(100) NOT NULL,
  status ENUM('Menunggu Verifikasi','Lunas','Ditolak') NOT NULL DEFAULT 'Menunggu Verifikasi',
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (destinasi_id) REFERENCES destinasi(id)
);
INSERT INTO destinasi (nama,harga,kuota,gambar) VALUES
('Candi Borobudur',50000,100,'borobudur.svg'),
('Pantai Kuta Sunset Festival',75000,150,'kuta.svg'),
('Kawah Bromo',35000,80,'bromo.svg');
