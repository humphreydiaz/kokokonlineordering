-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql213.infinityfree.com
-- Generation Time: Mar 31, 2026 at 10:50 AM
-- Server version: 11.4.10-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_41086438_kokok_ordering_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `display_order`, `status`, `created_at`) VALUES
(1, 'KOKOK MEALS', 'Main meals and sharing dishes', 1, 'active', '2026-02-01 06:08:25'),
(2, 'SEAFOODS DELIGHT', 'Fresh seafood dishes', 2, 'active', '2026-02-01 06:08:25'),
(3, 'SIZZLING (UNLI RICE & DRINKS)', 'Sizzling plates with unlimited rice and drinks', 3, 'active', '2026-02-01 06:08:25'),
(4, 'SILOG MEALS', 'Filipino breakfast meals', 4, 'active', '2026-02-01 06:08:25'),
(5, 'KOKOKS UNLI', 'Unlimited rice and drinks meals', 5, 'active', '2026-02-01 06:08:25'),
(6, 'A LA CARTE / COMBO', 'Individual items and combo meals', 6, 'active', '2026-02-01 06:08:25'),
(7, 'CHICKEN WINGS', 'Various chicken wing flavors', 7, 'active', '2026-02-01 06:08:25'),
(8, 'APPETIZER', 'The Best Way to Start Your Day/Meal', 10, 'active', '2026-02-06 01:25:04'),
(18, 'Add Ons', 'Complete your meal with these affordable extras, from extra rice and fried eggs to savory grilled skewers and crispy lumpia. Perfect for sharing or making your meal more satisfying.', 9, 'active', '2026-03-25 21:39:16'),
(19, 'BILAO BUNDLE', 'Bundle the Bilao, Bring the Fun', 5, 'active', '2026-03-27 12:20:59'),
(20, 'DRINKS', 'Drinks', 8, 'active', '2026-03-29 07:52:15');

-- --------------------------------------------------------

--
-- Table structure for table `ingredients`
--

CREATE TABLE `ingredients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `quantity` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unit` varchar(20) NOT NULL DEFAULT 'kg',
  `min_stock_level` decimal(10,2) DEFAULT 10.00,
  `cost_per_unit` decimal(10,2) DEFAULT 0.00,
  `expiry_date` date DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ingredients`
--

INSERT INTO `ingredients` (`id`, `name`, `category`, `quantity`, `unit`, `min_stock_level`, `cost_per_unit`, `expiry_date`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Chicken (whole)', 'Meat & Poultry', '89.50', 'kg', '10.00', '180.00', NULL, 1, 1, '2026-02-05 14:34:27', '2026-03-29 14:02:27'),
(2, 'Chicken Wings', 'Meat & Poultry', '50.00', 'kg', '8.00', '200.00', NULL, 1, 1, '2026-02-05 14:34:27', '2026-03-31 14:48:27'),
(3, 'Pork Belly (Liempo)', 'Meat & Poultry', '25.00', 'kg', '5.00', '280.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(4, 'Pork Chop', 'Meat & Poultry', '20.00', 'kg', '5.00', '260.00', NULL, 1, 1, '2026-02-05 14:34:27', '2026-03-02 02:11:59'),
(5, 'Beef (for Tapa)', 'Meat & Poultry', '15.00', 'kg', '3.00', '350.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(6, 'Beef Bone Marrow (Bulalo)', 'Meat & Poultry', '20.00', 'kg', '5.00', '320.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(7, 'Beef (for Kaldereta)', 'Meat & Poultry', '15.00', 'kg', '3.00', '380.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(8, 'Pork (for Sinigang)', 'Meat & Poultry', '20.00', 'kg', '5.00', '250.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(9, 'Ground Pork (Sisig)', 'Meat & Poultry', '15.00', 'kg', '3.00', '220.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(10, 'Longganisa', 'Meat & Poultry', '10.00', 'kg', '3.00', '280.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(11, 'Hotdog', 'Meat & Poultry', '50.00', 'pcs', '20.00', '15.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(12, 'Hungarian Sausage', 'Meat & Poultry', '30.00', 'pcs', '10.00', '35.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(13, 'Burger Patties', 'Meat & Poultry', '39.00', 'pcs', '15.00', '25.00', NULL, 1, 1, '2026-02-05 14:34:27', '2026-03-31 11:36:36'),
(14, 'Tocino', 'Meat & Poultry', '22.00', 'pack', '10.00', '150.00', NULL, 1, 1, '2026-02-05 14:34:27', '2026-03-29 13:53:33'),
(15, 'Corned Beef', 'Meat & Poultry', '11.00', 'can', '5.00', '85.00', NULL, 1, 1, '2026-02-05 14:34:27', '2026-03-29 10:00:39'),
(16, 'Shrimp (medium)', 'Seafood', '10.00', 'kg', '3.00', '450.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(17, 'Bangus (Milkfish)', 'Seafood', '20.00', 'pcs', '5.00', '120.00', NULL, 1, 1, '2026-02-05 14:34:27', '2026-03-29 14:17:21'),
(18, 'Fish Fillet', 'Seafood', '10.00', 'kg', '3.00', '280.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(19, 'Mixed Seafood', 'Seafood', '8.00', 'kg', '2.00', '380.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(20, 'Squid', 'Seafood', '5.00', 'kg', '2.00', '350.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(21, 'Rice (Sinandomeng)', 'Rice & Grains', '99.00', 'kg', '25.00', '55.00', NULL, 1, 1, '2026-02-05 14:34:27', '2026-02-28 03:42:49'),
(22, 'Garlic Rice Mix', 'Rice & Grains', '5.00', 'kg', '1.00', '150.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(23, 'Garlic', 'Vegetables', '5.00', 'kg', '1.00', '120.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(24, 'Onion', 'Vegetables', '10.00', 'kg', '2.00', '80.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(25, 'Tomatoes', 'Vegetables', '8.00', 'kg', '2.00', '60.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(26, 'Papaya (green)', 'Vegetables', '10.00', 'kg', '2.00', '50.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(27, 'Kangkong', 'Vegetables', '5.00', 'kg', '1.00', '40.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(29, 'Eggplant', 'Vegetables', '5.00', 'kg', '1.00', '60.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(30, 'Banana Blossom', 'Vegetables', '3.00', 'kg', '1.00', '50.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(31, 'Cabbage', 'Vegetables', '5.00', 'kg', '1.00', '45.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(32, 'Potatoes', 'Vegetables', '10.00', 'kg', '2.00', '70.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(33, 'Carrots', 'Vegetables', '5.00', 'kg', '1.00', '80.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(34, 'Ginger', 'Vegetables', '2.00', 'kg', '0.50', '150.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(35, 'Green Chili', 'Vegetables', '1.00', 'kg', '0.30', '200.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(36, 'Tamarind', 'Vegetables', '2.00', 'kg', '0.50', '100.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(37, 'Eggs', 'Dairy & Eggs', '0.00', 'dozen', '0.00', '90.00', NULL, 1, 1, '2026-02-05 14:34:27', '2026-03-29 14:17:02'),
(38, 'Butter', 'Dairy & Eggs', '50.00', 'pack', '25.00', '10.00', NULL, 1, 1, '2026-02-05 14:34:27', '2026-03-02 08:08:01'),
(39, 'Cheese (Cheddar)', 'Dairy & Eggs', '3.00', 'kg', '0.50', '380.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(40, 'Evaporated Milk', 'Dairy & Eggs', '24.00', 'can', '6.00', '35.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(41, 'Cooking Oil', 'Cooking Oil', '60.00', 'L', '20.00', '85.00', NULL, 1, 1, '2026-02-05 14:34:27', '2026-03-23 08:13:59'),
(42, 'Olive Oil', 'Cooking Oil', '20.00', 'L', '10.00', '200.00', NULL, 1, 1, '2026-02-05 14:34:27', '2026-03-02 08:11:32'),
(43, 'Soy Sauce', 'Sauces & Condiments', '10.00', 'L', '2.00', '60.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(44, 'Vinegar', 'Sauces & Condiments', '10.00', 'L', '2.00', '40.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(45, 'Fish Sauce (Patis)', 'Sauces & Condiments', '5.00', 'L', '1.00', '55.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(46, 'Oyster Sauce', 'Sauces & Condiments', '5.00', 'bottle', '1.00', '85.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(47, 'Teriyaki Sauce', 'Sauces & Condiments', '3.00', 'bottle', '1.00', '150.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(48, 'BBQ Sauce', 'Sauces & Condiments', '3.00', 'bottle', '1.00', '120.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(49, 'Hot Sauce (Sriracha)', 'Sauces & Condiments', '3.00', 'bottle', '1.00', '180.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(50, 'Honey', 'Sauces & Condiments', '2.00', 'bottle', '0.50', '250.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(51, 'Mustard', 'Sauces & Condiments', '2.00', 'bottle', '0.50', '120.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(52, 'Ketchup', 'Sauces & Condiments', '5.00', 'bottle', '1.00', '75.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(53, 'Mayonnaise', 'Sauces & Condiments', '3.00', 'bottle', '1.00', '150.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(54, 'Peanut Butter', 'Sauces & Condiments', '3.00', 'bottle', '1.00', '180.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(55, 'Bagoong (Shrimp Paste)', 'Sauces & Condiments', '2.00', 'bottle', '0.50', '120.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(56, 'Liver Spread', 'Sauces & Condiments', '3.00', 'can', '1.00', '45.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(57, 'Buffalo Sauce', 'Sauces & Condiments', '2.00', 'bottle', '0.50', '200.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(58, 'Salt', 'Spices & Seasonings', '5.00', 'kg', '1.00', '25.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(59, 'Black Pepper', 'Spices & Seasonings', '1.00', 'kg', '0.20', '350.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(60, 'Paprika', 'Spices & Seasonings', '0.50', 'kg', '0.10', '400.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(61, 'Chili Flakes', 'Spices & Seasonings', '0.50', 'kg', '0.10', '300.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(62, 'MSG (Vetsin)', 'Spices & Seasonings', '1.00', 'kg', '0.20', '150.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(63, 'Chicken Powder', 'Spices & Seasonings', '2.00', 'kg', '0.50', '280.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(64, 'Bay Leaves', 'Spices & Seasonings', '0.20', 'kg', '0.05', '500.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(65, 'Annatto (Atsuete)', 'Spices & Seasonings', '0.50', 'kg', '0.10', '200.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(67, 'Softdrinks (Coke 1.5)', 'Beverages', '67.00', 'L', '9.00', '90.00', NULL, 1, 1, '2026-02-05 14:34:27', '2026-03-29 08:56:26'),
(70, 'Siomai (frozen)', 'Others', '97.00', 'pcs', '30.00', '8.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-03-29 14:02:18'),
(71, 'Shanghai Lumpia (frozen)', 'Others', '100.00', 'pcs', '30.00', '10.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(72, 'French Fries (frozen)', 'Others', '10.00', 'kg', '2.00', '150.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(75, 'Cornstarch', 'Others', '2.00', 'kg', '0.50', '80.00', NULL, 1, NULL, '2026-02-05 14:34:27', '2026-02-05 14:34:27'),
(79, 'Magic sarap', 'Spices & Seasonings', '20.00', 'pack', '10.00', '10.00', NULL, 1, 1, '2026-02-28 11:15:49', '2026-03-02 08:13:05'),
(81, 'paminta', 'Spices & Seasonings', '75.00', 'pack', '8.00', '20.00', NULL, 1, 1, '2026-03-22 07:45:56', '2026-03-23 08:30:24'),
(82, 'Beef (Pigar-Pigar)', 'Meat & Poultry', '23.00', 'kg', '10.00', '400.00', NULL, 1, 1, '2026-03-28 12:18:59', '2026-03-28 13:33:06'),
(83, 'Softdrinks (Sprite 1.5)', 'Beverages', '34.50', 'L', '9.00', '90.00', NULL, 1, 1, '2026-03-29 07:59:22', '2026-03-29 08:56:26'),
(84, 'Chicken (Thigh)', 'Meat & Poultry', '50.00', 'pcs', '20.00', '85.00', NULL, 1, NULL, '2026-03-31 14:42:12', '2026-03-31 14:42:12');

-- --------------------------------------------------------

--
-- Table structure for table `ingredient_logs`
--

CREATE TABLE `ingredient_logs` (
  `id` int(11) NOT NULL,
  `ingredient_id` int(11) NOT NULL,
  `transaction_type` enum('stock_in','stock_out','adjustment') NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ingredient_logs`
--

INSERT INTO `ingredient_logs` (`id`, `ingredient_id`, `transaction_type`, `quantity`, `notes`, `created_by`, `created_at`) VALUES
(1, 37, 'stock_in', '2.00', '', 1, '2026-02-05 14:35:58'),
(4, 21, 'stock_out', '1.00', '', 1, '2026-02-28 03:42:49'),
(10, 79, 'stock_in', '20.00', 'Initial stock entry', 1, '2026-02-28 11:15:49'),
(14, 41, 'stock_in', '20.00', 'konti nalang', 1, '2026-03-01 14:06:16'),
(15, 41, 'stock_out', '10.00', '', 1, '2026-03-01 14:55:52'),
(16, 38, 'stock_out', '5.00', 'Auto stock-out: ingredient expired on 2026-03-02', NULL, '2026-03-02 01:23:49'),
(17, 38, 'stock_in', '20.00', '', 1, '2026-03-02 02:10:48'),
(18, 38, 'stock_out', '20.00', 'Auto stock-out: ingredient expired on 2026-03-02', NULL, '2026-03-02 02:11:11'),
(19, 4, 'stock_out', '20.00', '', 1, '2026-03-02 02:11:42'),
(20, 4, 'stock_in', '20.00', '', 1, '2026-03-02 02:11:59'),
(21, 38, 'stock_in', '20.00', '', 1, '2026-03-02 02:12:09'),
(22, 38, 'stock_out', '20.00', 'Auto stock-out: ingredient expired on 2026-03-02', NULL, '2026-03-02 02:12:18'),
(23, 38, 'stock_in', '20.00', '', 1, '2026-03-02 02:13:11'),
(24, 38, 'stock_out', '20.00', 'Auto stock-out: ingredient expired on 2026-03-02', NULL, '2026-03-02 02:13:31'),
(25, 15, 'adjustment', '-20.00', '', 1, '2026-03-02 02:13:31'),
(26, 38, 'adjustment', '10.00', '', 1, '2026-03-02 02:13:44'),
(27, 38, 'stock_out', '10.00', 'Auto stock-out: ingredient expired on 2026-03-02', NULL, '2026-03-02 02:13:57'),
(28, 15, 'stock_in', '10.00', '', 1, '2026-03-02 02:14:59'),
(29, 41, 'stock_out', '1.00', '', 1, '2026-03-02 02:16:00'),
(30, 41, 'stock_out', '0.00', '', 1, '2026-03-02 02:16:10'),
(31, 41, 'stock_out', '0.00', '', 1, '2026-03-02 02:16:17'),
(32, 37, 'stock_out', '1.00', '', 1, '2026-03-02 02:16:40'),
(33, 37, 'stock_out', '0.00', '', 1, '2026-03-02 02:17:19'),
(34, 37, 'stock_out', '0.00', '', 1, '2026-03-02 08:04:25'),
(35, 37, 'adjustment', '-21.00', '', 1, '2026-03-02 08:04:46'),
(36, 37, 'stock_in', '10.00', '', 1, '2026-03-02 08:04:58'),
(37, 38, 'adjustment', '10.00', '', 1, '2026-03-02 08:05:11'),
(38, 38, 'stock_in', '10.00', '', 1, '2026-03-02 08:05:23'),
(39, 38, 'adjustment', '-20.00', '', 1, '2026-03-02 08:05:41'),
(40, 38, 'adjustment', '10.00', '', 1, '2026-03-02 08:05:57'),
(41, 67, 'adjustment', '-46.00', '', 1, '2026-03-02 08:06:38'),
(42, 67, 'stock_in', '10.00', '', 1, '2026-03-02 08:06:49'),
(43, 67, 'adjustment', '38.00', '', 1, '2026-03-02 08:07:05'),
(44, 38, 'adjustment', '40.00', '', 1, '2026-03-02 08:08:01'),
(45, 41, 'adjustment', '-20.00', '', 1, '2026-03-02 08:08:25'),
(46, 41, 'adjustment', '1.00', '', 1, '2026-03-02 08:08:37'),
(47, 41, 'stock_in', '10.00', '', 1, '2026-03-02 08:08:50'),
(51, 42, 'adjustment', '18.00', '', 1, '2026-03-02 08:11:32'),
(52, 79, 'stock_in', '10.00', '', 1, '2026-03-02 08:12:30'),
(53, 79, 'adjustment', '-20.00', '', 1, '2026-03-02 08:12:48'),
(54, 79, 'stock_in', '10.00', '', 1, '2026-03-02 08:13:05'),
(55, 41, 'adjustment', '-20.00', '', 1, '2026-03-02 13:34:49'),
(56, 41, 'adjustment', '20.00', '', 1, '2026-03-18 04:13:32'),
(57, 41, 'adjustment', '0.00', 'limited stock only', 1, '2026-03-18 04:15:01'),
(58, 41, 'stock_in', '50.00', '', 1, '2026-03-18 04:15:14'),
(59, 67, 'stock_in', '5.00', '', 1, '2026-03-18 04:15:29'),
(60, 67, 'stock_out', '10.00', '', 1, '2026-03-18 04:15:52'),
(61, 67, 'stock_in', '50.00', '', 1, '2026-03-18 04:16:01'),
(62, 67, 'adjustment', '-45.00', '', 1, '2026-03-18 04:16:14'),
(75, 67, 'stock_in', '20.00', '', 1, '2026-03-22 07:44:54'),
(76, 81, 'stock_in', '10.00', 'Initial stock entry', 1, '2026-03-22 07:45:56'),
(77, 81, 'stock_out', '10.00', '', 1, '2026-03-22 07:46:17'),
(78, 81, 'stock_in', '10.00', '', 1, '2026-03-22 07:46:33'),
(82, 81, 'stock_in', '20.00', '', 1, '2026-03-23 07:03:46'),
(83, 41, 'stock_out', '10.00', '', 1, '2026-03-23 08:13:59'),
(86, 81, 'stock_in', '20.00', '', 1, '2026-03-23 08:29:04'),
(87, 81, 'stock_in', '25.00', '', 1, '2026-03-23 08:30:24'),
(101, 1, 'stock_in', '50.00', '', 1, '2026-03-27 13:50:22'),
(102, 1, 'stock_out', '50.00', '', 1, '2026-03-27 13:51:51'),
(103, 1, 'stock_in', '5.00', '', 1, '2026-03-27 14:07:58'),
(104, 1, 'adjustment', '-3.00', '', 1, '2026-03-27 14:09:15'),
(106, 82, 'stock_in', '50.00', 'Initial stock entry', 1, '2026-03-28 12:18:59'),
(107, 82, 'stock_out', '35.00', '', 1, '2026-03-28 12:21:10'),
(108, 82, 'stock_in', '10.00', '', 1, '2026-03-28 12:48:12'),
(109, 1, 'stock_in', '1.00', '', 1, '2026-03-29 02:19:26'),
(110, 83, 'stock_in', '36.00', 'Initial stock entry', 1, '2026-03-29 07:59:22'),
(111, 13, 'stock_in', '1.00', '', 1, '2026-03-29 09:16:33'),
(112, 15, 'stock_in', '2.50', '', 1, '2026-03-29 10:00:39'),
(113, 14, 'stock_in', '10.00', '', 1, '2026-03-29 13:36:03'),
(114, 14, 'stock_in', '10.00', '', 1, '2026-03-29 13:53:33'),
(115, 1, 'stock_in', '40.00', '', 1, '2026-03-29 14:02:27'),
(116, 17, 'stock_in', '6.00', '', 1, '2026-03-29 14:17:21'),
(117, 84, 'stock_in', '50.00', 'Initial stock entry', 1, '2026-03-31 14:42:12'),
(118, 2, 'stock_in', '20.00', '', 1, '2026-03-31 14:48:27');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `stock_quantity` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `category_id`, `name`, `description`, `price`, `image`, `is_available`, `stock_quantity`, `created_at`, `updated_at`) VALUES
(1, 1, 'CHICKEN', 'Kokok signature chicken', '280.00', '69c650ea47188_1774604522.jpg', 1, 20, '2026-02-01 06:08:25', '2026-03-31 11:39:05'),
(2, 1, 'Crispy Bagnet Kare Kare', 'Crispy. Creamy. Classic', '220.00', '69c660f1c8c84_1774608625.png', 1, 20, '2026-02-01 06:08:25', '2026-03-27 14:04:10'),
(3, 1, 'KARE-KARE (Sharing)', 'Peanut stew with vegetables for sharing', '180.00', 'KARE-KARE (Sharing) Peanut stew with vegetables for sharing.jpg', 0, 15, '2026-02-01 06:08:25', '2026-03-27 10:55:15'),
(4, 1, 'KALDERETA (Sharing)', 'Filipino beef stew for sharing', '250.00', 'KALDERETA (Sharing) Filipino beef stew for sharing.jpg', 1, 14, '2026-02-01 06:08:25', '2026-03-27 10:32:53'),
(6, 1, 'BULALO (Sharing)', 'Beef bone marrow soup for sharing', '300.00', '698551344f28e_1770344756.jpg', 0, 0, '2026-02-01 06:08:25', '2026-03-27 14:03:59'),
(7, 1, 'PORK W/ RICE', 'Grilled pork with rice', '150.00', '69a285cfa45fd_1772258767.jpg', 1, 30, '2026-02-01 06:08:25', '2026-02-28 06:06:07'),
(8, 1, 'PORK GRILL W/ RICE', 'Grilled pork with rice', '169.00', '69c65ff30f0e1_1774608371.png', 1, 27, '2026-02-01 06:08:25', '2026-03-27 10:46:49'),
(9, 1, 'PIGAR PIGAR (Sharing)', 'Stir-fried beef strips for sharing', '380.00', '69c65fb9ab51a_1774608313.png', 1, 13, '2026-02-01 06:08:25', '2026-03-28 13:33:06'),
(10, 2, 'BUTTERED SHRIMP', 'Shrimp in butter sauce', '380.00', 'BUTTERED SHRIMP Shrimp in butter sauce.jpg', 1, 25, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(11, 2, 'MIXED SEAFOODS', 'Assorted seafood platter', '350.00', 'MIXED SEAFOODS Assorted seafood platter.jpg', 0, 0, '2026-02-01 06:08:25', '2026-03-02 13:34:00'),
(12, 2, 'SINIGANG NA HIPON', 'Sour shrimp soup', '280.00', '69c667b320302_1774610355.png', 1, 23, '2026-02-01 06:08:25', '2026-03-27 11:19:38'),
(16, 3, 'SIZZLING BURGER PATTIES', 'Sizzling burger patties with unlimited rice and drinks', '149.00', 'SIZZLING BURGER PATTIES Sizzling burger patties with unlimited rice and drinks.jpg', 1, 38, '2026-02-01 06:08:25', '2026-03-31 11:36:36'),
(18, 3, 'SIZZLING LECHON KAWALI', 'Sizzling crispy pork belly with unlimited rice and drinks', '169.00', '69c6685ea91e9_1774610526.jpg', 1, 25, '2026-02-01 06:08:25', '2026-03-27 11:22:06'),
(19, 3, 'SIZZLING LIEMPIO (java rice)', 'Sizzling pork belly with unlimited rice and drinks', '169.00', '69c67c413ec50_1774615617.jpg', 1, 25, '2026-02-01 06:08:25', '2026-03-27 12:46:58'),
(20, 3, 'SIZZLING CHICKEN INASAL', 'Sizzling grilled chicken inasal with unlimited rice and drinks', '169.00', '69c651c8b2df1_1774604744.png', 1, 33, '2026-02-01 06:08:25', '2026-03-27 09:50:04'),
(21, 4, 'TAPSILOG', 'Beef tapa, fried egg, and garlic rice', '120.00', 'TOPSILOG Beef tapa, fried egg, and garlic rice.jpg', 1, 50, '2026-02-01 06:08:25', '2026-03-02 10:53:39'),
(24, 4, 'LONGSILOG', 'Longganisa, fried egg, and garlic rice', '130.00', 'LONGSILOG Longganisa, fried egg, and garlic rice.jpg', 1, 45, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(25, 4, 'PORKSILOG', 'Pork, fried egg, and garlic rice', '125.00', 'PORKSILOG Pork, fried egg, and garlic rice.jpg', 1, 40, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(26, 4, 'BANGSILOG', 'Bangus (milkfish), fried egg, and garlic rice', '115.00', 'BANGSILOG Bangus (milkfish), fried egg, and garlic rice.jpg', 1, 34, '2026-02-01 06:08:25', '2026-03-29 14:17:02'),
(28, 4, 'TOCILOG', 'Tocino, fried egg, and garlic rice', '110.00', '69c92a398559b_1774791225.jpg', 1, 44, '2026-02-01 06:08:25', '2026-03-29 13:53:02'),
(29, 4, 'HOTTSILOG', 'Hotdog, fried egg, and garlic rice', '115.00', 'HOTTSILOG Hotdog, fried egg, and garlic rice.jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(30, 4, 'CORNSILOG', 'Corned beef, fried egg, and garlic rice', '105.00', 'CORNSILOG Corned beef, fried egg, and garlic rice.jpg', 1, 42, '2026-02-01 06:08:25', '2026-03-29 10:00:01'),
(31, 4, 'SHANGSILOG', 'Shanghai rolls, fried egg, and garlic rice', '130.00', 'SHANGSILOG Shanghai rolls, fried egg, and garlic rice.jpg', 1, 40, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(35, 5, 'KOKOK UNLI WINGS', 'Unlimited wings, rice, and drinks (2 hours)', '299.00', 'KOKOK UNLI WINGS Unlimited wings, rice, and drinks (2 hours).jpg', 1, 20, '2026-02-01 06:08:25', '2026-03-02 11:04:12'),
(39, 6, 'SIZZ PORK SISIG - CW3 (UNLI RICE)', 'Sizzling pork sisig with unlimited rice', '149.00', 'SIZZ PORK SISIG - CW3 (UNLI RICE) Sizzling pork sisig with unlimited rice.jpg', 1, 25, '2026-02-01 06:08:25', '2026-03-02 11:01:04'),
(40, 6, 'SIZZ PORK SISIG - CW4 (UNLI WINGS)', 'Sizzling pork sisig with unlimited wings', '299.00', 'SIZZ PORK SISIG - CW4 (UNLI WINGS) Sizzling pork sisig with unlimited wings.jfif', 1, 15, '2026-02-01 06:08:25', '2026-03-02 11:00:46'),
(41, 6, 'CHICKEN WINGS - CW3 (4PCS)', '4 pieces chicken wings', '80.00', '69c669ceb5bc6_1774610894.png', 1, 40, '2026-02-01 06:08:25', '2026-03-27 12:39:21'),
(42, 6, 'KOKOK INASAL', 'Grilled chicken inasal', '180.00', 'KOKOK INASAL Grilled chicken inasal.jpg', 1, 35, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(43, 6, 'LIEMPO INASAL', 'Grilled pork belly', '200.00', 'LIEMPO INASAL Grilled pork belly.jpg', 1, 30, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(44, 6, 'LECHON KAWALI', 'Crispy fried pork belly', '220.00', 'LECHON KAWALI Crispy fried pork belly.jfif', 1, 25, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(45, 6, 'KS FRIED CHICKEN - KS1 (SOLO)', 'Fried chicken solo', '120.00', 'KS FRIED CHICKEN - KS1 (SOLO) Fried chicken solo.jpg', 1, 40, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(46, 6, 'KS FRIED CHICKEN - KS2 (UNLI RICE)', 'Fried chicken with unlimited rice', '180.00', 'KS FRIED CHICKEN - KS2 (UNLI RICE) Fried chicken with unlimited rice.jpg', 1, 35, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(47, 6, 'KS FRIED CHICKEN - KS3 (JUMBO)', 'Jumbo fried chicken', '220.00', 'KS FRIED CHICKEN - KS3 (JUMBO) Jumbo fried chicken.jpg', 0, 25, '2026-02-01 06:08:25', '2026-03-02 13:33:17'),
(50, 6, 'KFC FRIED CHICKEN - KFC3 (2PCS)', 'Kentucky-style fried chicken 2 pieces', '250.00', 'KFC FRIED CHICKEN - KFC3 (2PCS) Kentucky-style fried chicken 2 piece.jpg', 0, 25, '2026-02-01 06:08:25', '2026-03-18 00:00:05'),
(52, 7, 'SALTED CHEESY', 'Chicken wings with salted cheese flavor (Add ₱20 for extra sauce)', '20.00', 'SALTED CHEESY Chicken wings with salted cheese flavor (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(53, 7, 'GARLIC HONEY', 'Chicken wings with garlic honey glaze (Add ₱20 for extra sauce)', '20.00', 'GARLIC HONEY Chicken wings with garlic honey glaze (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(54, 7, 'BUTTERED SWEET', 'Chicken wings in buttered sweet sauce (Add ₱20 for extra sauce)', '20.00', 'BUTTERED SWEET Chicken wings in buttered sweet sauce (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(55, 7, 'BBQ TERIYAKI', 'Chicken wings with BBQ teriyaki sauce (Add ₱20 for extra sauce)', '20.00', 'BBQ TERIYAKI Chicken wings with BBQ teriyaki sauce (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(56, 7, 'HONEY MUSTARD', 'Chicken wings with honey mustard sauce (Add ₱20 for extra sauce)', '20.00', 'HONEY MUSTARD Chicken wings with honey mustard sauce (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(57, 7, 'SPICY BUTTER', 'Chicken wings in spicy butter sauce (Add ₱20 for extra sauce)', '20.00', 'SPICY BUTTER Chicken wings in spicy butter sauce (Add ₱20 for extra sauce).jfif', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(58, 7, 'BUFFALO CHILI CHEESE', 'Chicken wings with buffalo chili cheese (Add ₱20 for extra sauce)', '20.00', 'BUFFALO CHILI CHEESE Chicken wings with buffalo chili cheese (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(59, 7, 'HONEY SPICY', 'Chicken wings with honey spicy glaze (Add ₱20 for extra sauce)', '20.00', 'HONEY SPICY Chicken wings with honey spicy glaze (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(60, 7, 'SPICY BBQ', 'Chicken wings with spicy BBQ sauce (Add ₱20 for extra sauce)', '20.00', 'SPICY BBQ Chicken wings with spicy BBQ sauce (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(61, 7, 'SRIRACHA SPICY KOREA', 'Chicken wings with sriracha Korean spice (Add ₱20 for extra sauce)', '20.00', 'SRIRACHA SPICY KOREA Chicken wings with sriracha Korean spice (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(62, 7, 'SWEET & SPICY', 'Chicken wings with sweet and spicy sauce (Add ₱20 for extra sauce)', '20.00', 'SWEET & SPICY Chicken wings with sweet and spicy sauce (Add ₱20 for extra sauce).jpg', 1, 50, '2026-02-01 06:08:25', '2026-02-05 13:51:58'),
(63, 20, 'Coke 1.5 liters', 'Enjoy the taste of uplifiting refreshment', '90.00', '69a57032251d2_1772449842.webp', 1, 47, '2026-02-28 05:58:37', '2026-03-29 08:56:26'),
(64, 20, 'Sprite 1.5 liter', 'Lemon-lime soda with a clean, invigorating taste', '90.00', '69a5709b10658_1772449947.webp', 1, 49, '2026-03-02 11:12:26', '2026-03-29 08:56:26'),
(70, 18, 'Plain Rice (1 cup)', 'Plain white rice', '20.00', '69c456b84f25c_1774474936.jpg', 1, 0, '2026-03-25 21:42:15', '2026-03-27 12:49:00'),
(71, 18, 'Java Rice (1 cup)', 'Java Rice - Turmeric Rice 1 cup', '30.00', '69c4571c175bc_1774475036.jpg', 1, 0, '2026-03-25 21:43:55', '2026-03-27 12:48:48'),
(72, 8, 'French Fries', 'Hot, salty, and perfect.', '45.00', '69c665126756d_1774609682.png', 1, 20, '2026-03-27 11:08:01', '2026-03-27 11:08:01'),
(73, 8, 'Cheese Stick (12 PCS)', 'Simply cheesy goodness', '49.00', '69c66612c1505_1774609938.png', 1, 20, '2026-03-27 11:12:18', '2026-03-27 11:12:18'),
(74, 19, 'PANCIT GUISADO (LARGE)', 'Your Celebration, Our Pancit', '800.00', '69c677c7e0714_1774614471.jpg', 1, 5, '2026-03-27 12:27:52', '2026-03-27 12:27:52'),
(75, 19, 'PORK SHANGHAI (100pcs)', 'Shanghai on the Go', '400.00', '69c679f1923e9_1774615025.jpg', 1, 1, '2026-03-27 12:37:06', '2026-03-27 12:37:06'),
(77, 4, 'SIOMSILOG', 'TOCILOG Tocino, fried egg, and garlic rice.', '110.00', '69c92ff229c61_1774792690.jpg', 1, 49, '2026-03-29 13:58:10', '2026-03-29 14:02:18');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `order_type` enum('dine-in','takeout') NOT NULL DEFAULT 'dine-in',
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `customer_address` text DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','ready','completed','cancelled') NOT NULL DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT NULL,
  `amount_tendered` decimal(10,2) DEFAULT NULL,
  `change_amount` decimal(10,2) DEFAULT NULL,
  `special_instructions` text DEFAULT NULL,
  `discount_type` varchar(20) DEFAULT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `order_type`, `customer_name`, `customer_phone`, `customer_email`, `customer_address`, `total_amount`, `status`, `payment_method`, `amount_tendered`, `change_amount`, `special_instructions`, `discount_type`, `discount_amount`, `created_at`, `updated_at`) VALUES
(14, 'KOK202602099303', 'dine-in', 'Guest', NULL, NULL, NULL, '910.00', 'completed', NULL, '1000.00', '90.00', '', NULL, '0.00', '2026-02-09 14:18:53', '2026-02-09 14:19:43'),
(15, 'KOK202602212255', 'dine-in', 'DONNY', NULL, NULL, NULL, '760.00', 'completed', NULL, '800.00', '40.00', '', NULL, '0.00', '2026-02-21 12:29:23', '2026-02-21 12:32:19'),
(16, 'KOK202602219981', 'dine-in', 'Guest', NULL, NULL, NULL, '750.00', 'completed', NULL, NULL, NULL, '', NULL, '0.00', '2026-02-21 15:20:07', '2026-02-21 15:20:49'),
(17, 'KOK202602242210', 'dine-in', 'sir dan', NULL, NULL, NULL, '760.00', 'completed', NULL, '800.00', '40.00', '', NULL, '0.00', '2026-02-24 07:57:41', '2026-02-28 03:48:49'),
(18, 'KOK202602247376', 'takeout', 'Guest', NULL, NULL, NULL, '550.00', 'completed', NULL, '600.00', '50.00', '', NULL, '0.00', '2026-02-24 07:59:05', '2026-02-24 08:00:08'),
(19, 'KOK202602287202', 'dine-in', 'john', NULL, NULL, NULL, '450.00', 'completed', NULL, '500.00', '50.00', 'no onion', NULL, '0.00', '2026-02-28 03:32:43', '2026-02-28 03:34:38'),
(20, 'KOK202602288099', 'dine-in', 'Guest', NULL, NULL, NULL, '160.00', 'completed', NULL, NULL, NULL, '', NULL, '0.00', '2026-02-28 04:20:10', '2026-02-28 05:54:23'),
(21, 'KOK202602282043', 'takeout', 'dfgh', NULL, NULL, NULL, '550.00', 'cancelled', NULL, NULL, NULL, 'no onion', NULL, '0.00', '2026-02-28 04:34:47', '2026-02-28 05:49:58'),
(22, 'KOK202602284995', 'takeout', 'makmak', NULL, NULL, NULL, '200.00', 'cancelled', NULL, '800.00', '600.00', 'pakibilisan', NULL, '0.00', '2026-02-28 05:52:18', '2026-02-28 07:56:21'),
(23, 'KOK202602287400', 'dine-in', 'Guest', NULL, NULL, NULL, '430.00', 'completed', NULL, '500.00', '70.00', '', NULL, '0.00', '2026-02-28 07:33:21', '2026-02-28 07:56:13'),
(24, 'KOK202602281342', 'dine-in', 'POGI', NULL, NULL, NULL, '480.00', 'completed', NULL, '500.00', '20.00', 'PAKIBILISAN PO SANA', NULL, '0.00', '2026-02-28 07:52:58', '2026-02-28 07:55:48'),
(25, 'KOK202602283487', 'dine-in', 'Guest', NULL, NULL, NULL, '350.00', 'completed', NULL, '1000.00', '650.00', '', NULL, '0.00', '2026-02-28 07:58:20', '2026-02-28 08:00:16'),
(26, 'KOK202602289902', 'dine-in', 'joyjoy', NULL, NULL, NULL, '400.00', 'completed', NULL, '1000.00', '600.00', 'sakim', NULL, '0.00', '2026-02-28 10:56:00', '2026-02-28 10:56:58'),
(27, 'KOK202603014524', 'dine-in', 'Guest', NULL, NULL, NULL, '400.00', 'completed', NULL, '1000.00', '600.00', '', NULL, '0.00', '2026-03-01 11:33:31', '2026-03-01 11:34:05'),
(28, 'KOK202603015060', 'takeout', 'mak', NULL, NULL, NULL, '180.00', 'completed', NULL, '200.00', '20.00', 'pakibilisan lang', NULL, '0.00', '2026-03-01 13:53:28', '2026-03-01 13:58:02'),
(29, 'KOK202603023842', 'dine-in', 'Guest', NULL, NULL, NULL, '50.00', 'completed', NULL, '100.00', '50.00', '', NULL, '0.00', '2026-03-02 01:23:03', '2026-03-02 01:23:36'),
(30, 'KOK202603024408', 'takeout', 'madam', NULL, NULL, NULL, '155.00', 'completed', NULL, '200.00', '45.00', 'pa add ng sauce sa chicken', NULL, '0.00', '2026-03-02 02:19:28', '2026-03-02 02:22:08'),
(31, 'KOK202603022892', 'takeout', 'dex', NULL, NULL, NULL, '450.00', 'completed', NULL, '500.00', '50.00', 'pakibilisan', NULL, '0.00', '2026-03-02 03:30:41', '2026-03-02 03:32:15'),
(32, 'KOK202603026421', 'takeout', 'may', NULL, NULL, NULL, '115.00', 'completed', NULL, '200.00', '85.00', 'pakibilsan', NULL, '0.00', '2026-03-02 03:57:15', '2026-03-02 08:15:42'),
(33, 'KOK202603027279', 'dine-in', 'Guest', NULL, NULL, NULL, '350.00', 'completed', NULL, '500.00', '150.00', '', NULL, '0.00', '2026-03-02 03:59:50', '2026-03-02 08:16:21'),
(34, 'KOK202603021806', 'dine-in', 'Guest', NULL, NULL, NULL, '180.00', 'completed', NULL, NULL, NULL, '', NULL, '0.00', '2026-03-02 04:15:24', '2026-03-02 08:16:45'),
(35, 'KOK202603025027', 'dine-in', 'Guest', NULL, NULL, NULL, '180.00', 'completed', NULL, NULL, NULL, '', NULL, '0.00', '2026-03-02 05:19:16', '2026-03-02 08:16:04'),
(36, 'KOK202603081685', 'dine-in', 'Guest', NULL, NULL, NULL, '300.00', 'completed', NULL, NULL, NULL, '', NULL, '0.00', '2026-03-08 12:31:23', '2026-03-18 03:20:50'),
(37, 'KOK202603164882', 'dine-in', 'Guest', NULL, NULL, NULL, '300.00', 'completed', NULL, NULL, NULL, '', NULL, '0.00', '2026-03-16 02:50:06', '2026-03-17 15:55:37'),
(38, 'KOK202603178452', 'dine-in', 'mm', NULL, NULL, NULL, '169.00', 'completed', NULL, '1000.00', '831.00', 'pakibilisan', NULL, '0.00', '2026-03-17 15:49:26', '2026-03-17 15:52:28'),
(39, 'KOK202603181688', 'dine-in', 'hh', NULL, NULL, NULL, '300.00', 'completed', NULL, '500.00', '200.00', '', NULL, '0.00', '2026-03-18 03:39:43', '2026-03-18 03:42:07'),
(40, 'KOK202603184792', 'dine-in', 'Guest', NULL, NULL, NULL, '280.00', 'completed', NULL, '1000.00', '720.00', '', NULL, '0.00', '2026-03-18 03:45:46', '2026-03-21 00:13:53'),
(41, 'KOK202603184296', 'dine-in', 'Guest', NULL, NULL, NULL, '560.00', 'completed', NULL, '1000.00', '440.00', '', NULL, '0.00', '2026-03-18 03:50:49', '2026-03-21 00:13:35'),
(42, 'KOK202603187091', 'takeout', 'JEAN', NULL, NULL, NULL, '560.00', 'completed', NULL, '566.00', '6.00', 'PABAWAS NG SIBUYAS', NULL, '0.00', '2026-03-18 04:05:08', '2026-03-21 00:13:20'),
(43, 'KOK202603184606', 'takeout', 'Guest', NULL, NULL, NULL, '300.00', 'completed', NULL, '500.00', '200.00', '', NULL, '0.00', '2026-03-18 05:12:34', '2026-03-21 00:13:10'),
(44, 'KOK202603189365', 'takeout', 'Guest', NULL, NULL, NULL, '300.00', 'completed', NULL, '500.00', '200.00', '', NULL, '0.00', '2026-03-18 08:31:37', '2026-03-21 00:14:23'),
(45, 'KOK202603185216', 'dine-in', 'john', NULL, NULL, NULL, '600.00', 'completed', NULL, '650.00', '50.00', '', NULL, '0.00', '2026-03-18 11:47:49', '2026-03-21 00:10:05'),
(46, 'KOK202603181494', 'dine-in', 'POGI', NULL, NULL, NULL, '280.00', 'completed', NULL, '300.00', '20.00', '', NULL, '0.00', '2026-03-18 11:54:43', '2026-03-21 00:09:27'),
(47, 'KOK202603199191', 'takeout', 'Guest', NULL, NULL, NULL, '760.00', 'completed', NULL, '800.00', '40.00', '', NULL, '0.00', '2026-03-19 07:21:53', '2026-03-19 10:57:20'),
(48, 'KOK202603211004', 'takeout', 'MARK', NULL, NULL, NULL, '20.00', 'completed', NULL, '21.00', '1.00', 'add little bit spicy', NULL, '0.00', '2026-03-21 00:11:24', '2026-03-21 00:12:22'),
(49, 'KOK202603219607', 'dine-in', 'Guest', NULL, NULL, NULL, '560.00', 'cancelled', NULL, '1000.00', '440.00', '', NULL, '0.00', '2026-03-21 02:01:45', '2026-03-21 05:19:30'),
(50, 'KOK202603211537', 'dine-in', 'Guest', NULL, NULL, NULL, '900.00', 'cancelled', NULL, '1000.00', '100.00', '', NULL, '0.00', '2026-03-21 02:02:20', '2026-03-21 05:19:40'),
(51, 'KOK202603217939', 'takeout', 'JENNY', NULL, NULL, NULL, '300.00', 'completed', NULL, '1000.00', '700.00', 'EXTRA SOUP', NULL, '0.00', '2026-03-21 02:48:00', '2026-03-21 02:50:45'),
(52, 'KOK202603216522', 'dine-in', 'Guest', NULL, NULL, NULL, '280.00', 'cancelled', NULL, NULL, NULL, '', NULL, '0.00', '2026-03-21 05:12:09', '2026-03-21 05:14:28'),
(53, 'KOK202603217416', 'dine-in', 'christian', NULL, NULL, NULL, '280.00', 'completed', NULL, '500.00', '220.00', 'add sauce if meron', NULL, '0.00', '2026-03-21 05:16:50', '2026-03-21 05:18:46'),
(54, 'KOK202603222045', 'dine-in', 'MAC', NULL, NULL, NULL, '250.00', 'completed', NULL, '300.00', '50.00', 'PAKIBILISAN po.', NULL, '0.00', '2026-03-22 07:25:30', '2026-03-22 07:32:22'),
(55, 'KOK202603227023', 'dine-in', 'cam', NULL, NULL, NULL, '115.00', 'completed', NULL, '120.00', '5.00', '', NULL, '0.00', '2026-03-22 10:48:29', '2026-03-24 01:59:36'),
(56, 'KOK202603227822', 'dine-in', 'joy', NULL, NULL, NULL, '299.00', 'completed', NULL, '300.00', '1.00', 'rosing', NULL, '0.00', '2026-03-22 10:51:43', '2026-03-23 05:45:21'),
(57, 'KOK202603231412', 'takeout', 'MAAM', NULL, NULL, NULL, '598.00', 'cancelled', NULL, '600.00', '2.00', 'Make it faster', NULL, '0.00', '2026-03-23 05:54:12', '2026-03-23 06:14:12'),
(58, 'KOK202603238273', 'dine-in', 'erika', NULL, NULL, NULL, '300.00', 'completed', NULL, '1000.00', '700.00', 'extra soup', NULL, '0.00', '2026-03-23 06:34:16', '2026-03-24 01:59:27'),
(59, 'KOK202603238436', 'dine-in', 'mak', NULL, NULL, NULL, '300.00', 'completed', NULL, '500.00', '200.00', 'extra soup', NULL, '0.00', '2026-03-23 07:50:19', '2026-03-24 01:59:20'),
(60, 'KOK202603238250', 'dine-in', 'Guest', NULL, NULL, NULL, '280.00', 'completed', NULL, '500.00', '220.00', '', NULL, '0.00', '2026-03-23 08:48:46', '2026-03-23 08:52:44'),
(61, 'KOK202603236888', 'dine-in', 'Guest', NULL, NULL, NULL, '250.00', 'completed', NULL, '500.00', '250.00', '', NULL, '0.00', '2026-03-23 09:02:28', '2026-03-23 09:06:08'),
(62, 'KOK202603233894', 'dine-in', 'erika', NULL, NULL, NULL, '250.00', 'completed', NULL, '500.00', '250.00', 'add 2 rice', NULL, '0.00', '2026-03-23 09:14:57', '2026-03-23 09:19:12'),
(63, 'KOK202603243223', 'dine-in', 'Guest', NULL, NULL, NULL, '180.00', 'cancelled', NULL, '500.00', '320.00', '', NULL, '0.00', '2026-03-24 02:32:56', '2026-03-24 02:35:49'),
(64, 'KOK202603242535', 'dine-in', 'erika', NULL, NULL, NULL, '180.00', 'completed', NULL, NULL, NULL, '', NULL, '0.00', '2026-03-24 02:36:24', '2026-03-24 03:42:50'),
(65, 'KOK202603242303', 'dine-in', 'erika', NULL, NULL, NULL, '180.00', 'completed', NULL, '500.00', '320.00', 'extra soup', NULL, '0.00', '2026-03-24 02:37:10', '2026-03-24 02:39:50'),
(66, 'KOK202603241121', 'dine-in', 'beverly', NULL, NULL, NULL, '169.00', 'completed', NULL, '200.00', '31.00', '', NULL, '0.00', '2026-03-24 03:53:41', '2026-03-24 03:56:02'),
(67, 'KOK202603242839', 'dine-in', 'erika', NULL, NULL, NULL, '300.00', 'pending', NULL, NULL, NULL, 'extra soup', NULL, '0.00', '2026-03-24 04:48:23', '2026-03-24 04:48:23'),
(68, 'KOK202603247208', 'dine-in', 'erika', NULL, NULL, NULL, '300.00', 'completed', NULL, '500.00', '200.00', 'extra soup', NULL, '0.00', '2026-03-24 04:49:11', '2026-03-24 04:56:45'),
(69, 'KOK202603243740', 'dine-in', 'Guest', NULL, NULL, NULL, '280.00', 'pending', NULL, NULL, NULL, '', NULL, '0.00', '2026-03-24 05:10:31', '2026-03-24 05:10:31'),
(70, 'KOK202603242351', 'dine-in', 'Guest', NULL, NULL, NULL, '280.00', 'pending', NULL, NULL, NULL, '', NULL, '0.00', '2026-03-24 05:12:17', '2026-03-24 05:12:17'),
(71, 'KOK202603241284', 'dine-in', 'mark', NULL, NULL, NULL, '530.00', 'pending', NULL, NULL, NULL, 'extra soup', NULL, '0.00', '2026-03-24 05:28:18', '2026-03-24 05:28:18'),
(72, 'KOK202603269078', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '512.00', 'completed', NULL, '1000.00', '488.00', '', 'pwd', '128.00', '2026-03-25 21:35:43', '2026-03-25 21:36:28'),
(73, 'KOK202603261500', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '160.00', 'pending', NULL, NULL, NULL, '', 'none', '0.00', '2026-03-26 05:06:32', '2026-03-26 05:06:32'),
(74, 'KOK202603261604', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '160.00', 'processing', NULL, '500.00', '340.00', '', 'none', '0.00', '2026-03-26 05:07:34', '2026-03-26 05:07:54'),
(75, 'KOK202603269169', 'takeout', 'mark', NULL, NULL, NULL, '280.00', 'completed', NULL, '300.00', '20.00', '', 'none', '0.00', '2026-03-26 05:12:55', '2026-03-26 05:13:14'),
(76, 'KOK202603265957', 'dine-in', 'mark', NULL, NULL, NULL, '160.00', 'completed', NULL, '200.00', '40.00', '', 'none', '0.00', '2026-03-26 05:17:56', '2026-03-26 05:18:16'),
(77, 'KOK202603262743', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '135.20', 'completed', NULL, '500.00', '364.80', '', 'pwd', '33.80', '2026-03-26 05:41:27', '2026-03-26 05:42:15'),
(78, 'KOK202603275623', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '280.00', 'completed', NULL, '1000.00', '720.00', '', 'none', '0.00', '2026-03-27 03:56:22', '2026-03-27 03:56:37'),
(79, 'KOK202603272679', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '280.00', 'ready', NULL, '300.00', '20.00', '', 'none', '0.00', '2026-03-27 09:38:47', '2026-03-27 09:39:02'),
(80, 'KOK202603271133', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '135.20', 'ready', NULL, '200.00', '64.80', '', 'pwd', '33.80', '2026-03-27 09:50:04', '2026-03-27 09:50:22'),
(81, 'KOK202603278627', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '105.00', 'ready', NULL, '500.00', '395.00', '', 'none', '0.00', '2026-03-27 10:13:57', '2026-03-27 10:14:17'),
(82, 'KOK202603273201', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '250.00', 'processing', NULL, '250.00', '0.00', '', 'none', '0.00', '2026-03-27 10:32:53', '2026-03-27 10:33:03'),
(83, 'KOK202603284017', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '760.00', 'completed', NULL, '1000.00', '240.00', '', 'none', '0.00', '2026-03-28 13:33:06', '2026-03-28 13:33:23'),
(84, 'KOK202603294451', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '90.00', 'cancelled', NULL, '100.00', '10.00', '', 'none', '0.00', '2026-03-29 08:53:01', '2026-03-29 08:55:42'),
(85, 'KOK202603292031', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '270.00', 'completed', NULL, '300.00', '30.00', '', 'none', '0.00', '2026-03-29 08:56:26', '2026-03-29 08:56:43'),
(86, 'KOK202603293514', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '149.00', 'cancelled', NULL, NULL, NULL, '', 'none', '0.00', '2026-03-29 09:15:24', '2026-03-29 09:15:32'),
(87, 'KOK202603298350', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '105.00', 'completed', NULL, '120.00', '15.00', '', 'none', '0.00', '2026-03-29 09:58:56', '2026-03-29 09:59:12'),
(88, 'KOK202603298488', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '105.00', 'completed', NULL, '120.00', '15.00', '', 'none', '0.00', '2026-03-29 10:00:01', '2026-03-29 10:00:16'),
(89, 'KOK202603299048', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '280.00', 'completed', NULL, '500.00', '220.00', '', 'none', '0.00', '2026-03-29 13:29:28', '2026-03-29 13:29:51'),
(90, 'KOK202603295942', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '110.00', 'completed', NULL, '120.00', '10.00', '', 'none', '0.00', '2026-03-29 13:42:39', '2026-03-29 13:42:53'),
(91, 'KOK202603292308', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '110.00', 'completed', NULL, '120.00', '10.00', '', 'none', '0.00', '2026-03-29 13:43:46', '2026-03-29 13:44:54'),
(92, 'KOK202603297602', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '110.00', 'cancelled', NULL, NULL, NULL, '', 'none', '0.00', '2026-03-29 13:45:09', '2026-03-29 13:46:04'),
(93, 'KOK202603292912', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '110.00', 'cancelled', NULL, NULL, NULL, '', 'none', '0.00', '2026-03-29 13:46:40', '2026-03-29 13:46:58'),
(94, 'KOK202603295319', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '110.00', 'cancelled', NULL, NULL, NULL, '', 'none', '0.00', '2026-03-29 13:47:16', '2026-03-29 13:52:46'),
(95, 'KOK202603293610', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '110.00', 'processing', NULL, '130.00', '20.00', '', 'none', '0.00', '2026-03-29 13:53:02', '2026-03-29 13:53:22'),
(96, 'KOK202603298518', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '110.00', 'cancelled', NULL, NULL, NULL, '', 'none', '0.00', '2026-03-29 14:02:18', '2026-03-29 14:16:25'),
(97, 'KOK202603293360', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '115.00', 'cancelled', NULL, NULL, NULL, '', 'none', '0.00', '2026-03-29 14:17:02', '2026-03-29 14:17:06'),
(98, 'KOK202603315986', 'dine-in', 'Walk-in Customer', NULL, NULL, NULL, '149.00', 'ready', NULL, '500.00', '351.00', '', 'none', '0.00', '2026-03-31 11:36:36', '2026-03-31 11:36:49');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `menu_item_id` int(11) NOT NULL,
  `item_name` varchar(150) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `special_notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_item_id`, `item_name`, `quantity`, `price`, `subtotal`, `special_notes`) VALUES
(19, 14, 9, 'PIGAR PIGAR (Sharing)', 2, '380.00', '760.00', NULL),
(20, 14, 7, 'PORK W/ RICE', 1, '150.00', '150.00', NULL),
(21, 15, 9, 'PIGAR PIGAR (Sharing)', 2, '380.00', '760.00', NULL),
(22, 16, 6, 'BULALO (Sharing)', 1, '550.00', '550.00', NULL),
(23, 16, 43, 'LIEMPO INASAL', 1, '200.00', '200.00', NULL),
(24, 17, 10, 'BUTTERED SHRIMP', 2, '380.00', '760.00', NULL),
(25, 18, 6, 'BULALO (Sharing)', 1, '550.00', '550.00', NULL),
(26, 19, 26, 'BANGSILOG', 2, '115.00', '230.00', NULL),
(27, 19, 20, 'SIZZLING CHICKEN INASAL', 1, '220.00', '220.00', NULL),
(28, 20, 8, 'PORK GRILL W/ RICE', 1, '160.00', '160.00', NULL),
(29, 21, 6, 'BULALO (Sharing)', 1, '550.00', '550.00', NULL),
(30, 22, 1, 'CHICKEN', 1, '180.00', '180.00', NULL),
(31, 22, 56, 'HONEY MUSTARD', 1, '20.00', '20.00', NULL),
(32, 23, 1, 'CHICKEN', 1, '180.00', '180.00', NULL),
(33, 23, 50, 'KFC FRIED CHICKEN - KFC3 (2PCS)', 1, '250.00', '250.00', NULL),
(34, 24, 26, 'BANGSILOG', 1, '115.00', '115.00', NULL),
(35, 24, 31, 'SHANGSILOG', 1, '130.00', '130.00', NULL),
(36, 24, 25, 'PORKSILOG', 1, '125.00', '125.00', NULL),
(37, 24, 28, 'SIOMSILOG', 1, '110.00', '110.00', NULL),
(38, 25, 11, 'MIXED SEAFOODS', 1, '350.00', '350.00', NULL),
(39, 26, 6, 'BULALO (Sharing)', 1, '400.00', '400.00', NULL),
(40, 27, 6, 'BULALO (Sharing)', 1, '400.00', '400.00', NULL),
(41, 28, 16, 'SIZZLING BURGER PATTIES', 1, '180.00', '180.00', NULL),
(42, 29, 63, 'Iced Tea', 1, '50.00', '50.00', NULL),
(43, 30, 26, 'BANGSILOG', 1, '115.00', '115.00', NULL),
(44, 30, 55, 'BBQ TERIYAKI', 2, '20.00', '40.00', NULL),
(45, 31, 2, 'PAPAYAN (Sharing)', 1, '450.00', '450.00', NULL),
(46, 32, 26, 'BANGSILOG', 1, '115.00', '115.00', NULL),
(47, 33, 3, 'KARE-KARE (Sharing)', 1, '350.00', '350.00', NULL),
(48, 34, 1, 'CHICKEN', 1, '180.00', '180.00', NULL),
(49, 35, 16, 'SIZZLING BURGER PATTIES', 1, '180.00', '180.00', NULL),
(50, 36, 6, 'BULALO (Sharing)', 1, '300.00', '300.00', NULL),
(51, 37, 6, 'BULALO (Sharing)', 1, '300.00', '300.00', NULL),
(52, 38, 20, 'SIZZLING CHICKEN INASAL', 1, '169.00', '169.00', NULL),
(53, 39, 6, 'BULALO (Sharing)', 1, '300.00', '300.00', NULL),
(54, 40, 1, 'CHICKEN', 1, '280.00', '280.00', NULL),
(55, 41, 1, 'CHICKEN', 2, '280.00', '560.00', NULL),
(56, 42, 1, 'CHICKEN', 2, '280.00', '560.00', NULL),
(57, 43, 6, 'BULALO (Sharing)', 1, '300.00', '300.00', NULL),
(58, 44, 6, 'BULALO (Sharing)', 1, '300.00', '300.00', NULL),
(59, 45, 6, 'BULALO (Sharing)', 2, '300.00', '600.00', NULL),
(60, 46, 1, 'CHICKEN', 1, '280.00', '280.00', NULL),
(61, 47, 6, 'BULALO (Sharing)', 2, '300.00', '600.00', NULL),
(62, 47, 8, 'PORK GRILL W/ RICE', 1, '160.00', '160.00', NULL),
(63, 48, 54, 'BUTTERED SWEET', 1, '20.00', '20.00', NULL),
(64, 49, 1, 'CHICKEN', 2, '280.00', '560.00', NULL),
(65, 50, 6, 'BULALO (Sharing)', 3, '300.00', '900.00', NULL),
(66, 51, 6, 'BULALO (Sharing)', 1, '300.00', '300.00', NULL),
(67, 52, 1, 'CHICKEN', 1, '280.00', '280.00', NULL),
(68, 53, 1, 'CHICKEN', 1, '280.00', '280.00', NULL),
(69, 54, 4, 'KALDERETA (Sharing)', 1, '250.00', '250.00', NULL),
(70, 55, 26, 'BANGSILOG', 1, '115.00', '115.00', NULL),
(71, 56, 35, 'KOKOK UNLI WINGS', 1, '299.00', '299.00', NULL),
(72, 57, 35, 'KOKOK UNLI WINGS', 2, '299.00', '598.00', NULL),
(73, 58, 6, 'BULALO (Sharing)', 1, '300.00', '300.00', NULL),
(74, 59, 6, 'BULALO (Sharing)', 1, '300.00', '300.00', NULL),
(75, 60, 1, 'CHICKEN', 1, '280.00', '280.00', NULL),
(76, 61, 4, 'KALDERETA (Sharing)', 1, '250.00', '250.00', NULL),
(77, 62, 4, 'KALDERETA (Sharing)', 1, '250.00', '250.00', NULL),
(78, 63, 3, 'KARE-KARE (Sharing)', 1, '180.00', '180.00', NULL),
(79, 64, 3, 'KARE-KARE (Sharing)', 1, '180.00', '180.00', NULL),
(80, 65, 3, 'KARE-KARE (Sharing)', 1, '180.00', '180.00', NULL),
(81, 66, 20, 'SIZZLING CHICKEN INASAL', 1, '169.00', '169.00', NULL),
(82, 67, 6, 'BULALO (Sharing)', 1, '300.00', '300.00', NULL),
(83, 68, 6, 'BULALO (Sharing)', 1, '300.00', '300.00', NULL),
(84, 69, 1, 'CHICKEN', 1, '280.00', '280.00', NULL),
(85, 70, 1, 'CHICKEN', 1, '280.00', '280.00', NULL),
(86, 71, 4, 'KALDERETA (Sharing)', 1, '250.00', '250.00', NULL),
(87, 71, 1, 'CHICKEN', 1, '280.00', '280.00', NULL),
(88, 72, 12, 'SINIGANG NA HIPON', 2, '320.00', '640.00', NULL),
(89, 73, 8, 'PORK GRILL W/ RICE', 1, '160.00', '160.00', NULL),
(90, 74, 8, 'PORK GRILL W/ RICE', 1, '160.00', '160.00', NULL),
(91, 75, 1, 'CHICKEN', 1, '280.00', '280.00', NULL),
(92, 76, 8, 'PORK GRILL W/ RICE', 1, '160.00', '160.00', NULL),
(93, 77, 20, 'SIZZLING CHICKEN INASAL', 1, '169.00', '169.00', NULL),
(94, 78, 1, 'CHICKEN', 1, '280.00', '280.00', NULL),
(95, 79, 1, 'CHICKEN', 1, '280.00', '280.00', NULL),
(96, 80, 20, 'SIZZLING CHICKEN INASAL', 1, '169.00', '169.00', NULL),
(97, 81, 30, 'CORNSILOG', 1, '105.00', '105.00', NULL),
(98, 82, 4, 'KALDERETA (Sharing)', 1, '250.00', '250.00', NULL),
(99, 83, 9, 'PIGAR PIGAR (Sharing)', 2, '380.00', '760.00', NULL),
(100, 84, 63, 'Coke 1.5 liters', 1, '90.00', '90.00', NULL),
(101, 85, 64, 'Sprite 1.5 liter', 1, '90.00', '90.00', NULL),
(102, 85, 63, 'Coke 1.5 liters', 2, '90.00', '180.00', NULL),
(103, 86, 16, 'SIZZLING BURGER PATTIES', 1, '149.00', '149.00', NULL),
(104, 87, 30, 'CORNSILOG', 1, '105.00', '105.00', NULL),
(105, 88, 30, 'CORNSILOG', 1, '105.00', '105.00', NULL),
(106, 89, 1, 'CHICKEN', 1, '280.00', '280.00', NULL),
(107, 90, 28, 'TOCILOG', 1, '110.00', '110.00', NULL),
(108, 91, 28, 'TOCILOG', 1, '110.00', '110.00', NULL),
(109, 92, 28, 'TOCILOG', 1, '110.00', '110.00', NULL),
(110, 93, 28, 'TOCILOG', 1, '110.00', '110.00', NULL),
(111, 94, 28, 'TOCILOG', 1, '110.00', '110.00', NULL),
(112, 95, 28, 'TOCILOG', 1, '110.00', '110.00', NULL),
(113, 96, 77, 'SIOMSILOG', 1, '110.00', '110.00', NULL),
(114, 97, 26, 'BANGSILOG', 1, '115.00', '115.00', NULL),
(115, 98, 16, 'SIZZLING BURGER PATTIES', 1, '149.00', '149.00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `role`, `email`, `phone`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin', 'admin@kokokchicken.com', '09705527876', 'active', '2026-02-01 06:08:25', '2026-03-01 12:36:28'),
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `ingredient_logs`
--
ALTER TABLE `ingredient_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=119;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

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
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
