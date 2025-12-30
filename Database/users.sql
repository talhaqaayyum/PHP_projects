-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 30, 2025 at 11:16 AM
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
-- Database: `users`
--

-- --------------------------------------------------------

--
-- Table structure for table `task`
--

CREATE TABLE `task` (
  `id` int(11) NOT NULL,
  `task_name` varchar(255) NOT NULL,
  `task_subject` text NOT NULL,
  `task_desc` text NOT NULL,
  `task_deadline` date NOT NULL,
  `user_id` int(11) NOT NULL,
  `task_status` enum('IN_PROGRESS','DONE') NOT NULL DEFAULT 'IN_PROGRESS',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task`
--

INSERT INTO `task` (`id`, `task_name`, `task_subject`, `task_desc`, `task_deadline`, `user_id`, `task_status`, `created_at`) VALUES
(1, 'Eve Coffey', 'Iusto porro cum volu', 'Maxime modi est qui', '2014-01-14', 39, 'DONE', '2025-12-24 04:53:33'),
(2, 'Channing Ewing', 'Vel unde eveniet ni', 'Aut veritatis facili', '2006-08-24', 25, 'DONE', '2025-12-24 04:55:12'),
(3, 'Kyle Alvarado', 'Voluptas est eum acc', 'Cillum enim quidem p', '1985-04-01', 41, 'DONE', '2025-12-24 04:56:08'),
(4, 'Hashim Knowles', 'Quod aut laborum ver', 'Eveniet in enim num', '2022-12-17', 38, 'DONE', '2025-12-24 04:56:36'),
(5, 'Akeem Marks', 'Voluptas ut corrupti', 'Maiores dolore lorem', '2001-01-14', 25, 'DONE', '2025-12-24 05:05:57'),
(6, 'Lester Shepherd', 'Ratione praesentium ', 'Cupidatat earum haru', '2021-10-12', 41, 'IN_PROGRESS', '2025-12-23 12:48:19'),
(7, 'Kieran Solomon', 'Ullam ipsum omnis mo', 'Duis tempore ex rec', '2008-01-15', 29, 'IN_PROGRESS', '2025-12-23 12:48:19'),
(8, 'Oscar Rosa', 'Nam ut qui assumenda', 'Quod possimus iste ', '2024-01-24', 33, 'IN_PROGRESS', '2025-12-23 12:48:20'),
(9, 'Jackson Mckee', 'Labore culpa ut asp', 'Est optio tempora v', '1998-10-22', 38, 'IN_PROGRESS', '2025-12-23 12:48:20'),
(10, 'Rooney Mueller', 'Ut ducimus sequi od', 'Quas aliquip dolores', '1971-12-12', 34, 'DONE', '2025-12-24 09:06:53'),
(11, 'Freya Fisher', 'Pariatur Rem quibus', 'Illo id tenetur even', '2010-06-11', 20, 'IN_PROGRESS', '2025-12-23 12:48:21'),
(12, 'Kennedy Fry', 'Cupidatat a duis fug', 'Irure enim id animi', '1993-10-16', 38, 'IN_PROGRESS', '2025-12-23 12:48:21'),
(13, 'Camden Gross', 'Fugit suscipit dolo', 'Voluptatem architect', '1971-09-04', 33, 'IN_PROGRESS', '2025-12-23 12:48:22'),
(14, 'Meredith Rosario', 'Ut tempore dolor bl', 'Qui eos rerum deseru', '2003-10-20', 29, 'IN_PROGRESS', '2025-12-23 12:48:22'),
(15, 'Jane Bailey', 'Nulla at autem esse ', 'Id quisquam accusamu', '2008-01-04', 1, 'IN_PROGRESS', '2025-12-23 12:48:24'),
(16, 'Paul Hardy', 'Vel rerum ut saepe v', 'Eaque dolorem offici', '1970-01-01', 30, 'IN_PROGRESS', '2025-12-23 12:48:24'),
(17, 'Brian Riddle', 'Veniam id sit cons', 'Et odio quo dignissi', '1991-09-23', 43, 'IN_PROGRESS', '2025-12-23 12:48:25'),
(18, 'Florence Hodges', 'Sapiente natus bland', 'Voluptatem veniam ', '2015-05-02', 39, 'IN_PROGRESS', '2025-12-23 12:48:26'),
(19, 'Adrian Wiggins', 'Error maiores ration', 'Eos quia duis quia ', '1997-03-06', 30, 'IN_PROGRESS', '2025-12-23 12:48:27'),
(20, 'Quentin Neal', 'Molestiae distinctio', 'Dolorum voluptas dol', '2018-10-13', 39, 'IN_PROGRESS', '2025-12-23 12:48:27'),
(21, 'Emerson Mccarthy', 'Praesentium illum d', 'Modi deleniti quis m', '2010-01-26', 29, 'IN_PROGRESS', '2025-12-23 12:48:28'),
(22, 'Kane Beasley', 'Quibusdam est molest', 'Veritatis nihil ut d', '2002-07-07', 39, 'IN_PROGRESS', '2025-12-23 12:48:28'),
(23, 'Brent Adkins', 'Officia voluptate at', 'Recusandae Quia sun', '2000-01-02', 32, 'IN_PROGRESS', '2025-12-23 12:48:29'),
(24, 'Odessa Myers', 'Eum proident ullam ', 'Quos error reprehend', '1989-09-17', 28, 'IN_PROGRESS', '2025-12-23 12:48:30'),
(25, 'Ramona Spears', 'Quos nisi doloremque', 'Aute est facere id e', '2017-04-15', 37, 'IN_PROGRESS', '2025-12-23 12:48:30'),
(26, 'Karen Baird', 'Eum et tempore lore', 'Sint laudantium asp', '2024-01-14', 37, 'IN_PROGRESS', '2025-12-23 12:48:31'),
(27, 'Francesca Blanchard', 'Qui consectetur comm', 'Vel possimus fugiat', '2023-11-10', 42, 'IN_PROGRESS', '2025-12-23 12:48:32'),
(28, 'Curran Hensley', 'Reiciendis dolore qu', 'Sed at commodi velit', '2012-07-21', 33, 'IN_PROGRESS', '2025-12-23 12:48:32'),
(29, 'Kaitlin Torres', 'Sapiente est ipsum', 'Saepe quo ad quae do', '2003-04-11', 36, 'IN_PROGRESS', '2025-12-23 12:48:33'),
(30, 'Selma Orr', 'Odio est ad perfere', 'Sunt aute dolor hic ', '1999-06-07', 25, 'IN_PROGRESS', '2025-12-24 05:06:15'),
(31, 'Eric Love', 'Numquam esse aliqua', 'Enim nemo facilis ni', '1987-10-27', 33, 'IN_PROGRESS', '2025-12-24 05:06:18'),
(32, 'Chiquita Hudson', 'Duis et non nemo ten', 'Eum totam mollitia a', '1993-12-23', 34, 'DONE', '2025-12-24 05:45:54');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `address` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_role` enum('0','1') NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `phone`, `dob`, `gender`, `address`, `password`, `user_role`, `created_at`) VALUES
(1, 'Talha Qayyum', 'talhaqaayyum@gmail.com', '03094441104', '2018-01-30', 'Male', 'Lahore', 'QjBaVDBmUEg3RFlnZWdsT24yRUlhQT09', '0', '2025-12-09 07:07:39'),
(20, 'Mari Nieves', 'tax@mailinator.com', '8665532', '2002-03-17', 'Female', 'Eligendi eligendi at', 'YTlUMm0ralY5MjhPNmNhbGQ3ckJaUT09', '1', '2025-12-11 05:52:10'),
(25, 'Kevin Noble', 'talha@mailinator.com', '15395654021', '1983-04-12', 'Female', 'Magni quaerat amet ', 'YTlUMm0ralY5MjhPNmNhbGQ3ckJaUT09', '1', '2025-12-11 12:29:35'),
(26, 'Ali Watkins', 'taxe@mailinator.com', '2774541575', '1973-12-14', 'Female', 'Ut est voluptatem do', 'YTlUMm0ralY5MjhPNmNhbGQ3ckJaUT09', '1', '2025-12-11 12:29:52'),
(27, 'Christopher Cotton', 'nocozu@mailinator.com', '6318931', '2015-03-12', 'Male', 'Non porro nihil reru', 'YTlUMm0ralY5MjhPNmNhbGQ3ckJaUT09', '1', '2025-12-11 12:30:03'),
(28, 'Cally Young', 'wimefuz@mailinator.com', '81509', '1978-12-01', 'Other', 'Architecto maiores q', 'YTlUMm0ralY5MjhPNmNhbGQ3ckJaUT09', '1', '2025-12-11 12:30:16'),
(29, 'Owen Maynard', 'davodebun@mailinator.com', '18556951571', '2016-05-08', 'Female', 'Aut molestiae tenetu', 'YTlUMm0ralY5MjhPNmNhbGQ3ckJaUT09', '1', '2025-12-11 12:30:32'),
(30, 'Angelica Stark', 'juqefum@mailinator.com', '18585483333', '2000-09-12', 'Male', 'Laboris cum voluptat', 'YTlUMm0ralY5MjhPNmNhbGQ3ckJaUT09', '1', '2025-12-11 12:30:45'),
(32, 'Arden Neal', 'pusur@mailinator.com', '+1 (351) 508-7485', '1973-12-13', 'Female', 'Sed ullamco veniam ', 'YTlUMm0ralY5MjhPNmNhbGQ3ckJaUT09', '1', '2025-12-17 10:59:24'),
(33, 'Genevieve Burnett', 't@gmail.com', '1994256', '2005-02-20', 'Male', 'Atque necessitatibus', 'ejV1RU9PcjNzWmdrRDFYYlNmVGFmUT09', '1', '2025-12-18 07:44:55'),
(34, 'Maggy Fulton', 'q@mail.com', '4533837', '1994-07-12', 'Female', 'In beatae ut nulla q', 'QjBaVDBmUEg3RFlnZWdsT24yRUlhQT09', '1', '2025-12-18 07:49:24'),
(35, 'john doe', 'tester@mail.com', '03094441104', '2025-12-19', 'Male', 'No', 'T3Yzd0lDTncwT1R5T3JKMGdwOFpxdz09', '1', '2025-12-18 11:09:46'),
(36, 'Orli Byers', 'keqoto@mailinator.com', '+1 (794) 891-2024', '1980-12-17', 'Female', 'Sit iusto dolorem e', 'YTlUMm0ralY5MjhPNmNhbGQ3ckJaUT09', '1', '2025-12-18 11:14:10'),
(37, 'Talha ', 'hehyr@mailinator.com', '+1 (919) 226-2146', '1995-04-26', 'Male', 'Amet ut quasi at di', 'YTlUMm0ralY5MjhPNmNhbGQ3ckJaUT09', '1', '2025-12-18 11:14:26'),
(38, 'Kane Young', 'rudigyh@mailinator.com', '+1 (714) 164-8949', '1975-02-25', 'Male', 'Deserunt veritatis n', 'YTlUMm0ralY5MjhPNmNhbGQ3ckJaUT09', '1', '2025-12-18 12:06:17'),
(39, 'Darrel Wolfe', 'torequdoq@mailinator.com', '+1 (616) 816-3642', '2009-10-09', 'Male', 'Sint et amet velit', 'YTlUMm0ralY5MjhPNmNhbGQ3ckJaUT09', '1', '2025-12-18 12:44:44'),
(40, 'Bianca Jefferson', 'pokeravi@mailinator.com', '9287268', '1994-01-21', 'Female', 'Aliqua Perferendis ', 'YTlUMm0ralY5MjhPNmNhbGQ3ckJaUT09', '1', '2025-12-22 06:50:04'),
(41, 'Talha Qayyum', 'talha@mail.com', '8665532', '2025-12-11', 'Male', 'Lahore', 'SzJpU3FSUWl3aDhBTWgwaDhNV2Vidz09', '1', '2025-12-22 11:53:24'),
(42, 'Lydia Gillespie', 'a@gmail.com', '7779079', '1988-07-09', 'Male', 'Adipisicing sunt el', 'SzJpU3FSUWl3aDhBTWgwaDhNV2Vidz09', '1', '2025-12-23 05:39:50'),
(43, 'Vance Fisher', 'test0@gmail.com', '035858', '1998-11-04', 'Other', 'Exercitation volupta', 'SzJpU3FSUWl3aDhBTWgwaDhNV2Vidz09', '1', '2025-12-23 05:44:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `task`
--
ALTER TABLE `task`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `task`
--
ALTER TABLE `task`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
