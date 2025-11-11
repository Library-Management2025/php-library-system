-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Generation Time: Nov 11, 2025 at 08:47 AM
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
-- Database: `library`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookregister`
--

CREATE TABLE `bookregister` (
  `bkid` int(11) NOT NULL,
  `bkname` varchar(50) NOT NULL,
  `bkauthor` varchar(50) NOT NULL,
  `bkedition` int(11) NOT NULL,
  `bkpublisher` varchar(50) NOT NULL,
  `bkcopy` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookregister`
--

INSERT INTO `bookregister` (`bkid`, `bkname`, `bkauthor`, `bkedition`, `bkpublisher`, `bkcopy`) VALUES
(1, 'pathummayude aadu', 'bhasheer', 1, 'dc', 2),
(2, 'karthika', 'ajith', 2, 'dc', 1),
(5, 'diya', 'abc', 1, 'fd', 2),
(6, 'bbb', 'sdfsdf', 2, 'ef', 1),
(7, 'www', 'eee', 1, 'rrrttt', 4);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookregister`
--
ALTER TABLE `bookregister`
  ADD PRIMARY KEY (`bkid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookregister`
--
ALTER TABLE `bookregister`
  MODIFY `bkid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
