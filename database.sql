-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 20, 2026 at 05:00 PM
-- Server version: 11.8.10-MariaDB
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `syria_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `size` varchar(20) NOT NULL DEFAULT '',
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Processing','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Processing',
  `customer_name` varchar(120) NOT NULL,
  `customer_email` varchar(160) DEFAULT NULL,
  `customer_phone` varchar(30) NOT NULL,
  `customer_address` varchar(255) NOT NULL,
  `payment_method` varchar(60) NOT NULL DEFAULT 'Cash on Delivery',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_price`, `subtotal`, `shipping_fee`, `status`, `customer_name`, `customer_email`, `customer_phone`, `customer_address`, `payment_method`, `created_at`) VALUES
(1, 2, 89.99, 89.99, 0.00, 'Processing', 'Demo Customer', 'customer@syriastore.com', '+201000000000', 'Cairo, Egypt', 'Cash on Delivery', '2026-05-09 02:01:31'),
(2, 2, 54.50, 54.50, 0.00, 'Shipped', 'Demo Customer', 'customer@syriastore.com', '+201000000000', 'Cairo, Egypt', 'Cash on Delivery', '2026-05-09 02:01:31'),
(3, 2, 120.00, 120.00, 0.00, 'Delivered', 'Demo Customer', 'customer@syriastore.com', '+201000000000', 'Cairo, Egypt', 'Cash on Delivery', '2026-05-09 02:01:31'),
(4, NULL, 291.17, 291.17, 0.00, 'Processing', 'Mahrous', NULL, '00112233445', 'Kafr El gazar dawla - Kafr El gazar street', 'Cash on Delivery', '2026-05-09 02:26:24'),
(5, NULL, 44.00, 44.00, 0.00, 'Processing', 'Mohamed', NULL, '0125563889', 'Cairo - Cairo', 'Cash on Delivery', '2026-12-16 20:26:23');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `product_name` varchar(160) NOT NULL,
  `size` varchar(20) NOT NULL DEFAULT '',
  `price` decimal(10,2) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `size`, `price`, `quantity`) VALUES
(1, 4, 2, 'Adventure Cargo Pants', '', 34.99, 1),
(2, 4, 1, 'Cozy Bear Hoodie', '', 29.99, 1),
(3, 4, 11, 'Mini Sport Trainers', '', 44.00, 1),
(4, 4, 10, 'Color Pop Sandals', '', 18.75, 1),
(5, 4, 9, 'Classic White Baby Shoes', '', 22.50, 1),
(6, 4, 8, 'Tiny Runner Sneakers', '', 39.99, 1),
(7, 4, 7, 'Pink Bow Headband Set', '', 12.99, 1),
(8, 4, 6, 'Star Print Onesie', '', 18.99, 1),
(9, 4, 5, 'Organic Cotton Romper', '', 15.99, 1),
(10, 4, 4, 'Rainbow Knit Sweater', '', 27.99, 1),
(11, 4, 3, 'Floral Summer Dress', '', 24.99, 1),
(12, 5, 11, 'Mini Sport Trainers', '', 44.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(160) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `category` enum('Boys','Girls','Newborn','Accessories','Shoes') NOT NULL DEFAULT 'Boys',
  `stock_quantity` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `sizes` varchar(160) NOT NULL DEFAULT 'One Size',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image_url`, `category`, `stock_quantity`, `sizes`, `created_at`) VALUES
(1, 'Cozy Bear Hoodie', 'Soft fleece hoodie for boys, perfect for school days and active play. Cotton-rich fleece with a brushed inside, a lined hood and ribbed cuffs that keep their shape after washing.', 29.99, 'assets/img/products/cozy-bear-hoodie.webp', 'Boys', 34, '2Y, 4Y, 6Y, 8Y', '2026-05-09 02:01:31'),
(2, 'Adventure Cargo Pants', 'Durable cargo pants with pockets for boys school, play, and adventures. Sturdy cotton twill with an elastic waist, two side pockets and reinforced knees.', 34.99, 'assets/img/products/adventure-cargo-pants.webp', 'Boys', 19, '2Y, 4Y, 6Y, 8Y', '2026-05-09 02:01:31'),
(3, 'Floral Summer Dress', 'Lightweight floral dress for girls with breathable fabric and a playful fit. Lined bodice, soft cotton lining and an adjustable back tie.', 24.99, 'assets/img/products/floral-summer-dress.webp', 'Girls', 41, '2Y, 4Y, 6Y, 8Y', '2026-05-09 02:01:31'),
(4, 'Rainbow Knit Sweater', 'Warm colorful girls sweater with a soft knit texture for chilly days. Mid-weight knit with a round neck and ribbed hem.', 27.99, 'assets/img/products/rainbow-knit-sweater.webp', 'Girls', 30, '2Y, 4Y, 6Y, 8Y', '2026-05-09 02:01:31'),
(5, 'Organic Cotton Romper', 'Gentle organic cotton romper for newborn comfort and easy changing. Full-length snap opening and envelope neck for quick changes.', 15.99, 'assets/img/products/organic-cotton-romper.webp', 'Newborn', 27, 'Newborn, 3M, 6M', '2026-05-09 02:01:31'),
(6, 'Star Print Onesie', 'Soft newborn onesie with playful star pattern and easy snap buttons. Long sleeves with fold-over cuffs to protect tiny hands.', 18.99, 'assets/img/products/star-print-onesie.webp', 'Newborn', 24, 'Newborn, 3M, 6M', '2026-05-09 02:01:31'),
(7, 'Pink Bow Headband Set', 'Cute accessory set for styling baby and toddler outfits. Three soft stretch headbands with bows, gentle on the head.', 12.99, 'assets/img/products/pink-bow-headband-set.webp', 'Accessories', 49, 'One Size', '2026-05-09 02:01:31'),
(8, 'Tiny Runner Sneakers', 'Lightweight sneakers with soft soles for daily running and play. Breathable mesh upper with a hook-and-loop strap kids can fasten alone.', 39.99, 'assets/img/products/tiny-runner-sneakers.webp', 'Shoes', 29, '22, 24, 26, 28', '2026-05-09 02:01:31'),
(9, 'Classic White Baby Shoes', 'Clean white baby shoes designed for comfort and easy styling. Soft sole with a wide opening for first shoes.', 22.50, 'assets/img/products/classic-white-baby-shoes.webp', 'Shoes', 23, '18, 19, 20, 21', '2026-05-09 02:01:31'),
(10, 'Color Pop Sandals', 'Bright summer sandals with adjustable straps and flexible soles. Quick-drying straps and a cushioned footbed for hot days.', 18.75, 'assets/img/products/color-pop-sandals.webp', 'Shoes', 39, '22, 24, 26, 28', '2026-05-09 02:01:31'),
(11, 'Mini Sport Trainers', 'Durable sport trainers for active kids and outdoor adventures. Reinforced toe, padded collar and a grippy rubber outsole.', 44.00, 'assets/img/products/mini-sport-trainers.webp', 'Shoes', 16, '24, 26, 28, 30', '2026-05-09 02:01:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(160) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `address`, `profile_pic`, `role`, `created_at`) VALUES
(1, 'Admin User', 'admin@syriastore.com', '$2y$12$HDsb1KRPBQ9HTtGIWzKrXuJsEz1iwIOEFurF4Kgpd8wJLHJfFurHe', '+201000000001', 'Cairo, Egypt', NULL, 'admin', '2026-05-09 02:01:31'),
(2, 'Demo Customer', 'customer@syriastore.com', '$2y$12$HDsb1KRPBQ9HTtGIWzKrXuJsEz1iwIOEFurF4Kgpd8wJLHJfFurHe', '+201000000000', 'Cairo, Egypt', NULL, 'user', '2026-05-09 02:01:31'),
(3, 'mohamed', 'm@gmail.com', '$2y$10$7KhG6afriJJketcotOym5uPu/.dlAUmlQoIDR7CWRqq5Q81fozd4q', NULL, NULL, NULL, 'admin', '2026-05-09 02:07:16'),
(4, 'mohamed', 'mohamedkhaled@gmail.com', '$2y$10$wUmdIHuqXDIvl2Vm5GER..uUAJJRAmq.SyaRHXjQhkLTudzs3y5i.', NULL, NULL, NULL, 'admin', '2026-05-13 08:13:49');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_item` (`user_id`,`product_id`,`size`),
  ADD KEY `fk_cart_product` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orders_user` (`user_id`),
  ADD KEY `idx_orders_status` (`status`),
  ADD KEY `idx_orders_created` (`created_at`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_product` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_products_category` (`category`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_role` (`role`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_product` (`user_id`,`product_id`),
  ADD KEY `fk_wishlist_product` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `fk_wishlist_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_wishlist_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
