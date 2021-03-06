-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 02, 2021 at 11:28 PM
-- Server version: 10.4.17-MariaDB
-- PHP Version: 7.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lingo`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/public/dist/img/no-image-circle.png',
  `state` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'In progress',
  `difficulty` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Easy',
  `creator_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `name`, `description`, `image`, `state`, `difficulty`, `creator_id`, `created_at`, `updated_at`) VALUES
(96, 'General English', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:23', '2021-01-18 14:51:23'),
(97, 'Course 3', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:23', '2021-01-18 14:51:23'),
(98, 'Course 4', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:23', '2021-01-18 14:51:23'),
(99, 'Course 5', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:23', '2021-01-18 14:51:23'),
(100, 'Course 6', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(101, 'Course 7', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(102, 'Course 8', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(103, 'Course 9', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(104, 'Course 10', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(105, 'Course 11', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(106, 'Course 12', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(107, 'Course 13', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(108, 'Course 14', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(109, 'Course 15', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(110, 'Course 16', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(111, 'Course 17 ععل', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(112, 'Course 18', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(113, 'Course 19', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(114, 'Course 20', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'In progress', 'easy', 3, '2021-01-18 14:51:24', '2021-01-18 14:51:24');

-- --------------------------------------------------------

--
-- Table structure for table `dictionaries`
--

CREATE TABLE `dictionaries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No description',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dictionaries`
--

INSERT INTO `dictionaries` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'English', '', NULL, NULL),
(2, 'French', '', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `files`
--

CREATE TABLE `files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(10000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `files`
--

INSERT INTO `files` (`id`, `name`, `file_path`, `type`, `user_id`, `created_at`, `updated_at`) VALUES
(1, '1609723278_French-2-512.png', '/public/uploads/courses/2021-Jan-04/1609723278_French-2-512.png', 'image', 3, '2021-01-03 23:21:18', '2021-01-03 23:21:18'),
(2, '1609723357_French-2-512.png', '/public/uploads/courses/2021-Jan-04/1609723357_French-2-512.png', 'image', 15, '2021-01-03 23:22:37', '2021-01-03 23:22:37'),
(3, '1609723389_French-2-512.png', '/public/uploads/courses/2021-Jan-04/1609723389_French-2-512.png', 'image', 15, '2021-01-03 23:23:09', '2021-01-03 23:23:09'),
(4, '1609723407_english.png', '/public/uploads/courses/2021-Jan-04/1609723407_english.png', 'image', 15, '2021-01-03 23:23:27', '2021-01-03 23:23:27'),
(5, '1609765262_French-2-512.png', '/public/uploads/courses/2021-Jan-04/1609765262_French-2-512.png', 'image', 15, '2021-01-04 11:01:02', '2021-01-04 11:01:02'),
(6, '1609864699_english.png', '/public/uploads/courses/2021-Jan-05/1609864699_english.png', 'image', 3, '2021-01-05 14:38:19', '2021-01-05 14:38:19'),
(7, '1610664141_download.jpg', '/public/uploads/lessons/2021-Jan-14/1610664141_download.jpg', 'image', 3, '2021-01-14 20:42:21', '2021-01-14 20:42:21'),
(8, '1610665272_download.jpg', '/public/uploads/lessons/2021-Jan-14/1610665272_download.jpg', 'image', 3, '2021-01-14 21:01:12', '2021-01-14 21:01:12'),
(9, '1610673536_ja.jpg', '/public/uploads/courses/2021-Jan-15/1610673536_ja.jpg', 'image', 3, '2021-01-14 23:18:56', '2021-01-14 23:18:56'),
(10, '1610673555_French-2-512.png', '/public/uploads/courses/2021-Jan-15/1610673555_French-2-512.png', 'image', 3, '2021-01-14 23:19:15', '2021-01-14 23:19:15'),
(11, '1610673568_French-2-512.png', '/public/uploads/courses/2021-Jan-15/1610673568_French-2-512.png', 'image', 3, '2021-01-14 23:19:28', '2021-01-14 23:19:28'),
(12, '1610712627_French-2-512.png', '/public/uploads/lessons/2021-Jan-15/1610712627_French-2-512.png', 'image', 3, '2021-01-15 10:10:27', '2021-01-15 10:10:27'),
(13, '1610716896_download.jpg', '/public/uploads/lessons/2021-Jan-15/1610716896_download.jpg', 'image', 3, '2021-01-15 11:21:36', '2021-01-15 11:21:36'),
(14, '1610716923_download.jpg', '/public/uploads/lessons/2021-Jan-15/1610716923_download.jpg', 'image', 3, '2021-01-15 11:22:03', '2021-01-15 11:22:03'),
(15, '1610716941_download.jpg', '/public/uploads/lessons/2021-Jan-15/1610716941_download.jpg', 'image', 3, '2021-01-15 11:22:21', '2021-01-15 11:22:21'),
(16, '1610716960_ja.jpg', '/public/uploads/lessons/2021-Jan-15/1610716960_ja.jpg', 'image', 3, '2021-01-15 11:22:40', '2021-01-15 11:22:40'),
(17, '1610923601_ja.jpg', '/public/uploads/lessons/2021-Jan-17/1610923601_ja.jpg', 'image', 3, '2021-01-17 20:46:41', '2021-01-17 20:46:41'),
(18, '1610973057_ja.jpg', '/public/uploads/courses/2021-Jan-18/1610973057_ja.jpg', 'image', 3, '2021-01-18 10:30:57', '2021-01-18 10:30:57'),
(19, '1610975289_ja.jpg', '/public/uploads/courses/2021-Jan-18/1610975289_ja.jpg', 'image', 3, '2021-01-18 11:08:09', '2021-01-18 11:08:09'),
(20, '1610976248_download.jpg', '/public/uploads/lessons/2021-Jan-18/1610976248_download.jpg', 'image', 3, '2021-01-18 11:24:08', '2021-01-18 11:24:08'),
(21, '1610976456_download.jpg', '/public/uploads/lessons/2021-Jan-18/1610976456_download.jpg', 'image', 3, '2021-01-18 11:27:36', '2021-01-18 11:27:36'),
(22, '1612115801_avatar4.png', '/public/uploads/lessons/2021-Jan-31/1612115801_avatar4.png', 'image', 3, '2021-01-31 15:56:41', '2021-01-31 15:56:41'),
(23, '1612201805_english.png', '/public/uploads/quizzes/2021-Feb-01/1612201805_english.png', 'image', 3, '2021-02-01 15:50:05', '2021-02-01 15:50:05'),
(24, '1612202414_english.png', '/public/uploads/quizzes/2021-Feb-01/1612202414_english.png', 'image', 3, '2021-02-01 16:00:14', '2021-02-01 16:00:14'),
(25, '1612202431_english.png', '/public/uploads/quizzes/2021-Feb-01/1612202431_english.png', 'image', 3, '2021-02-01 16:00:31', '2021-02-01 16:00:31'),
(26, '1612202459_english.png', '/public/uploads/quizzes/2021-Feb-01/1612202459_english.png', 'image', 3, '2021-02-01 16:01:00', '2021-02-01 16:01:00'),
(27, '1612202581_english.png', '/public/uploads/quizzes/2021-Feb-01/1612202581_english.png', 'image', 3, '2021-02-01 16:03:01', '2021-02-01 16:03:01'),
(28, '1612202739_english.png', '/public/uploads/quizzes/2021-Feb-01/1612202739_english.png', 'image', 3, '2021-02-01 16:05:39', '2021-02-01 16:05:39'),
(29, '1612202977_english.png', '/public/uploads/quizzes/2021-Feb-01/1612202977_english.png', 'image', 3, '2021-02-01 16:09:37', '2021-02-01 16:09:37'),
(30, '1612290403_French-2-512.png', '/public/uploads/quizzes/2021-Feb-02/1612290403_French-2-512.png', 'image', 3, '2021-02-02 16:26:43', '2021-02-02 16:26:43');

-- --------------------------------------------------------

--
-- Table structure for table `groups`
--

CREATE TABLE `groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instructor_id` int(11) NOT NULL,
  `day1` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `day2` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `time` int(11) NOT NULL,
  `shift` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `course_id` int(11) NOT NULL,
  `capacity` int(11) NOT NULL DEFAULT 0,
  `weekly_hours` int(11) NOT NULL,
  `current_level_id` int(11) NOT NULL,
  `session` int(11) NOT NULL,
  `attendance` int(11) NOT NULL DEFAULT 0,
  `last_attendance` int(11) NOT NULL DEFAULT 0,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'waiting',
  `creator_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `groups`
--

INSERT INTO `groups` (`id`, `name`, `description`, `instructor_id`, `day1`, `day2`, `time`, `shift`, `course_id`, `capacity`, `weekly_hours`, `current_level_id`, `session`, `attendance`, `last_attendance`, `state`, `creator_id`, `created_at`, `updated_at`) VALUES
(56, 'Fri. Mr. Omar Fathi 1 to 9', 'ahmed1', 14, 'Saturday', '', 10, 'AM', 104, 10, 10, 445, 7, 0, 0, 'On Hold', 3, '2021-02-26 19:55:33', '2021-02-28 19:03:56'),
(57, 'Fri. Mr. Omar Fathi 1 to 5', 'ahmed', 16, 'Monday', 'Thursday', 6, 'PM', 96, 8, 7, 437, 1, 0, 0, 'Waiting', 3, '2021-02-26 20:06:49', '2021-02-28 18:04:28'),
(58, 'gvfdr1', 'etge4rwgt1', 17, 'Monday', 'Thursday', 5, 'PM', 114, 5, 5, 455, 5, 0, 0, 'On Hold', 3, '2021-02-27 13:38:18', '2021-02-28 18:16:27');

-- --------------------------------------------------------

--
-- Table structure for table `groups_days`
--

CREATE TABLE `groups_days` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `group_id` int(11) NOT NULL,
  `group_day` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `time_from` datetime NOT NULL,
  `time_to` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `groups_timelines`
--

CREATE TABLE `groups_timelines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `group_id` int(11) NOT NULL,
  `day` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `level_id` int(11) NOT NULL,
  `session` int(11) NOT NULL,
  `hours` int(11) NOT NULL,
  `deducted_minutes` int(11) NOT NULL,
  `net_hours` int(11) NOT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_by` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `groups_users`
--

CREATE TABLE `groups_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `group_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `expelled` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lessons`
--

CREATE TABLE `lessons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No title',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No description',
  `text` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/public/dist/img/no-image-circle.png',
  `unlocked_by` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '[]',
  `pass_all_quizzes` tinyint(4) NOT NULL DEFAULT 0,
  `level_id` int(11) NOT NULL,
  `lesson_order` int(11) NOT NULL,
  `quizzes` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '[]',
  `vocab` varchar(10000) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '[]',
  `creator_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lessons`
--

INSERT INTO `lessons` (`id`, `title`, `description`, `text`, `state`, `image`, `unlocked_by`, `pass_all_quizzes`, `level_id`, `lesson_order`, `quizzes`, `vocab`, `creator_id`, `created_at`, `updated_at`) VALUES
(15789, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.</p>\r\n<p>Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.</p>\r\n<p>Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.</p>\r\n<p>Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.</p>\r\n<p>Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;</p>\r\n<p>Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.</p>', 'public', '/public/uploads/lessons/2021-Jan-31/1612115801_avatar4.png', '[\"1\",\"2\"]', 0, 437, 1, '[\"4\"]', '', 0, '2021-01-18 14:51:23', '2021-01-31 15:56:41'),
(15790, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 438, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:23', '2021-01-18 14:51:23'),
(15791, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 439, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:23', '2021-01-18 14:51:23'),
(15792, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 440, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(15793, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 441, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(15794, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 442, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(15795, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 443, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(15796, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 444, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(15797, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 445, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(15799, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 447, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(15800, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 448, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24');
INSERT INTO `lessons` (`id`, `title`, `description`, `text`, `state`, `image`, `unlocked_by`, `pass_all_quizzes`, `level_id`, `lesson_order`, `quizzes`, `vocab`, `creator_id`, `created_at`, `updated_at`) VALUES
(15801, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 449, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(15802, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 450, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(15803, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 451, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(15804, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 452, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(15805, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 453, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(15806, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 454, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(15807, 'Lesson 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris iaculis non nunc in ullamcorper. Cras finibus aliquet ullamcorper. Fusce lorem libero.', '<p>\n                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin eget urna sagittis, sagittis eros sit amet, tempus risus. Duis sollicitudin pharetra bibendum. Mauris euismod posuere mollis. Donec a nibh massa. Ut sodales commodo lacus. Nulla nec nisl accumsan, egestas diam vitae, sodales lectus. Morbi vitae erat ipsum. Maecenas cursus mauris quis luctus scelerisque. Fusce non orci ac velit venenatis imperdiet in id ex. Vestibulum eget interdum felis. Donec ut neque nisi.\n                                                </p>\n                                                <p>\n                                                Fusce viverra nibh ut bibendum rhoncus. Integer tristique nisl risus, ac vestibulum metus finibus in. Aenean et elementum ipsum, a sodales nisl. Fusce cursus sagittis elit, nec porttitor ex dictum eu. Donec auctor diam ac mi varius commodo a ut neque. Cras at velit volutpat, fermentum risus id, sodales libero. Pellentesque bibendum lacus quis quam interdum, a bibendum diam cursus. Etiam malesuada non lorem placerat elementum. Cras nec neque pharetra, tincidunt enim sit amet, sodales lectus. Praesent dignissim dui quis tellus sodales varius. Quisque ullamcorper porttitor turpis, at maximus ligula mattis vitae. Etiam nulla arcu, accumsan nec fringilla sed, aliquet finibus eros. Donec ultricies dui a nisi vestibulum malesuada. Donec quis eleifend nisi. Donec metus lectus, pellentesque ut accumsan non, sollicitudin at tellus.\n                                                </p>\n                                                <p>\n                                                Pellentesque consequat euismod ex, id sagittis ante consectetur vitae. Vivamus ac metus nisi. In vel leo odio. Fusce luctus arcu nisi, sit amet porttitor dui malesuada quis. In semper erat sit amet est accumsan, pulvinar commodo ipsum auctor. Nam ut rhoncus tortor. Morbi feugiat magna mi, non maximus tortor mollis eget. Duis vel maximus eros, et maximus nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Morbi nec lacus nibh. Donec at pellentesque purus. Vivamus augue velit, pharetra et neque ut, tincidunt accumsan est. Etiam sed mauris libero. In hac habitasse platea dictumst. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Quisque venenatis nunc nec lorem tincidunt tristique.\n                                                </p>\n                                                <p>\n                                                Praesent eu cursus leo. Pellentesque a ex pellentesque est vestibulum rhoncus at nec dolor. Integer consectetur est et risus suscipit aliquet. Cras ac nisl purus. Nullam consequat tellus odio. Nullam a nulla magna. Donec pretium tempor dictum. In semper in felis nec varius. Donec facilisis nibh vel tempus fermentum. Aenean arcu lorem, imperdiet eget molestie quis, tempus tincidunt ligula. Aenean tincidunt fermentum purus, ac luctus nunc congue ut.\n                                                </p>\n                                                <p>\n                                                Aliquam pellentesque lorem a porttitor gravida. In at libero risus. Pellentesque suscipit tortor lorem. Morbi eget fringilla ex, sodales rutrum quam. Aenean ultricies non odio eget vulputate. Praesent porta ut turpis eu euismod. Nulla lacinia interdum metus, id porta tortor. Duis non quam sit amet felis rutrum pellentesque at ac orci. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae;\n                                                </p>\n                                                <p>\n                                                Fusce aliquam erat nulla, ut scelerisque massa pulvinar a. Morbi porta ullamcorper feugiat. Nam eu tortor ac eros egestas vulputate. Nullam massa ante, euismod nec porta ut, dapibus vitae lectus. Fusce tristique sed eros vel eleifend. Nullam eleifend congue nunc sit amet feugiat. In hac habitasse platea dictumst. Maecenas sed lobortis magna, sit amet luctus nulla.\n                                                </p>', 'public', '', '[\"1\",\"2\"]', 0, 455, 1, '[\"2\",\"4\"]', '', 0, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(15808, 'Lesson 2', 'this is a description', '<p>tghbgtjn vngcvfthjfy</p>', 'public', '/public/dist/img/no-image-circle.png', '[]', 1, 437, 1, '[]', '[]', 3, '2021-01-28 10:14:29', '2021-02-16 10:14:20'),
(15809, 'Lesson 3', 'this is a description', '<p>dgvbfdrgvdrfgde</p>', 'public', '/public/dist/img/no-image-circle.png', '[\"2\",\"5\"]', 1, 437, 1, '[\"5\"]', '[]', 3, '2021-02-16 10:03:11', '2021-02-16 10:14:00'),
(15810, 'Lesson 1', 'قلتىفغلتنهغافل لارالىلا', '<p>فغاتلغفىتغافلت لاىغلاىتلاغةى</p>', 'public', '/public/dist/img/no-image-circle.png', '[]', 1, 456, 1, '[]', '[]', 3, '2021-02-23 06:57:06', '2021-02-23 06:57:06');

-- --------------------------------------------------------

--
-- Table structure for table `levels`
--

CREATE TABLE `levels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `course_id` int(11) NOT NULL,
  `unlocked_by` int(11) NOT NULL,
  `exam` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `levels`
--

INSERT INTO `levels` (`id`, `name`, `course_id`, `unlocked_by`, `exam`, `created_at`, `updated_at`) VALUES
(437, 'Level 1', 96, 1, 2, '2021-01-18 14:51:23', '2021-01-18 14:51:23'),
(438, 'Level 1', 97, 1, 2, '2021-01-18 14:51:23', '2021-01-18 14:51:23'),
(439, 'Level 1', 98, 1, 2, '2021-01-18 14:51:23', '2021-01-18 14:51:23'),
(440, 'Level 1', 99, 1, 2, '2021-01-18 14:51:23', '2021-01-18 14:51:23'),
(441, 'Level 1', 100, 1, 2, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(442, 'Level 1', 101, 1, 2, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(443, 'Level 1', 102, 1, 2, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(444, 'Level 1', 103, 1, 2, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(445, 'Level 1', 104, 1, 2, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(447, 'Level 1', 106, 1, 2, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(448, 'Level 1', 107, 1, 2, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(449, 'Level 1', 108, 1, 2, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(450, 'Level 1', 109, 1, 2, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(451, 'Level 1', 110, 1, 2, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(452, 'Level 1', 111, 1, 2, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(453, 'Level 1', 112, 1, 2, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(454, 'Level 1', 113, 1, 2, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(455, 'Level 1', 114, 1, 2, '2021-01-18 14:51:24', '2021-01-18 14:51:24'),
(456, 'Level 2', 96, 0, -1, '2021-02-23 06:54:27', '2021-02-23 06:54:27'),
(457, 'Level 1', 105, 0, -1, '2021-02-23 20:45:13', '2021-02-23 20:45:13');

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int(11) NOT NULL,
  `url` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `page_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(61, '2021_01_22_220008_create_courses_table', 1),
(62, '2021_01_22_223359_create_dictionaries_table', 1),
(63, '2021_01_22_223538_create_files_table', 1),
(64, '2021_01_22_224013_create_lessons_table', 1),
(65, '2021_01_22_225011_create_levels_table', 1),
(66, '2021_01_22_225037_create_logs_table', 1),
(67, '2021_01_22_225056_create_questions_table', 1),
(68, '2021_01_22_225119_create_quizzes_table', 1),
(69, '2021_01_22_225135_create_quizzes_questions_table', 1),
(70, '2021_01_22_225154_create_roles_table', 1),
(71, '2021_01_22_225210_create_users_table', 1),
(72, '2021_01_22_225229_create_vocabs_table', 1),
(73, '2021_01_24_163509_create_tags_table', 2),
(74, '2021_01_24_212122_create_user_vocab_extentions_table', 3),
(79, '2021_01_26_155146_add_native_and_creator_id_to_vocabs_table', 4),
(80, '2021_01_28_005046_add_answers_to_questions_table', 5),
(81, '2021_01_28_113013_add_vocab_and_make_tags_nullable_in_questions_table', 6),
(82, '2021_01_28_210958_drop_difficulty_from_questions_table', 7),
(84, '2021_02_01_002816_delete_limited_questions_num_and_add_description_and_native_to_quizzes_table', 8),
(86, '2021_02_01_172346_change_show_previous_to_paginate_questions_And_add_image_to_quizzes_table', 9),
(87, '2021_02_01_180759_change_unlocked_by_to_varchar_in_quizzes_table', 10),
(88, '2021_02_02_224519_add_native_to_questions_table', 11),
(89, '2021_02_03_021902_change_json_fields_type_in_lessons_table', 12),
(90, '2021_02_03_023105_change_json_fields_type_in_questions_table', 13),
(91, '2021_02_03_023807_change_json_fields_type_in_vocabs_table', 14),
(106, '2021_02_03_212133_create_groups_table', 15),
(107, '2021_02_03_212211_create_groups_users_table', 15),
(109, '2021_02_23_071419_create_site_settings_table', 16),
(114, '2021_03_01_230232_create_groups_days_table', 17),
(115, '2021_03_01_230957_create_groups_timelines_table', 17);

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `tags` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT '[]',
  `vocab` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT '[]',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Question',
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `comment_right` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comment_wrong` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answered_right_times` int(11) NOT NULL DEFAULT 0,
  `total_answered_times` int(11) NOT NULL DEFAULT 0,
  `answers` varchar(10000) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '[]',
  `native` tinyint(4) NOT NULL DEFAULT 0,
  `creator_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `question`, `tags`, `vocab`, `title`, `type`, `comment_right`, `comment_wrong`, `answered_right_times`, `total_answered_times`, `answers`, `native`, `creator_id`, `created_at`, `updated_at`) VALUES
(45, '<p>I tried hard to ................ my elder brother to lend me his laptop, but he refused.</p>', 'Secondary school, term1, grade 2, unit1, lessons 3&4, vocab', '[\"11\"]', 'Choose the correct answer from a, b, c or d', 'multiple_choice_question', 'أحسنت \r\nI tried hard to persuade my elder brother to lend me his laptop, but he refused.', 'إجابة خاطئة. الأجابة الصحيحة:\r\nI tried hard to persuade my elder brother to lend me his laptop, but he refused.', 0, 0, '[{\"answer\":\"\'s\",\"right\":0},{\"answer\":\"are\",\"right\":0},{\"answer\":\"is\",\"right\":1},{\"answer\":\"am\",\"right\":0}]', 1, 3, '2021-01-29 02:48:48', '2021-01-29 02:48:48'),
(48, '<p>What ....... your name?1</p>', 'Secondary school, term1, grade 2, unit1, lessons 3&4', '[\"14\",\"12\"]', 'Choose all the correct answers from a, b, c or d1', 'multiple_answer_question', 'أحسنت \r\nWhat\'s your name?1', 'إجابة خاطئة. الأجابة الصحيحة:\r\nWhat\'s your name?1', 0, 0, '[{\"answer\":\"\'s\",\"right\":1},{\"answer\":\"are\",\"right\":1},{\"answer\":\"is\",\"right\":1},{\"answer\":\"am\",\"right\":0}]', 1, 3, '2021-01-29 10:11:24', '2021-01-29 13:02:34'),
(49, '<h3><span style=\"font-size: medium; font-weight: 400;\">نقول كلمة \"bye\" في نهاية المحادثة.</span></h3>', 'Greetings, Level 1, Lesson 1, A1', '[\"15\"]', 'True or False?', 'true_false_question', 'أحسنت', 'إجابة خاطئة.', 0, 0, '[{\"answer\":\"True\",\"right\":0},{\"answer\":\"False\",\"right\":1}]', 1, 3, '2021-01-29 10:20:28', '2021-01-29 10:20:28');

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No description',
  `image` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/public/dist/img/no-image-circle.png',
  `unlocked_by` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '[]',
  `show_comments` tinyint(4) NOT NULL DEFAULT 0,
  `paginate_questions` tinyint(1) NOT NULL DEFAULT 0,
  `show_statistics` tinyint(4) NOT NULL DEFAULT 0,
  `show_answers` tinyint(4) NOT NULL DEFAULT 0,
  `should_answer_all_right` tinyint(4) NOT NULL DEFAULT 0,
  `allow_retake` tinyint(4) NOT NULL DEFAULT 0,
  `shuffle_questions` tinyint(4) NOT NULL DEFAULT 0,
  `shuffle_answers` tinyint(4) NOT NULL DEFAULT 0,
  `limited_time` int(11) NOT NULL DEFAULT 0,
  `average_score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `native` int(11) NOT NULL DEFAULT 0,
  `creator_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `name`, `description`, `image`, `unlocked_by`, `show_comments`, `paginate_questions`, `show_statistics`, `show_answers`, `should_answer_all_right`, `allow_retake`, `shuffle_questions`, `shuffle_answers`, `limited_time`, `average_score`, `native`, `creator_id`, `created_at`, `updated_at`) VALUES
(1, 'اختبار عن صيغة الملكية', 'No description', '/public/dist/img/no-image-circle.png', '0', 0, 1, 1, 1, 0, 1, 1, 0, 0, '101.00', 0, 3, NULL, NULL),
(2, 'إختبار عن أدوات النكرة', 'No description', '/public/dist/img/no-image-circle.png', '0', 1, 1, 1, 0, 0, 1, 1, 0, 0, '99.99', 0, 3, NULL, NULL),
(3, 'Leveleee', 'No description', '/public/dist/img/no-image-circle.png', '0', 0, 0, 1, 1, 0, 1, 1, 1, 0, '0.00', 0, 15, NULL, NULL),
(4, 'Greetings', 'No description', '/public/dist/img/no-image-circle.png', '0', 1, 0, 1, 1, 0, 1, 0, 0, 0, '0.00', 0, 3, NULL, NULL),
(5, 'rtyhtgfedryhrhgynjhgyjgt', 'fgdrghbfdtb', '/public/uploads/quizzes/2021-Feb-02/1612290403_French-2-512.png', '[\"1\",\"2\",\"4\"]', 0, 0, 0, 0, 0, 0, 1, 0, 25, '0.00', 0, 3, '2021-02-01 16:09:37', '2021-02-02 16:27:18'),
(6, 'rtyhtgfedryhr', '5ujttr5thr', '/public/dist/img/no-image-circle.png', '[\"1\",\"2\"]', 1, 1, 1, 1, 1, 1, 1, 1, 25, '0.00', 0, 3, '2021-02-02 16:24:47', '2021-02-02 16:24:47');

-- --------------------------------------------------------

--
-- Table structure for table `quizzes_questions`
--

CREATE TABLE `quizzes_questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quizzes_questions`
--

INSERT INTO `quizzes_questions` (`id`, `quiz_id`, `question_id`, `created_at`, `updated_at`) VALUES
(19, 5, 45, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `permissions` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `authority` int(11) NOT NULL DEFAULT 10101996,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `permissions`, `authority`, `created_at`, `updated_at`) VALUES
(1, 'Teacher', '[\"view_courses\",\"extend_courses\",\"view_users\"]', 4, NULL, NULL),
(2, 'SuperAdmin', '[\"use_cp\",\"view_categories\",\"add_categories\",\"edit_categories\",\"delete_categories\",\"view_courses\",\"add_courses\",\"edit_courses\",\"delete_courses\",\"extend_courses\",\"view_groups\",\"add_groups\",\"edit_groups\",\"delete_groups\",\"show_groups\",\"append_group_users\",\"view_group_users\",\"edit_group_timeline\",\"view_users\",\"add_users\",\"edit_users\",\"suspend_users\",\"add_roles\",\"edit_roles\",\"view_roles\",\"delete_roles\",\"assign_roles\",\"view_dictionaries\",\"add_dictionaries\",\"edit_dictionaries\",\"extend_dictionaries\",\"view_questions\",\"add_questions\",\"edit_questions\",\"delete_questions\",\"view_quizzes\",\"add_quizzes\",\"edit_quizzes\",\"extend_quizzes\",\"delete_quizzes\"]', 1, NULL, NULL),
(3, 'Supervisor', '[\"use_cp\",\"view_courses\",\"add_courses\",\"edit_courses\",\"delete_courses\",\"extend_courses\",\"view_users\",\"add_users\",\"edit_users\",\"edit_roles\",\"view_roles\",\"view_dictionaries\",\"add_dictionaries\",\"extend_dictionaries\",\"view_quizzes\",\"extend_quizzes\"]', 3, NULL, NULL),
(4, 'Admin', '[\"view_categories\",\"add_categories\",\"edit_categories\",\"delete_categories\",\"view_courses\",\"add_courses\",\"edit_courses\",\"delete_courses\",\"extend_courses\",\"view_users\",\"add_users\",\"edit_users\",\"suspend_users\",\"add_roles\",\"edit_roles\",\"view_roles\",\"delete_roles\",\"assign_roles\",\"view_dictionaries\",\"add_dictionaries\",\"edit_dictionaries\"]', 2, NULL, NULL),
(5, 'Student', '[\"use_cp\"]', 5, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `allow_register` tinyint(4) NOT NULL,
  `students_role_id` tinyint(4) NOT NULL,
  `instructors_role_id` tinyint(4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `name`, `description`, `allow_register`, `students_role_id`, `instructors_role_id`, `created_at`, `updated_at`) VALUES
(1, 'Lingua Franca', '', 1, 5, 1, '2021-02-23 07:22:33', '2021-02-23 07:22:36');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `creator_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `surname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` int(11) NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/public/dist/img/no-image-circle.png',
  `language` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en',
  `suspended` tinyint(4) NOT NULL DEFAULT 0,
  `availability` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `surname`, `password`, `email`, `role_id`, `avatar`, `language`, `suspended`, `availability`, `created_at`, `updated_at`) VALUES
(3, 'Ahmed', 'Fathi', '$2y$10$yhnN/h4UnCFt/3KrirXayef590mfU/q3IAJD/vRKaa.Glono8mIwa', 'e.elghamed@gmail.com', 2, '/images/avatar.png', '1', 0, 0, NULL, NULL),
(13, 'Asmaa', 'Beheery', '$2y$10$jja7Vu2TbQUlyChnbXHoFe5JnnzH1fKU7fRSh1x9m5KCXfywaWWDa', 'e.elghamed1@yahoo.com', 3, '', '1', 0, 0, NULL, '2021-01-27 01:07:27'),
(14, 'Ahmed', 'Ramzi', '$2y$10$yhnN/h4UnCFt/3KrirXayef590mfU/q3IAJD/vRKaa.Glono8mIwa', 'e.elghamed@yahoo.com', 1, '/images/avatar.png', '2', 0, 1, NULL, '2021-01-27 01:07:30'),
(15, 'Noura', 'Halawa', '$2y$10$yhnN/h4UnCFt/3KrirXayef590mfU/q3IAJD/vRKaa.Glono8mIwa', 'nonokal400@gmail.com', 3, '/images/avatar.png', '1', 0, 1, NULL, '2021-01-27 01:07:22'),
(16, 'Taha', 'Mohamed', '$2y$10$eHyOYMvlHV5vxG383VMbDud0nqhGUfAaaYphL8IqST5/Q2iSBM2Yq', 'taha.bushido1@gmail.com', 1, '/images/avatar.png', '1', 0, 1, NULL, '2021-01-27 01:07:24'),
(17, 'Omar', 'Fathi', '$2y$10$mq/F3nbjmrFUTCgDbq0ZH.lVGZw1cTWts9cwqhXwH61DpIJEtB2oK', 'omar@yahoo.com', 1, '/images/avatar.png', 'en', 0, 0, '2021-01-05 11:10:13', '2021-01-27 01:07:19'),
(18, 'Hamed', 'Esam', '$2y$10$r4IxriQSODLIdJAUM7t8BuRAoIj0qGrLfueN1M8eGzKRTWSYgzdly', 'hamed.esam2002@gmail.com', 4, '/images/avatar.png', 'en', 0, 0, '2021-01-17 23:17:28', '2021-01-27 01:07:16');

-- --------------------------------------------------------

--
-- Table structure for table `vocabs`
--

CREATE TABLE `vocabs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `word` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `wordtype` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `definition` varchar(10000) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No definition available',
  `translation` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dictionary_id` int(11) NOT NULL,
  `native` int(11) NOT NULL,
  `creator_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vocabs`
--

INSERT INTO `vocabs` (`id`, `word`, `wordtype`, `definition`, `translation`, `dictionary_id`, `native`, `creator_id`, `created_at`, `updated_at`) VALUES
(1, 'Cat', 'n.', 'a small domesticated carnivorous mammal with soft fur, a short snout, and retractable claws. It is widely kept as a pet or for catching mice, and many breeds have been developed.', 'قطة', 1, 1, 3, NULL, '2021-01-26 19:32:47'),
(2, 'Dog', 'n.', 'A domesticated carnivorous mammal that typically has a long snout, an acute sense of smell, non-retractable claws, and a barking, howling, or whining voice.', 'كلب', 1, 1, 3, '2021-01-20 20:47:54', '2021-01-21 00:40:17'),
(9, 'Hello', 'adjective', 'used as a greeting or to begin a phone conversation.', 'مرحبًا', 1, 1, 15, '2021-01-26 20:43:05', '2021-01-27 11:58:02'),
(10, 'Hi', 'n.', 'used as a friendly greeting or to attract attention.', 'مرحبًا', 1, 1, 3, '2021-01-27 01:31:13', '2021-01-28 20:14:27'),
(11, 'persuade', 'verb', 'induce (someone) to do something through reasoning or argument.', 'يقنع', 1, 1, 3, '2021-01-27 01:33:01', '2021-01-28 20:13:03'),
(12, 'my', 'determiner', '1.\r\nbelonging to or associated with the speaker.\r\ne.g.: \"my name is John\"\r\n2.\r\nused in various expressions of surprise.\r\ne.g.: \"my goodness!\"', 'ي', 1, 1, 3, '2021-01-27 22:40:02', '2021-01-27 22:40:02'),
(13, 'attack', 'verb', '1.take aggressive military action against (a place or enemy forces) with weapons or armed force.', 'يهاجم', 1, 1, 3, '2021-01-28 20:16:15', '2021-01-28 20:16:15'),
(14, 'your', 'determiner', 'belonging to or associated with the person or people that the speaker is addressing.', 'ك', 1, 1, 3, '2021-01-29 10:06:06', '2021-01-29 10:06:06'),
(15, 'bye', 'exclamation', 'short for goodbye.', 'وداعًا', 1, 1, 3, '2021-01-29 10:19:23', '2021-01-29 10:19:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dictionaries`
--
ALTER TABLE `dictionaries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `groups_days`
--
ALTER TABLE `groups_days`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `groups_timelines`
--
ALTER TABLE `groups_timelines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `groups_users`
--
ALTER TABLE `groups_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quizzes_questions`
--
ALTER TABLE `quizzes_questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vocabs`
--
ALTER TABLE `vocabs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `dictionaries`
--
ALTER TABLE `dictionaries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `files`
--
ALTER TABLE `files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `groups`
--
ALTER TABLE `groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `groups_days`
--
ALTER TABLE `groups_days`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `groups_timelines`
--
ALTER TABLE `groups_timelines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `groups_users`
--
ALTER TABLE `groups_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15812;

--
-- AUTO_INCREMENT for table `levels`
--
ALTER TABLE `levels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=458;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `quizzes_questions`
--
ALTER TABLE `quizzes_questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `vocabs`
--
ALTER TABLE `vocabs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
