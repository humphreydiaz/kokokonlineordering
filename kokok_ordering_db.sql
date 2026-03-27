-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 25, 2026 at 02:51 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kokok_ordering_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `display_order` int NOT NULL DEFAULT '0',
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `display_order`, `status`, `created_at`) VALUES
(1, 'KOKOK MEALS', 'Main meals and sharing dishes', 1, 'active', '2026-02-01 06:08:25'),
(2, 'SEAFOODS DELIGHT', 'Fresh seafood dishes', 2, 'active', '2026-02-01 06:08:25'),
(3, 'SIZZLING (UNLI RICE & DRINKS)', 'Sizzling plates with unlimited rice and drinks', 3, 'active', '2026-02-01 06:08:25'),
(4, 'SILOG MEALS', 'Filipino breakfast meals', 4, 'active', '2026-02-01 06:08:25'),
(5, 'KOROK\'S UNLI', 'Unlimited rice and drinks meals', 5, 'active', '2026-02-01 06:08:25'),
(6, 'A LA CARTE / COMBO', 'Individual items and combo meals', 6, 'active', '2026-02-01 06:08:25'),
(7, 'CHICKEN WINGS', 'Various chicken wing flavors', 7, 'active', '2026-02-01 06:08:25'),
(8, 'BEVERAGES', 'Drinks', 8, 'active', '2026-02-06 01:25:04');

-- --------------------------------------------------------

--
-- Table structure for table `ingredients`
--

CREATE TABLE `ingredients` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT '0.00',
  `unit` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kg',
  `min_stock_level` decimal(10,2) DEFAULT '10.00',
  `cost_per_unit` decimal(10,2) DEFAULT '0.00',
  `expiry_date` date DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ingredients`
--

INSERT INTO `ingredients` (`id`, `name`, `category`, `quantity`, `unit`, `min_stock_level`, `cost_per_unit`, `expiry_date`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Chicken (whole)', 'Meat & Poultry', 50.00, 'kg', 10.00, 180.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(2, 'Chicken Wings', 'Meat & Poultry', 30.00, 'kg', 8.00, 200.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(3, 'Pork Belly (Liempo)', 'Meat & Poultry', 25.00, 'kg', 5.00, 280.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(4, 'Pork Chop', 'Meat & Poultry', 20.00, 'kg', 5.00, 260.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(5, 'Beef (for Tapa)', 'Meat & Poultry', 15.00, 'kg', 3.00, 350.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(6, 'Beef Bone Marrow (Bulalo)', 'Meat & Poultry', 20.00, 'kg', 5.00, 320.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(7, 'Beef (for Kaldereta)', 'Meat & Poultry', 15.00, 'kg', 3.00, 380.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(8, 'Pork (for Sinigang)', 'Meat & Poultry', 20.00, 'kg', 5.00, 250.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(9, 'Ground Pork (Sisig)', 'Meat & Poultry', 15.00, 'kg', 3.00, 220.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(10, 'Longganisa', 'Meat & Poultry', 10.00, 'kg', 3.00, 280.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(11, 'Hotdog', 'Meat & Poultry', 50.00, 'pcs', 20.00, 15.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(12, 'Hungarian Sausage', 'Meat & Poultry', 30.00, 'pcs', 10.00, 35.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(13, 'Burger Patties', 'Meat & Poultry', 40.00, 'pcs', 15.00, 25.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(14, 'Tocino', 'Meat & Poultry', 10.00, 'kg', 2.00, 260.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(15, 'Corned Beef', 'Meat & Poultry', 20.00, 'can', 5.00, 85.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(16, 'Shrimp (medium)', 'Seafood', 10.00, 'kg', 3.00, 450.00, '2026-03-26', 1, 1, '2026-02-05 14:34:27', '2026-03-01 13:45:34'),
(17, 'Bangus (Milkfish)', 'Seafood', 15.00, 'pcs', 5.00, 120.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(18, 'Fish Fillet', 'Seafood', 10.00, 'kg', 3.00, 280.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(19, 'Mixed Seafood', 'Seafood', 8.00, 'kg', 2.00, 380.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(20, 'Squid', 'Seafood', 5.00, 'kg', 2.00, 350.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(21, 'Rice (Sinandomeng)', 'Rice & Grains', 100.00, 'kg', 25.00, 55.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(22, 'Garlic Rice Mix', 'Rice & Grains', 5.00, 'kg', 1.00, 150.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(23, 'Garlic', 'Vegetables', 5.00, 'kg', 1.00, 120.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(24, 'Onion', 'Vegetables', 10.00, 'kg', 2.00, 80.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(25, 'Tomatoes', 'Vegetables', 8.00, 'kg', 2.00, 60.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(26, 'Papaya (green)', 'Vegetables', 10.00, 'kg', 2.00, 50.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(27, 'Kangkong', 'Vegetables', 5.00, 'kg', 1.00, 40.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(28, 'Sitaw (String Beans)', 'Vegetables', 3.00, 'kg', 1.00, 80.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(29, 'Eggplant', 'Vegetables', 5.00, 'kg', 1.00, 60.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(30, 'Banana Blossom', 'Vegetables', 3.00, 'kg', 1.00, 50.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(31, 'Cabbage', 'Vegetables', 5.00, 'kg', 1.00, 45.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(32, 'Potatoes', 'Vegetables', 10.00, 'kg', 2.00, 70.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(33, 'Carrots', 'Vegetables', 5.00, 'kg', 1.00, 80.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(34, 'Ginger', 'Vegetables', 2.00, 'kg', 0.50, 150.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(35, 'Green Chili', 'Vegetables', 1.00, 'kg', 0.30, 200.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(36, 'Tamarind', 'Vegetables', 2.00, 'kg', 0.50, 100.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(37, 'Eggs', 'Dairy & Eggs', 22.00, 'dozen', 5.00, 90.00, NULL, 1, 1, '2026-02-05 14:34:27', '2026-02-05 14:35:58'),
(38, 'Butter', 'Dairy & Eggs', 15.00, 'kg', 6.00, 450.00, NULL, 1, 1, '2026-02-05 14:34:27', '2026-03-01 13:00:39'),
(39, 'Cheese (Cheddar)', 'Dairy & Eggs', 3.00, 'kg', 0.50, 380.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(40, 'Evaporated Milk', 'Dairy & Eggs', 24.00, 'can', 6.00, 35.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(41, 'Cooking Oil', 'Cooking Oil', 20.00, 'L', 5.00, 85.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(42, 'Olive Oil', 'Cooking Oil', 2.00, 'L', 0.50, 450.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(43, 'Soy Sauce', 'Sauces & Condiments', 10.00, 'L', 2.00, 60.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(44, 'Vinegar', 'Sauces & Condiments', 10.00, 'L', 2.00, 40.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(45, 'Fish Sauce (Patis)', 'Sauces & Condiments', 5.00, 'L', 1.00, 55.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(46, 'Oyster Sauce', 'Sauces & Condiments', 5.00, 'bottle', 1.00, 85.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(47, 'Teriyaki Sauce', 'Sauces & Condiments', 3.00, 'bottle', 1.00, 150.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(48, 'BBQ Sauce', 'Sauces & Condiments', 3.00, 'bottle', 1.00, 120.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(49, 'Hot Sauce (Sriracha)', 'Sauces & Condiments', 3.00, 'bottle', 1.00, 180.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(50, 'Honey', 'Sauces & Condiments', 2.00, 'bottle', 0.50, 250.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(51, 'Mustard', 'Sauces & Condiments', 2.00, 'bottle', 0.50, 120.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(52, 'Ketchup', 'Sauces & Condiments', 5.00, 'bottle', 1.00, 75.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(53, 'Mayonnaise', 'Sauces & Condiments', 3.00, 'bottle', 1.00, 150.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(54, 'Peanut Butter', 'Sauces & Condiments', 3.00, 'bottle', 1.00, 180.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(55, 'Bagoong (Shrimp Paste)', 'Sauces & Condiments', 2.00, 'bottle', 0.50, 120.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(56, 'Liver Spread', 'Sauces & Condiments', 3.00, 'can', 1.00, 45.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(57, 'Buffalo Sauce', 'Sauces & Condiments', 2.00, 'bottle', 0.50, 200.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(58, 'Salt', 'Spices & Seasonings', 5.00, 'kg', 1.00, 25.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(59, 'Black Pepper', 'Spices & Seasonings', 1.00, 'kg', 0.20, 350.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(60, 'Paprika', 'Spices & Seasonings', 0.50, 'kg', 0.10, 400.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(61, 'Chili Flakes', 'Spices & Seasonings', 0.50, 'kg', 0.10, 300.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(62, 'MSG (Vetsin)', 'Spices & Seasonings', 1.00, 'kg', 0.20, 150.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(63, 'Chicken Powder', 'Spices & Seasonings', 2.00, 'kg', 0.50, 280.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(64, 'Bay Leaves', 'Spices & Seasonings', 0.20, 'kg', 0.05, 500.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(65, 'Annatto (Atsuete)', 'Spices & Seasonings', 0.50, 'kg', 0.10, 200.00, '2026-04-17', 1, 1, '2026-02-05 14:34:27', '2026-03-01 13:46:10'),
(66, 'Iced Tea Powder', 'Beverages', 5.00, 'kg', 1.00, 180.00, '2026-03-30', 1, 1, '2026-02-05 14:34:27', '2026-03-01 13:45:45'),
(67, 'Softdrinks (Assorted)', 'Beverages', 48.00, 'bottle', 12.00, 25.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(68, 'Mineral Water', 'Beverages', 48.00, 'bottle', 12.00, 15.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(70, 'Siomai (frozen)', 'Others', 100.00, 'pcs', 30.00, 8.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(71, 'Shanghai Lumpia (frozen)', 'Others', 100.00, 'pcs', 30.00, 10.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(72, 'French Fries (frozen)', 'Others', 10.00, 'kg', 2.00, 150.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(73, 'Bread Crumbs', 'Others', 3.00, 'kg', 0.50, 120.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(74, 'All-Purpose Flour', 'Others', 5.00, 'kg', 1.00, 55.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(75, 'Cornstarch', 'Others', 2.00, 'kg', 0.50, 80.00, NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27');

-- --------------------------------------------------------

--
-- Table structure for table `ingredient_logs`
--

CREATE TABLE `ingredient_logs` (
  `id` int NOT NULL,
  `ingredient_id` int NOT NULL,
  `transaction_type` enum('stock_in','stock_out','adjustment') COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ingredient_logs`
--

INSERT INTO `ingredient_logs` (`id`, `ingredient_id`, `transaction_type`, `quantity`, `notes`, `created_by`, `created_at`) VALUES
(1, 37, 'stock_in', 2.00, '', 1, '2026-02-05 14:35:58'),
(2, 38, 'stock_in', 10.00, '', 1, '2026-03-01 13:00:39');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `stock_quantity` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `category_id`, `name`, `description`, `price`, `image`, `is_available`, `stock_quantity`, `created_at`, `updated_at`) VALUES
(1, 1, 'CHICKEN', 'Kokok signature chicken', 180.00, 'CHICKEN Kokok signature chicken.jpg', 1, 49, '2026-02-01 06:08:25', '2026-03-25 14:24:00'),
(2, 1, 'PAPAYAN (Sharing)', 'Traditional Filipino papaya dish for sharing', 450.00, 'PAPAYAN (Sharing) Traditional Filipino papaya dish for sharing.jpg', 1, 19, '2026-02-01 06:08:25', '2026-03-25 14:37:32'),
(3, 1, 'KARE-KARE (Sharing)', 'Peanut stew with vegetables for sharing', 520.00, 'KARE-KARE (Sharing) Peanut stew with vegetables for sharing.jpg', 1, 13, '2026-02-01 06:08:25', '2026-03-25 14:36:19'),
(4, 1, 'KALDERETA (Sharing)', 'Filipino beef stew for sharing', 480.00, 'KALDERETA (Sharing) Filipino beef stew for sharing.jpg', 1, 13, '2026-02-01 06:08:25', '2026-03-25 14:36:19'),
(5, 1, 'SINIGANG na BABOY (Sharing)', 'Sour pork soup for sharing', 420.00, 'SINIGANG na BABOY (Sharing) Sour pork soup for sharing.jpg', 1, 20, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(6, 1, 'BULALO (Sharing)', 'Beef bone marrow soup for sharing', 550.00, '698551344f28e_1770344756.jpg', 1, 10, '2026-02-01 06:08:25', '2026-02-06 02:25:56'),
(7, 1, 'PORK W/ RICE', 'Grilled pork with rice', 150.00, NULL, 1, 30, '2026-02-01 06:08:25', '2026-02-05 13:54:50'),
(8, 1, 'PORK GRILL W/ RICE', 'Grilled pork with rice', 160.00, 'PORK GRILL W RICE Grilled pork with rice.jpg', 1, 30, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(9, 1, 'PIGAR PIGAR (Sharing)', 'Stir-fried beef strips for sharing', 380.00, 'PIGAR PIGAR (Sharing) Stir-fried beef strips for sharing.jpg', 1, 13, '2026-02-01 06:08:25', '2026-03-25 14:37:32'),
(10, 2, 'BUTTERED SHRIMP', 'Shrimp in butter sauce', 380.00, 'BUTTERED SHRIMP Shrimp in butter sauce.jpg', 1, 25, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(11, 2, 'MIXED SEAFOODS', 'Assorted seafood platter', 350.00, 'MIXED SEAFOODS Assorted seafood platter.jpg', 1, 20, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(12, 2, 'SINIGANG NA HIPON', 'Sour shrimp soup', 320.00, 'SINIGANG NA HIPON Sour shrimp soup.jpg', 1, 25, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(13, 2, 'NILASING NA HIPON', 'Drunken shrimp', 360.00, 'NILASING NA HIPON Drunken shrimp.jpg', 1, 20, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(14, 3, 'SIZZLING CHICKEN', 'Sizzling chicken with unlimited rice and drinks', 220.00, 'SIZZLING CHICKEN Sizzling chicken with unlimited rice and drinks.jpg', 1, 40, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(15, 3, 'SIZZLING HUNGARIAN', 'Sizzling hungarian sausage with unlimited rice and drinks', 190.00, 'SIZZLING HUNGARIAN Sizzling hungarian sausage with unlimited rice and drinks.jpg', 1, 35, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(16, 3, 'SIZZLING BURGER PATTIES', 'Sizzling burger patties with unlimited rice and drinks', 180.00, 'SIZZLING BURGER PATTIES Sizzling burger patties with unlimited rice and drinks.jpg', 1, 40, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(17, 3, 'SIZZLING PORKCHOP', 'Sizzling porkchop with unlimited rice and drinks', 210.00, 'SIZZLING PORKCHOP Sizzling porkchop with unlimited rice and drinks.jpg', 1, 30, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(18, 3, 'SIZZLING LECHON KAWALI', 'Sizzling crispy pork belly with unlimited rice and drinks', 250.00, 'SIZZLING LECHON KAWALI Sizzling crispy pork belly with unlimited rice and drinks.jpg', 1, 25, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(19, 3, 'SIZZLING LIEMPIO', 'Sizzling pork belly with unlimited rice and drinks', 230.00, 'SIZZLING LIEMPIO Sizzling pork belly with unlimited rice and drinks.jpg', 1, 25, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(20, 3, 'SIZZLING CHICKEN INASAL', 'Sizzling grilled chicken inasal with unlimited rice and drinks', 220.00, 'SIZZLING CHICKEN INASAL Sizzling grilled chicken inasal with unlimited rice and drinks.jpg', 1, 35, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(21, 4, 'TOPSILOG', 'Beef tapa, fried egg, and garlic rice', 120.00, 'TOPSILOG Beef tapa, fried egg, and garlic rice.jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(22, 4, 'CHICKENSILOG', 'Fried chicken, fried egg, and garlic rice', 130.00, 'CHICKENSILOG Fried chicken, fried egg, and garlic rice.jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(23, 4, 'HAISILOG', 'Fried fish, fried egg, and garlic rice', 110.00, 'HAISILOG Fried fish, fried egg, and garlic rice.jpg', 1, 40, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(24, 4, 'LONGSILOG', 'Longganisa, fried egg, and garlic rice', 130.00, 'LONGSILOG Longganisa, fried egg, and garlic rice.jpg', 1, 45, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(25, 4, 'PORKSILOG', 'Pork, fried egg, and garlic rice', 125.00, 'PORKSILOG Pork, fried egg, and garlic rice.jpg', 1, 40, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(26, 4, 'BANGSILOG', 'Bangus (milkfish), fried egg, and garlic rice', 115.00, 'BANGSILOG Bangus (milkfish), fried egg, and garlic rice.jpg', 1, 35, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(27, 4, 'POTSILOG', 'Pork tocino, fried egg, and garlic rice', 100.00, 'POTSILOG Pork tocino, fried egg, and garlic rice.jpg', 1, 45, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(28, 4, 'SIOMSILOG', 'Siomai, fried egg, and garlic rice', 110.00, 'SIOMSILOG Siomai, fried egg, and garlic rice.jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(29, 4, 'HOTTSILOG', 'Hotdog, fried egg, and garlic rice', 115.00, 'HOTTSILOG Hotdog, fried egg, and garlic rice.jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(30, 4, 'CORNSILOG', 'Corned beef, fried egg, and garlic rice', 105.00, 'CORNSILOG Corned beef, fried egg, and garlic rice.jpg', 1, 45, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(31, 4, 'SHANGSILOG', 'Shanghai rolls, fried egg, and garlic rice', 130.00, 'SHANGSILOG Shanghai rolls, fried egg, and garlic rice.jpg', 1, 40, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(32, 5, 'KOROK SULIT', 'Unlimited rice and drinks', 299.00, NULL, 1, 30, '2026-02-01 06:08:25', '2026-02-05 13:55:27'),
(33, 5, 'SIZZLING OINK OINK', 'Sizzling pork with unlimited rice and drinks', 320.00, 'SIZZLING OINK OINK Sizzling pork with unlimited rice and drinks.jpg', 1, 25, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(34, 5, 'KOKOK CW3', 'UPCS wings with unlimited rice and drinks', 350.00, NULL, 1, 25, '2026-02-01 06:08:25', '2026-02-05 13:55:11'),
(35, 5, 'KOKOK UNLI WINGS', 'Unlimited wings, rice, and drinks (2 hours)', 399.00, 'KOKOK UNLI WINGS Unlimited wings, rice, and drinks (2 hours).jpg', 1, 20, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(36, 6, 'UNLI RICE', 'Unlimited rice', 50.00, '6984a119c1776_1770299673.jpg', 1, 100, '2026-02-01 06:08:25', '2026-02-05 13:54:33'),
(37, 6, 'SIZZ PORK SISIG - CW1 (SOLO)', 'Sizzling pork sisig solo', 180.00, 'SIZZ PORK SISIG - CW1 (SOLO) Sizzling pork sisig solo.jpg', 1, 30, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(38, 6, 'SIZZ PORK SISIG - CW2 (W/FRIES)', 'Sizzling pork sisig with fries', 220.00, 'SIZZ PORK SISIG - CW2 (WFRIES) Sizzling pork sisig with fries.jpg', 1, 25, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(39, 6, 'SIZZ PORK SISIG - CW3 (UNLI RICE)', 'Sizzling pork sisig with unlimited rice', 250.00, 'SIZZ PORK SISIG - CW3 (UNLI RICE) Sizzling pork sisig with unlimited rice.jpg', 1, 23, '2026-02-01 06:08:25', '2026-02-21 15:11:38'),
(40, 6, 'SIZZ PORK SISIG - CW4 (UNLI WINGS)', 'Sizzling pork sisig with unlimited wings', 380.00, 'SIZZ PORK SISIG - CW4 (UNLI WINGS) Sizzling pork sisig with unlimited wings.jfif', 1, 15, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(41, 6, 'CHICKEN WINGS - CW3 (4PCS)', '4 pieces chicken wings', 220.00, 'CHICKEN WINGS - CW3 (4PCS) 4 pieces chicken wings.jpg', 1, 40, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(42, 6, 'KOKOK INASAL', 'Grilled chicken inasal', 180.00, 'KOKOK INASAL Grilled chicken inasal.jpg', 1, 35, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(43, 6, 'LIEMPO INASAL', 'Grilled pork belly', 200.00, 'LIEMPO INASAL Grilled pork belly.jpg', 1, 30, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(44, 6, 'LECHON KAWALI', 'Crispy fried pork belly', 220.00, 'LECHON KAWALI Crispy fried pork belly.jfif', 1, 25, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(45, 6, 'KS FRIED CHICKEN - KS1 (SOLO)', 'Fried chicken solo', 120.00, 'KS FRIED CHICKEN - KS1 (SOLO) Fried chicken solo.jpg', 1, 40, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(46, 6, 'KS FRIED CHICKEN - KS2 (UNLI RICE)', 'Fried chicken with unlimited rice', 180.00, 'KS FRIED CHICKEN - KS2 (UNLI RICE) Fried chicken with unlimited rice.jpg', 1, 35, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(47, 6, 'KS FRIED CHICKEN - KS3 (JUMBO)', 'Jumbo fried chicken', 220.00, 'KS FRIED CHICKEN - KS3 (JUMBO) Jumbo fried chicken.jpg', 1, 25, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(48, 6, 'KFC FRIED CHICKEN - KFC1 (SOLO)', 'Kentucky-style fried chicken solo', 130.00, 'KFC FRIED CHICKEN - KFC1 (SOLO) Kentucky-style fried chicken solo.jpg', 1, 40, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(49, 6, 'KFC FRIED CHICKEN - KFC2 (W/FRIES)', 'Kentucky-style fried chicken with fries', 170.00, 'KFC FRIED CHICKEN - KFC2 (WFRIES) Kentucky-style fried chicken with fries.jpg', 1, 35, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(50, 6, 'KFC FRIED CHICKEN - KFC3 (2PCS)', 'Kentucky-style fried chicken 2 pieces', 250.00, 'KFC FRIED CHICKEN - KFC3 (2PCS) Kentucky-style fried chicken 2 piece.jpg', 1, 25, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(51, 7, 'BUTTERED CREAMY', 'Chicken wings in buttered creamy sauce (Add ₱20 for extra sauce)', 20.00, NULL, 1, 49, '2026-02-01 06:08:25', '2026-02-21 14:45:12'),
(52, 7, 'SALTED CHEESY', 'Chicken wings with salted cheese flavor (Add ₱20 for extra sauce)', 20.00, 'SALTED CHEESY Chicken wings with salted cheese flavor (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(53, 7, 'GARLIC HONEY', 'Chicken wings with garlic honey glaze (Add ₱20 for extra sauce)', 20.00, 'GARLIC HONEY Chicken wings with garlic honey glaze (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(54, 7, 'BUTTERED SWEET', 'Chicken wings in buttered sweet sauce (Add ₱20 for extra sauce)', 20.00, 'BUTTERED SWEET Chicken wings in buttered sweet sauce (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(55, 7, 'BBQ TERIYAKI', 'Chicken wings with BBQ teriyaki sauce (Add ₱20 for extra sauce)', 20.00, 'BBQ TERIYAKI Chicken wings with BBQ teriyaki sauce (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(56, 7, 'HONEY MUSTARD', 'Chicken wings with honey mustard sauce (Add ₱20 for extra sauce)', 20.00, 'HONEY MUSTARD Chicken wings with honey mustard sauce (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(57, 7, 'SPICY BUTTER', 'Chicken wings in spicy butter sauce (Add ₱20 for extra sauce)', 20.00, 'SPICY BUTTER Chicken wings in spicy butter sauce (Add ₱20 for extra sauce).jfif', 1, 49, '2026-02-01 06:08:25', '2026-02-21 14:45:12'),
(58, 7, 'BUFFALO CHILI CHEESE', 'Chicken wings with buffalo chili cheese (Add ₱20 for extra sauce)', 20.00, 'BUFFALO CHILI CHEESE Chicken wings with buffalo chili cheese (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(59, 7, 'HONEY SPICY', 'Chicken wings with honey spicy glaze (Add ₱20 for extra sauce)', 20.00, 'HONEY SPICY Chicken wings with honey spicy glaze (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(60, 7, 'SPICY BBQ', 'Chicken wings with spicy BBQ sauce (Add ₱20 for extra sauce)', 20.00, 'SPICY BBQ Chicken wings with spicy BBQ sauce (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(61, 7, 'SRIRACHA SPICY KOREA', 'Chicken wings with sriracha Korean spice (Add ₱20 for extra sauce)', 20.00, 'SRIRACHA SPICY KOREA Chicken wings with sriracha Korean spice (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(62, 7, 'SWEET & SPICY', 'Chicken wings with sweet and spicy sauce (Add ₱20 for extra sauce)', 20.00, 'SWEET & SPICY Chicken wings with sweet and spicy sauce (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `order_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_type` enum('dine-in','takeout') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dine-in',
  `customer_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','ready','completed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount_tendered` decimal(10,2) DEFAULT NULL,
  `change_amount` decimal(10,2) DEFAULT NULL,
  `special_instructions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `discount_type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_amount` decimal(10,2) DEFAULT '0.00',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `order_type`, `customer_name`, `customer_phone`, `customer_email`, `customer_address`, `total_amount`, `status`, `payment_method`, `amount_tendered`, `change_amount`, `special_instructions`, `discount_type`, `discount_amount`, `created_at`, `updated_at`) VALUES
(13, 'KOK202602094867', 'dine-in', 'Guest', NULL, NULL, NULL, 1100.00, 'completed', NULL, NULL, NULL, '', NULL, 0.00, '2026-02-09 13:53:40', '2026-02-09 14:20:59'),
(14, 'KOK202602098466', 'dine-in', 'Guest', NULL, NULL, NULL, 770.00, 'completed', NULL, 1000.00, 230.00, '', NULL, 0.00, '2026-02-09 14:24:27', '2026-02-21 14:49:39'),
(15, 'KOK202602215003', 'dine-in', 'Guest', NULL, NULL, NULL, 40.00, 'processing', NULL, NULL, NULL, '', NULL, 0.00, '2026-02-21 14:45:12', '2026-02-21 15:12:20'),
(16, 'KOK202602218638', 'dine-in', 'Guest', NULL, NULL, NULL, 500.00, 'pending', NULL, NULL, NULL, '', NULL, 0.00, '2026-02-21 15:11:38', '2026-02-21 15:11:38'),
(17, 'KOK202603258662', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, 660.00, 'ready', NULL, 1000.00, 340.00, '', NULL, 0.00, '2026-03-25 14:24:00', '2026-03-25 14:38:03'),
(18, 'KOK202603253834', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, 1520.00, 'cancelled', NULL, NULL, NULL, '', NULL, 0.00, '2026-03-25 14:36:19', '2026-03-25 14:36:25'),
(19, 'KOK202603253320', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, 1210.00, 'processing', NULL, 2000.00, 790.00, '', NULL, 0.00, '2026-03-25 14:37:32', '2026-03-25 14:37:48');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `menu_item_id` int NOT NULL,
  `item_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `special_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_item_id`, `item_name`, `quantity`, `price`, `subtotal`, `special_notes`) VALUES
(18, 13, 6, 'BULALO (Sharing)', 2, 550.00, 1100.00, NULL),
(19, 14, 2, 'PAPAYAN (Sharing)', 1, 450.00, 450.00, NULL),
(20, 14, 8, 'PORK GRILL W/ RICE', 2, 160.00, 320.00, NULL),
(21, 15, 51, 'BUTTERED CREAMY', 1, 20.00, 20.00, NULL),
(22, 15, 57, 'SPICY BUTTER', 1, 20.00, 20.00, NULL),
(23, 16, 39, 'SIZZ PORK SISIG - CW3 (UNLI RICE)', 2, 250.00, 500.00, NULL),
(24, 17, 4, 'KALDERETA (Sharing)', 1, 480.00, 480.00, NULL),
(25, 17, 1, 'CHICKEN', 1, 180.00, 180.00, NULL),
(26, 18, 4, 'KALDERETA (Sharing)', 1, 480.00, 480.00, NULL),
(27, 18, 3, 'KARE-KARE (Sharing)', 2, 520.00, 1040.00, NULL),
(28, 19, 2, 'PAPAYAN (Sharing)', 1, 450.00, 450.00, NULL),
(29, 19, 9, 'PIGAR PIGAR (Sharing)', 2, 380.00, 760.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','staff') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff',
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `role`, `email`, `phone`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin', 'admin@kokokchicken.com', '09705527876', 'active', '2026-02-01 06:08:25', '2026-03-01 12:37:41'),
(2, 'staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Staff User', 'staff', 'staff@kokokchicken.com', '09123456790', 'active', '2026-02-01 10:17:47', '2026-02-01 10:17:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_display_order` (`display_order`);

--
-- Indexes for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_quantity` (`quantity`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `ingredient_logs`
--
ALTER TABLE `ingredient_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ingredient_id` (`ingredient_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_available` (`is_available`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD UNIQUE KEY `unique_order_number` (`order_number`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order` (`order_id`),
  ADD KEY `idx_menu_item` (`menu_item_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `ingredient_logs`
--
ALTER TABLE `ingredient_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD CONSTRAINT `ingredients_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ingredients_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `ingredient_logs`
--
ALTER TABLE `ingredient_logs`
  ADD CONSTRAINT `ingredient_logs_ibfk_1` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ingredient_logs_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
