-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 19, 2024 at 05:17 PM
-- Server version: 10.11.6-MariaDB-cll-lve
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u545683245_reachcrm_uat`
--

-- --------------------------------------------------------

--
-- Table structure for table `GatePass_Master`
--

CREATE TABLE `GatePass_Master` (
  `id` int(11) NOT NULL,
  `Challan_Id` int(11) NOT NULL,
  `Challan_Mst_Id` int(11) NOT NULL,
  `Cost` varchar(255) NOT NULL,
  `Remarks` varchar(300) NOT NULL,
  `isDeleted` int(11) NOT NULL DEFAULT 0,
  `CreatedBy` int(11) NOT NULL,
  `CreatedDtm` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `GatePass_Master`
--

INSERT INTO `GatePass_Master` (`id`, `Challan_Id`, `Challan_Mst_Id`, `Cost`, `Remarks`, `isDeleted`, `CreatedBy`, `CreatedDtm`) VALUES
(1, 1, 1, '22', 'test1', 0, 1, '2024-02-13 22:54:30'),
(2, 1, 2, '34', 'df', 0, 1, '2024-02-13 22:54:30'),
(3, 4, 5, '2000', 'R1', 0, 1, '2024-02-16 12:03:08'),
(4, 4, 6, '1000', 'R2', 0, 1, '2024-02-16 12:03:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `GatePass_Master`
--
ALTER TABLE `GatePass_Master`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `GatePass_Master`
--
ALTER TABLE `GatePass_Master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
