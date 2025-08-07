-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 27, 2025 at 07:16 AM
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
-- Database: `flowershop_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(1, 'admin', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9', '', '2025-05-19 17:49:47');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `session_id`, `created_at`) VALUES
(1, 1, 'abc123', '2025-05-23 10:00:32');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `base_price` decimal(10,2) DEFAULT NULL,
  `delivery_price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `product_name`, `base_price`, `delivery_price`, `quantity`, `created_at`) VALUES
(1, 1, 1, 'White Anemone Bouquet', 1800.00, 150.00, 1, '2025-05-23 10:00:54'),
(2, 1, 3, 'Dahlia Bouquet', 1200.00, 150.00, 2, '2025-05-23 10:00:54');

-- --------------------------------------------------------

--
-- Table structure for table `cart_item_addons`
--

CREATE TABLE `cart_item_addons` (
  `id` int(11) NOT NULL,
  `cart_item_id` int(11) DEFAULT NULL,
  `add_on_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_item_addons`
--

INSERT INTO `cart_item_addons` (`id`, `cart_item_id`, `add_on_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 2, 8);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `delivery_method` varchar(100) DEFAULT NULL,
  `delivery_fee` decimal(10,2) DEFAULT NULL,
  `delivery_date` date DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `grand_total` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `fullname`, `address`, `phone`, `delivery_method`, `delivery_fee`, `delivery_date`, `payment_method`, `subtotal`, `grand_total`, `status`, `created_at`) VALUES
(1, 'Brill', 'Maraouy', '094321872', 'Pick up store', 0.00, '2025-05-27', 'COD', 600.00, 600.00, 'Pending', '2025-05-27 05:04:29'),
(2, 'Brill', 'Maraouy', '094321872', 'Pick up store', 0.00, '2025-05-27', 'COD', 600.00, 600.00, 'Processing', '2025-05-27 05:04:32'),
(3, 'Isabel Cruz', '34 Magnolia St, San Jose, Batangas', '09178889900', 'Standard Delivery', 50.00, '2025-06-02', 'Cash on Delivery', 850.00, 900.00, 'Pending', '2025-05-27 05:30:00'),
(4, 'Michael Gomez', '789 Orchid St, Cuenca, Batangas', '09234567891', 'Express Delivery', 100.00, '2025-05-28', 'Cash on Delivery', 600.00, 700.00, 'Confirmed', '2025-05-27 06:10:00'),
(5, 'Rosa Villanueva', '12 Daffodil St, Bauan, Batangas', '09332221111', 'Pickup', 0.00, '2025-05-27', 'Cash on Delivery', 300.00, 300.00, 'Delivered', '2025-05-26 08:20:00'),
(6, 'Enrico Baltazar', '16 Tulip St, Lipa City, Batangas', '09445556677', 'Standard Delivery', 50.00, '2025-05-29', 'Cash on Delivery', 980.00, 1030.00, 'Cancelled', '2025-05-27 02:50:00'),
(7, 'Karen Lopez', '88 Camia St, Lemery, Batangas', '09176665544', 'Express Delivery', 100.00, '2025-05-30', 'Cash on Delivery', 1120.00, 1220.00, 'Pending', '2025-05-27 07:40:00'),
(8, 'Joey Francisco', '25 Everlasting St, Taal, Batangas', '09193334455', 'Pickup', 0.00, '2025-05-27', 'Cash on Delivery', 450.00, 450.00, 'Delivered', '2025-05-26 10:15:00'),
(9, 'Bianca Ramos', '901 Gardenia St, Lobo, Batangas', '09099998888', 'Standard Delivery', 50.00, '2025-06-03', 'Cash on Delivery', 760.00, 810.00, 'Pending', '2025-05-27 11:00:00'),
(10, 'Patrick Domingo', '55 Iris St, San Pascual, Batangas', '09223334477', 'Standard Delivery', 50.00, '2025-06-04', 'Cash on Delivery', 340.00, 390.00, 'Confirmed', '2025-05-27 12:30:00'),
(11, 'Ella Navarro', '19 Violet Rd, Ibaan, Batangas', '09187776633', 'Express Delivery', 100.00, '2025-06-01', 'Cash on Delivery', 900.00, 1000.00, 'Delivered', '2025-05-27 13:10:00'),
(12, 'Noel Fernandez', '310 Jasmine Ave, Lipa City, Batangas', '09081112222', 'Standard Delivery', 50.00, '2025-05-31', 'Cash on Delivery', 670.00, 720.00, 'Pending', '2025-05-27 14:00:00'),
(16, 'Maemae', 'Brgy2.Mataasnakahoy, Batangas', '09755913620', '0', 0.00, '0000-00-00', '0', 2650.00, 2650.00, 'Pending', '2025-05-27 05:13:19'),
(17, 'Hannah', 'Brgy2.Mataasnakahoy, Batangas', '09755913620', '250', 250.00, '0000-00-00', '0', 4950.00, 5200.00, 'Processing', '2025-05-27 05:14:13');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `badge` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `category` varchar(100) NOT NULL,
  `reviews` int(11) DEFAULT 0,
  `rating` decimal(2,1) DEFAULT 0.0,
  `freshness_guarantee` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `badge`, `created_at`, `category`, `reviews`, `rating`, `freshness_guarantee`) VALUES
(1, 'White Anemone Bouquet', 'Delicate yet striking, the White Anemone Flower Bouquet showcases pure elegance with its crisp white petals and contrasting dark centers. Known for symbolizing sincerity, anticipation, and protection, these blooms are a timeless choice for weddings, anniversaries, or heartfelt gestures. Expertly arranged with complementary greens and wrapped in fine floral paper or soft fabric, this bouquet blends simplicity with sophistication. Whether gifted or displayed, the White Anemone bouquet adds a graceful charm to any occasion.', 1800.00, 'Anemone.jpg', '', '2025-05-19 17:05:45', 'Wedding Bouquets', 50, 5.0, '3 to 5 days'),
(2, 'Daffodils Bouquet', 'Bright and cheerful, the Daffodils Flower Bouquet brings a burst of sunshine to any setting. With their vibrant yellow or white trumpet-shaped blooms, daffodils symbolize new beginnings, hope, and joy—making them a perfect gift for celebrations, well wishes, or seasonal decor. Carefully arranged with fresh greenery and wrapped in elegant paper or rustic fabric, this bouquet radiates warmth and positivity. Ideal for birthdays, get-well wishes, springtime surprises, or simply to brighten someone\'s day.', 1200.00, 'Daffodils.jpg', '', '2025-05-19 17:05:45', 'Get Well Soon ', 40, 4.6, ' 5 to 6 days'),
(3, 'Dahlia Bouquet', 'A dahlia bouquet is a stunning floral arrangement featuring vibrant,\r\n multi-layered blooms known for their bold colors and intricate petal patterns. \r\nPerfect for special occasions or heartfelt gifts, dahlias symbolize elegance, \r\ninner strength, and lasting commitment. Their eye-catching beauty adds charm and sophistication to any setting.', 1200.00, 'dahlia1.jpeg', '', '2025-05-19 17:05:45', 'Birthdays', 50, 4.7, '5 days'),
(4, 'Lily Bouquet', 'Elegant and fragrant, the Lily Flower Bouquet features stunning blooms known for their graceful shape and captivating scent. Available in classic white, soft pink, vibrant orange, or mixed colors, lilies symbolize purity, devotion, and renewal. Perfect for weddings, anniversaries, sympathy arrangements, or simply to brighten any space, this bouquet is thoughtfully arranged with fresh greenery and wrapped in delicate floral paper. Its timeless beauty and exquisite fragrance make it a meaningful gift for any special occasion.', 1600.00, 'lily1.jpg', '', '2025-05-19 17:05:45', 'Sympathy & Condolence', 45, 5.0, '6 to 7 days'),
(5, 'Orchids Bouquet', 'Orchids are sophisticated and long-lasting flowers known for their unique beauty and graceful form.\r\n Symbolizing love, strength, and elegance, they make a perfect gift for special occasions or a stylish addition to any space. \r\nAvailable in a variety of colors and species, orchid arrangements offer both visual appeal and lasting charm.\r\n\r\n', 1500.00, 'Orchid.jpg', 'Bestseller', '2025-05-19 17:05:45', 'Luxury Bouquets ', 35, 5.0, ' 7 to 14 days,'),
(6, 'Gerbera Bouquets ', 'Gerbera daisies are known for their vibrant colors and joyful charm. Our Gerbera Flower Bouquet features a handpicked assortment of fresh, \r\nhigh-quality Gerberas arranged beautifully in eco-friendly kraft or mesh wrap. Ideal for birthdays, celebrations, or simply to say \"thank you,\" \r\nthis bouquet adds a splash of color and happiness to any moment.', 600.00, 'Gerbera.jpg', '', '2025-05-19 17:05:45', 'Everyday Bouquets ', 50, 4.7, ' 5 days'),
(7, 'Gladiolus Bouquet', 'Known for their tall spikes and striking blossoms, Gladiolus flowers symbolize strength, honor, and sincerity. \r\nOur Gladiolus Flower Bouquet is artfully arranged with long-stemmed gladioli in your choice of colors, carefully wrapped \r\nin premium mesh or paper wrap. Ideal for formal occasions, graduations, tributes, or as a meaningful gift for someone you admire.', 1000.00, 'Gladiolus.jpg', '', '2025-05-19 17:05:45', 'Sympathy & Condolence ', 25, 4.8, '5 to 7 days'),
(8, 'Hyacinth Bouquet', 'Hyacinths are known for their beautiful clustered petals and enchanting scent. \r\nOur Hyacinth Flower Bouquet is a fragrant and elegant arrangement, perfect for expressing deep emotions such as love, sincerity, or remembrance. \r\nAvailable in soft pastel shades like lavender, pink, and white, each bouquet is carefully wrapped in soft mesh or paper with optional fillers. \r\nIdeal for birthdays, anniversaries, or simply to brighten someone’s day with its sweet aroma.', 1300.00, 'Hyacinth.jpg', '', '2025-05-19 17:05:45', 'Spring & Seasonal Flowers ', 25, 4.5, '3 to 5 days'),
(9, 'Viburnum Bouquet', 'Viburnum flowers are loved for their rounded, fluffy clusters and fresh, garden-like charm. Often found in soft green or white shades,\r\n our Viburnum Flower Bouquet brings elegance and a touch of nature’s serenity. This bouquet works beautifully on its own or paired with \r\n roses and other blooms, making it perfect for weddings, home décor, or sophisticated gifts. Wrapped in kraft, mesh, or linen-style paper \r\n for a refined finish.', 1100.00, 'Viburnum.jpg', '', '2025-05-19 17:05:45', 'Filler & Greenery Bouquets', 15, 4.7, '4 to 6 days'),
(10, 'Hydrangea Bouquet', ' Hydrangeas are known for their large, cloud-like blooms and romantic pastel colors. \r\n Our Hydrangea Flower Bouquet features carefully arranged stems in shades of blue, pink, white, or purple, wrapped in soft paper or mesh with \r\n your choice of ribbons or fillers. These blooms symbolize grace, beauty, and heartfelt emotions, making them ideal for anniversaries, weddings, \r\n graduations, or as a charming centerpiece for any special occasion.', 1300.00, 'Hydrangea.jpg', '', '2025-05-19 17:05:45', 'Weddings & Anniversaries', 40, 4.8, '3 to 5 days'),
(11, 'Lavender Bouquet', 'Lavender is cherished for its calming fragrance and rustic beauty. Our Lavender Flower Bouquet features dried or fresh sprigs of authentic lavender, \r\n carefully bundled and wrapped in kraft paper, mesh, or linen-style wrap. Perfect for relaxation, gifting, or home décor, this bouquet brings a gentle \r\n scent and elegant countryside charm to any space. Ideal for birthdays, wellness gifts, or as a thoughtful token of care.', 950.00, 'Lavender.jpg', '', '2025-05-19 17:05:45', 'Aromatherapy & Wellness', 30, 4.7, '5 to 7 days'),
(12, 'Spider Lily Bouquet', 'Graceful and striking, the Spider Lily flower bouquet exudes elegance with its long, slender petals and unique, spidery appearance. Featuring vivid blooms in shades of red, white, or pink, this bouquet makes a bold and exotic statement. Symbolizing rebirth, farewell, and passion in various cultures, the Spider Lily is often chosen for meaningful occasions. Arranged with complementary greenery and wrapped in premium floral paper or rustic fabric, this bouquet offers both dramatic beauty and thoughtful sentiment. Perfect for gifting or for adding a touch of sophistication to any space', 1400.00, 'Spider.jpg', 'Rare', '2025-05-19 17:05:45', 'Sympathy & Memorial', 80, 7.9, ' 3 to 5 days');

-- --------------------------------------------------------

--
-- Table structure for table `product_add_ons`
--

CREATE TABLE `product_add_ons` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `add_on_name` varchar(100) NOT NULL,
  `add_on_price` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_add_ons`
--

INSERT INTO `product_add_ons` (`id`, `product_id`, `add_on_name`, `add_on_price`) VALUES
(1, 1, 'Boutonniere', 70.00),
(2, 1, 'Bridesmaid Mini Bouquet', 50.00),
(3, 1, 'Ribbon Wrap Upgrade', 60.00),
(4, 2, 'Get well soon Balloon', 150.00),
(5, 2, 'Stuffed Toy', 250.00),
(6, 2, 'Fruit or Snack Basket', 500.00),
(7, 3, 'Happy Birthday Balloon', 150.00),
(8, 3, 'chocolate Box', 300.00),
(9, 3, 'Mini Birthday Cake', 500.00),
(10, 4, 'Sympathy Card with Message', 50.00),
(11, 4, 'Scented Candle', 200.00),
(12, 4, 'White Flower Stand Upgrade', 800.00),
(13, 5, 'Elegant Vase Upgrade', 800.00),
(14, 5, 'Signature Scented Candle', 500.00),
(15, 5, 'Premuim Wine or Champagne', 1000.00),
(16, 6, 'Small Greeting Card', 30.00),
(17, 6, 'Mug with Quote/Design', 150.00),
(18, 6, 'Ribbon Wrap Upgrade', 200.00),
(19, 7, 'Memorial Candle', 150.00),
(20, 7, 'Sympathy Card with Envelope', 50.00),
(21, 7, 'White Floral Stand Upgrade', 800.00),
(22, 8, 'Decorative Basket or Crate', 300.00),
(23, 8, 'Scented Sachets or Potpourri', 150.00),
(24, 8, 'Mini Succulent Pot', 200.00),
(25, 9, 'Eco-Friendly Kraft Wrap', 100.00),
(26, 9, 'Glass Jar or Rustic Vase', 300.00),
(27, 9, 'Leafy Table Card or Tag', 50.00),
(28, 10, 'Personalized Ribbon or Tag', 70.00),
(29, 10, 'Elegant Keepsake Box', 500.00),
(30, 10, 'Jelwelry Surprise', 700.00),
(31, 11, 'Essential Oil Roll-On', 200.00),
(32, 11, 'Herbal Bath Salt or Soak', 250.00),
(33, 11, 'Soy or Beeswax  Scented Candle', 300.00),
(34, 12, ' Memorial Message Card', 50.00),
(35, 12, 'Framed Prayer or Poem', 300.00),
(36, 12, 'White or Wooden Flower Stand', 800.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `address`, `created_at`) VALUES
(1, 'Lovely Mae D. Pureza', 'mae@gmail.com', 'pepsi', '09755913620', 'brgy2.mataasnakahoy, Batangas', '2025-05-23 01:49:44'),
(2, 'Nils', 'Mikkel@gmail.com', '$2y$10$60Iin7yQPCbnfeZ9NHzDC./LVTtoI/4s5xqLcx.H7d5GkNs3/qSpm', '12345678910', 'lodlod', '2025-05-27 04:57:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `cart_item_addons`
--
ALTER TABLE `cart_item_addons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_item_id` (`cart_item_id`),
  ADD KEY `add_on_id` (`add_on_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_add_ons`
--
ALTER TABLE `product_add_ons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart_item_addons`
--
ALTER TABLE `cart_item_addons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `product_add_ons`
--
ALTER TABLE `product_add_ons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `cart` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `cart_item_addons`
--
ALTER TABLE `cart_item_addons`
  ADD CONSTRAINT `cart_item_addons_ibfk_1` FOREIGN KEY (`cart_item_id`) REFERENCES `cart_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_item_addons_ibfk_2` FOREIGN KEY (`add_on_id`) REFERENCES `product_add_ons` (`id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_add_ons`
--
ALTER TABLE `product_add_ons`
  ADD CONSTRAINT `product_add_ons_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
