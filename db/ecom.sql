-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 27, 2026 at 12:43 PM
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
-- Database: `ecom`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_three_banners`
--

CREATE TABLE `add_three_banners` (
  `id` int(100) NOT NULL,
  `name` varchar(200) NOT NULL,
  `image` varchar(200) NOT NULL,
  `cat_ID` int(100) NOT NULL,
  `date_uploaded` date NOT NULL,
  `date_edited` date NOT NULL,
  `status` int(100) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_three_banners`
--

INSERT INTO `add_three_banners` (`id`, `name`, `image`, `cat_ID`, `date_uploaded`, `date_edited`, `status`) VALUES
(1, 'sdf', 'images/add_three_banners/461c7b48cada985e228c752006c602e9img2.jpeg', 4, '2024-12-27', '2024-12-28', 1),
(2, 'rtyr', 'images/add_three_banners/7b5504d11016a6d0bd6945b91b84b6ebb.jpeg', 6, '2024-12-27', '2024-12-28', 1),
(3, 'wer', 'images/add_three_banners/26a6642b968c987c75ff2d79f4d7ed89a.jpeg', 4, '2024-12-27', '2024-12-28', 1);

-- --------------------------------------------------------

--
-- Table structure for table `add_two_banners`
--

CREATE TABLE `add_two_banners` (
  `id` int(100) NOT NULL,
  `name` varchar(200) NOT NULL,
  `cat_ID` int(100) NOT NULL,
  `image` varchar(200) NOT NULL,
  `date_uploaded` date NOT NULL,
  `date_edited` date NOT NULL,
  `status` int(100) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_two_banners`
--

INSERT INTO `add_two_banners` (`id`, `name`, `cat_ID`, `image`, `date_uploaded`, `date_edited`, `status`) VALUES
(2, 'sad', 9, 'images/add_two_banners/33e0b24be695261e15a8c302c618beffimg1.jpeg', '2024-12-27', '2024-12-28', 1),
(5, 'fghfhf', 3, 'images/add_two_banners/67421ad2c3cbe84c2faaaa3c561da02bc.jpeg', '2024-12-28', '2024-12-28', 1);

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(100) NOT NULL,
  `username` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(300) NOT NULL,
  `phone` varchar(200) NOT NULL,
  `userType` varchar(100) NOT NULL,
  `user_image` varchar(200) DEFAULT NULL,
  `company` varchar(200) DEFAULT NULL,
  `seller_docs` varchar(200) DEFAULT NULL,
  `register_date` date NOT NULL,
  `date_updated` date DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT '1' COMMENT '0:inactive;1:active;2:banned',
  `otp` varchar(100) NOT NULL,
  `expiry_time` int(100) NOT NULL,
  `isEmailVerified` int(100) NOT NULL DEFAULT 0 COMMENT '0:email not verified; 1: email verified'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `password`, `phone`, `userType`, `user_image`, `company`, `seller_docs`, `register_date`, `date_updated`, `status`, `otp`, `expiry_time`, `isEmailVerified`) VALUES
(7, 'ecomAdmin', 'adminecom@gmail.com', 'bda313b4b93429d66ae54bca49f47822f4cffc7f16c461a40893d9b9a60b382679c1079f1746b9522c7b6e74829967fb6af854ce4436b22f7da1c6bdb398404f', '8134000271', 'admin', NULL, NULL, NULL, '0000-00-00', '2024-12-27', '1', '', 0, 1),
(9, 'heyuseras', 'admisdnecom@gmail.com', '2509a258b31acdc44a4068a62313f328f6102ad5e6adc0f916d2883ad73c0b88656ec33326f180c4961f0ecfea99c0d80115d1270188528608d95eba040dc146', '8134000278', 'Seller', 'uploads/profile065cfa26df86f66849a0efac01cf55c601.png', 'sdfasdas', 'uploads/bf4b4859df0bcb508f158f4f2aa7d96bMaxton Bootstrap 5 Admin Dashboard Template.pdf', '2024-12-19', '2024-12-28', '1', '', 0, 0),
(10, 'sad', 'asasdas@gmail.com', 'bda313b4b93429d66ae54bca49f47822f4cffc7f16c461a40893d9b9a60b382679c1079f1746b9522c7b6e74829967fb6af854ce4436b22f7da1c6bdb398404f', '8134555621', 'Seller', NULL, 'dfg', 'uploads/498c6b4d467c9c1754d5222c5c8d5ebdVEGETABLES & FRUITS-1.pdf', '2024-12-24', '2024-12-27', '1', '', 0, 0),
(18, 'sad', 'pranjal1sdsdff2roy@gmail.com', 'bda313b4b93429d66ae54bca49f47822f4cffc7f16c461a40893d9b9a60b382679c1079f1746b9522c7b6e74829967fb6af854ce4436b22f7da1c6bdb398404f', '8134000270', 'Farmer', NULL, 'asd', 'admin/uploadsfb6ec9faa279df8f5541d637d4ee2882.pdf', '2025-01-07', NULL, '0', '533687', 1736228264, 1);

-- --------------------------------------------------------

--
-- Table structure for table `admin_notifications`
--

CREATE TABLE `admin_notifications` (
  `id` int(11) NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `title` text NOT NULL,
  `message` text DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `customer_id` varchar(255) DEFAULT NULL,
  `order_id` int(200) NOT NULL,
  `is_read` tinyint(1) DEFAULT 0 COMMENT '0:not read;1:read',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_notifications`
--

INSERT INTO `admin_notifications` (`id`, `type`, `title`, `message`, `product_id`, `customer_id`, `order_id`, `is_read`, `created_at`) VALUES
(6, NULL, 'New Order Received', 'A new order (#56) has been successfully placed by Customer #95 for Product ID 11. Please review the order details.', 11, '95', 56, 1, '2025-11-26 07:06:43'),
(7, NULL, 'New Order Received', 'A new order (#57) has been successfully placed by Customer #95 for Product ID 12. Please review the order details.', 12, '95', 57, 1, '2025-11-26 07:06:43');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `customer_id` varchar(100) NOT NULL,
  `product_id` varchar(100) NOT NULL,
  `seller_id` varchar(100) NOT NULL,
  `product_price` varchar(100) NOT NULL,
  `quantity` varchar(100) NOT NULL,
  `total_price` varchar(100) NOT NULL,
  `date_added` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `cat_id` int(100) NOT NULL,
  `cat_name` varchar(100) NOT NULL,
  `cat_image` varchar(200) NOT NULL,
  `date_uploaded` date NOT NULL,
  `date_updated` date NOT NULL,
  `status` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`cat_id`, `cat_name`, `cat_image`, `date_uploaded`, `date_updated`, `status`) VALUES
(3, 'vegetables', 'images/categories/101e8410437d2eb0fc1be32885d773b4imresizer-1737354838251.jpg', '2024-12-14', '2025-01-20', 1),
(4, 'bakery', 'images/categories/a7a229f12133a0777310b4620cedc73bimresizer-1737371468778.jpg', '2024-12-14', '2025-01-20', 1),
(5, 'gardening', 'images/categories/870ff6389f4e3fae99ffc2f2c877fad8imresizer-1737371731514.jpg', '2024-12-14', '2025-01-20', 1),
(6, 'seeds', 'images/categories/4111b0b22aade8b25faaaf3092fd4341imresizer-1738395709384.jpg', '2024-12-14', '2025-02-01', 1),
(7, 'fruits', 'images/categories/59dfbf41c4359ee9d627b02ca552f6bbimresizer-1737374449502.jpg', '2024-12-17', '2025-01-20', 1),
(9, 'plants', 'images/categories/ee7e9d2a92688b030de6cfd73fb5f648imresizer-1737374858319.jpg', '2024-12-17', '2025-01-20', 1),
(10, 'eggs', 'images/categories/dd4e8fbdb218bbf2ea9d838b777867c3imresizer-1737375755476.jpg', '2025-01-20', '2025-01-20', 1),
(11, 'crops', 'images/categories/2c7bff77a4bf368ca75c0e44e37a695bimresizer-1738396297512.jpg', '2025-01-20', '2025-02-01', 1);

-- --------------------------------------------------------

--
-- Table structure for table `customers_order`
--

CREATE TABLE `customers_order` (
  `orderId` int(200) NOT NULL,
  `seller_id` int(100) NOT NULL,
  `customer_Id` varchar(200) NOT NULL,
  `product_price` varchar(200) NOT NULL,
  `product_id` varchar(200) NOT NULL,
  `category_id` varchar(200) NOT NULL,
  `quantity` varchar(200) NOT NULL,
  `total_price` varchar(100) NOT NULL,
  `address` varchar(300) NOT NULL,
  `order_date` date NOT NULL,
  `shipping_date` date NOT NULL,
  `delivery_date` date NOT NULL,
  `ratings` varchar(200) NOT NULL,
  `payment_status` int(2) NOT NULL DEFAULT 1 COMMENT '0:pending;1:paid;2:failed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers_order`
--

INSERT INTO `customers_order` (`orderId`, `seller_id`, `customer_Id`, `product_price`, `product_id`, `category_id`, `quantity`, `total_price`, `address`, `order_date`, `shipping_date`, `delivery_date`, `ratings`, `payment_status`) VALUES
(23, 0, '3', '121', '11', '4', '1', '121', 'ioioi, rreds, mkjh, ploppo', '2024-12-23', '2024-12-26', '2024-12-30', '0', 2),
(24, 0, '3', '10', '1', '4', '2', '20', 'ioioi, rreds, mkjh, ploppo', '2024-12-23', '2024-12-26', '2024-12-30', '0', 0),
(25, 0, '3', '222', '6', '4', '3', '666', 'ioioi, rreds, mkjh, ploppo', '2024-12-23', '2024-12-26', '2024-12-30', '0', 0),
(26, 0, '3', '122', '8', '4', '2', '244', 'ioioi, rreds, mkjh, ploppo', '2024-12-23', '2024-12-26', '2024-12-30', '0', 0),
(27, 0, '3', '222', '6', '4', '3', '666', 'tp road, rajapara, assam, 783360', '2024-12-23', '2024-12-26', '2024-12-30', '0', 0),
(28, 0, '3', '121', '11', '4', '5', '605', 'tp road, rajapara, assam, 783360', '2024-12-23', '2024-12-26', '2024-12-30', '0', 0),
(29, 0, '3', '121', '11', '4', '1', '121', 'tp road, rajapara, assam, 783360', '2024-12-23', '2024-12-26', '2024-12-30', '0', 0),
(30, 0, '3', '100', '2', '3', '1', '100', 'on', '2024-12-23', '2024-12-26', '2024-12-30', '0', 0),
(31, 0, '3', '222', '6', '4', '3', '666', 'on', '2024-12-23', '2024-12-26', '2024-12-30', '0', 0),
(32, 0, '3', '222', '6', '4', '1', '222', 'sdf, sdf, sdf, sdf', '2024-12-23', '2024-12-26', '2024-12-30', '0', 1),
(33, 0, '3', '222', '6', '4', '1', '222', 'on', '2024-12-23', '2024-12-26', '2024-12-30', '0', 0),
(34, 10, '3', '222', '6', '4', '1', '222', 'on', '2024-12-26', '2024-12-29', '2025-01-02', '0', 0),
(35, 10, '3', '222', '6', '4', '1', '222', 'adsf, sdfs, sdfs, sdf', '2024-12-28', '2024-12-31', '2025-01-04', '0', 0),
(36, 9, '95', '30', '14', '3', '1', '30', 'asd, asd, asd, 783360', '2025-11-24', '2025-11-27', '2025-12-01', '0', 0),
(37, 9, '95', '30', '14', '3', '1', '30', 'asd, asd, asd, 783360', '2025-11-24', '2025-11-27', '2025-12-01', '0', 0),
(38, 9, '95', '30', '14', '3', '1', '30', 'asd, asd, asd, 783360', '2025-11-24', '2025-11-27', '2025-12-01', '0', 0),
(39, 9, '95', '30', '14', '3', '1', '30', 'asd, asd, asd, 783360', '2025-11-24', '2025-11-27', '2025-12-01', '0', 0),
(40, 9, '95', '30', '14', '3', '1', '30', 'asd, asd, asd, 783360', '2025-11-24', '2025-11-27', '2025-12-01', '0', 0),
(41, 9, '95', '30', '14', '3', '1', '30', 'asd, asd, asd, 783360', '2025-11-24', '2025-11-27', '2025-12-01', '0', 0),
(42, 9, '95', '30', '14', '3', '1', '30', 'asd, asd, asd, 783360', '2025-11-24', '2025-11-27', '2025-12-01', '0', 0),
(43, 9, '95', '30', '14', '3', '1', '30', 'asd, asd, asd, 783360', '2025-11-24', '2025-11-27', '2025-12-01', '0', 0),
(44, 9, '95', '30', '14', '3', '1', '30', 'asd, asd, asd, 783360', '2025-11-24', '2025-11-27', '2025-12-01', '0', 0),
(45, 9, '95', '80', '11', '4', '1', '80', 'asd, asd, asd, 783360', '2025-11-26', '2025-11-29', '2025-12-03', '0', 0),
(46, 9, '95', '80', '11', '4', '1', '80', 'asd, asd, asd, 783360', '2025-11-26', '2025-11-29', '2025-12-03', '0', 0),
(47, 9, '95', '80', '11', '4', '1', '80', 'asd, asd, asd, 783360', '2025-11-26', '2025-11-29', '2025-12-03', '0', 0),
(48, 9, '95', '80', '11', '4', '1', '80', 'asd, asd, asd, 783360', '2025-11-26', '2025-11-29', '2025-12-03', '0', 0),
(49, 9, '95', '80', '11', '4', '1', '80', 'asd, asd, asd, 783360', '2025-11-26', '2025-11-29', '2025-12-03', '0', 0),
(50, 9, '95', '80', '11', '4', '1', '80', 'asd, asd, asd, 783360', '2025-11-26', '2025-11-29', '2025-12-03', '0', 0),
(51, 9, '95', '80', '11', '4', '1', '80', 'asd, asd, asd, 783360', '2025-11-26', '2025-11-29', '2025-12-03', '0', 0),
(52, 9, '95', '80', '11', '4', '1', '80', 'asd, asd, asd, 783360', '2025-11-26', '2025-11-29', '2025-12-03', '0', 0),
(53, 9, '95', '80', '11', '4', '1', '80', 'asd, asd, asd, 783360', '2025-11-26', '2025-11-29', '2025-12-03', '0', 0),
(54, 9, '95', '80', '11', '4', '1', '80', 'asd, asd, asd, 783360', '2025-11-26', '2025-11-29', '2025-12-03', '0', 0),
(55, 9, '95', '80', '11', '4', '1', '80', 'asd, asd, asd, 783360', '2025-11-26', '2025-11-29', '2025-12-03', '0', 0),
(56, 9, '95', '80', '11', '4', '1', '80', 'asd, asd, asd, 783360', '2025-11-26', '2025-11-29', '2025-12-03', '0', 0),
(57, 10, '95', '200', '12', '6', '1', '200', 'asd, asd, asd, 783360', '2025-11-26', '2025-11-29', '2025-12-03', '0', 0);

-- --------------------------------------------------------

--
-- Table structure for table `customer_details`
--

CREATE TABLE `customer_details` (
  `customer_Id` int(200) NOT NULL,
  `customer_name` varchar(200) NOT NULL,
  `customer_phone` varchar(100) NOT NULL,
  `customer_email` varchar(100) NOT NULL,
  `password` varchar(300) NOT NULL,
  `customer_address` varchar(500) DEFAULT NULL,
  `otp` int(100) NOT NULL,
  `expiry_time` int(200) NOT NULL,
  `isEmailVerified` int(100) NOT NULL DEFAULT 0 COMMENT '0:email not verified,1:email verified'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_details`
--

INSERT INTO `customer_details` (`customer_Id`, `customer_name`, `customer_phone`, `customer_email`, `password`, `customer_address`, `otp`, `expiry_time`, `isEmailVerified`) VALUES
(95, 'sadcvb', '8134000271', 'pranjal12roy@gmail.com', 'bda313b4b93429d66ae54bca49f47822f4cffc7f16c461a40893d9b9a60b382679c1079f1746b9522c7b6e74829967fb6af854ce4436b22f7da1c6bdb398404f', 'asd, asd, asd, 783360', 850595, 1736231141, 1);

-- --------------------------------------------------------

--
-- Table structure for table `home_slider`
--

CREATE TABLE `home_slider` (
  `id` int(100) NOT NULL,
  `name` varchar(200) NOT NULL,
  `image` varchar(200) NOT NULL,
  `cat_ID` int(100) NOT NULL,
  `date_uploaded` date NOT NULL,
  `date_edited` date NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home_slider`
--

INSERT INTO `home_slider` (`id`, `name`, `image`, `cat_ID`, `date_uploaded`, `date_edited`, `status`) VALUES
(3, 'sad', 'images/home_sliders/4db306d86e6a117dce8d82689809dc35b.jpg', 4, '2024-12-27', '2024-12-28', 1),
(4, 'ewr', 'images/home_sliders/59ee60dd1df18dc6406a70d9c363d17cadd1.jpg', 3, '2024-12-27', '2025-01-20', 1),
(5, 're', 'images/home_sliders/ffc8129c9eef4d918e3deb3890dc49b9d.jpeg', 3, '2024-12-27', '0000-00-00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `login_details`
--

CREATE TABLE `login_details` (
  `id` int(100) NOT NULL,
  `user_id` varchar(200) NOT NULL,
  `os` varchar(200) NOT NULL,
  `browser` varchar(100) NOT NULL,
  `ip` varchar(100) NOT NULL,
  `login_date` date NOT NULL,
  `login_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_details`
--

INSERT INTO `login_details` (`id`, `user_id`, `os`, `browser`, `ip`, `login_date`, `login_time`) VALUES
(72, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-14', '14:32:02'),
(73, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-14', '14:32:58'),
(74, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-14', '15:19:55'),
(75, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-14', '16:43:04'),
(76, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-14', '17:31:00'),
(77, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-16', '11:43:59'),
(78, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-16', '11:44:16'),
(79, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-17', '11:00:59'),
(80, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-18', '13:40:25'),
(81, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-19', '16:59:14'),
(82, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-19', '17:00:44'),
(83, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-19', '17:13:26'),
(84, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-19', '17:15:09'),
(85, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-19', '17:18:52'),
(86, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-19', '17:38:14'),
(87, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-21', '13:23:02'),
(88, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-23', '14:23:23'),
(89, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-24', '11:07:10'),
(90, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-24', '11:19:46'),
(91, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-24', '12:43:45'),
(92, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-24', '13:01:56'),
(93, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-24', '14:16:37'),
(94, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-24', '14:17:59'),
(95, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-24', '14:35:11'),
(96, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-26', '10:50:25'),
(97, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-26', '11:27:44'),
(98, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-26', '14:00:41'),
(99, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-26', '15:04:08'),
(100, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-26', '15:34:16'),
(101, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-26', '15:51:55'),
(102, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-26', '16:14:13'),
(103, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-26', '16:19:34'),
(104, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-26', '16:22:05'),
(105, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-26', '17:06:25'),
(106, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-26', '17:06:34'),
(107, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-26', '17:09:31'),
(108, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '10:53:08'),
(109, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '10:56:59'),
(110, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '11:55:30'),
(111, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '11:56:56'),
(112, '10', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '12:48:56'),
(113, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '12:57:25'),
(114, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '14:04:16'),
(115, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '14:05:58'),
(116, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '14:06:32'),
(117, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '14:06:50'),
(118, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '16:13:22'),
(119, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '16:13:41'),
(120, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '16:14:10'),
(121, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '16:14:40'),
(122, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-27', '16:15:25'),
(123, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-28', '11:46:27'),
(124, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-28', '11:49:31'),
(125, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-28', '11:51:29'),
(126, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-28', '11:51:46'),
(127, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-28', '11:52:56'),
(128, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-28', '11:58:23'),
(129, '9', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-28', '12:19:27'),
(130, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-28', '12:23:24'),
(131, '7', 'Windows 10', 'Firefox', '2401:b200:2051:4d7:7895:1c25:85b2:c985', '2024-12-28', '14:16:12'),
(132, '7', 'Windows 10', 'Firefox', '2401:b200:2051:440:a5fa:76d9:d782:d638', '2025-01-04', '12:23:26'),
(133, '7', 'Windows 10', 'Firefox', '2401:b200:2051:2134:8d16:f752:f886:1b3c', '2025-01-07', '12:19:51'),
(134, '7', 'Windows 10', 'Firefox', '2401:b200:2051:1cfa:50f2:ab60:46d5:24db', '2025-01-13', '15:28:32'),
(135, '7', 'Windows 10', 'Firefox', '2401:b200:2051:1e7a:b53a:56e7:c70e:1c73', '2025-01-18', '13:00:18'),
(136, '9', 'Windows 10', 'Chrome', '117.209.143.146', '2025-01-20', '11:44:36'),
(137, '7', 'Windows 10', 'Chrome', '117.209.143.146', '2025-01-20', '12:15:28'),
(138, '7', 'Windows 10', 'Firefox', '2401:b200:2051:3ba:6d4d:e4e3:56a8:aa27', '2025-01-20', '12:56:14'),
(139, '7', 'Windows 10', 'Chrome', '117.209.192.147', '2025-01-21', '11:02:11'),
(140, '7', 'Windows 10', 'Chrome', '117.209.192.57', '2025-01-22', '10:56:32'),
(141, '7', 'Windows 10', 'Chrome', '117.209.198.196', '2025-01-23', '11:18:10'),
(142, '7', 'Windows 10', 'Chrome', '117.209.136.190', '2025-01-24', '11:05:38'),
(143, '7', 'Windows 10', 'Chrome', '117.209.139.244', '2025-01-25', '11:56:29'),
(144, '7', 'Windows 10', 'Chrome', '117.209.134.239', '2025-01-25', '13:19:31'),
(145, '7', 'Windows 10', 'Chrome', '117.209.193.109', '2025-01-27', '12:05:33'),
(146, '7', 'Windows 10', 'Chrome', '117.209.196.125', '2025-01-30', '11:59:02'),
(147, '7', 'Windows 10', 'Chrome', '117.209.143.119', '2025-01-31', '11:04:59'),
(148, '7', 'Windows 10', 'Chrome', '117.209.138.160', '2025-02-01', '11:09:06'),
(149, '7', 'Windows 10', 'Chrome', '117.209.194.164', '2025-02-05', '11:04:15'),
(150, '7', 'Windows 10', 'Firefox', '2401:b200:2051:20c1:50e:ef64:2182:f45f', '2025-02-05', '14:46:47'),
(151, '7', 'Windows 10', 'Firefox', '2401:b200:2051:20c1:b002:a703:81c4:7d0b', '2025-02-05', '14:52:00'),
(152, '7', 'Windows 10', 'Firefox', '117.209.194.164', '2025-02-05', '16:11:09'),
(153, '7', 'Windows 10', 'Firefox', '2401:b200:2051:4a7:68e7:3f91:15b2:db25', '2025-02-07', '13:01:57'),
(154, '7', 'Windows 10', 'Firefox', '103.199.202.199', '2025-02-08', '11:30:03'),
(155, '7', 'Windows 10', 'Chrome', '117.209.134.123', '2025-02-08', '11:43:53'),
(156, '7', 'Windows 10', 'Chrome', '117.209.198.73', '2025-02-11', '17:07:37'),
(157, '7', 'Windows 10', 'Chrome', '117.209.141.165', '2025-02-13', '17:01:32'),
(158, '7', 'Windows 10', 'Chrome', '117.209.139.101', '2025-02-14', '10:57:03'),
(159, '7', 'Windows 10', 'Firefox', '2401:b200:2051:39cd:8cd5:447e:dfeb:85bc', '2025-02-14', '12:10:48'),
(160, '7', 'Windows 10', 'Firefox', '2401:b200:2051:39cd:8cd5:447e:dfeb:85bc', '2025-02-14', '12:12:57'),
(161, '7', 'Windows 10', 'Chrome', '117.209.130.98', '2025-02-17', '13:25:06'),
(162, '7', 'Windows 10', 'Chrome', '117.209.198.250', '2025-02-18', '12:37:05'),
(163, '7', 'Windows 10', 'Firefox', '2401:b200:2051:2141:843d:3460:89e5:e6ab', '2025-02-21', '11:45:25'),
(164, '7', 'Windows 10', 'Chrome', '117.209.197.220', '2025-02-22', '16:37:09'),
(165, '7', 'Windows 10', 'Chrome', '117.209.130.40', '2025-02-25', '17:03:32'),
(166, '7', 'Windows 10', 'Firefox', '103.199.202.222', '2025-11-22', '10:49:09'),
(167, '7', 'Windows 10', 'Firefox', '103.199.202.222', '2025-11-22', '10:51:03'),
(168, '7', 'Windows 10', 'Firefox', '103.199.202.222', '2025-11-22', '10:53:33'),
(169, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '11:34:51'),
(170, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:00:53'),
(171, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '16:27:46'),
(172, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '16:44:30'),
(173, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '16:44:56'),
(174, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '16:49:16'),
(175, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-26', '10:47:18'),
(176, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-26', '11:33:17'),
(177, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-26', '11:37:17'),
(178, '7', 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-26', '14:41:32');

-- --------------------------------------------------------

--
-- Table structure for table `product_details`
--

CREATE TABLE `product_details` (
  `product_id` int(200) NOT NULL,
  `seller_id` int(200) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `img1` varchar(200) NOT NULL,
  `img2` varchar(200) NOT NULL,
  `img3` varchar(200) NOT NULL,
  `img4` varchar(200) NOT NULL,
  `categoryId` varchar(200) NOT NULL,
  `old_price` int(200) NOT NULL,
  `new_price` int(200) NOT NULL,
  `product_details` varchar(500) NOT NULL,
  `product_description` varchar(500) NOT NULL,
  `date_updated` date NOT NULL,
  `date_uploaded` date NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_details`
--

INSERT INTO `product_details` (`product_id`, `seller_id`, `product_name`, `img1`, `img2`, `img3`, `img4`, `categoryId`, `old_price`, `new_price`, `product_details`, `product_description`, `date_updated`, `date_uploaded`, `status`) VALUES
(1, 9, 'Bread', 'images/products/7b5891fc9a393e5ae53b15f971f166e6imresizer-1737452995335.jpg', 'images/products/7b5891fc9a393e5ae53b15f971f166e6imresizer-1737453160627.jpg', 'images/products/7b5891fc9a393e5ae53b15f971f166e6imresizer-1737453235263.jpg', 'images/products/7b5891fc9a393e5ae53b15f971f166e6imresizer-1737453316955.jpg', '4', 45, 35, '<p>sdf</p>', '<p>sdf</p>', '2025-01-21', '2024-12-17', 1),
(2, 9, 'Broccoli', 'images/products/105232780012a9b407cea5bd28d39296imresizer-1737365651335.jpg', 'images/products/105232780012a9b407cea5bd28d39296imresizer-1737365376783.jpg', 'images/products/105232780012a9b407cea5bd28d39296imresizer-1737365447902.jpg', 'images/products/d08d3bd417eb8395807b385cb4bccb18imresizer-1737365525944.jpg', '3', 50, 40, '<p>sad</p>', '<p>asd</p>', '2025-01-20', '2024-12-17', 1),
(3, 10, 'Brinjal', 'images/products/aaaeef964cb6c7b4d4a14b4738784e69imresizer-1737363764026.jpg', 'images/products/e3101fea03a7fabb1b4003d913664712imresizer-1737363967349.jpg', 'images/products/e3101fea03a7fabb1b4003d913664712imresizer-1737363676437.jpg', 'images/products/e3101fea03a7fabb1b4003d913664712imresizer-1737363419788.jpg', '3', 40, 30, '<p>sdf</p>', '<p>sdf</p>', '2025-01-20', '2024-12-17', 1),
(4, 10, 'Potato', 'images/products/c7059414b27bdda775084029ebd7f559imresizer-1737362195892.jpg', 'images/products/2f5b367ab8cb63f7fd9151954cc9f6bdimresizer-1737361044168.jpg', 'images/products/2f5b367ab8cb63f7fd9151954cc9f6bdimresizer-1737362019576.jpg', 'images/products/c7059414b27bdda775084029ebd7f559imresizer-1737360779102.jpg', '3', 30, 20, '<p>sf</p>', '<p>fghrth</p>', '2025-01-20', '2024-12-17', 1),
(6, 10, 'Roll', 'images/products/5b0fd3b20372019b4f54012e72bc2c68imresizer-1737453632412.jpg', 'images/products/5b0fd3b20372019b4f54012e72bc2c68Untitled design (52).png', 'images/products/c8fb5fc64e44d68138b87c162874cf77imresizer-1737453554587.jpg', 'images/products/c8fb5fc64e44d68138b87c162874cf77Untitled design (53).png', '4', 60, 45, '<p>sad</p>', '<p>asd</p>', '2025-01-21', '2024-12-18', 1),
(7, 9, 'Cake', 'images/products/666a4b4b86ef0fca7084a0428ba6a0a8imresizer-1737456751266.jpg', 'images/products/e3216c942af29e6451410fa1c5ad1698imresizer-1737456638215.jpg', 'images/products/666a4b4b86ef0fca7084a0428ba6a0a8imresizer-1737456724474.jpg', 'images/products/666a4b4b86ef0fca7084a0428ba6a0a8imresizer-1737456687252.jpg', '4', 300, 250, '<p>sad</p>', '<p>asd</p>', '2025-01-21', '2024-12-18', 1),
(8, 9, 'Biscuits', 'images/products/9a2630c627cf6afbef8f8eefd416fed3imresizer-1737458328744.jpg', 'images/products/9a2630c627cf6afbef8f8eefd416fed3imresizer-1737458285074.jpg', 'images/products/9a2630c627cf6afbef8f8eefd416fed3imresizer-1737458313797.jpg', 'images/products/1a60263908eb8343680cfd86f5e9d3d5imresizer-1737458420660.jpg', '4', 60, 45, '<p>rtyryrty</p>', '<p>uioiuip8uiouiyiyiyiyu7ty98y</p>', '2025-01-21', '2024-12-18', 1),
(10, 9, 'Pretzel', 'images/products/7ed45fa1f9bc6af55d95ffce0bee4088imresizer-1737459386001.jpg', 'images/products/7ed45fa1f9bc6af55d95ffce0bee4088imresizer-1737459207809.jpg', 'images/products/7ed45fa1f9bc6af55d95ffce0bee4088imresizer-1737459300038.jpg', 'images/products/7ed45fa1f9bc6af55d95ffce0bee4088imresizer-1737459457423.jpg', '4', 50, 40, '<p>sfdssadasd</p>', '<p>sdfsdf</p>', '2025-01-21', '2024-12-18', 1),
(11, 9, 'Sandwich', 'images/products/255cd6af85af46e13a8323cf464e50b9imresizer-1737526231134.jpg', 'images/products/255cd6af85af46e13a8323cf464e50b9imresizer-1737526135920.jpg', 'images/products/255cd6af85af46e13a8323cf464e50b9imresizer-1737526609824.jpg', 'images/products/255cd6af85af46e13a8323cf464e50b9imresizer-1737526711665.jpg', '4', 100, 80, '<p>ASD</p>', '<p>ASDsadasd</p>', '2025-01-22', '2024-12-18', 1),
(12, 10, 'Watermelon seeds', 'images/products/6201b531ebbd6619697c79d5a33381eeimresizer-1738218804751.jpg', 'images/products/6201b531ebbd6619697c79d5a33381eeimresizer-1738218864846.jpg', 'images/products/6201b531ebbd6619697c79d5a33381eeimresizer-1738218936423.jpg', 'images/products/6201b531ebbd6619697c79d5a33381eeimresizer-1738218986890.jpg', '6', 250, 200, '<p>asdasd</p>', '<p>yujyiyuiyuuu</p>', '2025-01-30', '2024-12-18', 1),
(14, 9, 'Cauliflower', 'images/products/407aa730d675fe957e7aba7024b79204imresizer-1737358380046.jpg', 'images/products/407aa730d675fe957e7aba7024b79204imresizer-1737358592573.jpg', 'images/products/407aa730d675fe957e7aba7024b79204imresizer-1737359011511.jpg', 'images/products/407aa730d675fe957e7aba7024b79204imresizer-1737359572301.jpg', '3', 40, 30, '<p>Best product and organic</p>', '<p>fghghghmmm</p>', '2025-01-20', '2024-12-26', 1),
(15, 10, 'Tomato', 'images/products/7569a6423881b9b5dc8ec3b51056a3fdimresizer-1737357401779.jpg', 'images/products/7569a6423881b9b5dc8ec3b51056a3fdimresizer-1737357216602.jpg', 'images/products/7569a6423881b9b5dc8ec3b51056a3fdimresizer-1737357339721.jpg', 'images/products/7569a6423881b9b5dc8ec3b51056a3fdimresizer-1737357469732.jpg', '3', 50, 43, '<p>Best product for sale &nbsp;Big discount&nbsp;</p>', '<p>dgdfghfcghfcgfcgxgxgfcggf</p>', '0000-00-00', '2025-01-20', 1),
(16, 10, 'Apple', 'images/products/2e7056f4af9c9e426e25c70689a7c096imresizer-1737437919455.jpg', 'images/products/2e7056f4af9c9e426e25c70689a7c096imresizer-1737438049439.jpg', 'images/products/2e7056f4af9c9e426e25c70689a7c096imresizer-1737438154649.jpg', 'images/products/2e7056f4af9c9e426e25c70689a7c096imresizer-1737438249476.jpg', '7', 140, 120, '<p>fhhd ujujuhkhjlkkjlkj;kj</p>', '<p>ftyftugiygiuyiuio8</p>', '0000-00-00', '2025-01-21', 1),
(17, 10, 'Mango', 'images/products/184ec60071a58b49bd0ca7e681020d5cimresizer-1737438916912.jpg', 'images/products/184ec60071a58b49bd0ca7e681020d5cimresizer-1737438758487.jpg', 'images/products/184ec60071a58b49bd0ca7e681020d5cimresizer-1737439073497.jpg', 'images/products/184ec60071a58b49bd0ca7e681020d5cimresizer-1737439270409.jpg', '7', 130, 100, '<p>rgesgdsgdfghdghdfghdfggfdgdsfgdf</p>', '<p>ffdsryyrturi778e</p>', '0000-00-00', '2025-01-21', 1),
(18, 10, 'Banana', 'images/products/ab5f103a3f303a2aa4518115965b8b45imresizer-1737444253131.jpg', 'images/products/9b422c5e2e9d49b9fe34f0bcc40f0f2cimresizer-1737441317830.jpg', 'images/products/9b422c5e2e9d49b9fe34f0bcc40f0f2cimresizer-1737441410184.jpg', 'images/products/6471463575b05e06fa1d30886207b934imresizer-1737441485088.jpg', '7', 100, 80, '<p>ffgjghjghkhujluhuhkuhk</p>', '<p>rrdytrfutyiyiuyiyiuiuiui</p>', '2025-01-21', '2025-01-21', 1),
(19, 10, 'Orange', 'images/products/343a2f92600bae12ec1cfb1720d9b5beimresizer-1737442399555.jpg', 'images/products/343a2f92600bae12ec1cfb1720d9b5beimresizer-1737442089837.jpg', 'images/products/343a2f92600bae12ec1cfb1720d9b5beimresizer-1737442154472.jpg', 'images/products/343a2f92600bae12ec1cfb1720d9b5beimresizer-1737442271479.jpg', '7', 150, 120, '<p>effhgjvgjbhjhbjhjhjhjhjgholoipop</p>', '<p>gikluoiipiopooipygtuftuftutuuuuu</p>', '0000-00-00', '2025-01-21', 1),
(20, 10, 'Strawberry', 'images/products/fc16904fe383df26c857588b02bad59fimresizer-1737443389250.jpg', 'images/products/fc16904fe383df26c857588b02bad59fimresizer-1737443296967.jpg', 'images/products/fc16904fe383df26c857588b02bad59fimresizer-1737443580492.jpg', 'images/products/fc16904fe383df26c857588b02bad59fimresizer-1737443914263.jpg', '7', 200, 180, '<p>ghfxgjygkyukuyuyoluiolouilui</p>', '<p>yujtyikyukyuyuuiouiou8ioluioui</p>', '0000-00-00', '2025-01-21', 1),
(21, 10, 'Pinapple', 'images/products/ccd4561468cefd3743dc829a275e2c07imresizer-1737445911946.jpg', 'images/products/ccd4561468cefd3743dc829a275e2c07imresizer-1737445704657.jpg', 'images/products/ccd4561468cefd3743dc829a275e2c07imresizer-1737445594322.jpg', 'images/products/ccd4561468cefd3743dc829a275e2c07imresizer-1737446032497.jpg', '7', 50, 40, '<p>tfu8io78oyy yt43we43e5475666utu</p>', '<p>hyik7y6ol8upui;piop;oi;lijkhjgvhjghfc</p>', '0000-00-00', '2025-01-21', 1),
(22, 10, 'Carrot', 'images/products/f9b0d6d7f3aa3cc8fba836580d3bc02bimresizer-1737446590699.jpg', 'images/products/f9b0d6d7f3aa3cc8fba836580d3bc02bimresizer-1737446702686.jpg', 'images/products/f9b0d6d7f3aa3cc8fba836580d3bc02bimresizer-1737446799782.jpg', 'images/products/58cf957bed348677e791d3f5ef881140imresizer-1737446892500.jpg', '3', 50, 40, '<p>dfggnh 4ey5u563wt5t4etgdgsfsawfa</p>', '<p>ad atyrtutikuyouiopip9ip9poipoipiop</p>', '0000-00-00', '2025-01-21', 1),
(23, 10, 'Garden hose', 'images/products/929b2067a50da781ab5e1b16b2d9feb4imresizer-1737533876078.jpg', 'images/products/929b2067a50da781ab5e1b16b2d9feb4imresizer-1737534210508.jpg', 'images/products/929b2067a50da781ab5e1b16b2d9feb4imresizer-1737538400542.jpg', 'images/products/929b2067a50da781ab5e1b16b2d9feb4imresizer-1737538532023.jpg', '5', 200, 175, '<p>hk,bhkljljljlj;jk;k;\'</p>', '<p>kljlj;ok\'okpo[[o[o[</p>', '0000-00-00', '2025-01-22', 1),
(24, 10, 'Wheelbarrow', 'images/products/513177a0890b3dfc3e8cbc453a101467imresizer-1737612098107.jpg', 'images/products/ef236e1231553996fa2c5662ec4cc044imresizer-1737612163352.jpg', 'images/products/ef236e1231553996fa2c5662ec4cc044imresizer-1737612233405.jpg', 'images/products/ef236e1231553996fa2c5662ec4cc044imresizer-1737612291959.jpg', '5', 500, 450, '<p>cvngjgkuhkiuy</p>', '<p>ffhfjyiiyuyiyui</p>', '0000-00-00', '2025-01-23', 1),
(25, 10, 'Gardening gloves', 'images/products/b2e824e5c4ef8b5369c6c82b43da0212imresizer-1737612928955.jpg', 'images/products/b2e824e5c4ef8b5369c6c82b43da0212imresizer-1737613035601.jpg', 'images/products/b2e824e5c4ef8b5369c6c82b43da0212imresizer-1737613148446.jpg', 'images/products/b2e824e5c4ef8b5369c6c82b43da0212imresizer-1737613273451.jpg', '5', 300, 250, '<p>chfgvkholipjiiffchfch</p>', '<p>gcjgouoipo9i[po[po</p>', '0000-00-00', '2025-01-23', 1),
(26, 10, 'Boots', 'images/products/c364d358f07fd6f8db9f69a9ef2753f6imresizer-1737613891518.jpg', 'images/products/c364d358f07fd6f8db9f69a9ef2753f6imresizer-1737613967880.jpg', 'images/products/c364d358f07fd6f8db9f69a9ef2753f6imresizer-1737614028839.jpg', 'images/products/c364d358f07fd6f8db9f69a9ef2753f6imresizer-1737614074268.jpg', '5', 550, 500, '<p>gbchnfjfvgj</p>', '<p>dgjffggyuiu</p>', '0000-00-00', '2025-01-23', 1),
(27, 10, 'Sprayer', 'images/products/0bad2453319be8b91e296eabc003d343imresizer-1737615445849.jpg', 'images/products/8e9d0a615c7e9d113551636cd54fb4ecimresizer-1737616267764.jpg', 'images/products/0bad2453319be8b91e296eabc003d343imresizer-1737615548995.jpg', 'images/products/0bad2453319be8b91e296eabc003d343imresizer-1737615612476.jpg', '5', 350, 300, '<p>drfchfhn</p>', '<p>sghjtuuu</p>', '2025-01-23', '2025-01-23', 1),
(28, 10, 'watering can', 'images/products/79c4461fee604d19a9f36c1cfb2da1aeimresizer-1737618224059.jpg', 'images/products/79c4461fee604d19a9f36c1cfb2da1aeimresizer-1737618283112.jpg', 'images/products/79c4461fee604d19a9f36c1cfb2da1aeimresizer-1737618611108.jpg', 'images/products/79c4461fee604d19a9f36c1cfb2da1aeimresizer-1737618757158.jpg', '5', 250, 200, '<p>tjgjghjghhh</p>', '<p>fhgjghjkhkii</p>', '0000-00-00', '2025-01-23', 1),
(29, 18, 'Chia seeds', 'images/products/9f966c6579ce3caac3b15aeee8f615f2imresizer-1738219606293.jpg', 'images/products/9f966c6579ce3caac3b15aeee8f615f2imresizer-1738219517081.jpg', 'images/products/ebc0186ee0272a82592e768380747b92imresizer-1738219565865.jpg', 'images/products/ebc0186ee0272a82592e768380747b92imresizer-1738219670570.jpg', '6', 220, 180, '<p>nyuuououo</p>', '<p>uouououooo</p>', '0000-00-00', '2025-01-30', 1),
(30, 10, 'Sesame seeds', 'images/products/2eda64dc0d13a02bfa1106dec4fd4cfdimresizer-1738220522142.jpg', 'images/products/2eda64dc0d13a02bfa1106dec4fd4cfdimresizer-1738220447340.jpg', 'images/products/c9b6015deab5db6f23884fb29e870550imresizer-1738220572362.jpg', 'images/products/c9b6015deab5db6f23884fb29e870550imresizer-1738220626899.jpg', '6', 250, 230, '<p>cchfyhfgyhfh</p>', '<p>gfdhfgfgghjg</p>', '0000-00-00', '2025-01-30', 1),
(31, 10, 'Pumpkin seeds', 'images/products/3d2b6a59439729606294e0382684e015imresizer-1738231157567.jpg', 'images/products/3d2b6a59439729606294e0382684e015imresizer-1738231235441.jpg', 'images/products/3d2b6a59439729606294e0382684e015imresizer-1738231282710.jpg', 'images/products/3d2b6a59439729606294e0382684e015imresizer-1738231346925.jpg', '6', 300, 250, '<p>fujyikyuiyuiy</p>', '<p>tiiyuyoiyoioioo</p>', '0000-00-00', '2025-01-30', 1),
(32, 10, 'Poppy seeds', 'images/products/fc8ec280da7a5c10e211285ea9c729f4imresizer-1738233377056.jpg', 'images/products/fc8ec280da7a5c10e211285ea9c729f4imresizer-1738233487476.jpg', 'images/products/fc8ec280da7a5c10e211285ea9c729f4imresizer-1738233650327.jpg', 'images/products/fc8ec280da7a5c10e211285ea9c729f4imresizer-1738233762500.jpg', '6', 250, 230, '<p>ftiygiyiuyityry</p>', '<p>tuyi7yi7979uu</p>', '0000-00-00', '2025-01-30', 1),
(33, 10, 'Coriander seeds', 'images/products/ad32f26c5f2791f174391f422ca14c68imresizer-1738302280844.jpg', 'images/products/ad32f26c5f2791f174391f422ca14c68imresizer-1738302337739.jpg', 'images/products/ad32f26c5f2791f174391f422ca14c68imresizer-1738314276649.jpg', 'images/products/ad32f26c5f2791f174391f422ca14c68imresizer-1738314411969.jpg', '6', 200, 180, '<p>gjghjyjjghjghj</p>', '<p>tuuyuyuyuyuyu</p>', '0000-00-00', '2025-01-31', 1),
(34, 10, 'Orange plants', 'images/products/ff4b3755c68b9dc9074772e87b03dcccimresizer-1738389696700.jpg', 'images/products/ff4b3755c68b9dc9074772e87b03dcccimresizer-1738390038912.jpg', 'images/products/ff4b3755c68b9dc9074772e87b03dcccimresizer-1738390266033.jpg', 'images/products/ff4b3755c68b9dc9074772e87b03dcccimresizer-1738390628484.jpg', '9', 300, 250, '<p>trytrutyutyuy</p>', '<p>tyuyuyuyuyuu</p>', '0000-00-00', '2025-02-01', 1),
(35, 10, 'Chilli plants', 'images/products/6f5d3c9a954b11c3782e725ff17ee6deimresizer-1738391735121.jpg', 'images/products/6f5d3c9a954b11c3782e725ff17ee6deimresizer-1738392407053.jpg', 'images/products/6f5d3c9a954b11c3782e725ff17ee6deimresizer-1738392446984.jpg', 'images/products/6f5d3c9a954b11c3782e725ff17ee6deimresizer-1738392446984.jpg', '9', 300, 280, '<p>tyuiuukujkhj</p>', '<p>kjhkhjkhjkhjk</p>', '0000-00-00', '2025-02-01', 1),
(36, 10, 'Indoor plants', 'images/products/68e9a90cf9106f8ae08c510ffda518a6imresizer-1738394927801.jpg', 'images/products/c791ad226b4033fcc5af469d680d3325imresizer-1738395071480.jpg', 'images/products/c791ad226b4033fcc5af469d680d3325imresizer-1738395121850.jpg', 'images/products/cd74e0dd74b5270b0b09c6606b1b36beimresizer-1738395166505.jpg', '9', 350, 320, '<p>jljkkhjkghkhjhjhjvh</p>', '<p>ghgjgjhjhjhjhgjghgj</p>', '0000-00-00', '2025-02-01', 1),
(38, 10, 'Rose plants', 'images/products/5ea9e47aa59e2ef756a102a84fb9aaccimresizer-1738398656268.jpg', 'images/products/5ea9e47aa59e2ef756a102a84fb9aaccimresizer-1738398704613.jpg', 'images/products/5ea9e47aa59e2ef756a102a84fb9aaccimresizer-1738398760152.jpg', 'images/products/5ea9e47aa59e2ef756a102a84fb9aaccimresizer-1738398798297.jpg', '9', 400, 350, '<p>yrytytfyftyftyftytyghju</p>', '<p>rtyrytytytytytuyiuyiuyi</p>', '0000-00-00', '2025-02-01', 1),
(39, 10, 'Hanging plants', 'images/products/26749f62fe1242d3bccba5e1785c8becimresizer-1738399725313.jpg', 'images/products/4bbbfbb9d20ecb8dcf6c905a252caa00imresizer-1738399667769.jpg', 'images/products/4bbbfbb9d20ecb8dcf6c905a252caa00imresizer-1738399794509.jpg', 'images/products/4bbbfbb9d20ecb8dcf6c905a252caa00imresizer-1738399891027.jpg', '9', 400, 350, '<p>yguyuyuugjghghgh</p>', '<p>hfy7ukkuyktytryyy</p>', '0000-00-00', '2025-02-01', 1),
(40, 10, 'Snake Plants', 'images/products/c306cf42555f8e291d6547314305157dimresizer-1738402034999.jpg', 'images/products/8a170d9e435e3a3ccaac8f976d4ee783imresizer-1738402337012.jpg', 'images/products/8a170d9e435e3a3ccaac8f976d4ee783imresizer-1738402394067.jpg', 'images/products/3fcde3b42ed3b022c5bac507b30236e0imresizer-1738402808182.jpg', '9', 250, 230, '<p>rtryftyftutyuyuyuu</p>', '<p>tytytyuyutyuyuyuyu</p>', '0000-00-00', '2025-02-01', 1),
(41, 10, 'Cotton ', 'images/products/4ae9e7075fd4616dda845b01897efbb6imresizer-1739791016565.jpg', 'images/products/4ae9e7075fd4616dda845b01897efbb6imresizer-1739791318442.jpg', 'images/products/4ae9e7075fd4616dda845b01897efbb6imresizer-1739791442649.jpg', 'images/products/4ae9e7075fd4616dda845b01897efbb6imresizer-1739791486969.jpg', '11', 220, 200, '<p>awawerewgredgd</p>', '<p>sesdgdfgdfgfgfgfg</p>', '2025-02-17', '2025-02-01', 1),
(43, 10, 'Rice crops', 'images/products/79f0e49c98a23576e1af7b0d40a3fda2imresizer-1738998283631.jpg', 'images/products/79f0e49c98a23576e1af7b0d40a3fda2imresizer-1738997986416.jpg', 'images/products/79f0e49c98a23576e1af7b0d40a3fda2imresizer-1738998179818.jpg', 'images/products/79f0e49c98a23576e1af7b0d40a3fda2imresizer-1738998386192.jpg', '11', 200, 180, '<p>ghu6tutyuyujygjygj</p>', '<p>yjygyujuygjuygjugju</p>', '0000-00-00', '2025-02-08', 1),
(44, 10, 'Red lentils', 'images/products/12247f1e1f54bbe24ad8910c33834a78imresizer-1739792853750.jpg', 'images/products/12247f1e1f54bbe24ad8910c33834a78imresizer-1739792969281.jpg', 'images/products/12247f1e1f54bbe24ad8910c33834a78imresizer-1739793083231.jpg', 'images/products/12247f1e1f54bbe24ad8910c33834a78imresizer-1739793182609.jpg', '11', 120, 100, '<p>rtryftyhfyfhvhhhghg</p>', '<p>ghfhghfgfhghghghh</p>', '0000-00-00', '2025-02-17', 1);

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `id` int(200) NOT NULL,
  `customer_Id` varchar(100) NOT NULL,
  `feedback` varchar(200) NOT NULL,
  `description` varchar(500) NOT NULL,
  `image` varchar(200) NOT NULL,
  `product_Id` varchar(200) NOT NULL,
  `review_date` date NOT NULL,
  `star_rating` varchar(200) NOT NULL,
  `status` int(100) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`id`, `customer_Id`, `feedback`, `description`, `image`, `product_Id`, `review_date`, `star_rating`, `status`) VALUES
(13, '94', 'SAD', 'ASD', 'uploads/customer products/c4f87c3a414c618294f4196fff4ae4452.jpg', '6', '2025-01-30', '3', 1),
(14, '94', 'sdf', 'sdf', 'uploads/customer products/cfda516b05496155e031c7eeecc8c02f2.jpg', '2', '2025-01-30', '2', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblusers`
--

CREATE TABLE `tblusers` (
  `id` int(11) NOT NULL,
  `userName` varchar(150) DEFAULT NULL,
  `emailId` varchar(150) DEFAULT NULL,
  `ContactNumber` bigint(12) DEFAULT NULL,
  `userPassword` varchar(200) DEFAULT NULL,
  `regDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `emailOtp` int(6) DEFAULT NULL,
  `isEmailVerify` int(1) DEFAULT NULL,
  `lastUpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblusers`
--

INSERT INTO `tblusers` (`id`, `userName`, `emailId`, `ContactNumber`, `userPassword`, `regDate`, `emailOtp`, `isEmailVerify`, `lastUpdationDate`) VALUES
(3, 'sad', 'pranjal12roy@gmail.com', 8134000271, '202cb962ac59075b964b07152d234b70', '2025-01-03 05:35:22', 787392, 1, '2025-01-03 05:36:04');

-- --------------------------------------------------------

--
-- Table structure for table `user_login_details`
--

CREATE TABLE `user_login_details` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `os` varchar(100) NOT NULL,
  `browser` varchar(100) NOT NULL,
  `ip` varchar(100) NOT NULL,
  `login_date` date NOT NULL,
  `login_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_login_details`
--

INSERT INTO `user_login_details` (`id`, `user_id`, `os`, `browser`, `ip`, `login_date`, `login_time`) VALUES
(11, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-20', '14:15:19'),
(12, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-20', '15:49:01'),
(13, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-20', '15:49:49'),
(14, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-20', '15:53:24'),
(15, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-20', '16:00:56'),
(16, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-20', '16:30:53'),
(17, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-20', '18:05:40'),
(18, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-20', '18:06:24'),
(19, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-21', '10:45:23'),
(20, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-21', '14:05:56'),
(21, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-21', '15:12:20'),
(22, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-21', '15:17:08'),
(23, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-23', '11:13:54'),
(24, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-24', '11:10:31'),
(25, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-24', '12:42:57'),
(26, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-24', '13:00:08'),
(27, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-26', '11:09:08'),
(28, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-26', '15:31:52'),
(29, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2024-12-28', '12:09:39'),
(30, 0, 'Windows 10', 'Firefox', '2401:b200:2051:2134:8d16:f752:f886:1b3c', '2025-01-07', '12:24:10'),
(31, 0, 'Windows 10', 'Firefox', '2401:b200:2051:ded:59b9:ccfa:3e28:ebc1', '2025-01-09', '11:02:10'),
(32, 0, 'Windows 10', 'Firefox', '2401:b200:2051:ded:586e:5f1e:811c:f918', '2025-01-09', '11:39:27'),
(33, 0, 'Android', 'Handheld Browser', '2401:b200:2051:ded:c129:9a36:e528:3216', '2025-01-09', '11:50:13'),
(34, 0, 'Android', 'Handheld Browser', '2409:4065:49a:e683::20b8:48a0', '2025-01-09', '11:53:19'),
(35, 0, 'Android', 'Handheld Browser', '2401:b200:2051:ded:c129:9a36:e528:3216', '2025-01-09', '11:57:49'),
(36, 0, 'Windows 10', 'Firefox', '2401:b200:2051:1115:440:115d:376d:ae04', '2025-01-09', '16:23:51'),
(37, 0, 'Windows 10', 'Firefox', '2401:b200:2051:1cfa:50f2:ab60:46d5:24db', '2025-01-13', '12:42:28'),
(38, 0, 'Windows 10', 'Firefox', '2401:b200:2051:1cfa:50f2:ab60:46d5:24db', '2025-01-13', '12:47:18'),
(39, 0, 'Windows 10', 'Firefox', '2401:b200:2051:1df7:4df3:ad28:81ba:9b2d', '2025-01-18', '11:06:07'),
(40, 0, 'Windows 10', 'Firefox', '2401:b200:2051:1e7a:b53a:56e7:c70e:1c73', '2025-01-18', '12:52:39'),
(41, 0, 'Windows 10', 'Firefox', '2401:b200:2051:3ba:6d4d:e4e3:56a8:aa27', '2025-01-20', '11:39:02'),
(42, 0, 'Windows 10', 'Firefox', '2401:b200:2051:f2f:7c3b:c07:8121:aadb', '2025-01-30', '14:19:44'),
(43, 0, 'Windows 10', 'Firefox', '2401:b200:2051:3065:8168:341f:423c:dcee', '2025-02-01', '16:25:44'),
(44, 0, 'Windows 10', 'Firefox', '2401:b200:2051:2145:bc24:b68c:5022:9ff5', '2025-02-04', '11:20:05'),
(45, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '12:58:52'),
(46, 0, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '13:31:40'),
(47, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '13:52:41'),
(48, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '13:53:21'),
(49, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:24:27'),
(50, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:27:06'),
(51, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:28:18'),
(52, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:29:54'),
(53, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:34:10'),
(54, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:34:35'),
(55, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:35:02'),
(56, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:40:28'),
(57, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:41:48'),
(58, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:43:17'),
(59, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:44:57'),
(60, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:45:26'),
(61, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:46:44'),
(62, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:47:04'),
(63, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:47:59'),
(64, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:49:07'),
(65, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:49:48'),
(66, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:50:11'),
(67, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:52:08'),
(68, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:52:29'),
(69, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:52:45'),
(70, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:53:49'),
(71, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '14:54:10'),
(72, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '15:09:04'),
(73, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-24', '16:29:58'),
(74, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-26', '11:01:12'),
(75, 95, 'Windows 10', 'Firefox', '127.0.0.1', '2025-11-26', '11:36:08');

-- --------------------------------------------------------

--
-- Table structure for table `vertical_banner`
--

CREATE TABLE `vertical_banner` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(200) NOT NULL,
  `cat_ID` int(100) NOT NULL,
  `date_uploaded` date NOT NULL,
  `date_edited` date NOT NULL,
  `status` int(100) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vertical_banner`
--

INSERT INTO `vertical_banner` (`id`, `name`, `image`, `cat_ID`, `date_uploaded`, `date_edited`, `status`) VALUES
(2, 'dfgfhfh', 'images/vertical_banner/880b9d61978d86cbc2d59d144aa00e08banner.jpg', 5, '2024-12-28', '0000-00-00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(200) NOT NULL,
  `customer_id` varchar(200) NOT NULL,
  `product_id` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `customer_id`, `product_id`) VALUES
(1, '3', '8'),
(2, '3', '10'),
(3, '3', '6');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_three_banners`
--
ALTER TABLE `add_three_banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `add_two_banners`
--
ALTER TABLE `add_two_banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_notifications`
--
ALTER TABLE `admin_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `customers_order`
--
ALTER TABLE `customers_order`
  ADD PRIMARY KEY (`orderId`);

--
-- Indexes for table `customer_details`
--
ALTER TABLE `customer_details`
  ADD PRIMARY KEY (`customer_Id`);

--
-- Indexes for table `home_slider`
--
ALTER TABLE `home_slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_details`
--
ALTER TABLE `login_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_details`
--
ALTER TABLE `product_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblusers`
--
ALTER TABLE `tblusers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_login_details`
--
ALTER TABLE `user_login_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vertical_banner`
--
ALTER TABLE `vertical_banner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_three_banners`
--
ALTER TABLE `add_three_banners`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `add_two_banners`
--
ALTER TABLE `add_two_banners`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `admin_notifications`
--
ALTER TABLE `admin_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `cat_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `customers_order`
--
ALTER TABLE `customers_order`
  MODIFY `orderId` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `customer_details`
--
ALTER TABLE `customer_details`
  MODIFY `customer_Id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `home_slider`
--
ALTER TABLE `home_slider`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `login_details`
--
ALTER TABLE `login_details`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=179;

--
-- AUTO_INCREMENT for table `product_details`
--
ALTER TABLE `product_details`
  MODIFY `product_id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tblusers`
--
ALTER TABLE `tblusers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_login_details`
--
ALTER TABLE `user_login_details`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `vertical_banner`
--
ALTER TABLE `vertical_banner`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
