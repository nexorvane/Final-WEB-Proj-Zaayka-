/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: zaayka_db
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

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

--
-- Current Database: `zaayka_db`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `zaayka_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `zaayka_db`;

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admins` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('super_admin','manager') NOT NULL DEFAULT 'manager',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES
(1,'admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Restaurant Admin','super_admin','2026-12-22 11:06:27','2026-12-15 18:56:16','2026-12-22 06:06:27'),
(2,'manager','$2y$12$R97Nux7XLSs2ARtoox3dpOfpj4Qkwxpk0YujtqWltHOzg6SZ1DgEu','Kitchen Manager','manager',NULL,'2026-12-22 06:28:53','2026-12-22 06:28:53');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blogs`
--

DROP TABLE IF EXISTS `blogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `blogs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `slug` varchar(160) NOT NULL,
  `excerpt` varchar(300) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `published_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_blogs_published_at` (`published_at`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blogs`
--

LOCK TABLES `blogs` WRITE;
/*!40000 ALTER TABLE `blogs` DISABLE KEYS */;
INSERT INTO `blogs` VALUES
(1,'The Secret Behind a Perfect Karahi','secret-perfect-karahi','Why fresh tomatoes, patience and the right heat make all the difference.','A great karahi is a lesson in patience. Our chefs start with fresh tomatoes and ginger, cook the masala slowly until the oil separates, and finish with fresh coriander and green chilies. Simple ingredients, cooked with care.','assets/images/food/chicken-karahi.jpg','2026-10-15 10:00:00','2026-12-15 18:56:17','2026-12-17 05:48:18'),
(2,'Hosting a Desi Dinner at Home','hosting-desi-dinner-at-home','Our tips for planning a memorable family dinner with traditional dishes.','Plan a balance of flavors: one rich curry, one grilled dish, a fragrant rice and something cool to finish. Start the cooking early, keep chutneys fresh, and serve everything hot.','assets/images/food/bbq-platter.jpg','2026-11-02 10:00:00','2026-12-15 18:56:17','2026-12-17 05:48:18'),
(3,'Best handi in town','best-handi-in-town','delicious juicy and mouth watering','nnklndlnlfdnnfdlaknladnla',NULL,'2026-12-18 19:25:00','2026-12-18 14:26:15','2026-12-18 14:26:15');
/*!40000 ALTER TABLE `blogs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branches`
--

DROP TABLE IF EXISTS `branches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `branches` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `city` varchar(80) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `opening_hours` varchar(120) NOT NULL,
  `map_url` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_branches_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branches`
--

LOCK TABLES `branches` WRITE;
/*!40000 ALTER TABLE `branches` DISABLE KEYS */;
INSERT INTO `branches` VALUES
(1,'Gulberg Branch (SAMPLE)','Lahore','Sample address: Main Boulevard, Gulberg III, Lahore','0300-0000001','12:00 PM - 11:00 PM','https://www.google.com/maps/search/?api=1&query=Gulberg+III+Lahore',1,'2026-12-15 18:56:17','2026-12-15 18:56:17'),
(2,'DHA Branch (SAMPLE)','Lahore','Sample address: Phase 6, DHA, Lahore','0300-0000002','12:00 PM - 11:30 PM','https://www.google.com/maps/search/?api=1&query=DHA+Phase+6+Lahore',1,'2026-12-15 18:56:17','2026-12-15 18:56:17'),
(3,'Model Town Branch (SAMPLE)','Lahore','Sample address: Model Town, Lahore','0300-0000003','1:00 PM - 10:30 PM','https://www.google.com/maps/search/?api=1&query=Model+Town+Lahore',1,'2026-12-15 18:56:17','2026-12-15 18:56:17');
/*!40000 ALTER TABLE `branches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES
('zaayka-desi-kitchen-cache-1c31ecdcf43a4c45335e125fdd661c66','i:1;',1797937646),
('zaayka-desi-kitchen-cache-1c31ecdcf43a4c45335e125fdd661c66:timer','i:1797937646;',1797937646),
('zaayka-desi-kitchen-cache-353bb5b494ad217eeb3c47e1231cc975','i:1;',1797937525),
('zaayka-desi-kitchen-cache-353bb5b494ad217eeb3c47e1231cc975:timer','i:1797937525;',1797937525),
('zaayka-desi-kitchen-cache-7680c3e301b86cac460ba114d8788826','i:1;',1797655620),
('zaayka-desi-kitchen-cache-7680c3e301b86cac460ba114d8788826:timer','i:1797655620;',1797655620),
('zaayka-desi-kitchen-cache-9525618194d107e87165e72e057f43cb','i:1;',1797937631),
('zaayka-desi-kitchen-cache-9525618194d107e87165e72e057f43cb:timer','i:1797937631;',1797937631),
('zaayka-desi-kitchen-cache-99e9d11c508d1591740931c25507c1ad','i:1;',1797655632),
('zaayka-desi-kitchen-cache-99e9d11c508d1591740931c25507c1ad:timer','i:1797655632;',1797655632),
('zaayka-desi-kitchen-cache-b7e20b58bfe9d5b7cad4fe062c3870db','i:1;',1797622590),
('zaayka-desi-kitchen-cache-b7e20b58bfe9d5b7cad4fe062c3870db:timer','i:1797622590;',1797622590),
('zaayka-desi-kitchen-cache-c8b9936dd93059849979ed0e64748594','i:1;',1797655607),
('zaayka-desi-kitchen-cache-c8b9936dd93059849979ed0e64748594:timer','i:1797655607;',1797655607),
('zaayka-desi-kitchen-cache-d37007ce9e9ef50b30a03ec0ba58fe42','i:1;',1797622568),
('zaayka-desi-kitchen-cache-d37007ce9e9ef50b30a03ec0ba58fe42:timer','i:1797622568;',1797622568),
('zaayka-desi-kitchen-cache-zaayka.settings','a:10:{s:7:\"address\";s:35:\"Main Boulevard, Gulberg III, Lahore\";s:12:\"announcement\";s:76:\"Free delivery on orders above PKR 3,000 • Fresh charcoal BBQ every evening\";s:15:\"delivery_charge\";s:3:\"150\";s:5:\"email\";s:14:\"info@zaayka.pk\";s:8:\"facebook\";s:21:\"https://facebook.com/\";s:17:\"free_delivery_min\";s:4:\"3000\";s:9:\"instagram\";s:22:\"https://instagram.com/\";s:13:\"opening_hours\";s:32:\"12:00 PM – 11:00 PM, every day\";s:5:\"phone\";s:12:\"0300-0000000\";s:8:\"whatsapp\";s:12:\"923000000000\";}',1797940991);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'BBQ','bbq',1,'2026-12-15 18:56:17','2026-12-15 18:56:17'),
(2,'Chicken','chicken',2,'2026-12-15 18:56:17','2026-12-15 18:56:17'),
(3,'Mutton','mutton',3,'2026-12-15 18:56:17','2026-12-15 18:56:17'),
(4,'Handi','handi',4,'2026-12-15 18:56:17','2026-12-15 18:56:17'),
(5,'Karahi','karahi',5,'2026-12-15 18:56:17','2026-12-15 18:56:17'),
(6,'Rice & Biryani','rice-biryani',6,'2026-12-15 18:56:17','2026-12-15 18:56:17'),
(7,'Appetizers','appetizers',7,'2026-12-15 18:56:17','2026-12-15 18:56:17'),
(8,'Drinks','drinks',8,'2026-12-15 18:56:17','2026-12-15 18:56:17'),
(9,'Desserts','desserts',9,'2026-12-15 18:56:17','2026-12-15 18:56:17');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `catering_inquiries`
--

DROP TABLE IF EXISTS `catering_inquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `catering_inquiries` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `event_type` varchar(60) NOT NULL,
  `event_date` date NOT NULL,
  `guests` int(10) unsigned NOT NULL,
  `event_location` varchar(255) NOT NULL,
  `requirements` varchar(1000) DEFAULT NULL,
  `status` enum('New','Contacted','Closed') NOT NULL DEFAULT 'New',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_catering_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `catering_inquiries`
--

LOCK TABLES `catering_inquiries` WRITE;
/*!40000 ALTER TABLE `catering_inquiries` DISABLE KEYS */;
/*!40000 ALTER TABLE `catering_inquiries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_messages_read` (`is_read`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
INSERT INTO `contact_messages` VALUES
(1,'Muhammad Mohsin Khan','70172860@student.uol.edu.pk','0003003003','nkjklk','jbhkjjbjnjln',1,'2026-12-17 00:48:48','2026-12-18 14:19:37');
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gallery`
--

DROP TABLE IF EXISTS `gallery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `gallery` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(40) NOT NULL,
  `title` varchar(120) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_gallery_category` (`category`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gallery`
--

LOCK TABLES `gallery` WRITE;
/*!40000 ALTER TABLE `gallery` DISABLE KEYS */;
INSERT INTO `gallery` VALUES
(1,'interior','Warm dining hall','assets/images/gallery/interior.jpg','2026-12-15 18:56:17','2026-12-17 05:46:11'),
(2,'food','Fresh karahi, served hot','assets/images/food/chicken-karahi.jpg','2026-12-15 18:56:17','2026-12-17 05:46:11'),
(3,'bbq','Charcoal grill station','assets/images/food/seekh-kabab.jpg','2026-12-15 18:56:17','2026-12-17 05:46:11'),
(4,'events','Family celebration evening','assets/images/gallery/tandoor.jpg','2026-12-15 18:56:17','2026-12-17 05:46:11'),
(5,'catering','Wedding buffet setup','assets/images/gallery/catering.jpg','2026-12-15 18:56:17','2026-12-17 05:46:11'),
(6,'food','Biryani and raita','assets/images/food/chicken-biryani.jpg','2026-12-15 18:56:17','2026-12-17 05:46:11'),
(7,'bbq','Smoky chicken tikka','assets/images/food/chicken-tikka.jpg','2026-12-17 05:46:11','2026-12-17 05:46:11'),
(8,'food','Slow-cooked chicken handi','assets/images/food/chicken-handi.jpg','2026-12-17 05:46:11','2026-12-17 05:46:11'),
(9,'bbq','BBQ platter for sharing','assets/images/food/bbq-platter.jpg','2026-12-17 05:46:11','2026-12-17 05:46:11'),
(10,'food','Warm gulab jamun','assets/images/food/gulab-jamun.jpg','2026-12-17 05:46:11','2026-12-17 05:46:11');
/*!40000 ALTER TABLE `gallery` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu_items`
--

DROP TABLE IF EXISTS `menu_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned NOT NULL,
  `name` varchar(120) NOT NULL,
  `description` varchar(500) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `spice_level` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `is_signature` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_menu_category` (`category_id`),
  KEY `idx_menu_signature` (`is_signature`),
  CONSTRAINT `fk_menu_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu_items`
--

LOCK TABLES `menu_items` WRITE;
/*!40000 ALTER TABLE `menu_items` DISABLE KEYS */;
INSERT INTO `menu_items` VALUES
(1,1,'Seekh Kabab','Minced beef skewers seasoned with fresh herbs and grilled over charcoal.',550.00,'assets/images/food/seekh-kabab.jpg',0,1,1,'2026-12-15 18:56:17','2026-12-18 23:29:21'),
(2,1,'Reshmi Kabab','Tender, creamy chicken kababs with a soft, silky texture.',600.00,'assets/images/food/reshmi-kabab.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-19 04:28:12'),
(3,1,'BBQ Platter (for 2)','Mixed kababs, tikka and naan for two. Our most-ordered sharing plate.',2400.00,'assets/images/food/bbq-platter.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-19 04:28:12'),
(4,2,'Chicken Tikka','Boneless chicken marinated in yogurt and spices, grilled to smoky perfection.',650.00,'assets/images/food/chicken-tikka.jpg',0,1,1,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(5,2,'Chicken Malai Boti','Mild, creamy chicken boti with cardamom and cheese.',700.00,'assets/images/food/chicken-malai-boti.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(6,3,'Mutton Chops','Juicy mutton chops marinated overnight with ginger and garlic.',950.00,'assets/images/food/mutton-chops.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(7,3,'Mutton Boti','Bite-sized mutton pieces roasted with whole spices.',1000.00,'assets/images/food/mutton-boti.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(8,4,'Chicken Handi','Classic chicken simmered in a rich tomato and ginger gravy.',1000.00,'assets/images/food/chicken-handi.jpg',0,1,1,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(9,4,'Mutton Handi','Slow-cooked mutton in a bold, aromatic handi masala.',1800.00,'assets/images/food/mutton-handi.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(10,5,'Chicken Karahi (Half)','Fresh tomatoes, green chilies and ginger cooked in a traditional karahi.',1100.00,'assets/images/food/chicken-karahi.jpg',0,1,1,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(11,5,'Mutton Karahi (Half)','Tender mutton karahi finished with fresh coriander and ginger.',1900.00,'assets/images/food/mutton-karahi.jpg',0,1,1,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(12,6,'Chicken Biryani','Fragrant basmati rice layered with spiced chicken and saffron.',450.00,'assets/images/food/chicken-biryani.jpg',0,1,1,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(13,6,'Mutton Biryani','Long-grain rice and tender mutton, dum-cooked with whole spices.',650.00,'assets/images/food/mutton-biryani.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(14,6,'Plain Pulao','Light, fragrant rice cooked with whole spices.',350.00,'assets/images/food/plain-pulao.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(15,7,'Chicken Samosa (2 pcs)','Crispy pastry filled with spiced minced chicken.',200.00,'assets/images/food/chicken-samosa.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(16,7,'Dahi Baray','Soft lentil dumplings soaked in yogurt with tangy chutney.',250.00,'assets/images/food/dahi-baray.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(17,8,'Sweet Lassi','Chilled yogurt drink with cardamom and a hint of rose.',200.00,'assets/images/food/sweet-lassi.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(18,8,'Mint Lemonade','Fresh lemon, mint and a touch of black salt.',220.00,'assets/images/food/mint-lemonade.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(19,9,'Gulab Jamun (2 pcs)','Soft milk dumplings in warm cardamom syrup.',180.00,'assets/images/food/gulab-jamun.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(20,9,'Zarda (Sweet Rice)','Saffron rice with dry fruits and sugar.',300.00,'assets/images/food/zarda.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-15 19:53:22'),
(21,9,'Kheer','Slow-simmered rice pudding with pistachios.',200.00,'assets/images/food/kheer.jpg',0,1,0,'2026-12-15 18:56:17','2026-12-15 19:53:22');
/*!40000 ALTER TABLE `menu_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_12_17_000001_ensure_zaayka_v3_columns',2),
(5,'2026_12_17_000002_add_performance_indexes',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `menu_item_id` int(10) unsigned DEFAULT NULL,
  `item_name` varchar(120) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int(10) unsigned NOT NULL,
  `line_total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_items_menu` (`menu_item_id`),
  KEY `idx_items_order` (`order_id`),
  CONSTRAINT `fk_items_menu` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES
(1,1,3,'BBQ Platter (for 2)',2400.00,1,2400.00),
(2,2,12,'Chicken Biryani',450.00,1,450.00),
(3,3,21,'Kheer',200.00,1,200.00),
(4,4,5,'Chicken Malai Boti',700.00,1,700.00),
(5,5,4,'Chicken Tikka',650.00,1,650.00),
(6,6,1,'Seekh Kabab',550.00,1,550.00),
(7,6,5,'Chicken Malai Boti',700.00,2,1400.00),
(8,7,3,'BBQ Platter (for 2)',2400.00,1,2400.00),
(9,7,5,'Chicken Malai Boti',700.00,1,700.00),
(10,8,4,'Chicken Tikka',650.00,1,650.00);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(30) NOT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address` varchar(255) NOT NULL,
  `location_note` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `order_notes` varchar(500) DEFAULT NULL,
  `payment_method` enum('cod','jazzcash','easypaisa') NOT NULL,
  `payment_status` varchar(60) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `delivery_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `status` enum('Pending','Confirmed','Preparing','Out for Delivery','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `idx_orders_status` (`status`),
  KEY `idx_orders_user` (`user_id`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
(1,'ZK-261217-8DBBBC',3,'Muhammad Mohsin Khan','0300000000','70172860@student.uol.edu.pk','aweaweaweawe','aweaweaweaweawewaweawe',NULL,NULL,'waeawe','jazzcash','Paid (simulated) via JazzCash',2400.00,150.00,2550.00,'Delivered','2026-12-17 00:30:17','2026-12-17 00:31:07'),
(2,'ZK-261217-03DDD4',3,'Muhammad Mohsin Khan','0300000000','70172860@student.uol.edu.pk','aweaweaweawe','aweaweaweaweawewaweawe',NULL,NULL,'waeawe','cod','Pay on delivery',450.00,150.00,600.00,'Preparing','2026-12-17 00:43:36','2026-12-18 14:19:25'),
(3,'ZK-261218-22A0C7',3,'Muhammad Mohsin Khan','0300000000','70172860@student.uol.edu.pk','aweaweaweaweqdqdqdq','aweaweaweaweawewaweawe',NULL,NULL,'dsdad','cod','Pay on delivery',200.00,150.00,350.00,'Preparing','2026-12-18 14:17:54','2026-12-18 14:19:17'),
(4,'ZK-261218-176FA1',3,'Tayyab','00011222333','70172860@student.uol.edu.pk','jdnlkmdlqndsm','skkx;k',NULL,NULL,'n nnlmml','easypaisa','Paid (simulated) via EasyPaisa',700.00,150.00,850.00,'Delivered','2026-12-18 14:31:38','2026-12-18 14:33:44'),
(5,'ZK-261218-9CF9A5',6,'Tayyab','00011222333','Tayyab@gmail.com','emrkkjapokdak','m;llda',NULL,NULL,',a[klf[pl[a','jazzcash','Paid (simulated) via JazzCash',650.00,150.00,800.00,'Out for Delivery','2026-12-18 14:39:57','2026-12-18 14:40:17'),
(6,'ZK-261219-195407',3,'Muhammad Mohsin Khan','0300000000','70172860@student.uol.edu.pk','jdnlkmdlqndsm','skkx;k',NULL,NULL,NULL,'cod','Pay on delivery',1950.00,150.00,2100.00,'Delivered','2026-12-18 23:29:54','2026-12-18 23:30:40'),
(7,'ZK-261219-75D52B',3,'Muhammad Mohsin Khan','0300000000','70172860@student.uol.edu.pk','jdnlkmdlqndsm','skkx;k',NULL,NULL,NULL,'cod','Pay on delivery',3100.00,0.00,3100.00,'Pending','2026-12-18 23:31:51','2026-12-18 23:31:51'),
(8,'ZK-261219-317C71',3,'Muhammad Mohsin Khan','0300000000','70172860@student.uol.edu.pk','jdnlkmdlqndsm','skkx;k',NULL,NULL,NULL,'cod','Pay on delivery',650.00,150.00,800.00,'Cancelled','2026-12-18 23:46:12','2026-12-18 23:46:36');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `guests` int(10) unsigned NOT NULL,
  `reservation_date` date NOT NULL,
  `reservation_time` time NOT NULL,
  `special_requests` varchar(500) DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_res_status` (`status`),
  KEY `idx_res_date` (`reservation_date`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` VALUES
(2,'Muhammad Mohsin Khan','70172860@student.uol.edu.pk','0003003003',2,'2026-12-23','12:06:00','jfjnajfajofjlanfan','Approved','2026-12-15 16:40:19','2026-12-18 14:19:06'),
(3,'Ali','Ali@gmail.com','03000444',10,'2026-12-23','15:52:00','sknmv,sdm;ms','Approved','2026-12-17 00:54:25','2026-12-18 14:18:56'),
(4,'Tayyab','Tayyab@gmail.com','00011222333',5,'2026-12-20','15:30:00','bjnj','Pending','2026-12-18 14:36:34','2026-12-18 14:36:34');
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(100) NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `review_text` varchar(500) NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_reviews_approved` (`is_approved`),
  CONSTRAINT `chk_rating` CHECK (`rating` between 1 and 5)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES
(1,'Ayesha K.',5,'The chicken karahi tastes exactly like home. Warm, fresh and generously portioned.',1,'2026-12-15 18:56:17','2026-12-15 18:56:17'),
(2,'Usman R.',5,'Ordered the BBQ platter for a family dinner. Everyone asked for seconds.',1,'2026-12-15 18:56:17','2026-12-15 18:56:17'),
(3,'Sara M.',4,'Lovely ambience and friendly staff. The reshmi kabab was excellent.',1,'2026-12-15 18:56:17','2026-12-15 18:56:17');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES
('0ZhqpNtoI1XWTHQmQha1zZOVBH8EjJlJydym9WZZ',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456','eyJfdG9rZW4iOiJKNTlZa0JtMkpxV1BIekppUzhmQkJ6UFZDbWpDZXVBVUxycHpMSW1LIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797654504),
('2S3wMavOBcvbC6k6pcjzBYo8TwJFNgMQts0T7Hcw',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJWSDVTaFhxWGE2NUgwdG41NGZKWDVlYzR2UWd4WmdRRWQwWThzRGd2IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC90cmFjay1vcmRlcj9vcmRlcj1aSy0yNjEyMTctMDNEREQ0Iiwicm91dGUiOiJ0cmFjay1vcmRlciJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInVzZXJfaWQiOjMsInVzZXJfbmFtZSI6Ik11aGFtbWFkIE1vaHNpbiBLaGFuIiwiYWRtaW5faWQiOjEsImFkbWluX25hbWUiOiJSZXN0YXVyYW50IEFkbWluIiwiYWRtaW5fcm9sZSI6InN1cGVyX2FkbWluIn0=',1797654741),
('30KvlmqFpUBzmdeepLnDX9JqrIW7kY83fnMTCBH5',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJla2lxVDBFWDdqZnQ1dzFEY2hadTZScVF3M3BTRzl6TklFZmM1NnBtIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvcmVzZXJ2YXRpb25zIiwicm91dGUiOiJhZG1pbi5yZXNlcnZhdGlvbnMifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJ1c2VyX2lkIjozLCJ1c2VyX25hbWUiOiJNdWhhbW1hZCBNb2hzaW4gS2hhbiIsImFkbWluX2lkIjoxLCJhZG1pbl9uYW1lIjoiUmVzdGF1cmFudCBBZG1pbiIsImFkbWluX3JvbGUiOiJzdXBlcl9hZG1pbiJ9',1797655691),
('a690eAmCNhGhCol57eC9yjlgVuKhD2wvrd9ZGkf2',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiI1d1Njb0M3ZnYyWVppNWg3SGgxWHJYelZERFloa1NhOGlBT3NTZHVVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797937571),
('ArsDAIgsfjIWHCvIohnQPIXl00pubtl6cTPwd1Ly',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456','eyJfdG9rZW4iOiJpemF3RFhKdVE4N1JWUjY5ZnVSUXpoRnM5MnVIVXFZQkZpNWVTb2Z6IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9tZW51Iiwicm91dGUiOiJtZW51In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797654461),
('bEihTg1edoROLvDtr7YoxmuHfRDS8QDTMnk1hR9E',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJVMEVCY1ZFaUhDNDBqSnJraTlLNDYzZFB3WHdFZXQwQ0FXRmtmNE1LIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9wcm9maWxlIiwicm91dGUiOiJwcm9maWxlIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwidXNlcl9pZCI6OCwidXNlcl9uYW1lIjoiQWxpIFJpYXoifQ==',1797937490),
('BwSpUCychd92AKaco6OgrHJSd9zWpt3nM3mjyraQ',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiI3T282eW10VlZSY2JNTzhGeTlBUFBFZWJSeDQwazdPdFRLVmtSVlRpIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZWdpc3RlciIsInJvdXRlIjoicmVnaXN0ZXIifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJhZnRlcl9sb2dpbiI6InByb2ZpbGUifQ==',1797937421),
('hGtpO3YMA3sHZqED7NczQ0chJhDriYsxvXa0k9Eg',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJQZU93UGJSUVVQeEJmY1FPNFQxMzdvejBybWE4ZVV3cEYyaTFrUHN5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvZGFzaGJvYXJkIiwicm91dGUiOiJhZG1pbi5kYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJhZG1pbl9pZCI6MSwiYWRtaW5fbmFtZSI6IlJlc3RhdXJhbnQgQWRtaW4iLCJhZG1pbl9yb2xlIjoic3VwZXJfYWRtaW4ifQ==',1797937638),
('i3X2wMOYG4dufSa8TVRDWKrX4yYsV0Wimys9cgT5',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJHOXR3NjFXakcxVXJ4OWhKblkzT3c3dGVRcENDazdrOHUzaEE4YVJLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC90cmFjay1vcmRlcj9vcmRlcj1aSy0yNjEyMTktMzE3QzcxIiwicm91dGUiOiJ0cmFjay1vcmRlciJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInVzZXJfaWQiOjMsInVzZXJfbmFtZSI6Ik11aGFtbWFkIE1vaHNpbiBLaGFuIn0=',1797655572),
('KaTVjGSs0K8TWflDThAqE2k53xB03a5jKxZI2FwZ',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiIyRW1tSERwN3dmTGM5UlZHWkpweXNjQ3BjUEFlcjQ0NVpjOXhKMVRsIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9wcm9maWxlIiwicm91dGUiOiJwcm9maWxlIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwidXNlcl9pZCI6MywidXNlcl9uYW1lIjoiTXVoYW1tYWQgTW9oc2luIEtoYW4ifQ==',1797655272),
('kQOC43AP7u6FmHZsQdRt81IQhs5I1ru1U47c5CMH',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJieUdxUkdrRVR4ZmVuZE9zSUVmOGY2ZTRPV29vWXNRUzlyNVAxNDRDIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797654206),
('mNbb2N2ZgAKPkbQuHR76vT6ECzNhnsocFh4wjIFG',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ5OEJLd2ZlVVVyTm5VZ3dWRjFpbVRLdjVNOEIzYUNNckFTekE2OElQIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6ImFkbWluLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwidXNlcl9pZCI6MywidXNlcl9uYW1lIjoiTXVoYW1tYWQgTW9oc2luIEtoYW4ifQ==',1797654614),
('mwcUY2b7LecgcDlER76iADFOUZg80goT5AAk74YM',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456','eyJfdG9rZW4iOiJ3V1dIODh4VEt4ZXo5Rm81d0dJWTM1MG82QjdrVFJNNGxXOXgzeXBTIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797654460),
('ohChxes42DRGRO13OvbEAktZAPHyQf0LMkXSERAY',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456','eyJfdG9rZW4iOiJnSEhlR0R0SjNOdVI3OENvaHpGUlFFaVJUdmlkVzd1Tk14OXphcUdIIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797654504),
('pVobE6ml9xtBicSOrVDrfJjFniKYVMCIrGa8f04b',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJhTGh5NTAxSzAwMk5Rb0hhMHI0SDZTeXZvcW14MUJFVHhvcThVdzJzIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1797655539),
('v6XRzYxBaMTPPlFYO4W7fQ4TQDS4JVCtkpPy9Nwa',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.19041.6456','eyJfdG9rZW4iOiIxVGs4bThKMUwzSnY1Z2lrV1E5ZTVHWEZMWnNMWmFkMmpLaFlIZkNTIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9tZW51Iiwicm91dGUiOiJtZW51In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1797654504);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `setting_key` varchar(60) NOT NULL,
  `setting_value` varchar(500) NOT NULL DEFAULT '',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
('address','Main Boulevard, Gulberg III, Lahore','2026-12-17 05:15:07'),
('announcement','Free delivery on orders above PKR 3,000 • Fresh charcoal BBQ every evening','2026-12-17 05:15:07'),
('delivery_charge','150','2026-12-17 05:15:07'),
('email','info@zaayka.pk','2026-12-17 05:15:07'),
('facebook','https://facebook.com/','2026-12-17 05:15:07'),
('free_delivery_min','3000','2026-12-17 05:15:07'),
('instagram','https://instagram.com/','2026-12-17 05:15:07'),
('opening_hours','12:00 PM – 11:00 PM, every day','2026-12-17 05:15:07'),
('phone','0300-0000000','2026-12-17 05:15:07'),
('whatsapp','923000000000','2026-12-17 05:15:07');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `location_note` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(3,'Muhammad Mohsin Khan','70172860@student.uol.edu.pk','0300000000','$2y$12$vzx8kdazgRFBoZvTGgwSbOWttzs8u6D52ID8.s51i35zp/6.Mj2yy','jdnlkmdlqndsm','skkx;k',NULL,NULL,'2026-12-17 00:29:49','2026-12-18 23:46:12'),
(6,'Tayyab','Tayyab@gmail.com','00011222333','$2y$12$sH7FE89WkgCUsdDoFi37GOFYVPaAkLyZBk77o5x1umRHVTHPdbO1m','emrkkjapokdak','m;llda',NULL,NULL,'2026-12-18 14:35:31','2026-12-18 14:39:57'),
(8,'Ali Riaz','Ali.riaz@gmail.com','03000444','$2y$12$JEDZrffQCWQZHqgp2UU2JOjmrVpQilmat8C0IAN8cOLo9G56F7hE2',NULL,NULL,NULL,NULL,'2026-12-22 06:04:25','2026-12-22 06:04:25'),
(9,'Test Customer','customer@zaayka.pk','0300-1112233','$2y$12$XhQ/l76iAs/GFkYvvZrZru1NmVmWF.gKz/MYuWbGU/2CUEWWW5Hxi','House 12, Block C, Gulberg III, Lahore','Near Liberty Market',NULL,NULL,'2026-12-22 06:28:53','2026-12-22 06:28:53');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'zaayka_db'
--

--
-- Dumping routines for database 'zaayka_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-22 16:29:24
