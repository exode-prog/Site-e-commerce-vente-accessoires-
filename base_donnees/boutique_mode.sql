-- MySQL dump 10.13  Distrib 8.0.43, for Linux (x86_64)
--
-- Host: localhost    Database: boutique_mode
-- ------------------------------------------------------
-- Server version	8.0.43-0ubuntu0.22.04.2

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brands` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (1,'Nike','nike','nike-logo.png',1),(2,'Adidas','adidas','adidas-logo.jpg',1),(3,'Puma','puma','puma-logo.png',1),(4,'New Balance','new-balance','newbalance-logo.jpg',1),(5,'Converse','converse','converse-logo.png',1),(6,'Vans','vans','vans-logo.png',1),(7,'Timberland','timberland','timberland-logo.png',1),(8,'Lacoste','lacoste','lacoste-logo.jpg',1);
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `parent_id` int DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `display_order` int DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Chaussures','chaussures',NULL,'chaussures.jpg',1,1,'2025-10-25 12:28:53'),(2,'Vêtements','vetements',NULL,'vetements.jpg',2,1,'2025-10-25 12:28:53'),(3,'Accessoires','accessoires',NULL,'accessoires.jpg',3,1,'2025-10-25 12:28:53'),(4,'Baskets','baskets',1,'baskets.jpg',1,1,'2025-10-25 12:28:53'),(5,'Sandales','sandales',1,'sandales.jpg',2,1,'2025-10-25 12:28:53'),(6,'Chaussures de ville','chaussures-ville',1,'chaussures-ville.jpg',3,1,'2025-10-25 12:28:53'),(7,'Sport','chaussures-sport',1,'sport.jpg',4,1,'2025-10-25 12:28:53'),(8,'T-shirts','t-shirts',2,'tshirts.jpg',1,1,'2025-10-25 12:28:53'),(9,'Chemises','chemises',2,'chemises.jpg',2,1,'2025-10-25 12:28:53'),(10,'Pantalons','pantalons',2,'pantalons.jpg',3,1,'2025-10-25 12:28:53'),(11,'Shorts','shorts',2,'shorts.jpg',4,1,'2025-10-25 12:28:53'),(12,'Sacs','sacs',3,'sacs.jpg',1,1,'2025-10-25 12:28:53'),(13,'Chapeaux','chapeaux',3,'chapeaux.jpg',2,1,'2025-10-25 12:28:53'),(14,'Ceintures','ceintures',3,'ceintures.jpg',3,1,'2025-10-25 12:28:53'),(15,'Chaussettes','chaussettes',3,'chaussettes.jpg',4,1,'2025-10-25 12:28:53');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `variant_id` int DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `variant_info` varchar(255) DEFAULT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  KEY `variant_id` (`variant_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `order_items_ibfk_3` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_number` varchar(50) NOT NULL,
  `user_id` int DEFAULT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `shipping_address` text NOT NULL,
  `billing_address` text NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `shipping_cost` decimal(10,2) NOT NULL,
  `tax_amount` decimal(10,2) DEFAULT '0.00',
  `discount_amount` decimal(10,2) DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` enum('card','paypal','on_delivery') NOT NULL,
  `payment_status` enum('pending','paid','failed','refunded') DEFAULT 'pending',
  `order_status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `shipping_method` varchar(100) DEFAULT NULL,
  `tracking_number` varchar(100) DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_images` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `variant_id` int DEFAULT NULL,
  `image_url` varchar(255) NOT NULL,
  `is_primary` tinyint(1) DEFAULT '0',
  `display_order` int DEFAULT '0',
  `alt_text` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `variant_id` (`variant_id`),
  CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_images_ibfk_2` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES (21,1,NULL,'nike-air-max-270-noir-1.jpg',1,1,'Nike Air Max 270 - Vue avant','2025-10-26 00:22:12'),(22,2,NULL,'adidas-ultraboost-21-1.jpg',1,1,'Adidas Ultraboost 21 - Vue avant','2025-10-26 00:22:12'),(23,3,NULL,'puma-rs-x-toys-1.jpg',1,1,'Puma RS-X Toys - Vue avant','2025-10-26 00:22:12'),(24,4,NULL,'new-balance-574-1.jpg',1,1,'New Balance 574 - Vue avant','2025-10-26 00:22:12'),(25,5,NULL,'birkenstock-arizona-1.jpg',1,1,'Birkenstock Arizona - Vue dessus','2025-10-26 00:22:12'),(26,6,NULL,'timberland-cuir-1.jpg',1,1,'Timberland Cuir - Vue avant','2025-10-26 00:22:12');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_variants` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `size` varchar(20) NOT NULL,
  `color` varchar(50) NOT NULL,
  `color_hex` varchar(7) DEFAULT NULL,
  `stock_quantity` int DEFAULT '0',
  `price_adjustment` decimal(10,2) DEFAULT '0.00',
  `sku` varchar(100) DEFAULT NULL,
  `barcode` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `product_variants_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variants`
--

LOCK TABLES `product_variants` WRITE;
/*!40000 ALTER TABLE `product_variants` DISABLE KEYS */;
INSERT INTO `product_variants` VALUES (1,1,'39','Noir','#000000',15,0.00,'NIKE-AM270-001-39-BLK','1234567890123',1),(2,1,'40','Noir','#000000',12,0.00,'NIKE-AM270-001-40-BLK','1234567890124',1),(3,1,'41','Noir','#000000',8,0.00,'NIKE-AM270-001-41-BLK','1234567890125',1),(4,1,'42','Noir','#000000',10,0.00,'NIKE-AM270-001-42-BLK','1234567890126',1),(5,1,'43','Noir','#000000',5,0.00,'NIKE-AM270-001-43-BLK','1234567890127',1),(6,1,'39','Blanc','#FFFFFF',20,0.00,'NIKE-AM270-001-39-WHT','1234567890128',1),(7,1,'40','Blanc','#FFFFFF',18,0.00,'NIKE-AM270-001-40-WHT','1234567890129',1),(8,2,'40','Noir','#000000',10,0.00,'ADID-UB21-001-40-BLK','2234567890123',1),(9,2,'41','Noir','#000000',8,0.00,'ADID-UB21-001-41-BLK','2234567890124',1),(10,2,'42','Noir','#000000',6,0.00,'ADID-UB21-001-42-BLK','2234567890125',1),(11,3,'39','Multicolor','#FF6B6B',15,0.00,'PUMA-RSX-001-39-MULTI','3234567890123',1),(12,3,'40','Multicolor','#FF6B6B',12,0.00,'PUMA-RSX-001-40-MULTI','3234567890124',1),(13,3,'41','Bleu','#4A90E2',10,0.00,'PUMA-RSX-001-41-BLUE','3234567890125',1);
/*!40000 ALTER TABLE `product_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text,
  `short_description` text,
  `price` decimal(10,2) NOT NULL,
  `compare_price` decimal(10,2) DEFAULT NULL,
  `sku` varchar(100) NOT NULL,
  `category_id` int NOT NULL,
  `brand_id` int DEFAULT NULL,
  `status` enum('active','draft','out_of_stock') DEFAULT 'active',
  `featured` tinyint(1) DEFAULT '0',
  `new_arrival` tinyint(1) DEFAULT '0',
  `best_seller` tinyint(1) DEFAULT '0',
  `weight` decimal(8,2) DEFAULT '0.00',
  `views` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  UNIQUE KEY `sku` (`sku`),
  KEY `category_id` (`category_id`),
  KEY `brand_id` (`brand_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Nike Air Max 270','nike-air-max-270','Baskets Nike Air Max 270 avec amorti exceptionnel','Baskets confortables pour quotidien',5000.00,6500.00,'NIKE-AM270-001',4,1,'active',1,1,0,0.50,0,'2025-10-25 12:28:53','2025-10-25 23:47:20'),(2,'Adidas Ultraboost 21','adidas-ultraboost-21','Baskets de running Adidas Ultraboost 21','Technologie Boost pour plus de confort',5000.00,6500.00,'ADID-UB21-001',4,2,'active',1,1,0,0.60,0,'2025-10-25 12:28:53','2025-10-25 23:47:20'),(3,'Puma RS-X Toys','puma-rs-x-toys','Baskets lifestyle Puma RS-X Toys colorées','Style rétro et coloré',5000.00,6500.00,'PUMA-RSX-001',4,3,'active',0,1,0,0.50,0,'2025-10-25 12:28:53','2025-10-25 23:47:20'),(4,'New Balance 574','new-balance-574','Baskets iconiques New Balance 574','Classique intemporel',5000.00,6500.00,'NB-574-001',4,4,'active',0,0,1,0.50,0,'2025-10-25 12:28:53','2025-10-25 23:47:20'),(5,'Sandales Birkenstock Arizona','birkenstock-arizona','Sandales confort Birkenstock','Semelle anatomique en liège',5000.00,6500.00,'BIRK-ARIZ-001',5,NULL,'active',0,1,0,0.40,0,'2025-10-25 12:28:53','2025-10-25 23:47:20'),(6,'Chaussures cuir Timberland','timberland-cuir-noir','Chaussures en cuir véritable','Élégantes et durables',5000.00,6500.00,'TIMB-CUIR-001',6,7,'active',1,0,0,0.70,0,'2025-10-25 12:28:53','2025-10-25 23:47:20');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promotions`
--

DROP TABLE IF EXISTS `promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promotions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `discount_type` enum('percentage','fixed','bogo') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `min_amount` decimal(10,2) DEFAULT '0.00',
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `code` varchar(50) DEFAULT NULL,
  `usage_limit` int DEFAULT NULL,
  `used_count` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promotions`
--

LOCK TABLES `promotions` WRITE;
/*!40000 ALTER TABLE `promotions` DISABLE KEYS */;
INSERT INTO `promotions` VALUES (1,'Soldes Été','percentage',30.00,30000.00,'2024-06-01 00:00:00','2024-06-30 23:59:59',1,'ETE2024',1000,0,'2025-10-25 12:28:53'),(2,'Livraison Offerte','fixed',1000.00,30000.00,NULL,NULL,1,'LIVRAISON50',NULL,0,'2025-10-25 12:28:53'),(3,'Première Commande','percentage',15.00,30000.00,NULL,NULL,1,'BIENVENUE15',500,0,'2025-10-25 12:28:53');
/*!40000 ALTER TABLE `promotions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `user_email` varchar(255) DEFAULT NULL,
  `rating` int NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `comment` text,
  `is_approved` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_chk_1` CHECK (((`rating` >= 1) and (`rating` <= 5)))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,1,'Marie D.','marie@email.com',5,'Très confortable!','Je les porte tous les jours, excellent amorti.',1,'2025-10-25 12:28:53'),(2,1,'Pierre L.','pierre@email.com',4,'Belles baskets','Très jolies mais un peu serrées, prendre une taille au-dessus.',1,'2025-10-25 12:28:53'),(3,2,'Sophie M.','sophie@email.com',5,'Parfait pour le running','Incroyablement légères et confortables.',1,'2025-10-25 12:28:53');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-11-07 20:46:02
