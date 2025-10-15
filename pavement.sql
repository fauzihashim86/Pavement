-- --------------------------------------------------------
-- Host:                         172.17.0.34
-- Server version:               5.5.8-log - MySQL Community Server (GPL)
-- Server OS:                    Win32
-- HeidiSQL Version:             10.2.0.5599
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;


-- Dumping database structure for pavement
DROP DATABASE IF EXISTS `pavement`;
CREATE DATABASE IF NOT EXISTS `pavement` /*!40100 DEFAULT CHARACTER SET latin1 */;
USE `pavement`;

-- Dumping structure for table pavement.access
DROP TABLE IF EXISTS `access`;
CREATE TABLE IF NOT EXISTS `access` (
  `access_id` int(11) NOT NULL AUTO_INCREMENT,
  `access_user_id` int(11) DEFAULT NULL,
  `access_level` int(11) DEFAULT '4' COMMENT '0:Super Admin , 1:Admin, 2:Admin & Data Entry, 3:Data Entry, 4:Viewer',
  PRIMARY KEY (`access_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

-- Dumping data for table pavement.access: 4 rows
/*!40000 ALTER TABLE `access` DISABLE KEYS */;
INSERT INTO `access` (`access_id`, `access_user_id`, `access_level`) VALUES
	(9, 4044, 0),
	(5, 3884, 2),
	(6, 4319, 2),
	(7, 8, 0),
	(8, 412, 0);
/*!40000 ALTER TABLE `access` ENABLE KEYS */;

-- Dumping structure for table pavement.bound
DROP TABLE IF EXISTS `bound`;
CREATE TABLE IF NOT EXISTS `bound` (
  `bound_id` int(11) NOT NULL AUTO_INCREMENT,
  `bound_desc` varchar(50) DEFAULT NULL,
  `bound_code` varchar(5) DEFAULT NULL,
  `bound_status_id` int(11) DEFAULT '1',
  PRIMARY KEY (`bound_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

-- Dumping data for table pavement.bound: 2 rows
/*!40000 ALTER TABLE `bound` DISABLE KEYS */;
INSERT INTO `bound` (`bound_id`, `bound_desc`, `bound_code`, `bound_status_id`) VALUES
	(1, 'East Bound', 'EB', 1),
	(2, 'West Bound', 'WB', 1);
/*!40000 ALTER TABLE `bound` ENABLE KEYS */;

-- Dumping structure for table pavement.cost
DROP TABLE IF EXISTS `cost`;
CREATE TABLE IF NOT EXISTS `cost` (
  `cost_id` int(11) NOT NULL AUTO_INCREMENT,
  `cost_toll_id` int(11) DEFAULT NULL,
  `cost_treat_id` int(11) DEFAULT NULL,
  `cost_value` double DEFAULT NULL,
  `cost_year` year(4) DEFAULT NULL,
  PRIMARY KEY (`cost_id`)
) ENGINE=MyISAM AUTO_INCREMENT=29 DEFAULT CHARSET=latin1;

-- Dumping data for table pavement.cost: 19 rows
/*!40000 ALTER TABLE `cost` DISABLE KEYS */;
INSERT INTO `cost` (`cost_id`, `cost_toll_id`, `cost_treat_id`, `cost_value`, `cost_year`) VALUES
	(1, 2, 3, 123222.75, '2020'),
	(2, 2, 4, 415057.21, '2020'),
	(3, 2, 5, 271307.21, '2020'),
	(4, 2, 8, 183222.72, '2020'),
	(5, 2, 9, 387523.42, '2020'),
	(6, 2, 10, 52500, '2020'),
	(7, 1, 6, 100175.85, '2020'),
	(8, 2, 6, 112881.48, '2020'),
	(9, 1, 10, 51500, '2020'),
	(10, 1, 3, 125710.53, '2020'),
	(11, 1, 5, 279651.32, '2020'),
	(12, 1, 9, 0, '2020'),
	(13, 1, 4, 0, '2020'),
	(20, 1, 12, 430473.68, '2020'),
	(21, 2, 12, 394406.87, '2020'),
	(22, 1, 13, 504815.79, '2020'),
	(28, 1, 3, 200000, '2021'),
	(25, 1, 11, 249552.63, '2020'),
	(26, 2, 11, 242938.96, '2020');
/*!40000 ALTER TABLE `cost` ENABLE KEYS */;

-- Dumping structure for table pavement.form
DROP TABLE IF EXISTS `form`;
CREATE TABLE IF NOT EXISTS `form` (
  `form_id` int(11) NOT NULL AUTO_INCREMENT,
  `form_company_id` int(11) NOT NULL,
  `form_toll_id` int(11) NOT NULL,
  `form_treat_id` int(11) NOT NULL,
  `form_year` year(4) NOT NULL,
  `form_bound_id` int(11) NOT NULL,
  `form_lane_id` varchar(50) NOT NULL,
  `form_km_from` double NOT NULL,
  `form_km_to` double NOT NULL,
  `form_length` int(11) NOT NULL,
  `form_area` int(11) NOT NULL,
  `form_laneKM` double NOT NULL,
  `form_update_by` varchar(50) NOT NULL,
  `form_update_date` datetime NOT NULL,
  `form_status_id` double NOT NULL DEFAULT '3',
  PRIMARY KEY (`form_id`)
) ENGINE=MyISAM AUTO_INCREMENT=56 DEFAULT CHARSET=latin1;

-- Dumping data for table pavement.form: 37 rows
/*!40000 ALTER TABLE `form` DISABLE KEYS */;
INSERT INTO `form` (`form_id`, `form_company_id`, `form_toll_id`, `form_treat_id`, `form_year`, `form_bound_id`, `form_lane_id`, `form_km_from`, `form_km_to`, `form_length`, `form_area`, `form_laneKM`, `form_update_by`, `form_update_date`, `form_status_id`) VALUES
	(19, 8, 2, 3, '2022', 1, '3', 76.25, 76.5, 250, 1038, 0.277, '4319', '2022-09-13 12:01:12', 3),
	(20, 8, 2, 9, '2022', 2, '1', 76.8, 76.46, 340, 1411, 0.376, '4319', '2022-09-13 12:02:02', 3),
	(21, 8, 2, 3, '2022', 2, '3', 76.8, 76.7, 100, 415, 0.111, '4319', '2022-09-13 12:02:36', 3),
	(22, 8, 2, 3, '2022', 1, '3', 77.2, 77.6, 400, 1660, 0.443, '4319', '2022-09-13 12:03:14', 3),
	(23, 8, 2, 4, '2022', 1, '1', 78.6, 78.8, 200, 830, 0.221, '4319', '2022-09-13 12:04:57', 3),
	(24, 8, 2, 4, '2022', 1, '1', 79.8, 79.9, 100, 415, 0.111, '4319', '2022-09-13 12:05:37', 3),
	(25, 8, 2, 4, '2022', 1, '1', 80.16, 80.55, 390, 1619, 0.432, '4319', '2022-09-13 12:05:59', 3),
	(26, 8, 2, 3, '2022', 1, '3', 80.16, 80.55, 390, 1619, 0.432, '4319', '2022-09-13 12:06:37', 3),
	(27, 8, 2, 3, '2022', 1, '3', 80.98, 82.09, 1110, 4607, 1.228, '4319', '2022-09-13 12:07:05', 3),
	(28, 8, 2, 3, '2022', 1, '3', 82.95, 83.59, 640, 2656, 0.708, '4319', '2022-09-13 12:07:33', 3),
	(29, 8, 2, 3, '2022', 2, '3', 84.51, 84.325, 185, 768, 0.205, '4319', '2022-09-13 12:08:14', 3),
	(30, 8, 2, 3, '2022', 2, '3', 84.82, 84.76, 60, 249, 0.066, '4319', '2022-09-13 12:08:58', 3),
	(31, 8, 2, 3, '2022', 2, '1', 87.42, 87.3, 120, 498, 0.133, '4319', '2022-09-13 12:09:34', 3),
	(32, 8, 2, 3, '2022', 1, '3', 90.7, 90.815, 115, 477, 0.127, '4319', '2022-09-13 12:11:33', 3),
	(33, 8, 2, 3, '2022', 2, '1', 92.2, 91.8, 400, 1660, 0.443, '4319', '2022-09-13 12:12:30', 3),
	(34, 8, 2, 3, '2022', 2, '3', 96.38, 96.28, 100, 415, 0.111, '4319', '2022-09-13 12:13:49', 3),
	(35, 8, 2, 4, '2022', 2, '1', 100.3, 100.6, 300, 1245, 0.332, '4319', '2022-09-13 12:15:05', 3),
	(36, 8, 2, 4, '2022', 1, '3', 100.32, 100.48, 160, 664, 0.177, '4319', '2022-09-13 12:19:47', 3),
	(37, 8, 2, 4, '2022', 1, '1', 109.55, 109.7, 150, 623, 0.166, '4319', '2022-09-13 12:20:26', 3),
	(38, 8, 2, 3, '2022', 1, '3', 109.55, 109.7, 150, 623, 0.166, '4319', '2022-09-13 12:21:18', 3),
	(39, 8, 2, 9, '2022', 2, '1', 110.3, 110.15, 150, 623, 0.166, '4319', '2022-09-13 12:22:06', 3),
	(40, 8, 2, 3, '2022', 1, '3', 115.23, 115.3, 70, 291, 0.077, '4319', '2022-09-13 12:22:50', 3),
	(41, 8, 2, 8, '2022', 1, '3', 115.3, 115.35, 50, 208, 0.055, '4319', '2022-09-13 12:43:06', 3),
	(42, 8, 2, 4, '2022', 1, '1', 118.69, 118.865, 175, 726, 0.194, '4319', '2022-09-13 12:47:59', 3),
	(43, 8, 2, 9, '2022', 2, '1', 118.55, 118.185, 365, 1515, 0.404, '4319', '2022-09-13 12:48:52', 3),
	(44, 8, 2, 4, '2022', 1, '1', 120.58, 120.87, 290, 1204, 0.321, '4319', '2022-09-13 12:49:28', 3),
	(45, 8, 2, 3, '2022', 1, '3', 120.73, 120.87, 140, 581, 0.155, '4319', '2022-09-13 12:50:21', 3),
	(46, 8, 2, 9, '2022', 2, '1', 122.52, 122.32, 200, 830, 0.221, '4319', '2022-09-13 12:50:55', 3),
	(47, 8, 2, 9, '2022', 2, '1', 123.7, 123, 700, 2905, 0.775, '4319', '2022-09-13 12:51:26', 3),
	(48, 8, 2, 9, '2022', 2, '1', 124.5, 124.4, 100, 415, 0.111, '4319', '2022-09-13 12:51:55', 3),
	(49, 8, 2, 3, '2022', 1, '3', 124.85, 124.95, 100, 415, 0.111, '4319', '2022-09-13 12:52:29', 3),
	(50, 8, 2, 9, '2022', 2, '1', 126.95, 126.85, 100, 415, 0.111, '4319', '2022-09-13 12:53:09', 3),
	(51, 8, 2, 3, '2022', 1, '1', 128.4, 128.95, 550, 2283, 0.609, '4319', '2022-09-13 12:53:45', 3),
	(52, 8, 2, 3, '2022', 2, '3', 128.95, 128.4, 550, 2283, 0.609, '4319', '2022-09-13 12:54:11', 3),
	(53, 8, 2, 4, '2022', 1, '1', 130.27, 130.37, 100, 415, 0.111, '4319', '2022-09-13 12:55:12', 3),
	(54, 8, 2, 3, '2022', 1, '3', 135.98, 136.155, 175, 726, 0.194, '4319', '2022-09-13 12:55:52', 3),
	(55, 8, 2, 3, '2022', 2, '1', 137.4, 137.11, 290, 1204, 0.321, '4319', '2022-09-13 12:56:33', 3);
/*!40000 ALTER TABLE `form` ENABLE KEYS */;

-- Dumping structure for table pavement.lane
DROP TABLE IF EXISTS `lane`;
CREATE TABLE IF NOT EXISTS `lane` (
  `lane_id` int(11) NOT NULL AUTO_INCREMENT,
  `lane_desc` varchar(50) DEFAULT NULL,
  `lane_code` varchar(5) DEFAULT NULL,
  `lane_type` varchar(10) DEFAULT NULL,
  `lane_status_id` int(11) DEFAULT '1',
  PRIMARY KEY (`lane_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

-- Dumping data for table pavement.lane: 5 rows
/*!40000 ALTER TABLE `lane` DISABLE KEYS */;
INSERT INTO `lane` (`lane_id`, `lane_desc`, `lane_code`, `lane_type`, `lane_status_id`) VALUES
	(1, 'Slow Lane', 'SL', 'Main Line', 1),
	(2, 'Middle Lane', 'ML', 'Main Line', 1),
	(3, 'Fast Lane', 'FL', 'Main Line', 1),
	(4, 'Interchange', 'INT', 'Other Line', 1),
	(5, 'Laybay / Rest & Service Area', 'RSA', 'Other Line', 1);
/*!40000 ALTER TABLE `lane` ENABLE KEYS */;

-- Dumping structure for table pavement.menu
DROP TABLE IF EXISTS `menu`;
CREATE TABLE IF NOT EXISTS `menu` (
  `menu_id` int(11) NOT NULL AUTO_INCREMENT,
  `menu_sub` int(11) NOT NULL DEFAULT '0',
  `menu_desc` varchar(50) DEFAULT NULL,
  `menu_file` varchar(50) DEFAULT NULL,
  `menu_icon` varchar(50) DEFAULT NULL,
  `menu_status_id` int(11) DEFAULT '1',
  `menu_sort` int(11) DEFAULT NULL,
  `menu_access` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`menu_id`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=latin1;

-- Dumping data for table pavement.menu: 13 rows
/*!40000 ALTER TABLE `menu` DISABLE KEYS */;
INSERT INTO `menu` (`menu_id`, `menu_sub`, `menu_desc`, `menu_file`, `menu_icon`, `menu_status_id`, `menu_sort`, `menu_access`) VALUES
	(1, 0, 'Dashboard', 'dashboard.php', 'fas fa-tachometer-alt', 1, 1, '0,1,2,3,4'),
	(2, 0, 'Report', NULL, 'fas fa-book', 1, 3, '0,1,2,3,4'),
	(3, 0, 'Masterfile', NULL, 'fas fa-table', 1, 4, '0,1,2'),
	(4, 0, 'Sign Out', 'logout.php', 'fas fa-sign-out-alt', 1, 6, '0,1,2,3,4'),
	(5, 3, 'System Setting', 'setting.php', 'fas fa-users-cog', 1, 2, '0,1,2'),
	(6, 0, 'Treatment', NULL, 'fas fa-road', 1, 2, '0,2,3'),
	(7, 6, 'IKRAM', 'new.php', 'fas fa-building', 1, 1, '0,2,3'),
	(8, 6, 'TERRATECH', 'new.php', 'fas fa-building', 1, 2, '0,2,3'),
	(9, 6, 'WORK DONE', 'new.php', 'fas fa-building', 1, 3, '0,2,3'),
	(10, 2, 'Stripmap', 'stripmap.php', 'far fa-map', 1, 1, '0,1,2,3,4'),
	(11, 2, 'Summary', 'summary.php', 'fas fa-equals', 1, 2, '0,1,2,3,4'),
	(12, 3, 'User Access', 'user.php', 'fas fa-user-shield', 1, 1, '0,1,2'),
	(20, 0, 'User Manual', 'manual.php', 'fa fa-book-reader', 1, 5, '0,1,2,3,4');
/*!40000 ALTER TABLE `menu` ENABLE KEYS */;

-- Dumping structure for table pavement.report
DROP TABLE IF EXISTS `report`;
CREATE TABLE IF NOT EXISTS `report` (
  `report_id` int(11) NOT NULL AUTO_INCREMENT,
  `report_desc` text,
  `report_status_id` int(11) DEFAULT '1',
  PRIMARY KEY (`report_id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

-- Dumping data for table pavement.report: 3 rows
/*!40000 ALTER TABLE `report` DISABLE KEYS */;
INSERT INTO `report` (`report_id`, `report_desc`, `report_status_id`) VALUES
	(1, 'Pavement Rehabiltation Works - Summary', 1),
	(2, 'Pavement Rehabiltation Works - Treatment', 1),
	(3, 'Treatment Works - Summary', 1);
/*!40000 ALTER TABLE `report` ENABLE KEYS */;

-- Dumping structure for table pavement.status
DROP TABLE IF EXISTS `status`;
CREATE TABLE IF NOT EXISTS `status` (
  `status_id` int(11) NOT NULL AUTO_INCREMENT,
  `status_desc` varchar(50) NOT NULL DEFAULT '0',
  PRIMARY KEY (`status_id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;

-- Dumping data for table pavement.status: 2 rows
/*!40000 ALTER TABLE `status` DISABLE KEYS */;
INSERT INTO `status` (`status_id`, `status_desc`) VALUES
	(1, 'Active'),
	(2, 'Inactive');
/*!40000 ALTER TABLE `status` ENABLE KEYS */;

-- Dumping structure for table pavement.toll
DROP TABLE IF EXISTS `toll`;
CREATE TABLE IF NOT EXISTS `toll` (
  `toll_id` int(11) NOT NULL AUTO_INCREMENT,
  `toll_name` text,
  `toll_code` varchar(6) DEFAULT NULL,
  `toll_start` double DEFAULT NULL,
  `toll_end` double DEFAULT NULL,
  `toll_main` double DEFAULT '0',
  `toll_ramp` double DEFAULT '0',
  `toll_rsa` double DEFAULT '0',
  `toll_lane` varchar(10) DEFAULT NULL,
  `toll_laneKM` int(11) DEFAULT NULL,
  `toll_status_id` int(11) DEFAULT '13',
  PRIMARY KEY (`toll_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

-- Dumping data for table pavement.toll: 2 rows
/*!40000 ALTER TABLE `toll` DISABLE KEYS */;
INSERT INTO `toll` (`toll_id`, `toll_name`, `toll_code`, `toll_start`, `toll_end`, `toll_main`, `toll_ramp`, `toll_rsa`, `toll_lane`, `toll_laneKM`, `toll_status_id`) VALUES
	(1, 'KUALA LUMPUR - KARAK HIGHWAY (KLK)', 'KLK', 19.2, 79.2, 288.6, 8.7, 0, '1,2,3', 3650, 1),
	(2, 'EAST COAST EXPRESSWAY PHASE 1 (ECE 1)', 'ECE1', 76.2, 250.6, 697.6, 78, 13.3, '1,3', 3750, 1);
/*!40000 ALTER TABLE `toll` ENABLE KEYS */;

-- Dumping structure for table pavement.treatment
DROP TABLE IF EXISTS `treatment`;
CREATE TABLE IF NOT EXISTS `treatment` (
  `treat_id` int(11) NOT NULL AUTO_INCREMENT,
  `treat_desc` text,
  `treat_code` varchar(50) DEFAULT NULL,
  `treat_color` varchar(7) DEFAULT NULL,
  `treat_cost` double DEFAULT '0',
  `treat_status_id` int(11) DEFAULT '1',
  PRIMARY KEY (`treat_id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;

-- Dumping data for table pavement.treatment: 11 rows
/*!40000 ALTER TABLE `treatment` DISABLE KEYS */;
INSERT INTO `treatment` (`treat_id`, `treat_desc`, `treat_code`, `treat_color`, `treat_cost`, `treat_status_id`) VALUES
	(11, 'MILL & PAVE 110 - \r\nAC28 (60mm)\r\nACWC20 (50mm)', 'MP 110', '#FF8C00', 242938.96, 1),
	(3, 'MILL & PAVE 50 - \r\nACWC20 (50mm)', 'MP 50', '#DC143C', 123222.75, 1),
	(4, 'MILL & PAVE 225 - \r\nDBM40 (100mm)\r\nAC28 (75mm)\r\nACWC20 (50mm)', 'MP 225', '#800080', 415057.21, 1),
	(5, 'MILL & PAVE 125 - \r\nAC28 (75mm)\r\nACWC20 (50mm)', 'MP 125', '#EBD60F', 271307.21, 1),
	(6, 'Overlay 50mm', 'OL50', '#0E100F', 112881.48, 1),
	(8, 'MILL & REGULATE 75 - \r\nACWC20 (75mm)', 'MR 75', '#2288D5', 183222.72, 1),
	(9, 'MILL & PAVE 205 - \r\nDBM40 (80mm)\r\nAC28 (75mm)\r\nACWC20 (50mm)', 'MP 205', '#A0522D', 387523.42, 1),
	(10, 'MICROSURFACING', 'MICRO', '#899499', 52500, 1),
	(12, 'MILL & PAVE 210 - DBM40 (100mm) AC28 (60mm) ACWC20 (50mm)', 'MP 210', '#228B22', 394406.87, 1),
	(13, 'MILL & PAVE 250 - DBM40 (140mm) AC28 (60mm) ACWC20 (50mm)', 'MP 250', '#DB7093', 0, 1),
	(14, 'MILL & REGULATE 70 - ACWC20 (70mm)', 'MR 70', '#87CEEB', 171567.26, 1);
/*!40000 ALTER TABLE `treatment` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IF(@OLD_FOREIGN_KEY_CHECKS IS NULL, 1, @OLD_FOREIGN_KEY_CHECKS) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
