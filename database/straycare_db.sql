
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `straycare_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', '1234'),
(2, 'mishel', '4321');

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `reportId` int(11) NOT NULL,
  `volunteerId` int(11) NOT NULL,
  `task` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assignments`
--

INSERT INTO `assignments` (`reportId`, `volunteerId`, `task`) VALUES
(2, 3, 'feeding'),
(3, 4, 'medical_help'),
(5, 1, 'animal_rescue'),
(6, 2, 'medical_help');

-- --------------------------------------------------------

--
-- Table structure for table `feeding_schedule`
--

CREATE TABLE `feeding_schedule` (
  `id` int(11) NOT NULL,
  `day` varchar(20) NOT NULL,
  `time` varchar(20) NOT NULL,
  `area` varchar(100) NOT NULL,
  `food` varchar(100) NOT NULL,
  `landmark` varchar(100) DEFAULT NULL,
  `caretakerName` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feeding_schedule`
--

INSERT INTO `feeding_schedule` (`id`, `day`, `time`, `area`, `food`, `landmark`, `caretakerName`) VALUES
(1, 'Monday', '9:00 AM', 'Mirpur', 'Dry food', 'School Gate', 'Hasan'),
(2, 'Tuesday', '4:00 PM', 'Gazipur', 'Food and water', NULL, NULL),
(3, 'Wednesday', '5:00 PM', 'Uttara', 'Wet food', NULL, NULL),
(4, 'Friday', '8:00 AM', 'Savar', 'Food and water', NULL, NULL),
(5, 'Saturday', '10:00 AM', 'Narayanganj', 'Dry food', NULL, 'Mithila'),
(6, 'Friday', '10:10 AM', 'Savar', 'Water', 'School', 'Mishel'),
(7, 'Monday', '2:00 PM', 'Kuril', 'dry food', 'AIUB gate', 'Mithila');

-- --------------------------------------------------------

--
-- Table structure for table `managers`
--

CREATE TABLE `managers` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `managers`
--

INSERT INTO `managers` (`id`, `username`, `password`) VALUES
(1, 'manager', '1234'),
(2, 'mithila', '111');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `animalType` varchar(30) NOT NULL,
  `otherAnimalType` varchar(30) DEFAULT NULL,
  `animalCount` int(11) NOT NULL,
  `animalCondition` varchar(20) NOT NULL,
  `area` varchar(50) NOT NULL,
  `isEmergency` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'reported'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `animalType`, `otherAnimalType`, `animalCount`, `animalCondition`, `area`, `isEmergency`, `status`) VALUES
(1, 'cow', '', 2, 'injured', 'Mirpur', 0, 'rescued'),
(2, 'other', 'Dog', 4, 'sick', 'Keraniganj', 1, 'in_progress'),
(3, 'goat', '', 5, 'injured', 'Uttara', 1, 'reported'),
(4, 'cow', '', 3, 'hungry', 'Savar', 0, 'assigned'),
(5, 'sheep', '', 2, 'hungry', 'Savar', 1, 'reported'),
(6, 'other', 'Cat', 1, 'injured', 'Mirpur', 1, 'reported'),
(7, 'other', 'Dog', 1, 'sick', 'Gulsan', 0, 'in_progress'),
(8, 'cow', '', 1, 'injured', 'Savar', 0, 'reported'),
(9, 'buffalo', '', 1, 'injured', 'Gulsan', 0, 'rescued'),
(10, 'hosre', 'Dog', 1, 'injured', 'Mirpur', 1, 'rescued');

-- --------------------------------------------------------

--
-- Table structure for table `volunteers`
--

CREATE TABLE `volunteers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `area` varchar(100) NOT NULL,
  `phone` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `volunteers`
--

INSERT INTO `volunteers` (`id`, `name`, `area`, `phone`) VALUES

(1, 'Mishel', 'Mirpur', '01927876217'),
(2, 'Mithila', 'Narayanganj', '01911111111'),
(3, 'Raina', 'Kuril', '01611111111'),
(4, 'Samiul Kabir','Mirpur', '01927876217');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`reportId`,`volunteerId`),
  ADD KEY `volunteerId` (`volunteerId`);

--
-- Indexes for table `feeding_schedule`
--
ALTER TABLE `feeding_schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `managers`
--
ALTER TABLE `managers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `volunteers`
--
ALTER TABLE `volunteers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `feeding_schedule`
--
ALTER TABLE `feeding_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `managers`
--
ALTER TABLE `managers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `volunteers`
--
ALTER TABLE `volunteers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `assignments_ibfk_1` FOREIGN KEY (`reportId`) REFERENCES `reports` (`id`),
  ADD CONSTRAINT `assignments_ibfk_2` FOREIGN KEY (`volunteerId`) REFERENCES `volunteers` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
