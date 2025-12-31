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
-- Table structure for table `Challan_Master`
--

CREATE TABLE `Challan_Master` (
  `id` int(11) NOT NULL,
  `Challan_Id` varchar(255) DEFAULT NULL,
  `Part_No` varchar(255) DEFAULT NULL,
  `Description` varchar(300) DEFAULT NULL,
  `Qty` int(11) NOT NULL,
  `Mach_No` varchar(255) DEFAULT NULL,
  `Issue_To` varchar(255) DEFAULT NULL,
  `Non_Return` varchar(10) DEFAULT NULL,
  `isDeleted` int(11) DEFAULT 0,
  `CreatedBy` int(11) NOT NULL,
  `CreatedDtm` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `Challan_Master`
--

INSERT INTO `Challan_Master` (`id`, `Challan_Id`, `Part_No`, `Description`, `Qty`, `Mach_No`, `Issue_To`, `Non_Return`, `isDeleted`, `CreatedBy`, `CreatedDtm`) VALUES
(1, '1', '3877', 'test01', 6, '470', '620', 'Yes', 0, 1, '2024-02-13 22:53:08'),
(2, '1', '3880', 'test02', 7, '468', '721', 'Yes', 0, 1, '2024-02-13 22:53:08'),
(5, '4', '3865', 'Part 1', 5, '467', '732', 'No', 0, 1, '2024-02-15 18:40:34'),
(6, '4', '3841', 'Part 2', 2, '452', '721', 'Yes', 0, 1, '2024-02-15 18:40:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Challan_Master`
--
ALTER TABLE `Challan_Master`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Challan_Master`
--
ALTER TABLE `Challan_Master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
