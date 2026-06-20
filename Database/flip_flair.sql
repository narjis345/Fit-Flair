-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 03, 2025 at 10:16 AM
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
-- Database: `flip_flair`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `original_price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `img2` varchar(40) DEFAULT NULL,
  `img3` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `name`, `description`, `original_price`, `image`, `img2`, `img3`) VALUES
(1, 'GRAPHIC TEE', 'Crafted from soft cotton, this tee features subtle scattered graphics on the front for an understated, everyday statement.', 2999.00, 'p1.webp', 'p1-2.webp', 'p1-3.webp'),
(2, 'BOXY FIT', 'Boxy fit contrast panel tee in cotton, featuring translucent breathable panels on the front, back, sleeves, and sides. V neckline with a statement print on the back.\r\n', 3299.00, 'p2.webp', 'p2-2.webp', 'p2-3.webp'),
(3, 'GRAPHIC TEE', 'Rust colored graphic tee crafted from soft cotton, featuring a bold, eye-catching graphic print on the front.', 2999.00, 'p3.webp', 'p3-2.webp', 'p3-3.webp'),
(4, 'GRAPHIC TEE', 'Charcoal colored graphic tee crafted from soft cotton, featuring a bold, eye-catching graphic print on the front.', 2999.00, 'p4.webp', 'p4-2.webp', 'p4-3.webp'),
(5, 'ENZYME WASH BOXY FIT TEE', 'Grey enzyme wash boxy fit tee crafted from cotton, featuring a plain design with distressed detailing on the hemline and neckline for a relaxed, worn-in look.', 2999.00, 'p5.webp', 'p5-2.webp', 'p5-3.webp'),
(6, 'GRAPHIC TEE', 'This regular fit cotton tee keeps the front clean and simple, while the back features bold black graphic text.', 2699.00, 'p6.webp', 'p6-2.webp', 'p6-3.webp'),
(7, 'WASHED EFFECT BOXY FIT TEE', 'This boxy-fit cotton tee features a washed gradient that fades from beige to grey, finished with a black graphic text print on the front.', 3299.00, 'p7.webp', 'p7-2.webp', 'p7-3.webp'),
(8, 'BOXY FIT GRAPHIC TEE', 'A boxy-fit cotton tee in off-white, featuring a minimalist plant silhouette graphic on the back and a clean, plain front.', 1819.00, 'p8.webp', 'p8-2.webp', 'p8-3.webp'),
(9, 'GRAPHIC TEE', 'Made from soft cotton with understated black prints on the front and back. Just the right touch of graphic without going overboard.', 1889.00, 'p9.webp', 'p9-2.webp', 'p9-3.webp'),
(10, 'TEXTURED STRIPED TEE', 'This muted green cotton tee keeps it sharp with bold black vertical stripes and a ribbed neckline. The textured fabric gives it structure while keeping the vibe easy and versatile.', 3299.00, 'p10.webp', 'p10-2.webp', 'p10-3.webp');

-- --------------------------------------------------------

--
-- Table structure for table `women`
--

CREATE TABLE `women` (
  `product_id` int(11) NOT NULL,
  `name` varchar(40) NOT NULL,
  `description` varchar(400) NOT NULL,
  `original_price` int(11) NOT NULL,
  `image` varchar(40) NOT NULL,
  `img2` varchar(40) NOT NULL,
  `img3` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `women`
--

INSERT INTO `women` (`product_id`, `name`, `description`, `original_price`, `image`, `img2`, `img3`) VALUES
(11, 'BOX FIT TEE', 'Light pink cotton tee featuring a boxy cut with oversized wide sleeves and a straight hem. Clean finish with a boxy fit.', 2999, 'p11.webp', 'p11-2.webp', 'p11-3.webp'),
(12, ' BOX FIT TEE', 'Light pink cotton tee featuring a boxy cut with oversized wide sleeves and a straight hem. Clean finish with a boxy fit.', 3999, 'p12.webp', 'p12-2.webp', 'p12-3.webp'),
(13, 'TEXTURED BUTTON DOWN SHIRT', 'Sheer and weightless, this beige shirt is cut from a textured synthetic blend with wide sleeves and tonal buttons. It hangs loose with just enough structure to dress up or down.', 3299, 'p13.webp', 'p13-2.webp', 'p13-3.webp'),
(14, 'STRIPED SHIRT WITH COLLAR DETAIL', 'Made from crisp cotton, this white shirt features an all-over blue stripe pattern, full-length wide sleeves, and a subtle collar detail for a fresh, easygoing look.', 3999, 'p14.webp', 'p14-2.webp', 'p14-3.webp'),
(15, 'OVERSIZED BUTTON DOWN SHIRT', 'In a soft teal hue, this oversized shirt is crafted from a cotton-synthetic blend and features wide sleeves, matching buttons, and a flowy silhouette', 3299, 'p15.webp', 'p15-2.webp', 'p15-3.webp'),
(16, 'STRIPED KIMONO TOP', 'Crafted from breathable cotton, this kimono-style top features an all-over stripe pattern in a bold contrast, blending comfort with a unique silhouette.', 3999, 'p16.webp', 'p16-2.webp', 'p16-3.webp'),
(17, 'OVERSIZED TEE', 'This black cotton tee features a roomy cut and wide sleeves for a relaxed fit that works on or off duty.', 2999, 'p17.webp', 'p17-2.webp', 'p17-3.webp'),
(18, 'GRAPHIC REGULAR TEE', 'This olive cotton tee features a comfortable regular fit with a discreet graphic printed on the left front, perfect for a low-key, stylish look.', 3999, 'p18.webp', 'p18-2.webp', 'p18-3.webp'),
(19, 'PRINTED TOP', 'Made from a lightweight, flowy fabric, this beige and black top features an all-over leafy print, soft puff sleeves, and white button detailing.', 2999, 'p19.webp', 'p19-2.webp', 'p19-3.webp'),
(20, 'DENIM TOP', 'Made from cotton denim in a charcoal tone, this top features a single snap button placket, a chest pocket on the left side, and full length sleeves.\r\n', 2699, 'p20.webp', 'p20-2.webp', 'p20-3.webp');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
