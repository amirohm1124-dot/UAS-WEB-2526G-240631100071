CREATE DATABASE IF NOT EXISTS db_buku;

USE db_buku;

CREATE TABLE buku (
id INT AUTO_INCREMENT PRIMARY KEY,
judul VARCHAR(100),
penulis VARCHAR(100),
penerbit VARCHAR(100),
tahun INT
);

INSERT INTO buku (judul, penulis, penerbit, tahun)
VALUES
('Laskar Pelangi','Andrea Hirata','Bentang Pustaka',2005),
('Bumi','Tere Liye','Gramedia',2014),
('Negeri 5 Menara','Ahmad Fuadi','Gramedia',2009),
('Ayat-Ayat Cinta','Habiburrahman El Shirazy','Republika',2004),
('Dilan 1990','Pidi Baiq','Pastel Books',2014);