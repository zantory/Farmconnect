-- FarmConnect Database Schema + Sample Data
-- phpMyAdmin SQL Dump
-- 
-- NOTE: All data below is SAMPLE/DUMMY data for demonstration purposes.
-- Replace with your own data after importing.
--
-- --------------------------------------------------------

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- Database: `farmconnect`
-- (rename to farmconnect or update config.php accordingly)

-- --------------------------------------------------------
-- Table structure for table `admin`
-- --------------------------------------------------------

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Default admin credentials (CHANGE THESE after setup)
INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'changeme123');

-- --------------------------------------------------------
-- Table structure for table `auction`
-- --------------------------------------------------------

CREATE TABLE `auction` (
  `id` int(11) NOT NULL,
  `content` text NOT NULL,
  `author_name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `auction` (`id`, `content`, `author_name`, `created_at`) VALUES
(1, 'Selling 50kg of fresh apples, price negotiable.', 'FarmerJohn', '2024-05-04 05:55:25'),
(2, 'Have 30kg of bananas available for bulk purchase at 1.5 euro/kg.', 'FarmerJohn', '2024-05-04 05:59:14'),
(3, 'Looking to purchase 100kg of oranges, budget around 100-150 euro.', 'BuyerJane', '2024-05-04 06:16:41');

-- --------------------------------------------------------
-- Table structure for table `buyerregistration`
-- --------------------------------------------------------

CREATE TABLE `buyerregistration` (
  `buyer_id` int(255) NOT NULL,
  `buyer_name` varchar(30) NOT NULL,
  `buyer_phone` varchar(255) NOT NULL,
  `buyer_addr` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `buyer_city` varchar(64) NOT NULL,
  `buyer_password` varchar(29) NOT NULL,
  `buyer_cont_pswd` varchar(20) NOT NULL,
  `buyer_email` varchar(256) NOT NULL,
  `is_farmer` tinyint(1) NOT NULL DEFAULT 0,
  `unique_id` int(255) NOT NULL,
  `status` varchar(11) NOT NULL,
  `reset_token_hash` varchar(256) NOT NULL,
  `reset_token_expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `buyerregistration` (`buyer_id`, `buyer_name`, `buyer_phone`, `buyer_addr`, `buyer_city`, `buyer_password`, `buyer_cont_pswd`, `buyer_email`, `is_farmer`, `unique_id`, `status`, `reset_token_hash`, `reset_token_expires_at`) VALUES
(1, 'Jane Doe', '0851234567', '12 Sample Street, Dublin, Ireland', 'Dublin', 'hashedpassword1', '', 'jane.doe@example.com', 0, 1102246582, '', '', NULL),
(2, 'John Smith', '0857654321', '45 Demo Avenue, Cork, Ireland', 'Cork', 'hashedpassword2', '', 'john.smith@example.com', 0, 1125864944, '', '', NULL);

-- --------------------------------------------------------
-- Table structure for table `cart`
-- --------------------------------------------------------

CREATE TABLE `cart` (
  `product_id` int(255) NOT NULL,
  `phonenumber` bigint(10) NOT NULL,
  `qty` int(10) NOT NULL DEFAULT 1,
  `subtotal` int(255) NOT NULL,
  `email` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Cart is session-based; no sample data needed

-- --------------------------------------------------------
-- Table structure for table `categories`
-- --------------------------------------------------------

CREATE TABLE `categories` (
  `cat_id` int(11) NOT NULL,
  `cat_title` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categories` (`cat_id`, `cat_title`) VALUES
(1, 'Crops'),
(2, 'Vegetables'),
(3, 'Fruits');

-- --------------------------------------------------------
-- Table structure for table `delivery`
-- --------------------------------------------------------

CREATE TABLE `delivery` (
  `delivery_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `pickup_address` varchar(255) DEFAULT NULL,
  `delivery_address` varchar(255) DEFAULT NULL,
  `region` varchar(50) DEFAULT NULL,
  `delivery_person_id` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `delivery` (`delivery_id`, `order_id`, `pickup_address`, `delivery_address`, `region`, `delivery_person_id`, `status`) VALUES
(1, 1, '10 Farm Road, Dublin', '12 Sample Street, Dublin', 'Dublin', 1, 'Delivered'),
(2, 2, '20 Green Lane, Cork', '45 Demo Avenue, Cork', 'Cork', 2, 'Out for Delivery'),
(3, 3, '10 Farm Road, Dublin', '12 Sample Street, Dublin', 'Dublin', 1, 'Pending');

-- --------------------------------------------------------
-- Table structure for table `delivery_user`
-- --------------------------------------------------------

CREATE TABLE `delivery_user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `region` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `delivery_user` (`id`, `username`, `password`, `region`) VALUES
(1, 'delivery_dublin', 'changeme123', 1),
(2, 'delivery_cork', 'changeme123', 2);

-- --------------------------------------------------------
-- Table structure for table `farmerregistration`
-- --------------------------------------------------------

CREATE TABLE `farmerregistration` (
  `farmer_id` int(11) NOT NULL,
  `farmer_name` varchar(255) DEFAULT NULL,
  `farmer_phone` bigint(20) DEFAULT NULL,
  `farmer_address` text DEFAULT NULL,
  `farmer_city` varchar(255) DEFAULT NULL,
  `farmer_pan` varchar(10) DEFAULT NULL,
  `farmer_bank` int(11) DEFAULT NULL,
  `farmer_password` varchar(100) DEFAULT NULL,
  `reset_token_hash` varchar(64) DEFAULT NULL,
  `reset_token_expires_at` datetime DEFAULT NULL,
  `farmer_email` varchar(64) DEFAULT NULL,
  `is_farmer` tinyint(1) NOT NULL DEFAULT 1,
  `unique_id` int(255) NOT NULL,
  `status` varchar(11) NOT NULL,
  `form_status` enum('pending','submitted','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `farmerregistration` (`farmer_id`, `farmer_name`, `farmer_phone`, `farmer_address`, `farmer_city`, `farmer_pan`, `farmer_bank`, `farmer_password`, `reset_token_hash`, `reset_token_expires_at`, `farmer_email`, `is_farmer`, `unique_id`, `status`, `form_status`) VALUES
(1, 'Patrick Green', 851234567, '10 Farm Road, Dublin, Ireland', 'Dublin', 'PAN001', 111111, 'hashedpassword1', NULL, NULL, 'patrick.green@example.com', 1, 623400635, '', 'approved'),
(2, 'Mary Fields', 857654321, '20 Green Lane, Cork, Ireland', 'Cork', 'PAN002', 222222, 'hashedpassword2', NULL, NULL, 'mary.fields@example.com', 1, 707502440, '', 'approved');

-- --------------------------------------------------------
-- Table structure for table `messages`
-- --------------------------------------------------------

CREATE TABLE `messages` (
  `msg_id` int(11) NOT NULL,
  `incoming_msg_id` int(255) NOT NULL,
  `outgoing_msg_id` int(255) NOT NULL,
  `msg` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `messages` (`msg_id`, `incoming_msg_id`, `outgoing_msg_id`, `msg`) VALUES
(1, 623400635, 1102246582, 'Hello, are the mangoes still available?'),
(2, 1102246582, 623400635, 'Yes, fully in stock!'),
(3, 623400635, 1102246582, 'Great, I will place an order now.');

-- --------------------------------------------------------
-- Table structure for table `orders`
-- --------------------------------------------------------

CREATE TABLE `orders` (
  `order_id` int(255) NOT NULL,
  `product_id` int(255) NOT NULL,
  `qty` int(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phonenumber` bigint(20) NOT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `payment` varchar(10) NOT NULL,
  `buyer_phonenumber` bigint(20) NOT NULL,
  `email` varchar(256) NOT NULL,
  `Created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `buyer_email` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `orders` (`order_id`, `product_id`, `qty`, `address`, `phonenumber`, `total`, `payment`, `buyer_phonenumber`, `email`, `Created_at`, `buyer_email`) VALUES
(1, 1, 2, '12 Sample Street, Dublin, Ireland', 851234567, 30.00, 'paypal', 859876543, 'patrick.green@example.com', '2024-05-14 14:59:19', 'jane.doe@example.com'),
(2, 2, 3, '45 Demo Avenue, Cork, Ireland', 857654321, 45.50, 'cod', 851234567, 'mary.fields@example.com', '2024-05-15 10:00:00', 'john.smith@example.com'),
(3, 3, 1, '12 Sample Street, Dublin, Ireland', 851234567, 15.00, 'paypal', 859876543, 'patrick.green@example.com', '2024-05-16 09:30:00', 'jane.doe@example.com');

-- --------------------------------------------------------
-- Table structure for table `products`
-- --------------------------------------------------------

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `farmer_fk` int(255) NOT NULL,
  `product_title` varchar(100) NOT NULL,
  `product_cat` varchar(100) NOT NULL,
  `product_type` varchar(100) NOT NULL,
  `product_expiry` varchar(25) NOT NULL,
  `product_image` text NOT NULL,
  `product_stock` int(100) NOT NULL,
  `product_price` int(100) NOT NULL,
  `product_desc` text NOT NULL,
  `product_keywords` text NOT NULL,
  `product_delivery` varchar(5) NOT NULL,
  `farmer_city` varchar(255) NOT NULL,
  `farmer_address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `products` (`product_id`, `farmer_fk`, `product_title`, `product_cat`, `product_type`, `product_expiry`, `product_image`, `product_stock`, `product_price`, `product_desc`, `product_keywords`, `product_delivery`, `farmer_city`, `farmer_address`) VALUES
(1, 1, 'Mangoes', '3', 'Summer Mangoes', '2024-08-01', 'Mango.jpg', 200, 15, 'Fresh and juicy mangoes picked straight from the farm. Rich in vitamin C and dietary fibre.', 'Fresh Mango', 'yes', 'Dublin', '10 Farm Road, Dublin, Ireland'),
(2, 1, 'Strawberries', '3', 'Berry', '2024-07-01', 'strawberry.jpg', 150, 10, '100% organic strawberries, handpicked for the highest quality. Packed with antioxidants and vitamin C.', 'Fresh Strawberries', 'yes', 'Dublin', '10 Farm Road, Dublin, Ireland'),
(3, 1, 'Coffee Roasted Beans', '1', 'Coffee', '2024-12-01', 'Coffee.jpg', 100, 10, 'Premium roasted coffee beans sourced from high-altitude plantations. Bold and balanced flavour.', 'Coffee Beans', 'yes', 'Dublin', '10 Farm Road, Dublin, Ireland'),
(4, 2, 'Bananas', '3', 'Fruit', '2024-07-15', 'Bananas.jpg', 300, 5, 'Organic bananas bursting with natural sweetness. Great for snacking, smoothies, or baking.', 'Fresh Banana', 'yes', 'Cork', '20 Green Lane, Cork, Ireland'),
(5, 2, 'Oranges', '3', 'Fruit', '2024-07-10', 'orange.jpg', 250, 6, 'Sun-kissed oranges, rich in vitamin C. Perfect for juicing or snacking.', 'Juicy Oranges', 'yes', 'Cork', '20 Green Lane, Cork, Ireland'),
(6, 1, 'Rice', '1', 'Crops', '2024-12-01', 'Rice.jpg', 500, 12, 'Premium long-grain white rice, ideal for everyday cooking.', 'White Rice', 'yes', 'Dublin', '10 Farm Road, Dublin, Ireland');

-- --------------------------------------------------------
-- Table structure for table `query`
-- --------------------------------------------------------

CREATE TABLE `query` (
  `query_id` int(11) NOT NULL,
  `content` text DEFAULT NULL,
  `user_mail` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `query` (`query_id`, `content`, `user_mail`) VALUES
(1, 'I had an issue with my delivery, order ID 1.', 'jane.doe@example.com'),
(2, 'Question about bulk order pricing.', 'john.smith@example.com');

-- --------------------------------------------------------
-- Table structure for table `reviews`
-- --------------------------------------------------------

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `review_text` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `review_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `Name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

INSERT INTO `reviews` (`review_id`, `product_id`, `review_text`, `rating`, `review_date`, `Name`) VALUES
(1, 5, 'Really fresh and juicy oranges, would buy again!', 5, '2024-05-05 15:46:28', 'Jane Doe'),
(2, 1, 'Mangoes were delicious and delivery was fast.', 4, '2024-05-08 07:24:36', 'John Smith'),
(3, 4, 'Very fresh bananas, great value for money.', 5, '2024-05-09 18:25:17', 'Jane Doe');

-- --------------------------------------------------------
-- Indexes
-- --------------------------------------------------------

ALTER TABLE `admin` ADD PRIMARY KEY (`id`);
ALTER TABLE `auction` ADD PRIMARY KEY (`id`);
ALTER TABLE `buyerregistration` ADD PRIMARY KEY (`buyer_id`);
ALTER TABLE `categories` ADD PRIMARY KEY (`cat_id`);
ALTER TABLE `delivery` ADD PRIMARY KEY (`delivery_id`), ADD KEY `order_id` (`order_id`);
ALTER TABLE `delivery_user` ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `username` (`username`);
ALTER TABLE `farmerregistration` ADD PRIMARY KEY (`farmer_id`);
ALTER TABLE `messages` ADD PRIMARY KEY (`msg_id`);
ALTER TABLE `orders` ADD PRIMARY KEY (`order_id`);
ALTER TABLE `products` ADD PRIMARY KEY (`product_id`), ADD KEY `farmer_fk` (`farmer_fk`);
ALTER TABLE `query` ADD PRIMARY KEY (`query_id`);
ALTER TABLE `reviews` ADD PRIMARY KEY (`review_id`), ADD KEY `product_id` (`product_id`);

-- --------------------------------------------------------
-- AUTO_INCREMENT
-- --------------------------------------------------------

ALTER TABLE `admin` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
ALTER TABLE `auction` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `buyerregistration` MODIFY `buyer_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
ALTER TABLE `categories` MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `delivery` MODIFY `delivery_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `delivery_user` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
ALTER TABLE `farmerregistration` MODIFY `farmer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
ALTER TABLE `messages` MODIFY `msg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `orders` MODIFY `order_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `products` MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
ALTER TABLE `query` MODIFY `query_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
ALTER TABLE `reviews` MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- --------------------------------------------------------
-- Constraints
-- --------------------------------------------------------

ALTER TABLE `delivery`
  ADD CONSTRAINT `delivery_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;

ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
