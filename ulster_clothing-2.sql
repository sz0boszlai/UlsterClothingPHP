-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 24, 2026 at 01:16 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ulster_clothing`
--

-- --------------------------------------------------------

--
-- Table structure for table `appraisals`
--

CREATE TABLE `appraisals` (
  `appraisal_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `date_rated` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appraisals`
--

INSERT INTO `appraisals` (`appraisal_id`, `customer_id`, `product_id`, `rating`, `date_rated`) VALUES
(14, 1, 1, 5, '2026-04-24 12:14:36'),
(15, 2, 2, 5, '2026-04-24 12:14:36'),
(16, 3, 3, 4, '2026-04-24 12:14:36'),
(17, 4, 4, 5, '2026-04-24 12:14:36'),
(18, 5, 5, 5, '2026-04-24 12:14:36'),
(19, 6, 6, 3, '2026-04-24 12:14:36');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `description`) VALUES
(1, 'Men', 'Mens clothing'),
(2, 'Women', 'Womens clothing'),
(3, 'Shoes', 'Footwear'),
(4, 'Accessories', 'Fashion accessories'),
(5, 'Sportswear', 'Active clothing'),
(6, 'Jackets', 'Outerwear'),
(7, 'Jeans', 'Denim wear'),
(8, 'Tops', 'T-shirts and tops'),
(9, 'Formal', 'Formal wear'),
(10, 'Kids', 'Childrens clothing');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `gender` enum('F','M','Other') DEFAULT NULL,
  `address` varchar(100) NOT NULL,
  `city` varchar(50) NOT NULL,
  `postcode` varchar(10) NOT NULL,
  `country` varchar(50) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `date_registered` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `first_name`, `last_name`, `gender`, `address`, `city`, `postcode`, `country`, `email`, `phone_number`, `date_registered`) VALUES
(1, 'Sarah', 'Jones', 'F', '12 Park Rd', 'Belfast', 'BT1 2AB', 'UK', 'sarahj@gmail.com', '07123456789', '2026-01-10 00:00:00'),
(2, 'Liam', 'Murphy', 'M', '8 Hill Street', 'Newry', 'BT34 1XY', 'UK', 'liamm@gmail.com', '07234567890', '2026-01-15 00:00:00'),
(3, 'Emma', 'Smith', 'F', '22 River Lane', 'Dublin', 'D01 XYZ', 'Ireland', 'emmas@btinternet.com', '0851234567', '2026-01-20 00:00:00'),
(4, 'Jack', 'Brown', 'M', '5 Oak Drive', 'Armagh', 'BT60 1AA', 'UK', 'jbrown@icloud.com', '07345678901', '2026-02-01 00:00:00'),
(5, 'Chloe', 'Wilson', 'F', '18 Main Street', 'Derry', 'BT48 6GH', 'UK', 'cwilson@icloud.com', '07456789012', '2026-02-05 00:00:00'),
(6, 'Noah', 'Taylor', 'M', '9 Church Rd', 'Lisburn', 'BT28 2AB', 'UK', 'noaht@gmail.com', '07567890123', '2026-02-10 00:00:00'),
(7, 'Ava', 'Anderson', 'F', '33 Green St', 'Bangor', 'BT20 3CD', 'UK', 'a.anderson@icloud.com', '07678901234', '2026-02-15 00:00:00'),
(8, 'James', 'Thomas', 'M', '44 Lake View', 'Newtownards', 'BT23 4EF', 'UK', 'jthomas@btinternet.com', '07789012345', '2026-02-20 00:00:00'),
(9, 'Mia', 'Jackson', 'F', '2 Hilltop', 'Omagh', 'BT79 0GH', 'UK', 'miaj@gmail.com', '07890123456', '2026-02-25 00:00:00'),
(10, 'Oliver', 'White', 'M', '16 Bridge Rd', 'Craigavon', 'BT63 5IJ', 'UK', 'owhite@icloud.com', '07901234567', '2026-03-01 00:00:00'),
(11, 'leah', 'mcconnell', 'Other', '34 elmwood', 'newtownabbey', 'bt23 4pp', 'UK', 'leah@email', '', '2026-04-24 11:03:23'),
(12, 'l', 'm', 'Other', '12 teeling', 'belfast', 'bt17 9bg', 'UK', 'l@gmail.com', '', '2026-04-24 11:11:43'),
(13, 'Leah', 'M', 'Other', 'Review customer', 'Belfast', 'BT1 1AA', 'UK', 'leah.m@review.local', '0000000000', '2026-04-24 11:34:21');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping_address` varchar(150) NOT NULL,
  `order_status` enum('Pending','Shipped','Delivered','Cancelled') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `order_date`, `total_amount`, `shipping_address`, `order_status`) VALUES
(1, 1, '2026-03-01 00:00:00', 69.97, 'Belfast', 'Pending'),
(2, 2, '2026-03-02 00:00:00', 59.99, 'Newry', 'Shipped'),
(3, 3, '2026-03-03 00:00:00', 49.98, 'Dublin', 'Delivered'),
(4, 4, '2026-03-04 00:00:00', 14.99, 'Armagh', 'Pending'),
(5, 5, '2026-03-05 00:00:00', 99.98, 'Derry', 'Delivered'),
(6, 6, '2026-03-06 00:00:00', 79.99, 'Lisburn', 'Shipped'),
(7, 7, '2026-03-07 00:00:00', 45.99, 'Bangor', 'Pending'),
(8, 8, '2026-03-08 00:00:00', 59.97, 'Newtownards', 'Delivered'),
(9, 9, '2026-03-09 00:00:00', 120.00, 'Omagh', 'Pending'),
(10, 10, '2026-03-10 00:00:00', 25.99, 'Craigavon', 'Shipped'),
(11, 11, '2026-04-24 11:03:23', 62.99, '34 elmwood, newtownabbey, bt23 4pp', 'Pending'),
(12, 12, '2026-04-24 11:11:43', 92.99, '12 teeling, belfast, bt17 9bg', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `unit_price`) VALUES
(13, 1, 1, 1, 89.00),
(14, 2, 2, 1, 22.00),
(15, 3, 3, 1, 65.00),
(16, 4, 4, 1, 55.00),
(17, 5, 5, 1, 48.00),
(18, 6, 6, 1, 40.00),
(19, 7, 2, 2, 22.00),
(20, 8, 1, 1, 89.00),
(21, 9, 3, 2, 65.00),
(22, 10, 4, 1, 55.00),
(23, 11, 6, 1, 40.00),
(24, 12, 5, 2, 48.00);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_date` datetime DEFAULT current_timestamp(),
  `payment_method` enum('Card','PayPal','Apple Pay') DEFAULT NULL,
  `payment_status` enum('Pending','Paid','Failed') DEFAULT 'Pending',
  `transaction_reference` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `order_id`, `payment_date`, `payment_method`, `payment_status`, `transaction_reference`) VALUES
(1, 1, '2026-03-01 00:00:00', 'Card', 'Paid', 'TXN001'),
(2, 2, '2026-03-02 00:00:00', 'PayPal', 'Paid', 'TXN002'),
(3, 3, '2026-03-03 00:00:00', 'Card', 'Paid', 'TXN003'),
(4, 4, '2026-03-04 00:00:00', 'Apple Pay', 'Pending', 'TXN004'),
(5, 5, '2026-03-05 00:00:00', 'Card', 'Paid', 'TXN005'),
(6, 6, '2026-03-06 00:00:00', 'PayPal', 'Paid', 'TXN006'),
(7, 7, '2026-03-07 00:00:00', 'Card', 'Pending', 'TXN007'),
(8, 8, '2026-03-08 00:00:00', 'Apple Pay', 'Paid', 'TXN008'),
(9, 9, '2026-03-09 00:00:00', 'Card', 'Pending', 'TXN009'),
(10, 10, '2026-03-10 00:00:00', 'PayPal', 'Paid', 'TXN010'),
(11, 11, '2026-04-24 11:03:23', 'Card', 'Paid', 'TXN1777025003'),
(12, 12, '2026-04-24 11:11:43', 'Card', 'Paid', 'TXN1777025503');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `size` enum('S','M','L','XL') DEFAULT NULL,
  `colour` varchar(30) DEFAULT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `description`, `price`, `size`, `colour`, `stock_quantity`, `category_id`) VALUES
(1, 'Olive Field Jacket', 'Lightweight olive jacket', 89.00, 'M', 'Olive', 30, 1),
(2, 'Classic White Tee', 'Basic white t-shirt', 22.00, 'L', 'White', 50, 1),
(3, 'Wrap Midi Dress', 'Elegant wrap dress', 65.00, 'M', 'Black', 20, 2),
(4, 'Grey Knit Sweater', 'Warm knit sweater', 55.00, 'L', 'Grey', 25, 1),
(5, 'Linen Trousers', 'Lightweight linen trousers', 48.00, 'M', 'Beige', 30, 1),
(6, 'Navy Hoodie', 'Comfortable hoodie', 40.00, 'L', 'Navy', 40, 1);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `review_text` varchar(500) DEFAULT NULL,
  `review_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `customer_id`, `product_id`, `review_text`, `review_date`) VALUES
(14, 1, 1, 'Honestly one of the best jackets I have bought in years.', '2026-04-24 12:14:36'),
(15, 2, 2, 'The fabric is good quality and the fit is just right.', '2026-04-24 12:14:36'),
(16, 3, 3, 'Really lovely dress and very comfortable.', '2026-04-24 12:14:36'),
(17, 4, 4, 'Good weight and not itchy at all.', '2026-04-24 12:14:36'),
(18, 5, 5, 'Very comfortable trousers and great value.', '2026-04-24 12:14:36'),
(19, 6, 6, 'Good quality hoodie, but I would recommend sizing up.', '2026-04-24 12:14:36');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Staff') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`) VALUES
(1, 'admin1', 'Adm!n2026', 'Admin'),
(2, 'staff1', 'Staff#123', 'Staff'),
(3, 'admin2', 'Secure@45', 'Admin'),
(4, 'staff2', 'WorkPass9', 'Staff'),
(5, 'admin3', 'Admin$321', 'Admin'),
(6, 'staff3', 'StaffSecure7', 'Staff'),
(7, 'admin4', 'Pass!Admin8', 'Admin'),
(8, 'staff4', 'Staff@456', 'Staff'),
(9, 'admin5', 'AdminKey99', 'Admin'),
(10, 'staff5', 'Staff!2026', 'Staff');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appraisals`
--
ALTER TABLE `appraisals`
  ADD PRIMARY KEY (`appraisal_id`),
  ADD KEY `fk_appraisals_customer` (`customer_id`),
  ADD KEY `fk_appraisals_product` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `fk_orders_customer` (`customer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_product` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD UNIQUE KEY `transaction_reference` (`transaction_reference`),
  ADD KEY `fk_payments_order` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `fk_products_category` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `fk_reviews_customer` (`customer_id`),
  ADD KEY `fk_reviews_product` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appraisals`
--
ALTER TABLE `appraisals`
  MODIFY `appraisal_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appraisals`
--
ALTER TABLE `appraisals`
  ADD CONSTRAINT `fk_appraisals_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_appraisals_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
