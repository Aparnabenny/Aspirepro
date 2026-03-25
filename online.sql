-- phpMyAdmin SQL Dump
-- version 4.6.6
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Sep 19, 2024 at 07:20 AM
-- Server version: 5.7.17-log
-- PHP Version: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `online`
--

-- --------------------------------------------------------

--
-- Table structure for table `company_reg`
--

CREATE TABLE `company_reg` (
  `company_id` int(11) NOT NULL,
  `companyname` varchar(50) NOT NULL,
  `license` varchar(50) NOT NULL,
  `district` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL,
  `pincode` varchar(50) NOT NULL,
  `mobile` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `photo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `company_reg`
--

INSERT INTO `company_reg` (`company_id`, `companyname`, `license`, `district`, `city`, `pincode`, `mobile`, `email`, `photo`) VALUES
(17, 'Google', '789456', 'Lucknow', 'Lucknow', '683522', '8945784589', 'google@gmail.com', '../uploads/GOOGLE.jpg'),
(18, 'Accenture', 'GH1234', 'kochi', 'kochi', '678909', '9987654332', 'accenture@gmail.com', '../uploads/best.jpg'),
(19, 'wipro', 'BGI12345T', 'ALAPPUZHA', 'alappuzha', '678909', '9978651223', 'wipro@gmail.com', '../uploads/wipro.jpg'),
(21, 'TCS', 'tcs123', 'Ernakulam', 'kochi', '658429', '8075647147', 'tcs123@gmail.com', '../uploads/72be42c1a0988932ea3cc969f4d6f4e7.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `feedback_company`
--

CREATE TABLE `feedback_company` (
  `feedbackcomp_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `feedback` varchar(50) NOT NULL,
  `company_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `feedback_student`
--

CREATE TABLE `feedback_student` (
  `feedbackstud_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `feedback` varchar(50) NOT NULL,
  `student_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `feedback_student`
--

INSERT INTO `feedback_student` (`feedbackstud_id`, `name`, `feedback`, `student_id`) VALUES
(3, 'Joyal ', 'bvcbfg', 'joyal@gmail.com'),
(4, 'Joyal ', 'bvcbfg', 'joyal@gmail.com'),
(5, 'Kiran George', 'GOod', 'kiran@gmail.com'),
(6, 'manila', 'hhhh', 'athulya@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `type` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`username`, `password`, `type`, `status`) VALUES
('abin@gmail.com', '789456123', 'student', '0'),
('accenture@gmail.com', '123456', 'company', '1'),
('admin', 'admin', 'admin', ''),
('athulya@gmail.com', '123456', 'student', '1'),
('google@gmail.com', '1234', 'company', '1'),
('joyal@gmail.com', '123', 'student', '1'),
('kiran@gmail.com', '123', 'student', '1'),
('manila@gmail.com', 'abcdef', 'student', '1'),
('saneem@gmail.com', 'saneem', 'student', '1'),
('tcs123@gmail.com', '123456', 'company', '0'),
('wipro@gmail.com', '123456', 'company', '1');

-- --------------------------------------------------------

--
-- Table structure for table `mark`
--

CREATE TABLE `mark` (
  `mark_id` int(10) NOT NULL,
  `ten` varchar(50) NOT NULL,
  `tenyear` year(4) NOT NULL,
  `name` varchar(50) NOT NULL,
  `twelve` varchar(10) NOT NULL,
  `twelveyear` year(4) NOT NULL,
  `iname` varchar(50) NOT NULL,
  `degree` varchar(10) NOT NULL,
  `degyear` year(4) NOT NULL,
  `insname` varchar(50) NOT NULL,
  `stream` varchar(50) NOT NULL,
  `special` varchar(50) NOT NULL,
  `student` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mark`
--

INSERT INTO `mark` (`mark_id`, `ten`, `tenyear`, `name`, `twelve`, `twelveyear`, `iname`, `degree`, `degyear`, `insname`, `stream`, `special`, `student`) VALUES
(5, '89%', 2010, 'SNMHSS School', '78%', 2013, 'HMYHSS School', '72%', 2016, 'SNMIT College', 'BCA', 'IT', 'joyal@gmail.com'),
(7, '89', 2017, 'abc', '90', 2016, 'hss', '68', 2018, 'govt poly', 'bsc', 'it', 'athulya@gmail.com'),
(8, '78', 2010, 'IHRD', '90', 2011, 'IHRD', '99', 2013, 'IHRD', 'degree', 'Computer', 'manila@gmail.com'),
(9, '90', 2020, 'lfs', '93', 2022, 'snhss', '100', 2025, 'igc', 'bsc cs', 'computer science', 'abin@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `requisition_form`
--

CREATE TABLE `requisition_form` (
  `requisition_id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `cv` varchar(50) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `date` varchar(50) NOT NULL,
  `venue` varchar(50) NOT NULL,
  `time` varchar(50) NOT NULL,
  `company` varchar(50) NOT NULL,
  `j_date` varchar(50) NOT NULL,
  `description` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `requisition_form`
--

INSERT INTO `requisition_form` (`requisition_id`, `name`, `email`, `phone`, `cv`, `student_id`, `date`, `venue`, `time`, `company`, `j_date`, `description`) VALUES
(5, 'Joyal ', 'joyal@gmail.com', '2147483647', '../uploads/dowry.pdf', 'joyal@gmail.com', '', 'dhdhdhdhh', '11.00', '18', '2019-10-01', 'hello Joyal,\r\n  You are selected for this position.\r\n       Thank You'),
(6, 'annu', 't@gmail.com', '123234', 'sdgg', 'tdf', '35436', 'zsdg', 'sdg', '20', 'fbfdg', 'szdgf'),
(7, 'Kiran George', 'kiran@gmail.com', '2147483647', '../uploads/L3.jpg', 'kiran@gmail.com', '2023-09-07', 'menaka', '10.00 AM-2.00 PM', '18', '2023-09-14', 'hello kiran,\r\nyou are selected on this position'),
(8, 'manila', 'athulya@gmail.com', '6363636', '../uploads/abcd.jpg', 'athulya@gmail.com', '', 'kochi', '11.00', '22', '', 'ITS GOOD'),
(9, 'Aparna Benny', 'athulya@gmail.com', '8113809516', '../uploads/aparna.pdf', 'athulya@gmail.com', ' ', ' ', ' ', '21', '', ''),
(10, 'Aparna Benny', 'athulya@gmail.com', '8113809516', '../uploads/aparna1.pdf', 'athulya@gmail.com', ' ', ' ', ' ', '18', '', ''),
(11, 'Aparna Benny', 'manila@gmail.com', '8113809516', '../uploads/aparnfhsjfsfa.pdf', 'manila@gmail.com', '', 'kochi', '11.00', '23', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `result`
--

CREATE TABLE `result` (
  `placement_id` int(11) NOT NULL,
  `requisition_id` int(50) NOT NULL,
  `join_date` varchar(50) NOT NULL,
  `description` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `result`
--

INSERT INTO `result` (`placement_id`, `requisition_id`, `join_date`, `description`) VALUES
(9, 5, 'fgmnbkg', '2019-09-26');

-- --------------------------------------------------------

--
-- Table structure for table `student_reg`
--

CREATE TABLE `student_reg` (
  `student_id` int(11) NOT NULL,
  `studentname` varchar(50) NOT NULL,
  `housename` varchar(50) NOT NULL,
  `district` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL,
  `pincode` varchar(50) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `dob` date NOT NULL,
  `email` varchar(50) NOT NULL,
  `mobile` varchar(50) NOT NULL,
  `photo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `student_reg`
--

INSERT INTO `student_reg` (`student_id`, `studentname`, `housename`, `district`, `city`, `pincode`, `gender`, `dob`, `email`, `mobile`, `photo`) VALUES
(1, 'Saneem ', 'Saneem villa', 'eranakulam', 'Kochi', '683515', 'male', '1999-02-05', 'saneem@gmail.com', '9847370645', ''),
(2, 'Joyal', 'joyal villa', 'eranakulam', 'VADAKKEKARA', '683522', 'male', '2019-09-27', 'joyal@gmail.com', '9847370666', '../uploads/Hydrangeas.jpg'),
(3, 'manila', 'hh', 'kollam', 'kollam', '678909', 'female', '0000-00-00', 'manila@gmail.com', '9946421007', '../uploads/aan.jpg'),
(4, 'kiran', 'kiranam', 'ERNAKULAM', 'KOCHIN', '658458', 'male', '2001-03-02', 'kiran@gmail.com', '9946421008', '../uploads/1.jpg'),
(5, 'athulya', 'athulya house', 'kochi', 'kochi', '678909', 'female', '1996-07-08', 'athulya@gmail.com', '9956671008', '../uploads/athulya.jpg'),
(6, 'Abin', 'paradise', 'Ernakulam', 'kochi', '680673', 'male', '2004-09-16', 'abin@gmail.com', '8975642312', '../uploads/10419.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `cat_id` int(100) NOT NULL,
  `cat_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`cat_id`, `cat_name`) VALUES
(1, 'IT'),
(2, 'BUISNESS ADMINISTRATION'),
(3, 'DATA ANALYST'),
(4, 'SOFTWARE DEVELOPERS'),
(5, 'PROJECT MANAGERS'),
(6, 'bpo');

-- --------------------------------------------------------

--
-- Table structure for table `vacancy`
--

CREATE TABLE `vacancy` (
  `job_id` int(11) NOT NULL,
  `company_name` varchar(50) NOT NULL,
  `category` varchar(50) NOT NULL,
  `qualification` varchar(50) NOT NULL,
  `vacancy` varchar(50) NOT NULL,
  `jobdetails` varchar(50) NOT NULL,
  `salary` varchar(50) NOT NULL,
  `position` varchar(50) NOT NULL,
  `lastdate` date NOT NULL,
  `company_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `vacancy`
--

INSERT INTO `vacancy` (`job_id`, `company_name`, `category`, `qualification`, `vacancy`, `jobdetails`, `salary`, `position`, `lastdate`, `company_id`) VALUES
(18, 'Google', 'it', 'full time job, software developer', '2', 'Jr.Software Developer', '10000 - 14000', 'Jr.Software Developer', '2019-09-20', 'google@gmail.com'),
(20, 'Google', 'accountant', 'Bcom with 70% aggregate ', '4', 'Full time job', '20000 -22000', 'Jr.Accountant', '2019-09-21', 'google@gmail.com'),
(21, 'Google', 'teaching', 'Bed with 70% aggregate ', '4', '12 th Teaching in English', '25000 - 26000', 'Assi.Professor', '2019-09-28', 'google@gmail.com'),
(22, 'ACCENTURE', 'SOFTWARE DEVELOPERS', 'bsc computer science', '12', 'JAVA,PHP,PYTHON DEVELOPERS', '15000', 'SOFTWARE DEVELOPER', '2023-08-30', 'arjun@gmail.com'),
(23, 'wipro', 'BUISNESS ADMINISTRATION', 'MSC', '2', 'BDEs identify new clients and markets, and researc', '45000', 'head of bussiness', '2024-09-19', 'wipro@gmail.com'),
(24, 'wipro', 'BUISNESS ADMINISTRATION', 'MSC', '5', 'BDEs identify new clients and markets, and researc', '1000000', 'head of bussiness', '2024-11-06', 'wipro@gmail.com'),
(25, 'TCS', 'DATA ANALYST', 'MSC', '2', 'BDEs identify new clients and markets, and researc', '23000', 'head of bussiness', '2024-10-04', 'tcs123@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `company_reg`
--
ALTER TABLE `company_reg`
  ADD PRIMARY KEY (`company_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `feedback_company`
--
ALTER TABLE `feedback_company`
  ADD PRIMARY KEY (`feedbackcomp_id`);

--
-- Indexes for table `feedback_student`
--
ALTER TABLE `feedback_student`
  ADD PRIMARY KEY (`feedbackstud_id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `mark`
--
ALTER TABLE `mark`
  ADD PRIMARY KEY (`mark_id`);

--
-- Indexes for table `requisition_form`
--
ALTER TABLE `requisition_form`
  ADD PRIMARY KEY (`requisition_id`);

--
-- Indexes for table `result`
--
ALTER TABLE `result`
  ADD PRIMARY KEY (`placement_id`),
  ADD UNIQUE KEY `requisition_id` (`requisition_id`);

--
-- Indexes for table `student_reg`
--
ALTER TABLE `student_reg`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `mobile` (`mobile`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `vacancy`
--
ALTER TABLE `vacancy`
  ADD PRIMARY KEY (`job_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `company_reg`
--
ALTER TABLE `company_reg`
  MODIFY `company_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
--
-- AUTO_INCREMENT for table `feedback_company`
--
ALTER TABLE `feedback_company`
  MODIFY `feedbackcomp_id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `feedback_student`
--
ALTER TABLE `feedback_student`
  MODIFY `feedbackstud_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `mark`
--
ALTER TABLE `mark`
  MODIFY `mark_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
--
-- AUTO_INCREMENT for table `requisition_form`
--
ALTER TABLE `requisition_form`
  MODIFY `requisition_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
--
-- AUTO_INCREMENT for table `result`
--
ALTER TABLE `result`
  MODIFY `placement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
--
-- AUTO_INCREMENT for table `student_reg`
--
ALTER TABLE `student_reg`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `cat_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `vacancy`
--
ALTER TABLE `vacancy`
  MODIFY `job_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
