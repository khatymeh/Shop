-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 03, 2026 at 10:33 AM
-- Server version: 8.2.0
-- PHP Version: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `herbal_tea_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) COLLATE utf8mb4_persian_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_persian_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_persian_ci NOT NULL,
  `full_name` varchar(200) COLLATE utf8mb4_persian_ci NOT NULL,
  `is_super_admin` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_active` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_username` (`username`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `full_name`, `is_super_admin`, `created_at`, `updated_at`, `is_active`) VALUES
(5, 'admin', 'admin@teashop.ir', '$2y$10$7YfdQf2UKNgDnU333KRRau84QmpaABeECdqH7GuhiCF7AvzCDFGom', 'مدیر سیستم', 1, '2026-01-02 20:08:12', '2026-01-02 20:19:15', 1);

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_cart_item` (`user_id`,`product_id`),
  KEY `product_id` (`product_id`),
  KEY `idx_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_persian_ci NOT NULL,
  `slug` varchar(150) COLLATE utf8mb4_persian_ci NOT NULL,
  `description` text COLLATE utf8mb4_persian_ci,
  `image` varchar(255) COLLATE utf8mb4_persian_ci DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `sort_order` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_slug` (`slug`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'دمنوش آرامش‌بخش', 'relaxing', 'دمنوش‌های گیاهی برای آرامش ذهن و بدن', NULL, 1, 1, '2026-01-02 19:33:52', '2026-01-02 19:33:52'),
(2, 'دمنوش خواب‌آور', 'sleep', 'دمنوش‌های طبیعی برای بهبود کیفیت خواب', NULL, 1, 2, '2026-01-02 19:33:52', '2026-01-02 19:33:52'),
(3, 'دمنوش ضد استرس', 'anti-stress', 'دمنوش‌های گیاهی برای کاهش استرس و اضطراب', NULL, 1, 3, '2026-01-02 19:33:52', '2026-01-02 19:33:52'),
(4, 'دمنوش انرژی‌بخش', 'energy', 'دمنوش‌های طبیعی برای افزایش انرژی', NULL, 1, 4, '2026-01-02 19:33:52', '2026-01-02 19:33:52');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
CREATE TABLE IF NOT EXISTS `comments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `content` text COLLATE utf8mb4_persian_ci NOT NULL,
  `rating` tinyint DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_product` (`product_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_is_approved` (`is_approved`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `product_id`, `content`, `rating`, `is_approved`, `created_at`, `updated_at`) VALUES
(1, 2, 6, 'عالی بود', NULL, 1, '2026-01-02 20:22:03', '2026-01-02 20:22:39'),
(2, 2, 6, 'یشصیشصی', NULL, 0, '2026-01-02 20:22:25', '2026-01-02 20:22:25'),
(3, 2, 3, 'این چیه دیگه؟!', NULL, 1, '2026-01-03 07:19:58', '2026-01-03 07:20:10');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
CREATE TABLE IF NOT EXISTS `favorites` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_favorite` (`user_id`,`product_id`),
  KEY `product_id` (`product_id`),
  KEY `idx_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(2, 2, 6, '2026-01-02 20:22:15');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_id` int NOT NULL,
  `name` varchar(200) COLLATE utf8mb4_persian_ci NOT NULL,
  `slug` varchar(200) COLLATE utf8mb4_persian_ci NOT NULL,
  `description` text COLLATE utf8mb4_persian_ci,
  `short_description` varchar(500) COLLATE utf8mb4_persian_ci DEFAULT NULL,
  `price` decimal(12,0) NOT NULL,
  `discount_price` decimal(12,0) DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_persian_ci DEFAULT NULL,
  `stock` int DEFAULT '0',
  `is_available` tinyint(1) DEFAULT '1',
  `is_featured` tinyint(1) DEFAULT '0',
  `view_count` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_slug` (`slug`),
  KEY `idx_category` (`category_id`),
  KEY `idx_is_available` (`is_available`),
  KEY `idx_is_featured` (`is_featured`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `short_description`, `price`, `discount_price`, `image`, `stock`, `is_available`, `is_featured`, `view_count`, `created_at`, `updated_at`) VALUES
(1, 1, 'دمنوش بابونه', 'chamomile', 'دمنوش بابونه یکی از محبوب‌ترین دمنوش‌های آرامش‌بخش است. این دمنوش با خواص ضد التهابی و آرامش‌بخش خود، به کاهش استرس و بهبود کیفیت خواب کمک می‌کند. بابونه همچنین برای تسکین دردهای گوارشی و سردرد مفید است.', 'دمنوش طبیعی بابونه برای آرامش و خواب بهتر', 85000, 75000, 'http://bluecodelearn.ir/image-damnosh/babone.jpg', 50, 1, 1, 0, '2026-01-02 19:33:52', '2026-01-03 07:13:01'),
(2, 1, 'دمنوش گل گاوزبان', 'borage', 'گل گاوزبان یکی از گیاهان دارویی ارزشمند ایرانی است که به عنوان آرامش‌بخش طبیعی شناخته می‌شود. این دمنوش برای کاهش اضطراب، تقویت قلب و بهبود خلق و خو بسیار مؤثر است.', 'دمنوش گل گاوزبان برای تقویت اعصاب', 95000, NULL, 'http://bluecodelearn.ir/image-damnosh/gavzaban.jpg', 35, 1, 1, 0, '2026-01-02 19:33:52', '2026-01-03 07:13:21'),
(3, 2, 'دمنوش اسطوخودوس', 'lavender', 'اسطوخودوس با عطر دلنشین و خواص خواب‌آور خود، یکی از بهترین انتخاب‌ها برای افرادی است که مشکل خواب دارند. این دمنوش به آرامش عضلات و کاهش تنش کمک می‌کند.', 'دمنوش اسطوخودوس برای خواب عمیق', 120000, 99000, 'http://bluecodelearn.ir/image-damnosh/estokhodos.jpg', 25, 1, 1, 4, '2026-01-02 19:33:52', '2026-01-03 07:20:14'),
(4, 2, 'دمنوش سنبل الطیب', 'valerian', 'سنبل الطیب یکی از قوی‌ترین گیاهان خواب‌آور طبیعی است. این دمنوش برای درمان بی‌خوابی و بهبود کیفیت خواب بسیار مؤثر است.', 'دمنوش سنبل الطیب برای درمان بی‌خوابی', 145000, NULL, 'http://bluecodelearn.ir/image-damnosh/sanbal.jpg', 20, 1, 0, 0, '2026-01-02 19:33:52', '2026-01-03 07:13:52'),
(5, 3, 'دمنوش به‌لیمو', 'lemon-verbena', 'به‌لیمو با طعم لیمویی ملایم و خواص ضد استرس، یکی از محبوب‌ترین دمنوش‌های ایرانی است. این دمنوش برای کاهش اضطراب و بهبود هضم غذا مفید است.', 'دمنوش به‌لیمو ضد استرس', 78000, 65000, 'http://bluecodelearn.ir/image-damnosh/limo.jpg', 60, 1, 1, 0, '2026-01-02 19:33:52', '2026-01-03 07:14:01'),
(6, 3, 'دمنوش بادرنجبویه', 'lemon-balm', 'بادرنجبویه با خواص آرامش‌بخش و ضد اضطراب، گزینه‌ای عالی برای کاهش استرس روزانه است. این گیاه همچنین به بهبود تمرکز و حافظه کمک می‌کند.', 'دمنوش بادرنجبویه برای آرامش', 88000, NULL, 'http://bluecodelearn.ir/image-damnosh/badernjboie.jpg', 40, 1, 0, 10, '2026-01-02 19:33:52', '2026-01-03 07:14:18'),
(7, 4, 'دمنوش زنجبیل و عسل', 'ginger-honey', 'ترکیب زنجبیل و عسل، یک نوشیدنی انرژی‌بخش و گرم‌کننده است. این دمنوش برای تقویت سیستم ایمنی و افزایش انرژی بدن عالی است.', 'دمنوش زنجبیل برای افزایش انرژی', 110000, 95000, 'http://bluecodelearn.ir/image-damnosh/dam-asal.jpg', 30, 1, 1, 1, '2026-01-02 19:33:52', '2026-01-03 07:15:01'),
(8, 4, 'دمنوش نعناع فلفلی', 'peppermint', 'نعناع فلفلی با خواص نشاط‌آور و گوارشی، یکی از بهترین انتخاب‌ها برای شروع روز است. این دمنوش به بهبود هضم و افزایش تمرکز کمک می‌کند.', 'دمنوش نعناع برای نشاط', 72000, NULL, 'http://bluecodelearn.ir/image-damnosh/dam-nanah.jpg', 45, 1, 0, 0, '2026-01-02 19:33:52', '2026-01-03 07:14:51');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) COLLATE utf8mb4_persian_ci NOT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_persian_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_persian_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_persian_ci NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'user', 'تستی', 'user@test.ir', '098f6bcd4621d373cade4e832627b4f6', 1, '2026-01-02 19:33:52', '2026-01-02 19:37:10'),
(2, 'Amir', 'Rabiee', 'amir@gmail.com', '$2y$10$1syJUvM13pzK7z/T8zHgrOoygbV9.0OFwmpq0hKmrTXdmKTmzNCOe', 1, '2026-01-02 19:37:48', '2026-01-02 19:37:48');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
