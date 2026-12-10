CREATE DATABASE IF NOT EXISTS rumah_makan_arif
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE rumah_makan_arif;

DROP TABLE IF EXISTS menu;

CREATE TABLE menu (
    id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_menu VARCHAR(150) NOT NULL,
    kategori  VARCHAR(100) NOT NULL,
    harga     INT UNSIGNED NOT NULL,
    stok      INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
);

INSERT INTO menu (nama_menu, kategori, harga, stok) VALUES
('Nasi Goreng Spesial', 'Makanan Berat', 18000, 15),
('Ayam Bakar Madu', 'Makanan Berat', 22000, 10),
('Soto Ayam Lamongan', 'Makanan Berkuah', 15000, 12),
('Es Teh Manis', 'Minuman', 5000, 30),
('Es Jeruk Peras', 'Minuman', 7000, 0);

