-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 18, 2025 at 08:46 AM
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
-- Database: `employee_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `firstname_ar` varchar(100) NOT NULL,
  `lastname_ar` varchar(100) NOT NULL,
  `firstname_fr` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `lastname_fr` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `position` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `fonction` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `department` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `place_of_birth` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `wilaya_of_birth` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status` enum('Active','On Leave','Inactive') CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `email` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `date_fonction` date DEFAULT NULL,
  `recruitmentDate` date DEFAULT NULL,
  `lastGradeDate` date DEFAULT NULL,
  `birthDate` date NOT NULL,
  `superior_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `firstname_ar`, `lastname_ar`, `firstname_fr`, `lastname_fr`, `position`, `fonction`, `department`, `place_of_birth`, `wilaya_of_birth`, `status`, `email`, `phone`, `date_fonction`, `recruitmentDate`, `lastGradeDate`, `birthDate`, `superior_id`, `created_at`, `updated_at`) VALUES
(1, '???', '????', 'Jean', 'Dupont', 'Software Engineer', 'Développeur Senior', 'IT', 'Casablanca', 'Algiers', 'Active', 'jean.dupont@company.com', '(555) 123-4567', '2010-03-12', '2010-03-12', '2015-06-20', '1985-05-15', NULL, '2025-10-17 18:00:19', '2025-10-17 18:00:19'),
(2, '????', '?????', 'Marie', 'Martin', 'HR Manager', 'Responsable RH', 'HR', 'Rabat', 'Oran', 'Active', 'marie.martin@company.com', '(555) 234-5678', '2015-08-05', '2015-08-05', '2018-09-05', '1990-12-22', NULL, '2025-10-17 18:00:19', '2025-10-17 18:00:19'),
(3, '?????', '??????', 'Michael', 'Wilson', 'IT Manager', 'Chef de Service IT', 'IT', 'Alger', 'Algiers', 'Active', 'michael.w@company.com', '(555) 345-6789', '2018-05-10', '2018-05-10', '2022-12-01', '1975-08-20', 2, '2025-10-17 18:00:19', '2025-10-17 18:00:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `superior_id` (`superior_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`superior_id`) REFERENCES `employees` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
