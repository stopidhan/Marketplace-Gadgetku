-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 21, 2024 at 09:06 AM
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
-- Database: `gadgetku_raihan`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, '123', '$2y$10$qZ4/0q0IyvnBoUdSJz7uae3WvdTbR180u5eoflbnURtJ9rAgA7rZu');

-- --------------------------------------------------------

--
-- Table structure for table `gadgets`
--

CREATE TABLE `gadgets` (
  `id_gadget` int(11) NOT NULL,
  `harga_gadget` decimal(10,2) NOT NULL,
  `brand` varchar(50) NOT NULL,
  `deskripsi_gadget` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal_input` date NOT NULL,
  `id_jenis` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gadgets`
--

INSERT INTO `gadgets` (`id_gadget`, `harga_gadget`, `brand`, `deskripsi_gadget`, `gambar`, `tanggal_input`, `id_jenis`) VALUES
(7, 20000000.00, 'iPhone', 'iPhone 15 Pro Max', 'iPhone.jpg', '2024-06-05', 1),
(9, 25000000.00, 'Samsung', 'Samsung Galaxy S23 Ultra', 'Samsung Galaxy S23 Ultra.jpg', '2024-06-05', 1),
(10, 15000000.00, 'MSI', 'MSI GF66 Katana', 'MSI GF66 Katana.jpg', '2024-06-05', 2),
(13, 6000000.00, 'POCO', 'POCO F4 5G', 'POCOF4.jpeg', '2024-06-20', 1);

-- --------------------------------------------------------

--
-- Table structure for table `jenis_gadget`
--

CREATE TABLE `jenis_gadget` (
  `id_jenis` int(11) NOT NULL,
  `jenis_gadget` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jenis_gadget`
--

INSERT INTO `jenis_gadget` (`id_jenis`, `jenis_gadget`) VALUES
(1, 'Smartphone'),
(2, 'Laptop'),
(3, 'Tablet'),
(4, 'Kamera Digital'),
(5, 'Headphone'),
(6, 'Aksesoris Lainnya');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `gadgets`
--
ALTER TABLE `gadgets`
  ADD PRIMARY KEY (`id_gadget`),
  ADD KEY `fk_id_jenis` (`id_jenis`);

--
-- Indexes for table `jenis_gadget`
--
ALTER TABLE `jenis_gadget`
  ADD PRIMARY KEY (`id_jenis`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `gadgets`
--
ALTER TABLE `gadgets`
  MODIFY `id_gadget` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `jenis_gadget`
--
ALTER TABLE `jenis_gadget`
  MODIFY `id_jenis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `gadgets`
--
ALTER TABLE `gadgets`
  ADD CONSTRAINT `fk_id_jenis` FOREIGN KEY (`id_jenis`) REFERENCES `jenis_gadget` (`id_jenis`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
