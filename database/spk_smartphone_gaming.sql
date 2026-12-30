-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: spk_smartphone_gaming
-- ------------------------------------------------------
-- Server version	8.0.30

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
-- Current Database: `spk_smartphone_gaming`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `spk_smartphone_gaming` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `spk_smartphone_gaming`;

--
-- Table structure for table `ahp_comparisons`
--

DROP TABLE IF EXISTS `ahp_comparisons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ahp_comparisons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `row_index` tinyint unsigned NOT NULL,
  `col_index` tinyint unsigned NOT NULL,
  `value` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ahp_comparisons_row_index_col_index_unique` (`row_index`,`col_index`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ahp_comparisons`
--

LOCK TABLES `ahp_comparisons` WRITE;
/*!40000 ALTER TABLE `ahp_comparisons` DISABLE KEYS */;
INSERT INTO `ahp_comparisons` VALUES (1,0,0,1,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(2,0,1,2,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(3,0,2,5,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(4,0,3,3,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(5,0,4,4,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(6,0,5,2,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(7,1,0,0.5,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(8,1,1,1,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(9,1,2,4,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(10,1,3,2,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(11,1,4,3,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(12,1,5,2,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(13,2,0,0.2,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(14,2,1,0.25,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(15,2,2,1,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(16,2,3,0.33333333333333,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(17,2,4,0.5,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(18,2,5,0.33333333333333,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(19,3,0,0.33333333333333,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(20,3,1,0.5,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(21,3,2,3,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(22,3,3,1,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(23,3,4,2,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(24,3,5,0.5,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(25,4,0,0.25,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(26,4,1,0.33333333333333,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(27,4,2,2,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(28,4,3,0.5,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(29,4,4,1,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(30,4,5,0.5,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(31,5,0,0.5,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(32,5,1,0.5,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(33,5,2,3,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(34,5,3,2,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(35,5,4,2,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(36,5,5,1,'2026-12-30 01:18:15','2026-12-30 01:18:15');
/*!40000 ALTER TABLE `ahp_comparisons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `app_settings`
--

DROP TABLE IF EXISTS `app_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_settings` (
  `key` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `app_settings`
--

LOCK TABLES `app_settings` WRITE;
/*!40000 ALTER TABLE `app_settings` DISABLE KEYS */;
INSERT INTO `app_settings` VALUES ('dataset_source','data demo','2026-12-30 01:18:15','2026-12-30 01:18:15');
/*!40000 ALTER TABLE `app_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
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
-- Table structure for table `criteria`
--

DROP TABLE IF EXISTS `criteria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `criteria` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('benefit','cost') COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#4f46e5',
  `sort_order` tinyint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `criteria_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `criteria`
--

LOCK TABLES `criteria` WRITE;
/*!40000 ALTER TABLE `criteria` DISABLE KEYS */;
INSERT INTO `criteria` VALUES (1,'C1','AnTuTu 10','poin','benefit','Skor komposit CPU, GPU, memori, dan UX; indikator utama performa gaming.','#4f46e5',1,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(2,'C2','RAM','GB','benefit','Menjaga game berat dan multitasking tetap stabil.','#0891b2',2,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(3,'C3','Storage','GB','benefit','Ruang instalasi game; pengaruhnya tidak langsung.','#64748b',3,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(4,'C4','Baterai','mAh','benefit','Menentukan lama sesi bermain.','#059669',4,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(5,'C5','Refresh Rate','Hz','benefit','Menentukan kehalusan gerak pada layar.','#db2777',5,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(6,'C6','Harga','Rp','cost','Keterjangkauan; makin murah makin baik.','#ea580c',6,'2026-12-30 01:18:15','2026-12-30 01:18:15');
/*!40000 ALTER TABLE `criteria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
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
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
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
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_01_01_000001_create_criteria_table',1),(5,'2026_01_01_000002_create_ahp_comparisons_table',1),(6,'2026_01_01_000003_create_smartphones_table',1),(7,'2026_01_01_000004_create_app_settings_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `smartphones`
--

DROP TABLE IF EXISTS `smartphones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `smartphones` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `antutu` bigint unsigned NOT NULL,
  `ram` double NOT NULL,
  `storage` double NOT NULL,
  `baterai` double NOT NULL,
  `refresh_rate` double NOT NULL,
  `harga` bigint unsigned NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=128 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `smartphones`
--

LOCK TABLES `smartphones` WRITE;
/*!40000 ALTER TABLE `smartphones` DISABLE KEYS */;
INSERT INTO `smartphones` VALUES (1,'A1','vivo iQOO 12 12/256',2086638,12,256,5000,144,10949000,1,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(2,'A2','vivo X100 Pro 12/256',2018475,12,256,5400,120,14014000,2,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(3,'A3','Xiaomi 14 Pro 12/256',2005141,12,256,4880,120,12809000,3,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(4,'A4','vivo X100 12/256',1992147,12,256,5000,120,11359000,4,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(5,'A5','OnePlus 12 12/256',1835775,12,256,5400,120,13091000,5,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(6,'A6','OnePlus Ace 2 Pro 12/256',1648063,12,256,5000,120,7488000,6,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(7,'A7','Xiaomi Mix Fold 3 12/256',1618635,12,256,4800,120,22662000,7,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(8,'A8','Samsung Galaxy S23+ 8/256',1539495,8,256,4700,120,23647000,8,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(9,'A9','Samsung Galaxy S23 Ultra 8/256',1530695,8,256,5000,120,22128000,9,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(10,'A10','Apple iPhone 15 Pro 8/128',1516275,8,128,3274,120,18422000,10,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(11,'A11','Apple iPhone 15 Pro Max 8/256',1500939,8,256,4441,120,22110000,11,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(12,'A12','Xiaomi 13T Pro 12/256',1498628,12,256,5000,144,8851000,12,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(13,'A13','Samsung Galaxy S23 8/128',1484787,8,128,3900,120,14752000,13,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(14,'A14','Xiaomi Redmi K60 Ultra 12/256',1477634,12,256,5000,144,6503000,14,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(15,'A15','OnePlus 11 8/128',1416461,8,128,5000,120,11986000,15,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(16,'A16','Sony Xperia 1 V 12/256',1379395,12,256,5000,120,16596000,16,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(17,'A17','Xiaomi Poco F5 Pro 8/256',1318746,8,256,5160,120,8079000,17,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(18,'A18','Honor Magic5 8/256',1303288,8,256,5100,120,17735000,18,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(19,'A19','Samsung Galaxy Z Flip5 8/256',1274638,8,256,3700,120,23585000,19,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(20,'A20','Huawei P60 Pro 8/256',1255640,8,256,4815,120,23647000,20,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(21,'A21','Huawei P60 8/128',1221155,8,128,4815,120,11824000,21,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(22,'A22','Samsung Galaxy S23 FE 8/128',1138152,8,128,4500,120,11064000,22,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(23,'A23','Xiaomi Poco F5 8/256',1130017,8,256,5000,120,6897000,23,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(24,'A24','Xiaomi Redmi Note 12 Turbo 8/256',1127291,8,256,5000,120,5321000,24,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(25,'A25','Google Pixel 8 Pro 12/128',1051398,12,128,5050,120,18422000,25,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(26,'A26','Google Pixel 8 8/128',944860,8,128,4575,120,12890000,26,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(27,'A27','Xiaomi 13T 8/256',905365,8,256,5000,144,8851000,27,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(28,'A28','Google Pixel 7a 8/128',789982,8,128,4385,90,9202000,28,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(29,'A29','Xiaomi Redmi Note 13 Pro+ 8/256',772842,8,256,5000,120,6030000,29,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(30,'A30','Infinix GT 10 Pro 8/256',755575,8,256,5000,120,5124000,30,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(31,'A31','vivo V27 8/128',727784,8,128,4600,120,7488000,31,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(32,'A32','Motorola Edge 40 8/128',718719,8,128,4400,144,7191000,32,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(33,'A33','Honor 90 8/256',676182,8,256,5000,120,6008000,33,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(34,'A34','Xiaomi Poco X5 Pro 6/128',606594,6,128,5000,120,5912000,34,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(35,'A35','Xiaomi Redmi Note 13 Pro 5G 8/128',590741,8,128,5100,120,6306000,35,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(36,'A36','Samsung Galaxy A54 5G 6/128',590616,6,128,5000,120,7882000,36,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(37,'A37','Huawei nova 11 8/128',580697,8,128,4500,120,7376000,37,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(38,'A38','Samsung Galaxy A34 5G 6/128',556613,6,128,5000,120,7666000,38,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(39,'A39','Samsung Galaxy A25 4/128',456574,4,128,5000,120,3860000,39,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(40,'A40','Samsung Galaxy M34 5G 6/128',451934,6,128,6000,120,3744000,40,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(41,'A41','Xiaomi Redmi Note 13R Pro 12/256',435741,12,256,5000,120,5124000,41,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(42,'A42','Xiaomi Poco X5 6/128',431724,6,128,5000,120,5124000,42,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(43,'A43','Samsung Galaxy A14 5G 4/64',425551,4,64,5000,90,2379000,43,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(44,'A44','Infinix Zero 30 4G 8/256',418298,8,256,5000,120,3547000,44,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(45,'A45','Xiaomi Redmi Note 12S 6/64',396386,6,64,5000,90,4057000,45,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(46,'A46','Samsung Galaxy A15 4G 4/128',393103,4,128,5000,90,3547000,46,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(47,'A47','Xiaomi Redmi Note 12 4G 4/64',350392,4,64,5000,120,4926000,47,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(48,'A48','Xiaomi Redmi 12 4G 2/128',277914,2,128,5000,90,2365000,48,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(49,'A49','Realme C55 4/64',274036,4,64,5000,90,3941000,49,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(50,'A50','Tecno Spark 10 Pro 4/128',269281,4,128,5000,90,4375000,50,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(51,'A51','Xiaomi Redmi K70 Ultra 12/256',2019651,12,256,5500,144,6503000,51,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(52,'A52','vivo iQOO Neo9S Pro 12/256',1965644,12,256,5160,144,6700000,52,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(53,'A53','Xiaomi 14 Ultra 12/256',1957217,12,256,5000,120,21243000,53,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(54,'A54','Samsung Galaxy S24+ 12/256',1852879,12,256,4900,120,18440000,54,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(55,'A55','Samsung Galaxy S24 8/128',1733431,8,128,4000,120,14752000,55,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(56,'A56','Honor Magic6 Pro 12/256',1638261,12,256,5600,120,17243000,56,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(57,'A57','Samsung Galaxy Z Fold6 12/256',1572149,12,256,4400,120,35034000,57,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(58,'A58','Xiaomi Poco F6 Pro 12/256',1534119,12,256,5000,120,8851000,58,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(59,'A59','Samsung Galaxy S24 Ultra 12/256',1523833,12,256,5000,120,23972000,59,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(60,'A60','Realme GT Neo6 12/256',1440852,12,256,5500,120,5321000,60,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(61,'A61','Xiaomi Redmi Turbo 3 12/256',1438772,12,256,5000,120,5124000,61,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(62,'A62','vivo iQOO Z9 Turbo 12/256',1438652,12,256,6000,144,5124000,62,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(63,'A63','Xiaomi Poco X6 Pro 8/256',1433022,8,256,5000,120,4392000,63,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(64,'A64','Realme GT 6 8/256',1415099,8,256,5500,120,9833000,64,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(65,'A65','Xiaomi Poco F6 8/256',1404594,8,256,5000,120,6503000,65,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(66,'A66','OnePlus Ace 3V 12/256',1389839,12,256,5500,120,5124000,66,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(67,'A67','Samsung Galaxy Z Flip6 12/256',1370505,12,256,4000,120,20284000,67,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(68,'A68','Realme GT Neo6 SE 8/256',1367973,8,256,5500,120,4926000,68,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(69,'A69','Realme GT 6T 8/128',1345532,8,128,5500,120,7657000,69,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(70,'A70','OnePlus 12R 8/128',1225695,8,128,5500,120,9831000,70,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(71,'A71','Honor 200 Pro 12/256',1176556,12,256,5200,120,10629000,71,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(72,'A72','OnePlus Nord 4 8/128',1069440,8,128,5500,120,9376000,72,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(73,'A73','Google Pixel 9 Pro XL 16/128',995246,16,128,5060,120,18973000,73,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(74,'A74','Infinix GT 20 Pro 8/256',925159,8,256,5000,144,4926000,74,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(75,'A75','Google Pixel 9 12/128',905838,12,128,4700,120,13609000,75,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(76,'A76','Google Pixel 8a 8/128',832187,8,128,4492,120,9180000,76,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(77,'A77','Honor 200 8/256',797312,8,256,5200,120,9830000,77,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(78,'A78','vivo V30 8/128',788263,8,128,5000,120,13796000,78,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(79,'A79','Huawei Pura 70 12/256',752171,12,256,4900,120,17716000,79,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(80,'A80','Motorola Edge 50 Pro 8/128',719695,8,128,4500,144,10147000,80,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(81,'A81','Samsung Galaxy A55 5G 6/128',715476,6,128,5000,120,7882000,81,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(82,'A82','vivo iQOO Z9 (India) 8/128',704833,8,128,5000,120,4335000,82,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(83,'A83','Xiaomi Redmi Note 13 Pro 4G 8/128',592793,8,128,5000,120,3688000,83,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(84,'A84','Samsung Galaxy A35 6/128',587481,6,128,5000,120,4647000,84,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(85,'A85','Motorola Edge 50 Fusion 8/128',564971,8,128,5000,144,8298000,85,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(86,'A86','Infinix Note 40 8/256',425257,8,256,5000,120,3547000,86,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(87,'A87','Xiaomi Redmi Note 13 4G 6/128',350838,6,128,5000,120,2710000,87,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(88,'A88','ZTE nubia Red Magic 8 Pro+ 12/256',1607836,12,256,5000,120,13794000,88,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(89,'A89','Xiaomi 13 8/128',1554502,8,128,4500,120,19686000,89,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(90,'A90','ZTE nubia Z50 8/128',1544683,8,128,5000,144,7882000,90,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(91,'A91','Xiaomi 13 Pro 8/128',1542880,8,128,4820,120,25618000,91,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(92,'A92','Apple iPhone 14 Pro 6/128',1448837,6,128,3200,120,18422000,92,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(93,'A93','Apple iPhone 14 Pro Max 6/128',1442590,6,128,4323,120,20266000,93,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(94,'A94','Lenovo Legion Y70 8/128',1339770,8,128,5100,144,8671000,94,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(95,'A95','Xiaomi 12T Pro 8/128',1317025,8,128,5000,120,12809000,95,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(96,'A96','Apple iPhone 14 6/128',1301845,6,128,3279,60,19686000,96,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(97,'A97','Xiaomi Redmi K60 8/128',1298091,8,128,5500,120,6897000,97,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(98,'A98','Xiaomi Poco F4 GT 8/128',1175178,8,128,4700,120,11824000,98,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(99,'A99','vivo X80 8/128',1130846,8,128,4500,120,11064000,99,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(100,'A100','Huawei Mate 50 Pro 8/256',1130696,8,256,4700,120,19509000,100,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(101,'A101','Samsung Galaxy S22 Ultra 5G 8/128',1042181,8,128,5000,120,22128000,101,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(102,'A102','Sony Xperia 5 IV 8/128',1021542,8,128,5000,120,14734000,102,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(103,'A103','Samsung Galaxy S22 5G 8/128',943527,8,128,3700,120,14752000,103,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(104,'A104','vivo iQOO Neo7 Racing 8/256',887737,8,256,5000,120,7488000,104,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(105,'A105','Google Pixel 7 Pro 8/128',881026,8,128,5000,120,17735000,105,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(106,'A106','Realme GT2 Pro 8/128',876906,8,128,5000,120,12809000,106,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(107,'A107','Realme GT Neo 3 6/128',872226,6,128,5000,120,6454000,107,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(108,'A108','Google Pixel 7 8/128',870018,8,128,4355,90,12809000,108,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(109,'A109','Xiaomi 12T 8/128',842580,8,128,5000,120,10247000,109,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(110,'A110','Xiaomi Poco X4 GT 8/128',820061,8,128,5080,144,7587000,110,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(111,'A111','Xiaomi Redmi Note 11T Pro 6/128',818137,6,128,5080,144,4926000,111,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(112,'A112','vivo iQOO Neo6 (China) 8/128',802545,8,128,4700,120,7882000,112,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(113,'A113','Xiaomi Poco F4 6/128',788570,6,128,4500,120,7882000,113,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(114,'A114','Samsung Galaxy S21 FE 5G 6/128',778093,6,128,4500,120,14779000,114,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(115,'A115','Xiaomi 13 Lite 8/128',691765,8,128,4500,120,9833000,115,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(116,'A116','Xiaomi 12 Lite 6/128',595232,6,128,4300,120,8671000,116,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(117,'A117','Xiaomi Redmi Note 12 Pro 5G 6/128',529223,6,128,5000,120,4729000,117,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(118,'A118','Xiaomi Redmi Note 12 Pro+ 8/256',527388,8,256,5000,120,5912000,118,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(119,'A119','Samsung Galaxy A53 5G 4/128',442531,4,128,5000,120,5901000,119,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(120,'A120','Realme 10 5G 8/128',424942,8,128,5000,90,3547000,120,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(121,'A121','Xiaomi Poco M5 4/64',416453,4,64,5000,90,3350000,121,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(122,'A122','Xiaomi Poco X4 Pro 5G 6/64',416068,6,64,5000,120,5301000,122,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(123,'A123','Xiaomi Redmi Note 11 Pro 5G 4/64',402989,4,64,5000,120,7192000,123,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(124,'A124','Realme 10 4G 4/64',401886,4,64,5000,90,4532000,124,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(125,'A125','Xiaomi Poco M4 Pro 6/64',385545,6,64,5000,90,4513000,125,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(126,'A126','Xiaomi Redmi Note 11 Pro 4G 6/64',363964,6,64,5000,120,5514000,126,'2026-12-30 01:18:15','2026-12-30 01:18:15'),(127,'A127','Xiaomi Redmi Note 11 4G 4/64',302700,4,64,5000,90,3153000,127,'2026-12-30 01:18:15','2026-12-30 01:18:15');
/*!40000 ALTER TABLE `smartphones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'spk_smartphone_gaming'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-30 15:18:16
