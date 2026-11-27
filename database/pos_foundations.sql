-- POS System (IT0049 Midterm) - full database export
-- Import into an EMPTY database (for example pos_foundations) with phpMyAdmin or:
--   mysql -u root pos_foundations < database/pos_foundations.sql
-- WARNING: this replaces the customers, users, products and sales tables.
-- All sample staff accounts use the password: password


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,'Carlo Mendoza','carlo@example.com','09201234567','2026-09-05 10:00:00'),(2,'Sofia Garcia','sofia@example.com','09211234567','2026-09-06 10:00:00'),(3,'Paolo Ramos','paolo@example.com','09221234567','2026-09-07 10:00:00'),(4,'Bea Villanueva','bea@example.com','09231234567','2026-09-08 10:00:00'),(5,'Miguel Torres','miguel@example.com',NULL,'2026-09-09 10:00:00');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026-09-01-000001','App\\Database\\Migrations\\CreateCustomersTable','default','App',1795759993,1),(2,'2026-09-01-000002','App\\Database\\Migrations\\CreateUsersTable','default','App',1795759993,1),(3,'2026-10-03-000001','App\\Database\\Migrations\\AddAvatarToUsers','default','App',1795759993,1),(4,'2026-10-09-000001','App\\Database\\Migrations\\AddPasswordToUsers','default','App',1795759993,1),(5,'2026-11-27-000001','App\\Database\\Migrations\\CreateProductsTable','default','App',1795759993,1),(6,'2026-11-27-000002','App\\Database\\Migrations\\CreateSalesTable','default','App',1795759993,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `archived_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Bottled Water 500ml',20.00,120,NULL,'2026-11-27 14:13:14',NULL),(2,'Instant Noodles',18.50,80,NULL,'2026-11-27 14:13:14',NULL),(3,'Canned Sardines',25.00,45,NULL,'2026-11-27 14:13:14',NULL),(4,'Coffee 3-in-1 (10s)',95.00,30,NULL,'2026-11-27 14:13:14',NULL),(5,'Rice 5kg',285.00,12,NULL,'2026-11-27 14:13:14',NULL),(6,'Cooking Oil 1L',110.00,4,NULL,'2026-11-27 14:13:14',NULL),(7,'Laundry Soap Bar',28.00,3,NULL,'2026-11-27 14:13:14',NULL);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `sold_by` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_product_id_foreign` (`product_id`),
  KEY `sales_customer_id_foreign` (`customer_id`),
  KEY `sales_sold_by_foreign` (`sold_by`),
  CONSTRAINT `sales_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `sales_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `sales_sold_by_foreign` FOREIGN KEY (`sold_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
INSERT INTO `sales` VALUES (1,1,1,2,6,120.00,'2026-11-20 09:15:00'),(2,4,2,2,2,190.00,'2026-11-21 13:40:00'),(3,2,NULL,3,5,92.50,'2026-11-23 17:05:00'),(4,5,1,1,1,285.00,'2026-11-25 10:30:00');
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','System Administrator','$2y$10$J25eVFmtixal7zvotUEkQekbbL9ThHmICf8aMKCDFFc/OnDGJgIzq',NULL,'2026-09-01 09:00:00'),(2,'maria','Maria Santos','$2y$10$J25eVFmtixal7zvotUEkQekbbL9ThHmICf8aMKCDFFc/OnDGJgIzq',NULL,'2026-09-02 09:00:00'),(3,'juan','Juan Dela Cruz','$2y$10$J25eVFmtixal7zvotUEkQekbbL9ThHmICf8aMKCDFFc/OnDGJgIzq',NULL,'2026-09-03 09:00:00'),(4,'angela','Angela Reyes','$2y$10$J25eVFmtixal7zvotUEkQekbbL9ThHmICf8aMKCDFFc/OnDGJgIzq',NULL,'2026-09-04 09:00:00');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

