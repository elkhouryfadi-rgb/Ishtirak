-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 29, 2026 at 07:26 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookstoredb`
--
CREATE DATABASE IF NOT EXISTS `bookstoredb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `bookstoredb`;

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

DROP TABLE IF EXISTS `authors`;
CREATE TABLE IF NOT EXISTS `authors` (
  `AuthorID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(100) DEFAULT NULL,
  `Country` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`AuthorID`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`AuthorID`, `Name`, `Country`) VALUES
(1, 'George Orwell', 'UK'),
(2, 'Haruki Murakami', 'Japan'),
(3, 'J.K. Rowling', 'UK'),
(4, 'Stephen King', 'USA'),
(5, 'Dan Brown', 'USA'),
(6, 'Isabel Allende', 'Chile'),
(7, 'Paulo Coelho', 'Brazil'),
(8, 'Chimamanda Ngozi Adichie', 'Nigeria'),
(9, 'Khaled Hosseini', 'Afghanistan'),
(10, 'Margaret Atwood', 'Canada'),
(11, 'Toni Morrison', 'USA');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

DROP TABLE IF EXISTS `books`;
CREATE TABLE IF NOT EXISTS `books` (
  `BookID` int NOT NULL AUTO_INCREMENT,
  `Title` varchar(100) DEFAULT NULL,
  `Price` decimal(6,2) DEFAULT NULL,
  `AuthorID` int DEFAULT NULL,
  `PublisherID` int DEFAULT NULL,
  `Year` int DEFAULT NULL,
  PRIMARY KEY (`BookID`),
  KEY `AuthorID` (`AuthorID`),
  KEY `PublisherID` (`PublisherID`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`BookID`, `Title`, `Price`, `AuthorID`, `PublisherID`, `Year`) VALUES
(1, '1984', 15.99, 1, 1, 1949),
(2, 'Norwegian Wood', 12.50, 2, 5, 1987),
(3, 'Harry Potter', 29.99, 3, 4, 1997),
(4, 'The Shining', 18.00, 4, 2, 1977),
(5, 'Inferno', 22.99, 5, 3, 2013),
(6, 'The Alchemist', 14.50, 7, 6, 1988),
(7, 'The Kite Runner', 17.50, 9, 5, 2003),
(8, 'Beloved', 16.00, 11, 9, 1987),
(9, 'Half of a Yellow Sun', 20.00, 8, 5, 2006),
(10, 'A Handmaid Tale', 19.50, 10, 3, 1985),
(11, 'House of the Spirits', 15.75, 6, 7, 1982);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `OrderID` int NOT NULL AUTO_INCREMENT,
  `BookID` int DEFAULT NULL,
  `Quantity` int DEFAULT NULL,
  `OrderDate` date DEFAULT NULL,
  PRIMARY KEY (`OrderID`),
  KEY `BookID` (`BookID`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`OrderID`, `BookID`, `Quantity`, `OrderDate`) VALUES
(1, 1, 2, '2023-01-15'),
(2, 3, 1, '2023-01-18'),
(3, 5, 3, '2023-02-10'),
(4, 6, 5, '2023-03-01'),
(5, 2, 2, '2023-03-15'),
(6, 9, 1, '2023-04-01'),
(7, 10, 2, '2023-04-05'),
(8, 4, 1, '2023-04-10'),
(9, 7, 4, '2023-04-20'),
(10, 8, 2, '2023-05-01'),
(11, 11, 3, '2023-05-02');

-- --------------------------------------------------------

--
-- Table structure for table `publishers`
--

DROP TABLE IF EXISTS `publishers`;
CREATE TABLE IF NOT EXISTS `publishers` (
  `PublisherID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(100) DEFAULT NULL,
  `Country` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`PublisherID`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `publishers`
--

INSERT INTO `publishers` (`PublisherID`, `Name`, `Country`) VALUES
(1, 'Penguin Books', 'UK'),
(2, 'Random House', 'USA'),
(3, 'HarperCollins', 'USA'),
(4, 'Bloomsbury', 'UK'),
(5, 'Kodansha', 'Japan'),
(6, 'Vintage', 'USA'),
(7, 'Anchor Books', 'USA'),
(8, 'McClelland & Stewart', 'Canada'),
(9, 'Alfred A. Knopf', 'USA'),
(10, 'Riverhead Books', 'USA'),
(11, 'Picador', 'UK');
--
-- Database: `coffee_shop`
--
CREATE DATABASE IF NOT EXISTS `coffee_shop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `coffee_shop`;

-- --------------------------------------------------------

--
-- Table structure for table `coffeshopcode`
--

DROP TABLE IF EXISTS `coffeshopcode`;
CREATE TABLE IF NOT EXISTS `coffeshopcode` (
  `coffeeshopUsername` varchar(60) DEFAULT NULL,
  `coffeeshopPassword` varchar(60) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `coffeshopcode`
--

INSERT INTO `coffeshopcode` (`coffeeshopUsername`, `coffeeshopPassword`) VALUES
('Brewlab123', 'CoffeeShop20252025');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

DROP TABLE IF EXISTS `customer`;
CREATE TABLE IF NOT EXISTS `customer` (
  `customerid` int NOT NULL AUTO_INCREMENT,
  `customerName` varchar(25) DEFAULT NULL,
  `customerPhone` varchar(8) DEFAULT NULL,
  `customerEmail` varchar(25) DEFAULT NULL,
  `loyaltypoints` bigint DEFAULT NULL,
  PRIMARY KEY (`customerid`)
) ;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customerid`, `customerName`, `customerPhone`, `customerEmail`, `loyaltypoints`) VALUES
(1, 'Nour Haddad', '70123456', 'nour.haddad@gmail.com', 120),
(2, 'Karim Mansour', '71123457', 'karim.mansour@hotmail.com', 95),
(3, 'Jad Khoury', '76123458', 'jad.khoury@gmail.com', 150),
(4, 'Rima Nassar', '78123459', 'rima.nassar@hotmail.com', 200),
(5, 'Samer Chami', '79123460', 'samer.chami@gmail.com', 80),
(6, 'Leila Fares', '81123461', 'leila.fares@hotmail.com', 300),
(7, 'Elias Daoud', '82123462', 'elias.daoud@gmail.com', 60),
(8, 'Ziad Daher', '70123464', 'ziad.daher@gmail.com', 40),
(9, 'Lara Abou Zeid', '76123465', 'lara.abouzeid@hotmail.com', 170),
(15, 'rer', '71898562', 'fadi@gmail.com', 5),
(14, 'dede', '25985952', 'dd@gmail.com', 1),
(10, 'jessy', '71906801', 'jessy@gmail.com', 500),
(11, 'fadi', '71117619', 'fadi@hotmail.com', 14),
(12, 'aya ali', '81526684', 'aya@hotmail.com', 2),
(13, 'layane saba', '71548759', 'layane@gmail.com', 20);

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
  `empid` int NOT NULL AUTO_INCREMENT,
  `empFstName` varchar(25) NOT NULL,
  `empLstName` varchar(30) NOT NULL,
  `empUsername` varchar(15) DEFAULT NULL,
  `empPassword` int DEFAULT NULL,
  `empEmail` varchar(40) DEFAULT NULL,
  `empPhone` varchar(8) DEFAULT NULL,
  `empDateofBirth` date DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'employee',
  PRIMARY KEY (`empid`)
) ;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`empid`, `empFstName`, `empLstName`, `empUsername`, `empPassword`, `empEmail`, `empPhone`, `empDateofBirth`, `status`) VALUES
(1, 'Rami', 'Haddad', 'rhaddad', 1234, 'rami@gmail.com', '70123456', '1990-01-15', 'employee'),
(2, 'Layla', 'Kassem', 'lkassem', 5678, 'layla@hotmail.com', '76123456', '1985-05-22', 'employee'),
(3, 'Jad', 'Mansour', 'jmansour', 9101, 'jad@gmail.com', '71123456', '1992-03-30', 'employee'),
(4, 'Nour', 'Salem', 'nsalem', 1121, 'nour@hotmail.com', '79123456', '1988-07-12', 'employee'),
(5, 'Karim', 'Nasr', 'knasr', 3141, 'karim@gmail.com', '71198765', '1993-09-10', 'employee'),
(6, 'Maya', 'Fakih', 'mfakih', 5161, 'maya@hotmail.com', '70112233', '1991-11-18', 'employee'),
(7, 'Hadi', 'Abou Khalil', 'haboukhalil', 7181, 'hadi@gmail.com', '76119988', '1987-06-25', 'employee'),
(8, 'Rita', 'Saade', 'rsaade', 9202, 'rita@hotmail.com', '70122334', '1994-04-14', 'employee'),
(9, 'Ziad', 'Khoury', 'zkhoury', 1222, 'ziad@gmail.com', '71123478', '1990-12-03', 'employee'),
(10, 'Dana', 'Shami', 'dshami', 3242, 'dana@hotmail.com', '71121212', '1989-10-27', 'employee'),
(11, 'antoine ', 'mahfouz', 'amahfouz', 1265, 'antoine@gmail.com', '71857803', '2025-05-28', 'admin'),
(25, 'jessy', 'nemer', 'jnemer', 2006, 'jessy@gmail.com', '71906801', '2025-06-05', 'admin'),
(26, 'fadi', 'elkhoury', 'felkhoury', 2007, 'fadi@gmail.com', '71654265', '2025-06-06', 'admin'),
(27, 'joyce', 'nemer', 'joycenemer2', 2003, 'joyce@gmail.com', '71975495', '2025-06-06', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `orderdetails`
--

DROP TABLE IF EXISTS `orderdetails`;
CREATE TABLE IF NOT EXISTS `orderdetails` (
  `detailid` int NOT NULL AUTO_INCREMENT,
  `orderid` int NOT NULL,
  `productname` varchar(100) DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`detailid`),
  KEY `orderid` (`orderid`)
) ENGINE=MyISAM AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orderdetails`
--

INSERT INTO `orderdetails` (`detailid`, `orderid`, `productname`, `quantity`, `price`) VALUES
(90, 3, 'Americano', 1, NULL),
(98, 11, 'Cappuccino', 4, NULL),
(99, 5, 'Muffin', 7, NULL),
(100, 5, 'Black Tea', 7, NULL),
(91, 3, 'Cappuccino', 1, NULL),
(92, 3, 'Protein Shake', 12, NULL),
(97, 11, 'Black Tea', 2, NULL),
(96, 2, 'Espresso', 4, NULL),
(95, 3, 'Muffin', 2, NULL),
(94, 1, 'Espresso', 1, NULL),
(93, 4, 'Latte', 7, NULL),
(88, 3, 'Espresso', 4, NULL),
(89, 3, 'Latte', 1, NULL),
(86, 3, 'Espresso', 3, NULL),
(87, 3, 'Green Tea', 2, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `orderid` int NOT NULL AUTO_INCREMENT,
  `orderdate` datetime DEFAULT NULL,
  `customerName` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`orderid`),
  KEY `customerName` (`customerName`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`orderid`, `orderdate`, `customerName`) VALUES
(1, '2025-05-20 00:00:00', 'Nour Haddad'),
(2, '2025-05-21 00:00:00', 'Karim Mansour'),
(3, '2025-05-22 00:00:00', 'Jad Khoury'),
(4, '2025-05-23 00:00:00', 'Rima Nassar'),
(5, '2025-05-24 00:00:00', 'Samer Chami'),
(6, '2025-05-25 00:00:00', 'Leila Fares'),
(10, '2025-06-04 00:00:00', 'jad khoury'),
(11, '2025-06-11 00:00:00', 'fadi');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `productid` int NOT NULL AUTO_INCREMENT,
  `productName` varchar(45) DEFAULT NULL,
  `productCat` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `productDescription` varchar(100) DEFAULT NULL,
  `SupplierID` int DEFAULT NULL,
  PRIMARY KEY (`productid`),
  KEY `SupplierID` (`SupplierID`)
) ENGINE=MyISAM AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`productid`, `productName`, `productCat`, `price`, `productDescription`, `SupplierID`) VALUES
(1, 'Espresso', 'Coffee', 2.00, 'Strong and rich coffee shot', 1),
(2, 'Latte', 'Coffee', 3.50, 'Espresso with steamed milk', 1),
(3, 'Cappuccino', 'Coffee', 1.00, 'Espresso with foam and milk', 1),
(4, 'Americano', 'Coffee', 2.75, 'Diluted espresso', 1),
(5, 'Mocha', 'Coffee', 4.00, 'Chocolate-flavored coffee', 1),
(6, 'Black Tea', 'Tea', 2.00, 'Classic hot black tea', 2),
(7, 'Green Tea', 'Tea', 2.25, 'Healthy green tea', 2),
(8, 'Chai Latte', 'Tea', 3.10, 'Spiced milk tea', 2),
(9, 'Smoothie Strawberry', 'Smoothie', 4.50, 'Fresh strawberry smoothie', 3),
(10, 'Smoothie Banana', 'Smoothie', 4.50, 'Fresh banana smoothie', 3),
(11, 'Orange Juice', 'Juice', 3.00, 'Freshly squeezed', 4),
(12, 'Croissant', 'Pastry', 2.50, 'Buttery French pastry', 5),
(13, 'Muffin', 'Pastry', 2.75, 'Blueberry or chocolate', 5),
(15, 'Donut', 'Pastry', 1.50, 'Glazed or chocolate', 5),
(16, 'Sandwich', 'Food', 5.00, 'Ham and cheese sandwich', 5),
(17, 'Wrap', 'Food', 5.50, 'Chicken Caesar wrap', 5),
(18, 'Bottled Water', 'Beverage', 1.50, 'Still mineral water', 5),
(19, 'Sparkling Water', 'Beverage', 2.00, 'Carbonated mineral water', 5),
(20, 'Energy Drink', 'Beverage', 3.00, 'Caffeinated energy drink', 5),
(21, 'Protein Shake', 'Beverage', 4.00, 'High-protein nutritional shake', 5),
(22, 'Iced Mocha', 'Cold Drink', 4.25, 'Cold coffee with chocolate and milk', 3),
(23, 'Iced Chai Latte', 'Cold Drink', 4.00, 'Spiced tea with milk over ice', 3);

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE IF NOT EXISTS `suppliers` (
  `SupplierID` int NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(60) DEFAULT NULL,
  `Phone` int DEFAULT NULL,
  `Address` varchar(60) DEFAULT NULL,
  PRIMARY KEY (`SupplierID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`SupplierID`, `Name`, `Email`, `Phone`, `Address`) VALUES
(1, 'Beirut Books Co.', 'info@beirutbooks.com', 70123456, 'Hamra Street, Beirut, Lebanon'),
(2, 'Cedars Supply', 'contact@cedarssupply.com', 71112233, 'Achrafieh, Beirut, Lebanon'),
(3, 'LebTech Solutions', 'support@lebtech.com', 76123412, 'Dbayeh Highway, Mount Lebanon'),
(4, 'Phoenicia Imports', 'sales@phoeniciaimports.com', 78111122, 'Saifi Village, Beirut, Lebanon'),
(5, 'Middle East Traders', 'hello@me-traders.com', 79121234, 'Tripoli Main Road, Tripoli, Lebanon');

-- --------------------------------------------------------

--
-- Table structure for table `user_logins`
--

DROP TABLE IF EXISTS `user_logins`;
CREATE TABLE IF NOT EXISTS `user_logins` (
  `login_id` int NOT NULL AUTO_INCREMENT,
  `empid` int NOT NULL,
  `login_time` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`login_id`),
  KEY `empid` (`empid`)
) ENGINE=MyISAM AUTO_INCREMENT=123 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_logins`
--

INSERT INTO `user_logins` (`login_id`, `empid`, `login_time`) VALUES
(1, 1, '2025-06-05 09:00:00'),
(2, 2, '2025-06-05 09:15:00'),
(3, 3, '2025-06-05 09:30:00'),
(4, 1, '2025-06-05 10:00:00'),
(5, 4, '2025-06-05 10:20:00'),
(6, 5, '2025-06-05 10:45:00'),
(7, 6, '2025-06-05 11:00:00'),
(8, 7, '2025-06-05 11:30:00'),
(9, 8, '2025-06-05 12:00:00'),
(10, 9, '2025-06-05 12:30:00'),
(11, 10, '2025-06-05 13:00:00'),
(12, 11, '2025-06-05 13:30:00'),
(13, 25, '2025-06-05 23:50:11'),
(14, 1, '2025-06-05 23:51:23'),
(15, 25, '2025-06-05 23:51:32'),
(16, 3, '2025-06-06 00:08:10'),
(17, 25, '2025-06-06 00:08:37'),
(18, 1, '2025-06-06 00:26:37'),
(19, 25, '2025-06-06 00:31:34'),
(20, 11, '2025-06-06 00:34:47'),
(21, 25, '2025-06-06 00:36:42'),
(22, 25, '2025-06-06 00:37:54'),
(23, 1, '2025-06-06 00:42:48'),
(24, 1, '2025-06-06 00:43:30'),
(25, 1, '2025-06-06 00:44:07'),
(26, 1, '2025-06-06 00:44:56'),
(27, 1, '2025-06-06 00:46:28'),
(28, 1, '2025-06-06 00:47:31'),
(29, 1, '2025-06-06 00:48:39'),
(30, 2, '2025-06-06 00:49:42'),
(31, 4, '2025-06-06 00:51:17'),
(32, 8, '2025-06-06 00:52:04'),
(33, 1, '2025-06-06 00:52:46'),
(34, 3, '2025-06-06 00:53:48'),
(35, 4, '2025-06-06 00:54:48'),
(36, 25, '2025-06-06 00:56:15'),
(37, 1, '2025-06-06 00:57:21'),
(38, 1, '2025-06-06 00:57:57'),
(39, 8, '2025-06-06 00:58:28'),
(40, 8, '2025-06-06 00:59:09'),
(41, 25, '2025-06-06 01:00:24'),
(42, 8, '2025-06-06 01:01:15'),
(43, 25, '2025-06-06 01:02:37'),
(44, 9, '2025-06-06 01:03:26'),
(45, 25, '2025-06-06 01:04:38'),
(46, 1, '2025-06-06 01:06:53'),
(47, 25, '2025-06-06 01:08:12'),
(48, 1, '2025-06-06 01:10:55'),
(49, 4, '2025-06-06 01:11:24'),
(50, 4, '2025-06-06 01:11:45'),
(51, 1, '2025-06-06 01:12:45'),
(52, 1, '2025-06-06 01:13:49'),
(53, 4, '2025-06-06 01:14:46'),
(54, 3, '2025-06-06 01:15:35'),
(55, 25, '2025-06-06 01:16:49'),
(56, 1, '2025-06-06 01:17:30'),
(57, 25, '2025-06-06 01:18:52'),
(58, 25, '2025-06-06 01:22:19'),
(59, 25, '2025-06-06 01:26:08'),
(60, 26, '2025-06-06 19:39:46'),
(61, 26, '2025-06-06 19:52:13'),
(62, 26, '2025-06-06 19:52:55'),
(63, 26, '2025-06-06 19:56:35'),
(64, 26, '2025-06-06 19:57:30'),
(65, 26, '2025-06-06 20:00:03'),
(66, 26, '2025-06-06 20:01:24'),
(67, 26, '2025-06-06 20:06:31'),
(68, 26, '2025-06-06 20:07:03'),
(69, 26, '2025-06-06 20:10:01'),
(70, 26, '2025-06-06 20:11:47'),
(71, 26, '2025-06-06 20:20:23'),
(72, 26, '2025-06-07 19:48:02'),
(73, 26, '2025-06-07 19:49:52'),
(74, 26, '2025-06-10 10:40:18'),
(75, 26, '2025-06-11 13:02:10'),
(76, 26, '2025-06-11 13:04:11'),
(77, 9, '2025-06-11 13:07:51'),
(78, 26, '2025-06-11 13:11:26'),
(79, 26, '2025-06-11 13:12:41'),
(80, 26, '2025-06-11 13:18:47'),
(81, 26, '2025-06-11 13:19:57'),
(82, 26, '2025-06-11 13:30:00'),
(83, 26, '2025-06-11 13:33:15'),
(84, 9, '2025-06-11 14:44:41'),
(85, 9, '2025-06-11 14:49:07'),
(86, 9, '2025-06-11 14:49:34'),
(87, 9, '2025-06-11 14:52:41'),
(88, 9, '2025-06-11 15:49:40'),
(89, 9, '2025-06-11 15:51:59'),
(90, 9, '2025-06-11 15:52:41'),
(91, 9, '2025-06-11 15:54:03'),
(92, 9, '2025-06-11 15:57:52'),
(93, 26, '2025-06-11 15:58:32'),
(94, 26, '2025-06-11 16:00:05'),
(95, 26, '2025-06-11 16:00:49'),
(96, 26, '2025-06-11 16:04:13'),
(97, 26, '2025-06-11 16:05:37'),
(98, 26, '2025-06-11 16:07:06'),
(99, 26, '2025-06-11 16:10:15'),
(100, 9, '2025-06-11 16:10:33'),
(101, 9, '2025-06-11 16:11:42'),
(102, 9, '2025-06-11 16:12:36'),
(103, 26, '2025-06-11 16:13:58'),
(104, 9, '2025-06-11 16:14:10'),
(105, 9, '2025-06-11 16:16:57'),
(106, 9, '2025-06-11 16:18:13'),
(107, 9, '2025-06-11 16:18:25'),
(108, 9, '2025-06-11 16:21:21'),
(109, 9, '2025-06-11 16:22:29'),
(110, 9, '2025-06-11 16:41:07'),
(111, 26, '2025-06-11 16:43:13'),
(112, 26, '2025-06-11 16:43:58'),
(113, 26, '2025-06-11 16:44:39'),
(114, 26, '2025-06-14 10:57:24'),
(115, 26, '2025-06-14 10:58:48'),
(116, 26, '2025-06-17 09:38:34'),
(117, 26, '2025-06-17 09:41:42'),
(118, 9, '2025-06-17 09:42:00'),
(119, 26, '2025-06-17 09:42:47'),
(120, 26, '2025-07-21 09:07:42'),
(121, 26, '2025-10-15 16:27:05'),
(122, 26, '2025-10-15 16:28:10');
--
-- Database: `crustnco`
--
CREATE DATABASE IF NOT EXISTS `crustnco` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `crustnco`;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(100) NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `sort_order`, `is_active`, `created_at`) VALUES
(1, 'New York Pizza', 0, 1, '2026-10-19 06:55:28'),
(2, 'Neapolitan Pizza', 0, 1, '2026-10-19 06:59:25'),
(3, 'Steak Sandwiches', 0, 1, '2026-10-19 07:00:13'),
(4, 'Slow Roast Sandwiches', 0, 1, '2026-10-19 07:00:46'),
(5, 'Cold Sandwiches', 0, 1, '2026-10-19 07:00:57');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
CREATE TABLE IF NOT EXISTS `category` (
  `cat_id` int NOT NULL AUTO_INCREMENT,
  `cat_name` varchar(100) DEFAULT NULL,
  `description` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`cat_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
  `employee_id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(150) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`employee_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

DROP TABLE IF EXISTS `images`;
CREATE TABLE IF NOT EXISTS `images` (
  `image_id` int NOT NULL AUTO_INCREMENT,
  `mime_type` varchar(30) NOT NULL,
  `data` mediumblob NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`image_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

DROP TABLE IF EXISTS `login`;
CREATE TABLE IF NOT EXISTS `login` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `usename` varchar(100) DEFAULT NULL,
  `user_pass` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`user_id`, `usename`, `user_pass`) VALUES
(1, 'Samer', 'SamerG');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `product_id` int NOT NULL AUTO_INCREMENT,
  `product_name` varchar(100) DEFAULT NULL,
  `base_price` decimal(10,2) DEFAULT NULL,
  `image_path` text,
  `description` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `category_id` int DEFAULT NULL,
  `supplier_id` int DEFAULT NULL,
  `tag` varchar(10) DEFAULT NULL,
  `protein` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`product_id`),
  KEY `category_id` (`category_id`),
  KEY `supplier_id` (`supplier_id`)
) ENGINE=MyISAM AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `base_price`, `image_path`, `description`, `is_active`, `category_id`, `supplier_id`, `tag`, `protein`) VALUES
(1, 'Alfredo chicken', 1485000.00, 'Images/Alfredo Chicken_1792394564.jpg', 'Chicken', 1, 1, NULL, NULL, NULL),
(2, 'Alfredo steak', 1485000.00, 'Images/Alfredo Steak_1792392476.jpg', 'steak', 1, 1, NULL, NULL, NULL),
(3, 'Margherita', 650000.00, 'Images/Margherita.jpg', 'San Marzano tomato sauce, Fior di Latte mozzarella, fresh basil.', 1, 2, NULL, 'veg', NULL),
(4, 'Alla Vodka', 950000.00, 'Images/Alla vodka.jpg', 'Alla Vodka sauce, Fior di Latte mozzarella, Stracciatella.', 1, 2, NULL, 'veg', NULL),
(5, 'Diavola', 990000.00, 'Images/Diavola.jpg', 'San Marzano tomato sauce, Fior di Latte mozzarella, spicy salsiccia.', 1, 2, NULL, 'spicy', NULL),
(6, 'Truffle Mushroom', 990000.00, '', 'Truffle cream, Fior di Latte mozzarella, Parmigiano Reggiano, sautéed mushrooms, fresh arugula.', 0, 2, NULL, 'veg', NULL),
(7, 'Four Cheese', 990000.00, 'Images/Four cheese.jpg', 'Choice of San Marzano tomato sauce or white sauce, Fior di Latte mozzarella, Gorgonzola, Parmigiano Reggiano and Provolone.', 1, 2, NULL, 'veg', NULL),
(8, 'Pistachio Mortadella', 1050000.00, 'Images/Pistachio mortadella.jpg', 'Pistachio pesto, Fior di Latte mozzarella, Stracciatella, pistachio mortadella, fresh basil.', 1, 2, NULL, NULL, NULL),
(9, 'Pesto Pancetta', 1050000.00, 'Images/Pesto pancetta.jpg', 'Pistachio pesto, Fior di Latte mozzarella, crispy pancetta, Stracciatella.', 1, 2, NULL, NULL, NULL),
(10, 'Burrata Caprese', 1450000.00, 'Images/Burrata Caprese.jpeg', 'San Marzano tomato sauce, Fior di Latte mozzarella, Burrata, cherry tomatoes, fresh arugula, extra virgin olive oil.', 1, 2, NULL, 'veg', NULL),
(11, 'Classic Cheese', 935000.00, 'Images/Classic Chesse.jpeg', 'San Marzano tomato sauce, Fior di Latte cheese, Parmigiano Reggiano.', 1, 1, NULL, NULL, NULL),
(12, 'Vegetarian', 990000.00, '', 'San Marzano tomato sauce, Fior di Latte cheese, green peppers, onions, black olives, fresh mushrooms.', 0, 1, NULL, 'veg', NULL),
(13, 'Beirut', 1195000.00, 'Images/Beirut.jpeg', 'San Marzano tomato sauce, Fior di Latte cheese, prosciutto cotto, salami, green peppers, onions, black olives, fresh mushrooms.', 1, 1, NULL, NULL, NULL),
(14, 'Sunset', 1200000.00, '', 'Rosé sauce, Fior di Latte cheese, Parmigiano Reggiano, oregano.', 0, 1, NULL, NULL, NULL),
(15, 'BBQ Chicken', 1250000.00, 'Images/Bbq.jpeg', 'San Marzano tomato sauce, Fior di Latte cheese, grilled chicken, onions, green peppers, BBQ sauce.', 1, 1, NULL, NULL, NULL),
(16, 'Dynamite Chicken', 1250000.00, 'Images/Dynamite pizza.jpeg', 'San Marzano tomato sauce, Fior di Latte cheese, grilled chicken, onions, green peppers, dynamite sauce.', 1, 1, NULL, NULL, NULL),
(17, 'Pepperoni', 1150000.00, 'Images/Peperoni.jpeg', 'San Marzano tomato sauce, Fior di Latte cheese, pepperoni, Parmigiano Reggiano.', 1, 1, NULL, NULL, NULL),
(18, 'Pepperoni Tricolore', 1250000.00, 'Images/Alfredo Steak_1792392476_1792394464.jpg', 'San Marzano tomato sauce, Fior di Latte cheese, pepperoni, Parmigiano Reggiano, pistachio pesto, rosé sauce.', 0, 1, NULL, NULL, NULL),
(19, 'Hot Honey Pepperoni', 1200000.00, '', 'San Marzano tomato sauce, Fior di Latte cheese, pepperoni, Parmigiano Reggiano, hot honey.', 0, 1, NULL, NULL, NULL),
(20, 'Philly Steak', 1170000.00, '', 'Ribeye steak, sliced 200 g, Emmental cheese, grilled onions, green peppers, button mushrooms, mushroom sauce.', 0, 3, NULL, NULL, '80 g'),
(21, 'Swiss Mushroom Steak', 1170000.00, '', 'Ribeye steak, sliced 200 g, Emmental cheese, sautéed mushrooms, mushroom sauce.', 0, 3, NULL, NULL, '80 g'),
(22, 'Mushroom Steak', 1310000.00, '', 'Ribeye steak, sliced 200 g, Emmental cheese, Parmigiano Reggiano, sautéed mushrooms, mushroom sauce, arugula.', 0, 3, NULL, NULL, '95 g'),
(23, 'Truffle Mushroom Steak', 1410000.00, '', 'Ribeye steak, sliced 200 g, Emmental cheese, Parmigiano Reggiano, truffle sauce, sautéed mushrooms, mushroom sauce, arugula.', 0, 3, NULL, NULL, '95 g'),
(24, 'Carbonara Slow Roast', 1575000.00, '', 'Slow-roasted striploin, sliced 200 g, guanciale, creamy egg yolk &amp; Parmigiano Reggiano sauce, cracked black pepper, baby arugula.', 0, 4, NULL, NULL, '75 g'),
(25, 'Creamy Dijon Slow Roast', 1485000.00, '', 'Slow-roasted striploin, sliced 200 g, provolone cheese, creamy Dijon mustard sauce, sautéed mushrooms, crispy onions, Parmigiano Reggiano, baby arugula.', 0, 4, NULL, NULL, '80 g'),
(26, 'Tartufo Slow Roast', 1410000.00, '', 'Slow-roasted striploin, sliced 200 g, mushroom sauce, truffle cream, sautéed mushrooms, provolone cheese, Parmigiano Reggiano, baby arugula.', 0, 4, NULL, NULL, '90 g'),
(27, 'Parmigiano Slow Roast', 1530000.00, '', 'Slow-roasted striploin, sliced 200 g, Parmigiano Reggiano, roasted cherry tomatoes, baby arugula, extra virgin olive oil, balsamic glaze.', 0, 4, NULL, NULL, '80 g'),
(28, 'Pancetta Slow Roast', 1620000.00, '', 'Slow-roasted striploin, sliced 200 g, crispy pancetta, provolone cheese, pancetta mustard mayo, tomato, baby arugula.', 0, 4, NULL, NULL, '90 g'),
(29, 'Classic Italian', 920000.00, 'Images/Classic Italian.jpeg', 'Gruyère cheese, sliced prosciutto cotto, sliced salami, iceberg lettuce, tomato, onions, mayo mustard sauce.', 1, 5, NULL, NULL, NULL),
(30, 'Classic Turkey', 975000.00, 'Images/Classic turkey.jpeg', 'Gruyère cheese, sliced turkey breast, iceberg lettuce, tomato, onions, mayo mustard sauce.', 1, 5, NULL, NULL, NULL),
(31, 'Crunchy Pancetta', 1195000.00, '', 'Gruyère cheese, crispy pancetta, arugula, tomato, mayo mustard sauce.', 0, 5, NULL, NULL, NULL),
(32, 'Spicy Italiano', 1100000.00, '', 'Gruyère cheese, salsiccia, lettuce, tomato, onions, chili mayo sauce.', 0, 5, NULL, 'spicy', NULL),
(33, 'Burrata Caprese', 1170000.00, '', 'Burrata, arugula, pesto, sliced tomato, extra virgin olive oil, balsamic glaze.', 0, 5, NULL, 'veg', NULL),
(34, 'Pistachio Mortadella', 1150000.00, 'Images/Pistachio mortadella.jpeg', 'Stracciatella cheese, pistachio mortadella, pistachio pesto, extra virgin olive oil, fresh basil.', 1, 5, NULL, NULL, NULL),
(35, 'Chicken Pesto', 980000.00, 'Images/Pesto chicken.jpeg', 'Slow-cooked chicken breast, pesto sauce, Fior di Latte cheese, iceberg lettuce, tomato.', 1, 5, NULL, NULL, NULL),
(36, 'Chicken Caesar', 980000.00, 'Images/Ceaser chicken.jpeg', 'Slow-cooked chicken breast, Parmigiano Reggiano, romaine lettuce, Caesar sauce.', 1, 5, NULL, NULL, NULL),
(37, 'Chicken Tartufo', 1140000.00, '', 'Slow-cooked chicken breast, mushroom truffle sauce, sautéed mushrooms, provolone cheese, Parmigiano Reggiano, baby arugula.', 0, 5, NULL, NULL, NULL),
(38, 'Creamy Dijon Chicken', 1080000.00, '', 'Slow-cooked chicken breast, provolone cheese, creamy Dijon mustard sauce, sautéed mushrooms, crispy onions, Parmigiano Reggiano, baby arugula.', 0, 5, NULL, NULL, NULL),
(39, 'Chicken Parmigiano', 1080000.00, '', 'Slow-cooked chicken breast, Parmigiano Reggiano, roasted cherry tomatoes, baby arugula, extra virgin olive oil, balsamic glaze.', 0, 5, NULL, NULL, NULL),
(40, 'Prosciutto Cotto', 1080000.00, '', 'Sliced prosciutto cotto, provolone cheese, roasted cherry tomatoes, baby arugula, Parmigiano Reggiano, extra virgin olive oil, balsamic glaze.', 0, 5, NULL, NULL, NULL),
(41, 'Prosciutto Crudo', 1215000.00, '', 'Prosciutto crudo, provolone cheese, roasted cherry tomatoes, baby arugula, Parmigiano Reggiano, extra virgin olive oil, balsamic glaze.', 0, 5, NULL, NULL, NULL),
(42, 'Submarine', 895000.00, 'Images/Submarine.jpeg', 'Sliced prosciutto cotto, salami, hot melted Fior di Latte, iceberg lettuce, tomato, mayo mustard sauce.', 1, 5, NULL, NULL, NULL),
(43, 'Turkey Sub', 940000.00, 'Images/Classic turkey_1792394367.jpg', 'Sliced turkey breast, hot melted Fior di Latte, iceberg lettuce, tomato, mayo mustard sauce.', 1, 5, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_sizes`
--

DROP TABLE IF EXISTS `product_sizes`;
CREATE TABLE IF NOT EXISTS `product_sizes` (
  `size_id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `size_label` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`size_id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product_sizes`
--

INSERT INTO `product_sizes` (`size_id`, `product_id`, `size_label`, `price`, `sort_order`) VALUES
(1, 3, '25 CM', 650000.00, 0),
(2, 3, '30 CM', 900000.00, 1),
(3, 3, '35 CM', 1220000.00, 2),
(4, 4, '25 CM', 950000.00, 0),
(5, 4, '30 CM', 1350000.00, 1),
(6, 4, '35 CM', 1830000.00, 2),
(7, 5, '25 CM', 990000.00, 0),
(8, 5, '30 CM', 1390000.00, 1),
(9, 5, '35 CM', 1880000.00, 2),
(10, 6, '25 CM', 990000.00, 0),
(11, 6, '30 CM', 1390000.00, 1),
(12, 6, '35 CM', 1880000.00, 2),
(13, 7, '25 CM', 990000.00, 0),
(14, 7, '30 CM', 1390000.00, 1),
(15, 7, '35 CM', 1880000.00, 2),
(16, 8, '25 CM', 1050000.00, 0),
(17, 8, '30 CM', 1450000.00, 1),
(18, 8, '35 CM', 1950000.00, 2),
(19, 9, '25 CM', 1050000.00, 0),
(20, 9, '30 CM', 1450000.00, 1),
(21, 9, '35 CM', 1950000.00, 2),
(22, 10, '25 CM', 1450000.00, 0),
(23, 10, '30 CM', 1720000.00, 1),
(24, 10, '35 CM', 2320000.00, 2),
(25, 11, '30 CM', 935000.00, 0),
(26, 11, '35 CM', 1260000.00, 1),
(27, 12, '30 CM', 990000.00, 0),
(28, 12, '35 CM', 1335000.00, 1),
(29, 13, '30 CM', 1195000.00, 0),
(30, 13, '35 CM', 1615000.00, 1),
(31, 14, '30 CM', 1200000.00, 0),
(32, 14, '35 CM', 1620000.00, 1),
(33, 15, '30 CM', 1250000.00, 0),
(34, 15, '35 CM', 1690000.00, 1),
(35, 16, '30 CM', 1250000.00, 0),
(36, 16, '35 CM', 1690000.00, 1),
(37, 17, '30 CM', 1150000.00, 0),
(38, 17, '35 CM', 1555000.00, 1),
(44, 18, '35 CM', 1690000.00, 1),
(43, 18, '30 CM', 1250000.00, 0),
(41, 19, '30 CM', 1200000.00, 0),
(42, 19, '35 CM', 1620000.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_info`
--

DROP TABLE IF EXISTS `restaurant_info`;
CREATE TABLE IF NOT EXISTS `restaurant_info` (
  `id` int NOT NULL DEFAULT '1',
  `name` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `opening_hours` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(30) DEFAULT NULL,
  `logo_path` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `restaurant_info`
--

INSERT INTO `restaurant_info` (`id`, `name`, `phone`, `address`, `opening_hours`, `instagram`, `facebook`, `whatsapp`, `logo_path`) VALUES
(1, 'Crust&co', '76 811 213', 'Anfeh', '12 PM till 12 AM', '@crustandco.lb', '@crustandco.lb', '76 811 213', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE IF NOT EXISTS `suppliers` (
  `supplier_id` int NOT NULL AUTO_INCREMENT,
  `supplier_name` varchar(150) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`supplier_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
--
-- Database: `drewlabcoffeedb`
--
CREATE DATABASE IF NOT EXISTS `drewlabcoffeedb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `drewlabcoffeedb`;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `CategoryID` int NOT NULL AUTO_INCREMENT,
  `CategoryName` varchar(50) NOT NULL,
  PRIMARY KEY (`CategoryID`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`CategoryID`, `CategoryName`) VALUES
(1, 'All'),
(2, 'Hot'),
(3, 'Cold'),
(4, 'Beans'),
(5, 'Pastry');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
CREATE TABLE IF NOT EXISTS `customers` (
  `CustomerID` int NOT NULL AUTO_INCREMENT,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `City` varchar(100) DEFAULT NULL,
  `JoinDate` date DEFAULT (curdate()),
  PRIMARY KEY (`CustomerID`),
  UNIQUE KEY `Email` (`Email`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`CustomerID`, `FirstName`, `LastName`, `Email`, `Phone`, `Address`, `City`, `JoinDate`) VALUES
(4, 'fadia', 'sleiman', 'fadia@gmail.com', '71596351', 'chekka', 'chekka', '2026-01-04'),
(3, 'laya', 'najem', 'layanajem3@gmail.com', '76495876', 'chekka', 'chekka', '2026-01-04');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
  `EmployeeID` int NOT NULL AUTO_INCREMENT,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `Role` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `HireDate` date DEFAULT (curdate()),
  `Salary` decimal(10,2) DEFAULT '0.00',
  `Status` varchar(20) DEFAULT 'Active',
  `Password` varchar(100) NOT NULL,
  PRIMARY KEY (`EmployeeID`),
  UNIQUE KEY `Email` (`Email`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`EmployeeID`, `FirstName`, `LastName`, `Role`, `Email`, `Phone`, `HireDate`, `Salary`, `Status`, `Password`) VALUES
(2, 'Fadi', 'khoury', 'Admin', 'khouryfadi5@gmail.com', '71787156', '2025-11-17', 0.80, 'Active', ''),
(3, 'laya', 'najem', 'employee', 'layanajem3@gmail.com', '76495874', '2025-01-07', 23000.00, 'Active', '12345678');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `EmployeeID` int NOT NULL,
  `OrderDate` datetime DEFAULT CURRENT_TIMESTAMP,
  `Status` varchar(20) DEFAULT 'Pending',
  `OrderNumber` int NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`OrderNumber`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`EmployeeID`, `OrderDate`, `Status`, `OrderNumber`) VALUES
(2, '2026-01-04 20:54:51', 'Completed', 1),
(2, '2026-01-06 17:45:40', 'Pending', 2),
(3, '2026-01-06 17:55:03', 'Completed', 3),
(2, '2026-01-06 19:26:23', 'Completed', 4),
(3, '2026-01-07 16:24:30', 'Completed', 5),
(3, '2026-01-09 16:48:46', 'Pending', 6),
(3, '2026-01-12 11:15:14', 'Pending', 7);

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

DROP TABLE IF EXISTS `order_details`;
CREATE TABLE IF NOT EXISTS `order_details` (
  `OrderDetailID` int NOT NULL AUTO_INCREMENT,
  `OrderNumber` varchar(50) DEFAULT NULL,
  `ProductID` int DEFAULT NULL,
  `Quantity` int DEFAULT NULL,
  `Price` decimal(10,2) DEFAULT NULL,
  `Subtotal` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`OrderDetailID`),
  KEY `ProductID` (`ProductID`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`OrderDetailID`, `OrderNumber`, `ProductID`, `Quantity`, `Price`, `Subtotal`) VALUES
(1, '5', 6, 2, 3.50, 7.00),
(3, '5', 14, 15, 3.50, 52.50),
(4, '5', 14, 15, 3.50, 52.50),
(5, '6', 11, 6, 4.75, 28.50);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `ProductID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(100) NOT NULL,
  `Price` decimal(6,2) NOT NULL,
  `ImageURL` varchar(255) DEFAULT NULL,
  `IsNew` tinyint(1) DEFAULT '0',
  `CategoryName` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ProductID`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`ProductID`, `Name`, `Price`, `ImageURL`, `IsNew`, `CategoryName`) VALUES
(5, 'Iced Latte', 4.75, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ5tOLyOihNhFGlKHJULRPRiJeqiNcr4XcXcw&s', 0, 'Cold'),
(6, 'Latte', 3.50, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTIoIVSktbB1Iqk7g11LTyN27DcK0s71zP5-Q&s', 0, 'Hot'),
(10, 'Espresso', 4.50, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSW9PRnzPVTMn_L_JCYVEEVb6NjkrBYgnuDcA&s', 0, 'Hot'),
(9, 'Cappuccino', 4.50, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSSgtlvgreCtfdQFGESrg5hDd7uQyrr0L9Ljw&s', 0, 'Hot'),
(11, 'Iced Americano', 4.75, 'https://images.ctfassets.net/v601h1fyjgba/1vlXSpBbgUo9yLzh71tnOT/a1afdbe54a383d064576b5e628035f04/Iced_Americano.jpg', 0, 'Cold'),
(13, 'Croissant', 3.50, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT1WSvxGW7cWoovgmg_f2EDI3gfAdPnCZ4-Ig&s', 0, 'Pastry'),
(14, 'Chocolate Muffin', 3.50, 'https://sallysbakingaddiction.com/wp-content/uploads/2021/03/double-chocolate-chip-muffins.jpg', 0, 'Pastry'),
(15, 'House Blend Beans (250g)', 12.00, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS_2wEYB6SfHSz4NpJkjDFMAZAGJ97K6e5TYQ&s', 0, 'Beans'),
(16, 'water', 3.50, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSSgtlvgreCtfdQFGESrg5hDd7uQyrr0L9Ljw&s', 0, 'Cold');
--
-- Database: `ishtirak`
--
CREATE DATABASE IF NOT EXISTS `ishtirak` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ishtirak`;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `action` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'e.g. reading.corrected, bills.generated',
  `auditable_type` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `auditable_id` bigint UNSIGNED NOT NULL,
  `old_values` json DEFAULT NULL COMMENT 'never include passwords',
  `new_values` json DEFAULT NULL,
  `reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'required for corrections after billing',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  KEY `audit_logs_auditable_type_auditable_id_index` (`auditable_type`,`auditable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `billing_periods`
--

DROP TABLE IF EXISTS `billing_periods`;
CREATE TABLE IF NOT EXISTS `billing_periods` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `period` char(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'YYYY-MM e.g. 2026-12',
  `kwh_price` decimal(12,4) NOT NULL,
  `currency` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  `lbp_rate` decimal(12,2) DEFAULT NULL,
  `status` enum('open','billed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `billed_at` timestamp NULL DEFAULT NULL,
  `billed_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `billing_periods_period_unique` (`period`),
  KEY `billing_periods_billed_by_foreign` (`billed_by`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `billing_periods`
--

INSERT INTO `billing_periods` (`id`, `period`, `kwh_price`, `currency`, `lbp_rate`, `status`, `billed_at`, `billed_by`, `created_at`, `updated_at`) VALUES
(1, '2026-11', 0.4200, 'USD', NULL, 'billed', '2026-11-20 08:00:00', 1, '2026-11-26 17:30:33', '2026-11-26 17:30:33');

-- --------------------------------------------------------

--
-- Table structure for table `bills`
--

DROP TABLE IF EXISTS `bills`;
CREATE TABLE IF NOT EXISTS `bills` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `subscriber_id` bigint UNSIGNED NOT NULL,
  `billing_period_id` bigint UNSIGNED NOT NULL,
  `reading_id` bigint UNSIGNED DEFAULT NULL COMMENT 'null for fixed-amperage bills',
  `billing_type` enum('metered','fixed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'snapshot at billing time',
  `amperage` smallint UNSIGNED NOT NULL COMMENT 'snapshot at billing time',
  `consumption_kwh` decimal(10,1) DEFAULT NULL COMMENT 'snapshot (metered only)',
  `kwh_price` decimal(12,4) DEFAULT NULL COMMENT 'snapshot (metered only)',
  `energy_charge` decimal(12,2) NOT NULL COMMENT 'consumption x price, 0 if fixed',
  `fixed_charge` decimal(12,2) NOT NULL COMMENT 'fixed fee or flat amount',
  `carried_balance` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'unpaid from previous bill',
  `adjustment_total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_due` decimal(12,2) NOT NULL,
  `amount_paid` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'sum of payments',
  `status` enum('unpaid','partially_paid','paid','carried_over') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `carried_into_bill_id` bigint UNSIGNED DEFAULT NULL COMMENT 'next bill that took over the remainder',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `public_code` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `month` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `prev_reading` int UNSIGNED DEFAULT NULL,
  `curr_reading` int UNSIGNED DEFAULT NULL,
  `kwh` int UNSIGNED DEFAULT NULL,
  `rate` decimal(8,2) NOT NULL DEFAULT '0.00',
  `fee` decimal(8,2) NOT NULL DEFAULT '0.00',
  `amp_rate` decimal(8,2) NOT NULL DEFAULT '0.00',
  `base` decimal(10,2) NOT NULL DEFAULT '0.00',
  `arrears` decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`),
  UNIQUE KEY `bills_subscriber_id_billing_period_id_unique` (`subscriber_id`,`billing_period_id`),
  UNIQUE KEY `bills_reading_id_unique` (`reading_id`),
  KEY `bills_carried_into_bill_id_foreign` (`carried_into_bill_id`),
  KEY `bills_billing_period_id_status_index` (`billing_period_id`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bills`
--

INSERT INTO `bills` (`id`, `subscriber_id`, `billing_period_id`, `reading_id`, `billing_type`, `amperage`, `consumption_kwh`, `kwh_price`, `energy_charge`, `fixed_charge`, `carried_balance`, `adjustment_total`, `total_due`, `amount_paid`, `status`, `carried_into_bill_id`, `created_at`, `updated_at`, `number`, `public_code`, `month`, `due_date`, `prev_reading`, `curr_reading`, `kwh`, `rate`, `fee`, `amp_rate`, `base`, `arrears`) VALUES
(1, 1, 1, 1, 'metered', 10, 207.0, 0.4200, 86.94, 8.00, 0.00, 0.00, 94.94, 94.94, 'partially_paid', NULL, '2026-11-26 17:58:16', '2026-11-26 17:58:16', 'B-2611-001', 'k3x9p2m7qa', 'Nov 2026', '2026-12-05', 4812, 5019, 207, 0.42, 8.00, 0.00, 94.94, 0.00),
(2, 2, 1, 2, 'metered', 5, 60.0, 0.4200, 25.20, 5.00, 62.00, 0.00, 92.20, 92.20, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 15:58:40', 'B-2611-002', 'p8d2w5n1zr', 'Nov 2026', '2026-12-05', 2290, 2350, 60, 0.42, 5.00, 0.00, 30.20, 62.00),
(3, 3, 1, 3, 'metered', 20, 425.0, 0.4200, 178.50, 14.00, 0.00, 0.00, 192.50, 192.50, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 17:58:16', 'B-2611-003', 'm4t7c9q2xe', 'Nov 2026', '2026-12-05', 10230, 10655, 425, 0.42, 14.00, 0.00, 192.50, 0.00),
(4, 4, 1, NULL, 'fixed', 5, NULL, NULL, 0.00, 55.00, 110.00, 0.00, 165.00, 165.00, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 16:08:38', 'B-2611-004', 'v1h6b3j8ky', 'Nov 2026', '2026-12-05', NULL, NULL, NULL, 0.00, 0.00, 11.00, 55.00, 110.00),
(5, 5, 1, 4, 'metered', 10, 244.0, 0.4200, 102.48, 8.00, 0.00, 0.00, 110.48, 110.48, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 16:09:24', 'B-2611-005', 'f9s2l7r4ud', 'Nov 2026', '2026-12-05', 7744, 7988, 244, 0.42, 8.00, 0.00, 110.48, 0.00),
(6, 6, 1, 5, 'metered', 15, 482.0, 0.4200, 202.44, 11.00, 0.00, 0.00, 213.44, 213.44, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 16:09:29', 'B-2611-006', 'a5g8e1w6po', 'Nov 2026', '2026-12-05', 15420, 15902, 482, 0.42, 11.00, 0.00, 213.44, 0.00),
(7, 7, 1, NULL, 'fixed', 10, NULL, NULL, 0.00, 110.00, 0.00, 0.00, 110.00, 110.00, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 17:58:16', 'B-2611-007', 'q2n9y4c7tm', 'Nov 2026', '2026-12-05', NULL, NULL, NULL, 0.00, 0.00, 11.00, 110.00, 0.00),
(8, 8, 1, 6, 'metered', 10, 171.0, 0.4200, 71.82, 8.00, 124.00, 0.00, 203.82, 203.82, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 16:10:04', 'B-2611-008', 'z7k3m8v2hb', 'Nov 2026', '2026-12-05', 3360, 3531, 171, 0.42, 8.00, 0.00, 79.82, 124.00),
(9, 9, 1, 7, 'metered', 5, 133.0, 0.4200, 55.86, 5.00, 0.00, 0.00, 60.86, 60.86, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 16:09:54', 'B-2611-009', 'c6r1t9w3jn', 'Nov 2026', '2026-12-05', 1920, 2053, 133, 0.42, 5.00, 0.00, 60.86, 0.00),
(10, 10, 1, 8, 'metered', 25, 700.0, 0.4200, 294.00, 17.00, 0.00, 0.00, 311.00, 311.00, 'paid', NULL, '2026-11-26 17:58:16', '2026-11-26 16:10:00', 'B-2611-010', 'h2u8s5d1xl', 'Nov 2026', '2026-12-05', 22840, 23540, 700, 0.42, 17.00, 0.00, 311.00, 0.00),
(11, 11, 1, 9, 'metered', 10, 150.0, 0.4200, 63.00, 8.00, 0.00, 0.00, 71.00, 71.00, 'paid', NULL, '2026-11-26 18:25:52', '2026-11-26 16:27:07', 'B-2611-011', 'w4n8q1z6ty', 'Nov 2026', '2026-12-05', 5000, 5150, 150, 0.42, 8.00, 0.00, 71.00, 0.00),
(12, 12, 1, NULL, 'fixed', 10, NULL, NULL, 0.00, 110.00, 45.00, 0.00, 155.00, 155.00, 'paid', NULL, '2026-11-26 18:34:02', '2026-11-26 16:36:45', 'B-2611-012', 'r5j2x9k4mv', 'Nov 2026', '2026-12-05', NULL, NULL, NULL, 0.00, 0.00, 11.00, 110.00, 45.00);

-- --------------------------------------------------------

--
-- Table structure for table `bill_adjustments`
--

DROP TABLE IF EXISTS `bill_adjustments`;
CREATE TABLE IF NOT EXISTS `bill_adjustments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `bill_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bill_adjustments_bill_id_foreign` (`bill_id`),
  KEY `bill_adjustments_user_id_foreign` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_24_000001_add_is_active_to_users_table', 1),
(5, '2026_11_24_000002_create_reading_routes_table', 1),
(6, '2026_11_24_000003_create_subscribers_table', 1),
(7, '2026_11_24_000004_create_billing_periods_table', 1),
(8, '2026_11_24_000005_create_tariff_rates_table', 1),
(9, '2026_11_24_000006_create_readings_table', 1),
(10, '2026_11_24_000007_create_bills_table', 1),
(11, '2026_11_24_000008_create_payments_table', 1),
(12, '2026_11_24_000009_create_audit_logs_table', 1),
(13, '2026_11_24_094330_create_permission_tables', 1),
(14, '2026_11_24_224401_create_bill_adjustments_table', 1),
(15, '2026_11_24_224407_add_adjustment_total_to_bills_table', 1),
(16, '2026_11_26_170634_add_ishtirak_fields_to_bills_and_payments', 2);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(3, 'App\\Models\\User', 2),
(4, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 4);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'generated when the payment form opens; stops double-clicks',
  `bill_id` bigint UNSIGNED NOT NULL,
  `collector_id` bigint UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `paid_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `receipt_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `reference` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'confirmed',
  `source` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'office',
  `payer_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `collected_by` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_client_uuid_unique` (`client_uuid`),
  KEY `payments_bill_id_foreign` (`bill_id`),
  KEY `payments_collector_id_foreign` (`collector_id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `client_uuid`, `bill_id`, `collector_id`, `amount`, `paid_at`, `note`, `created_at`, `updated_at`, `receipt_no`, `method`, `reference`, `status`, `source`, `payer_phone`, `collected_by`, `confirmed_at`) VALUES
(18, 'f4f4abb2-e9c2-11f1-80df-bceca02c18c3', 1, 3, 94.94, '2026-11-21 12:00:00', 'Full cash payment', '2026-11-21 12:00:00', '2026-11-21 12:00:00', 'R-1101', 'cash', NULL, 'confirmed', 'field', '+96170112334', 'Tony', '2026-11-21 12:00:00'),
(19, 'f4f4b252-e9c2-11f1-80df-bceca02c18c3', 3, 3, 192.50, '2026-11-22 08:30:00', 'Full cash payment', '2026-11-22 08:30:00', '2026-11-22 08:30:00', 'R-1102', 'cash', NULL, 'confirmed', 'field', '+9613445091', 'Tony', '2026-11-22 08:30:00'),
(20, 'f4f4b3ec-e9c2-11f1-80df-bceca02c18c3', 5, 4, 50.00, '2026-11-23 07:15:00', 'Partial, via Whish', '2026-11-23 07:15:00', '2026-11-23 10:00:00', 'R-1103', 'whish', 'WH-558201', 'confirmed', 'subscriber', '+96170556902', 'Nadine', '2026-11-23 10:00:00'),
(21, 'f4f4b502-e9c2-11f1-80df-bceca02c18c3', 7, 4, 110.00, '2026-11-24 14:40:00', 'Full, via OMT', '2026-11-24 14:40:00', '2026-11-24 16:00:00', 'R-1104', 'omt', 'OMT-77412', 'confirmed', 'subscriber', '+96181220640', 'Nadine', '2026-11-24 16:00:00'),
(22, '1f1c832d-adbf-45ff-9879-cece14237689', 2, 3, 92.20, '2026-11-26 15:58:40', NULL, '2026-11-26 15:58:40', '2026-11-26 15:58:40', 'R-1122', 'whish', 'WH-558201', 'confirmed', 'office', NULL, 'Tony', '2026-11-26 15:58:40'),
(23, 'ade14fdf-967c-4157-a99c-6b4dc03c727f', 8, 4, 100.00, '2026-11-26 09:05:00', NULL, '2026-11-26 16:05:09', '2026-11-26 16:05:09', 'R-1123', 'whish', 'WH-601937', 'confirmed', 'subscriber', NULL, NULL, '2026-11-26 16:05:09'),
(24, '8c3e9ef8-07f9-4bf8-97d4-b5b80ed938e0', 4, 4, 165.00, '2026-11-26 16:06:20', NULL, '2026-11-26 16:08:38', '2026-11-26 16:08:38', 'R-1124', 'whish', '4821 7730', 'confirmed', 'subscriber', NULL, NULL, '2026-11-26 16:08:38'),
(25, '0bf9384a-4307-4c68-a5bc-414a7a059c3e', 5, 4, 60.48, '2026-11-26 16:09:13', NULL, '2026-11-26 16:09:24', '2026-11-26 16:09:24', 'R-1125', 'whish', '4586-4586', 'confirmed', 'subscriber', NULL, NULL, '2026-11-26 16:09:24'),
(26, 'e2e7842f-51b0-4ebb-9723-e1ed01348b7f', 6, 3, 213.44, '2026-11-26 16:09:29', NULL, '2026-11-26 16:09:29', '2026-11-26 16:09:29', 'R-1126', 'cash', NULL, 'confirmed', 'field', NULL, 'Tony', '2026-11-26 16:09:29'),
(27, 'c295c9ef-5c0c-4788-b0fb-17a9ecb6cc4f', 9, 3, 60.86, '2026-11-26 16:09:54', NULL, '2026-11-26 16:09:54', '2026-11-26 16:09:54', 'R-1127', 'cash', NULL, 'confirmed', 'field', NULL, 'Tony', '2026-11-26 16:09:54'),
(28, '11b2d8c9-a471-4cef-b684-02d563c3d2cf', 10, 3, 311.00, '2026-11-26 16:10:00', NULL, '2026-11-26 16:10:00', '2026-11-26 16:10:00', 'R-1128', 'cash', NULL, 'confirmed', 'field', NULL, 'Tony', '2026-11-26 16:10:00'),
(29, 'ed80cccd-066e-4036-a1d7-aaa47d7cb4de', 8, 3, 103.82, '2026-11-26 16:10:04', NULL, '2026-11-26 16:10:04', '2026-11-26 16:10:04', 'R-1129', 'cash', NULL, 'confirmed', 'field', NULL, 'Tony', '2026-11-26 16:10:04'),
(30, '8982255e-3a58-4e5c-a344-8a84a76e1c8e', 11, 4, 71.00, '2026-11-26 16:26:43', NULL, '2026-11-26 16:27:07', '2026-11-26 16:27:07', 'R-1130', 'whish', '4589-1235', 'confirmed', 'subscriber', NULL, NULL, '2026-11-26 16:27:07'),
(31, '1869837a-6449-458b-8b98-e981ce0a2520', 12, 4, 155.00, '2026-11-26 16:36:34', NULL, '2026-11-26 16:36:45', '2026-11-26 16:36:45', 'R-1131', 'omt', '4578-53834', 'confirmed', 'subscriber', NULL, NULL, '2026-11-26 16:36:45');

-- --------------------------------------------------------

--
-- Table structure for table `payment_settings`
--

DROP TABLE IF EXISTS `payment_settings`;
CREATE TABLE IF NOT EXISTS `payment_settings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `whish_number` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whish_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `omt_number` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `accept_cash` tinyint(1) NOT NULL DEFAULT '1',
  `accept_whish` tinyint(1) NOT NULL DEFAULT '1',
  `accept_omt` tinyint(1) NOT NULL DEFAULT '0',
  `due_days` tinyint UNSIGNED NOT NULL DEFAULT '15',
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_settings_updated_by_foreign` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_settings`
--

INSERT INTO `payment_settings` (`id`, `whish_number`, `whish_name`, `omt_number`, `accept_cash`, `accept_whish`, `accept_omt`, `due_days`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, '70000111', 'Elie Bou Khalil', '70000111', 1, 1, 1, 15, 1, '2026-11-26 17:58:16', '2026-11-26 17:58:16');

-- --------------------------------------------------------

--
-- Table structure for table `payment_submissions`
--

DROP TABLE IF EXISTS `payment_submissions`;
CREATE TABLE IF NOT EXISTS `payment_submissions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `bill_id` bigint UNSIGNED NOT NULL,
  `method` enum('whish','omt') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_id` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `screenshot` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reject_reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reviewed_by` bigint UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payment_submissions_method_transaction_id_unique` (`method`,`transaction_id`),
  KEY `payment_submissions_bill_id_foreign` (`bill_id`),
  KEY `payment_submissions_reviewed_by_foreign` (`reviewed_by`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_submissions`
--

INSERT INTO `payment_submissions` (`id`, `bill_id`, `method`, `transaction_id`, `amount`, `screenshot`, `payment_status`, `reject_reason`, `reviewed_by`, `reviewed_at`, `created_at`, `updated_at`) VALUES
(1, 5, 'whish', 'WH-558201', 50.00, NULL, 'approved', NULL, 4, '2026-11-23 10:00:00', '2026-11-23 07:15:00', '2026-11-23 10:00:00'),
(2, 7, 'omt', 'OMT-77412', 110.00, NULL, 'approved', NULL, 4, '2026-11-24 16:00:00', '2026-11-24 14:40:00', '2026-11-24 16:00:00'),
(3, 8, 'whish', 'WH-601937', 100.00, NULL, 'approved', NULL, 4, '2026-11-26 16:05:09', '2026-11-26 09:05:00', '2026-11-26 16:05:09'),
(4, 9, 'whish', 'WH-000123', 60.86, NULL, 'rejected', 'Transfer not found in Whish account', 4, '2026-11-25 13:30:00', '2026-11-25 11:10:00', '2026-11-25 13:30:00'),
(5, 4, 'whish', '4821 7730', 165.00, NULL, 'approved', NULL, 4, '2026-11-26 16:08:38', '2026-11-26 16:06:20', '2026-11-26 16:08:38'),
(6, 5, 'whish', '4586-4586', 60.48, NULL, 'approved', NULL, 4, '2026-11-26 16:09:24', '2026-11-26 16:09:13', '2026-11-26 16:09:24'),
(7, 11, 'whish', '4589-1235', 71.00, NULL, 'approved', NULL, 4, '2026-11-26 16:27:07', '2026-11-26 16:26:43', '2026-11-26 16:27:07'),
(8, 12, 'omt', '4578-53834', 155.00, NULL, 'approved', NULL, 4, '2026-11-26 16:36:45', '2026-11-26 16:36:34', '2026-11-26 16:36:45');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `readings`
--

DROP TABLE IF EXISTS `readings`;
CREATE TABLE IF NOT EXISTS `readings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_uuid` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'generated on the phone',
  `subscriber_id` bigint UNSIGNED NOT NULL,
  `billing_period_id` bigint UNSIGNED NOT NULL,
  `reader_id` bigint UNSIGNED NOT NULL,
  `previous_value` decimal(10,1) NOT NULL COMMENT 'snapshot: last value or initial_reading',
  `current_value` decimal(10,1) NOT NULL,
  `consumption_kwh` decimal(10,1) NOT NULL COMMENT 'max(current - previous, 0)',
  `is_flagged` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'lower than previous or unusually high',
  `note` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'required when current < previous',
  `recorded_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'time on the phone',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `readings_subscriber_id_billing_period_id_unique` (`subscriber_id`,`billing_period_id`),
  UNIQUE KEY `readings_client_uuid_unique` (`client_uuid`),
  KEY `readings_reader_id_foreign` (`reader_id`),
  KEY `readings_billing_period_id_reader_id_index` (`billing_period_id`,`reader_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `readings`
--

INSERT INTO `readings` (`id`, `client_uuid`, `subscriber_id`, `billing_period_id`, `reader_id`, `previous_value`, `current_value`, `consumption_kwh`, `is_flagged`, `note`, `recorded_at`, `created_at`, `updated_at`) VALUES
(1, 'f4e60dad-e9c2-11f1-80df-bceca02c18c3', 1, 1, 2, 4812.0, 5019.0, 207.0, 0, NULL, '2026-11-18 06:15:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(2, 'f4e6162c-e9c2-11f1-80df-bceca02c18c3', 2, 1, 2, 2290.0, 2350.0, 60.0, 0, NULL, '2026-11-18 06:22:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(3, 'f4e61837-e9c2-11f1-80df-bceca02c18c3', 3, 1, 2, 10230.0, 10655.0, 425.0, 0, NULL, '2026-11-18 06:31:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(4, 'f4e61958-e9c2-11f1-80df-bceca02c18c3', 5, 1, 2, 7744.0, 7988.0, 244.0, 0, NULL, '2026-11-18 07:05:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(5, 'f4e61a55-e9c2-11f1-80df-bceca02c18c3', 6, 1, 2, 15420.0, 15902.0, 482.0, 0, 'Checked photo, confirmed', '2026-11-18 07:12:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(6, 'f4e61b85-e9c2-11f1-80df-bceca02c18c3', 8, 1, 2, 3360.0, 3531.0, 171.0, 0, NULL, '2026-11-18 06:44:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(7, 'f4e61c77-e9c2-11f1-80df-bceca02c18c3', 9, 1, 2, 1920.0, 2053.0, 133.0, 0, NULL, '2026-11-18 06:50:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(8, 'f4e61d5a-e9c2-11f1-80df-bceca02c18c3', 10, 1, 2, 22840.0, 23540.0, 700.0, 0, NULL, '2026-11-18 07:20:00', '2026-11-26 17:58:16', '2026-11-26 17:58:16'),
(9, 'd015f169-e9c6-11f1-80df-bceca02c18c3', 11, 1, 2, 5000.0, 5150.0, 150.0, 0, NULL, '2026-11-26 18:25:52', '2026-11-26 18:25:52', '2026-11-26 18:25:52');

-- --------------------------------------------------------

--
-- Table structure for table `reading_routes`
--

DROP TABLE IF EXISTS `reading_routes`;
CREATE TABLE IF NOT EXISTS `reading_routes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'e.g. Route A - Abou Samra',
  `reader_id` bigint UNSIGNED DEFAULT NULL COMMENT 'assigned reader; null until assigned',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reading_routes_name_unique` (`name`),
  KEY `reading_routes_reader_id_foreign` (`reader_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reading_routes`
--

INSERT INTO `reading_routes` (`id`, `name`, `reader_id`, `created_at`, `updated_at`) VALUES
(1, 'Route A', NULL, '2026-11-26 17:19:18', '2026-11-26 17:19:18'),
(2, 'Route B', NULL, '2026-11-26 17:19:18', '2026-11-26 17:19:18');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'owner', 'web', '2026-11-24 17:30:03', '2026-11-24 17:30:03'),
(2, 'office_staff', 'web', '2026-11-24 17:30:03', '2026-11-24 17:30:03'),
(3, 'reader', 'web', '2026-11-24 17:30:03', '2026-11-24 17:30:03'),
(4, 'collector', 'web', '2026-11-24 17:30:03', '2026-11-24 17:30:03');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

DROP TABLE IF EXISTS `subscribers`;
CREATE TABLE IF NOT EXISTS `subscribers` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `route_id` bigint UNSIGNED NOT NULL,
  `full_name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `building` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'BR-07: never sent to readers',
  `billing_type` enum('metered','fixed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `amperage` smallint UNSIGNED NOT NULL,
  `meter_number` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `initial_reading` decimal(10,1) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL COMMENT 'soft delete when subscription ends',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subscribers_meter_number_unique` (`meter_number`),
  KEY `subscribers_route_id_billing_type_index` (`route_id`,`billing_type`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `route_id`, `full_name`, `building`, `unit`, `phone`, `billing_type`, `amperage`, `meter_number`, `initial_reading`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Rita Haddad', 'Bldg 3', '2A', '+96170112334', 'metered', 10, 'MTR-1001', 4812.0, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(2, 1, 'Fadi Khoury', 'Bldg 3', '4B', '+96171908221', 'metered', 5, 'MTR-1002', 2290.0, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(3, 1, 'Mini Market Nour', 'Bldg 5', 'Ground', '+9613445091', 'metered', 20, 'MTR-1003', 10230.0, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(4, 1, 'Georges Saab', 'Bldg 5', '1C', '+96176330118', 'fixed', 5, NULL, NULL, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(5, 2, 'Maya Aoun', 'Bldg 8', '3A', '+96170556902', 'metered', 10, 'MTR-1005', 7744.0, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(6, 2, 'Pharmacy Baabda', 'Bldg 8', 'Ground', '+9615921774', 'metered', 15, 'MTR-1006', 15420.0, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(7, 2, 'Elie Nassar', 'Bldg 11', '5B', '+96181220640', 'fixed', 10, NULL, NULL, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(8, 1, 'Lara Chidiac', 'Bldg 11', '2C', '+9613778415', 'metered', 10, 'MTR-1008', 3360.0, NULL, '2026-11-26 17:19:46', '2026-11-26 17:19:46'),
(9, 1, 'Sami Karam', 'Bldg 3', '6A', '+96170640188', 'metered', 5, 'MTR-1009', 1920.0, NULL, '2026-11-26 17:50:32', '2026-11-26 17:50:32'),
(10, 2, 'Café Beit Jedde', 'Bldg 11', 'Ground', '+96171115873', 'metered', 25, 'MTR-1010', 22840.0, NULL, '2026-11-26 17:50:32', '2026-11-26 17:50:32'),
(11, 1, 'Joseph Aoun', 'Bldg 5', '3B', '+96170123456', 'metered', 10, 'MTR-1011', 5000.0, NULL, '2026-11-26 18:25:52', '2026-11-26 18:25:52'),
(12, 2, 'Nour Khalil', 'Bldg 8', '1A', '+96176445210', 'fixed', 10, NULL, NULL, NULL, '2026-11-26 18:34:02', '2026-11-26 18:34:02');

-- --------------------------------------------------------

--
-- Table structure for table `tariff_rates`
--

DROP TABLE IF EXISTS `tariff_rates`;
CREATE TABLE IF NOT EXISTS `tariff_rates` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `billing_period_id` bigint UNSIGNED NOT NULL,
  `amperage` smallint UNSIGNED NOT NULL,
  `metered_fixed_fee` decimal(12,2) NOT NULL COMMENT 'monthly fee added to metered bills',
  `fixed_flat_amount` decimal(12,2) NOT NULL COMMENT 'whole bill for fixed-amperage subscribers',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tariff_rates_billing_period_id_amperage_unique` (`billing_period_id`,`amperage`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tariff_rates`
--

INSERT INTO `tariff_rates` (`id`, `billing_period_id`, `amperage`, `metered_fixed_fee`, `fixed_flat_amount`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 5.00, 55.00, '2026-11-26 17:50:43', '2026-11-26 17:50:43'),
(2, 1, 10, 8.00, 110.00, '2026-11-26 17:50:43', '2026-11-26 17:50:43'),
(3, 1, 15, 11.00, 165.00, '2026-11-26 17:50:43', '2026-11-26 17:50:43'),
(4, 1, 20, 14.00, 220.00, '2026-11-26 17:50:43', '2026-11-26 17:50:43'),
(5, 1, 25, 17.00, 275.00, '2026-11-26 17:50:43', '2026-11-26 17:50:43');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'bcrypt hash, never plain text',
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'false blocks login',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Elie Bou Khalil', 'owner@ishtirak.test', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NULL, '2026-11-26 17:34:25', '2026-11-26 17:34:25'),
(2, 'Karim Mansour', 'reader@ishtirak.test', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NULL, '2026-11-26 17:34:25', '2026-11-26 17:34:25'),
(3, 'Tony Zgheib', 'collector@ishtirak.test', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NULL, '2026-11-26 17:34:25', '2026-11-26 17:34:25'),
(4, 'Nadine Saliba', 'office@ishtirak.test', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NULL, '2026-11-26 17:41:50', '2026-11-26 17:41:50');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `billing_periods`
--
ALTER TABLE `billing_periods`
  ADD CONSTRAINT `billing_periods_billed_by_foreign` FOREIGN KEY (`billed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `bills`
--
ALTER TABLE `bills`
  ADD CONSTRAINT `bills_billing_period_id_foreign` FOREIGN KEY (`billing_period_id`) REFERENCES `billing_periods` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `bills_carried_into_bill_id_foreign` FOREIGN KEY (`carried_into_bill_id`) REFERENCES `bills` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `bills_reading_id_foreign` FOREIGN KEY (`reading_id`) REFERENCES `readings` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `bills_subscriber_id_foreign` FOREIGN KEY (`subscriber_id`) REFERENCES `subscribers` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `bill_adjustments`
--
ALTER TABLE `bill_adjustments`
  ADD CONSTRAINT `bill_adjustments_bill_id_foreign` FOREIGN KEY (`bill_id`) REFERENCES `bills` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `bill_adjustments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_bill_id_foreign` FOREIGN KEY (`bill_id`) REFERENCES `bills` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `payments_collector_id_foreign` FOREIGN KEY (`collector_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `payment_settings`
--
ALTER TABLE `payment_settings`
  ADD CONSTRAINT `payment_settings_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `payment_submissions`
--
ALTER TABLE `payment_submissions`
  ADD CONSTRAINT `payment_submissions_bill_id_foreign` FOREIGN KEY (`bill_id`) REFERENCES `bills` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `payment_submissions_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `readings`
--
ALTER TABLE `readings`
  ADD CONSTRAINT `readings_billing_period_id_foreign` FOREIGN KEY (`billing_period_id`) REFERENCES `billing_periods` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `readings_reader_id_foreign` FOREIGN KEY (`reader_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `readings_subscriber_id_foreign` FOREIGN KEY (`subscriber_id`) REFERENCES `subscribers` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `reading_routes`
--
ALTER TABLE `reading_routes`
  ADD CONSTRAINT `reading_routes_reader_id_foreign` FOREIGN KEY (`reader_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD CONSTRAINT `subscribers_route_id_foreign` FOREIGN KEY (`route_id`) REFERENCES `reading_routes` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `tariff_rates`
--
ALTER TABLE `tariff_rates`
  ADD CONSTRAINT `tariff_rates_billing_period_id_foreign` FOREIGN KEY (`billing_period_id`) REFERENCES `billing_periods` (`id`) ON DELETE CASCADE;
--
-- Database: `market_demo`
--
CREATE DATABASE IF NOT EXISTS `market_demo` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `market_demo`;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `stock`, `created_at`, `updated_at`) VALUES
(1, 'Bread (Large)', 'Bakery', 1.00, 34, '2026-11-26 13:44:40', '2026-11-26 12:04:33'),
(2, 'Milk 1L', 'Dairy', 1.50, 25, '2026-11-26 13:44:40', '2026-11-26 13:44:40'),
(3, 'Labneh 500g', 'Dairy', 3.25, 12, '2026-11-26 13:44:40', '2026-11-26 13:44:40'),
(4, 'Eggs (30 pack)', 'Dairy', 6.00, 8, '2026-11-26 13:44:40', '2026-11-26 13:44:40'),
(5, 'Rice 2kg', 'Groceries', 3.75, 20, '2026-11-26 13:44:40', '2026-11-26 13:44:40'),
(6, 'Olive Oil 1L', 'Groceries', 9.50, 10, '2026-11-26 13:44:40', '2026-11-26 13:44:40'),
(8, 'Orange Juice 1L', 'Drinks', 2.50, 34, '2026-11-26 13:44:40', '2026-11-26 12:04:50'),
(9, 'Tomatoes 1kg', 'Vegetables', 1.20, 15, '2026-11-26 13:44:40', '2026-11-26 13:44:40'),
(10, 'Cucumbers 1kg', 'Vegetables', 1.00, 0, '2026-11-26 13:44:40', '2026-11-26 12:04:55');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
CREATE TABLE IF NOT EXISTS `sales` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `product_id`, `quantity`, `total`, `created_at`) VALUES
(1, 1, 3, 3.00, '2026-11-26 13:44:40'),
(2, 2, 2, 3.00, '2026-11-26 13:44:40'),
(3, 6, 1, 9.50, '2026-11-26 13:44:40'),
(4, 1, 6, 6.00, '2026-11-26 12:04:33'),
(5, 10, 3, 3.00, '2026-11-26 12:04:55');
--
-- Database: `peaceandlaof`
--
CREATE DATABASE IF NOT EXISTS `peaceandlaof` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `peaceandlaof`;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(100) NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
CREATE TABLE IF NOT EXISTS `category` (
  `cat_id` int NOT NULL AUTO_INCREMENT,
  `cat_name` varchar(100) DEFAULT NULL,
  `description` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`cat_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
  `employee_id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(150) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`employee_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

DROP TABLE IF EXISTS `images`;
CREATE TABLE IF NOT EXISTS `images` (
  `image_id` int NOT NULL AUTO_INCREMENT,
  `mime_type` varchar(30) NOT NULL,
  `data` mediumblob NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`image_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

DROP TABLE IF EXISTS `login`;
CREATE TABLE IF NOT EXISTS `login` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `usename` varchar(100) DEFAULT NULL,
  `user_pass` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`user_id`, `usename`, `user_pass`) VALUES
(2, 'Samer', '28100S');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `product_id` int NOT NULL AUTO_INCREMENT,
  `product_name` varchar(100) DEFAULT NULL,
  `base_price` decimal(10,2) DEFAULT NULL,
  `image_path` text,
  `description` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `category_id` int DEFAULT NULL,
  `supplier_id` int DEFAULT NULL,
  `tag` varchar(10) DEFAULT NULL,
  `protein` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`product_id`),
  KEY `category_id` (`category_id`),
  KEY `supplier_id` (`supplier_id`)
) ENGINE=MyISAM AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_sizes`
--

DROP TABLE IF EXISTS `product_sizes`;
CREATE TABLE IF NOT EXISTS `product_sizes` (
  `size_id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `size_label` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`size_id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_info`
--

DROP TABLE IF EXISTS `restaurant_info`;
CREATE TABLE IF NOT EXISTS `restaurant_info` (
  `id` int NOT NULL DEFAULT '1',
  `name` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `opening_hours` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(30) DEFAULT NULL,
  `logo_path` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE IF NOT EXISTS `suppliers` (
  `supplier_id` int NOT NULL AUTO_INCREMENT,
  `supplier_name` varchar(150) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`supplier_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
--
-- Database: `personalitee`
--
CREATE DATABASE IF NOT EXISTS `personalitee` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `personalitee`;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `idx_username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `created_at`, `last_login`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-05-04 12:38:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customizations`
--

DROP TABLE IF EXISTS `customizations`;
CREATE TABLE IF NOT EXISTS `customizations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_item_id` int DEFAULT NULL COMMENT 'Links after order is placed',
  `product_id` int NOT NULL,
  `custom_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text_color` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `text_position` enum('front-center','front-left','front-right','back-center','back-left','back-right') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `base_color` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preview_image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Generated preview image',
  `design_data` text COLLATE utf8mb4_unicode_ci COMMENT 'JSON of all customization options',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_product` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_instagram` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `delivery_notes` text COLLATE utf8mb4_unicode_ci,
  `subtotal` decimal(10,2) NOT NULL,
  `shipping_fee` decimal(10,2) DEFAULT '0.00',
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','processing','shipped','delivered','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `payment_status` enum('pending','paid','refunded') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `receipt_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Path to uploaded receipt image',
  `instagram_message_sent` tinyint(1) DEFAULT '0',
  `notes` text COLLATE utf8mb4_unicode_ci COMMENT 'Admin notes',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `idx_order_number` (`order_number`),
  KEY `idx_status` (`status`),
  KEY `idx_created` (`created_at`),
  KEY `idx_customer_phone` (`customer_phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `size` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `customization_id` int DEFAULT NULL COMMENT 'Links to customization if applicable',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_order` (`order_id`),
  KEY `idx_product` (`product_id`),
  KEY `fk_customization` (`customization_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `supplier_id` int NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `category` enum('hoodie','t-shirt','other') COLLATE utf8mb4_unicode_ci NOT NULL,
  `base_price` decimal(10,2) NOT NULL,
  `available_colors` text COLLATE utf8mb4_unicode_ci COMMENT 'JSON array of color options',
  `available_sizes` text COLLATE utf8mb4_unicode_ci COMMENT 'JSON array of size options',
  `stock_quantity` int DEFAULT '0',
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_customizable` tinyint(1) DEFAULT '1',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_category` (`category`),
  KEY `idx_active` (`is_active`),
  KEY `idx_supplier` (`supplier_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `supplier_id`, `name`, `description`, `category`, `base_price`, `available_colors`, `available_sizes`, `stock_quantity`, `image_url`, `is_customizable`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Classic Hoodie', 'Premium quality cotton hoodie perfect for customization', 'hoodie', 29.99, '[\"Black\", \"White\", \"Navy\", \"Gray\", \"Red\"]', '[\"S\", \"M\", \"L\", \"XL\", \"XXL\"]', 100, NULL, 1, 1, '2026-05-04 12:38:13', '2026-05-04 12:38:13'),
(2, 1, 'Premium T-Shirt', 'Soft cotton t-shirt with excellent print quality', 't-shirt', 19.99, '[\"Black\", \"White\", \"Navy\", \"Gray\", \"Red\", \"Blue\"]', '[\"S\", \"M\", \"L\", \"XL\", \"XXL\"]', 150, NULL, 1, 1, '2026-05-04 12:38:13', '2026-05-04 12:38:13'),
(3, 2, 'Eco-Friendly Hoodie', 'Sustainable organic cotton hoodie', 'hoodie', 39.99, '[\"Beige\", \"Olive\", \"Brown\"]', '[\"S\", \"M\", \"L\", \"XL\"]', 50, NULL, 1, 1, '2026-05-04 12:38:13', '2026-05-04 12:38:13'),
(4, 2, 'Vintage T-Shirt', 'Retro-style comfortable t-shirt', 't-shirt', 24.99, '[\"Vintage White\", \"Faded Black\", \"Dusty Blue\"]', '[\"S\", \"M\", \"L\", \"XL\"]', 75, NULL, 1, 1, '2026-05-04 12:38:13', '2026-05-04 12:38:13');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE IF NOT EXISTS `suppliers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_person` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contact_person`, `email`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(1, 'Premium Apparel Co.', 'John Smith', 'john@premiumapparel.com', '+1234567890', '123 Fashion St, NY', '2026-05-04 12:38:13', '2026-05-04 12:38:13'),
(2, 'Quality Textiles Ltd.', 'Sarah Johnson', 'sarah@qualitytextiles.com', '+1234567891', '456 Fabric Ave, CA', '2026-05-04 12:38:13', '2026-05-04 12:38:13');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customizations`
--
ALTER TABLE `customizations`
  ADD CONSTRAINT `customizations_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_customization` FOREIGN KEY (`customization_id`) REFERENCES `customizations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE RESTRICT;
--
-- Database: `personalitee_db`
--
CREATE DATABASE IF NOT EXISTS `personalitee_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `personalitee_db`;

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

DROP TABLE IF EXISTS `admin_login`;
CREATE TABLE IF NOT EXISTS `admin_login` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) DEFAULT NULL,
  `userpasword` varchar(255) DEFAULT NULL,
  UNIQUE KEY `ID` (`ID`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`ID`, `username`, `userpasword`) VALUES
(1, 'jude', 'judepersonalitee');

-- --------------------------------------------------------

--
-- Table structure for table `custom_orders`
--

DROP TABLE IF EXISTS `custom_orders`;
CREATE TABLE IF NOT EXISTS `custom_orders` (
  `custom_order_id` int NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(100) DEFAULT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `garment_type` enum('Hoodie','T-Shirt') NOT NULL,
  `base_color` enum('Black','White') NOT NULL,
  `size` enum('XS','S','M','L','XL','XXL') NOT NULL,
  `print_position` varchar(50) NOT NULL,
  `quantity` int NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `design_image_front` varchar(255) DEFAULT NULL,
  `design_image_back` varchar(255) DEFAULT NULL,
  `additional_notes` text,
  `order_status` enum('Pending','Processing','Completed','Cancelled') DEFAULT 'Pending',
  `supplier_id` int DEFAULT NULL,
  `order_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`custom_order_id`),
  KEY `supplier_id` (`supplier_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(50) NOT NULL,
  `shipping_address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_status` varchar(50) DEFAULT 'Pending',
  `notes` text,
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_id`),
  KEY `order_status` (`order_status`),
  KEY `order_date` (`order_date`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='Customer orders';

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_name`, `customer_email`, `customer_phone`, `shipping_address`, `city`, `total_amount`, `order_status`, `notes`, `order_date`) VALUES
(1, 'Fadi Khoury', 'fadi.khoury@email.com', '+961 00 000 000', '123 Main Street', 'Beirut', 150.00, 'Completed', 'Please deliver after 4 PM', '2026-05-05 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `product_id` int NOT NULL AUTO_INCREMENT,
  `product_name` varchar(100) NOT NULL,
  `product_type` enum('Hoodie','T-Shirt') NOT NULL,
  `base_price` decimal(10,2) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `description` text,
  `stock_quantity` int DEFAULT '0',
  `supplier_id` int DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`product_id`),
  KEY `supplier_id` (`supplier_id`)
) ENGINE=MyISAM AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `product_type`, `base_price`, `image_path`, `description`, `stock_quantity`, `supplier_id`, `is_active`, `created_at`, `updated_at`) VALUES
(12, 'Rose White', 'T-Shirt', 20.00, 'Images/Rose White', 'White', 20, 2, 1, '2026-05-04 16:54:25', '2026-05-04 16:54:28'),
(13, 'Love your self', 'T-Shirt', 20.00, 'Images/Love your self', 'Black', 20, 2, 1, '2026-05-04 16:56:30', '2026-05-04 17:01:08'),
(14, 'Take it easy', 'T-Shirt', 20.00, 'Images/Take it easy', 'White', 20, 2, 1, '2026-05-04 17:01:37', '2026-05-04 17:04:14'),
(15, 'Love your self White', 'T-Shirt', 20.00, 'Images/Love your self White', 'White', 20, 2, 1, '2026-05-04 17:05:29', '2026-05-04 17:05:35'),
(16, 'Be your self', 'Hoodie', 30.00, 'Images/Be your self.jpg', 'White', 20, 2, 0, '2026-05-04 17:06:23', '2026-10-15 14:56:59'),
(17, 'Better Days Ahead', 'Hoodie', 30.00, 'Images/Black hoodie.jpg', 'Black', 20, 2, 1, '2026-05-04 17:07:26', '2026-05-04 17:07:30'),
(11, 'Rose', 'T-Shirt', 20.00, 'Images/Rose Black', 'Black', 20, 2, 1, '2026-05-04 16:53:04', '2026-05-04 16:53:46'),
(18, 'Off White T-Shirt', 'T-Shirt', 20.00, 'Images/Off WHite T-Shirt.jpg', 'Black', 20, 2, 1, '2026-05-04 17:08:14', '2026-05-04 17:08:17'),
(19, 'Boston Original', 'Hoodie', 30.00, 'Images/Boston Original.jpg', 'Black', 20, 2, 1, '2026-05-04 17:09:23', '2026-05-04 17:09:26'),
(20, 'Tree Hoodie', 'Hoodie', 30.00, 'Images/White Hoodie With tree .jpg', 'White', 20, 2, 1, '2026-05-04 17:10:06', '2026-05-04 17:10:08'),
(22, 'I Am Not Who I Am', 'T-Shirt', 20.00, 'Images/I am Not Who I am', 'White', 20, 2, 1, '2026-05-04 17:16:14', '2026-06-01 21:02:37'),
(23, 'Love your self', 'Hoodie', 20.00, 'Images/Be your self.jpg', 'black', 20, 2, 1, '2026-05-04 17:48:29', '2026-05-04 17:48:40'),
(25, 'It is Never Luck It is Always GOD', 'T-Shirt', 20.00, 'images/products/product_69f9b50733e6f.jpeg', 'White', 20, 2, 1, '2026-05-05 09:11:51', '2026-05-05 09:15:39'),
(26, 'It is Never Luck It is Always GOD', 'T-Shirt', 20.00, 'images/products/product_69f9b56d5f5e5.jpeg', 'Black', 20, 2, 0, '2026-05-05 09:16:29', '2026-10-15 10:03:13');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE IF NOT EXISTS `suppliers` (
  `supplier_id` int NOT NULL AUTO_INCREMENT,
  `supplier_name` varchar(100) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `specialization` varchar(100) DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`supplier_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`supplier_id`, `supplier_name`, `contact_person`, `email`, `phone`, `address`, `specialization`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'Artwist Printing', 'Contact Person', 'info@artwist.me', '+961-XX-XXXXXX', 'Lebanon', 'Custom T-Shirt and Hoodie Printing', NULL, '2026-05-03 12:28:00', '2026-05-03 12:28:00'),
(2, 'Fabric Supplier Co.', 'Jude', 'john@fabricsupplier.comdfg', '+961-78945614', 'Beirut, Lebanon', 'Wholesale Fabric and Garments', '', '2026-05-03 12:28:00', '2026-10-15 16:06:50');
--
-- Database: `storia_di_moda`
--
CREATE DATABASE IF NOT EXISTS `storia_di_moda` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `storia_di_moda`;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `created_at`, `last_login`) VALUES
(1, 'owner', '$2y$10$LIdpqZoRZNYr28Olz8TahO6eSWJtQkk/ji5yhpNrOqIpRcesvjdye', '2026-10-29 11:45:52', '2026-11-10 16:55:53');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `source` varchar(10) NOT NULL DEFAULT 'website',
  `customer_name` varchar(100) NOT NULL DEFAULT '',
  `phone` varchar(30) NOT NULL DEFAULT '',
  `area` varchar(60) NOT NULL DEFAULT '',
  `address` varchar(300) NOT NULL DEFAULT '',
  `notes` varchar(500) NOT NULL DEFAULT '',
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `discount_type` varchar(10) NOT NULL DEFAULT 'none',
  `discount_value` decimal(10,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total` decimal(10,2) NOT NULL,
  `status` varchar(12) NOT NULL DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_status_created` (`status`,`created_at`)
) ENGINE=MyISAM AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `code`, `source`, `customer_name`, `phone`, `area`, `address`, `notes`, `subtotal`, `discount_type`, `discount_value`, `discount`, `total`, `status`, `created_at`) VALUES
(25, 'SDM-VRNHE', 'website', 'Fadi Khoury', '+96171117619', 'North Lebanon', 'saint john anfeh', '', 10.00, 'none', 0.00, 0.00, 10.00, 'confirmed', '2026-11-01 15:22:28'),
(24, 'SDM-8BAVG', 'store', '', '', '', '', '', 20.00, 'none', 0.00, 0.00, 20.00, 'delivered', '2026-11-01 15:20:50'),
(23, 'SDM-9E3XC', 'website', 'Fadi Khoury', '+96171117619', 'North Lebanon', 'saint john anfeh', '', 10.00, 'none', 0.00, 0.00, 10.00, 'confirmed', '2026-11-01 14:26:59'),
(22, 'SDM-BC3F5', 'website', 'Fadi Khoury', '+96171117619', 'North Lebanon', 'saint john anfeh', '', 10.00, 'none', 0.00, 0.00, 10.00, 'cancelled', '2026-11-01 14:25:31'),
(21, 'SDM-YJA6T', 'website', 'Fadi Khoury', '+96171117619', 'North Lebanon', 'saint john anfeh', '', 95.00, 'none', 0.00, 0.00, 95.00, 'cancelled', '2026-10-31 12:21:15'),
(20, 'SDM-6J7ZD', 'website', 'Fadi Khoury', '+96171117619', 'North Lebanon', 'saint john anfeh', '', 10.00, 'none', 0.00, 0.00, 10.00, 'new', '2026-10-29 17:05:52'),
(19, 'SDM-T9CRJ', 'website', 'Fadi Khoury', '+96171117619', 'North Lebanon', 'saint john anfeh', '', 10.00, 'none', 0.00, 0.00, 10.00, 'cancelled', '2026-10-29 17:05:23'),
(18, 'SDM-LSXN2', 'website', 'Fadi Khoury', '+96171117619', 'North Lebanon', 'saint john anfeh', '', 45.00, 'none', 0.00, 0.00, 45.00, 'confirmed', '2026-10-29 16:58:36'),
(16, 'SDM-YC939', 'store', '', '', '', '', '', 95.00, 'none', 0.00, 0.00, 95.00, 'delivered', '2026-10-29 15:21:40'),
(17, 'SDM-CFJNE', 'website', 'Fadi Khoury', '+96171117619', 'North Lebanon', 'saint john anfeh', '', 10.00, 'none', 0.00, 0.00, 10.00, 'delivered', '2026-10-29 16:57:33'),
(15, 'SDM-4HZ3F', 'website', 'Fadi Khoury', '+96171117619', 'North Lebanon', 'saint john anfeh', '', 10.00, 'none', 0.00, 0.00, 10.00, 'confirmed', '2026-10-29 15:21:23'),
(14, 'SDM-K9AVR', 'website', 'Fadi Khoury', '+96171117619', 'North Lebanon', 'saint john anfeh', '', 10.00, 'none', 0.00, 0.00, 10.00, 'confirmed', '2026-10-29 13:29:45');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `order_id` bigint NOT NULL,
  `product_id` varchar(40) NOT NULL,
  `product_name` varchar(120) NOT NULL,
  `size` varchar(10) NOT NULL,
  `qty` int NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order` (`order_id`)
) ENGINE=MyISAM AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `size`, `qty`, `unit_price`) VALUES
(1, 1, 'olive-suit', 'Olive Linen Suit', 'S', 1, 290.00),
(2, 2, 'puffer', 'Stone Hooded Puffer Jacket', 'XXL', 1, 180.00),
(3, 3, 'olive-suit', 'Olive Linen Suit', 'XS', 1, 10.00),
(4, 4, 'olive-suit', 'Olive Linen Suit', 'L', 1, 10.00),
(5, 5, 'olive-suit', 'Olive Linen Suit', 'M', 1, 10.00),
(6, 6, 'espadrilles', 'Suede Espadrille Boat Shoes', '40', 1, 45.00),
(7, 7, 'olive-suit', 'Olive Linen Suit', 'L', 1, 10.00),
(8, 8, 'overshirt', 'Black Utility Overshirt', 'L', 1, 95.00),
(9, 9, 'olive-suit', 'Olive Linen Suit', 'XL', 1, 10.00),
(10, 10, 'puffer', 'Stone Hooded Puffer Jacket', 'XL', 1, 180.00),
(11, 11, 'puffer', 'Stone Hooded Puffer Jacket', 'S', 1, 180.00),
(12, 12, 'olive-suit', 'Olive Linen Suit', 'XL', 1, 10.00),
(13, 13, 'overshirt', 'Black Utility Overshirt', 'L', 1, 95.00),
(14, 14, 'olive-suit', 'Olive Linen Suit', 'L', 1, 10.00),
(15, 15, 'olive-suit', 'Olive Linen Suit', 'M', 1, 10.00),
(16, 16, 'overshirt', 'Black Utility Overshirt', 'XS', 1, 95.00),
(17, 17, 'olive-suit', 'Olive Linen Suit', 'M', 1, 10.00),
(18, 18, 'espadrilles', 'Suede Espadrille Boat Shoes', '43', 1, 45.00),
(19, 19, 'olive-suit', 'Olive Linen Suit', 'XL', 1, 10.00),
(20, 20, 'olive-suit', 'Olive Linen Suit', 'XL', 1, 10.00),
(21, 21, 'overshirt', 'Black Utility Overshirt', 'L', 1, 95.00),
(22, 22, 'olive-suit', 'Olive Linen Suit', 'L', 1, 10.00),
(23, 23, 'olive-suit', 'Olive Linen Suit', 'L', 1, 10.00),
(24, 24, 'olive-suit', 'Olive Linen Suit', 'S', 2, 10.00),
(25, 25, 'olive-suit', 'Olive Linen Suit', 'M', 1, 10.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` varchar(40) NOT NULL,
  `name` varchar(120) NOT NULL,
  `category` varchar(60) NOT NULL DEFAULT 'Other',
  `price` decimal(10,2) NOT NULL,
  `color` varchar(40) NOT NULL DEFAULT '',
  `description` text,
  `material` varchar(255) NOT NULL DEFAULT '',
  `care` varchar(255) NOT NULL DEFAULT '',
  `fit` varchar(12) NOT NULL DEFAULT '',
  `tag` varchar(20) NOT NULL DEFAULT '',
  `image` mediumtext,
  `shoes` tinyint(1) NOT NULL DEFAULT '0',
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `sort` int NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `color`, `description`, `material`, `care`, `fit`, `tag`, `image`, `shoes`, `active`, `sort`, `created_at`) VALUES
('olive-suit', 'Olive Linen Suit', 'Suits', 10.00, 'Olive grey', 'Unstructured two-button jacket and matching trousers in breathable linen blend, styled with an olive linen shirt and a paisley pocket square.', 'Linen-blend suiting; half-lined jacket', 'Dry clean;Steam to relax creases', 'regular', 'In store', 'images/suit.webp', 0, 1, 1, '2026-10-29 11:45:52'),
('espadrilles', 'Suede Espadrille Boat Shoes', 'Shoes', 45.00, 'Sand', 'Soft suede boat shoes with leather laces and a braided jute espadrille sole. Made for summer evenings.', 'Suede upper, leather laces, jute and rubber sole', 'Brush suede when dry;Avoid soaking the jute sole', '', 'In store', 'images/espadrilles.webp', 1, 1, 2, '2026-10-29 11:45:52'),
('overshirt', 'Black Utility Overshirt', 'Jackets', 95.00, 'Black', 'Heavyweight overshirt with two flap chest pockets and snap front. Layer it over a tee or knit.', 'Cotton-blend twill', '30°C wash inside out;Iron medium', 'relaxed', 'In store', 'images/overshirt.webp', 0, 1, 3, '2026-10-29 11:45:52'),
('puffer', 'Stone Hooded Puffer Jacket', 'Jackets', 180.00, 'Stone', 'Warm quilted puffer with a detachable hood, snap-flap chest pockets and deep hand pockets. Styled with a check scarf and navy trousers.', 'Water-repellent nylon shell; quilted padded fill', '30°C gentle wash;Tumble dry low with dryer balls to restore loft', 'regular', 'New', 'images/puffer.webp', 0, 1, 4, '2026-10-29 11:45:52'),
('dfd', 'dfd', 'Shirts', 34.00, 'df', '', 'df', '', 'regular', 'New', '', 0, 1, 5, '2026-10-29 13:28:50');

-- --------------------------------------------------------

--
-- Table structure for table `product_sizes`
--

DROP TABLE IF EXISTS `product_sizes`;
CREATE TABLE IF NOT EXISTS `product_sizes` (
  `product_id` varchar(40) NOT NULL,
  `size` varchar(10) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `sort` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`product_id`,`size`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product_sizes`
--

INSERT INTO `product_sizes` (`product_id`, `size`, `stock`, `sort`) VALUES
('olive-suit', 'XS', 0, 1),
('olive-suit', 'S', 0, 2),
('olive-suit', 'M', 1, 3),
('olive-suit', 'L', 0, 4),
('olive-suit', 'XL', 1, 5),
('olive-suit', 'XXL', 1, 6),
('espadrilles', '40', 2, 1),
('espadrilles', '41', 4, 2),
('espadrilles', '42', 5, 3),
('espadrilles', '43', 3, 4),
('espadrilles', '44', 2, 5),
('espadrilles', '45', 0, 6),
('overshirt', 'XS', 0, 1),
('overshirt', 'S', 4, 2),
('overshirt', 'M', 6, 3),
('overshirt', 'L', 4, 4),
('overshirt', 'XL', 3, 5),
('overshirt', 'XXL', 1, 6),
('puffer', 'XS', 1, 1),
('puffer', 'S', 3, 2),
('puffer', 'M', 5, 3),
('puffer', 'L', 4, 4),
('puffer', 'XL', 1, 5),
('puffer', 'XXL', 0, 6),
('dfd', 'XS', 3, 1),
('dfd', 'S', 3, 2),
('dfd', 'M', 3, 3),
('dfd', 'L', 3, 4),
('dfd', 'XL', 3, 5),
('dfd', 'XXL', 3, 6);

-- --------------------------------------------------------

--
-- Table structure for table `whatsapp_log`
--

DROP TABLE IF EXISTS `whatsapp_log`;
CREATE TABLE IF NOT EXISTS `whatsapp_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_code` varchar(20) NOT NULL DEFAULT '',
  `ok` tinyint(1) NOT NULL,
  `reply` varchar(300) NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `whatsapp_log`
--

INSERT INTO `whatsapp_log` (`id`, `order_code`, `ok`, `reply`, `created_at`) VALUES
(1, 'SDM-L98ZS', 1, 'Message to: +96171117619Text to send: 🛍️ New order SDM-L98ZS%0A%0A• 1 × Olive Linen Suit (size XL) $10%0A%0ATotal: $10 (cash on delivery)%0A%0A👤 Fadi Khoury%0A📞 +96171117619%0A📍 North Lebanon — saint john anfeh%0A%0AMessage the customer: https://wa.m', '2026-10-29 13:01:35'),
(2, 'SDM-Y5FP7', 1, 'Message to: +96170960539Text to send: 🛍️ New order SDM-Y5FP7%0A%0A• 1 × Black Utility Overshirt (size L) $95%0A%0ATotal: $95 (cash on delivery)%0A%0A👤 Fadi Khoury%0A📞 +96171117619%0A📍 North Lebanon — saint john anfeh%0A📝 Hi ana fadi%0A%0AMessage the ', '2026-10-29 13:22:05'),
(3, 'SDM-K9AVR', 1, 'Message to: +96170960539Text to send: 🛍️ New order SDM-K9AVR%0A%0A• 1 × Olive Linen Suit (size L) $10%0A%0ATotal: $10 (cash on delivery)%0A%0A👤 Fadi Khoury%0A📞 +96171117619%0A📍 North Lebanon — saint john anfeh%0A%0AMessage the customer: https://wa.me', '2026-10-29 13:29:49'),
(4, 'SDM-4HZ3F', 1, 'Message to: +96170960539Text to send: 🛍️ New order SDM-4HZ3F%0A%0A• 1 × Olive Linen Suit (size M) $10%0A%0ATotal: $10 (cash on delivery)%0A%0A👤 Fadi Khoury%0A📞 +96171117619%0A📍 North Lebanon — saint john anfeh%0A%0AMessage the customer: https://wa.me', '2026-10-29 15:21:24'),
(5, 'SDM-CFJNE', 1, 'Message to: +96170960539Text to send: 🛍️ New order SDM-CFJNE%0A%0A• 1 × Olive Linen Suit (size M) $10%0A%0ATotal: $10 (cash on delivery)%0A%0A👤 Fadi Khoury%0A📞 +96171117619%0A📍 North Lebanon — saint john anfeh%0A%0AMessage the customer: https://wa.me', '2026-10-29 16:57:35'),
(6, 'SDM-CFJNE', 1, '(resend) Message to: +96170960539Text to send: 🛍️ New order SDM-CFJNE%0A%0A• 1 × Olive Linen Suit (size M) $10%0A%0ATotal: $10 (cash on delivery)%0A%0A👤 Fadi Khoury%0A📞 +96171117619%0A📍 North Lebanon — saint john anfeh%0A%0AMessage the customer: https://wa.me', '2026-10-29 16:58:01'),
(7, 'SDM-CFJNE', 0, '(resend) WhatsApp service said: Oops! Too many requests... You have called to the API to often. Please review your script/code/app. (check the phone number and API key in db.php)', '2026-10-29 16:58:05'),
(8, 'SDM-LSXN2', 1, 'Message to: +96170960539Text to send: 🛍️ New order SDM-LSXN2%0A%0A• 1 × Suede Espadrille Boat Shoes (size 43) $45%0A%0ATotal: $45 (cash on delivery)%0A%0A👤 Fadi Khoury%0A📞 +96171117619%0A📍 North Lebanon — saint john anfeh%0A%0AMessage the customer: h', '2026-10-29 16:58:38'),
(9, 'TEST', 1, 'Message to: +96170960539Text to send: ✅ Storia di Moda: WhatsApp alerts are working. Youll get a message like this for every new website order.Message queued. You will receive it in a few seconds.', '2026-10-29 17:00:05'),
(10, 'SDM-T9CRJ', 1, 'Message to: +96171117619Text to send: 🛍️ New order SDM-T9CRJ%0A%0A• 1 × Olive Linen Suit (size XL) $10%0A%0ATotal: $10 (cash on delivery)%0A%0A👤 Fadi Khoury%0A📞 +96171117619%0A📍 North Lebanon — saint john anfeh%0A%0AMessage the customer: https://wa.m', '2026-10-29 17:05:26'),
(11, 'SDM-6J7ZD', 1, 'Message to: +96171117619Text to send: 🛍️ New order SDM-6J7ZD%0A%0A• 1 × Olive Linen Suit (size XL) $10%0A%0ATotal: $10 (cash on delivery)%0A%0A👤 Fadi Khoury%0A📞 +96171117619%0A📍 North Lebanon — saint john anfeh%0A%0AMessage the customer: https://wa.m', '2026-10-29 17:05:53'),
(12, 'SDM-6J7ZD', 1, '(resend) Message to: +96171117619Text to send: 🛍️ New order SDM-6J7ZD%0A%0A• 1 × Olive Linen Suit (size XL) $10%0A%0ATotal: $10 (cash on delivery)%0A%0A👤 Fadi Khoury%0A📞 +96171117619%0A📍 North Lebanon — saint john anfeh%0A%0AMessage the customer: https://wa.m', '2026-10-29 17:06:15'),
(13, 'SDM-YJA6T', 1, 'Message to: +96171117619Text to send: 🛍️ New order SDM-YJA6T%0A%0A• 1 × Black Utility Overshirt (size L) $95%0A%0ATotal: $95 (cash on delivery)%0A%0A👤 Fadi Khoury%0A📞 +96171117619%0A📍 North Lebanon — saint john anfeh%0A%0AMessage the customer: https:', '2026-10-31 12:21:16'),
(14, 'SDM-BC3F5', 1, 'Message to: +96171117619Text to send: 🛍️ New order SDM-BC3F5%0A%0A• 1 × Olive Linen Suit (size L) $10%0A%0ATotal: $10 (cash on delivery)%0A%0A👤 Fadi Khoury%0A📞 +96171117619%0A📍 North Lebanon — saint john anfeh%0A%0AMessage the customer: https://wa.me', '2026-11-01 14:25:34'),
(15, 'SDM-9E3XC', 1, 'Message to: +96171117619Text to send: 🛍️ New order SDM-9E3XC%0A%0A• 1 × Olive Linen Suit (size L) $10%0A%0ATotal: $10 (cash on delivery)%0A%0A👤 Fadi Khoury%0A📞 +96171117619%0A📍 North Lebanon — saint john anfeh%0A%0AMessage the customer: https://wa.me', '2026-11-01 14:27:00'),
(16, 'SDM-VRNHE', 1, 'Message to: +96171117619Text to send: 🛍️ New order SDM-VRNHE%0A%0A• 1 × Olive Linen Suit (size M) $10%0A%0ATotal: $10 (cash on delivery)%0A%0A👤 Fadi Khoury%0A📞 +96171117619%0A📍 North Lebanon — saint john anfeh%0A%0AMessage the customer: https://wa.me', '2026-11-01 15:22:31');
--
-- Database: `todolist`
--
CREATE DATABASE IF NOT EXISTS `todolist` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `todolist`;

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

DROP TABLE IF EXISTS `login`;
CREATE TABLE IF NOT EXISTS `login` (
  `userID` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`userID`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

DROP TABLE IF EXISTS `register`;
CREATE TABLE IF NOT EXISTS `register` (
  `userID` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`userID`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

DROP TABLE IF EXISTS `tasks`;
CREATE TABLE IF NOT EXISTS `tasks` (
  `taskID` int NOT NULL AUTO_INCREMENT,
  `TaskText` varchar(255) DEFAULT NULL,
  `is_completed` tinyint(1) DEFAULT '0',
  `creation_Time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `taskID` (`taskID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
--
-- Database: `us`
--
CREATE DATABASE IF NOT EXISTS `us` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `us`;

-- --------------------------------------------------------

--
-- Table structure for table `bucket_items`
--

DROP TABLE IF EXISTS `bucket_items`;
CREATE TABLE IF NOT EXISTS `bucket_items` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_done` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bucket_items`
--

INSERT INTO `bucket_items` (`id`, `title`, `is_done`, `sort_order`, `created_at`) VALUES
(1, 'Make our own little website', 0, 1, '2026-11-06 14:25:34'),
(2, 'Take a sunset road trip along the coast', 0, 2, '2026-11-06 14:25:34'),
(3, 'Stargaze away from city lights', 0, 3, '2026-11-06 14:25:34'),
(4, 'Cook a full dinner together from scratch', 0, 4, '2026-11-06 14:25:34'),
(5, 'sdsdsdsd', 0, 5, '2026-11-06 14:37:15');

-- --------------------------------------------------------

--
-- Table structure for table `date_ideas`
--

DROP TABLE IF EXISTS `date_ideas`;
CREATE TABLE IF NOT EXISTS `date_ideas` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `idea` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `date_ideas`
--

INSERT INTO `date_ideas` (`id`, `idea`, `sort_order`) VALUES
(68, '☕ Coffee & pastries at Doze', 1),
(69, '🍕 Late-night pizza & a movie marathon', 2),
(70, '🌅 Sunset walk along the Anfeh coast', 3),
(71, '🚗 Spontaneous night drive with our playlist', 4),
(72, '🍝 Cook a new recipe together', 5),
(73, '🎮 Gaming & arcade night', 6);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_options`
--

DROP TABLE IF EXISTS `quiz_options`;
CREATE TABLE IF NOT EXISTS `quiz_options` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `question_id` int UNSIGNED NOT NULL,
  `option_text` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `fk_option_question` (`question_id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quiz_options`
--

INSERT INTO `quiz_options` (`id`, `question_id`, `option_text`, `is_correct`, `sort_order`) VALUES
(41, 12, 'At the beach', 0, 1),
(42, 12, 'At Doze Coffee Shop', 0, 2),
(43, 12, 'Movie theater', 0, 3),
(44, 12, 'Rd/jessy juice', 1, 4);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_questions`
--

DROP TABLE IF EXISTS `quiz_questions`;
CREATE TABLE IF NOT EXISTS `quiz_questions` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quiz_questions`
--

INSERT INTO `quiz_questions` (`id`, `question`, `sort_order`) VALUES
(12, 'Where was our very first date?', 1);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `name_a` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'F',
  `name_b` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'J',
  `start_date` date NOT NULL,
  `passkey` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pass_hint` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `receiver_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `hero_title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `hero_sub` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `updated_by` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `name_a`, `name_b`, `start_date`, `passkey`, `pass_hint`, `receiver_phone`, `hero_title`, `hero_sub`, `updated_by`, `updated_at`) VALUES
(1, 'F', 'J', '2026-04-19', '190426', 'Hint: our day, as DDMMYY', '961XXXXXXXX', 'The story\nof *us*', 'A little corner of the internet, just for the two of us.', 'fadi', '2026-11-06 14:42:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hash_pass` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `hash_pass`, `created_at`, `phone`) VALUES
(1, 'fadi', '$2y$10$fldviqFUXSYH72/xhwQnB.Z99MjWztg7z3hpAj9nc8rdr7ZDu8lf.', '2026-11-06 14:25:33', '96171117619'),
(2, 'joy', '$2y$10$iDMVWC3MQx9lK7Olzv3opuVlp7u/nsOgg8dtY9psFLl8A9UhfDJFC', '2026-11-06 14:25:33', '96176948406');

-- --------------------------------------------------------

--
-- Table structure for table `vault_entries`
--

DROP TABLE IF EXISTS `vault_entries`;
CREATE TABLE IF NOT EXISTS `vault_entries` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` enum('note','reason') COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `author` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_type_date` (`type`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vault_entries`
--

INSERT INTO `vault_entries` (`id`, `type`, `content`, `author`, `created_at`) VALUES
(7, 'note', 'Dear joy,\nthis has been the best 202 days of my life 7ata law btet8alze 3alaye shway bas it is ok is a sign of love \nI love you my love', 'Fadi', '2026-11-07 12:30:34'),
(8, 'reason', 'Your smile', 'Fadi', '2026-11-07 12:32:06'),
(9, 'note', 'hello', 'Joy', '2026-11-08 13:39:57');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `quiz_options`
--
ALTER TABLE `quiz_options`
  ADD CONSTRAINT `fk_option_question` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
