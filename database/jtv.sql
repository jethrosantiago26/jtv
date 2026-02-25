-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2025 at 05:10 AM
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
-- Database: `jtv`
--

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `category` enum('General','Product Issue','Feature Request','Billing','Other') NOT NULL,
  `message` text NOT NULL,
  `submitted_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `category`, `message`, `submitted_at`) VALUES
(5, 'asdasd', 'asdsad@asdasdas.com', 'Billing', 'asdasdasdasd', '2025-03-20 11:57:32'),
(6, 'oto', 'oto@gmail.com', 'Feature Request', 'kakpoy ba', '2025-03-20 15:19:48'),
(7, 'asdsa', 'admin@admin.com', 'General', 'asdsadasdas', '0000-00-00 00:00:00'),
(8, 'jayson', 'ASDASDAS@GMAIL.COM', 'General', '1232131sadsadsad', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `delivery_time` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `total_price`, `order_date`, `total_amount`, `payment_method`, `delivery_time`, `created_at`, `user_id`, `status`) VALUES
(14, '', 0.00, '2025-03-19 10:55:52', 134999.99, 'COD', '0000-00-00 00:00:00', '2025-03-19 10:55:52', 3, 'Completed'),
(15, '', 0.00, '2025-03-19 13:15:35', 289999.99, 'COD', '0000-00-00 00:00:00', '2025-03-19 13:15:35', 3, 'Completed'),
(16, '', 0.00, '2025-03-19 13:16:56', 554999.97, 'COD', '0000-00-00 00:00:00', '2025-03-19 13:16:56', 3, 'Completed'),
(17, '', 0.00, '2025-03-19 13:17:28', 429999.99, 'COD', '0000-00-00 00:00:00', '2025-03-19 13:17:28', 3, 'Completed'),
(18, '', 0.00, '2025-03-19 13:17:57', 199999.99, 'COD', '0000-00-00 00:00:00', '2025-03-19 13:17:57', 3, 'Completed'),
(19, '', 0.00, '2025-03-19 13:18:40', 629999.98, 'COD', '0000-00-00 00:00:00', '2025-03-19 13:18:40', 3, 'Completed'),
(20, '', 0.00, '2025-03-19 13:20:30', 154999.99, 'COD', '0000-00-00 00:00:00', '2025-03-19 13:20:30', 3, 'Completed'),
(21, '', 0.00, '2025-03-19 13:20:49', 309999.98, 'COD', '0000-00-00 00:00:00', '2025-03-19 13:20:49', 3, 'Completed'),
(22, '', 0.00, '2025-03-20 02:08:33', 79999.99, 'COD', '0000-00-00 00:00:00', '2025-03-20 02:08:33', 3, 'Completed'),
(23, '', 0.00, '2025-03-20 03:56:52', 134999.99, 'COD', '0000-00-00 00:00:00', '2025-03-20 03:56:52', 3, 'Pending'),
(24, '', 0.00, '2025-03-20 07:14:54', 134999.99, 'COD', '0000-00-00 00:00:00', '2025-03-20 07:14:54', 1, 'Completed'),
(25, '', 0.00, '2025-03-20 08:06:05', 79999.99, 'COD', '0000-00-00 00:00:00', '2025-03-20 08:06:05', 4, 'Pending'),
(26, '', 0.00, '2025-03-20 08:06:45', 129999.99, 'COD', '0000-00-00 00:00:00', '2025-03-20 08:06:45', 4, 'Completed'),
(27, '', 0.00, '2025-05-07 03:17:59', 369999.96, 'COD', '0000-00-00 00:00:00', '2025-05-07 03:17:59', 3, 'Pending'),
(28, '', 0.00, '2025-05-08 06:20:42', 7999.99, 'COD', '0000-00-00 00:00:00', '2025-05-08 06:20:42', 3, 'Completed'),
(29, '', 0.00, '2025-05-09 16:45:52', 79999.99, 'COD', '0000-00-00 00:00:00', '2025-05-09 16:45:52', 3, 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `item_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `category` enum('Laptop','Desktop','Monitor','Accessories','Peripherals') NOT NULL DEFAULT 'Laptop',
  `RAM` enum('8GB','16GB','32GB','64GB','128GB') NOT NULL DEFAULT '8GB',
  `stock` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `name`, `price`, `image`, `description`, `category`, `RAM`, `stock`) VALUES
(1, 'ASUS TUF A14 14\" WQXGA 165Hz Gaming Laptop R9-HX370 32GB RAM 2TB SSD RTX 4060', 79999.99, 'image1.jpg', 'ASUS TUF A14 14\" 2.5K WQXGA 165Hz Gaming Laptop AMD Ryzen AI 9 HX 370 AMD xDNA NPU 32GB RAM 2TB SSD NVIDIA GeForce RTX 4060 Jaeger Gray Jump right into the action with the TUF Gaming A14. Leverage the full gaming performance of Windows 11, an AMD Ryzen AI 9 HX 170 processor, and an NVIDIA GeForce RTX 4060 laptop GPU with a dedicated MUX switch. Stream and multitask with ease thanks to 32GB of blisteringly fast LPDDR5X and 2TB of PCIe Gen 4.0 SSD. As a TUF Gaming Laptop, this laptop ensures peak peak performance even in extreme conditions. Ready for Anything Jump straight into the action with Windows 11, an AMD Ryzen AI 9 HX 370, and NVIDIA GeForce RTX 4060 Laptop GPU.', 'Laptop', '32GB', 1),
(2, 'MSI Thin A15 Gaming Laptop 15.6\"AMD Ryzen 9 8945HS 64GB RAM,2TB SSD WIN11 P', 129999.99, 'image2.jpg', 'Unleash high-performance gaming and productivity with the MSI Thin A15 Gaming Laptop. Powered by the AMD Ryzen 9 8945HS processor, this laptop delivers exceptional speed and efficiency for gaming, content creation, and multitasking.64GB of RAM and a 2TB SSD, experience lightning-fast load times and seamless performance, whether you\'re gaming or handling intensive workloads.', 'Laptop', '64GB', 0),
(3, 'MSI Katana A17 AI B8V Katana A17 AI B8VE-896US 17.3\" Gaming Notebook - Full HD ', 68999.99, 'image3.jpg', 'Step into the world of cutting-edge gaming with the MSI Katana A17 AI B8V. Designed for gamers and power users, this 17.3” Full HD Gaming Notebook delivers immersive visuals and high-speed performance. Whether you\'re battling opponents or creating content, the AI-enhanced hardware ensures seamless gameplay and multitasking.', 'Laptop', '32GB', 1),
(4, 'HP OmniBook Ultra 14\" 2.2K Touch - Ryzen AI 9 375 - 32GB RAM - 2TB SSD', 59999.90, 'image4.jpg', 'Experience next-level performance with the HP OmniBook Ultra 14\", a powerhouse designed for professionals, creators, and multitaskers. Equipped with Ryzen AI 9 375, 32GB RAM, and a 2TB SSD, this laptop delivers lightning-fast speeds, seamless multitasking, and AI-driven optimizations for an enhanced user experience.', 'Laptop', '32GB', 1),
(5, 'ASUS ROG Strix G17 144HZ, RTX 4070 with Windows 11', 134999.99, 'image5.jpg', 'Dominate you way with ROG', 'Laptop', '32GB', 1),
(6, 'Lenovo Slim 7 ProX 14ARH7 14.5\" (1TB SSD, AMD Ryzen 9 6900HS, 3.30GHz, 32GB RAM, NVIDIA GeForce RTX ', 119999.99, 'image6.jpg', 'Experience cutting-edge performance with the Lenovo Slim 7 ProX 14ARH7, a sleek and powerful 14.5-inch laptop designed for professionals, creators, and gamers alike. Powered by the AMD Ryzen 9 6900HS processor (3.30GHz, up to 4.9GHz Max Boost), this laptop delivers exceptional speed and responsiveness.', 'Laptop', '32GB', 3),
(7, 'ASUS ProArt PX13, AMD Ryzen AI 9 HX 370/GeForce 4050, 1TB SSD, 32GB RAM', 142999.99, 'image7.jpg', 'The ASUS ProArt PX13 is a high-performance creator laptop designed for professionals who demand power, precision, and portability. With an AMD Ryzen AI 9 HX 370 processor, this machine delivers exceptional performance for content creation, 3D rendering, and video editing.', 'Laptop', '32GB', 7),
(8, '2025 MSI 15.6\" Thin15 Laptop:AMD Ryzen 9 8945HS,RTX 4060,16GB DDR5,4TB SSD', 129999.99, 'image8.jpg', 'The MSI Thin15 (2025 model) is a cutting-edge gaming and productivity laptop, designed for users who need both performance and portability. Powered by the AMD Ryzen 9 8945HS processor, it delivers blazing-fast speeds for multitasking, gaming, and professional workloads.\r\n\r\nEquipped with an NVIDIA GeForce RTX 4060 GPU, this laptop supports real-time ray tracing and AI-enhanced graphics, making it perfect for gaming, 3D rendering, and content creation. With support for 16 GB DDR5 RAM, you can experience seamless multitasking and extreme performance.', 'Laptop', '16GB', 9),
(9, 'Asus ROG Flow X13 13 in Ryzen 9 32GB RAM 1TB SSD GeForce RTX 4070 Gaming Laptop - (GV302XI-MU002W)', 140000.99, 'image9.jpg', 'The Asus ROG Flow X13 is a high-performance 13-inch gaming laptop, designed for gamers and creators who demand power in a compact and portable form factor. Equipped with the AMD Ryzen 9 processor, this laptop delivers exceptional speed and efficiency for gaming, streaming, and multitasking.\r\n\r\nFeaturing an NVIDIA GeForce RTX 4070 GPU, the ROG Flow X13 supports ray tracing, AI-enhanced graphics, and high frame rates, making it perfect for gaming and creative work. The 13-inch display offers stunning visuals with high refresh rates and vivid colors, ensuring an immersive experience.\r\n\r\nWith 32GB RAM and a 1TB SSD, you get seamless multitasking and lightning-fast load times, allowing you to run demanding applications and store all your files with ease. The 360-degree hinge design adds flexibility, enabling you to use it in laptop, tent, stand, or tablet mode.', 'Laptop', '32GB', 2),
(10, 'ASUS ROG Zephyrus G16 16\" OLED QHD 240Hz Gaming Laptop - Intel Core Ultra 9 4090 64GB', 199999.99, 'image10.jpg', 'The ASUS ROG Zephyrus G16 is a high-performance gaming and creator laptop that blends powerful hardware, stunning visuals, and ultra-sleek design for an unparalleled experience.\r\n\r\nDominate every challenge with the ASUS ROG Zephyrus G16 – The Ultimate Blend of Power, Precision, and Portability!\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', 'Laptop', '64GB', 2),
(11, 'ASUS ROG Zephyrus GX650 16\"Gaming Laptop Ryzen 9 7945HX ,RTX 4090, 1TB SSD, 32GB', 109999.99, 'image11.jpg', 'MSI Stealth 15M for ultra-thin gaming performance.', 'Laptop', '16GB', 6),
(12, 'Vector A18 HX A9W NVIDIA GeForce RTX 5080 18\" QHD+ Laptop 32GB RAM 1TB PRESALE', 289999.99, 'image12.jpg', 'Experience next-generation gaming and performance with the Vector A18 HX A9W, featuring the powerful NVIDIA GeForce RTX 5080 GPU and cutting-edge processing technology. Built for high-performance gaming, content creation, and AI workloads, this 18\" QHD+ laptop is designed to deliver ultra-smooth gameplay, stunning visuals, and seamless multitasking.', 'Laptop', '32GB', 6),
(13, 'SHARK X - Intel Core i7-14700F processor, NVIDIA RTX 4070 Ti Super GPU, 64GB of DDR5 RAM, and a 2TB ', 429999.99, 'image13.jpg', 'a powerhouse built for serious gamers, streamers, and creative professionals. Featuring top-tier hardware and a sleek, high-performance design, this desktop ensures seamless multitasking, ultra-fast load times, and exceptional graphics.', 'Desktop', '64GB', 2),
(14, 'Akko Glass Gaming Mouse Pad 500mm x 400mm FPS Game Special Tempered Glass Mouse Pad for Speed and Pr', 7999.99, 'image14.jpg', 'Experience unmatched speed and precision with the Akko Glass Gaming Mouse Pad, designed for FPS gamers and professionals who demand ultra-smooth glide and consistent tracking. Crafted with premium tempered glass, this large 500mm x 400mm mouse pad offers a seamless, low-friction surface to enhance aim accuracy and responsiveness in competitive play.', 'Peripherals', '', 3),
(15, 'VR3000', 154999.99, 'image15.jpg', 'The Final VR3000 is a high-performance in-ear monitor (IEM) designed specifically for gaming, virtual reality (VR), and immersive cinematic experiences. Engineered with Final Audio\'s advanced sound tuning, the VR3000 delivers precise spatial positioning, deep bass, and clear mids to enhance in-game awareness and realism.', 'Peripherals', '', 2),
(16, 'Empire Ears VALKYRIE MKII In-Ears', 159999.99, 'image16.jpg', 'The Empire Ears VALKYRIE MKII is a high-performance hybrid in-ear monitor engineered for powerful bass, clear mids, and extended treble. Featuring a Tribrid driver system—combining 1 Dynamic Driver (DD), 1 Balanced Armature (BA), and 1 Electrostatic (EST) driver—the Valkyrie MKII delivers an electrifying, high-resolution sound signature tailored for audiophiles, musicians, and professionals.', 'Peripherals', '', 2),
(17, 'Moondrop Variations Earphone 1DD+2BA+2EST Tribrid Technology in-Ear Monitor with Interchangeable Cab', 25999.99, 'image17.jpg', 'Gigabyte AERO 16 OLED creator laptop with RTX 4070.', 'Peripherals', '', 5),
(18, 'MelGeekMADE68', 6599.99, 'image18.jpg', 'The MADE68 is a premium compact 65% mechanical keyboard, designed for enthusiasts and competitive gamers who demand top-tier performance, durability, and a sleek aesthetic.', 'Peripherals', '', 10),
(19, 'VXE Mad R Major+', 3599.99, 'image19.jpg', 'The VXE Mad R Major+ is a premium lightweight wireless gaming mouse, designed for precision, speed, and comfort. Built for competitive esports players, it features cutting-edge technology, an ergonomic shape, and an ultra-responsive sensor for flawless tracking.', 'Peripherals', '', 12),
(20, 'Ninjutso Sora V2', 9999.99, 'image20.jpg', 'The Ninjutso Sora V2 is a next-generation ultralight wireless gaming mouse designed for speed, precision, and comfort. Built for competitive gamers, it combines a featherlight design, top-tier sensor performance, and an ergonomic shape that enhances grip and control.', 'Peripherals', '', 7),
(21, 'Pwnage StormBreaker', 10999.99, 'image21.jpg', 'The Pwnage StormBreaker is a high-performance gaming mouse engineered for speed, precision, and durability. Crafted from aerospace-grade magnesium alloy, it delivers an ultra-lightweight yet sturdy design, ensuring effortless control and lightning-fast flicks.', 'Peripherals', '', 3),
(22, 'Finalmouse UltralightX ', 9999.99, 'image22.jpg', 'The Finalmouse UltralightX redefines speed, precision, and comfort in competitive gaming. Engineered with cutting-edge wireless technology and an ultra-lightweight design, the UltralightX ensures seamless control, making it the perfect choice for professional and high-performance gamers.', 'Peripherals', '', 2),
(24, 'Razer Viper Mini Signature Edition', 11999.99, 'image23.jpg', '', 'Peripherals', '', 5),
(25, 'Logitech G Pro X Superlight Wireless Gaming Mouse', 8999.99, 'image24.jpg', 'Ultra-lightweight wireless gaming mouse with HERO 25K sensor.', 'Peripherals', '', 10),
(26, 'Wooting 60HE', 14999.99, 'image25.jpg', 'The Wooting 60HE is a high-performance 60% analog mechanical keyboard, built for competitive gamers and enthusiasts who demand precision, speed, and customizability.\r\n\r\nDominate every game with precision and speed – the Wooting 60HE is the future of mechanical keyboards!\r\n\r\n', 'Peripherals', '', 8),
(27, 'SteelSeries Arctis Nova Pro Wireless Headset', 17999.99, 'image26.jpg', 'High-fidelity gaming headset with AI noise cancellation and dual wireless.', 'Peripherals', '', 6),
(28, 'Wooting 80HE', 24999.99, 'image27.jpg', 'The Wooting 80HE is a high-performance TKL (Tenkeyless) keyboard featuring full analog input, Rapid Trigger, and unparalleled customization, designed for competitive gamers and professionals alike.\r\n\r\n Take control of your gameplay with the Wooting 80HE – the future of precision and speed!', 'Peripherals', '8GB', 15),
(29, 'ROG Falchion Ace HFX | Gaming keyboards', 9999.99, 'image28.jpg', 'ROG Falchion Ace HFX a bonified Magnetic Keyboard that would demolish any game.', 'Peripherals', '', 7),
(30, 'HyperX Cloud III Wireless Gaming Headset', 10999.99, 'image29.jpg', 'HyperX Cloud III wireless headset with 300-hour battery life.', 'Peripherals', '', 5),
(31, 'Drunkdeer G65', 6999.99, 'image30.jpg', 'Drunkdeer 65% Magnetic Keyboard', 'Peripherals', '', 4),
(32, 'Logitech G733 LIGHTSPEED Wireless Headset', 11499.99, 'image31.jpg', 'Wireless gaming headset with customizable LIGHTSYNC RGB.', 'Peripherals', '', 9),
(33, 'Razer Viper V2 Pro Wireless Gaming Mouse', 8999.99, 'image32.jpg', 'Razer Viper V2 Pro with Focus Pro 30K optical sensor and lightweight design.', 'Peripherals', '8GB', 12),
(34, 'WLmouse Beast X ', 14999.99, 'image33.jpg', 'The WLmouse Beast X is a cutting-edge wireless gaming mouse designed for high-performance gaming. Engineered for speed, precision, and comfort, it features an ultra-lightweight honeycomb shell, customizable RGB lighting, and a high-DPI optical sensor for pinpoint accuracy.', 'Peripherals', '', 6);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `img` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `location`, `password`, `img`, `created_at`) VALUES
(1, 'jayson', 'jaysonvelascowp@gmail.com', 'Libertad', '12345', NULL, '2025-03-18 01:54:14'),
(2, 'test', 'asdfasd@asdas.com', NULL, '81dc9bdb52d04dc20036dbd8313ed055', NULL, '2025-03-18 03:49:13'),
(3, 'jet', 'jethrosantiago26@gmail.com', NULL, '81dc9bdb52d04dc20036dbd8313ed055', NULL, '2025-03-19 06:32:34'),
(4, 'user1', 'user1@gmail.com', NULL, '81dc9bdb52d04dc20036dbd8313ed055', NULL, '2025-03-20 08:05:07'),
(5, 'ASDASD', 'ASDASDAS@GMAIL.COM', NULL, '81dc9bdb52d04dc20036dbd8313ed055', NULL, '2025-05-07 03:23:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`name`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
