CREATE DATABASE IF NOT EXISTS db_logistik;
USE db_logistik;

CREATE TABLE IF NOT EXISTS jenis_barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode CHAR(1) NOT NULL UNIQUE,
    nama VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(5) NOT NULL UNIQUE,
    nama VARCHAR(255) NOT NULL,
    jenis_barang VARCHAR(100) NOT NULL,
    tanggal DATETIME NOT NULL,
    satuan VARCHAR(50) NOT NULL,
    harga DECIMAL(15,2) NOT NULL,
    stok_awal INT NOT NULL,
    stok INT NOT NULL,
    jumlah_harga DECIMAL(15,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS barang_keluar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_surat INT NOT NULL,
    tanggal DATETIME NOT NULL,
    jenis_bencana VARCHAR(255) NOT NULL,
    jenis_penanganan VARCHAR(255) NOT NULL,
    lokasi TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS detail_barang_keluar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barang_keluar_id INT,
    barang_id INT,
    jumlah INT NOT NULL,
    FOREIGN KEY (barang_keluar_id) REFERENCES barang_keluar(id) ON DELETE CASCADE,
    FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE CASCADE
);

INSERT INTO jenis_barang (kode, nama) VALUES 
('A', 'LOG. MAKANAN & PERALATAN BPBD KAB.'),
('B', 'LOG. MAKANAN BPBD PROV.'),
('C', 'LOG. MAKANAN BNPB'),
('D', 'LOG. SANDANG BPBD PROV.');

INSERT INTO jenis_barang (kode, nama) VALUES 
('A', 'LOG. MAKANAN & PERALATAN BPBD KAB.'),
('B', 'LOG. MAKANAN BPBD PROV. '),
('C', 'LOG. MAKANAN BNPB'),
('D', 'LOG. SANDANG BPBD PROV'),



