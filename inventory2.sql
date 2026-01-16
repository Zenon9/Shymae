-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 16, 2026 at 02:56 AM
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
-- Database: `inventory2`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `name` varchar(255) NOT NULL,
  `admin_id` int(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` set('Lab Administrator','Dean') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`name`, `admin_id`, `password`, `role`) VALUES
('Glogerlie Libarnes Jumandos', 1, '$2y$10$CIeUHawzrUzuBr9Jc4wuleC.VfkxOLJDp/402zU8XGExihnViHAtG', 'Dean');

-- --------------------------------------------------------

--
-- Stand-in structure for view `current_equipment_assignments`
-- (See below for the actual view)
--
CREATE TABLE `current_equipment_assignments` (
`equipment_id` int(11)
,`equipment_name` varchar(100)
,`serial_no` varchar(100)
,`equipment_status` varchar(50)
,`lab_id` int(11)
,`lab_name` varchar(100)
,`location` varchar(200)
,`assigned_date` date
,`assigned_by` varchar(100)
);

-- --------------------------------------------------------

--
-- Table structure for table `equipment`
--

CREATE TABLE `equipment` (
  `equipment_id` int(11) NOT NULL,
  `equipment_name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `brand` varchar(50) DEFAULT NULL,
  `model` varchar(50) DEFAULT NULL,
  `serial_no` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `equipment_assignment`
--

CREATE TABLE `equipment_assignment` (
  `assignment_id` int(11) NOT NULL,
  `equipment_id` int(11) NOT NULL,
  `lab_id` int(11) NOT NULL,
  `assigned_date` date NOT NULL DEFAULT curdate(),
  `returned_date` date DEFAULT NULL,
  `assigned_by_staff_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `equipment_assignment`
--
DELIMITER $$
CREATE TRIGGER `check_single_active_assignment` BEFORE INSERT ON `equipment_assignment` FOR EACH ROW BEGIN
    IF NEW.returned_date IS NULL THEN
        IF EXISTS (
            SELECT 1 FROM EQUIPMENT_ASSIGNMENT 
            WHERE equipment_id = NEW.equipment_id 
            AND returned_date IS NULL
            AND assignment_id != COALESCE(NEW.assignment_id, 0)
        ) THEN
            SIGNAL SQLSTATE '45000' 
            SET MESSAGE_TEXT = 'Equipment already has an active assignment';
        END IF;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `lab`
--

CREATE TABLE `lab` (
  `lab_id` int(11) NOT NULL,
  `lab_name` varchar(100) NOT NULL,
  `location` varchar(200) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `maintenance`
--

CREATE TABLE `maintenance` (
  `maintenance_id` int(11) NOT NULL,
  `maintenance_date` date NOT NULL,
  `issue_description` text DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `equipment_id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `staff_name` varchar(100) NOT NULL,
  `role` varchar(50) DEFAULT NULL CHECK (`role` in ('IT','Technician','instructor')),
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure for view `current_equipment_assignments`
--
DROP TABLE IF EXISTS `current_equipment_assignments`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `current_equipment_assignments`  AS SELECT `e`.`equipment_id` AS `equipment_id`, `e`.`equipment_name` AS `equipment_name`, `e`.`serial_no` AS `serial_no`, `e`.`status` AS `equipment_status`, `l`.`lab_id` AS `lab_id`, `l`.`lab_name` AS `lab_name`, `l`.`location` AS `location`, `ea`.`assigned_date` AS `assigned_date`, `s`.`staff_name` AS `assigned_by` FROM (((`equipment` `e` join `equipment_assignment` `ea` on(`e`.`equipment_id` = `ea`.`equipment_id`)) join `lab` `l` on(`ea`.`lab_id` = `l`.`lab_id`)) left join `staff` `s` on(`ea`.`assigned_by_staff_id` = `s`.`staff_id`)) WHERE `ea`.`returned_date` is null ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `equipment`
--
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`equipment_id`),
  ADD UNIQUE KEY `serial_no` (`serial_no`);

--
-- Indexes for table `equipment_assignment`
--
ALTER TABLE `equipment_assignment`
  ADD PRIMARY KEY (`assignment_id`),
  ADD KEY `assigned_by_staff_id` (`assigned_by_staff_id`),
  ADD KEY `idx_equipment_assignment_equipment` (`equipment_id`),
  ADD KEY `idx_equipment_assignment_lab` (`lab_id`);

--
-- Indexes for table `lab`
--
ALTER TABLE `lab`
  ADD PRIMARY KEY (`lab_id`);

--
-- Indexes for table `maintenance`
--
ALTER TABLE `maintenance`
  ADD PRIMARY KEY (`maintenance_id`),
  ADD KEY `idx_maintenance_equipment` (`equipment_id`),
  ADD KEY `idx_maintenance_staff` (`staff_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `equipment_assignment`
--
ALTER TABLE `equipment_assignment`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `maintenance`
--
ALTER TABLE `maintenance`
  MODIFY `maintenance_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `equipment_assignment`
--
ALTER TABLE `equipment_assignment`
  ADD CONSTRAINT `equipment_assignment_ibfk_1` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`equipment_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `equipment_assignment_ibfk_2` FOREIGN KEY (`lab_id`) REFERENCES `lab` (`lab_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `equipment_assignment_ibfk_3` FOREIGN KEY (`assigned_by_staff_id`) REFERENCES `staff` (`staff_id`) ON DELETE SET NULL;

--
-- Constraints for table `maintenance`
--
ALTER TABLE `maintenance`
  ADD CONSTRAINT `maintenance_ibfk_1` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`equipment_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `maintenance_ibfk_2` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
