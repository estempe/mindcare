-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2025 at 05:43 AM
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
-- Database: `mindcare`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `AdminID` varchar(10) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`AdminID`, `Username`, `Password`, `Name`, `Email`, `CreatedAt`) VALUES
('ADM001', 'admin', '$2y$10$K0q77/cw0nbU90/wZ2PFlOiC3fOPncq4m4wUvr9HttkQ8TNtC9dZy', 'Administrator MindCare', 'admin@mindcare.com', '2025-12-06 17:27:57');

-- --------------------------------------------------------

--
-- Table structure for table `article`
--

CREATE TABLE `article` (
  `ArticleID` varchar(10) NOT NULL,
  `AdminID` varchar(10) DEFAULT NULL,
  `Title` varchar(200) NOT NULL,
  `Category` enum('Mahasiswa','Remaja','Umum') NOT NULL,
  `ArticleDate` date DEFAULT curdate(),
  `Content` text NOT NULL,
  `ImageURL` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `article`
--

INSERT INTO `article` (`ArticleID`, `AdminID`, `Title`, `Category`, `ArticleDate`, `Content`, `ImageURL`) VALUES
('ART001', 'ADM001', 'Mengatasi Stres Akademik', 'Mahasiswa', '2024-01-15', 'Stres akademik adalah hal yang umum dialami mahasiswa...', 'assets\\mengatasi_stress_akademik.jpg'),
('ART002', 'ADM001', 'Menjaga Pola Tidur Sehat', 'Remaja', '2024-01-10', 'Tidur yang cukup sangat penting untuk kesehatan mental...', 'assets\\menjaga_pola_tidur_sehat.jpg'),
('ART003', 'ADM001', 'Membangun Hubungan Positif', 'Umum', '2024-01-05', 'Hubungan yang sehat dapat meningkatkan kesejahteraan mental...', 'assets\\membangun_hubungan_positif.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `counselingsession`
--

CREATE TABLE `counselingsession` (
  `SessionID` int(11) NOT NULL,
  `UserID` varchar(10) DEFAULT NULL,
  `PsychologistID` varchar(10) DEFAULT NULL,
  `AdminID` varchar(10) DEFAULT NULL,
  `CounselingType` enum('Chat Online','Video Call','Telepon') NOT NULL,
  `CounselingDate` datetime NOT NULL,
  `Duration` varchar(20) DEFAULT NULL,
  `Notes` text DEFAULT NULL,
  `Status` enum('Pending','Approved','Rejected','Completed') DEFAULT 'Pending',
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `emergencycontact`
--

CREATE TABLE `emergencycontact` (
  `ServiceName` varchar(100) NOT NULL,
  `EmergencyNum` varchar(20) NOT NULL,
  `AdminID` varchar(10) DEFAULT NULL,
  `ServiceType` enum('Medis','Keamanan','Psikologis') NOT NULL,
  `UpdatedAt` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergencycontact`
--

INSERT INTO `emergencycontact` (`ServiceName`, `EmergencyNum`, `AdminID`, `ServiceType`, `UpdatedAt`) VALUES
('Ambulance', '119', 'ADM001', 'Medis', '2025-12-06 17:27:57'),
('Hotline Kemenkes', '119 ext 8', 'ADM001', 'Psikologis', '2025-12-06 17:27:57');

-- --------------------------------------------------------

--
-- Table structure for table `forumthread`
--

CREATE TABLE `forumthread` (
  `ThreadID` varchar(10) NOT NULL,
  `UserID` varchar(10) DEFAULT NULL,
  `AdminID` varchar(10) DEFAULT NULL,
  `ThreadTitle` varchar(200) NOT NULL,
  `ThreadContent` text NOT NULL,
  `ForumDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `IsSticky` tinyint(1) DEFAULT 0,
  `CreatedByAdmin` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `forum_replies`
--

CREATE TABLE `forum_replies` (
  `ReplyID` varchar(10) NOT NULL,
  `ThreadID` varchar(10) NOT NULL,
  `UserID` varchar(10) DEFAULT NULL,
  `ReplyContent` text NOT NULL,
  `ReplyDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `AdminID` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mentalhealthtest`
--

CREATE TABLE `mentalhealthtest` (
  `TestID` varchar(10) NOT NULL,
  `UserID` varchar(10) DEFAULT NULL,
  `TestDate` date DEFAULT curdate(),
  `Score` int(11) NOT NULL,
  `Feedback` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `psychologist`
--

CREATE TABLE `psychologist` (
  `PsychologistID` varchar(10) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Specialization` varchar(100) DEFAULT NULL,
  `Education` text DEFAULT NULL,
  `Experience` varchar(100) DEFAULT NULL,
  `Availability` enum('Available','Busy','Full') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `psychologist`
--

INSERT INTO `psychologist` (`PsychologistID`, `Name`, `Specialization`, `Education`, `Experience`, `Availability`) VALUES
('PSY001', 'Dr. Sarah Utami, M.Psi', 'Psikolog Klinis', 'S2 Psikologi Klinis - Universitas Indonesia', '10 tahun', 'Available'),
('PSY002', 'dr. Budi Santoso, Sp.KJ', 'Psikiater', 'Spesialis Kedokteran Jiwa - FKUI', '15 tahun', 'Available'),
('PSY003', 'Dinda Pertiwi, S.Psi', 'Konselor Teman Sebaya', 'S1 Psikologi - Universitas Gadjah Mada', '5 tahun', 'Full');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `UserID` varchar(10) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `RegistrationDate` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`AdminID`),
  ADD UNIQUE KEY `Username` (`Username`);

--
-- Indexes for table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`ArticleID`),
  ADD KEY `AdminID` (`AdminID`);

--
-- Indexes for table `counselingsession`
--
ALTER TABLE `counselingsession`
  ADD PRIMARY KEY (`SessionID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `PsychologistID` (`PsychologistID`),
  ADD KEY `AdminID` (`AdminID`);

--
-- Indexes for table `emergencycontact`
--
ALTER TABLE `emergencycontact`
  ADD PRIMARY KEY (`ServiceName`),
  ADD KEY `AdminID` (`AdminID`);

--
-- Indexes for table `forumthread`
--
ALTER TABLE `forumthread`
  ADD PRIMARY KEY (`ThreadID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `AdminID` (`AdminID`);

--
-- Indexes for table `forum_replies`
--
ALTER TABLE `forum_replies`
  ADD PRIMARY KEY (`ReplyID`),
  ADD KEY `ThreadID` (`ThreadID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `AdminID` (`AdminID`);

--
-- Indexes for table `mentalhealthtest`
--
ALTER TABLE `mentalhealthtest`
  ADD PRIMARY KEY (`TestID`),
  ADD KEY `UserID` (`UserID`);

--
-- Indexes for table `psychologist`
--
ALTER TABLE `psychologist`
  ADD PRIMARY KEY (`PsychologistID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `counselingsession`
--
ALTER TABLE `counselingsession`
  MODIFY `SessionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100003;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `article`
--
ALTER TABLE `article`
  ADD CONSTRAINT `article_ibfk_1` FOREIGN KEY (`AdminID`) REFERENCES `admin` (`AdminID`) ON DELETE SET NULL;

--
-- Constraints for table `counselingsession`
--
ALTER TABLE `counselingsession`
  ADD CONSTRAINT `counselingsession_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE CASCADE,
  ADD CONSTRAINT `counselingsession_ibfk_2` FOREIGN KEY (`PsychologistID`) REFERENCES `psychologist` (`PsychologistID`) ON DELETE CASCADE,
  ADD CONSTRAINT `counselingsession_ibfk_3` FOREIGN KEY (`AdminID`) REFERENCES `admin` (`AdminID`) ON DELETE SET NULL;

--
-- Constraints for table `emergencycontact`
--
ALTER TABLE `emergencycontact`
  ADD CONSTRAINT `emergencycontact_ibfk_1` FOREIGN KEY (`AdminID`) REFERENCES `admin` (`AdminID`) ON DELETE SET NULL;

--
-- Constraints for table `forumthread`
--
ALTER TABLE `forumthread`
  ADD CONSTRAINT `forumthread_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE SET NULL,
  ADD CONSTRAINT `forumthread_ibfk_2` FOREIGN KEY (`AdminID`) REFERENCES `admin` (`AdminID`) ON DELETE SET NULL;

--
-- Constraints for table `forum_replies`
--
ALTER TABLE `forum_replies`
  ADD CONSTRAINT `forum_replies_ibfk_1` FOREIGN KEY (`ThreadID`) REFERENCES `forumthread` (`ThreadID`) ON DELETE CASCADE,
  ADD CONSTRAINT `forum_replies_ibfk_2` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE SET NULL,
  ADD CONSTRAINT `forum_replies_ibfk_3` FOREIGN KEY (`AdminID`) REFERENCES `admin` (`AdminID`) ON DELETE SET NULL;

--
-- Constraints for table `mentalhealthtest`
--
ALTER TABLE `mentalhealthtest`
  ADD CONSTRAINT `mentalhealthtest_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
