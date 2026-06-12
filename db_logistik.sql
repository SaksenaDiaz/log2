-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Jun 2026 pada 15.05
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_logistik`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `kode` varchar(5) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `jenis_barang` varchar(100) NOT NULL,
  `tanggal` datetime NOT NULL,
  `satuan` varchar(50) NOT NULL,
  `harga` decimal(15,2) NOT NULL,
  `stok_awal` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `jumlah_harga` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`id`, `kode`, `nama`, `jenis_barang`, `tanggal`, `satuan`, `harga`, `stok_awal`, `stok`, `jumlah_harga`) VALUES
(6, 'A001', 'BERAS', 'LOG. MAKANAN &  PERALATAN BPBD KAB.', '2025-01-22 03:20:00', 'KG', 0.00, 0, 0, 0.00),
(7, 'A002', 'MIE INSTAN', 'LOG. MAKANAN &  PERALATAN BPBD KAB.', '2025-01-22 03:20:00', 'DUS', 0.00, 0, -1, 0.00),
(8, 'A003', 'AIR MINERAL', 'LOG. MAKANAN &  PERALATAN BPBD KAB.', '2025-01-22 03:20:00', 'DUS', 0.00, 100, 100, 0.00),
(9, 'A004', 'KARUNG PLASTIK/SANDBAG', 'LOG. MAKANAN &  PERALATAN BPBD KAB.', '2025-01-22 03:20:00', 'BH', 0.00, 4650, 4650, 0.00),
(10, 'A005', 'TERPAL PLASTIK', 'LOG. MAKANAN &  PERALATAN BPBD KAB.', '2025-01-22 03:20:00', 'BH', 0.00, 68, 68, 0.00),
(11, 'B001', 'BERAS', 'LOG. MAKANAN BPBD PROV.', '2025-01-22 03:22:00', 'KG', 16000.00, 70, 70, 0.00),
(12, 'B002', 'MIE INSTAN', 'LOG. MAKANAN BPBD PROV.', '2025-01-22 03:22:00', 'BH', 3200.00, 440, 440, 0.00),
(13, 'B003', 'AIR MINERAL', 'LOG. MAKANAN BPBD PROV.', '2025-01-22 03:22:00', 'BTL', 3200.00, 73, 73, 0.00),
(14, 'B004', 'KOPI BUBUK', 'LOG. MAKANAN BPBD PROV.', '2025-01-22 03:22:00', 'BKS', 950.00, 170, 170, 0.00),
(15, 'B005', 'GULA PASIR', 'LOG. MAKANAN BPBD PROV.', '2025-01-22 03:22:00', 'KG', 16000.00, 19, 19, 0.00),
(16, 'E001', 'PAKET SANDANG A', 'LOG. SANDANG BNPB', '2025-01-22 03:24:00', 'PKT', 0.00, 112, 112, 0.00),
(17, 'E002', 'PAKET SANDANG B', 'LOG. SANDANG BNPB', '2025-01-22 03:24:00', 'PKT', 0.00, 39, 39, 0.00),
(18, 'E003', 'FAMILY KIT', 'LOG. SANDANG BNPB', '2025-01-22 03:24:00', 'PKT ', 0.00, 39, 39, 0.00),
(19, 'E004', 'KIDSWARE/PERLENGKAPAN BAYI', 'LOG. SANDANG BNPB', '2025-01-22 03:24:00', 'PKT', 0.00, 189, 189, 0.00),
(20, 'G001', '-', 'LOG. LAIN BNPB', '2025-01-22 03:26:00', '-', 0.00, 0, 0, 0.00),
(21, 'G002', 'PERLENGKAPAN SEKOLAH B', 'LOG. LAIN BNPB', '2025-01-22 03:26:00', 'PKT', 0.00, 42, 42, 0.00),
(22, 'G003', 'PERALATAN MAKAN', 'LOG. LAIN BNPB', '2025-01-22 03:26:00', 'PKT', 0.00, 39, 39, 0.00),
(23, 'G004', 'PAKET REKREASIONAL', 'LOG. LAIN BNPB', '2025-01-22 03:26:00', 'PKT', 0.00, 34, 34, 0.00),
(25, 'H001', 'KANTONG MAYAT', 'LOG. KEMATIAN', '2025-01-22 03:28:00', 'PCS', 0.00, 7, 7, 0.00),
(26, 'H002', 'KANTONG MAYAT B', 'LOG. KEMATIAN', '2025-01-22 03:28:00', 'PCS', 24500000.00, 10, 9, 196000000.00),
(27, 'K001', 'PAKET SEMBAKO', 'DSP BASNSORPUT 2024/2025', '2025-01-22 03:29:00', 'PKT', 0.00, 150, 150, 0.00),
(28, 'K002', 'MAKANAN SIAP SAJI', 'DSP BASNSORPUT 2024/2025', '2025-01-22 03:29:00', 'PKT', 0.00, 50, 50, 0.00),
(29, 'K003', 'HYGENE KIT', 'DSP BASNSORPUT 2024/2025', '2025-01-22 03:29:00', 'PKT', 0.00, 150, 150, 0.00),
(30, 'K004', 'TERPAL', 'DSP BASNSORPUT 2024/2025', '2025-01-22 03:29:00', 'LMB', 0.00, 150, 150, 0.00),
(31, 'K005', 'MATRAS', 'DSP BASNSORPUT 2024/2025', '2025-01-22 03:29:00', 'LMB', 0.00, 150, 150, 0.00),
(32, 'K006', 'SELIMUT', 'DSP BASNSORPUT 2024/2025', '2025-01-22 03:29:00', 'LMB', 0.00, 150, 150, 0.00),
(33, 'K007', 'KASUR LIPAT', 'DSP BASNSORPUT 2024/2025', '2025-01-22 03:29:00', 'LMB', 0.00, 50, 50, 0.00),
(34, 'K008', 'GEOBAG', 'DSP BASNSORPUT 2024/2025', '2025-01-22 03:29:00', 'PCS', 0.00, 100, 100, 0.00),
(43, 'L002', 'NASI', 'DSP GEPREK SURABAYA', '2025-01-31 02:26:00', 'BUAH', 4000.00, 501, 490, 1920000.00),
(44, 'M001', 'ayam geprek hijrah ', 'LOG. Savina', '2025-02-04 01:08:00', 'pcs', 15000.00, 50, 50, 1125000.00),
(45, 'M002', 'es teh ', 'LOG. Savina', '2025-02-04 01:08:00', 'pcs', 4000.00, 300, 300, 2000000.00),
(46, 'O002', 'Box medis', 'LOG. MEDIS', '2025-02-04 14:44:00', 'box', 100000.00, 50, 50, 0.00),
(47, 'O003', 'Box medis 2', 'LOG. MEDIS', '2025-02-04 14:44:00', 'box', 100000.00, 10, 10, 0.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang_keluar`
--

CREATE TABLE `barang_keluar` (
  `id` int(11) NOT NULL,
  `no_surat` int(11) NOT NULL,
  `tanggal` datetime NOT NULL,
  `jenis_bencana` varchar(255) NOT NULL,
  `jenis_penanganan` varchar(255) NOT NULL,
  `lokasi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang_keluar`
--

INSERT INTO `barang_keluar` (`id`, `no_surat`, `tanggal`, `jenis_bencana`, `jenis_penanganan`, `lokasi`) VALUES
(6, 3, '2025-02-05 14:44:00', 'Banjir', 'Evakuasi korban', 'Waduk Mulur');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_barang_keluar`
--

CREATE TABLE `detail_barang_keluar` (
  `id` int(11) NOT NULL,
  `barang_keluar_id` int(11) DEFAULT NULL,
  `barang_id` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_barang_keluar`
--

INSERT INTO `detail_barang_keluar` (`id`, `barang_keluar_id`, `barang_id`, `jumlah`) VALUES
(7, 6, 26, 1),
(8, 6, 7, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_barang`
--

CREATE TABLE `jenis_barang` (
  `id` int(11) NOT NULL,
  `kode` char(1) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jenis_barang`
--

INSERT INTO `jenis_barang` (`id`, `kode`, `nama`, `created_at`) VALUES
(8, 'A', 'LOG. MAKANAN &  PERALATAN BPBD KAB.', '2025-01-22 02:12:48'),
(9, 'B', 'LOG. MAKANAN BPBD PROV.', '2025-01-22 02:13:01'),
(10, 'C', 'LOG. MAKANAN BNPB', '2025-01-22 02:13:16'),
(11, 'D', 'LOG. SANDANG BPBD PROV.', '2025-01-22 02:13:34'),
(12, 'E', 'LOG. SANDANG BNPB', '2025-01-22 02:13:48'),
(13, 'F', 'LOG. LAIN BPBD PROVINSI', '2025-01-22 02:14:01'),
(14, 'G', 'LOG. LAIN BNPB', '2025-01-22 02:14:26'),
(15, 'H', 'LOG. KEMATIAN', '2025-01-22 02:14:37'),
(16, 'I', 'LOG. LAINYA(COVID-19)', '2025-01-22 02:14:57'),
(17, 'J', 'LOG. DSP BNPB', '2025-01-22 02:15:09'),
(18, 'K', 'DSP BASNSORPUT 2024/2025', '2025-01-22 02:15:28'),
(22, 'L', 'DSP GEPREK SURABAYA', '2025-01-31 01:26:14'),
(23, 'M', 'LOG. Savina', '2025-02-04 00:08:42'),
(24, 'O', 'LOG. MEDIS', '2025-02-05 07:42:37');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indeks untuk tabel `barang_keluar`
--
ALTER TABLE `barang_keluar`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `detail_barang_keluar`
--
ALTER TABLE `detail_barang_keluar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barang_keluar_id` (`barang_keluar_id`),
  ADD KEY `barang_id` (`barang_id`);

--
-- Indeks untuk tabel `jenis_barang`
--
ALTER TABLE `jenis_barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT untuk tabel `barang_keluar`
--
ALTER TABLE `barang_keluar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `detail_barang_keluar`
--
ALTER TABLE `detail_barang_keluar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `jenis_barang`
--
ALTER TABLE `jenis_barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_barang_keluar`
--
ALTER TABLE `detail_barang_keluar`
  ADD CONSTRAINT `detail_barang_keluar_ibfk_1` FOREIGN KEY (`barang_keluar_id`) REFERENCES `barang_keluar` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_barang_keluar_ibfk_2` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
