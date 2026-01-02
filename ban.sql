-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 09, 2024 lúc 06:30 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `ban`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `brand`
--

CREATE TABLE `brand` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `brand`
--

INSERT INTO `brand` (`id`, `name`, `created_at`) VALUES
(1, 'Nike', '2024-03-29 08:46:06'),
(2, 'Adidas', '2024-03-29 08:46:11'),
(3, 'Puma', '2024-03-29 08:46:18'),
(4, 'Vans', '2024-03-29 08:46:24'),
(5, 'Converse', '2024-03-29 08:46:30'),
(6, 'Giày mới', '2024-03-29 08:46:36'),
(14, 'SubestSu', '2024-05-23 13:05:06'),
(15, 'ADDEN', '2024-05-23 13:06:57'),
(16, 'Satchi', '2024-05-23 13:08:49'),
(17, 'MENLI', '2024-05-23 13:12:29'),
(18, 'MANSA', '2024-05-23 13:14:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cancel_request`
--

CREATE TABLE `cancel_request` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cancel_reason` text NOT NULL,
  `timestamp` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `cancel_request`
--

INSERT INTO `cancel_request` (`id`, `order_id`, `user_id`, `cancel_reason`, `timestamp`) VALUES
(1, 54, 48, 'Đặt nhầm', '2024-11-07 20:48:47'),
(2, 43, 48, 'Đặt sai', '2024-11-08 16:39:24'),
(3, 57, 48, 'Mua nhầm', '2024-11-15 22:47:32'),
(5, 95, 51, 'Mua nhầm', '2024-12-06 10:56:21'),
(6, 97, 48, 'Mua nhầm', '2024-12-08 23:27:30'),
(7, 96, 51, 'Giao nhầm', '2024-12-09 07:10:21');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `prod_id` int(11) NOT NULL,
  `prod_qty` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `prod_id`, `prod_qty`, `created_at`) VALUES
(271, 47, 9, 1, '2024-10-30 12:04:37'),
(345, 51, 39, 1, '2024-12-08 23:28:05');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `category`
--

INSERT INTO `category` (`id`, `name`, `created_at`, `image`) VALUES
(1, 'Giày thể thao', '2023-11-09 07:40:38', '1703482547.jpeg'),
(2, 'Giày công sở', '2023-11-09 07:40:52', '1703482572.jpg'),
(3, 'Giày boot', '2023-11-09 07:41:08', '1703482608.jpg'),
(4, 'Giày trẻ em', '2023-11-09 07:41:25', '1703482640.jpg'),
(5, 'Giày thời trang', '2023-11-09 07:41:36', '1703482667.jpg');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `exchanges`
--

CREATE TABLE `exchanges` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `tracking_no` varchar(255) NOT NULL,
  `reason` text NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `exchanges`
--

INSERT INTO `exchanges` (`id`, `order_id`, `tracking_no`, `reason`, `status`, `created_at`, `updated_at`) VALUES
(1, 53, 'ntv406594371259', 'Sai sản phầm', 'Pending', '2024-12-07 17:13:20', '2024-12-07 17:13:20'),
(3, 53, 'ntv406594371259', 'Giao nhầm hàng', 'Pending', '2024-12-08 14:33:03', '2024-12-08 14:33:03'),
(4, 53, 'ntv406594371259', 'Giao sai', 'Pending', '2024-12-08 15:16:58', '2024-12-08 15:16:58'),
(5, 44, 'ntv629294371259', 'Hàng không vừa', 'Pending', '2024-12-08 16:47:03', '2024-12-08 16:47:03'),
(6, 44, 'ntv629294371259', '', 'Pending', '2024-12-08 17:11:50', '2024-12-08 17:11:50');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `operation`
--

CREATE TABLE `operation` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `operation`
--

INSERT INTO `operation` (`id`, `order_id`, `user_id`, `timestamp`, `status_id`) VALUES
(1, 7, 1, '2024-10-19 09:50:16', 2),
(2, 7, 1, '2024-10-19 09:52:16', 3),
(3, 29, 1, '2024-10-19 09:52:53', 4),
(4, 29, 1, '2024-10-19 09:52:56', 3),
(5, 8, 1, '2024-10-19 09:53:41', 5),
(6, 29, 1, '2024-10-19 09:55:32', 5),
(7, 9, 47, '2024-10-19 09:58:19', 2),
(8, 10, 1, '2024-10-19 10:01:27', 1),
(9, 12, 1, '2024-10-19 10:03:48', 4),
(10, 12, 1, '2024-10-19 10:04:05', 3),
(11, 10, 47, '2024-10-19 10:08:05', 3),
(12, 13, 47, '2024-10-19 10:08:25', 4),
(13, 14, 1, '2024-10-19 10:20:49', 3),
(14, 22, 1, '2024-10-19 10:39:54', 3),
(15, 32, 47, '2024-10-19 10:56:43', 1),
(16, 33, 47, '2024-10-19 11:09:44', 1),
(17, 32, 1, '2024-10-20 02:29:37', 3),
(18, 34, 47, '2024-10-20 02:40:10', 1),
(19, 28, 1, '2024-10-20 02:44:48', 2),
(20, 34, 1, '2024-10-20 03:29:40', 2),
(21, 7, 1, '2024-10-24 04:22:54', 4),
(22, 34, 1, '2024-10-24 04:25:51', 3),
(23, 35, 47, '2024-10-24 04:29:29', 1),
(24, 35, 1, '2024-10-24 04:38:36', 1),
(25, 35, 47, '2024-10-24 04:40:12', 5),
(26, 35, 1, '2024-10-24 04:42:44', 1),
(27, 2, 1, '2024-10-24 04:42:57', 5),
(28, 35, 1, '2024-10-24 04:44:09', 2),
(29, 36, 47, '2024-10-27 00:06:32', 1),
(30, 37, 47, '2024-10-27 00:26:33', 1),
(31, 38, 47, '2024-10-27 00:37:17', 1),
(32, 39, 47, '2024-10-27 00:39:00', 1),
(33, 39, 1, '2024-10-27 01:17:32', 2),
(34, 39, 1, '2024-10-27 01:17:41', 3),
(35, 38, 47, '2024-10-27 07:18:21', 5),
(36, 39, 1, '2024-10-27 01:19:17', 4),
(37, 40, 47, '2024-10-27 01:50:53', 1),
(38, 40, 1, '2024-10-27 01:51:22', 2),
(39, 40, 47, '2024-10-27 07:51:35', 5),
(40, 41, 48, '2024-10-31 06:47:38', 1),
(41, 42, 48, '2024-11-01 09:33:02', 1),
(42, 43, 48, '2024-11-01 09:34:10', 1),
(43, 44, 48, '2024-11-01 09:36:53', 1),
(44, 45, 48, '2024-11-01 09:50:27', 1),
(45, 46, 48, '2024-11-01 09:57:09', 1),
(46, 47, 48, '2024-11-01 09:59:06', 1),
(47, 48, 48, '2024-11-01 10:00:11', 1),
(48, 49, 48, '2024-11-01 10:14:54', 1),
(49, 50, 48, '2024-11-01 10:18:08', 1),
(50, 51, 48, '2024-11-01 10:28:15', 1),
(51, 52, 48, '2024-11-02 08:17:58', 1),
(52, 52, 48, '2024-11-02 08:36:46', 2),
(53, 50, 48, '2024-11-03 04:21:22', 5),
(54, 52, 48, '2024-11-02 22:25:24', 2),
(55, 52, 48, '2024-11-02 22:25:48', 3),
(56, 51, 48, '2024-11-03 05:20:42', 5),
(57, 48, 48, '2024-11-03 05:45:44', 6),
(58, 53, 48, '2024-11-03 00:45:19', 1),
(59, 53, 1, '2024-11-07 05:57:23', 2),
(60, 53, 1, '2024-11-07 05:57:29', 3),
(61, 53, 1, '2024-11-07 05:57:36', 4),
(62, 46, 1, '2024-11-07 06:17:35', 2),
(63, 46, 1, '2024-11-07 06:17:42', 3),
(64, 46, 1, '2024-11-07 06:17:59', 4),
(65, 47, 1, '2024-11-07 06:18:26', 2),
(66, 47, 48, '2024-11-07 13:42:15', 6),
(67, 54, 48, '2024-11-07 07:47:58', 1),
(68, 54, 48, '2024-11-07 13:48:47', 5),
(69, 43, 48, '2024-11-08 09:39:24', 5),
(70, 55, 2, '2024-11-08 04:20:05', 1),
(71, 56, 48, '2024-11-15 08:23:53', 1),
(72, 57, 48, '2024-11-15 09:47:11', 1),
(73, 57, 48, '2024-11-15 15:47:32', 5),
(74, 58, 48, '2024-11-16 20:48:59', 1),
(75, 59, 48, '2024-11-16 20:49:41', 1),
(76, 59, 48, '2024-11-17 02:51:12', 5),
(77, 60, 48, '2024-11-16 20:51:31', 1),
(78, 61, 48, '2024-11-16 21:06:56', 1),
(79, 66, 48, '2024-11-17 03:30:21', 1),
(80, 86, 48, '2024-11-25 07:54:05', 1),
(81, 87, 48, '2024-11-25 07:55:49', 1),
(82, 88, 48, '2024-11-25 08:01:30', 1),
(83, 89, 48, '2024-11-25 08:11:33', 1),
(84, 90, 48, '2024-11-25 08:13:41', 1),
(85, 91, 48, '2024-11-25 08:22:24', 1),
(86, 92, 48, '2024-11-25 08:24:46', 1),
(87, 93, 50, '2024-12-05 12:36:39', 1),
(88, 94, 50, '2024-12-05 12:39:03', 1),
(89, 95, 51, '2024-12-05 21:52:41', 1),
(90, 96, 51, '2024-12-05 21:55:05', 1),
(91, 95, 51, '2024-12-06 03:56:21', 5),
(92, 53, 1, '2024-12-08 09:13:05', 1),
(93, 53, 1, '2024-12-08 09:16:29', 4),
(94, 53, 1, '2024-12-08 10:00:54', 4),
(95, 53, 1, '2024-12-08 10:02:43', 9),
(96, 44, 1, '2024-12-08 10:24:04', 2),
(97, 44, 1, '2024-12-08 10:24:20', 3),
(98, 44, 1, '2024-12-08 10:24:33', 4),
(99, 97, 48, '2024-12-08 10:27:06', 1),
(100, 97, 48, '2024-12-08 16:27:30', 5),
(101, 44, 0, '2024-12-08 17:17:52', 8),
(102, 92, 1, '2024-12-08 11:13:06', 2),
(103, 92, 1, '2024-12-08 11:13:23', 3),
(104, 92, 1, '2024-12-08 11:13:38', 4),
(105, 92, 48, '2024-12-08 17:15:21', 7),
(106, 98, 48, '2024-12-08 12:08:43', 1),
(107, 99, 48, '2024-12-08 12:12:27', 1),
(108, 100, 48, '2024-12-08 12:40:58', 1),
(109, 101, 48, '2024-12-08 12:42:11', 1),
(110, 102, 48, '2024-12-08 12:42:50', 1),
(111, 103, 48, '2024-12-08 12:46:19', 1),
(112, 104, 48, '2024-12-08 12:47:56', 1),
(113, 105, 48, '2024-12-08 12:59:20', 1),
(114, 106, 48, '2024-12-08 13:14:25', 1),
(115, 107, 48, '2024-12-08 13:15:35', 1),
(116, 108, 48, '2024-12-08 13:16:44', 1),
(117, 109, 48, '2024-12-08 13:18:47', 1),
(118, 110, 48, '2024-12-08 13:24:42', 1),
(119, 111, 48, '2024-12-08 13:41:25', 1),
(120, 112, 48, '2024-12-08 13:45:15', 1),
(121, 113, 48, '2024-12-08 13:47:13', 1),
(122, 114, 48, '2024-12-08 13:52:37', 1),
(123, 115, 48, '2024-12-08 13:55:55', 1),
(124, 116, 48, '2024-12-08 14:23:47', 1),
(125, 117, 48, '2024-12-08 14:24:50', 1),
(126, 118, 48, '2024-12-08 14:33:32', 1),
(127, 119, 48, '2024-12-08 14:34:32', 1),
(128, 120, 48, '2024-12-08 14:36:30', 1),
(129, 121, 48, '2024-12-08 14:40:34', 1),
(130, 122, 48, '2024-12-08 14:41:50', 1),
(131, 123, 51, '2024-12-08 17:26:38', 1),
(132, 96, 51, '2024-12-09 00:10:21', 6),
(133, 1, 1, '2024-12-08 18:51:00', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `tracking_no` varchar(191) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `phone` varchar(191) NOT NULL,
  `address` varchar(191) NOT NULL,
  `total_price` int(191) NOT NULL,
  `payment_mode` varchar(191) NOT NULL,
  `payment_id` int(11) DEFAULT NULL,
  `shipping` varchar(255) NOT NULL,
  `status` tinyint(11) NOT NULL,
  `comments` varchar(191) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `tracking_no`, `user_id`, `name`, `email`, `phone`, `address`, `total_price`, `payment_mode`, `payment_id`, `shipping`, `status`, `comments`, `created_at`) VALUES
(1, 'ntv834402283873', 1, 'Admin', 'admin@gmail.com', '0102283873', '111222', 500000, 'Thanh toán khi nhận hàng', 0, 'Loship', 1, NULL, '2024-04-14 10:23:50'),
(3, 'ntv595102283873', 1, 'nq Thuong', 'admin@gmail.com', '0102283873', '132', 1600000, 'Thanh toán khi nhận hàng', 0, 'Bee', 1, NULL, '2024-04-14 10:28:44'),
(4, 'ntv369502283873', 1, 'nq Thuong', 'qq@gmail.com', '0102283873', 'wq', 500000, 'Thanh toán khi nhận hàng', 0, 'Bee', 1, NULL, '2024-10-18 17:56:48'),
(5, 'ntv184956256236', 22, 'Nguyen Van A', 'nva@gmail.com', '0456256236', 'nva', 900000, 'Thanh toán khi nhận hàng', 0, 'Bee', 2, NULL, '2024-10-18 18:25:03'),
(7, 'ntv639275222123', 22, 'Nguyen Van A', 'nva@gmail.com', '0375222123', 'nva', 2990000, 'Thanh toán khi nhận hàng', 0, 'Loship', 4, NULL, '2024-10-24 09:22:54'),
(9, 'ntv352556256236', 22, 'Nguyen Van A', 'nva@gmail.com', '0456256236', 'daf', 620000, 'Thanh toán khi nhận hàng', 0, 'Bee', 2, NULL, '2024-10-19 14:58:19'),
(11, 'ntv628956256236', 22, 'Nguyen Van A', 'nva@gmail.com', '0456256236', '315', 1857000, 'Thanh toán khi nhận hàng', 0, 'Giao hàng tiết kiệm', 1, NULL, '2024-05-24 11:53:45'),
(21, 'ntv298994371259', 46, 'Nông Quốc Thương', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 500000, 'Thanh toán khi nhận hàng', 0, 'Loship', 1, NULL, '2024-10-18 17:59:13'),
(22, 'ntv124294371259', 46, 'Nông Quốc Thương', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 500000, 'Thanh toán khi nhận hàng', 0, 'Loship', 3, NULL, '2024-10-19 15:39:54'),
(28, 'ntv286894371259', 46, 'Thương Nông', 'qthuong1809@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 500000, 'Thanh toán khi nhận hàng', 0, 'Loship', 2, NULL, '2024-10-20 07:44:48'),
(29, 'ntv194394371259', 47, 'thuong', 'thuong1208@gmail.com', '0394371259', '21321', 500000, 'Thanh toán khi nhận hàng', 0, 'Bee', 5, NULL, '2024-10-19 14:55:32'),
(32, 'ntv594794371259', 47, 'ưq', 'thuong1208@gmail.com', '0394371259', 'a', 2800000, 'Thanh toán khi nhận hàng', 0, 'Loship', 3, NULL, '2024-10-20 07:29:37'),
(33, 'ntv662994371259', 47, 'Quoc Tung🍒', 'thuong1208@gmail.com', '0394371259', 'sad', 400000, 'Thanh toán khi nhận hàng', 0, 'Bee', 1, NULL, '2024-10-19 16:09:44'),
(34, 'ntv877294371259', 47, 'Nong Quoc T', 'thuong1208@gmail.com', '0394371259', 'eqw', 2990000, 'Thanh toán khi nhận hàng', 0, 'Loship', 3, NULL, '2024-10-24 09:25:51'),
(35, 'ntv894894371259', 47, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 500000, 'Thanh toán khi nhận hàng', 0, 'Bee', 2, NULL, '2024-10-24 09:44:09'),
(36, 'ntv633994371259', 47, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 400000, 'Thanh toán khi nhận hàng', 0, '20000', 1, NULL, '2024-10-27 06:06:32'),
(37, 'ntv887094371259', 47, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 400000, 'Thanh toán khi nhận hàng', 0, '30000', 1, NULL, '2024-10-27 06:26:33'),
(40, 'ntv250794371259', 47, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 900000, 'Thanh toán khi nhận hàng', 0, '30000', 5, NULL, '2024-10-27 07:51:35'),
(41, 'ntv383594371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 500000, 'Thanh toán khi nhận hàng', 0, '20000', 5, NULL, '2024-11-07 13:46:46'),
(43, 'ntv842894371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 1770000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 5, NULL, '2024-11-08 09:39:24'),
(44, 'ntv629294371259', 48, 'qq', 'qq@gmail.com', '0394371259', 'Số 12 Nguyễn Văn Bảo, Phường 4, Quận Gò Vấp, Thành phố Hồ Chí Minh', 1374000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 8, NULL, '2024-12-08 17:20:29'),
(45, 'ntv507494371259', 48, 'qq1', 'qq@gmail.com', '0394371259', 'Số 12 Nguyễn Văn Bảo, Phường 4, Quận Gò Vấp, Thành phố Hồ Chí Minh', 960000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 1, NULL, '2024-11-01 15:50:27'),
(46, 'ntv123494371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 580000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 0, NULL, '2024-12-08 15:44:40'),
(47, 'ntv494594371259', 48, 'QQQ', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 480000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 5, NULL, '2024-11-07 13:46:55'),
(48, 'ntv657894371259', 48, 'QQQ', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 1020000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 5, NULL, '2024-11-07 13:47:03'),
(51, 'ntv903194371259', 48, 'QQQ', 'QQ@gmail.com', '0394371259', 'Số 12 Nguyễn Văn Bảo, Phường 4, Quận Gò Vấp, Thành phố Hồ Chí Minh', 1020000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 5, NULL, '2024-11-03 05:20:42'),
(52, 'ntv907894371259', 48, 'tg', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 490000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 3, NULL, '2024-11-03 04:25:48'),
(53, 'ntv406594371259', 48, 'nqt', 'tg1208@gmail.com', '0394371259', 'Số 12 Nguyễn Văn Bảo, Phường 4, Quận Gò Vấp, Thành phố Hồ Chí Minh', 180000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 9, NULL, '2024-12-08 16:02:43'),
(54, 'ntv468494371259', 48, 'NG', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 4790000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 5, NULL, '2024-11-07 13:48:47'),
(55, 'ntv795394371259', 2, 'ngochuyen', 'kh1@gmail.com', '0394371259', 'Số 12 Nguyễn Văn Bảo, Phường 4, Quận Gò Vấp, Thành phố Hồ Chí Minh', 210000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 1, NULL, '2024-11-08 10:20:05'),
(56, 'ntv876994371259', 48, 'QQQ', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 300000, 'Thanh toán khi nhận hàng', 0, '20000', 1, NULL, '2024-11-15 14:23:53'),
(57, 'ntv509494371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 500000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 5, NULL, '2024-11-15 15:47:32'),
(58, 'ntv685394371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 500000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 1, NULL, '2024-11-17 02:48:59'),
(60, 'ntv991094371259', 48, 'qq1', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 800000, 'Thanh toán khi nhận hàng', 0, '20000', 1, NULL, '2024-11-17 02:51:31'),
(61, 'ntv736394371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 990000, 'Thanh toán khi nhận hàng', 0, '20000', 1, NULL, '2024-11-17 03:06:56'),
(92, 'ntv8563', 48, 'Thương Nông', 'tg1208@gmail.com', '', '', 560000, 'VNPay', 14697306, '', 7, NULL, '2024-12-08 17:20:08'),
(93, 'ntv6673', 50, 'NQ Thương', 'Tg1@gmail.com', '', '', 1000000, 'VNPay', 14723800, '', 1, NULL, '2024-12-05 18:36:39'),
(94, 'ntv431394371259', 50, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 800000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 1, NULL, '2024-12-05 18:39:03'),
(95, 'ntv169194371259', 51, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 600000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 5, NULL, '2024-12-06 03:56:21'),
(96, 'ntv2071', 51, 'NQ thuong', 'tg1809@gmail.com', '', '', 500000, 'VNPay', 14724342, '', 6, NULL, '2024-12-09 00:10:21'),
(97, 'ntv245994371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 2300000, 'Thanh toán khi nhận hàng', 0, '20000', 5, NULL, '2024-12-08 16:27:30'),
(98, 'ntv526694371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 2000000, '', 0, '25000', 1, NULL, '2024-12-08 18:08:43'),
(99, 'ntv603194371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 800000, 'Thanh toán khi nhận hàng', 0, '20000', 1, NULL, '2024-12-08 18:12:27'),
(100, 'ntv894194371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 900000, 'Thanh toán khi nhận hàng', 0, '30000', 1, NULL, '2024-12-08 18:40:58'),
(101, 'ntv368394371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 990000, 'Thanh toán khi nhận hàng', 0, '30000', 1, NULL, '2024-12-08 18:42:11'),
(102, 'ntv653794371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 990000, 'Thanh toán khi nhận hàng', 0, '30000', 1, NULL, '2024-12-08 18:42:50'),
(103, 'ntv6252', 48, 'Thương Nông ', 'tg1208@gmail.com', '', '', 580000, 'VNPay', 14730212, '', 1, NULL, '2024-12-08 18:46:19'),
(104, 'ntv227694371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 630000, 'Thanh toán khi nhận hàng', 0, '30000', 1, NULL, '2024-12-08 18:47:56'),
(105, 'ntv764694371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 350000, 'Thanh toán khi nhận hàng', 0, 'Chọn đơn vị vận chuyển', 1, NULL, '2024-12-08 18:59:20'),
(109, 'ntv6571', 48, 'Thương Nông ', 'tg1208@gmail.com', '', '', 510000, 'VNPay', 14730239, '', 1, NULL, '2024-12-08 19:18:47'),
(110, 'ntv6115', 48, 'Thương Nông ', 'tg1208@gmail.com', '', '', 445000, 'VNPay', 14730245, '', 1, NULL, '2024-12-08 19:24:42'),
(111, 'ntv731394371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 900000, 'Thanh toán khi nhận hàng', 0, '30000', 1, NULL, '2024-12-08 19:41:25'),
(112, 'ntv135394371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 300000, 'Thanh toán khi nhận hàng', 0, '20000', 1, NULL, '2024-12-08 19:45:15'),
(113, 'ntv936294371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 640000, 'Thanh toán khi nhận hàng', 0, '20000', 1, NULL, '2024-12-08 19:47:13'),
(114, 'ntv868094371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 490000, 'Thanh toán khi nhận hàng', 0, '20000', 1, NULL, '2024-12-08 19:52:37'),
(115, 'ntv187494371259', 48, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 420000, 'Thanh toán khi nhận hàng', 0, '30000', 1, NULL, '2024-12-08 19:55:55'),
(116, 'ntv9186', 48, 'Thương Nông ', 'tg1208@gmail.com', '', '', 590000, 'VNPay', 14730300, '', 1, NULL, '2024-12-08 20:23:47'),
(117, 'ntv5876', 48, 'Thương Nông ', 'tg1208@gmail.com', '', '', 590000, 'VNPay', 14730300, '', 1, NULL, '2024-12-08 20:24:50'),
(118, 'ntv5943', 48, 'Thương Nông ', 'tg1208@gmail.com', '', '', 230000, 'VNPay', 14730307, '', 1, NULL, '2024-12-08 20:33:32'),
(119, 'ntv8895', 48, 'Thương Nông ', 'tg1208@gmail.com', '', '', 230000, 'VNPay', 14730307, '', 1, NULL, '2024-12-08 20:34:32'),
(120, 'ntv1794', 48, 'Thương Nông ', 'tg1208@gmail.com', '', '', 800000, 'VNPay', 14730309, '', 1, NULL, '2024-12-08 20:36:30'),
(121, 'ntv9094', 48, 'Thương Nông ', 'tg1208@gmail.com', '', '', 800000, 'VNPay', 14730309, '', 1, NULL, '2024-12-08 20:40:34'),
(122, 'ntv4232', 48, 'Thương Nông ', 'tg1208@gmail.com', '', '', 510000, 'VNPay', 14730312, '', 1, NULL, '2024-12-08 20:41:50'),
(123, 'ntv124894371259', 51, 'Thương Nông', 'thuong12dtnt@gmail.com', '0394371259', 'Nguyen Van Bao\r\nP4', 630000, 'Thanh toán khi nhận hàng', 0, '30000', 1, NULL, '2024-12-08 23:26:38');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `prod_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `price` int(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `discount_code` varchar(50) DEFAULT NULL,
  `discount_amount` decimal(10,2) DEFAULT NULL,
  `discount_percentage` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `prod_id`, `qty`, `price`, `created_at`, `discount_code`, `discount_amount`, `discount_percentage`) VALUES
(45, 7, 38, 1, 2990000, '2024-05-24 11:44:59', NULL, NULL, 0.00),
(214, 32, 40, 1, 2800000, '2024-10-19 15:56:43', NULL, NULL, 0.00),
(216, 34, 38, 1, 2990000, '2024-10-20 07:40:10', NULL, NULL, 0.00),
(217, 35, 1, 1, 500000, '2024-10-24 09:29:29', NULL, NULL, 0.00),
(218, 36, 37, 1, 400000, '2024-10-27 06:06:32', NULL, NULL, 0.00),
(219, 37, 37, 1, 400000, '2024-10-27 06:26:33', NULL, NULL, 0.00),
(220, 40, 1, 1, 500000, '2024-10-27 07:50:53', NULL, NULL, 0.00),
(221, 40, 37, 1, 400000, '2024-10-27 07:50:53', NULL, NULL, 0.00),
(222, 41, 35, 1, 500000, '2024-10-31 12:47:38', NULL, NULL, 0.00),
(224, 43, 20, 1, 1050000, '2024-11-01 15:34:10', '', NULL, 0.00),
(225, 43, 35, 1, 500000, '2024-11-01 15:34:10', '', NULL, 0.00),
(226, 44, 38, 1, 640000, '2024-11-01 15:36:53', '', NULL, 0.00),
(227, 44, 3, 1, 990000, '2024-11-01 15:36:53', '', NULL, 0.00),
(228, 45, 40, 1, 700000, '2024-11-01 15:50:27', '', NULL, 0.00),
(229, 45, 34, 1, 900000, '2024-11-01 15:50:27', '', NULL, 0.00),
(230, 46, 17, 1, 40000, '2024-11-01 15:57:09', 'Tg101010', NULL, 40.00),
(231, 46, 34, 1, 900000, '2024-11-01 15:57:09', 'Tg101010', NULL, 40.00),
(232, 47, 33, 1, 800000, '2024-11-01 15:59:06', 'Tg101010', 320000.00, 40.00),
(233, 48, 34, 1, 900000, '2024-11-01 16:00:11', 'Tg101010', 680000.00, 40.00),
(234, 48, 33, 1, 800000, '2024-11-01 16:00:11', 'Tg101010', 680000.00, 40.00),
(239, 51, 34, 1, 900000, '2024-11-01 16:28:15', 'Tg101010', 360000.00, 40.00),
(240, 51, 33, 1, 800000, '2024-11-01 16:28:15', 'Tg101010', 320000.00, 40.00),
(241, 52, 40, 1, 700000, '2024-11-02 14:17:58', 'Tg111111', 210000.00, 30.00),
(242, 53, 36, 1, 300000, '2024-11-03 06:45:19', 'Tg101010', 120000.00, 40.00),
(243, 54, 10, 1, 1000000, '2024-11-07 13:47:58', '', 0.00, 0.00),
(244, 54, 2, 1, 2990000, '2024-11-07 13:47:58', '', 0.00, 0.00),
(245, 54, 33, 1, 800000, '2024-11-07 13:47:58', '', 0.00, 0.00),
(246, 55, 32, 1, 210000, '2024-11-08 10:20:05', '', 0.00, 0.00),
(247, 56, 35, 1, 500000, '2024-11-15 14:23:53', 'Tg101010', 200000.00, 40.00),
(248, 57, 1, 1, 500000, '2024-11-15 15:47:11', '', 0.00, 40.00),
(249, 58, 27, 1, 500000, '2024-11-17 02:48:59', '', 0.00, 0.00),
(250, 60, 33, 1, 800000, '2024-11-17 02:51:31', '', 0.00, 0.00),
(251, 61, 3, 1, 990000, '2024-11-17 03:06:56', '', 0.00, 0.00),
(252, 92, 4, 1, 560000, '2024-11-25 14:24:46', NULL, NULL, 0.00),
(253, 93, 10, 1, 1000000, '2024-12-05 18:36:39', NULL, NULL, 0.00),
(254, 94, 11, 1, 800000, '2024-12-05 18:39:03', NULL, NULL, 0.00),
(255, 95, 39, 1, 600000, '2024-12-06 03:52:41', NULL, NULL, 0.00),
(256, 96, 1, 1, 500000, '2024-12-06 03:55:05', NULL, NULL, 0.00),
(257, 97, 10, 1, 1000000, '2024-12-08 16:27:06', NULL, NULL, 0.00),
(258, 97, 1, 1, 500000, '2024-12-08 16:27:06', NULL, NULL, 0.00),
(259, 97, 33, 1, 800000, '2024-12-08 16:27:06', NULL, NULL, 0.00),
(260, 98, 10, 2, 1000000, '2024-12-08 18:08:43', NULL, NULL, 0.00),
(261, 99, 33, 1, 800000, '2024-12-08 18:12:27', NULL, NULL, 0.00),
(262, 100, 34, 1, 900000, '2024-12-08 18:40:58', NULL, NULL, 0.00),
(263, 101, 3, 1, 990000, '2024-12-08 18:42:11', NULL, NULL, 0.00),
(264, 102, 3, 1, 990000, '2024-12-08 18:42:50', NULL, NULL, 0.00),
(265, 103, 33, 1, 800000, '2024-12-08 18:46:19', NULL, NULL, 0.00),
(266, 104, 34, 1, 900000, '2024-12-08 18:47:56', NULL, NULL, 0.00),
(267, 105, 35, 1, 350000, '2024-12-08 18:59:20', 'Tg111111', 150000.00, 30.00),
(268, 109, 40, 1, 700000, '2024-12-08 19:18:47', NULL, NULL, 0.00),
(269, 110, 39, 1, 600000, '2024-12-08 19:24:42', NULL, NULL, 0.00),
(270, 111, 34, 1, 900000, '2024-12-08 19:41:25', 'Tg111111', 0.00, 0.00),
(271, 112, 36, 1, 300000, '2024-12-08 19:45:15', 'Tg111111', 0.00, 0.00),
(272, 113, 38, 1, 640000, '2024-12-08 19:47:13', 'Tg111111', 0.00, 0.00),
(273, 114, 40, 1, 490000, '2024-12-08 19:52:37', 'Tg111111', 210000.00, 30.00),
(274, 115, 39, 1, 420000, '2024-12-08 19:55:55', 'Tg111111', 180000.00, 30.00),
(275, 117, 33, 1, 800000, '2024-12-08 20:24:50', NULL, NULL, 0.00),
(276, 119, 36, 1, 300000, '2024-12-08 20:34:32', NULL, NULL, 0.00),
(277, 121, 33, 1, 800000, '2024-12-08 20:40:34', '', 0.00, 30.00),
(278, 122, 40, 1, 700000, '2024-12-08 20:41:50', 'Tg111111', 210000.00, 30.00),
(279, 123, 34, 1, 630000, '2024-12-08 23:26:38', '', 270000.00, 30.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `productName` varchar(255) NOT NULL,
  `catid` int(11) NOT NULL,
  `brandid` int(11) NOT NULL,
  `product_desc` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `product`
--

INSERT INTO `product` (`id`, `productName`, `catid`, `brandid`, `product_desc`, `image`, `quantity`, `price`, `created_at`) VALUES
(1, 'Giày thể thao nam Jogarbola JG-VN32', 1, 6, 'Giày chạy bộ Jogarbola JG-VN32 không chỉ là mẫu giày chạy lý tưởng trên mọi cung đường, mà còn là item thời trang năng động có thể kết hợp với mỗi set đồ, dù là thể thao, hiphop hay casual.', '1711790384.jpg', 70, '500000', '2024-11-15 15:47:11'),
(2, 'Giày Thể Thao MLB Chunky Liner Basic Cle 3ASXCLB3N-45RDS, 230', 1, 6, 'Đẹp', '1711790700.jpg', 43, '2990000', '2024-11-07 13:47:58'),
(3, 'Giày thể thao Nike Jordan', 1, 1, 'Sản phẩm mới được giới trẻ ưa chuộng', '1711791057.jpg', 85, '990000', '2024-11-17 03:06:56'),
(4, 'GIÀY THỂ THAO NAM GEMI – GIÀY SNEAKER MÀU ĐEN – XÁM, ĐẾ ÊM, FORM DÁNG HÀN QUỐC – G5296', 1, 2, 'Với thiết kế đa phong cách và tiện dụng', '1711792446.jpg', 180, '560000', '2024-10-25 15:49:33'),
(5, 'Giày thể thao 9809', 1, 6, 'Đẹp', '1716468704.jpeg', 87, '395000', '2024-10-25 15:49:33'),
(6, 'Giày Thể Thao Nam TM-SN53', 1, 6, 'Giày thể thao nam là một món đồ phụ kiện không thể thiếu trong tủ giày của bất kỳ người đàn ông năng động nào. Mẫu giày thể thao nam TM-SN53 của Timan là một siêu phẩm mới trong thế giới giày nam, không chỉ mang lại sự thoải mái cho bàn chân trong quá trì', '1716468873.jpg', 50, '380000', '2024-10-25 15:49:33'),
(7, 'Giày Thể Thao Nam MWC NATT- 5704 Giày Thể Thao Nam Cao Cấp, Sneaker Nam Cổ Thấp Năng Động Cá Tính', 1, 6, 'Giày Thể Thao Nam MWC NATT- 5704\r\nGiày được thiết kế dáng buộc dây năng động,mặt giày vải dệt dày dặn ,viền ép nhiệt phong cách hiện đại,màu sắc khỏe khoắn.\r\nĐặc biệt sản phẩm sử dụng chất liệu cao cấp có độ bền tối ưu giúp bạn thoải mái trong mọi hoàn cả', '1716476658.jpg', 96, '260000', '2024-10-25 15:49:33'),
(9, 'Giày lười nam công sở trẻ trung M201', 2, 6, 'Mũi giày thiết kế nhọn, ôm chân phù hợp với mọi lứa tuổi.', '1729860922.jpg', 50, '900000', '2024-10-25 15:49:33'),
(10, 'Giày nam công sở trẻ trung M209', 2, 4, 'Mẫu giày lười nam đẹp M209 ra đời đáp ứng yêu cầu của các chàng trai hiện đại về một mẫu giày trẻ trung, năng động, thẩm mỹ và thiết kế ấn tượng. Với điểm nổi bật ở thiết kế ấn tượng, biến tấu phần dây xoắn phía trên một cách tinh tế, lịch lãm.', '1729860981.jpg', 59, '1000000', '2024-11-07 13:47:58'),
(11, 'GIÀY DA NAM CÔNG SỞ, BUỘC DÂY BB', 2, 6, 'Sang trọng', '1729861055.jpg', 90, '800000', '2024-10-25 15:49:33'),
(12, 'CX06-GIÀY DA CÔNG SỞ', 2, 3, 'Mẫu giày lười kiểu dáng công sở làm từ chất liệu da bò cao cấp có độ bền đẹp tự nhiên.', '1729861167.jpg', 50, '1450000', '2024-10-25 15:49:33'),
(13, 'Giày lười nam công sở BL-01-D', 2, 18, 'Màu sắc: Màu đen\r\nChất liệu: Da bò\r\nKiểu dáng: Giày lười\r\nĐế: Cao su nguyên khối', '1729861290.jpg', 50, '700000', '2024-10-25 15:49:33'),
(14, 'Giày công sở nữ bệt màu đen SubestSu', 2, 16, 'Giày công sở nữ', '1729861365.jpg', 60, '500000', '2024-10-25 15:49:33'),
(15, 'Giày lười da nam công sở Satchi', 2, 16, 'Phiên bản mới giày lười da nam công sở Satchi. Đơn giản và lịch sự, lớp đầu tiên bằng da bò cao cấp, lót da heo toàn bộ, khâu tay, đơn giản và dễ dàng mang vào và cởi ra khỏi bàn chân.', '1729861486.jpg', 50, '400000', '2024-10-25 15:49:33'),
(16, 'Giày Tây nam da bò', 2, 6, 'Kiểu dáng: giày xỏ, giày lười công sở\r\nMàu sắc: màu nâu.', '1729861546.jpg', 50, '600000', '2024-10-25 15:49:33'),
(17, 'Boot nữ cổ lửng da lộn phong cách Âu Mỹ sành điệu GBN165', 3, 3, 'Thiết kế với cổ cao lạ mắt, mũi nhọn và gót vuông xéo THỜI THƯỢNG là sự lựa chọn của nhiều ngôi sao hàng đầu.', '1729861621.jpg', 49, '40000', '2024-11-01 15:57:09'),
(18, 'Giày Boots Nữ BU1182', 3, 5, 'Sản phẩm mới', '1729861664.jpg', 79, '650000', '2024-11-01 16:14:54'),
(19, 'Giày boot nữ cổ cao', 3, 6, 'Hàng mới', '1729861714.jpg', 65, '560000', '2024-10-25 15:49:33'),
(20, 'Giày Boots Nữ Mũi Tròn CHRISTINA-Q BOT118D', 3, 6, 'Mẫu giày boot CHRISTINA-Q BOT118 thiết kế phù hợp với nhiều bản phối, đôi bốt thanh lịch, thông minh này có thể được kết hợp dễ dàng với quần jean và váy. Chế tác từ da bò cao cấp, chống thấm nước, xử lý theo công nghệ hiện đại ưu việt, thân thiện với môi', '1729861890.jpg', 19, '1050000', '2024-11-01 15:34:10'),
(21, 'Boots nữ da cao cấp VicLuxy BL20001', 3, 6, 'Boot cao cấp', '1729861978.jpg', 40, '990000', '2024-10-25 15:49:33'),
(22, 'Boot nữ PABNO PN652', 3, 5, 'Boot nữ', '1729862066.jpg', 70, '500000', '2024-10-25 15:49:33'),
(23, 'Giày Boot Thấp 3cm Cổ Ngắn Da Bò Thật P293', 3, 14, 'Giày Boot Thấp  Cổ Ngắn Da Bò Thật', '1729862120.jpg', 50, '790000', '2024-10-25 15:49:33'),
(24, 'Giày Boots Nữ Pierre Cardin - PCWFWSG 211', 3, 16, 'Giày Boots Nữ ', '1729862184.jpg', 40, '800000', '2024-10-25 15:49:33'),
(25, 'GIÀY THỂ THAO BÉ TRAI BÉ GÁI ÊM NHẸ KHÁNG KHUẨN PHONG CÁCH HÀN QUỐC', 4, 6, 'Giày thể thao bé trai bé gái êm nhẹ kháng khuẩn phong cách Hàn Quốc', '1729862266.jpg', 50, '350000', '2024-10-25 15:49:33'),
(26, 'Giày Trẻ Em Adidas Chính Hãng', 4, 2, 'Giày thể thao thoải mái', '1729862299.jpg', 50, '400000', '2024-10-25 15:49:33'),
(27, 'Giày Trẻ Em Skechers', 4, 5, 'Giày skeckers cho trẻ em', '1729862401.jpg', 29, '500000', '2024-11-17 02:48:59'),
(28, 'Giày Quảng Châu cho trẻ em', 4, 6, 'Giày cho trẻ em', '1729862466.jpg', 70, '200000', '2024-10-25 15:49:33'),
(29, 'GIÀY LƯỜI BÉ TRAI, BÉ GÁI', 4, 6, 'Mẫu giày lười thể thao cho bé trai, bé gái này có phần thân giày làm bằng chất liệu vải canvas là loại vải bền bỉ và độ bền cao được làm từ sợi bông hoặc sợi lanh, phần đế giày làm bằng cao su chống trơn trượt, êm chân và độ bền cao.', '1729862524.jpg', 50, '250000', '2024-10-25 15:49:33'),
(30, 'GIÀY TRẺ EM MLB MICKEY MOUSE MÀU TRẮNG', 4, 6, 'Mã sản phẩm: CHA009\r\nSize: 27-36\r\nMàu sắc:Trắng\r\nHàng order: 8-10 ngày\r\nFull box (Cả hộp)', '1729862615.jpg', 50, '480000', '2024-10-25 15:49:33'),
(31, 'Giày Trẻ Em Phối Lưới Đế Cao', 4, 6, '- Kiểu dáng: Giày thể thao em bé\r\n- Chất liệu: Da tổng hợp kết hợp lưới\r\n- Độ cao: 1 cm\r\n- Màu sắc: Xám, Hồng\r\n- Kích cỡ: 32-33-34-35-36-37\r\n- Xuất xứ:China', '1729862689.jpg', 50, '400000', '2024-10-25 15:49:33'),
(32, 'Giày thể thao bé gái từ 3-11 thời trang Hàn Quốc', 4, 6, 'Màu: Tím hồng\r\nChất liệu: da PU kết hợp lưới \r\nĐế cao su nhẹ êm', '1729868351.jpg', 49, '210000', '2024-11-08 10:20:05'),
(33, 'Giày buộc dây thời trang phong cách thể thao', 5, 2, 'Phong cách trẻ trung năng động', '1729868424.jpg', 44, '800000', '2024-11-17 02:51:31'),
(34, 'Giày thể thao nữ độn đế 5cm', 5, 1, 'Độn đế giúp tăng 5cm chiều cao', '1729868494.jpg', 44, '900000', '2024-11-01 16:28:15'),
(35, 'Giày nữ MXO độn đế 5cm', 5, 6, 'Full trắng chất liệu da siêu đẹp phong cách thời trang hot trend', '1729868604.jpg', 47, '500000', '2024-11-15 14:23:53'),
(36, 'Giày Thời Trang Nam Cao Cấp Luxury Fashion', 5, 6, 'Giày khâu đế chắc chắn, đường nét tinh xảo\r\n Kiểu dáng hot trend của năm nay và còn kéo dài trong những năm tiếp theo. Đế giày được thiết kế chịu ma sát tốt, tăng chiều cao, nhẹ, êm, cân bằng.', '1729868695.jpg', 89, '300000', '2024-11-03 06:45:19'),
(38, 'Giày nữ, giày thể thao sneaker nữ màu trắng', 5, 1, 'Giày Nữ, Giày Thể Thao Sneaker Nữ Màu Trắng G91 Da Cao Cấp Đẹp Thời Trang Hàn Quốc Giá Rẻ - Chất liệu : Da - Đế : Cao su nguyên chất', '1729868956.jpg', 69, '640000', '2024-11-01 15:36:53'),
(39, 'Giày Nữ Thời Trang', 5, 5, 'Lựa chọn chất liệu: Da\r\nGiày sneaker Cổ thấp', '1729869110.jpeg', 80, '600000', '2024-10-25 15:49:33'),
(40, 'Giày Thể Thao Nam, Giày Sneaker Nam Kiểu Dáng Thời Trang Hot Trend', 5, 18, 'Màu sắc: Trắng, Màu be\r\nChất liệu: Da PU cao cấp,\r\nĐế cao su dẻo dai, độ bền cao, được sản xuất theo công nghệ mới.\r\nThiết kế dây buộc, tối giản chi tiết.\r\nĐế chống trượt', '1729869218.jpg', 87, '700000', '2024-11-02 14:17:58');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `returns`
--

CREATE TABLE `returns` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `tracking_no` varchar(255) NOT NULL,
  `reason` text NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `returns`
--

INSERT INTO `returns` (`id`, `order_id`, `tracking_no`, `reason`, `status`, `created_at`, `updated_at`) VALUES
(1, 46, 'ntv123494371259', 'hàng sai chất lượng', 'Pending', '2024-12-08 15:26:17', '2024-12-08 15:26:17'),
(2, 92, 'ntv8563', 'Không muốn mua nữa', 'Pending', '2024-12-08 17:15:21', '2024-12-08 17:15:21');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `shipping_unit`
--

CREATE TABLE `shipping_unit` (
  `id` int(11) NOT NULL,
  `name_ship` varchar(255) NOT NULL,
  `price` int(20) NOT NULL,
  `status` int(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `shipping_unit`
--

INSERT INTO `shipping_unit` (`id`, `name_ship`, `price`, `status`) VALUES
(2, 'Giao hàng tiết kiệm', 20000, 0),
(4, 'Loship', 30000, 0),
(5, 'Bee', 25000, 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `status`
--

CREATE TABLE `status` (
  `id` int(11) NOT NULL,
  `name_status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `status`
--

INSERT INTO `status` (`id`, `name_status`) VALUES
(1, 'Đã đặt hàng'),
(2, 'Đã xác nhận'),
(3, 'Đang giao hàng'),
(4, 'Đã nhận hàng'),
(5, 'Hủy đơn hàng'),
(6, 'Chờ xác nhận hủy'),
(7, 'Chờ xác nhận đổi hàng'),
(8, 'Chờ xác nhận trả hàng'),
(9, 'Chấp nhận đổi hàng'),
(10, 'Chấp nhận trả hàng');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` int(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `type` int(11) NOT NULL,
  `token` varchar(20) DEFAULT 'Có',
  `status` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id_user`, `name`, `email`, `phone`, `password`, `created_at`, `type`, `token`, `status`) VALUES
(1, 'Admin', 'admin@gmail.com', '0375222123', 751, '2023-11-09 23:53:02', 1, '9486cd46ae6cd4828b5d', 0),
(2, 'ngochuyen', 'kh1@gmail.com', '0939643264', 751, '2024-02-24 20:52:46', 2, NULL, 0),
(3, 'huyenne', 'ngochuyen@gmail.com', '0123456789', 751, '2024-02-24 21:00:53', 2, NULL, 0),
(4, 'Nông Quốc Thương', 'thuong12dtnt@gmail.com', '0123456789', 0, '2024-03-12 00:21:41', 2, '2adf2ab2d105c6500e57', 0),
(21, 'QQQ', '123@gmail.com', '0111111202', 7, '2024-04-14 11:12:22', 0, 'Có', 0),
(22, 'Nguyen Van A', 'nva@gmail.com', '0394562532', 0, '2024-05-24 11:23:26', 0, '97afd23c02b25a530f49', 1),
(23, 'Nguyen van B', 'nvb@gmail.com', '0365254125', 0, '2024-05-24 11:24:09', 0, 'Có', 0),
(24, 'Nguyen Van C', 'nvc@gmail.com', '0396524522', 0, '2024-05-24 11:24:54', 0, 'Có', 0),
(25, 'Nguyen Van D', 'nvd@gmail.com', '0374256256', 0, '2024-05-24 11:25:32', 0, 'Có', 0),
(26, 'Nguyen Van E', 'nve@gmail.com', '0362566566', 0, '2024-05-24 11:26:13', 0, 'Có', 0),
(27, 'Nguyen Van F', 'nvf@gmail.com', '0366598589', 0, '2024-05-24 11:26:54', 0, 'Có', 0),
(28, 'Nguyen Van G', 'nvg@gmail.com', '0365456456', 0, '2024-05-24 11:27:37', 0, 'Có', 0),
(29, 'Nguyen Van H', 'nvh@gmail.com', '0356212221', 0, '2024-05-24 11:28:14', 0, 'Có', 0),
(30, 'Nguyen Van J', 'nvj@gmail.com', '0809336335', 0, '2024-05-24 11:29:08', 0, 'Có', 0),
(31, 'Nguyen Van K', 'nvk@gmail.com', '0223654654', 0, '2024-05-24 11:29:41', 0, 'Có', 0),
(32, 'Nguyen Van Q', 'nvq@gmail.com', '0322251472', 0, '2024-05-24 11:30:20', 0, 'Có', 0),
(33, 'Nguyen Van W', 'nvw@gmail.com', '0456256236', 0, '2024-05-24 11:31:00', 0, 'Có', 0),
(34, 'Nguyen Van R', 'nvr@gmail.com', '0475655556', 0, '2024-05-24 11:31:32', 0, 'Có', 0),
(35, 'Nguyen Van T', 'nvt@gmail.com', '0782562666', 0, '2024-05-24 11:32:05', 0, 'Có', 0),
(36, 'Nguyen Van Y', 'nvy@gmail.com', '0456785785', 0, '2024-05-24 11:32:55', 0, 'Có', 0),
(37, 'Nguyen Van U', 'nvu@gmail.com', '0895454251', 0, '2024-05-24 11:33:42', 0, 'Có', 0),
(38, 'Nguyen Van I', 'nvi@gmail.com', '0564236214', 0, '2024-05-24 11:34:12', 0, 'Có', 0),
(39, 'Nguyen Van P', 'nvp@gmail.com', '0569841251', 0, '2024-05-24 11:34:44', 0, 'Có', 0),
(40, 'Nguyen Van S', 'nvs@gmail.com', '0742564522', 0, '2024-05-24 11:35:46', 0, 'Có', 0),
(42, 'Nguyen Van X', 'nvx@gmail.com', '0452367892', 0, '2024-05-24 11:36:53', 0, 'Có', 0),
(43, 'Nguyen Van V', 'nvv@gmail.com', '0478562562', 0, '2024-05-24 11:37:21', 0, 'Có', 0),
(44, 'Nguyen Van N', 'nvn@gmail.com', '0986352262', 0, '2024-05-24 11:38:03', 0, 'Có', 0),
(45, 'Nguyen Van M', 'nvm@gmail.com', '0365452562', 0, '2024-05-24 11:38:45', 0, 'Có', 0),
(46, 'nq Thuong', 'qthuong1809@gmail.com', '0394371259', 3000000, '2024-10-18 17:28:30', 2, 'Có', 0),
(47, 'thuong', 'thuong1208@gmail.com', '0394371259', 8, '2024-10-19 14:19:23', 0, 'Có', 0),
(48, 'Thương Nông  ', 'tg1208@gmail.com', '0394371258', 3, '2024-10-30 14:57:12', 0, '4edad619808a2b110806', 0),
(49, 'qq1@gmail.com', 'qq1@gmail.com', '0356456659', 8, '2024-11-08 09:48:42', 0, 'Có', 0),
(50, 'NQ Thương ', 'Tg1@gmail.com', '0394371259', 8, '2024-12-05 15:56:59', 0, 'Có', 0),
(51, 'NQ thuong', 'tg1809@gmail.com', '0394371259', 8, '2024-12-06 03:48:50', 0, 'Có', 0),
(52, 'Nông Quốc Thương', 'quocthuong1809@gmail.com', '0394371259', 0, '2024-12-08 22:07:08', 0, 'Có', 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `voucher`
--

CREATE TABLE `voucher` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `discount_percentage` decimal(5,2) DEFAULT NULL,
  `discount_amount` decimal(10,2) DEFAULT NULL,
  `max_discount` decimal(10,2) DEFAULT NULL,
  `min_order_value` decimal(10,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `usage_limit` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `voucher`
--

INSERT INTO `voucher` (`id`, `code`, `discount_percentage`, `discount_amount`, `max_discount`, `min_order_value`, `start_date`, `end_date`, `category_id`, `usage_limit`, `created_at`, `updated_at`) VALUES
(1, 'GUXE3F', 30.00, 0.00, 300000.00, 500000.00, '2024-10-15', '2024-10-30', 1, 1, '2024-10-25 11:57:32', '2024-10-25 11:57:32'),
(2, 'Tg101010', 40.00, 0.00, 0.00, 0.00, '2024-10-25', '2024-11-28', 5, 3, '2024-10-26 14:43:20', '2024-11-15 14:23:33'),
(4, 'Tg123456', 0.00, 0.00, 0.00, 0.00, '2024-12-12', '2024-12-31', 4, 1, '2024-12-09 01:07:18', '2024-12-09 01:07:18'),
(8, 'Tg111111', 30.00, 0.00, 300000.00, 500000.00, '2024-10-30', '2024-12-25', 5, 16, '2024-12-09 16:18:32', '2024-12-09 16:18:32');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `prod_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `wishlist`
--

INSERT INTO `wishlist` (`id`, `prod_id`, `user_id`, `create_at`) VALUES
(1, 2, 12, '2024-11-14 03:01:21'),
(2, 6, 4, '2024-03-30 03:21:21'),
(3, 21, 4, '2024-03-30 05:43:09'),
(0, 37, 4, '2024-03-30 12:49:52'),
(0, 37, 1, '2024-05-18 16:17:00'),
(0, 67, 22, '2024-05-24 11:42:58'),
(0, 38, 22, '2024-05-24 11:43:50'),
(0, 56, 22, '2024-05-24 11:51:11'),
(0, 53, 22, '2024-05-24 11:52:35'),
(0, 55, 22, '2024-05-24 11:52:39'),
(0, 84, 22, '2024-05-24 11:52:43'),
(0, 87, 22, '2024-05-24 11:52:46'),
(0, 90, 22, '2024-05-24 11:52:50'),
(0, 92, 22, '2024-05-24 11:52:54'),
(0, 41, 22, '2024-05-24 12:07:38'),
(0, 50, 22, '2024-05-24 12:08:10'),
(0, 109, 22, '2024-05-24 12:47:00'),
(0, 113, 22, '2024-05-24 12:47:04'),
(0, 118, 22, '2024-05-24 12:47:07'),
(0, 120, 22, '2024-05-24 12:47:11'),
(0, 108, 22, '2024-05-24 12:47:18'),
(0, 107, 22, '2024-05-24 12:47:22'),
(0, 102, 22, '2024-05-24 12:47:25'),
(0, 103, 22, '2024-05-24 12:47:28'),
(0, 58, 22, '2024-05-24 12:47:31'),
(0, 135, 22, '2024-05-24 12:47:46'),
(0, 138, 22, '2024-05-24 12:47:50'),
(0, 148, 22, '2024-05-24 12:47:55'),
(0, 151, 22, '2024-05-24 12:47:58'),
(0, 98, 32, '2024-05-24 12:56:44'),
(0, 101, 32, '2024-05-24 12:56:48'),
(0, 99, 32, '2024-05-24 12:57:20'),
(0, 95, 32, '2024-05-24 12:57:28'),
(0, 87, 32, '2024-05-24 12:57:34'),
(0, 55, 32, '2024-05-24 12:57:44'),
(0, 136, 32, '2024-05-24 12:57:52'),
(0, 48, 32, '2024-05-24 12:57:59'),
(0, 137, 32, '2024-05-24 12:58:05'),
(0, 140, 32, '2024-05-24 12:58:11'),
(0, 138, 32, '2024-05-24 12:58:16'),
(0, 142, 32, '2024-05-24 12:58:21'),
(0, 72, 32, '2024-05-24 12:58:31'),
(0, 71, 32, '2024-05-24 12:58:36'),
(0, 70, 32, '2024-05-24 12:58:42'),
(0, 77, 32, '2024-05-24 12:58:47'),
(0, 78, 32, '2024-05-24 12:58:53'),
(0, 82, 32, '2024-05-24 12:58:58'),
(0, 61, 33, '2024-05-24 13:00:47'),
(0, 47, 33, '2024-05-24 13:00:53'),
(0, 122, 33, '2024-05-24 13:00:57'),
(0, 125, 33, '2024-05-24 13:01:02'),
(0, 131, 33, '2024-05-24 13:01:07'),
(0, 134, 33, '2024-05-24 13:01:14'),
(0, 121, 33, '2024-05-24 13:01:24'),
(0, 1, 33, '2024-05-24 13:01:36'),
(0, 41, 33, '2024-05-24 13:01:42'),
(0, 124, 33, '2024-05-24 13:01:48'),
(0, 129, 33, '2024-05-24 13:02:03'),
(0, 64, 33, '2024-05-24 13:02:51'),
(0, 73, 33, '2024-05-24 13:02:58'),
(0, 78, 33, '2024-05-24 13:03:04'),
(0, 82, 33, '2024-05-24 13:03:09'),
(0, 70, 33, '2024-05-24 13:03:14'),
(0, 67, 33, '2024-05-24 13:03:18'),
(0, 46, 33, '2024-05-24 13:03:22'),
(0, 107, 33, '2024-05-24 13:03:43'),
(0, 109, 33, '2024-05-24 13:03:48'),
(0, 116, 33, '2024-05-24 13:03:53'),
(0, 120, 33, '2024-05-24 13:03:58'),
(0, 58, 33, '2024-05-24 13:04:04'),
(0, 102, 33, '2024-05-24 13:04:09'),
(0, 105, 33, '2024-05-24 13:04:20'),
(0, 83, 26, '2024-05-24 13:08:20'),
(0, 84, 26, '2024-05-24 13:08:39'),
(0, 55, 26, '2024-05-24 13:08:44'),
(0, 53, 26, '2024-05-24 13:08:49'),
(0, 150, 26, '2024-05-24 13:09:35'),
(0, 147, 26, '2024-05-24 13:09:49'),
(0, 146, 26, '2024-05-24 13:10:18'),
(0, 52, 26, '2024-05-24 13:10:26'),
(0, 48, 26, '2024-05-24 13:10:33'),
(0, 50, 26, '2024-05-24 13:10:44'),
(0, 76, 26, '2024-05-24 13:11:09'),
(0, 74, 26, '2024-05-24 13:11:17'),
(0, 78, 26, '2024-05-24 13:11:22'),
(0, 81, 26, '2024-05-24 13:11:27'),
(0, 70, 26, '2024-05-24 13:11:32'),
(0, 66, 26, '2024-05-24 13:11:39'),
(0, 46, 26, '2024-05-24 13:11:45'),
(0, 104, 34, '2024-05-24 13:13:18'),
(0, 105, 34, '2024-05-24 13:13:24'),
(0, 115, 34, '2024-05-24 13:13:59'),
(0, 117, 34, '2024-05-24 13:14:10'),
(0, 114, 34, '2024-05-24 13:14:38'),
(0, 68, 34, '2024-05-24 13:14:56'),
(0, 46, 34, '2024-05-24 13:15:00'),
(0, 70, 34, '2024-05-24 13:15:04'),
(0, 72, 34, '2024-05-24 13:15:09'),
(0, 81, 34, '2024-05-24 13:15:14'),
(0, 82, 34, '2024-05-24 13:15:19'),
(0, 126, 34, '2024-05-24 13:15:36'),
(0, 129, 34, '2024-05-24 13:15:41'),
(0, 125, 34, '2024-05-24 13:15:45'),
(0, 135, 35, '2024-05-24 13:19:08'),
(0, 140, 35, '2024-05-24 13:19:16'),
(0, 143, 35, '2024-05-24 13:19:35'),
(0, 141, 35, '2024-05-24 13:19:40'),
(0, 137, 35, '2024-05-24 13:19:45'),
(0, 51, 35, '2024-05-24 13:19:51'),
(0, 148, 35, '2024-05-24 13:19:57'),
(0, 152, 35, '2024-05-24 13:20:04'),
(0, 49, 35, '2024-05-24 13:20:10'),
(0, 125, 35, '2024-05-24 13:20:34'),
(0, 121, 35, '2024-05-24 13:20:40'),
(0, 60, 35, '2024-05-24 13:20:46'),
(0, 47, 35, '2024-05-24 13:20:51'),
(0, 127, 35, '2024-05-24 13:21:02'),
(0, 132, 35, '2024-05-24 13:21:07'),
(0, 134, 35, '2024-05-24 13:21:12'),
(0, 86, 35, '2024-05-24 13:21:30'),
(0, 92, 35, '2024-05-24 13:21:35'),
(0, 87, 35, '2024-05-24 13:21:39'),
(0, 95, 35, '2024-05-24 13:21:43'),
(0, 98, 35, '2024-05-24 13:21:50'),
(0, 84, 35, '2024-05-24 13:21:56'),
(0, 83, 35, '2024-05-24 13:22:00'),
(0, 55, 35, '2024-05-24 13:22:21'),
(0, 85, 35, '2024-05-24 13:22:26'),
(0, 1, 46, '2024-10-18 18:03:28'),
(0, 48, 47, '2024-10-19 14:23:32'),
(0, 10, 48, '2024-11-25 15:21:43'),
(0, 3, 48, '2024-11-25 15:21:48'),
(1, 2, 12, '2024-11-14 03:01:21'),
(2, 6, 4, '2024-03-30 03:21:21'),
(3, 21, 4, '2024-03-30 05:43:09'),
(0, 37, 4, '2024-03-30 12:49:52'),
(0, 37, 1, '2024-05-18 16:17:00'),
(0, 67, 22, '2024-05-24 11:42:58'),
(0, 38, 22, '2024-05-24 11:43:50'),
(0, 56, 22, '2024-05-24 11:51:11'),
(0, 53, 22, '2024-05-24 11:52:35'),
(0, 55, 22, '2024-05-24 11:52:39'),
(0, 84, 22, '2024-05-24 11:52:43'),
(0, 87, 22, '2024-05-24 11:52:46'),
(0, 90, 22, '2024-05-24 11:52:50'),
(0, 92, 22, '2024-05-24 11:52:54'),
(0, 41, 22, '2024-05-24 12:07:38'),
(0, 50, 22, '2024-05-24 12:08:10'),
(0, 109, 22, '2024-05-24 12:47:00'),
(0, 113, 22, '2024-05-24 12:47:04'),
(0, 118, 22, '2024-05-24 12:47:07'),
(0, 120, 22, '2024-05-24 12:47:11'),
(0, 108, 22, '2024-05-24 12:47:18'),
(0, 107, 22, '2024-05-24 12:47:22'),
(0, 102, 22, '2024-05-24 12:47:25'),
(0, 103, 22, '2024-05-24 12:47:28'),
(0, 58, 22, '2024-05-24 12:47:31'),
(0, 135, 22, '2024-05-24 12:47:46'),
(0, 138, 22, '2024-05-24 12:47:50'),
(0, 148, 22, '2024-05-24 12:47:55'),
(0, 151, 22, '2024-05-24 12:47:58'),
(0, 98, 32, '2024-05-24 12:56:44'),
(0, 101, 32, '2024-05-24 12:56:48'),
(0, 99, 32, '2024-05-24 12:57:20'),
(0, 95, 32, '2024-05-24 12:57:28'),
(0, 87, 32, '2024-05-24 12:57:34'),
(0, 55, 32, '2024-05-24 12:57:44'),
(0, 136, 32, '2024-05-24 12:57:52'),
(0, 48, 32, '2024-05-24 12:57:59'),
(0, 137, 32, '2024-05-24 12:58:05'),
(0, 140, 32, '2024-05-24 12:58:11'),
(0, 138, 32, '2024-05-24 12:58:16'),
(0, 142, 32, '2024-05-24 12:58:21'),
(0, 72, 32, '2024-05-24 12:58:31'),
(0, 71, 32, '2024-05-24 12:58:36'),
(0, 70, 32, '2024-05-24 12:58:42'),
(0, 77, 32, '2024-05-24 12:58:47'),
(0, 78, 32, '2024-05-24 12:58:53'),
(0, 82, 32, '2024-05-24 12:58:58'),
(0, 61, 33, '2024-05-24 13:00:47'),
(0, 47, 33, '2024-05-24 13:00:53'),
(0, 122, 33, '2024-05-24 13:00:57'),
(0, 125, 33, '2024-05-24 13:01:02'),
(0, 131, 33, '2024-05-24 13:01:07'),
(0, 134, 33, '2024-05-24 13:01:14'),
(0, 121, 33, '2024-05-24 13:01:24'),
(0, 1, 33, '2024-05-24 13:01:36'),
(0, 41, 33, '2024-05-24 13:01:42'),
(0, 124, 33, '2024-05-24 13:01:48'),
(0, 129, 33, '2024-05-24 13:02:03'),
(0, 64, 33, '2024-05-24 13:02:51'),
(0, 73, 33, '2024-05-24 13:02:58'),
(0, 78, 33, '2024-05-24 13:03:04'),
(0, 82, 33, '2024-05-24 13:03:09'),
(0, 70, 33, '2024-05-24 13:03:14'),
(0, 67, 33, '2024-05-24 13:03:18'),
(0, 46, 33, '2024-05-24 13:03:22'),
(0, 107, 33, '2024-05-24 13:03:43'),
(0, 109, 33, '2024-05-24 13:03:48'),
(0, 116, 33, '2024-05-24 13:03:53'),
(0, 120, 33, '2024-05-24 13:03:58'),
(0, 58, 33, '2024-05-24 13:04:04'),
(0, 102, 33, '2024-05-24 13:04:09'),
(0, 105, 33, '2024-05-24 13:04:20'),
(0, 83, 26, '2024-05-24 13:08:20'),
(0, 84, 26, '2024-05-24 13:08:39'),
(0, 55, 26, '2024-05-24 13:08:44'),
(0, 53, 26, '2024-05-24 13:08:49'),
(0, 150, 26, '2024-05-24 13:09:35'),
(0, 147, 26, '2024-05-24 13:09:49'),
(0, 146, 26, '2024-05-24 13:10:18'),
(0, 52, 26, '2024-05-24 13:10:26'),
(0, 48, 26, '2024-05-24 13:10:33'),
(0, 50, 26, '2024-05-24 13:10:44'),
(0, 76, 26, '2024-05-24 13:11:09'),
(0, 74, 26, '2024-05-24 13:11:17'),
(0, 78, 26, '2024-05-24 13:11:22'),
(0, 81, 26, '2024-05-24 13:11:27'),
(0, 70, 26, '2024-05-24 13:11:32'),
(0, 66, 26, '2024-05-24 13:11:39'),
(0, 46, 26, '2024-05-24 13:11:45'),
(0, 104, 34, '2024-05-24 13:13:18'),
(0, 105, 34, '2024-05-24 13:13:24'),
(0, 115, 34, '2024-05-24 13:13:59'),
(0, 117, 34, '2024-05-24 13:14:10'),
(0, 114, 34, '2024-05-24 13:14:38'),
(0, 68, 34, '2024-05-24 13:14:56'),
(0, 46, 34, '2024-05-24 13:15:00'),
(0, 70, 34, '2024-05-24 13:15:04'),
(0, 72, 34, '2024-05-24 13:15:09'),
(0, 81, 34, '2024-05-24 13:15:14'),
(0, 82, 34, '2024-05-24 13:15:19'),
(0, 126, 34, '2024-05-24 13:15:36'),
(0, 129, 34, '2024-05-24 13:15:41'),
(0, 125, 34, '2024-05-24 13:15:45'),
(0, 135, 35, '2024-05-24 13:19:08'),
(0, 140, 35, '2024-05-24 13:19:16'),
(0, 143, 35, '2024-05-24 13:19:35'),
(0, 141, 35, '2024-05-24 13:19:40'),
(0, 137, 35, '2024-05-24 13:19:45'),
(0, 51, 35, '2024-05-24 13:19:51'),
(0, 148, 35, '2024-05-24 13:19:57'),
(0, 152, 35, '2024-05-24 13:20:04'),
(0, 49, 35, '2024-05-24 13:20:10'),
(0, 125, 35, '2024-05-24 13:20:34'),
(0, 121, 35, '2024-05-24 13:20:40'),
(0, 60, 35, '2024-05-24 13:20:46'),
(0, 47, 35, '2024-05-24 13:20:51'),
(0, 127, 35, '2024-05-24 13:21:02'),
(0, 132, 35, '2024-05-24 13:21:07'),
(0, 134, 35, '2024-05-24 13:21:12'),
(0, 86, 35, '2024-05-24 13:21:30'),
(0, 92, 35, '2024-05-24 13:21:35'),
(0, 87, 35, '2024-05-24 13:21:39'),
(0, 95, 35, '2024-05-24 13:21:43'),
(0, 98, 35, '2024-05-24 13:21:50'),
(0, 84, 35, '2024-05-24 13:21:56'),
(0, 83, 35, '2024-05-24 13:22:00'),
(0, 55, 35, '2024-05-24 13:22:21'),
(0, 85, 35, '2024-05-24 13:22:26'),
(0, 1, 46, '2024-10-18 18:03:28'),
(0, 48, 47, '2024-10-19 14:23:32'),
(0, 10, 48, '2024-11-25 15:21:43'),
(0, 3, 48, '2024-11-25 15:21:48'),
(0, 39, 51, '2024-12-06 03:49:38'),
(0, 40, 48, '2024-12-06 16:07:06');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `brand`
--
ALTER TABLE `brand`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `cancel_request`
--
ALTER TABLE `cancel_request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk1` (`prod_id`),
  ADD KEY `fk2` (`user_id`);

--
-- Chỉ mục cho bảng `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `exchanges`
--
ALTER TABLE `exchanges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Chỉ mục cho bảng `operation`
--
ALTER TABLE `operation`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk3` (`user_id`),
  ADD KEY `fk11` (`shipping`),
  ADD KEY `fk12` (`payment_id`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk4` (`order_id`),
  ADD KEY `fk5` (`prod_id`);

--
-- Chỉ mục cho bảng `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk6` (`brandid`),
  ADD KEY `fk7` (`catid`);

--
-- Chỉ mục cho bảng `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Chỉ mục cho bảng `shipping_unit`
--
ALTER TABLE `shipping_unit`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- Chỉ mục cho bảng `voucher`
--
ALTER TABLE `voucher`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `brand`
--
ALTER TABLE `brand`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `cancel_request`
--
ALTER TABLE `cancel_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=346;

--
-- AUTO_INCREMENT cho bảng `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `exchanges`
--
ALTER TABLE `exchanges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `operation`
--
ALTER TABLE `operation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=134;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=280;

--
-- AUTO_INCREMENT cho bảng `returns`
--
ALTER TABLE `returns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `shipping_unit`
--
ALTER TABLE `shipping_unit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `status`
--
ALTER TABLE `status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT cho bảng `voucher`
--
ALTER TABLE `voucher`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `cancel_request`
--
ALTER TABLE `cancel_request`
  ADD CONSTRAINT `cancel_request_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cancel_request_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `fk1` FOREIGN KEY (`prod_id`) REFERENCES `product` (`id`),
  ADD CONSTRAINT `fk2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`);

--
-- Các ràng buộc cho bảng `exchanges`
--
ALTER TABLE `exchanges`
  ADD CONSTRAINT `exchanges_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`);

--
-- Các ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fkoi` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Các ràng buộc cho bảng `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `fkbandid` FOREIGN KEY (`brandid`) REFERENCES `brand` (`id`),
  ADD CONSTRAINT `fkcatd` FOREIGN KEY (`catid`) REFERENCES `category` (`id`);

--
-- Các ràng buộc cho bảng `returns`
--
ALTER TABLE `returns`
  ADD CONSTRAINT `returns_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `voucher`
--
ALTER TABLE `voucher`
  ADD CONSTRAINT `voucher_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
