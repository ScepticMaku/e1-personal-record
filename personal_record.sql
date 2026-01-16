-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 16, 2026 at 01:52 PM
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
-- Database: `personal_record`
--

-- --------------------------------------------------------

--
-- Table structure for table `personal_data`
--

CREATE TABLE `personal_data` (
  `id` int(11) NOT NULL,
  `ss_number` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `suffix` varchar(255) DEFAULT NULL,
  `date_of_birth` varchar(255) NOT NULL,
  `sex` varchar(255) NOT NULL,
  `civil_status` varchar(255) NOT NULL,
  `tax_id_number` varchar(255) DEFAULT NULL,
  `nationality` varchar(255) NOT NULL,
  `religion` varchar(255) DEFAULT NULL,
  `pob_city` varchar(255) NOT NULL,
  `pob_province` varchar(255) NOT NULL,
  `pob_country` varchar(255) NOT NULL,
  `ha_bldg_name` varchar(255) DEFAULT NULL,
  `ha_blk_number` varchar(255) DEFAULT NULL,
  `ha_street_name` varchar(255) DEFAULT NULL,
  `ha_subdivision` varchar(255) DEFAULT NULL,
  `ha_barangay` varchar(255) DEFAULT NULL,
  `ha_city` varchar(255) DEFAULT NULL,
  `ha_province` varchar(255) DEFAULT NULL,
  `ha_country` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) NOT NULL,
  `email_address` varchar(255) NOT NULL,
  `telephone_number` varchar(255) DEFAULT NULL,
  `father_lname` varchar(255) DEFAULT NULL,
  `father_fname` varchar(255) DEFAULT NULL,
  `father_mname` varchar(255) DEFAULT NULL,
  `father_suffix` varchar(255) DEFAULT NULL,
  `maiden_lname` varchar(255) DEFAULT NULL,
  `maiden_fname` varchar(255) DEFAULT NULL,
  `maiden_mname` varchar(255) DEFAULT NULL,
  `maiden_suffix` varchar(255) DEFAULT NULL,
  `spouse-lname` varchar(100) DEFAULT NULL,
  `spouse-fname` varchar(100) DEFAULT NULL,
  `spouse-mname` varchar(100) DEFAULT NULL,
  `spouse_suffix` varchar(10) DEFAULT NULL,
  `spouse-dob` varchar(10) DEFAULT NULL,
  `child1-lname` varchar(100) DEFAULT NULL,
  `child1-fname` varchar(100) DEFAULT NULL,
  `child1-mname` varchar(100) DEFAULT NULL,
  `child1-suffix` varchar(10) DEFAULT NULL,
  `child1-dob` varchar(10) DEFAULT NULL,
  `child2-lname` varchar(100) DEFAULT NULL,
  `child2-fname` varchar(100) DEFAULT NULL,
  `child2-mname` varchar(100) DEFAULT NULL,
  `child2-suffix` varchar(10) DEFAULT NULL,
  `child2-dob` varchar(10) DEFAULT NULL,
  `child3-lname` varchar(100) DEFAULT NULL,
  `child3-fname` varchar(100) DEFAULT NULL,
  `child3-mname` varchar(100) DEFAULT NULL,
  `child3-suffix` varchar(10) DEFAULT NULL,
  `child3-dob` varchar(10) DEFAULT NULL,
  `child4-lname` varchar(100) DEFAULT NULL,
  `child4-fname` varchar(100) DEFAULT NULL,
  `child4-mname` varchar(100) DEFAULT NULL,
  `child4-suffix` varchar(10) DEFAULT NULL,
  `child4-dob` varchar(10) DEFAULT NULL,
  `child5-lname` varchar(100) DEFAULT NULL,
  `child5-fname` varchar(100) DEFAULT NULL,
  `child5-mname` varchar(100) DEFAULT NULL,
  `child5-suffix` varchar(10) DEFAULT NULL,
  `child5-dob` varchar(10) DEFAULT NULL,
  `other-beneficiary1-lname` varchar(100) DEFAULT NULL,
  `other-beneficiary1-fname` varchar(100) DEFAULT NULL,
  `other-beneficiary1-mname` varchar(100) DEFAULT NULL,
  `other-beneficiary1-suffix` varchar(10) DEFAULT NULL,
  `other-beneficiary1-relationship` varchar(50) DEFAULT NULL,
  `other-beneficiary1-dob` varchar(10) DEFAULT NULL,
  `other-beneficiary2-lname` varchar(100) DEFAULT NULL,
  `other-beneficiary2-fname` varchar(100) DEFAULT NULL,
  `other-beneficiary2-mname` varchar(100) DEFAULT NULL,
  `other-beneficiary2-suffix` varchar(10) DEFAULT NULL,
  `other-beneficiary2-relationship` varchar(50) DEFAULT NULL,
  `other-beneficiary2-dob` varchar(10) DEFAULT NULL,
  `profession` varchar(255) DEFAULT NULL,
  `year_started` varchar(255) DEFAULT NULL,
  `monthly_earnings` varchar(255) DEFAULT NULL,
  `foreign_address` varchar(255) DEFAULT NULL,
  `ofw_monthly_earnings` varchar(255) DEFAULT NULL,
  `flexi_fund` varchar(255) DEFAULT NULL,
  `ss_ref_no` varchar(255) DEFAULT NULL,
  `monthly_income` varchar(255) DEFAULT NULL,
  `working_spouse_signature_path` varchar(255) DEFAULT NULL,
  `certification_signature_path` varchar(255) DEFAULT NULL,
  `certification_date` varchar(255) DEFAULT NULL,
  `right_thumb_path` varchar(255) DEFAULT NULL,
  `right_index_path` varchar(255) DEFAULT NULL,
  `business_code` varchar(100) DEFAULT NULL,
  `ss_contribution` varchar(100) DEFAULT NULL,
  `start_of_payment` varchar(100) DEFAULT NULL,
  `working_spouse_msc` varchar(100) DEFAULT NULL,
  `flexi_fund_application` varchar(100) DEFAULT NULL,
  `received_by_path` varchar(100) DEFAULT NULL,
  `receive_datetime` varchar(100) DEFAULT NULL,
  `received_processed_by_path` varchar(100) DEFAULT NULL,
  `process_datetime` varchar(100) DEFAULT NULL,
  `reviewed_by_path` varchar(100) DEFAULT NULL,
  `review_datetime` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `personal_data`
--

INSERT INTO `personal_data` (`id`, `ss_number`, `last_name`, `first_name`, `middle_name`, `suffix`, `date_of_birth`, `sex`, `civil_status`, `tax_id_number`, `nationality`, `religion`, `pob_city`, `pob_province`, `pob_country`, `ha_bldg_name`, `ha_blk_number`, `ha_street_name`, `ha_subdivision`, `ha_barangay`, `ha_city`, `ha_province`, `ha_country`, `phone_number`, `email_address`, `telephone_number`, `father_lname`, `father_fname`, `father_mname`, `father_suffix`, `maiden_lname`, `maiden_fname`, `maiden_mname`, `maiden_suffix`, `spouse-lname`, `spouse-fname`, `spouse-mname`, `spouse_suffix`, `spouse-dob`, `child1-lname`, `child1-fname`, `child1-mname`, `child1-suffix`, `child1-dob`, `child2-lname`, `child2-fname`, `child2-mname`, `child2-suffix`, `child2-dob`, `child3-lname`, `child3-fname`, `child3-mname`, `child3-suffix`, `child3-dob`, `child4-lname`, `child4-fname`, `child4-mname`, `child4-suffix`, `child4-dob`, `child5-lname`, `child5-fname`, `child5-mname`, `child5-suffix`, `child5-dob`, `other-beneficiary1-lname`, `other-beneficiary1-fname`, `other-beneficiary1-mname`, `other-beneficiary1-suffix`, `other-beneficiary1-relationship`, `other-beneficiary1-dob`, `other-beneficiary2-lname`, `other-beneficiary2-fname`, `other-beneficiary2-mname`, `other-beneficiary2-suffix`, `other-beneficiary2-relationship`, `other-beneficiary2-dob`, `profession`, `year_started`, `monthly_earnings`, `foreign_address`, `ofw_monthly_earnings`, `flexi_fund`, `ss_ref_no`, `monthly_income`, `working_spouse_signature_path`, `certification_signature_path`, `certification_date`, `right_thumb_path`, `right_index_path`, `business_code`, `ss_contribution`, `start_of_payment`, `working_spouse_msc`, `flexi_fund_application`, `received_by_path`, `receive_datetime`, `received_processed_by_path`, `process_datetime`, `reviewed_by_path`, `review_datetime`) VALUES
(10, '123123', 'test', 'test', 'test', 'test', '', 'Male', 'Single', '2342243', 'Filipino', 'test', 'City of Naga', 'Cebu', 'Philippines', '', 'test', 'test', 'test', 'test0', 'City of Negros', 'Cebu', 'Philippines', 'test', 'test@gmail.com', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(11, '123123', 'test', 'test', 'test', 'test', '', 'Male', 'Single', '2342243', 'Filipino', 'test', 'City of Naga', 'Cebu', 'Philippines', '', 'test', 'test', 'test', 'test0', 'City of Negros', 'Cebu', 'Philippines', 'test', 'test@gmail.com', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(12, '123123', 'test', 'test', 'test', 'test', '', 'Male', 'Single', '2342243', 'Filipino', 'test', 'City of Naga', 'Cebu', 'Philippines', '', 'test', 'test', 'test', 'test0', 'City of Negros', 'Cebu', 'Philippines', 'test', 'test@gmail.com', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(13, '123123', 'test', 'test', 'test', 'test', '2013-02-05', 'Male', 'Single', '2342243', 'Filipino', 'test', 'City of Naga', 'Cebu', 'Philippines', '', 'test', 'test', 'test', 'test0', 'City of Negros', 'Cebu', 'Philippines', 'test', 'test@gmail.com', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '', 'test', 'tes', 'test', 'test', '2026-01-11', 'test', 'test', 'test', 'test', '2026-01-22', 'ttest', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', '2026-01-13', 'test', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', 'test', '2026-01-14', 'test', 'test', 'test', 'test', 'test', '2025-12-30', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(14, '123123', 'test', 'test', 'test', 'test', '2013-02-05', 'Male', 'Single', '2342243', 'Filipino', 'test', 'City of Naga', 'Cebu', 'Philippines', '', 'test', 'test', 'test', 'test0', 'City of Negros', 'Cebu', 'Philippines', 'test', 'test@gmail.com', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '', 'test', 'tes', 'test', 'test', '2026-01-11', 'test', 'test', 'test', 'test', '2026-01-22', 'ttest', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', '2026-01-13', 'test', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', 'test', '2026-01-14', 'test', 'test', 'test', 'test', 'test', '2025-12-30', 'test', 'test', '', 'test', '', 'yes', 'teset', 'tes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(15, '123123', 'test', 'test', 'test', 'test', '2013-02-05', 'Male', 'Single', '2342243', 'Filipino', 'test', 'City of Naga', 'Cebu', 'Philippines', '', 'test', 'test', 'test', 'test0', 'City of Negros', 'Cebu', 'Philippines', 'test', 'test@gmail.com', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '', 'test', 'tes', 'test', 'test', '2026-01-11', 'test', 'test', 'test', 'test', '2026-01-22', 'ttest', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', '2026-01-13', 'test', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', 'test', '2026-01-14', 'test', 'test', 'test', 'test', 'test', '2025-12-30', 'test', 'test', '', 'test', '', 'yes', 'teset', 'tes', NULL, NULL, '2026-01-08', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(16, '123123', 'test', 'test', 'test', 'test', '2013-02-05', 'Male', 'Single', '2342243', 'Filipino', 'test', 'City of Naga', 'Cebu', 'Philippines', '', 'test', 'test', 'test', 'test0', 'City of Negros', 'Cebu', 'Philippines', 'test', 'test@gmail.com', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '', 'test', 'tes', 'test', 'test', '2026-01-11', 'test', 'test', 'test', 'test', '2026-01-22', 'ttest', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', '2026-01-13', 'test', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', 'test', '2026-01-14', 'test', 'test', 'test', 'test', 'test', '2025-12-30', 'test', 'test', '', 'test', '', 'yes', 'teset', 'tes', NULL, NULL, '2026-01-08', NULL, NULL, 'test', 'test', 'test', '', 'yes', NULL, '2026-01-16T14:04', NULL, '2026-01-16T14:04', NULL, '2026-01-16T14:04'),
(17, '123123', 'test', 'test', 'test', 'test', '2013-02-05', 'Male', 'Single', '2342243', 'Filipino', 'test', 'City of Naga', 'Cebu', 'Philippines', '', 'test', 'test', 'test', 'test0', 'City of Negros', 'Cebu', 'Philippines', 'test', 'test@gmail.com', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '', 'test', 'tes', 'test', 'test', '2026-01-11', 'test', 'test', 'test', 'test', '2026-01-22', 'ttest', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', '2026-01-13', 'test', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', 'test', '2026-01-14', 'test', 'test', 'test', 'test', 'test', '2025-12-30', 'test', 'test', '', 'test', '', 'yes', 'teset', 'tes', NULL, NULL, '2026-01-08', NULL, NULL, 'test', 'test', 'test', '', 'yes', NULL, '2026-01-16T14:04', NULL, '2026-01-16T14:04', NULL, '2026-01-16T14:04'),
(18, '123123', 'test', 'test', 'test', 'test', '2013-02-05', 'Male', 'Single', '2342243', 'Filipino', 'test', 'City of Naga', 'Cebu', 'Philippines', '', 'test', 'test', 'test', 'test0', 'City of Negros', 'Cebu', 'Philippines', 'test', 'test@gmail.com', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '', 'test', 'tes', 'test', 'test', '2026-01-11', 'test', 'test', 'test', 'test', '2026-01-22', 'ttest', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', '2026-01-13', 'test', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', 'test', '2026-01-14', 'test', 'test', 'test', 'test', 'test', '2025-12-30', 'test', 'test', '', 'test', '', 'yes', 'teset', 'tes', NULL, NULL, '2026-01-08', NULL, NULL, 'test', 'test', 'test', '', 'yes', NULL, '2026-01-16T14:04', NULL, '2026-01-16T14:04', NULL, '2026-01-16T14:04'),
(19, '123123', 'test', 'test', 'test', 'test', '2013-02-05', 'Male', 'Single', '2342243', 'Filipino', 'test', 'City of Naga', 'Cebu', 'Philippines', '', 'test', 'test', 'test', 'test0', 'City of Negros', 'Cebu', 'Philippines', 'test', 'test@gmail.com', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '', 'test', 'tes', 'test', 'test', '2026-01-11', 'test', 'test', 'test', 'test', '2026-01-22', 'ttest', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', '2026-01-13', 'test', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', 'test', '2026-01-14', 'test', 'test', 'test', 'test', 'test', '2025-12-30', 'test', 'test', '', 'test', '', 'yes', 'teset', 'tes', NULL, NULL, '2026-01-08', NULL, NULL, 'test', 'test', 'test', '', 'yes', NULL, '2026-01-16T14:04', NULL, '2026-01-16T14:04', NULL, '2026-01-16T14:04'),
(20, '123123', 'test', 'test', 'test', 'test', '2007-01-17', 'Male', 'Single', '2342243', 'Filipino', 'test', 'City of Naga', 'Cebu', 'Philippines', '', 'test', 'test', 'test', 'test0', 'City of Negros', 'Cebu', 'Philippines', 'test', 'test@gmail.com', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '', 'test', 'tes', 'test', 'test', '2026-01-11', 'test', 'test', 'test', 'test', '2026-01-22', 'ttest', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', '2026-01-13', 'test', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', 'test', '2026-01-14', 'test', 'test', 'test', 'test', 'test', '2025-12-30', 'test', 'test', 'test', 'test', 'test', 'yes', 'test', 'test', NULL, NULL, '2026-01-08', NULL, NULL, 'test', 'test', 'tst', 'test', 'yes', NULL, '2026-01-16T14:17', NULL, '2026-01-16T14:17', NULL, '2026-01-16T14:17'),
(21, '123123', 'test', 'test', 'test', 'test', '2007-01-17', 'Male', 'Single', '2342243', 'Filipino', 'test', 'City of Naga', 'Cebu', 'Philippines', '', 'test', 'test', 'test', 'test0', 'City of Negros', 'Cebu', 'Philippines', 'test', 'test@gmail.com', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '', 'test', 'tes', 'test', 'test', '2026-01-11', 'test', 'test', 'test', 'test', '2026-01-22', 'ttest', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', '2026-01-13', 'test', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', 'test', '2026-01-14', 'test', 'test', 'test', 'test', 'test', '2025-12-30', 'test', 'test', 'test', 'test', 'test', 'yes', 'test', 'test', NULL, NULL, '2026-01-08', NULL, NULL, 'test', 'test', 'tst', 'test', 'yes', NULL, '2026-01-16T14:17', NULL, '2026-01-16T14:17', NULL, '2026-01-16T14:17'),
(22, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, NULL, '', NULL, NULL, '', '', '', '', '', NULL, '', NULL, '', NULL, ''),
(23, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, NULL, '', NULL, NULL, '', '', '', '', '', NULL, '', NULL, '', NULL, ''),
(24, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, NULL, '', NULL, NULL, '', '', '', '', '', NULL, '', NULL, '', NULL, ''),
(25, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, NULL, '', NULL, NULL, '', '', '', '', '', NULL, '', NULL, '', NULL, ''),
(26, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '6969e78230447_1768548226.png', NULL, '', NULL, NULL, '', '', '', '', '', NULL, '', NULL, '', NULL, ''),
(27, '123123', 'test', 'test', 'test', 'test', '2007-01-17', 'Male', 'Single', '2342243', 'Filipino', 'test', 'City of Naga', 'Cebu', 'Philippines', '', 'test', 'test', 'test', 'test0', 'City of Negros', 'Cebu', 'Philippines', 'test', 'test@gmail.com', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '', 'test', 'tes', 'test', 'test', '2026-01-11', 'test', 'test', 'test', 'test', '2026-01-22', 'ttest', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', '2026-01-13', 'test', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', 'test', '2026-01-14', 'test', 'test', 'test', 'test', 'test', '2025-12-30', 'test', 'test', 'test', 'test', 'test', 'yes', 'test', 'test', '6969e7cc80f7d_1768548300.png', NULL, '2026-01-01', '6969e7cc80fbe_1768548300.png', '6969e7cc80fd3_1768548300.png', 'test', 'test', 'tst', 'test', 'yes', '6969e7cc80fe6_1768548300.png', '2026-01-16T14:17', '6969e7cc81008_1768548300.jpg', '2026-01-16T14:17', '6969e7cc8101c_1768548300.png', '2026-01-16T14:17'),
(28, '123123', 'test', 'test', 'test', 'test', '2007-01-17', 'Male', 'Single', '2342243', 'Filipino', 'test', 'City of Naga', 'Cebu', 'Philippines', '', 'test', 'test', 'test', 'test0', 'City of Negros', 'Cebu', 'Philippines', 'test', 'test@gmail.com', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '', 'test', 'tes', 'test', 'test', '2026-01-11', 'test', 'test', 'test', 'test', '2026-01-22', 'ttest', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', '2026-01-13', 'test', 'test', 'test', 'test', '2026-01-20', 'test', 'test', 'test', 'test', 'test', '2026-01-14', 'test', 'test', 'test', 'test', 'test', '2025-12-30', 'test', 'test', 'test', 'test', 'test', 'yes', 'test', 'test', '6969e7e85c2a1_1768548328.png', '6969e7e85c4db_1768548328.png', '2026-01-01', '6969e7e85c626_1768548328.png', '6969e7e85c743_1768548328.png', 'test', 'test', 'tst', 'test', 'yes', '6969e7e85c861_1768548328.png', '2026-01-16T14:17', '6969e7e85c983_1768548328.jpg', '2026-01-16T14:17', '6969e7e85ca9c_1768548328.png', '2026-01-16T14:17'),
(29, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', NULL, NULL, '', NULL, NULL, '', '', '', '', '', NULL, '', NULL, '', NULL, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `personal_data`
--
ALTER TABLE `personal_data`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `personal_data`
--
ALTER TABLE `personal_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
