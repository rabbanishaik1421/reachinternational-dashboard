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
-- Table structure for table `Challan_Approvers`
--

CREATE TABLE `Challan_Approvers` (
  `id` int(11) NOT NULL,
  `Challan_No` varchar(255) DEFAULT NULL,
  `Approver_Id` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  `isDeleted` int(11) DEFAULT 0,
  `Created_By` int(11) DEFAULT NULL,
  `CreatedDtm` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `Challan_Approvers`
--

INSERT INTO `Challan_Approvers` (`id`, `Challan_No`, `Approver_Id`, `status`, `isDeleted`, `Created_By`, `CreatedDtm`) VALUES
(1, 'RICN01', 833, 1, 0, 1, '2024-02-13 22:53:05'),
(4, 'RICN02', 149, 0, 0, 1, '2024-02-15 18:40:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Challan_Approvers`
--
ALTER TABLE `Challan_Approvers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Challan_Approvers`
--
ALTER TABLE `Challan_Approvers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
