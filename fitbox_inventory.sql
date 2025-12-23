-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2025 at 03:37 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fitbox_inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `barangkeluar`
--

CREATE TABLE `barangkeluar` (
  `idKeluar` int(11) NOT NULL,
  `idUser` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barangkeluar`
--

INSERT INTO `barangkeluar` (`idKeluar`, `idUser`, `jumlah`, `tanggal`, `keterangan`) VALUES
(12, 4, 0, '2025-11-19', ''),
(13, 4, 0, '2025-11-19', ''),
(14, 4, 0, '2025-11-19', ''),
(15, 4, 0, '2025-11-19', ''),
(16, 4, 0, '2025-11-19', ''),
(17, 4, 0, '2025-11-19', ''),
(19, 4, 0, '2025-11-19', ''),
(20, 8, 0, '2025-11-19', 'Pembelian Customer'),
(21, 9, 0, '2025-11-20', 'Pembelian Customer an Rika'),
(22, NULL, 0, '2025-12-04', ''),
(23, 11, 0, '2025-12-04', 'Barang Keluar');

-- --------------------------------------------------------

--
-- Table structure for table `barangkeluaritems`
--

CREATE TABLE `barangkeluaritems` (
  `idBarangkeluaritems` int(11) NOT NULL,
  `idProduk` int(11) DEFAULT NULL,
  `idKeluar` int(11) NOT NULL,
  `stokSekarang` int(11) DEFAULT NULL,
  `stokSetelahKeluar` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barangkeluaritems`
--

INSERT INTO `barangkeluaritems` (`idBarangkeluaritems`, `idProduk`, `idKeluar`, `stokSekarang`, `stokSetelahKeluar`, `jumlah`) VALUES
(10, 101, 12, 10, 9, 0),
(11, 101, 14, 9, 7, 0),
(12, 101, 15, 7, 6, 0),
(13, 102, 16, 10, 9, 0),
(14, 102, 17, 36, 31, 0),
(17, 401, 21, 5, 0, 0),
(18, 402, 22, 60, 50, 0),
(19, 501, 23, 60, 50, 0);

-- --------------------------------------------------------

--
-- Table structure for table `barangmasuk`
--

CREATE TABLE `barangmasuk` (
  `idMasuk` int(11) NOT NULL,
  `idUser` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barangmasuk`
--

INSERT INTO `barangmasuk` (`idMasuk`, `idUser`, `jumlah`, `tanggal`, `keterangan`) VALUES
(80, 4, 0, '2025-11-19', ''),
(81, 4, 0, '2025-11-19', ''),
(82, 4, 0, '2025-11-19', ''),
(83, 4, 0, '2025-11-19', ''),
(84, 4, 0, '2025-11-19', ''),
(85, 4, 0, '2025-11-19', ''),
(86, 4, 0, '2025-11-19', ''),
(89, 4, 0, '2025-11-19', ''),
(90, 4, 0, '2025-11-19', ''),
(92, 4, 0, '2025-11-19', ''),
(93, 8, 0, '2025-11-19', 'Beli Satuan'),
(94, 9, 0, '2025-11-20', 'Barang Masuk'),
(95, NULL, 0, '2025-12-04', 'barang masuk'),
(96, 11, 0, '2025-12-04', 'Barang Masuk Pembelian Satuan');

-- --------------------------------------------------------

--
-- Table structure for table `barangmasukitems`
--

CREATE TABLE `barangmasukitems` (
  `idBarangmasukitems` int(11) NOT NULL,
  `idProduk` int(11) DEFAULT NULL,
  `idOrder` int(11) DEFAULT NULL,
  `idMasuk` int(11) DEFAULT NULL,
  `stokSekarang` int(11) DEFAULT NULL,
  `stokSetelahMasuk` int(11) DEFAULT NULL,
  `stokAkhir` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barangmasukitems`
--

INSERT INTO `barangmasukitems` (`idBarangmasukitems`, `idProduk`, `idOrder`, `idMasuk`, `stokSekarang`, `stokSetelahMasuk`, `stokAkhir`) VALUES
(17, 301, NULL, 80, 0, 10, 10),
(18, 101, NULL, 81, 0, 10, 10),
(19, 102, NULL, 81, 0, 10, 10),
(20, 101, NULL, 82, 7, 12, 12),
(21, 101, NULL, 83, 12, 22, 22),
(22, 102, NULL, 84, 10, 30, 30),
(23, 102, NULL, 85, 30, 35, 35),
(31, 401, NULL, 94, 0, 5, 5),
(32, 402, NULL, 95, 0, 10, 10),
(33, 501, NULL, 96, 0, 10, 10);

-- --------------------------------------------------------

--
-- Table structure for table `eoq`
--

CREATE TABLE `eoq` (
  `idPerhitungan` int(11) NOT NULL,
  `idProduk` int(11) DEFAULT NULL,
  `permintaan` int(11) DEFAULT NULL,
  `biayapemesanan` decimal(15,2) DEFAULT NULL,
  `biayapenyimpanan` decimal(15,2) DEFAULT NULL,
  `jumlah` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `eoq`
--

INSERT INTO `eoq` (`idPerhitungan`, `idProduk`, `permintaan`, `biayapemesanan`, `biayapenyimpanan`, `jumlah`) VALUES
(14, 101, 3, 1000000.00, 200000.00, 5.48),
(16, 401, 5, 35000.00, 7000.00, 7.07),
(17, 401, 10, 35000.00, 7000.00, 10.00),
(18, 501, 10, 350000.00, 70000.00, 10.00);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `idKategori` int(11) NOT NULL,
  `namaKategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`idKategori`, `namaKategori`, `deskripsi`) VALUES
(7, 'Dinamo', 'Motor Dinamo Treadmill'),
(8, 'PCB', 'PCB Treadmill'),
(9, 'Vantbelt', 'Vantbelt Treadmill Universal'),
(15, 'OIL', 'oil untuk treadmill'),
(16, 'Monitor', 'Monitor Sepeda');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `idProduk` int(8) NOT NULL,
  `idSupplier` int(11) DEFAULT NULL,
  `idKategori` int(11) DEFAULT NULL,
  `namaProduk` varchar(100) NOT NULL,
  `jumlah` int(11) DEFAULT 0,
  `harga` decimal(15,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`idProduk`, `idSupplier`, `idKategori`, `namaProduk`, `jumlah`, `harga`) VALUES
(101, 30, 7, 'Dinamo 1HP', 22, 1000000.00),
(102, 30, 7, 'Dinamo 1.5HP', 31, 1250000.00),
(103, 30, 7, 'Dinamo 2HP', 0, 1500000.00),
(104, 30, 7, 'Dinamo 2.5HP', 0, 1850000.00),
(105, 30, 7, 'Dinamo 3HP', 0, 2200000.00),
(106, 30, 7, 'Dinamo 3.5HP', 0, 2500000.00),
(201, 31, 8, 'PCB JF 150', 0, 800000.00),
(202, 31, 8, 'PCB JF 200', 0, 1000000.00),
(203, 31, 8, 'PCB JF 300', 0, 1200000.00),
(204, 31, 8, 'PCB ICON 1', 0, 1500000.00),
(205, 31, 8, 'PCB ICON 2', 0, 1800000.00),
(301, 31, 9, 'Vantbelt 130J', 20, 225000.00),
(302, 31, 9, 'Vantbelt 140J', 0, 225000.00),
(401, 36, 15, 'OIL 100ML', 112, 35000.00),
(402, 36, 15, 'OIL 1 Liter', 55, 185000.00),
(501, 38, 16, 'Monitor 1', 55, 350000.00);

-- --------------------------------------------------------

--
-- Table structure for table `purchaseorder`
--

CREATE TABLE `purchaseorder` (
  `idOrder` int(11) NOT NULL,
  `idSupplier` int(11) DEFAULT NULL,
  `idKategori` int(11) DEFAULT NULL,
  `idProduk` int(11) DEFAULT NULL,
  `idPerhitungan` int(11) DEFAULT NULL,
  `idUser` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `tanggalOrder` date DEFAULT NULL,
  `tanggalSampai` date DEFAULT NULL,
  `status` enum('Pending','Finish') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchaseorder`
--

INSERT INTO `purchaseorder` (`idOrder`, `idSupplier`, `idKategori`, `idProduk`, `idPerhitungan`, `idUser`, `jumlah`, `tanggalOrder`, `tanggalSampai`, `status`) VALUES
(6, 32, 9, 301, NULL, NULL, 10, '2025-11-19', '2025-11-19', 'Finish'),
(10, 36, 15, 401, NULL, NULL, 50, '2025-11-20', '2025-12-04', 'Finish'),
(11, 36, 15, 401, NULL, NULL, 60, '2025-12-04', '2025-12-04', 'Finish'),
(12, 36, 15, 402, NULL, NULL, 50, '2025-12-04', '2025-12-04', 'Finish'),
(13, 38, 16, 501, NULL, NULL, 50, '2025-12-04', '2025-12-04', 'Finish');

-- --------------------------------------------------------

--
-- Table structure for table `retur`
--

CREATE TABLE `retur` (
  `idRetur` int(11) NOT NULL,
  `idUser` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `retur`
--

INSERT INTO `retur` (`idRetur`, `idUser`, `tanggal`, `keterangan`) VALUES
(6, 4, '2025-11-19', ''),
(7, 4, '2025-11-19', ''),
(8, 4, '2025-11-19', ''),
(9, 8, '2025-11-19', ''),
(10, 9, '2025-11-20', 'Pengembalian Barang'),
(11, NULL, '2025-12-04', ''),
(12, 11, '2025-12-04', '');

-- --------------------------------------------------------

--
-- Table structure for table `returitems`
--

CREATE TABLE `returitems` (
  `idReturitems` int(11) NOT NULL,
  `idProduk` int(11) DEFAULT NULL,
  `idRetur` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `returitems`
--

INSERT INTO `returitems` (`idReturitems`, `idProduk`, `idRetur`, `jumlah`) VALUES
(6, 101, 6, 1),
(7, 102, 7, 1),
(10, 401, 10, 2),
(11, 402, 11, 5),
(12, 501, 12, 5);

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `idSupplier` int(11) NOT NULL,
  `namaSupplier` varchar(100) DEFAULT NULL,
  `namaSales` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `noTelepon` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`idSupplier`, `namaSupplier`, `namaSales`, `alamat`, `noTelepon`) VALUES
(30, 'CIAPOSPORTS', 'CIAPOSPORTS Admin', 'Guaongzhou China', '+8617757997455'),
(31, 'DAPAO', 'DAPAO Admin', 'Guaongzhou China', '+8687653829101'),
(32, 'LUCKYSTAR', 'LUCKYSTAR Admin', 'Guaongzhou China', '+8628199877881'),
(36, 'OLAFITNESS', 'OLAFITNESS ADMIN', 'Guaongzhou China', '+8617757997488'),
(38, 'Lijiujia', 'Lijiujia Admin', 'Guaongzhou China', '+86177579974888');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `idUser` int(11) NOT NULL,
  `namaUser` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `noTelepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `role` enum('admin','owner') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`idUser`, `namaUser`, `password`, `email`, `noTelepon`, `alamat`, `role`) VALUES
(4, 'Admin1', '$2y$10$gTgwf5k3/5MI2tZUsvhePexwnk5g5.NHiloGTGrecACKc6o8DKVVi', 'fedrikoartyaruvi@gmail.com', NULL, NULL, 'admin'),
(7, 'Admin2', '$2y$10$ZQRz4WO1q9Mru7lfBB3AiOACqzqSh543gEwZkJ1452K2LvcVPWZg2', 'xclasseducation@gmail.com', NULL, NULL, 'admin'),
(8, 'Admin3', '$2y$10$hSvd6nQKFGRBGj/i9fs1G.izKNB0SoSUCabC09u9Rag88k/hWVTq.', 'xclasseducation@gmail.com', NULL, NULL, 'admin'),
(9, 'Admin4', '$2y$10$4d8pybUklC/lrn8/7eyuo.TLFiGQcnoWQQ85QsS2G1mVqATqy/kgG', 'fedrikoartyaruvi@gmail.com', NULL, NULL, 'admin'),
(11, 'Admin8', '$2y$10$Wip5rabrNGuqtmp3NSokteM2nchMtcm4TSztn3LW8RIvbszb3zRt.', 'xclasseducation@gmail.com', NULL, NULL, 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barangkeluar`
--
ALTER TABLE `barangkeluar`
  ADD PRIMARY KEY (`idKeluar`),
  ADD KEY `idUser` (`idUser`);

--
-- Indexes for table `barangkeluaritems`
--
ALTER TABLE `barangkeluaritems`
  ADD PRIMARY KEY (`idBarangkeluaritems`),
  ADD KEY `idProduk` (`idProduk`),
  ADD KEY `idBarangKeluar` (`idKeluar`);

--
-- Indexes for table `barangmasuk`
--
ALTER TABLE `barangmasuk`
  ADD PRIMARY KEY (`idMasuk`),
  ADD KEY `idUser` (`idUser`);

--
-- Indexes for table `barangmasukitems`
--
ALTER TABLE `barangmasukitems`
  ADD PRIMARY KEY (`idBarangmasukitems`),
  ADD KEY `idProduk` (`idProduk`),
  ADD KEY `idOrder` (`idOrder`),
  ADD KEY `idMasuk` (`idMasuk`);

--
-- Indexes for table `eoq`
--
ALTER TABLE `eoq`
  ADD PRIMARY KEY (`idPerhitungan`),
  ADD KEY `idProduk` (`idProduk`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`idKategori`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`idProduk`),
  ADD KEY `idSupplier` (`idSupplier`),
  ADD KEY `idKategori` (`idKategori`);

--
-- Indexes for table `purchaseorder`
--
ALTER TABLE `purchaseorder`
  ADD PRIMARY KEY (`idOrder`),
  ADD KEY `idSupplier` (`idSupplier`),
  ADD KEY `idKategori` (`idKategori`),
  ADD KEY `idProduk` (`idProduk`),
  ADD KEY `idPerhitungan` (`idPerhitungan`),
  ADD KEY `idUser` (`idUser`);

--
-- Indexes for table `retur`
--
ALTER TABLE `retur`
  ADD PRIMARY KEY (`idRetur`),
  ADD KEY `idUser` (`idUser`);

--
-- Indexes for table `returitems`
--
ALTER TABLE `returitems`
  ADD PRIMARY KEY (`idReturitems`),
  ADD KEY `idProduk` (`idProduk`),
  ADD KEY `idRetur` (`idRetur`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`idSupplier`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`idUser`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barangkeluar`
--
ALTER TABLE `barangkeluar`
  MODIFY `idKeluar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `barangkeluaritems`
--
ALTER TABLE `barangkeluaritems`
  MODIFY `idBarangkeluaritems` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `barangmasuk`
--
ALTER TABLE `barangmasuk`
  MODIFY `idMasuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `barangmasukitems`
--
ALTER TABLE `barangmasukitems`
  MODIFY `idBarangmasukitems` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `eoq`
--
ALTER TABLE `eoq`
  MODIFY `idPerhitungan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `idKategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `purchaseorder`
--
ALTER TABLE `purchaseorder`
  MODIFY `idOrder` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `retur`
--
ALTER TABLE `retur`
  MODIFY `idRetur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `returitems`
--
ALTER TABLE `returitems`
  MODIFY `idReturitems` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `idSupplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `idUser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barangkeluar`
--
ALTER TABLE `barangkeluar`
  ADD CONSTRAINT `barangkeluar_ibfk_1` FOREIGN KEY (`idUser`) REFERENCES `users` (`idUser`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `barangkeluaritems`
--
ALTER TABLE `barangkeluaritems`
  ADD CONSTRAINT `barangkeluaritems_ibfk_1` FOREIGN KEY (`idProduk`) REFERENCES `produk` (`idProduk`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `barangkeluaritems_ibfk_2` FOREIGN KEY (`idKeluar`) REFERENCES `barangkeluar` (`idKeluar`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `barangmasuk`
--
ALTER TABLE `barangmasuk`
  ADD CONSTRAINT `barangmasuk_ibfk_1` FOREIGN KEY (`idUser`) REFERENCES `users` (`idUser`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `barangmasukitems`
--
ALTER TABLE `barangmasukitems`
  ADD CONSTRAINT `barangmasukitems_ibfk_1` FOREIGN KEY (`idProduk`) REFERENCES `produk` (`idProduk`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `barangmasukitems_ibfk_2` FOREIGN KEY (`idOrder`) REFERENCES `purchaseorder` (`idOrder`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `barangmasukitems_ibfk_3` FOREIGN KEY (`idMasuk`) REFERENCES `barangmasuk` (`idMasuk`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `eoq`
--
ALTER TABLE `eoq`
  ADD CONSTRAINT `eoq_ibfk_1` FOREIGN KEY (`idProduk`) REFERENCES `produk` (`idProduk`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`idSupplier`) REFERENCES `supplier` (`idSupplier`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `produk_ibfk_2` FOREIGN KEY (`idKategori`) REFERENCES `kategori` (`idKategori`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `purchaseorder`
--
ALTER TABLE `purchaseorder`
  ADD CONSTRAINT `purchaseorder_ibfk_1` FOREIGN KEY (`idSupplier`) REFERENCES `supplier` (`idSupplier`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `purchaseorder_ibfk_2` FOREIGN KEY (`idKategori`) REFERENCES `kategori` (`idKategori`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `purchaseorder_ibfk_3` FOREIGN KEY (`idProduk`) REFERENCES `produk` (`idProduk`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `purchaseorder_ibfk_4` FOREIGN KEY (`idPerhitungan`) REFERENCES `eoq` (`idPerhitungan`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `purchaseorder_ibfk_5` FOREIGN KEY (`idUser`) REFERENCES `users` (`idUser`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `retur`
--
ALTER TABLE `retur`
  ADD CONSTRAINT `retur_ibfk_1` FOREIGN KEY (`idUser`) REFERENCES `users` (`idUser`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `returitems`
--
ALTER TABLE `returitems`
  ADD CONSTRAINT `returitems_ibfk_1` FOREIGN KEY (`idProduk`) REFERENCES `produk` (`idProduk`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `returitems_ibfk_2` FOREIGN KEY (`idRetur`) REFERENCES `retur` (`idRetur`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
