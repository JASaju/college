-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 20, 2026 at 11:30 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `emama_college`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_years`
--

CREATE TABLE `academic_years` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academic_years`
--

INSERT INTO `academic_years` (`id`, `name`) VALUES
(1, '2024-2025'),
(2, '2025-2026'),
(3, '2026-2027'),
(4, '2027-2028');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_reports`
--

CREATE TABLE `attendance_reports` (
  `id` bigint UNSIGNED NOT NULL,
  `report_date` date NOT NULL,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `session_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'user | assistant (AI chatbot history)',
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` bigint UNSIGNED NOT NULL,
  `category` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'committee | teacher | staff',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qualification` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `photo_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rank` smallint UNSIGNED NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `category`, `name`, `designation`, `subject`, `qualification`, `email`, `phone`, `bio`, `photo_path`, `rank`, `created_at`, `updated_at`) VALUES
(1, 'committee', 'মোছাঃ ইমামা আক্তার', 'সভাপতি, পরিচালনা কমিটি', NULL, NULL, 'emama.dpr@gmail.com', '01792960208', NULL, 'uploads/members/fddK2qEdKotOPD14E6hW9MjcKSs38riEGSV5IjcX.jpg', 1, '2026-12-17 06:00:00', '2026-12-17 15:41:24'),
(2, 'teacher', 'মোঃ জুলফিকার আলী সাজু', 'অধ্যক্ষ', NULL, NULL, NULL, NULL, NULL, 'uploads/members/SokAX7cvLzjspwhj4EFUpbn5310m6AyBHpz8AzF4.png', 1, '2026-12-17 06:00:00', '2026-12-19 05:37:49'),
(3, 'committee', 'মোঃ জুলফিকার আলী ', 'প্রভাষক, আইসিটি', NULL, NULL, 'esaju.cse@gmail.com', '01746973136', NULL, 'uploads/members/dSbWa9FnUvhASnvSwRsQqK6XqCcYlv91ObkMzJL4.png', 1, '2026-12-17 15:48:03', '2026-12-17 15:48:03'),
(4, 'staff', 'সাজু', 'আইটি', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-19 02:24:13', '2026-12-19 02:24:13');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_17_000001_create_college_tables', 1),
(5, '2026_12_19_000001_add_created_at_index_to_chat_messages', 2);

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `notice_date` date NOT NULL,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `title`, `body`, `notice_date`, `file_path`, `created_at`, `updated_at`) VALUES
(1, 'আইসিটি সাইবার ড্রিল সেমিনার', NULL, '2026-12-17', 'uploads/notices/kgqsAWaE3wkHvrG3K5qDpe065ECKvQw6EQDqhJGd.pdf', '2026-12-17 06:00:00', '2026-12-19 13:09:11');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint UNSIGNED NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `menu` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'about | institution | admission | facilities',
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_file` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = page shows an uploaded PDF',
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `slug`, `menu`, `title`, `title_en`, `body`, `is_file`, `file_path`, `image_path`, `sort_order`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 'about-us', 'about', 'এক নজরে', 'At a Glance', '<div>🌐<strong>&nbsp;ডেমো প্রদর্শন<br></strong><br></div><div><strong>Emama College – Educational Website<br></strong><br></div><div>একটি আধুনিক ও আকর্ষণীয় কলেজ ওয়েবসাইট। ওয়েবসাইটটি ডেমো হিসেবে তৈরি ও প্রদর্শন করা হয়েছে।<br><br></div><div><br><br></div><div>📞 <strong>মোবাইল:</strong> 01799549404<br>📧 <strong>ইমেইল:</strong> <a href=\"mailto:esaju.cse@gmail.com\">esaju.cse@gmail.com<br></a><br></div><div><strong>Website Demo | Full Source Code Available<br></strong><br></div>', 0, NULL, NULL, 1, 1, '2026-12-17 06:00:00', '2026-12-19 05:14:56'),
(2, 'recognition', 'about', 'পাঠদানের অনুমতি ও স্বীকৃতি', 'Affiliation & Recognition', '<div><br><br></div>', 0, 'uploads/pages/IYhv6mzR6w8yXWepT8fKCalv7gaJfFNVJVfQ3Hti.pdf', 'uploads/pages/FAh7gwqviiZWS01ohKLOupOJTGlu3HN2GT1hzr64.png', 2, 1, '2026-12-17 06:00:00', '2026-12-19 05:21:43'),
(3, 'mpo-info', 'about', 'এমপিও সংক্রান্ত তথ্য', 'MPO Information', '<div><br><br></div>', 0, 'uploads/pages/ZIFS01Ohe02PV1vI7Gdj3cpnxDvuxJmkRsfjmsh6.pdf', 'uploads/pages/VLMAGiEbqVprZOpFik2V9rSyYTVnPQ5Y4rq6GPIZ.png', 3, 1, '2026-12-17 06:00:00', '2026-12-19 05:22:14'),
(4, 'approved-sections', 'about', 'অনুমোদিত শাখা ও আসন সংখ্যা', 'Approved Sections & Seats', '<div><br><br></div>', 0, 'uploads/pages/7IpRz5yE5LbZpaAZ4YglMI6hpLkpt8dVik3cl5NK.pdf', 'uploads/pages/JWAxopD2As4ss3W0lQnm7biNbiHSgAt4izEbOcqL.jpg', 4, 1, '2026-12-17 06:00:00', '2026-12-19 05:22:56'),
(5, 'chairman-message', 'about', 'পরিচালনা কমিটির সভাপতির বাণী', 'Message from the Chairman', '<div><br><br></div>', 0, NULL, NULL, 5, 1, '2026-12-17 06:00:00', '2026-12-19 02:21:42'),
(6, 'principal-message', 'about', 'অধ্যক্ষের বাণী', 'Message from the Principal', '<p>এই তথ্যটি শীঘ্রই হালনাগাদ করা হবে। অ্যাডমিন প্যানেলের “তথ্য পাতা” থেকে এই লেখা সম্পাদনা করুন।</p>', 0, NULL, NULL, 6, 1, '2026-12-17 06:00:00', '2026-12-17 06:00:00'),
(7, 'class-routine', 'institution', 'ক্লাস রুটিন', 'Class Routine', NULL, 1, NULL, NULL, 1, 1, '2026-12-17 06:00:00', '2026-12-17 06:00:00'),
(8, 'syllabus', 'institution', 'পাঠ্যসূচি', 'Syllabus', NULL, 1, NULL, NULL, 2, 1, '2026-12-17 06:00:00', '2026-12-17 06:00:00'),
(9, 'academic-calendar', 'institution', 'শিক্ষা বর্ষপঞ্জি', 'Academic Calendar', NULL, 1, NULL, NULL, 3, 1, '2026-12-17 06:00:00', '2026-12-17 06:00:00'),
(10, 'admission-info', 'admission', 'ভর্তি তথ্য', 'Admission Information', '<p>এই তথ্যটি শীঘ্রই হালনাগাদ করা হবে। অ্যাডমিন প্যানেলের “তথ্য পাতা” থেকে এই লেখা সম্পাদনা করুন।</p>', 0, NULL, NULL, 1, 1, '2026-12-17 06:00:00', '2026-12-17 06:00:00'),
(11, 'scholarship', 'admission', 'বৃত্তি সংক্রান্ত তথ্য', 'Scholarship', '<p>এই তথ্যটি শীঘ্রই হালনাগাদ করা হবে। অ্যাডমিন প্যানেলের “তথ্য পাতা” থেকে এই লেখা সম্পাদনা করুন।</p>', 0, NULL, NULL, 2, 1, '2026-12-17 06:00:00', '2026-12-17 06:00:00'),
(12, 'discipline', 'admission', 'নিয়মানুবর্তিতা', 'Discipline', '<p>এই তথ্যটি শীঘ্রই হালনাগাদ করা হবে। অ্যাডমিন প্যানেলের “তথ্য পাতা” থেকে এই লেখা সম্পাদনা করুন।</p>', 0, NULL, NULL, 3, 1, '2026-12-17 06:00:00', '2026-12-17 06:00:00'),
(13, 'uniform', 'admission', 'পোশাক সংক্রান্ত তথ্য', 'Dress Code', '<p>এই তথ্যটি শীঘ্রই হালনাগাদ করা হবে। অ্যাডমিন প্যানেলের “তথ্য পাতা” থেকে এই লেখা সম্পাদনা করুন।</p>', 0, NULL, NULL, 4, 1, '2026-12-17 06:00:00', '2026-12-17 06:00:00'),
(14, 'sports', 'facilities', 'খেলাধুলা', 'Sports', '<p>এই তথ্যটি শীঘ্রই হালনাগাদ করা হবে। অ্যাডমিন প্যানেলের “তথ্য পাতা” থেকে এই লেখা সম্পাদনা করুন।</p>', 0, NULL, NULL, 1, 1, '2026-12-17 06:00:00', '2026-12-17 06:00:00'),
(15, 'computer-lab', 'facilities', 'কম্পিউটার ল্যাব', 'Computer Lab', '<p>এই তথ্যটি শীঘ্রই হালনাগাদ করা হবে। অ্যাডমিন প্যানেলের “তথ্য পাতা” থেকে এই লেখা সম্পাদনা করুন।</p>', 0, NULL, NULL, 2, 1, '2026-12-17 06:00:00', '2026-12-17 06:00:00'),
(16, 'science-lab', 'facilities', 'বিজ্ঞান ল্যাব', 'Science Lab', '<p>এই তথ্যটি শীঘ্রই হালনাগাদ করা হবে। অ্যাডমিন প্যানেলের “তথ্য পাতা” থেকে এই লেখা সম্পাদনা করুন।</p>', 0, NULL, NULL, 3, 1, '2026-12-17 06:00:00', '2026-12-17 06:00:00'),
(17, 'library', 'facilities', 'গ্রন্থাগার', 'Library', '<p>এই তথ্যটি শীঘ্রই হালনাগাদ করা হবে। অ্যাডমিন প্যানেলের “তথ্য পাতা” থেকে এই লেখা সম্পাদনা করুন।</p>', 0, NULL, NULL, 4, 1, '2026-12-17 06:00:00', '2026-12-17 06:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pictures`
--

CREATE TABLE `pictures` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_slide` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pictures`
--

INSERT INTO `pictures` (`id`, `title`, `description`, `image_path`, `is_slide`, `created_at`, `updated_at`) VALUES
(4, 'Gmail', 'voterid@gmail.com', 'uploads/gallery/gXJk8Q5ECE5GOAz79m83nlbP9jzSo59Ujftso74g.png', 1, '2026-12-19 09:04:26', '2026-12-19 09:22:47'),
(5, 'virtual University', 'Study in Home', 'uploads/gallery/dqkegng4nY9dtjoXMnEPmOXqlb2ELrjcSlepc5kW.jpg', 1, '2026-12-19 09:24:10', '2026-12-19 09:24:10');

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` bigint UNSIGNED NOT NULL,
  `academic_year_id` bigint UNSIGNED NOT NULL,
  `class_level` tinyint UNSIGNED NOT NULL COMMENT '11 or 12',
  `term` tinyint UNSIGNED NOT NULL COMMENT '1..4',
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `academic_year_id`, `class_level`, `term`, `file_path`, `created_at`, `updated_at`) VALUES
(1, 4, 12, 1, 'uploads/results/ObZyFO4Q9fo8HB1MXsK6TG3vLGcbIzST5Um3Tg0O.pdf', '2026-12-19 13:55:04', '2026-12-19 13:55:04');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('EfK4q7zfgsonPdnuNt4xeQ3VKs4Ko2K0gPtlysTP', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJlQmc0ZG1Kbk5jejE5N0lBMEFwc1Q4YjZ6aUZOcXdKWmRQM0lzQ0tjIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3Blb3BsZVwvY29tbWl0dGVlIiwicm91dGUiOiJtZW1iZXJzIn19', 1797668301),
('KAwoLnuaSmqP6TuTlpegjiOavu8UT77Vv1iaE4Jh', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIxOXJhUW9hOWIyNEdpeHhIQnFlU0phU0VOVFN4VkhXTnJCQ2hyZEQ2IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvZW1hbWEtY29sbGVnZS50ZXN0XC9hZG1pblwvbWVtYmVyc1wvM1wvZWRpdCIsInJvdXRlIjoiYWRtaW4ubWVtYmVycy5lZGl0In0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjUzYjY4ODA0ZjI3OTJjZGQ4NzRmOGFhOGRiZGRkYzAwNzdhOWE5NjEwZGE1MWNmM2MxZjg2NzhkM2IyOGUzNGEifQ==', 1797668720);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `father_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mother_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'male',
  `religion` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `academic_year_id` bigint UNSIGNED DEFAULT NULL,
  `class_level` tinyint UNSIGNED NOT NULL DEFAULT '11',
  `study_group` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'science | humanities | business',
  `gpa` decimal(3,2) DEFAULT NULL COMMENT 'SSC GPA',
  `village` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `post_office` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `upazila` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `district` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'current' COMMENT 'current | former',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `father_name`, `mother_name`, `gender`, `religion`, `dob`, `academic_year_id`, `class_level`, `study_group`, `gpa`, `village`, `post_office`, `upazila`, `district`, `mobile`, `photo_path`, `status`, `created_at`, `updated_at`) VALUES
(1, 'মোঃ রাকিব হাসান', 'মোঃ আব্দুল করিম', 'রহিমা খাতুন', 'Male', 'Islam', '2008-03-14', 1, 12, 'বিজ্ঞান', 5.00, 'পূর্ব বাজার', 'সদর', 'সদর', 'কুমিল্লা', '01710000001', 'uploads/students/demo_01.jpg', 'active', '2026-12-19 13:50:00', '2026-12-19 13:50:00'),
(2, 'সুমাইয়া আক্তার', 'মোঃ জাহাঙ্গীর আলম', 'শাহনাজ বেগম', 'Female', 'Islam', '2008-07-22', 1, 12, 'বিজ্ঞান', 4.83, 'মাঝিগাছা', 'চান্দিনা', 'চান্দিনা', 'কুমিল্লা', '01710000002', 'uploads/students/demo_02.jpg', 'active', '2026-12-19 13:50:00', '2026-12-19 13:50:00'),
(3, 'তানভীর আহমেদ', 'মোঃ শফিকুল ইসলাম', 'নাসরিন সুলতানা', 'male', 'ইসলাম', '2008-01-09', 1, 12, 'humanities', 4.50, 'উত্তর পাড়া', 'দেবিদ্বার', 'দেবিদ্বার', 'কুমিল্লা', '01710000003', 'uploads/students/spjD5IhJL1GP4uq1bOZ0eh89jhyYfmvCmId7a2ep.jpg', 'current', '2026-12-19 13:50:00', '2026-12-19 14:08:34'),
(4, 'নুসরাত জাহান', 'মোঃ আবুল কালাম', 'ফরিদা ইয়াসমিন', 'Female', 'Islam', '2008-11-30', 1, 12, 'ব্যবসায় শিক্ষা', 4.17, 'দক্ষিণ গ্রাম', 'বুড়িচং', 'বুড়িচং', 'কুমিল্লা', '01710000004', 'uploads/students/demo_04.jpg', 'active', '2026-12-19 13:50:00', '2026-12-19 13:50:00'),
(6, 'ফারিয়া ইসলাম', 'মোঃ নুরুল ইসলাম', 'সালমা আক্তার', 'female', 'ইসলাম', '2009-02-06', 1, 11, 'science', 4.92, 'কাজিপাড়া', 'সদর', 'সদর', 'কুমিল্লা', '01710000006', 'uploads/students/lGNv72RcPlGRdhut3dKCrN9fNzqP0iYKCkz9jpax.jpg', 'current', '2026-12-19 13:50:00', '2026-12-19 14:06:42'),
(7, 'মোঃ সাকিব হোসেন', 'মোঃ আনোয়ার হোসেন', 'জাহানারা বেগম', 'male', 'ইসলাম', '2009-09-12', 1, 11, 'science', 4.33, 'পশ্চিম হাটি', 'মুরাদনগর', 'মুরাদনগর', 'কুমিল্লা', '01710000007', 'uploads/students/wf3m6FekLOtuzIkab9af1WILvREGKekz5fD0CPvJ.jpg', 'current', '2026-12-19 13:50:00', '2026-12-19 14:07:57'),
(8, 'মিম আক্তার', 'মোঃ দেলোয়ার হোসেন', 'রেহানা পারভীন', 'female', 'ইসলাম', '2009-04-25', 1, 11, 'science', 3.92, 'বাগিচাগাঁও', 'চৌদ্দগ্রাম', 'চৌদ্দগ্রাম', 'কুমিল্লা', '01710000008', 'uploads/students/Nw2xkcHlmdDMGEtL2ojiAoZQaszQasGnRbugue3v.jpg', 'current', '2026-12-19 13:50:00', '2026-12-19 14:49:32'),
(10, 'তাসনিম সুলতানা', 'মোঃ হারুন অর রশিদ', 'মমতাজ বেগম', 'female', 'ইসলাম', '2009-08-19', 1, 11, 'science', 3.17, 'ঘোষপাড়া', 'দাউদকান্দি', 'দাউদকান্দি', 'কুমিল্লা', '01710000010', 'uploads/students/G9Pa6vZZC0BEC55ntThvQoAZeUDCAi2qztc9QSE1.jpg', 'current', '2026-12-19 13:50:00', '2026-12-19 14:06:54');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'editor',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@emama.edu.bd', NULL, '$2y$12$rMI7FZwzvt/CZP0Z9VOWlOxfMZQObrr8Q4pN3tr2WidOkuUeQn/PW', 'admin', NULL, '2026-12-17 06:00:00', '2026-12-17 07:33:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_years`
--
ALTER TABLE `academic_years`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `academic_years_name_unique` (`name`);

--
-- Indexes for table `attendance_reports`
--
ALTER TABLE `attendance_reports`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `attendance_reports_report_date_unique` (`report_date`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chat_messages_session_id_index` (`session_id`),
  ADD KEY `chat_messages_created_at_index` (`created_at`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `members_category_index` (`category`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notices_notice_date_index` (`notice_date`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`),
  ADD KEY `pages_menu_index` (`menu`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pictures`
--
ALTER TABLE `pictures`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `results_academic_year_id_class_level_term_unique` (`academic_year_id`,`class_level`,`term`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `students_status_index` (`status`),
  ADD KEY `students_academic_year_id_foreign` (`academic_year_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_years`
--
ALTER TABLE `academic_years`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `attendance_reports`
--
ALTER TABLE `attendance_reports`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `pictures`
--
ALTER TABLE `pictures`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `results`
--
ALTER TABLE `results`
  ADD CONSTRAINT `results_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
