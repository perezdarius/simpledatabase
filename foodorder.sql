/*
SQLyog Community v13.3.1 (64 bit)
MySQL - 10.4.32-MariaDB : Database - foodorder
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`foodorder` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `foodorder`;

/*Table structure for table `customers` */

DROP TABLE IF EXISTS `customers`;

CREATE TABLE `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `customers` */

insert  into `customers`(`id`,`first_name`,`last_name`,`email`,`phone`,`address`,`created_at`) values 
(3,'aldrin','frades','frades23@gmail.com','097685465345','irosin','2026-03-20 15:00:59'),
(4,'johnmartin','sayson','sayson@gmail.com','09786543564','gubat','2026-03-20 15:32:01'),
(5,'clark','anuran','anuran@gmail.com','091342555617','juban','2026-03-20 15:35:42'),
(6,'christian nhel','lacra','lacra11@gmail.com','09786575678','trese','2026-03-21 17:20:51'),
(7,'josh','oseo','ose212@gmail.com','09876567876','sabang','2026-03-21 19:40:16'),
(8,'darius','perez','dariusperez923@gmail.com','09876786666','managanaga','2026-03-21 21:28:45'),
(13,'noime','dioneda','noime@gmail.com','09768546534','irosin','2026-03-22 11:04:42');

/*Table structure for table `orders` */

DROP TABLE IF EXISTS `orders`;

CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(100) DEFAULT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `orders` */

insert  into `orders`(`id`,`customer_name`,`product_name`,`quantity`,`subtotal`,`status`,`created_at`) values 
(34,'Clark Anuran','Doowee Donut',18,216.00,'Pending','2026-03-22 12:58:38'),
(35,'Christian Nhel Lacra','Fudgee Bar',189,2079.00,'Pending','2026-03-22 12:58:53'),
(36,'Darius Perez','Goldilocks Cake',190,151810.00,'Paid','2026-03-22 12:59:12'),
(37,'Josh Oseo','Doowee Donut',15,180.00,'Paid','2026-03-22 12:59:34'),
(38,'Johnmartin Sayson','Goldilocks Cake',16,12784.00,'Paid','2026-03-22 12:59:55'),
(39,'Johnmartin Sayson','Doowee Donut',19,228.00,'Pending','2026-03-22 12:59:55'),
(40,'Aldrin Frades','Doowee Donut',1,12.00,'Pending','2026-03-22 13:00:46'),
(42,'Clark Anuran','Goldilocks Cake',1,799.00,'Paid','2026-03-23 10:32:38'),
(43,'Aldrin Frades','Fudgee Bar',190,2090.00,'Paid','2026-03-23 13:04:42');

/*Table structure for table `products` */

DROP TABLE IF EXISTS `products`;

CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `products` */

insert  into `products`(`id`,`product_name`,`description`,`category`,`price`,`quantity`,`created_at`) values 
(7,'Fudgee Bar','chocolate','Snacks',11.00,165,'2026-03-21 19:42:37'),
(8,'Goldilocks Cake','chocolate','Pastries',799.00,394,'2026-03-21 19:53:30'),
(9,'Dewberry','bleuberry','Snacks',13.00,900,'2026-03-23 13:06:28');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
