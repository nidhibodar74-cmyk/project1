-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 25, 2025 at 02:01 PM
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
-- Database: `beauty_emporium`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `rating` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `message`, `created_at`, `rating`) VALUES
(6, 'Disha Tejani', 'disha@gmail.com', 'weldone', '2025-07-12 18:50:17', 3),
(7, 'nidhi bodar', 'nidhibodar@gmail.com', 'weldone', '2025-07-12 19:11:37', 3);

-- --------------------------------------------------------

--
-- Table structure for table `orderd`
--

CREATE TABLE `orderd` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `total_price` varchar(500) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `total` varchar(500) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `phone`, `address`, `total`, `order_date`, `quantity`) VALUES
(10, 'shivam patel', '4564567897', 'qwe', '1300', '2025-07-01 19:32:58', 13),
(11, 'shivam patel', '4564567897', 'qwe', '1300', '2025-07-01 19:33:34', 13),
(12, 'shivam patel', '8734877645', 'qwe', '400', '2025-07-01 19:35:39', 2),
(13, 'disha tejani', '8989897654', 'varachaa, surat', '800', '2025-07-12 18:49:42', 4),
(14, 'nidhi bodar', ' 5656567878', 'hirabag surat', '139', '2025-07-12 19:10:22', 1);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `brand` varchar(150) NOT NULL,
  `price` varchar(150) NOT NULL,
  `category` varchar(150) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `subcategory` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `brand`, `price`, `category`, `image`, `description`, `subcategory`) VALUES
(2, 'Dove Shampoo', 'Dove', '499', 'Hair Care', 'dove shampoo.jpg', '', 'Shampoo'),
(5, 'Clinic Plus Shampoo', 'Clinic Plus', '300', 'Hair Care', 'clinicplus shampoo.jpg', '', 'Shampoo'),
(6, 'Lux Shampoo', 'Lux', '200', 'Hair Care', 'lux shampoo.jpg', '', 'Shampoo'),
(7, 'Dove lotion', 'Dove', '200', 'Baby Care', 'dove.jpg', '', 'lotion'),
(8, 'jonsons lotion', 'jonsons', '150', 'Baby Care', 'jonsons.jpg', '', 'lotion'),
(9, 'himalaya lotion', 'Himalaya', '190', 'Baby Care', 'himalya.jpg', '', 'lotion'),
(10, 'plum lotion ', 'pulm', '120', 'Baby Care', 'plum.jpg', '', 'lotion'),
(11, 'dabur lotion ', 'dabur', '200', 'Baby Care', 'dabur.jpg', '', 'lotion'),
(12, 'mee mee lotion', 'mee mee', '140', 'Baby Care', 'mee mee.jpg', '', 'lotion'),
(14, 'mamaearth', 'Mamaearth lotion', '250', 'Baby Care', 'mamaearth.jpg', '', 'lotion'),
(16, 'Bajaj ALmond Hair oil', 'Bajaj', '250', 'Hair Care', 'Bajaj Almond.png', '', 'oils'),
(17, 'BlueHeaven Blush', 'BlueHEaven', '190', 'Makeup', 'bluehevean.jpg', '', 'blush-contour'),
(18, 'Blush', 'Blush', '100', 'Makeup', 'blush.jpg', '', 'blush-contour'),
(19, 'mamaearth oil', 'Mamaearth ', '250', 'Hair Care', 'Mamaearth.png', '', 'oils'),
(20, 'Parachute oil', 'Parachute', '80', 'Hair Care', 'Parachute.png', '', 'oils'),
(21, 'Nivea BodyWash', 'Nivea', '190', 'Bath & Shower', 'Bath & Shower/bodywash/nivea.jpg', '', 'bodywash'),
(22, 'Plum BodyLotion', 'Pulm', '80', 'Bath & Shower', 'Bath & Shower/bodywash/plum.jpg', '', 'bodywash'),
(23, 'Santoor BodyWash', 'Santoor', '149', 'Bath & Shower', 'Bath & Shower/bodywash/santoor.jpg', '', 'bodywash'),
(24, 'Dove Bodywash', 'Dove', '399', 'Bath Shower', 'dove.jpg', '', 'bodywash'),
(25, 'Lux BodyWash', 'Lux', '299', 'Bath Shower', 'lux combo.jpeg', '', 'bodywash'),
(26, 'Himalya Bodywash', 'Himalya', '199', 'Bath Shower', 'himalya.jpg', '', 'bodywash'),
(27, 'Atarstory Attar', 'Atarstory ', '500', 'Fragrances', 'atarstory.jpg', '', 'Attars'),
(28, 'Isak Attar', 'Isak ', '200', 'Fragrances', 'isak.png', '', 'Attars'),
(29, 'B Bodywash', 'B Bodywash', '320', 'Bath Shower', 'bbodywash.jpg', '', 'bodywash'),
(30, 'BodyShope Scrubs', 'BodyShope', '199', 'Bath Shower', 'bodyshop.jpg', '', 'scrubs'),
(31, 'Ghar scrub', 'Ghar', '199', 'Bath Shower', 'ghar.jpg', '', 'scrubs'),
(32, 'mamaearth scrub', 'Mamaearth', '139', 'Bath Shower', 'mamaearth.jpg', '', 'scrubs'),
(35, 'caffene scrub', 'Caffene', '149', 'Bath Shower', 'caffene.jpg', '', 'scrubs'),
(36, 'BodyWise Scrubs', 'BodyWise', '299', 'Bath Shower', 'bodywise.jpg', '', 'scrubs'),
(37, 'Dove Scrub', 'Dove', '200', 'Bath Shower', 'dove.jpg', '', 'scrubs'),
(38, 'wow scrub', 'Wow', '149', 'Bath Shower', 'wow.jpg', '', 'scrubs'),
(39, 'Skinpot scrub', 'Skintop', '299', 'Bath Shower', 'Bath Shower/scrubs/skinpot.jpg', '', 'scrubs'),
(40, 'Ras scrub', 'Ras', '340', 'Bath Shower', 'Bath Shower/scrubs/ras.jpg', '', 'scrubs'),
(41, 'dabur lotion ', 'dabur', '250', 'Baby Care', 'Baby Care/lotion/dabur.jpg', '', 'lotion'),
(42, 'BabyCare Powder', 'BabyCare', '120', 'Baby Care', 'Baby Care/powder/babycare.jpg', '', 'powder'),
(43, 'jonsons Powder', 'Jonsons', '139', 'Baby Care', 'Baby Care/powder/jonsons.jpg', '', 'powder'),
(44, 'Nextton Powder', 'Nextton', '149', 'Baby Care', 'Baby Care/powder/nextton.jpg', '', 'powder'),
(45, 'Pearldew Powder', 'Pearldew', '220', 'Baby Care', 'Baby Care/powder/pearlduw,jpg.jpg', '', 'powder'),
(46, 'IMC Powder', 'IMC', '90', 'Baby Care', 'Baby Care/powder/imc.jpg', '', 'powder'),
(47, 'Himalya Powder', 'Himalya', '99', 'Baby Care', 'Baby Care/powder/himalya.jpg', '', 'powder'),
(48, 'Frontimage Attar', 'Frontimage', '399', 'Fragrances', 'Fragrances/Attars/attar(Frontimage).jpg', '', 'Attars'),
(49, 'Kashmiri Mask Attar', 'Kashmiri Mask', '199', 'Fragrances', 'Fragrances/Attars/kashmiri musk.png', '', 'Attars'),
(50, 'Menjewell sandlewood Attar', 'Menjewell sandlewood', '299', 'Fragrances', 'Fragrances/Attars/menjewell sandalwood.jpg', '', 'Attars'),
(51, 'Bad Company Nails-accesaries', 'Bad Company', '89', 'Makeup', 'Makeup/nails-accessories/bad company.png', '', 'nails-accessories'),
(53, 'Bblunt Conditionar', 'Bblunt ', '99', 'Hair Care', 'Hair Care/conditioner/bblunt.jpeg', '', 'conditioner'),
(55, 'Lux Soap', 'Lux', '129', 'Bath Shower', 'Bath Shower/soaps/lux.jpg', '', 'soaps'),
(56, 'mamaearth oil', 'Mamaearth ', '149', 'Baby Care', 'Baby Care/shampoos&oils/mamaearth(oil).jpg', '', 'shampoos&oils'),
(57, 'Dove Massage Oil', 'Dove', '250', 'Baby Care', 'Baby Care/soaps&massageoils/dove (oil).jpg', '', 'soaps&massageoils'),
(58, 'Dove Conditionar', 'Dove', '190', 'Hair Care', 'Hair Care/conditioner/dove.jpg', '', 'conditioner'),
(59, 'Matrix Conditionar', 'Matrix', '269', 'Hair Care', 'Hair Care/conditioner/matrix.jpg', '', 'conditioner'),
(60, 'Loreal Conditionar', 'Loreal', '139', 'Hair Care', 'Hair Care/conditioner/loreal conditioner.jpg', '', 'conditioner'),
(61, 'Himalya Conditionar', 'Himalya', '120', 'Hair Care', 'Hair Care/conditioner/himalaya.png', '', 'conditioner'),
(62, 'Nyka Conditionar', 'Nyka', '99', 'Hair Care', 'Hair Care/conditioner/nyka.jpeg', '', 'conditioner'),
(63, 'Pantene Conditionar', 'Pantene', '120', 'Hair Care', 'Hair Care/conditioner/pantene.jpg', '', 'conditioner'),
(64, 'Sunsilk Conditionar', 'Sunsilk', '179', 'Hair Care', 'Hair Care/conditioner/sunsilk.jpeg', '', 'conditioner'),
(65, 'Tresemm Conditionar', 'Tresemm', '139', 'Hair Care', 'Hair Care/conditioner/tresemm.jpeg', '', 'conditioner'),
(66, 'Bare Anatomy Hair Mask', 'Bare Anatomy', '199', 'Hair Care', 'Hair Care/hairmask/Bare Anatomy.png', '', 'hairmask'),
(67, 'Dot & Key Hair Mask', 'Dot & Key', '249', 'Hair Care', 'Dot and Key.png', '', 'hairmask'),
(68, 'Pilgrim Hair Mask', 'Pilgrim', '299', 'Hair Care', 'Hair Care/hairmask/hairmask-ff.jpg', '', 'hairmask'),
(69, 'Khadi Hair Mask', 'Khadi', '160', 'Hair Care', 'Hair Care/hairmask/Khadi.png', '', 'hairmask'),
(70, 'Loreal Hair Mask', 'Loreal', '199', 'Hair Care', 'Hair Care/hairmask/Loreal.jpg', '', 'hairmask'),
(71, 'Mamaearth Hair Mask', 'Mamaearth ', '299', 'Hair Care', 'Hair Care/hairmask/Mamaearth.png', '', 'hairmask'),
(72, 'Mcaffeine Hair Mask', 'Mcaffeine', '230', 'Hair Care', 'Hair Care/hairmask/Mcaffeine.jpg', '', 'hairmask'),
(73, 'Nat Habit Hair MAsk', 'Nat Habit', '300', 'Hair Care', 'Hair Care/hairmask/Nat habit.png', '', 'hairmask'),
(74, 'Plum Hair Mask', 'Plum', '100', 'Hair Care', 'Hair Care/hairmask/Plum.jpg', '', 'hairmask'),
(75, 'Tresemm Hair Mask', 'Tresemm', '200', 'Hair Care', 'Hair Care/hairmask/Tresemme.png', '', 'hairmask'),
(76, 'Wella Hair Mask', 'Wella', '199', 'Hair Care', 'Hair Care/hairmask/Wella.png', '', 'hairmask'),
(77, 'Herbsense Oil', 'Herbsense', '199', 'Hair Care', 'Hair Care/oils/Hrebsense.png', '', 'oils'),
(78, 'Indulekha Oil', 'Indulekha ', '150', 'Hair Care', 'Hair Care/oils/Indulekha.jpg', '', 'oils'),
(79, 'KeshKing Oil', 'KeshKing', '100', 'Hair Care', 'Hair Care/oils/Kesh king.png', '', 'oils'),
(80, 'Khadi Oil', 'Khadi', '180', 'Hair Care', 'Hair Care/oils/Khadi.png', '', 'oils'),
(81, 'Navratn Oil', 'Navratn', '100', 'Hair Care', 'Hair Care/oils/navratna.png', '', 'oils'),
(82, 'WishCare Oil', 'WishCare', '200', 'Hair Care', 'Hair Care/oils/Wishcare.png', '', 'oils'),
(83, 'Wow Oil', 'Wow', '199', 'Hair Care', 'Hair Care/oils/Wow.jpg', '', 'oils'),
(85, 'Arata Serum', 'Arata', '200', 'Hair Care', 'Hair Care/serum/Arata.png', '', 'serum'),
(86, 'Bblunt Serum ', 'Bblunt', '170', 'Hair Care', 'Hair Care/serum/bblunt.jpg', '', 'serum'),
(87, 'Be BodyWise Serum', 'Be BodyWise', '200', 'Hair Care', 'Hair Care/serum/Be Bodywise.jpg', '', 'serum'),
(88, 'Dot & Key Serum ', 'Dot & Key', '199', 'Hair Care', 'Dot and Key.jpg', '', 'serum'),
(89, 'F Serum', 'F', '200', 'Hair Care', 'Hair Care/serum/f-serum.png', '', 'serum'),
(90, 'Justhuman Serum', 'Justhuman', '190', 'Hair Care', 'Hair Care/serum/Justhuman.jpg', '', 'serum'),
(91, 'Khadi Serum', 'Khadi', '189', 'Hair Care', 'Hair Care/serum/Khadi.jpg', '', 'serum'),
(92, 'Livon Serum', 'Livon', '209', 'Hair Care', 'Hair Care/serum/livon.jpeg', '', 'serum'),
(93, 'Loreal Serum', 'Loreal', '80', 'Hair Care', 'Hair Care/serum/Loreal.png', '', 'serum'),
(94, 'Mamaearth Serum', 'Mamaearth', '100', 'Hair Care', 'Hair Care/serum/Mamaearth.png', '', 'serum'),
(95, 'Shikakai Serum', 'Shikakai', '130', 'Hair Care', 'Hair Care/serum/Shikakai.png', '', 'serum'),
(96, 'Vedix Serum', 'Vedix ', '200', 'Hair Care', 'Hair Care/serum/Vedix.jpg', '', 'serum'),
(97, 'Tresemme Shampoo', 'Tresemm', '199', 'Hair Care', 'Hair Care/Shampoo/tresemme shampoo.jpg', '', 'Shampoo'),
(98, 'Head & Shoulder Shampoo', 'Head & Shoulde', '120', 'Hair Care', 'head and shoulder shampoo.jpg', '', 'Shampoo'),
(99, 'Khadi Shampoo', 'Khadi', '130', 'Hair Care', 'Hair Care/Shampoo/khadi shampoo.png', '', 'Shampoo'),
(100, 'Loreal Shampoo', 'Loreal', '150', 'Hair Care', 'Hair Care/Shampoo/loreal shampoo.jpg', '', 'Shampoo'),
(101, 'Sunsilk Shampoo', 'Sunsilk', '100', 'Hair Care', 'Hair Care/Shampoo/sunsilk shampoo.jpg', '', 'Shampoo'),
(102, 'Vatika Shampoo', 'Vatika', '150', 'Hair Care', 'Hair Care/Shampoo/vatika shampoo.jpg', '', 'Shampoo'),
(103, 'Curl Defining Wax and Gel', 'Curl Defining', '190', 'Hair Care', 'Curl defining.jpg', '', 'wax&gel'),
(104, 'Dove Wax and Gel', 'Dove', '130', 'Hair Care', 'Dove.png', '', 'wax&gel'),
(105, 'Khadi Wax  and Gel', 'Khadi', '200', 'Hair Care', 'Khadi.png', '', 'wax&gel'),
(106, 'Tresemm Wax and Gel', 'Tresemm', '100', 'Hair Care', 'Tresseme.jpg', '', 'wax&gel'),
(107, 'MG5 Wax and Gel', 'MG5', '200', 'Hair Care', 'MG5.jpg', '', 'wax&gel'),
(108, 'Nourish Mantra Wax and Gel', 'Nourish Mantra', '300', 'Hair Care', 'Nourish mantra.png', '', 'wax&gel'),
(109, 'Set Wet Gail', 'Set Wet Gel', '190', 'Hair Care', 'Set Wet gel.jpg', '', 'wax&gel'),
(110, 'BoroPlus Lotion ', 'BoroPlus', '100', 'Skin Care', 'Skin Care/bodylotion/boroplus.jpg', '', 'bodylotion'),
(111, 'Dermafiue Lotion', 'Dermafiue ', '199', 'Skin Care', 'Skin Care/bodylotion/dermafiue.jpg', '', 'bodylotion'),
(112, 'Joy Lotion', 'Joy', '100', 'Skin Care', 'Skin Care/bodylotion/joy.jpg', '', 'bodylotion'),
(113, 'Moha Lotion', 'Moha', '200', 'Skin Care', 'Skin Care/bodylotion/moha.jpg', '', 'bodylotion'),
(114, 'Nivia Lotion', 'Nivia', '120', 'Skin Care', 'Skin Care/bodylotion/nivia.jpg', '', 'bodylotion'),
(115, 'Parashute Lotion', 'Parachute', '210', 'Skin Care', 'Skin Care/bodylotion/parashute.jpg', '', 'bodylotion'),
(116, 'Ponds  Lotion', 'Ponds', '190', 'Skin Care', 'Skin Care/bodylotion/ponds.jpg', '', 'bodylotion'),
(117, 'Veselin Lotion', 'Veselin', '180', 'Skin Care', 'Skin Care/bodylotion/veselin.jpg', '', 'bodylotion'),
(118, 'Himalya Lotion ', 'Himalya', '190', 'Skin Care', 'Skin Care/bodylotion/himalya.jpg', '', 'bodylotion'),
(119, 'Garnier  Cream', 'Ganrier', '100', 'Skin Care', 'garnier.jpg', '', 'cream&moisturizers'),
(120, 'Himalya Cream', 'Himalya', '120', 'Skin Care', 'himalya.jpg', '', 'cream&moisturizers'),
(121, 'Joy Cream', 'Joy', '100', 'Skin Care', 'joy.jpg', '', 'cream&moisturizers'),
(122, 'Lotus Cream', 'Lotus', '120', 'Skin Care', 'l2.jpg', '', 'cream&moisturizers'),
(123, 'Lotus Moisturizers', 'Lotus', '140', 'Skin Care', 'lotus2.jpg', '', 'cream&moisturizers'),
(124, 'Nivia  Moisturizers', 'Nivia', '130', 'Skin Care', 'n2.jpg', '', 'cream&moisturizers'),
(125, 'Neutriderm Moisturizer', 'Neutriderm 140', '190', 'Skin Care', 'neutriderm.jpg', '', 'cream&moisturizers'),
(126, 'Mamaearth Facewash', 'Mamaearth', '140', 'Skin Care', 'Skin Care/facewash-scrubs/F1.jpg', '', 'facewash-scrubs'),
(127, 'Himalya Facewash', 'Himalya', '160', 'Skin Care', 'Skin Care/facewash-scrubs/F2.jpg', '', 'facewash-scrubs'),
(128, 'Garnier Facewash', 'Garnier', '200', 'Skin Care', 'Skin Care/facewash-scrubs/F3.jpg', '', 'facewash-scrubs'),
(129, 'Ponds Facewash', 'Ponds', '190', 'Skin Care', 'Skin Care/facewash-scrubs/F5.jpg', '', 'facewash-scrubs'),
(130, 'Wow Fashwash', 'Wow', '190', 'Skin Care', 'Skin Care/facewash-scrubs/F6.jpg', '', 'facewash-scrubs'),
(131, 'Nivia Facewash', 'Nivia', '190', 'Skin Care', 'Skin Care/facewash-scrubs/F7.jpg', '', 'facewash-scrubs'),
(132, 'Plum Facewash', 'Plum', '200', 'Skin Care', 'Skin Care/facewash-scrubs/F8.jpg', '', 'facewash-scrubs'),
(133, 'Lotus Fashwash', 'Lotus', '210', 'Skin Care', 'Skin Care/facewash-scrubs/F9.jpg', '', 'facewash-scrubs'),
(134, 'Lotus Scrub', 'Lotus', '220', 'Skin Care', 'Skin Care/facewash-scrubs/F10.jpg', '', 'facewash-scrubs'),
(135, 'Arvi Organic Lipbalm', 'Arvi Organic', '230', 'Skin Care', 'Skin Care/Lipbalm/aravi organic.jpg', '', 'Lipbalm'),
(136, 'Lakeme LipBalm', 'Lakeme', '150', 'Skin Care', 'Skin Care/Lipbalm/lakme.png', '', 'Lipbalm'),
(137, 'Mamaearth Lipbalm', 'Mamaearth ', '300', 'Skin Care', 'Skin Care/Lipbalm/mamaearth.jpg', '', 'Lipbalm'),
(138, 'Maybeline Lipbalm', 'Maybelin', '190', 'Skin Care', 'Skin Care/Lipbalm/maybeline.png', '', 'Lipbalm'),
(139, 'Mcaffene Lipbalm', 'Mcaffene', '190', 'Skin Care', 'Skin Care/Lipbalm/mcaffene.png', '', 'Lipbalm'),
(140, 'Nat Habit Lipbalm ', 'Nat Habit ', '200', 'Skin Care', 'Skin Care/Lipbalm/nat habit.jpg', '', 'Lipbalm'),
(141, 'Nat Habit Lipbalm', 'Nat Habit', '400', 'Skin Care', 'Skin Care/Lipbalm/nat habit.png', '', 'Lipbalm'),
(142, 'Nivia Lipbalm', 'Nivia', '200', 'Skin Care', 'Skin Care/Lipbalm/nivea.jpg', '', 'Lipbalm'),
(143, 'Suger Lipbalm', 'Suger', '190', 'Skin Care', 'Skin Care/Lipbalm/sugar.png', '', 'Lipbalm'),
(144, 'Swiss Beauty Lipbalm', 'Swiss Beauty', '290', 'Skin Care', 'Skin Care/Lipbalm/swiss beauty.jpg', '', 'Lipbalm'),
(145, 'Veselin Lipbalm', 'Veselin', '100', 'Skin Care', 'Skin Care/Lipbalm/vaseline.jpg', '', 'Lipbalm'),
(146, 'Derma serum', 'Derma', '130', 'Skin Care', 'Skin Care/serum/derma.jpg', '', 'serum'),
(147, 'Dot and Key Serum', 'Dot and Key', '129', 'Skin Care', 'dot and keys.jpg', '', 'serum'),
(148, 'Dot and Key Serum', 'Dot and Key', '140', 'Skin Care', 'Skin Care/serum/dot and keyss.jpg', '', 'serum'),
(149, 'Lacto Serum', 'Lacto', '290', 'Skin Care', 'Skin Care/serum/lacto.jpg', '', 'serum'),
(150, 'Lakeme Serum', 'Lakeme', '210', 'Skin Care', 'Skin Care/serum/lakeme.jpg', '', 'serum'),
(151, 'Lakeme Serum', 'Lakeme', '190', 'Skin Care', 'Skin Care/serum/lakeme2.jpg', '', 'serum'),
(152, 'Lakeme Serum', 'Lakeme', '400', 'Skin Care', 'Skin Care/serum/lakeme3.jpg', '', 'serum'),
(153, 'Plum Serum', 'Plum', '299', 'Skin Care', 'Skin Care/serum/plum.jpg', '', 'serum'),
(154, 'Derma Sunscreen', 'Derma', '230', 'Skin Care', 'Skin Care/sunscreen/derma.jpg', '', 'sunscreen'),
(155, 'Dot and Key Sunscreen', 'Dot and Key', '300', 'Skin Care', 'Skin Care/sunscreen/dot and key.jpg', '', 'sunscreen'),
(156, 'FixDerma Sunscreen', 'FixDerma', '170', 'Skin Care', 'Skin Care/sunscreen/fixdrma.jpg', '', 'sunscreen'),
(157, 'Foxatle Sunscreen', 'Foxatle', '120', 'Skin Care', 'Skin Care/sunscreen/foxtale.jpg', '', 'sunscreen'),
(158, 'Lakeme Sunscreen', 'Lakeme', '100', 'Skin Care', 'Skin Care/sunscreen/lakeme.jpg', '', 'sunscreen'),
(159, 'Lotus Sunscreen', 'Lotus', '150', 'Skin Care', 'Skin Care/sunscreen/lotus.jpg', '', 'sunscreen'),
(160, 'Minimilast Sunscreen', 'Minimilast ', '210', 'Skin Care', 'Skin Care/sunscreen/minimilast.jpg', '', 'sunscreen'),
(161, 'Uvdoux Sunscreen', 'Uvdoux', '299', 'Skin Care', 'Skin Care/sunscreen/uvdoux.jpg', '', 'sunscreen'),
(162, 'Wishcare Sunscreen', 'Wishcare', '210', 'Skin Care', 'Skin Care/sunscreen/wishcare.jpg', '', 'sunscreen'),
(163, 'Bio Toner', 'Boi', '210', 'Skin Care', 'Skin Care/toner/bio.jpg', '', 'toner'),
(165, 'Derma Toner', 'Derma', '280', 'Skin Care', 'Skin Care/toner/derma.jpg', '', 'toner'),
(166, 'Cosrx Toner', 'Codrx', '190', 'Skin Care', 'Skin Care/toner/cosrx.jpg', '', 'toner'),
(167, 'Dot and Key Toner', 'Dot and Key', '199', 'Skin Care', 'Skin Care/toner/dot.jpg', '', 'toner'),
(168, 'Khadi Toner', 'Khadi', '200', 'Skin Care', 'Skin Care/toner/khadi.jpg', '', 'toner'),
(169, 'Lacto Toner', 'Lacto', '190', 'Skin Care', 'Skin Care/toner/lacto.jpg', '', 'toner'),
(170, 'Moms Toner', 'Moms', '210', 'Skin Care', 'Skin Care/toner/moms.jpg', '', 'toner'),
(171, 'Nouris Toner', 'Nourish', '300', 'Skin Care', 'Skin Care/toner/nourish.jpg', '', 'toner'),
(172, 'Pulm Toner', 'Pulm', '250', 'Skin Care', 'Skin Care/toner/pulm.jpg', '', 'toner'),
(173, 'Wow Toner', 'Wow', '240', 'Skin Care', 'Skin Care/toner/wow.jpg', '', 'toner'),
(174, 'Cosluxe ', 'Cosluxe ', '120', 'Makeup', 'Makeup/blush-contour/cosluxecontour.jpg', '', 'blush-contour'),
(175, 'FaceCaneda  Blush', 'FaceCaneda', '300', 'Makeup', 'Makeup/blush-contour/facecaneda.jpg', '', 'blush-contour'),
(176, 'Lakeme Blush', 'Lakeme ', '180', 'Makeup', 'Makeup/blush-contour/lakeme.jpg', '', 'blush-contour'),
(177, 'Myglamm Contour', 'Myglamm', '150', 'Makeup', 'Makeup/blush-contour/myglamm(contour).jpg', '', 'blush-contour'),
(178, 'Sloane Contour', 'Sloane ', '199', 'Makeup', 'Makeup/blush-contour/sloanecontour.jpg', '', 'blush-contour'),
(179, 'Suger Blush', 'Suger', '299', 'Makeup', 'Makeup/blush-contour/suger.jp.jpg', '', 'blush-contour'),
(180, 'Swiss Blush', 'Swiss', '280', 'Makeup', 'Makeup/blush-contour/swiss.jpg', '', 'blush-contour'),
(181, 'SwissBeauty Blush', 'SwissBeauty', '300', 'Makeup', 'Makeup/blush-contour/swissbeauty.jpg', '', 'blush-contour'),
(182, 'Touch Blush', 'Touch', '170', 'Makeup', 'Makeup/blush-contour/touchblush.jpg', '', 'blush-contour'),
(183, 'BeautyGlezed EyeShedow', 'BeautyGlezed', '400', 'Makeup', 'Makeup/eyeshedow/beautyglezed.jpg', '', 'eyeshedow'),
(184, 'BlueHeaven EyeShedow', 'BlueHeaven ', '400', 'Makeup', 'Makeup/eyeshedow/bluehevean.jpg', '', 'eyeshedow'),
(185, 'Glam21 EyeShedow', 'Glam21', '230', 'Makeup', 'Makeup/eyeshedow/glam21.jpg', '', 'eyeshedow'),
(186, 'Huda EyeShedow', 'Huda', '100', 'Makeup', 'Makeup/eyeshedow/huda,jpg.jpg', '', 'eyeshedow'),
(187, 'Insights EyeShedow', 'Insights', '200', 'Makeup', 'Makeup/eyeshedow/insights.jpg', '', 'eyeshedow'),
(188, 'Lakeme EyeShedow', 'Lakeme', '200', 'Makeup', 'Makeup/eyeshedow/lakeme.jpg', '', 'eyeshedow'),
(189, 'Mars EyeShedow', 'Mars', '210', 'Makeup', 'Makeup/eyeshedow/mars.jpg', '', 'eyeshedow'),
(190, 'Maybilin EyeShedow', 'Maybilin', '260', 'Makeup', 'Makeup/eyeshedow/maybilin.jpg', '', 'eyeshedow'),
(191, 'Swiss EyeShedow', 'Swiss', '400', 'Makeup', 'Makeup/eyeshedow/swiss.jpg', '', 'eyeshedow'),
(192, 'UrbanDeacy EyeShedow', 'UrbanDecay', '380', 'Makeup', 'Makeup/eyeshedow/urbanDecay.jpg', '', 'eyeshedow'),
(193, '4Forever Foundation', '$Forever', '200', 'Makeup', 'Makeup/foundation/4forever.jpg', '', 'foundation'),
(194, 'Barva Foundation', 'Barva', '300', 'Makeup', 'Makeup/foundation/barva.jpg', '', 'foundation'),
(195, 'Fitme Foundation', 'Fitme', '280', 'Makeup', 'Makeup/foundation/fitme.jpg', '', 'foundation'),
(196, 'Insight conclear Foundation', 'Insight conclear', '270', 'Makeup', 'Makeup/foundation/insight(conclear).jpg', '', 'foundation'),
(197, 'Lakeme Foundation', 'Lakeme', '129', 'Makeup', 'Makeup/foundation/lakeme.jpg', '', 'foundation'),
(198, 'Mac Studio Fix Fluid Foundation', 'Mac Studio Fix Fluid', '200', 'Makeup', 'Makeup/foundation/mac studio fix fluid foundation.jpeg', '', 'foundation'),
(199, 'Mamaearth Foundation', 'Mamaearth', '140', 'Makeup', 'Makeup/foundation/mamaearth.jpg', '', 'foundation'),
(200, 'Maybeline Concleaner', 'Maybelin', '160', 'Makeup', 'Makeup/foundation/mayblean(concleaner).jpg', '', 'foundation'),
(201, 'Oreal Conclear', 'Oreal', '190', 'Makeup', 'Makeup/foundation/oreal(conclear).jpg', '', 'foundation'),
(202, 'Sugarpo Conclear', 'Sugarpo', '260', 'Makeup', 'Makeup/foundation/sugarpo(conclear).jpg', '', 'foundation'),
(203, 'Swiss Beauty Foundation', 'Swiss Beauty', '199', 'Makeup', 'Makeup/foundation/swissbeauy(coclear).jpg', '', 'foundation'),
(204, 'Barva Kajal', 'Barva', '100', 'Makeup', 'Makeup/kajal-eyeliner/barva.jpg', '', 'kajal-eyeliner'),
(205, 'BlueHeaven Kajal', 'BlueHeaven ', '140', 'Makeup', 'Makeup/kajal-eyeliner/bluehevean.jpg', '', 'kajal-eyeliner'),
(206, 'Colorbar Eyeliner', 'Colorbar', '159', 'Makeup', 'Makeup/kajal-eyeliner/colorbar(eyliner).jpg', '', 'kajal-eyeliner'),
(207, 'Colorbar Kajal', 'Colorbar', '189', 'Makeup', 'Makeup/kajal-eyeliner/colorebar.jpg', '', 'kajal-eyeliner'),
(208, 'Eli18 Eyeliner', 'Eli18', '199', 'Makeup', 'Makeup/kajal-eyeliner/eli18(eylinir).jpg', '', 'kajal-eyeliner'),
(209, 'Elle18 Kajal', 'Elle 18', '179', 'Makeup', 'Makeup/kajal-eyeliner/elle18.jpg', '', 'kajal-eyeliner'),
(210, 'Face Kajal', 'Face', '169', 'Makeup', 'Makeup/kajal-eyeliner/face.jpg', '', 'kajal-eyeliner'),
(211, 'FaceCaneda Eyeliner', 'FaceCaneda', '249', 'Makeup', 'Makeup/kajal-eyeliner/facecaneda(eyliner).pg.jpg', '', 'kajal-eyeliner'),
(212, 'Justherb Kajal', 'Justherb', '189', 'Makeup', 'Makeup/kajal-eyeliner/justhearb.jpg', '', 'kajal-eyeliner'),
(213, 'Lakeme Eyeliner', 'Lakeme', '189', 'Makeup', 'Makeup/kajal-eyeliner/lakeme(eyliner).jpg', '', 'kajal-eyeliner'),
(214, 'Lakeme Kajal', 'Lakeme', '199', 'Makeup', 'Makeup/kajal-eyeliner/lakeme.jpg', '', 'kajal-eyeliner'),
(215, 'Lorial Kajal', 'Lorial', '189', 'Makeup', 'Makeup/kajal-eyeliner/lorial.jpg', '', 'kajal-eyeliner'),
(216, 'Lotus Kajal', 'Lotus', '199', 'Makeup', 'Makeup/kajal-eyeliner/lotus.jpg', '', 'kajal-eyeliner'),
(217, 'MAmaearth Eyeliner', 'Mamaearth ', '239', 'Makeup', 'Makeup/kajal-eyeliner/mamaerth(eyeliner).jpg', '', 'kajal-eyeliner'),
(218, 'Mamaearth Kajal', 'Mamaearth ', '199', 'Makeup', 'Makeup/kajal-eyeliner/mamaerth.jpg', '', 'kajal-eyeliner'),
(219, 'Maybelin Kajal', 'Maybelin', '189', 'Makeup', 'Makeup/kajal-eyeliner/maybelin.jpg', '', 'kajal-eyeliner'),
(220, 'Maybeline Eyeliner', 'Maybelin', '159', 'Makeup', 'Makeup/kajal-eyeliner/maybilin(eyeliner).jpg', '', 'kajal-eyeliner'),
(221, 'Suger Eyeliner', 'Suger', '199', 'Makeup', 'Makeup/kajal-eyeliner/suger(eyliner).jpg', '', 'kajal-eyeliner'),
(222, 'Suger Kajal', 'Suger', '199', 'Makeup', 'Makeup/kajal-eyeliner/suger.jpg', '', 'kajal-eyeliner'),
(223, 'Swiss Eyeliner', 'Swiss', '189', 'Makeup', 'Makeup/kajal-eyeliner/swiss(eliner).jpg', '', 'kajal-eyeliner'),
(224, 'Just Hurbs Sip Glows Lipstick', 'Just Hurbs Sip Glows', '190', 'Makeup', 'Makeup/lipstick/justhurbslipglows.jpg', '', 'lipstick'),
(225, 'Lakeme Lipstick', 'Lakeme', '200', 'Makeup', 'Makeup/lipstick/lakeme.jpg', '', 'lipstick'),
(226, 'Mamaearth Lipstick', 'Mamaearth ', '200', 'Makeup', 'Makeup/lipstick/mamaearth.jpg', '', 'lipstick'),
(227, 'Mars Lipstick', 'Mars', '290', 'Makeup', 'Makeup/lipstick/mars.jpg', '', 'lipstick'),
(228, 'Mars Slip Glows Lipstick', 'Mars Slip Glows', '189', 'Makeup', 'Makeup/lipstick/marslipglows.jpg', '', 'lipstick'),
(229, 'Reneeli Glows Lipstick', 'Reneeli Glows', '199', 'Makeup', 'Makeup/lipstick/reneelipglows.jpg', '', 'lipstick'),
(230, 'Staze Lipstick', 'Staze', '249', 'Makeup', 'Makeup/lipstick/staze.jpg', '', 'lipstick'),
(231, 'Sugar LipGlows Lipstick', 'Sugar LipGlows', '199', 'Makeup', 'Makeup/lipstick/sugarlipglows.jpg', '', 'lipstick'),
(232, 'Sugar Lipstick', 'Sugar', '230', 'Makeup', 'Makeup/lipstick/suger.jpg', '', 'lipstick'),
(233, 'SwissSlipGlows Lipstick', 'SwissSlipGlows ', '199', 'Makeup', 'Makeup/lipstick/swisslopglows.jpg', '', 'lipstick'),
(234, 'Artificial Nails Set ', 'Artificial Nails Set ', '199', 'Makeup', 'Makeup/nails-accessories/artificial nails set.jpg', '', 'nails-accessories'),
(235, 'Chrome Nail Powder ', 'Chrome Nail Powder ', '189', 'Makeup', 'Makeup/nails-accessories/chrome nail powder.jpg', '', 'nails-accessories'),
(236, 'episky nail art design pen', 'episky nail art design pen', '299', 'Makeup', 'Makeup/nails-accessories/episky nail art design pen.jpg', '', 'nails-accessories'),
(237, 'Insights Nail Remover', 'Insight  Nail Remover', '299', 'Makeup', 'Makeup/nails-accessories/insight(Nail Remover).png', '', 'nails-accessories'),
(238, 'Make Art', 'Make Art', '600', 'Makeup', 'Makeup/nails-accessories/makartt.jpg', '', 'nails-accessories'),
(239, 'MyglammPOPxo ', 'MyglammPOPxo ', '700', 'Makeup', 'Makeup/nails-accessories/MyglammPOPxo.jpg', '', 'nails-accessories'),
(240, 'PolyFix Nail Glue', 'PolyFix Nail Glue', '299', 'Makeup', 'Makeup/nails-accessories/polyfix nail glue.jpg', '', 'nails-accessories'),
(241, 'Renee Nails', 'Renne', '300', 'Makeup', 'Makeup/nails-accessories/renee.jpg', '', 'nails-accessories'),
(242, 'thr3e strokes poly nail extension gel kit', 'thr3e strokes poly nail extension gel kit', '900', 'Makeup', 'Makeup/nails-accessories/thr3e strokes poly nail extension gel kit.jpg', '', 'nails-accessories'),
(243, 'Aveeno Baby Lotion', 'Aveeno Baby', '299', 'Baby Care', 'Baby Care/lotion/aveeno baby .jpg', '', 'lotion'),
(245, 'Jinx Powder', 'Jinx', '200', 'Baby Care', 'Baby Care/powder/jinx.jpg', '', 'powder'),
(246, 'Mamaearth Powder', 'Mamaearth', '299', 'Baby Care', 'Baby Care/powder/mamaearth.jpg', '', 'powder'),
(247, 'Season Powder', 'Season', '210', 'Baby Care', 'Baby Care/powder/season.jpg', '', 'powder'),
(250, 'Maate Baby Shampoo', 'Maate Baby', '100', 'Baby Care', 'Baby Care/shampoos&oils/maate baby(shampoo).jpg', '', 'shampoos&oils'),
(251, 'jonsons Oils', 'jonsons', '190', 'Baby Care', 'Baby Care/shampoos and oils/jhonsons.jpeg', '', 'shampoos and oils'),
(252, 'Cetaphil Shampoo', 'Cetaphil', '190', 'Baby Care', 'Baby Care/shampoos and oils/cetaphil(shampoo) (2).jpg', '', 'shampoos and oils'),
(253, 'Himalya Oil ', 'Himalya', '180', 'Baby Care', 'Baby Care/shampoos and oils/himalaya (oil) (2).jpg', '', 'shampoos and oils'),
(254, 'jonsons Shampoo', 'jonsons', '190', 'Baby Care', 'Baby Care/shampoos and oils/jhonsonss.jpeg', '', 'shampoos and oils'),
(255, 'jonsons Oils', 'Jonsons', '250', 'Baby Care', 'Baby Care/shampoos and oils/johnson\'s (oil).jpg', '', 'shampoos and oils'),
(256, 'Mamaearth oil', 'Mamaearth ', '290', 'Baby Care', 'Baby Care/shampoos and oils/mamaearth(oil) (2).jpg', '', 'shampoos and oils'),
(257, 'Mamaearth Shampoo', 'Mamaearth ', '200', 'Baby Care', 'Baby Care/shampoos and oils/mamaearth(shampoo).jpg', '', 'shampoos and oils'),
(258, 'Mee Mee Shampoo', 'Mee Mee', '150', 'Baby Care', 'Baby Care/shampoos and oils/mee mee(shampoo) (2).jpg', '', 'shampoos and oils'),
(259, 'Nat Habit Oil', 'Nat Habit', '200', 'Baby Care', 'Baby Care/shampoos and oils/nat habit(oil).jpg', '', 'shampoos and oils'),
(260, 'Oragnic Dew Oil', 'Organic Dew ', '300', 'Baby Care', 'Baby Care/shampoos and oils/organic dew (oil).jpg', '', 'shampoos and oils'),
(261, 'Dove Oil', 'Dove', '190', 'Baby Care', 'Baby Care/soaps and massageoils/dove (oil).jpg', '', 'soaps and massageoils'),
(262, 'Dove Soap', 'Dove', '230', 'Baby Care', 'Baby Care/soaps and massageoils/dove(soap).jpg', '', 'soaps and massageoils'),
(263, 'Himalya Soap', 'Himalya', '100', 'Baby Care', 'Baby Care/soaps and massageoils/himalaya (soap).jpg', '', 'soaps and massageoils'),
(264, 'Himalya Oil', 'Himalya', '200', 'Baby Care', 'Baby Care/soaps and massageoils/himalaya(oil).jpg', '', 'soaps and massageoils'),
(267, 'Mamaearth Soap', 'Mamaearth', '100', 'Baby Care', 'Baby Care/soaps and massageoils/mamaearth(soap).jpg', '', 'soaps and massageoils'),
(268, 'Mamaearth Oil', 'Mamaearth', '290', 'Baby Care', 'Baby Care/soaps and massageoils/mamaearth (oil).jpg', '', 'soaps and massageoils'),
(269, 'The Moma co Oil', 'The Moma co', '290', 'Baby Care', 'Baby Care/soaps and massageoils/the moms co(oil).jpg', '', 'soaps and massageoils'),
(270, 'The Moms Co Soap', 'The Moma co', '200', 'Baby Care', 'Baby Care/soaps and massageoils/the moms co. (soap).jpg', '', 'soaps and massageoils'),
(271, 'Venusia Bodywash', 'Venusia', '280', 'Bath Shower', 'Bath Shower/bodywash/venusia.jpg', '', 'bodywash'),
(272, 'Nivia Bodywash', 'Nivia', '190', 'Bath Shower', 'Bath Shower/bodywash/nivea.jpg', '', 'bodywash'),
(273, 'BoroPlus Bodywash', 'BoroPlus', '200', 'Bath Shower', 'Bath Shower/bodywash/boro plus.jpg', '', 'bodywash'),
(274, 'Himalya Bodywash', 'Himalya', '250', 'Bath Shower', 'Bath Shower/bodywash/himalya.jpg', '', 'bodywash'),
(275, 'Olay Bodywash', 'Olay', '200', 'Bath Shower', 'Bath Shower/bodywash/olay.jpeg', '', 'bodywash'),
(276, 'Parashute Bodywash', 'Parachute', '200', 'Bath Shower', 'Bath Shower/bodywash/parashuite.jpg', '', 'bodywash'),
(277, 'Plum Bodywash', 'Plum', '260', 'Bath Shower', 'Bath Shower/bodywash/plum.jpg', '', 'bodywash'),
(278, 'Santoor BodyWash', 'Santoor', '190', 'Bath Shower', 'Bath Shower/bodywash/santoor.jpg', '', 'bodywash'),
(279, 'Simple Bodywash', 'Simple', '199', 'Bath Shower', 'Bath Shower/bodywash/simple.jpg', '', 'bodywash'),
(280, 'Veselin Bodywash', 'Veselin', '199', 'Bath Shower', 'Bath Shower/bodywash/veseline.jpg', '', 'bodywash'),
(282, 'Cinthol Soap', 'Cinthol', '190', 'Bath Shower', 'Bath Shower/soaps/cinthol.jpg', '', 'soaps'),
(283, 'Dettol Soap', 'Dettol', '250', 'Bath Shower', 'Bath Shower/soaps/dettol.jpg', '', 'soaps'),
(284, 'Dove Soap', 'Dove', '190', 'Bath Shower', 'Bath Shower/soaps/dove.jpg', '', 'soaps'),
(285, 'Himalya Soap', 'Himalya', '170', 'Bath Shower', 'Bath Shower/soaps/himalya.jpg', '', 'soaps'),
(286, 'Liril Soap', 'Liril', '190', 'Bath Shower', 'Bath Shower/soaps/liril.jpg', '', 'soaps'),
(287, 'No 1 Soap', 'No 1', '150', 'Bath Shower', 'Bath Shower/soaps/no1.jpg', '', 'soaps'),
(288, 'Pears Soap', 'Pears', '190', 'Bath Shower', 'Bath Shower/soaps/pears.jpg', '', 'soaps'),
(289, 'Santoor Soap', 'Santoor', '180', 'Bath Shower', 'Bath Shower/soaps/santoor.jpeg', '', 'soaps'),
(290, 'Indovia Attar', 'Indovia', '190', 'Fragrances', 'Fragrances/Attars/indovia.jpg', '', 'Attars'),
(291, 'Mitti Attar', 'Mitti', '180', 'Fragrances', 'Fragrances/Attars/mitti attar.jpg', '', 'Attars'),
(292, 'Kannauj Attar', 'Kannauj ', '190', 'Fragrances', 'Fragrances/Attars/kannauj.png', '', 'Attars'),
(293, 'parag fragrance white kasturi Attar', 'parag fragrance white kasturi', '200', 'Fragrances', 'Fragrances/Attars/parag fragrance white kasturi.png', '', 'Attars'),
(294, 'Parah Fragrace', 'Parah', '200', 'Fragrances', 'Fragrances/Attars/parag fragrance.png', '', 'Attars'),
(295, 'Turkish Oudh Attar', 'Turkish Oudh', '190', 'Fragrances', 'Fragrances/Attars/turkish oudh.png', '', 'Attars'),
(296, 'Calvin Klein Cologne', 'Calvin Klein', '300', 'Fragrances', 'Fragrances/cologne/Calvin Klein.jpg', '', 'cologne'),
(297, 'Jovan Cologne', 'Jovan', '290', 'Fragrances', 'Fragrances/cologne/Jovan.jpg', '', 'cologne'),
(298, 'Mercedes-Benz Cologne', 'Mercedes-Benz', '180', 'Fragrances', 'Fragrances/cologne/Mercedes-Benz.png', '', 'cologne'),
(299, 'Noir Cologne', 'Noir', '290', 'Fragrances', 'Fragrances/cologne/Noir.jpg', '', 'cologne'),
(301, 'Premium Cologne', 'Premium', '290', 'Fragrances', 'Fragrances/cologne/Premium.png', '', 'cologne'),
(302, 'Revlon fire& ICE Cologne', 'Revlon fire& ICE', '390', 'Fragrances', 'Revlon fire  ICE.png', '', 'cologne'),
(303, 'Royal Mirage Cologne', 'Royal Mirage', '260', 'Fragrances', 'Fragrances/cologne/Royal Mirage.jpg', '', 'cologne'),
(304, 'Tommy Cologne', 'Tommy', '260', 'Fragrances', 'Fragrances/cologne/Tommy.png', '', 'cologne'),
(305, 'Ustraa Scuba Cologne', 'Ustraa Scuba', '470', 'Fragrances', 'Fragrances/cologne/Ustraa Scuba.png', '', 'cologne'),
(306, 'Yardley Cologne', 'Yardley', '690', 'Fragrances', 'Fragrances/cologne/Yardley4.jpg', '', 'cologne'),
(309, 'B Bodywash  Roll-ons', 'B Bodywash', '380', 'Fragrances', 'Fragrances/deos and roll-ons/Be bodywise.jpg', '', 'deos and roll-ons'),
(310, 'Plum Deos', 'Plum', '200', 'Fragrances', 'Fragrances/deos and roll-ons/Plum.png', '', 'deos and roll-ons'),
(311, 'Beardo legacy Deos', 'Beardo legacy', '290', 'Fragrances', 'Fragrances/deos and roll-ons/Beardo legacy.png', '', 'deos and roll-ons'),
(312, 'Bold Care Deos', 'Bold Care', '300', 'Fragrances', 'Fragrances/deos and roll-ons/Bold care.jpg', '', 'deos and roll-ons'),
(313, 'Carmesi Deos', 'Carmesi', '290', 'Fragrances', 'Fragrances/deos and roll-ons/Carmesi.png', '', 'deos and roll-ons'),
(314, 'Nivia Roll-ons ', 'Nivia ', '250', 'Fragrances', 'Fragrances/deos and roll-ons/Nivea.jpg', '', 'deos and roll-ons'),
(315, 'Park Avenue Deos', 'Park Avenue', '360', 'Fragrances', 'Fragrances/deos and roll-ons/Park Avenue.jpg', '', 'deos and roll-ons'),
(316, 'Wild Stone Deos', 'Wild Stone', '400', 'Fragrances', 'Fragrances/deos and roll-ons/Wild stone.png', '', 'deos and roll-ons'),
(317, 'WishCare Deos', 'WishCare', '400', 'Fragrances', 'Fragrances/deos and roll-ons/WishCare.jpg', '', 'deos and roll-ons'),
(318, 'Yardley London Deos', 'Yardley London', '380', 'Fragrances', 'Fragrances/deos and roll-ons/Yardley London.png', '', 'deos and roll-ons'),
(319, 'Adidas ', 'Adidas', '390', 'Fragrances', 'Fragrances/eau-de-toilette/Adidas.jpg', '', 'eau-de-toilette'),
(320, 'Bella vita luxury', 'Bella vita luxury', '600', 'Fragrances', 'Fragrances/eau-de-toilette/Bella vita luxury.png', '', 'eau-de-toilette'),
(321, 'Blanc ', 'Blanc', '450', 'Fragrances', 'Fragrances/eau-de-toilette/Blanc.png', '', 'eau-de-toilette'),
(322, 'Body Cupid', 'Body Cupid', '390', 'Fragrances', 'Fragrances/eau-de-toilette/Body cupid.jpg', '', 'eau-de-toilette'),
(323, 'Calvin Klein', 'Calvin Klein', '700', 'Fragrances', 'Fragrances/eau-de-toilette/Calvin klein.jpg', '', 'eau-de-toilette'),
(324, 'Eua', 'Eus', '800', 'Fragrances', 'Fragrances/eau-de-toilette/eua.jpeg', '', 'eau-de-toilette'),
(325, 'Jaguar', 'Jaguar', '390', 'Fragrances', 'Fragrances/eau-de-toilette/Jaguar.jpg', '', 'eau-de-toilette'),
(326, 'Miniso Blooming ', 'Miniso Blooming ', '890', 'Fragrances', 'Fragrances/eau-de-toilette/miniso blooming.jpg', '', 'eau-de-toilette'),
(327, 'Miniso ', 'Miniso', '890', 'Fragrances', 'Fragrances/eau-de-toilette/MINISO.jpg', '', 'eau-de-toilette'),
(328, 'Nautica Blue', 'Nautica Blue', '290', 'Fragrances', 'Fragrances/eau-de-toilette/Nautica blue.jpg', '', 'eau-de-toilette'),
(329, 'Nautica Vpyage', 'Nautica Vpyage', '390', 'Fragrances', 'Fragrances/eau-de-toilette/Nautica voyage.jpg', '', 'eau-de-toilette'),
(330, 'Bella Vita Fragrance', 'Bella Vita', '890', 'Fragrances', 'Fragrances/fragrance-sets/Bella vita.jpg', '', 'fragrance-sets'),
(331, 'Body Cupid Fragrance', 'Body Cupid', '290', 'Fragrances', 'Fragrances/fragrance-sets/Body cupid.png', '', 'fragrance-sets'),
(332, 'Carlton London Exotique Fragrances', 'Carlton London Exotique', '890', 'Fragrances', 'Fragrances/fragrance-sets/Carlton London Exotique.jpg', '', 'fragrance-sets'),
(333, 'Djokr Fragrances', 'Djokr', '400', 'Fragrances', 'Fragrances/fragrance-sets/Djokr.png', '', 'fragrance-sets'),
(334, 'Nisara Fragrances ', 'Nisara', '800', 'Fragrances', 'Fragrances/fragrance-sets/Nisara.png', '', 'fragrance-sets'),
(335, 'Perfume Club', 'Perfume Club', '890', 'Fragrances', 'Fragrances/fragrance-sets/perfume club.jpg', '', 'fragrance-sets'),
(336, 'Piligram', 'Piligram', '800', 'Fragrances', 'Fragrances/fragrance-sets/pilgrim.png', '', 'fragrance-sets'),
(337, 'Renne Fragrances', 'Renne', '500', 'Fragrances', 'Fragrances/fragrance-sets/RENEE.jpg', '', 'fragrance-sets'),
(338, 'Secrate Fragrance', 'Secrate', '300', 'Fragrances', 'Fragrances/fragrance-sets/Secret.png', '', 'fragrance-sets'),
(339, 'Vintage Fragrance', 'Vintage', '800', 'Fragrances', 'Fragrances/fragrance-sets/vintage.jpg', '', 'fragrance-sets'),
(340, 'Be BodyWise Sprey', 'Be BodyWise', '250', 'Fragrances', 'Fragrances/spray and mist/Be bodywise(spray).jpg', '', 'spray and mist'),
(341, 'Fiama Body Mist', 'Fiama', '600', 'Fragrances', 'Fragrances/spray and mist/fiama(body mist).jpg', '', 'spray and mist'),
(342, 'Gingham Mist', 'Gingham', '700', 'Fragrances', 'Fragrances/spray and mist/Gingham(mist).jpg', '', 'spray and mist'),
(343, 'Just Herb Mist', 'Just Herb', '500', 'Fragrances', 'Fragrances/spray and mist/Just herbs(mist).png', '', 'spray and mist'),
(344, 'Nisara Sprey', 'Nisara', '400', 'Fragrances', 'Fragrances/spray and mist/Nisara.png', '', 'spray and mist'),
(345, 'Ocean Sprey', 'Ocean', '300', 'Fragrances', 'Fragrances/spray and mist/Ocean(spray).png', '', 'spray and mist'),
(347, 'Renne Blossom', 'Renne Blossom', '899', 'Fragrances', 'Fragrances/spray and mist/RENEE blossom.jpg', '', 'spray&mist'),
(348, 'Vera Wang princess', 'Vera Wang princess', '599', 'Fragrances', 'Fragrances/spray and mist/Vera wang princess.jpg', '', 'spray&mist'),
(349, 'Wild Stone Sprey', 'Wild Stone', '499', 'Fragrances', 'Fragrances/spray and mist/Wild stone(spray).jpg', '', 'spray&mist'),
(350, 'Plum Sprey ', 'Plum', '700', 'Fragrances', 'plum(spray).png', '', 'spray&mist'),
(351, 'Fiama Body Mist', 'Fiama', '200', 'Fragrances', 'Fragrances/spray and mist/fiama(body mist).jpg', '', 'spray and mist'),
(357, 'Savelon Soap', 'Savelon', '200', 'Bath Shower', 'Bath Shower/soaps/savelon.jpg', '', 'soaps');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `category` varchar(200) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `name`, `category`, `image`) VALUES
(1, 'bodylotion', 'Skin Care', 'image/Frontimg(Body lotion)'),
(2, 'cream&moisturizers', 'Skin Care', ''),
(3, 'facewash-scrubs', 'Skin Care', ''),
(4, 'Lipbalm', 'Skin Care', ''),
(5, 'serum', 'Skin Care', ''),
(6, 'sunscreen', 'Skin Care', ''),
(7, 'toner', 'Skin Care', ''),
(8, 'lotion', 'Baby Care', 'images/subcategories/lotion.png'),
(9, 'powder', 'Baby Care', ''),
(10, 'shampoos and oils', 'Baby Care', ''),
(11, 'soaps and massageoils', 'Baby Care', ''),
(12, 'bodywash', 'Bath Shower', ''),
(13, 'scrubs', 'Bath Shower', ''),
(14, 'soaps', 'Bath Shower', ''),
(15, 'Attars', 'Fragrances', ''),
(16, 'cologne', 'Fragrances', ''),
(17, 'deos and roll-ons', 'Fragrances', ''),
(18, 'eau-de-toilette', 'Fragrances', ''),
(19, 'fragrance-sets', 'Fragrances', ''),
(20, 'spray and mist', 'Fragrances', ''),
(21, 'colors&henna', 'Hair Care\r\n', ''),
(22, 'conditioner', 'Hair Care', ''),
(23, 'hairmask', 'Hair Care', ''),
(24, 'oils', 'Hair Care', ''),
(25, 'serum', 'Hair Care', ''),
(26, 'shampoo', 'Hair Care', ''),
(27, 'wax&gel', 'Hair Care', ''),
(28, 'blush-contour', 'Makeup', ''),
(29, 'eyeshedow', 'Makeup', ''),
(30, 'foundation', 'Makeup', ''),
(31, 'kajal-eyeliner', 'Makeup', ''),
(32, 'lipstick', 'Makeup', ''),
(33, 'nails-accessories', 'Makeup', ''),
(34, 'primers&compacts', 'Makeup', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `reset_token` varchar(100) NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `reset_token`, `role`) VALUES
(2, 'dhaval kasodariya', 'dhaval@gmail.com', '$2y$10$48hSneUgfkuhRf4rJIfTSu8o/hDlkiRYWKzDVk/QFXWRWJJj4PuHy', '', 'user'),
(3, 'parth bodar', 'parth@gmail.com', '$2y$10$JlNXpF0Cc0Oh7o80V6U/meWXY37i8nQFSyMJInH4i3wqrDLHok6PG', '', 'user'),
(5, 'nidhi kasodariya', 'nidhibodar@gmail.com', '$2y$10$7T3txEzSbNgiGhzvM8IEy.9zDlF0Z09cCeBt1A3WDxXKNbZqSj9Si', '', 'user'),
(6, 'shivam kasodariya', 'shivamkas@gmail.com', '$2y$10$XUQD0exCVONxvpbGz5ZYFeP6MLpp9sq92gmo6uT4D1HcCvUy.XFu.', '', 'user'),
(7, 'krinal patel', 'krinal@gmail.com', '$2y$10$clYReR97trP8z.ZHPwi5ZuU.Px7a0hXsklk1ZnmusUQhgP7C7hlLC', '', 'user'),
(8, 'nita bodar', 'nita@gmail.com', '$2y$10$4BmAyIzf57mQdJGxrijQRenLGjTMHxxqISkI8j5D2pUzcTMNjFQ0m', '', 'admin'),
(9, 'nita bodar', 'nita@gmail.com', '$2y$10$GaEc7Dy4PNlZSOIByH6Ene.hGDYkgfBBz8sB8u/u.Kirnbn9Y1io.', '', 'admin'),
(10, 'nita bodar', 'nita@gmail.com', '$2y$10$sbLv6ZOW7fszktJIitmrZ.UUoo4JaeiyUYEckyZKgrMTh1KP50J3C', '', 'admin'),
(11, 'navya patel', 'navya@gmail.com', '$2y$10$kEgZ6lm74AbvfqdtUO5G2OBXxGwGTUkPv1iM5g24FGQ9pNQ8IKo8C', '', 'user'),
(12, 'priyal patel', 'priya@gmail.com', '$2y$10$jYSd.Pyh9NmpF54Hsk/2HeQTxiJ9x6rFhLwcw1oNhLEDTdzYNhAee', '', 'admin'),
(14, 'd', 'd@gmail.com', '$2y$10$XxBUGqZRieCf2ZO2ziX9MOZ0TIRAkS.FIDAnpl7TNznty7qk8o7W2', '', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orderd`
--
ALTER TABLE `orderd`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orderd`
--
ALTER TABLE `orderd`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=358;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
