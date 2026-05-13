-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2026 at 04:32 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_poskantin_bale`
--

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_pembeli` int(11) DEFAULT NULL,
  `id_menu` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_menu` int(11) NOT NULL,
  `id_penjual` int(11) DEFAULT NULL,
  `nama_menu` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `kategori` enum('makanan','minuman','snack') DEFAULT 'makanan',
  `foto` varchar(255) DEFAULT NULL,
  `stok` enum('tersedia','habis') DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id_menu`, `id_penjual`, `nama_menu`, `harga`, `kategori`, `foto`, `stok`) VALUES
(2, NULL, 'ayam', 12000, 'makanan', '1775978020_0d1ea792ef73778a96d1.jpg', 'tersedia'),
(3, NULL, 'teh manis', 5000, 'minuman', '1775982296_82befa31740147704dbe.jpg', 'tersedia'),
(4, NULL, 'nasi goreng', 15000, 'makanan', '1775986169_03631ced53b442349ae8.jpg', 'tersedia'),
(6, NULL, 'jus jeruk', 7000, 'minuman', '1775986212_41e1e11c20745596cb7b.jpg', 'tersedia'),
(7, 10, 'nasi ayam', 15000, 'makanan', '1776138395_2c9b65cd6e86bb5487ad.jpg', 'tersedia'),
(8, 5, 'bakso urat ', 25000, 'makanan', '1776138476_9e923dce632cb1c7401c.jpg', 'tersedia'),
(9, 5, 'es jeruk', 7000, 'minuman', '1776152248_e854218b2a70e4413db8.jpg', 'tersedia'),
(10, 5, 'bakso malang', 15000, 'makanan', '1776152352_45a2800d4b99f5177a39.jpg', 'tersedia'),
(12, 14, 'jus buah naga', 10, 'minuman', '1777345171_9a947b2a88d40ea9bc38.jpg', 'tersedia'),
(13, 14, 'juas nanas', 10, 'minuman', '1777345189_87487e743c7f378012a7.jpg', 'tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `kode_order` varchar(20) DEFAULT NULL,
  `id_pembeli` int(11) DEFAULT 0,
  `id_penjual` int(11) DEFAULT NULL,
  `id_menu` int(11) DEFAULT NULL,
  `nama_pembeli_off` varchar(50) DEFAULT NULL,
  `no_meja` varchar(10) DEFAULT NULL,
  `no_wa` varchar(20) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `total_harga` decimal(10,2) DEFAULT NULL,
  `pendapatan_penjual` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','proses','siap','selesai','batal') DEFAULT 'pending',
  `metode_bayar` varchar(20) DEFAULT 'tunai',
  `created_at` datetime DEFAULT current_timestamp(),
  `ruangan` varchar(100) NOT NULL,
  `tipe_layanan` enum('ambil_sendiri','diantar') DEFAULT 'ambil_sendiri',
  `jam_pickup` time DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `status_pembayaran` varchar(50) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `kode_order`, `id_pembeli`, `id_penjual`, `id_menu`, `nama_pembeli_off`, `no_meja`, `no_wa`, `catatan`, `jumlah`, `total_harga`, `pendapatan_penjual`, `status`, `metode_bayar`, `created_at`, `ruangan`, `tipe_layanan`, `jam_pickup`, `snap_token`, `status_pembayaran`) VALUES
(1, 'POS-21BBCC', 0, NULL, 2, 'sinsi', '2', '0899999999', NULL, 1, 12000.00, 10800.00, 'selesai', 'tunai', '2026-04-12 10:36:07', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(2, 'POS-1D60A7', 0, NULL, 3, 'yaya', '5', '222222', NULL, 1, 5000.00, 4500.00, 'selesai', 'tunai', '2026-04-12 10:52:41', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(3, 'POS-7F2219', 0, NULL, 6, 'nana', '1', '1111', NULL, 1, 7000.00, 6300.00, 'selesai', 'tunai', '2026-04-12 10:53:48', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(4, 'POS-110B67', 0, NULL, 2, 'naufal', '22', '', NULL, 1, 12000.00, 10800.00, 'selesai', 'tunai', '2026-04-13 02:48:17', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(5, 'POS-110B67', 0, NULL, 3, 'naufal', '22', '', NULL, 1, 5000.00, 4500.00, 'selesai', 'tunai', '2026-04-13 02:48:17', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(6, 'POS-EC029F', 0, NULL, 3, 'naya', '12', '1111', NULL, 1, 5000.00, 4500.00, 'selesai', 'tunai', '2026-04-13 02:53:10', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(7, 'POS-229FFC', 0, NULL, 2, 'sindi', '12', '0888888888', 'ga pedes', 1, 12000.00, NULL, 'selesai', 'qris', '2026-04-13 03:11:30', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(8, 'POS-EDAAF6', 0, NULL, 6, 'ahmad', '22', '222222', '', 1, 7000.00, NULL, 'selesai', 'qris', '2026-04-13 07:10:17', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(9, 'POS-13161D', 0, NULL, 6, 'yuli', '12', '12121212', '', 1, 7000.00, NULL, 'selesai', 'tunai', '2026-04-13 07:16:23', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(10, 'POS-4278B9', 0, NULL, 2, 'abas', '23', '2323232323232', '', 1, 12000.00, NULL, 'selesai', 'tunai', '2026-04-13 07:17:16', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(11, 'POS-4278B9', 0, NULL, 6, 'abas', '23', '2323232323232', '', 1, 7000.00, NULL, 'selesai', 'tunai', '2026-04-13 07:17:16', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(12, 'POS-879519', 0, 5, 8, 'nana', '21', '0895337741600', '', 1, 25000.00, NULL, 'selesai', 'qris', '2026-04-14 04:43:06', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(13, 'POS-94A656', 0, 5, 9, 'rafi', '12', '08959595', '', 1, 7000.00, NULL, 'selesai', 'tunai', '2026-04-14 07:46:34', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(14, 'POS-94A656', 0, 5, 10, 'rafi', '12', '08959595', '', 1, 15000.00, NULL, 'selesai', 'tunai', '2026-04-14 07:46:34', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(15, 'POS-2EC62E', 0, NULL, 2, 'sisi', '44', '343343', '', 1, 12000.00, NULL, 'selesai', 'tunai', '2026-04-20 06:06:36', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(16, 'POS-80CE97', 0, 5, 9, 'deni', '1', '0812304057', '', 1, 7000.00, NULL, 'proses', 'tunai', '2026-04-20 08:32:39', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(17, 'ORD-20260427-FD1E', 0, 5, 9, 'budi', NULL, '08123456789', NULL, 1, 7000.00, NULL, '', 'cash', '2026-04-27 03:18:37', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(18, 'ORD-20260427-FD1E', 0, 5, 8, 'budi', NULL, '08123456789', NULL, 1, 25000.00, NULL, '', 'cash', '2026-04-27 03:18:37', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(19, 'ORD-20260427-8391', 0, 10, 7, 'budi', NULL, '08123456789', NULL, 1, 15000.00, NULL, 'selesai', 'cash', '2026-04-27 03:19:19', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(20, 'ORD-20260427-8E3A', 0, 10, 7, 'idan', NULL, '08123456789', NULL, 1, 15000.00, NULL, 'selesai', 'cash', '2026-04-27 03:42:24', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(21, 'POS-65FC07', 0, NULL, 2, 'salsa', '1', '0899775146', '', 1, 12000.00, NULL, 'selesai', 'tunai', '2026-04-27 04:08:00', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(22, 'POS-0E4407', 0, NULL, 6, 'dadang', '2', '12345678', '', 1, 7000.00, NULL, 'selesai', 'tunai', '2026-04-27 04:14:29', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(23, 'ORD-20260427-75D2', 0, 10, 7, 'budi', NULL, '08123456789', NULL, 1, 15000.00, NULL, 'selesai', 'cash', '2026-04-27 04:46:57', 'Kesekretariatan', 'ambil_sendiri', NULL, NULL, 'pending'),
(24, 'ORD-20260427-A7F5', 0, 5, 9, 'tono', NULL, '08123456789', NULL, 1, 7000.00, NULL, '', 'bayar nanti', '2026-04-27 05:51:55', 'Kesekretariatan', 'ambil_sendiri', NULL, NULL, 'pending'),
(25, 'ORD-20260427-2950', 0, 10, 7, 'sisil', NULL, '085795280947', NULL, 1, 15000.00, NULL, 'selesai', 'bayar nanti', '2026-04-27 05:52:37', 'Ruang Hakim', 'ambil_sendiri', NULL, NULL, 'pending'),
(26, 'POS-A5CABE', 0, NULL, 2, 'jungkuk', '12', '08888', '', 1, 12000.00, NULL, 'selesai', 'tunai', '2026-04-27 05:53:27', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(27, 'ORD-20260427-D04B', 0, 10, 7, 'dani', NULL, '08123456789', NULL, 1, 15000.00, NULL, 'selesai', 'bayar nanti', '2026-04-27 06:42:22', 'Ruang Hakim', 'ambil_sendiri', NULL, NULL, 'pending'),
(28, 'POS-0727DB', 0, 10, 7, 'sindi', '03', '0895337741600', '', 1, 15000.00, NULL, 'selesai', 'tunai', '2026-04-27 09:04:49', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(29, 'POS-B6A7D0', 0, 10, 7, 'naufal', '12', '083116387596', '', 1, 15000.00, NULL, 'selesai', 'tunai', '2026-04-28 01:50:38', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(30, 'POS-D5CE1A', 0, 10, 7, 'rafli', '01', '083827878301', '', 1, 15000.00, NULL, 'selesai', 'qris', '2026-04-28 02:22:21', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(31, 'POS-47DD50', 0, 14, 12, 'desi', '02', '0896337752', 'yang digin', 1, 10.00, NULL, 'selesai', 'tunai', '2026-04-28 03:00:25', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(32, 'POS-47DD50', 0, 14, 13, 'desi', '02', '0896337752', 'yang digin', 1, 10.00, NULL, 'selesai', 'tunai', '2026-04-28 03:00:25', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(33, 'ORD-20260428-E83F', 10, 10, 7, 'suri', NULL, '0895337741600', NULL, 1, 15000.00, NULL, 'selesai', 'cash', '2026-04-28 07:41:05', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(34, 'ORD-20260429-3496', 10, 10, 7, 'desi', NULL, '085795280947', NULL, 1, 15000.00, NULL, 'selesai', 'bayar nanti', '2026-04-29 05:43:26', 'Ruang Hakim', 'ambil_sendiri', NULL, NULL, 'pending'),
(35, 'ORD-20260429-0485', 10, 10, 7, 'budi', NULL, '085795280947', NULL, 1, 15000.00, NULL, 'selesai', 'qris', '2026-04-29 05:55:41', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(36, 'ORD-20260429-8B2B', 10, 10, 7, 'desi', NULL, '085795280947', NULL, 1, 15000.00, NULL, 'selesai', 'qris', '2026-04-29 05:56:44', 'Kesekretariatan', 'ambil_sendiri', NULL, NULL, 'pending'),
(37, 'ORD-20260429-535B', 10, 10, 7, 'sindi', NULL, '0895337741600', NULL, 1, 15000.00, NULL, 'selesai', 'cash', '2026-04-29 05:57:39', 'Ruang Hakim', 'ambil_sendiri', NULL, NULL, 'pending'),
(38, 'ORD-20260429-4AFC', 10, 10, 7, 'manda', NULL, '089616426784', NULL, 2, 30000.00, NULL, 'selesai', 'cash', '2026-04-29 06:14:45', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(39, 'ORD-20260429-141C', 10, 10, 7, 'desi', NULL, '085795280947', NULL, 1, 15000.00, NULL, 'selesai', 'bayar nanti', '2026-04-29 06:16:23', 'Kesekretariatan', 'ambil_sendiri', NULL, NULL, 'pending'),
(40, 'ORD-20260429-4F36', 10, 10, 7, 'desi', NULL, '085795280947', NULL, 1, 15000.00, NULL, 'selesai', 'cash', '2026-04-29 06:34:38', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(41, 'ORD-20260429-8F0D', 10, 10, 7, 'manda', NULL, '089616426784', NULL, 1, 15000.00, NULL, 'selesai', 'qris', '2026-04-29 06:42:13', 'Kesekretariatan', 'ambil_sendiri', NULL, NULL, 'pending'),
(42, 'POS-84F919', 0, 10, 7, 'amel', '12', '0895337741600', NULL, 1, 15000.00, NULL, 'selesai', 'qris', '2026-04-29 07:04:20', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(43, 'ORD-20260429-627A', 10, 10, 7, 'manda', NULL, '089616426784', NULL, 1, 15000.00, NULL, 'selesai', 'cash', '2026-04-29 08:33:07', 'Ruang Hakim', 'ambil_sendiri', NULL, NULL, 'pending'),
(44, 'POS-9D82C8', 0, 10, 7, 'manda', '12', '0895337741600', NULL, 1, 15000.00, NULL, 'selesai', 'tunai', '2026-04-29 08:38:47', '', 'ambil_sendiri', NULL, NULL, 'pending'),
(45, 'ORD-1777951673', 10, 10, 7, 'sindi', NULL, '08123456789', NULL, 1, 15000.00, NULL, 'selesai', 'cash', '2026-05-05 03:27:53', '', 'ambil_sendiri', '12:12:00', NULL, 'pending'),
(46, 'ORD-1777954384', 10, 10, 7, 'manda', NULL, '08123456789', NULL, 1, 15000.00, NULL, 'selesai', 'qris', '2026-05-05 04:13:05', '', 'ambil_sendiri', '12:12:00', '5a3db273-7be2-4ff8-87fb-22a243d96fdb', 'pending'),
(47, 'ORD-1777961443', 10, 10, 7, 'budi', NULL, '085795280947', NULL, 2, 30000.00, NULL, 'selesai', 'qris', '2026-05-05 06:10:43', 'Kesekretariatan', 'ambil_sendiri', '12:12:00', 'bba40ff0-60bf-4115-bfab-1461d58d74cc', 'pending'),
(48, 'ORD-1777965123', 10, 10, 7, 'budi', NULL, '0895337741600', NULL, 1, 15000.00, NULL, 'selesai', 'qris', '2026-05-05 07:12:04', '', 'ambil_sendiri', '12:00:00', 'e0ac7902-4693-45f0-99f3-0e3977c2c917', 'pending'),
(49, 'ORD-1777966651', 10, 10, 7, 'sindi', NULL, '0895337741600', NULL, 1, 15000.00, NULL, 'selesai', 'qris', '2026-05-05 07:37:32', '', 'ambil_sendiri', '12:00:00', 'b83deb1d-70e2-4b1e-b724-059146640a56', 'pending'),
(50, 'ORD-1777967236', 10, 10, 7, 'desi', NULL, '0895337741600', NULL, 1, 15000.00, NULL, 'selesai', 'qris', '2026-05-05 07:47:16', '', 'ambil_sendiri', '10:00:00', '91e860e1-2116-4b4f-acfd-9e781461328d', 'pending'),
(51, 'ORD-1777968844', 10, 10, 7, 'budi', NULL, '085795280947', NULL, 1, 15000.00, NULL, 'selesai', 'qris', '2026-05-05 08:14:05', '', 'ambil_sendiri', '12:00:00', '77dd52b5-27ab-40f7-9980-9c957c2a537b', 'pending'),
(52, 'ORD-1778634408', 9, 10, 7, 'sindi', NULL, '0895337741600', NULL, 1, 15000.00, NULL, 'selesai', 'qris', '2026-05-13 01:06:49', '', 'ambil_sendiri', '12:00:00', '4627ec80-2555-4740-a226-850198b23a59', 'pending'),
(53, 'ORD-1778636353', 10, 10, 7, 'sindi', NULL, '0895337741600', NULL, 1, 15000.00, NULL, 'selesai', 'qris', '2026-05-13 01:39:14', '', 'ambil_sendiri', '12:00:00', '8222a6c1-cf62-4841-bf4b-940bebdc3c92', 'pending'),
(54, 'ORD-1778636522', 10, 10, 7, 'sindi', NULL, '0895337741600', NULL, 1, 15000.00, NULL, 'selesai', 'qris', '2026-05-13 01:42:02', '', 'ambil_sendiri', '00:00:00', '9b331eac-9ac8-4b2a-8777-9a29eccff12c', 'pending'),
(55, 'ORD-D5571', 10, 10, 7, 'sindi', NULL, '0895337741600', NULL, 1, 15000.00, NULL, 'selesai', 'qris', '2026-05-13 01:42:46', '-', 'ambil_sendiri', '01:42:00', '22e41d71-ee3d-4638-9376-160b8a1c1c0d', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_pembeli` int(11) DEFAULT NULL,
  `nama_pembeli_guest` varchar(100) DEFAULT NULL,
  `ruangan_guest` varchar(100) DEFAULT NULL,
  `id_penjual` int(11) DEFAULT NULL,
  `id_menu` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `total_harga` int(11) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `status` enum('pending','proses','selesai','dibatalkan') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_pembeli`, `nama_pembeli_guest`, `ruangan_guest`, `id_penjual`, `id_menu`, `jumlah`, `total_harga`, `metode_pembayaran`, `status`, `created_at`) VALUES
(1, 5, NULL, NULL, 5, 8, 1, 25000, 'Tunai', 'selesai', '2026-04-20 01:12:42'),
(2, 5, NULL, NULL, 5, 9, 1, 7000, 'Tunai', 'selesai', '2026-04-20 01:30:14'),
(3, 12, NULL, NULL, 10, 7, 5, 75000, 'hutang', 'selesai', '2026-04-26 00:33:29'),
(4, 12, NULL, NULL, 5, 8, 1, 25000, 'hutang', '', '2026-04-26 00:33:39'),
(5, 12, NULL, NULL, 5, 9, 1, 7000, 'bayar nanti', '', '2026-04-26 01:08:43'),
(6, 12, NULL, NULL, 10, 7, 1, 15000, 'bayar nanti', 'selesai', '2026-04-26 01:09:01'),
(7, 12, NULL, NULL, 10, 7, 1, 15000, 'cash', 'selesai', '2026-04-26 01:09:38'),
(8, 12, NULL, NULL, 10, 7, 1, 15000, 'cash', 'selesai', '2026-04-26 01:24:16'),
(9, 0, 'sindi', 'Luar PN (Tamu)', 5, 9, 1, 7000, NULL, '', '2026-04-26 07:35:29'),
(10, 0, 'sindi', 'Luar PN (Tamu)', 5, 9, 1, 7000, NULL, '', '2026-04-26 07:35:29'),
(11, 0, 'dede', 'Kesekretariatan', 5, 8, 1, 25000, NULL, '', '2026-04-26 19:37:54'),
(12, 0, 'dede', 'Kesekretariatan', 10, 7, 1, 15000, 'cash', '', '2026-04-26 19:55:51');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('koperasi','penjual','karyawan') NOT NULL,
  `total_hutang` decimal(10,2) DEFAULT 0.00,
  `saldo` decimal(10,2) DEFAULT 0.00,
  `limit_piutang` decimal(10,2) DEFAULT 0.00,
  `nama` varchar(100) DEFAULT NULL,
  `no_wa` varchar(20) DEFAULT NULL,
  `ruangan` varchar(50) DEFAULT NULL,
  `foto_tenant` varchar(255) DEFAULT 'default.jpg',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `total_hutang`, `saldo`, `limit_piutang`, `nama`, `no_wa`, `ruangan`, `foto_tenant`, `created_at`) VALUES
(5, 'sindi', '$2y$10$89Jd7pQvL8M9Yx/q7p9Cxe0H5J5mGZ7UvJ6S5hW8Y6J7G6L7J8', 'penjual', 0.00, 0.00, 0.00, 'Stand Bakso Barokah', '0895337741600', NULL, 'default.jpg', '2026-04-02 09:52:34'),
(9, 'admin', '$2y$10$leD4oywJXSQMcmXfpRseMexw9h5Fvf5o9gs088VclcRvEZTBoajxO', 'koperasi', 0.00, 0.00, 0.00, 'Administrator Koperasi', '081234567890', NULL, 'default.jpg', '2026-04-07 14:41:47'),
(10, 'desi', '$2y$10$31J3cKnb5p8UZMuSoFU9TOc5fj0n73A4gLgzz0LY25NmFanheeBzK', 'penjual', 0.00, 0.00, 0.00, 'jual ayam', '085795280947', '', '1777360220_a1d16088d4c47c9c4d4e.png', '2026-04-07 15:19:21'),
(11, 'amanada', '$2y$10$otpPwFGvEhxTgRy5DsIjyuMjzufuG4lha19ZnnVOO5EtSnIPfnMGW', 'penjual', 0.00, 0.00, 0.00, 'sate', '08123456789', NULL, 'default.jpg', '2026-04-07 15:34:00'),
(14, 'manda', '$2y$10$Zh5MOSAfW2YgiBhSZpM.G.50TNKIhP.BhuzQYXljeI.oqPTvGERp.', 'penjual', 0.00, 0.00, 0.00, 'Stand JUS SEHAT!', '08123456789', NULL, 'default.jpg', '2026-04-28 09:56:55'),
(15, 'naufal', '$2y$10$Ti/NCitA6Nv5aB3ZL59dG.7DkNsrfyooHK2WHps7QE1vw2mamdsMi', 'penjual', 0.00, 0.00, 0.00, 'kupat tahu', '08123456789', NULL, 'default.jpg', '2026-04-29 15:36:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
