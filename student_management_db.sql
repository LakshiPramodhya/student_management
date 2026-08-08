-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2026 at 09:05 AM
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
-- Database: `student_management_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `applicant`
--

CREATE TABLE `applicant` (
  `NICno` varchar(12) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(200) NOT NULL,
  `contact_no` varchar(10) NOT NULL,
  `olresult` enum('pass','fail') NOT NULL,
  `age` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applicant`
--

INSERT INTO `applicant` (`NICno`, `name`, `address`, `contact_no`, `olresult`, `age`) VALUES
('199934764322', 'Sahan Gamage', 'Puththalama', '0918773456', 'pass', 19),
('200061245111', 'Kamal', 'Colombo', '0701234561', 'pass', 20),
('200061245112', 'Nimal', 'Galle', '0712345678', 'fail', 23),
('200061245113', 'Saman', 'Kurunegala', '0714756412', 'pass', 22),
('200061245114', 'Kasun', 'Kandy', '0776543210', 'pass', 26),
('200061245115', 'Amal', 'Matara', '0765432198', 'fail', 21),
('200061245120', 'Nimal Perera', 'Habaraduwa', '0712345678', 'pass', 20),
('200345677854', 'Ruwani Kalpana', 'Homagama', '0772345567', 'pass', 19),
('234567890190', 'Pawani Nethmini', 'Kurunagala', '0783254879', 'fail', 27);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`username`, `password`) VALUES
('admin', 'admin123'),
('user1', 'user123'),
('user2', 'user123'),
('user3', 'user123'),
('user4', 'user123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applicant`
--
ALTER TABLE `applicant`
  ADD PRIMARY KEY (`NICno`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`username`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
