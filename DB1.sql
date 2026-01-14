-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 07, 2024 at 09:01 PM
-- Server version: 10.11.7-MariaDB-1:10.11.7+maria~ubu2204
-- PHP Version: 8.2.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `DB1`
--

-- --------------------------------------------------------

--
-- Stand-in structure for view `Report`
-- (See below for the actual view)
--
CREATE TABLE `Report` (
`username` varchar(255)
,`name` varchar(255)
,`Nid` varchar(255)
,`Gov` varchar(255)
,`Serv` varchar(255)
,`Rdate` date
);

-- --------------------------------------------------------

--
-- Table structure for table `Reservations`
--

CREATE TABLE `Reservations` (
  `id` varchar(255) NOT NULL,
  `Gov` varchar(255) NOT NULL,
  `Serv` varchar(255) NOT NULL,
  `Rdate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Reservations`
--

INSERT INTO `Reservations` (`id`, `Gov`, `Serv`, `Rdate`) VALUES
('2', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-03-31'),
('3', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-03-31'),
('1', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-03-31'),
('2', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-03-31'),
('1', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-03-31'),
('3', 'قنا', 'تصحيح محرر موثق', '2024-04-01'),
('HossamHassan ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-03-31'),
('HossamHassan ', 'أسيوط', 'تصحيح محرر موثق', '2024-03-07'),
('Abdullah2001 ', 'إسكندرية', 'تصحيح محرر موثق', '2024-04-01'),
('1 ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-03'),
('HossamHassan ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-01'),
('HossamHassan ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-01'),
('HossamHassan ', 'البحيره', 'توكيل رسمي شامل (بنوك – عام)', '2024-04-01'),
('Mohamed salem ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-01'),
('Mohamed salem ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-01'),
('Mohamed salem ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-01'),
('Ahmed  ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-01'),
('Ahmed  ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-01'),
('Ahmed  ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-01'),
('Abdullahyoussef01 ', 'إسكندرية', 'توكيل رسمي شامل (بنوك – عام)', '2024-04-02'),
('HossamHassan ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-02'),
('HossamHassan ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-04'),
('Ahmed  ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-04'),
('Abdullah2001 ', 'البحيره', 'توكيل عام قضايا', '2024-04-04'),
('U ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-05'),
('Alaa ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-06'),
('1 ', 'إسكندرية', 'توكيل عام قضايا', '2024-04-06'),
('1 ', 'البحيره', 'تحرير توكيل عام رسمي', '2024-04-06'),
('Abdullah2001 ', 'البحيره', 'تحرير توكيل عام رسمي', '2024-04-30'),
('Abdullah2001 ', 'إسكندرية', 'توكيل رسمي شامل (بنوك – عام)', '2024-04-23'),
('1 ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-06'),
('2 ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-06'),
('3 ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-06'),
('1 ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-06'),
('1 ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-06'),
('3 ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-06'),
('3 ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-06'),
('2 ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-06'),
('1 ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-06'),
('HossamHassan ', 'إسكندرية', 'تحرير توكيل عام رسمي', '2024-04-06'),
('HossamHassan ', 'الدقهليه', 'توكيل رسمي شامل (بنوك – عام)', '2024-04-07');

-- --------------------------------------------------------

--
-- Table structure for table `USers`
--

CREATE TABLE `USers` (
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `Nid` varchar(255) NOT NULL,
  `Prv` int(11) NOT NULL,
  `Phone` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `USers`
--

INSERT INTO `USers` (`username`, `password`, `name`, `email`, `Nid`, `Prv`, `Phone`) VALUES
('1', '1', 'ali', 'fdsad@dsa.dsad', '1', 0, '54545454'),
('2', '2', 'Hasan', 'dsafdas@Ddsad.dd', '2', 0, '65436354325'),
('3', '3', 'Hosam', 'afsa@dsafdsf.fds', '3', 0, '5468324'),
('admin', 'admin', 'المدير', '', '', 1, ''),
('حسام حسن', '123456789', 'حسام', 'Hossam@gmail.com', '123456789', 0, '5468324'),
('HossamHassan', '2', 'Hossam', 'Hossamh@gmail.com', '6', 0, '5468324'),
('Abdullah2001', 'aa112233445566', 'عبدالله السيد ', 'bedo4099@gmail.com', '30103041800523', 0, '321313323'),
('عمرزروبوب', 'ترتربوبو', 'رتبتبتب', 'رتترتببتر', '1584484', 0, '23423624'),
('تربترر', 'بعبتبت', 'تبتب', 'بت', 'بتبتبت', 0, '3245632421'),
('Mohamed salem', '13579511', 'Mohamed', 'Midoziko911@yahoo.com', '30102100201234', 0, '560.015144'),
('Ahmed ', '01206106090', 'احمد جمعه ', 'ag289432@gmail.com', '30008231800471', 0, '673453101224214'),
('Abdullahyoussef01', 'youssef1711', 'Abdalla youssef', 'abdalla.youssef312@gmail.com', '30101240201017', 0, '65985325'),
('ترتر', 'تبتب', 'بهن', 'تبتبل', 'لتتل', 0, '532387254'),
('U', 'u', 'U', 'U', 'U', 0, '89655326'),
('Jfbdbdb', 'jdjfhfj', 'Jfjfj', 'Ndjxu', '847464738', 0, '32635890765'),
('Alaa', 'asdfghjkl', 'Alaa saed', 'Alaasaedss.com', '354335564333334', 0, '4564873552'),
('Aa', 'aa', 'Aaaa', 'Aa', 'Aa', 0, '046431231`2');

-- --------------------------------------------------------

--
-- Structure for view `Report`
--
DROP TABLE IF EXISTS `Report`;

CREATE ALGORITHM=UNDEFINED DEFINER=`Soltan`@`%` SQL SECURITY DEFINER VIEW `Report`  AS SELECT `USers`.`username` AS `username`, `USers`.`name` AS `name`, `USers`.`Nid` AS `Nid`, `Reservations`.`Gov` AS `Gov`, `Reservations`.`Serv` AS `Serv`, `Reservations`.`Rdate` AS `Rdate` FROM (`USers` join `Reservations`) WHERE `USers`.`username` = `Reservations`.`id` ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
