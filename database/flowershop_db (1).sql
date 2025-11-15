-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 12, 2025 at 04:42 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `flowershop_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `pid` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int NOT NULL,
  `image` varchar(100) NOT NULL,
  `quantity` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

DROP TABLE IF EXISTS `message`;
CREATE TABLE IF NOT EXISTS `message` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` int NOT NULL,
  `message` varchar(100) NOT NULL,
  `user_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `name`, `email`, `number`, `message`, `user_id`) VALUES
(1, 'Htet Aung Kyaw', 'htetaungk813@gmail.com', 1352006, 'de website ka pann lyy tway ka a yan tan tl wel ya tr rating7 payy tl ', 0),
(2, 'Hsu Hsu', 'hsuhsu1@gmail.com', 2442007, 'deli kha ll free payy tl promotion tway ll ya tl da kl kung pr tl wel kya pr', 0),
(3, 'Ko Htet', 'kohtet@gmail.com', 2147483647, 'Hi, how are you', 3),
(4, 'Ko Htet', 'kohtet@gmail.com', 2147483647, 'Hi, how are you', 3),
(5, 'Mg Mg', 'mgmg@gmail.com', 2147483647, 'Hello Admin', 3),
(6, 'Mg Mg', 'mgmg@gmail.com', 2147483647, 'Hello Admin', 3),
(7, 'Mg Mg', 'mgmg@gmail.com', 2147483647, 'Hello Admin', 3),
(9, 'superuser', 'superuser1@gmail.com', 2147483647, 'oh so fuck', 3),
(11, 'superuser', 'superuser1@gmail.com', 2147483647, 'oh so fuck', 3),
(12, 'superuser', 'superuser1@gmail.com', 2147483647, 'oh so fuck', 3),
(13, 'superuser', 'superuser1@gmail.com', 2147483647, 'oh so fuck', 3);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` int NOT NULL,
  `email` varchar(100) NOT NULL,
  `method` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `total_products` varchar(100) NOT NULL,
  `total_price` int NOT NULL,
  `placed_on` varchar(100) NOT NULL,
  `payment_status` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `number`, `email`, `method`, `address`, `total_products`, `total_price`, `placed_on`, `payment_status`) VALUES
(7, 3, 'superuser', 2147483647, 'superuser1@gmail.com', 'credit card', 'flat no.No-6, Bo Aung Kyaw Lan, Yangon/Hlaing Thar Yar, 6935', ',Hibisucs (3),Daisy (3)', 63, '10-Jun-2025', 'pending'),
(6, 5, 'Ko Kyaw Gyi', 2147483647, 'kokokyawgyi@gmail.com', 'Ayeyar pay', 'flat no.No-1, Bo Aung Kyaw Lan, Yangon/Hlaing Thar Yar, 9132', ',Daisy (1),Pink Rose (1),Lily (1),Rose  (1),Tulip  (1)', 24, '10-Jun-2025', 'completed'),
(5, 6, 'Hsu Hsu', 0, 'hsuhsu@gmail.com', 'KBZ pay', 'flat no.No12, Zay Ya thiri Lan, Yangon/Hlaing Thar Yar, 6268', ',Orange Rose (1),Hibisucs (2),Daisy (1)', 39, '10-Jun-2025', 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `details` varchar(100) NOT NULL,
  `price` int NOT NULL,
  `image` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `details`, `price`, `image`) VALUES
(1, 'Rose ', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sequi laborum tempora vel hic harum perspi', 4, 'f1-removebg-preview.png'),
(2, 'Tulip ', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sequi laborum tempora vel hic harum perspi', 5, 'tulipflower-removebg-preview.png'),
(12, 'Lily', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sequi laborum tempora vel hic harum perspi', 3, 'images (32).jpeg'),
(8, 'Pink Rose', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sequi laborum tempora vel hic harum perspi', 4, 'images (29).jpeg'),
(9, 'Daisy', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sequi laborum tempora vel hic harum perspi', 8, 'images (30).jpeg'),
(10, 'Orange Rose', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sequi laborum tempora vel hic harum perspi', 5, 'images (31).jpeg'),
(19, 'Hibisucs', 'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sequi laborum tempora vel hic harum perspi', 13, 'images (33).jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `user_type` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `user_type`) VALUES
(3, 'superuser1', 'superuser1@gmail.com', '0baea2f0ae20150db78f58cddac442a9', 'user'),
(4, 'admin1', 'admin1@gmail.com', '0baea2f0ae20150db78f58cddac442a9', 'admin'),
(5, 'kokokyawgyi', 'kokokyawgyi@gmail.com', '0baea2f0ae20150db78f58cddac442a9', 'user'),
(6, 'Hsu Hsu', 'hsuhsu@gmail.com', '0baea2f0ae20150db78f58cddac442a9', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `pid` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int NOT NULL,
  `image` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
