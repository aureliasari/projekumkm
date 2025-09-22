-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 19, 2025 at 04:07 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `userumkm`
--

-- --------------------------------------------------------

--
-- Table structure for table `data2`
--

CREATE TABLE `data2` (
  `id` int NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `alamat` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `hp` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_general_ci DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data2`
--

INSERT INTO `data2` (`id`, `nama`, `alamat`, `hp`, `username`, `password`, `email`, `role`) VALUES
(21, 'aurel', '', '', 'aurel', '2204', 'aurel@gmail.com', 'admin'),
(22, 'aurelia prasetya sari', 'Jl. Kepompongan, Graha Aqila Blok B No. 10 RT 01/RW 02, Kab. Cirebon, Kec. Talun Kota Cirebon, Jawa Barat 15411', '081223083664', 'Miya', 'XugHj5D1', 'aurelprasetya@gmail.com', 'user'),
(27, 'Star Miya', '1234', '1234', 'star', '1234', 'miya@gmail.com', 'user'),
(28, 'intan asta yosalita', '1234', '1234', 'intan', 'arul', 'intan@gmail.com', 'user'),
(34, 'test', 'indonesia\r\n', '0982171271271278', 'test12', '22', 'test@gmail.com', 'user'),
(35, 'fhcfh', 'hgvjfh', 'jfvytf', 'gc', 'hffcttdg', 'ttect@2gh.com', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Pakaian'),
(2, 'Aksesoris');

-- --------------------------------------------------------

--
-- Table structure for table `tb_detail`
--

CREATE TABLE `tb_detail` (
  `id_detail` int NOT NULL,
  `id_transaksi` int DEFAULT NULL,
  `id_produk` int DEFAULT NULL,
  `jumlah` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_detail`
--

INSERT INTO `tb_detail` (`id_detail`, `id_transaksi`, `id_produk`, `jumlah`) VALUES
(53, 34, 31, 2),
(63, 41, 31, 10),
(74, 59, 31, 10),
(75, 60, 31, 10),
(76, 61, 31, 10),
(81, 65, 31, 1),
(84, 67, 40, 5);

--
-- Triggers `tb_detail`
--
DELIMITER $$
CREATE TRIGGER `update_stok_produk` AFTER INSERT ON `tb_detail` FOR EACH ROW BEGIN
    DECLARE v_stok INT;
    
    SELECT stok INTO v_stok
    FROM tb_produk
    WHERE id = NEW.id_produk;

    IF NEW.jumlah > v_stok THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Transaksi gagal: jumlah pembelian melebihi stok tersedia';
    END IF;

END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tb_permintaan_reset`
--

CREATE TABLE `tb_permintaan_reset` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `requested_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` enum('pending','processed') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_permintaan_reset`
--

INSERT INTO `tb_permintaan_reset` (`id`, `user_id`, `username`, `email`, `requested_at`, `status`) VALUES
(11, 22, 'Miya', 'aurelprasetya@gmail.com', '2025-09-17 10:54:39', 'processed'),
(12, 22, 'Miya', 'aurelprasetya@gmail.com', '2025-09-17 10:59:55', 'processed'),
(14, 22, 'Miya', 'aurelprasetya@gmail.com', '2025-09-19 10:03:25', 'processed'),
(15, 27, 'star', 'miya@gmail.com', '2025-09-19 10:17:22', 'processed');

-- --------------------------------------------------------

--
-- Table structure for table `tb_pesan`
--

CREATE TABLE `tb_pesan` (
  `id_pesan` int NOT NULL,
  `id_user` int DEFAULT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal_kirim` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_pesan`
--

INSERT INTO `tb_pesan` (`id_pesan`, `id_user`, `nama`, `email`, `pesan`, `tanggal_kirim`) VALUES
(1, NULL, 'amirah', 'amirahputri@gmail.com', 'kurang zzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzz', '2025-09-14 08:09:27'),
(2, 22, 'aurelia prasetya sari', 'aurelprasetya@gmail.com', 'aku suka nonton sound horeg', '2025-09-14 08:14:17'),
(3, NULL, 'hcgjgr', 'abc@gmail.com', 'u33bittruig', '2025-09-17 10:59:11'),
(4, NULL, 'aurelia prasetya sari', 'aurelprasetya@gmail.com', 'haloooo', '2025-09-18 12:19:58'),
(6, NULL, 'aurelia prasetya sari', 'aurelprasetya@gmail.com', 'haloooo', '2025-09-19 09:55:23'),
(7, 22, 'aurelia prasetya sari', 'aurelprasetya@gmail.com', 'haloooo', '2025-09-19 09:58:02');

-- --------------------------------------------------------

--
-- Table structure for table `tb_produk`
--

CREATE TABLE `tb_produk` (
  `id` int NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `harga` int DEFAULT NULL,
  `stok` int DEFAULT NULL,
  `foto` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `id_kategori` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_produk`
--

INSERT INTO `tb_produk` (`id`, `nama`, `harga`, `stok`, `foto`, `deskripsi`, `id_kategori`) VALUES
(31, 'Kaos Hitam-Humpback Whale', 200000, 10, 'baju hitam.jpg', 'Paus (Hitam): Menampilkan ilustrasi paus megah dalam warna gelap elegan, memberi kesan kuat, bold, dan berkarakter.🐋\r\nTipe: Regular fit – potongan pas di badan,nyaman dipakai, cocok untuk pria & wanita,dan juga nyaman untuk sehari-hari \r\nBahan: 100% cotton combed 24s – lembut,adem,ringan,dan menyerap keringat', 1),
(38, 'Kaos Putih-Moon JellyFish', 200000, 10, 'baju putih.jpg', 'Ubur-Ubur (Putih): Memperlihatkan ubur-ubur anggun dengan warna cerah yang lembut, cocok untuk kamu yang menyukai kesan lembut, santai, dan artistik.🪼\r\nTipe: Regular fit – potongan pas di badan,nyaman dipakai, cocok untuk pria & wanita,dan juga nyaman untuk sehari-hari \r\nBahan: 100% cotton combed 24s – lembut,adem,ringan,menyerap keringat', 1),
(39, 'Gelang Lautan Tropis', 10000, 10, 'download (33).jpeg', 'Gelang cantik dengan perpaduan manik biru laut, mutiara putih, dan kristal bening, dilengkapi charm bintang laut serta kerang asli yang menghadirkan nuansa pantai elegan dan segar. Cocok dipakai sehari-hari, liburan, maupun hadiah spesial untuk pecinta lautan.🌊✨', 2),
(40, 'Jepit Rambut Mermaid Ocean', 10000, 5, 'jepitan lucu1.jpg', 'Satu set jepit rambut bertema laut dengan desain ekor putri duyung, bintang laut, kerang, mutiara, hingga bintang laut biru transparan yang cantik dan unik. Hadir dengan warna biru laut berkilau, jepitan ini memberi sentuhan segar, playful, dan elegan untuk melengkapi gaya sehari-hari maupun acara special.🧜‍♀️🌊', 2);

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi`
--

CREATE TABLE `tb_transaksi` (
  `id_transaksi` int NOT NULL,
  `id_pelanggan` int DEFAULT NULL,
  `tanggal` datetime DEFAULT CURRENT_TIMESTAMP,
  `total_harga` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_transaksi`
--

INSERT INTO `tb_transaksi` (`id_transaksi`, `id_pelanggan`, `tanggal`, `total_harga`) VALUES
(34, 22, '2025-09-09 10:23:58', 440000),
(35, 22, '2025-09-09 10:29:08', 100000),
(36, 22, '2025-09-09 10:30:48', 90000),
(38, 22, '2025-09-09 18:58:41', 20000),
(39, 22, '2025-09-09 20:50:32', 20000),
(40, 22, '2025-09-09 20:52:33', 20000),
(41, 22, '2025-09-10 17:50:15', 2700000),
(42, 22, '2025-09-10 17:52:58', 6000000),
(43, 22, '2025-09-10 18:20:35', 6000000),
(46, 22, '2025-09-10 18:22:06', 6000000),
(50, 22, '2025-09-10 18:30:30', 6000000),
(51, 22, '2025-09-10 18:36:33', 6000000),
(52, 22, '2025-09-10 18:39:11', 6000000),
(53, 22, '2025-09-10 18:39:16', 6000000),
(54, 22, '2025-09-10 18:39:21', 6000000),
(55, 22, '2025-09-10 19:21:03', 50000),
(56, 22, '2025-09-10 19:21:27', 20000),
(57, 22, '2025-09-10 19:25:43', 1600000),
(58, 22, '2025-09-10 19:26:42', 160000),
(59, 22, '2025-09-10 19:28:07', 2000000),
(60, 22, '2025-09-10 19:35:08', 2000000),
(61, 22, '2025-09-10 19:44:47', 2000000),
(62, 22, '2025-09-10 19:45:53', 40000),
(63, 22, '2025-09-12 10:36:08', 200000),
(65, 22, '2025-09-14 08:14:29', 220000),
(67, 22, '2025-09-19 10:00:03', 50000);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data2`
--
ALTER TABLE `data2`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `tb_detail`
--
ALTER TABLE `tb_detail`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `tb_permintaan_reset`
--
ALTER TABLE `tb_permintaan_reset`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tb_pesan`
--
ALTER TABLE `tb_pesan`
  ADD PRIMARY KEY (`id_pesan`);

--
-- Indexes for table `tb_produk`
--
ALTER TABLE `tb_produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_kategori` (`id_kategori`);

--
-- Indexes for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_pelanggan` (`id_pelanggan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data2`
--
ALTER TABLE `data2`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_detail`
--
ALTER TABLE `tb_detail`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `tb_permintaan_reset`
--
ALTER TABLE `tb_permintaan_reset`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tb_pesan`
--
ALTER TABLE `tb_pesan`
  MODIFY `id_pesan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tb_produk`
--
ALTER TABLE `tb_produk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  MODIFY `id_transaksi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_detail`
--
ALTER TABLE `tb_detail`
  ADD CONSTRAINT `tb_detail_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `tb_transaksi` (`id_transaksi`) ON DELETE CASCADE,
  ADD CONSTRAINT `tb_detail_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `tb_produk` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tb_permintaan_reset`
--
ALTER TABLE `tb_permintaan_reset`
  ADD CONSTRAINT `tb_permintaan_reset_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `data2` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tb_produk`
--
ALTER TABLE `tb_produk`
  ADD CONSTRAINT `fk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE;

--
-- Constraints for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD CONSTRAINT `tb_transaksi_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `data2` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
