-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost:3306
-- Thời gian đã tạo: Th9 13, 2025 lúc 02:22 AM
-- Phiên bản máy phục vụ: 8.4.3
-- Phiên bản PHP: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `shopweb`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`, `parent_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Áo thun tay dài', 'cat_1.jpg', NULL, NULL, NULL, NULL),
(2, 'Giày nike ', 'cat_2.jpg', 1, NULL, NULL, NULL),
(3, 'Quần jean', 'cat_3.jpg', 1, NULL, NULL, NULL),
(4, 'Áo thun tay ngắn', 'cat_1.jpg', 3, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_07_24_062300_create_orders_table', 1),
(6, '2025_07_24_063048_create_categories_table', 1),
(7, '2025_07_24_063348_create_products_table', 1),
(8, '2025_07_24_063956_create_order_details_table', 1),
(9, '2025_08_04_105627_create_product_variants', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `payment_method` enum('COD','Banking','Wallet','Card') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'COD',
  `payment_status` enum('pending','done') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `status` enum('pending','shipping','success','cancel') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_details`
--

CREATE TABLE `order_details` (
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `price` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int NOT NULL DEFAULT '0',
  `sale_price` int DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `rating` double NOT NULL DEFAULT '0',
  `category_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `image`, `price`, `sale_price`, `description`, `rating`, `category_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Áo thun trơn nam', 'ao-thun-tron-nam', 'product-1.jpg', 150000, NULL, NULL, 4, 1, NULL, NULL, NULL),
(2, 'Áo sơ mi trắng tay dài', 'ao-so-mi-trang-tay-dai', 'product-2.jpg', 220000, 199000, NULL, 3, 1, NULL, NULL, NULL),
(3, 'Quần jean nam xanh đậm', 'quan-jean-nam-xanh-dam', 'product-3.jpg', 350000, 320000, NULL, 4, 2, NULL, NULL, NULL),
(4, 'Quần kaki nâu ống đứng', 'quan-kaki-nau-ong-dung', 'product-4.jpg', 290000, NULL, NULL, 0, 2, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `size` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `size`, `color`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 1, 'S', 'Red', '7', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(2, 1, 'S', 'Blue', '9', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(3, 1, 'S', 'Black', '7', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(4, 1, 'M', 'Red', '9', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(5, 1, 'M', 'Blue', '7', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(6, 1, 'M', 'Black', '9', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(7, 1, 'L', 'Red', '2', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(8, 1, 'L', 'Blue', '9', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(9, 1, 'L', 'Black', '2', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(10, 1, 'XL', 'Red', '6', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(11, 1, 'XL', 'Blue', '8', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(12, 1, 'XL', 'Black', '10', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(13, 2, 'S', 'Red', '6', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(14, 2, 'S', 'Blue', '4', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(15, 2, 'S', 'Black', '1', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(16, 2, 'M', 'Red', '4', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(17, 2, 'M', 'Blue', '1', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(18, 2, 'M', 'Black', '4', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(19, 2, 'L', 'Red', '2', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(20, 2, 'L', 'Blue', '10', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(21, 2, 'L', 'Black', '3', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(22, 2, 'XL', 'Red', '2', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(23, 2, 'XL', 'Blue', '2', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(24, 2, 'XL', 'Black', '6', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(25, 3, 'S', 'Red', '10', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(26, 3, 'S', 'Blue', '1', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(27, 3, 'S', 'Black', '1', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(28, 3, 'M', 'Red', '3', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(29, 3, 'M', 'Blue', '5', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(30, 3, 'M', 'Black', '6', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(31, 3, 'L', 'Red', '6', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(32, 3, 'L', 'Blue', '9', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(33, 3, 'L', 'Black', '9', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(34, 3, 'XL', 'Red', '8', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(35, 3, 'XL', 'Blue', '10', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(36, 3, 'XL', 'Black', '6', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(37, 4, 'S', 'Red', '1', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(38, 4, 'S', 'Blue', '3', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(39, 4, 'S', 'Black', '8', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(40, 4, 'M', 'Red', '2', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(41, 4, 'M', 'Blue', '7', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(42, 4, 'M', 'Black', '8', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(43, 4, 'L', 'Red', '9', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(44, 4, 'L', 'Blue', '7', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(45, 4, 'L', 'Black', '3', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(46, 4, 'XL', 'Red', '5', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(47, 4, 'XL', 'Blue', '3', '2025-08-04 08:11:10', '2025-08-04 08:11:10'),
(48, 4, 'XL', 'Black', '1', '2025-08-04 08:11:10', '2025-08-04 08:11:10');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('user','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Lê Quốc Cường', 'cuong@gmail.com', '$2y$10$V1sVKjvSvn4hCLELdTZPNeyqHfs4PDCgMDEbXRs/88qpBOzk7ep56', 'user', NULL, NULL, NULL),
(2, 'Hoàng Kha', 'khane@gmail.com', '$2y$10$4KieC285uyzSZiY0S.6j.uAEncDTmv37IIi4xvUhMJqHoqe/Bcf.e', 'admin', NULL, NULL, NULL),
(3, 'Minh Cường', 'minhne@gmail.com', '$2y$10$Y5Jq3knootVETugzv1n8zuMDRo4T8GaubX9l6jpa/.g2K8bVR7UUS', 'user', NULL, NULL, NULL),
(4, 'Thầy Divid', 'divid@gmail.com', '$2y$10$dCdGSONmtxEPbTnwYR58aOyaXo63zvuD4JAQUgWsLpZPIft06V8VO', 'user', '2025-08-05 03:28:06', '2025-08-05 03:28:06', NULL),
(5, 'Divid', 'khanetr@gmail.com', '$2y$10$5Yb.TGX21BAPhuVKvwtviu8lbum3OoXd81bQcDs31s.yChyTUWGNy', 'user', '2025-08-05 03:29:11', '2025-08-05 03:29:11', NULL),
(6, 'Ngân', 'ngan@gmail.com', '111111', 'user', '2025-08-05 04:20:44', '2025-08-05 04:20:44', NULL);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Chỉ mục cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Chỉ mục cho bảng `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Chỉ mục cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_id`,`product_id`),
  ADD KEY `order_details_product_id_foreign` (`product_id`);

--
-- Chỉ mục cho bảng `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Chỉ mục cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Chỉ mục cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_variants_product_id_foreign` (`product_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`);

--
-- Ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ràng buộc cho bảng `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_details_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
