-- MySQL dump 10.13  Distrib 9.5.0, for macos14.7 (x86_64)
--
-- Host: localhost    Database: mkg_pharma_new
-- ------------------------------------------------------
-- Server version	9.5.0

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
-- Table structure for table `agricultural_bullet_points`
--

DROP TABLE IF EXISTS `agricultural_bullet_points`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agricultural_bullet_points` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `section` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agricultural_bullet_points`
--

LOCK TABLES `agricultural_bullet_points` WRITE;
/*!40000 ALTER TABLE `agricultural_bullet_points` DISABLE KEYS */;
/*!40000 ALTER TABLE `agricultural_bullet_points` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `agricultural_contributions`
--

DROP TABLE IF EXISTS `agricultural_contributions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agricultural_contributions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `description_en` text COLLATE utf8mb4_unicode_ci,
  `description_ar` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agricultural_contributions`
--

LOCK TABLES `agricultural_contributions` WRITE;
/*!40000 ALTER TABLE `agricultural_contributions` DISABLE KEYS */;
/*!40000 ALTER TABLE `agricultural_contributions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `agricultural_crops`
--

DROP TABLE IF EXISTS `agricultural_crops`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agricultural_crops` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `agricultural_page_id` bigint unsigned DEFAULT NULL,
  `emoji` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 0xF09F8CBF,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `description_en` text COLLATE utf8mb4_unicode_ci,
  `description_ar` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `agricultural_crops_agricultural_page_id_foreign` (`agricultural_page_id`),
  CONSTRAINT `agricultural_crops_agricultural_page_id_foreign` FOREIGN KEY (`agricultural_page_id`) REFERENCES `agricultural_page` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agricultural_crops`
--

LOCK TABLES `agricultural_crops` WRITE;
/*!40000 ALTER TABLE `agricultural_crops` DISABLE KEYS */;
/*!40000 ALTER TABLE `agricultural_crops` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `agricultural_page`
--

DROP TABLE IF EXISTS `agricultural_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agricultural_page` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Agricultural Activities',
  `hero_title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_title_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_subtitle_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_subtitle_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_1_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_1_label_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_1_label_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_2_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_2_label_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_2_label_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overview_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overview_title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overview_title_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overview_description` text COLLATE utf8mb4_unicode_ci,
  `overview_description_en` text COLLATE utf8mb4_unicode_ci,
  `overview_description_ar` text COLLATE utf8mb4_unicode_ci,
  `overview_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overview_feddans` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '900',
  `overview_project` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1.5M',
  `overview_since` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '2022',
  `production_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `production_label_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `production_label_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `production_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `production_title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `production_title_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `production_subtitle` text COLLATE utf8mb4_unicode_ci,
  `production_subtitle_en` text COLLATE utf8mb4_unicode_ci,
  `production_subtitle_ar` text COLLATE utf8mb4_unicode_ci,
  `production_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `national_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `national_title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `national_title_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `national_description` text COLLATE utf8mb4_unicode_ci,
  `national_description_en` text COLLATE utf8mb4_unicode_ci,
  `national_description_ar` text COLLATE utf8mb4_unicode_ci,
  `national_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `forage_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `forage_title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `forage_title_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `forage_description` text COLLATE utf8mb4_unicode_ci,
  `forage_description_en` text COLLATE utf8mb4_unicode_ci,
  `forage_description_ar` text COLLATE utf8mb4_unicode_ci,
  `forage_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vision_quote` text COLLATE utf8mb4_unicode_ci,
  `vision_quote_en` text COLLATE utf8mb4_unicode_ci,
  `vision_quote_ar` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agricultural_page`
--

LOCK TABLES `agricultural_page` WRITE;
/*!40000 ALTER TABLE `agricultural_page` DISABLE KEYS */;
INSERT INTO `agricultural_page` VALUES (1,'Agricultural Activities',NULL,NULL,'Sustainable farming and land reclamation',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'900','1.5M','2022',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-03-03 15:15:54','2026-03-03 15:15:54');
/*!40000 ALTER TABLE `agricultural_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `agricultural_vision_items`
--

DROP TABLE IF EXISTS `agricultural_vision_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agricultural_vision_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `description_en` text COLLATE utf8mb4_unicode_ci,
  `description_ar` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agricultural_vision_items`
--

LOCK TABLES `agricultural_vision_items` WRITE;
/*!40000 ALTER TABLE `agricultural_vision_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `agricultural_vision_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `blog_posts`
--

DROP TABLE IF EXISTS `blog_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `blog_posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `excerpt` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `excerpt_en` text COLLATE utf8mb4_unicode_ci,
  `excerpt_ar` text COLLATE utf8mb4_unicode_ci,
  `body` text COLLATE utf8mb4_unicode_ci,
  `body_en` longtext COLLATE utf8mb4_unicode_ci,
  `body_ar` longtext COLLATE utf8mb4_unicode_ci,
  `featured_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_posts_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blog_posts`
--

LOCK TABLES `blog_posts` WRITE;
/*!40000 ALTER TABLE `blog_posts` DISABLE KEYS */;
/*!40000 ALTER TABLE `blog_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branch_contacts`
--

DROP TABLE IF EXISTS `branch_contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branch_contacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned NOT NULL,
  `type` enum('phone','whatsapp','email','fax') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'phone',
  `label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_contacts_branch_id_foreign` (`branch_id`),
  CONSTRAINT `branch_contacts_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_contacts`
--

LOCK TABLES `branch_contacts` WRITE;
/*!40000 ALTER TABLE `branch_contacts` DISABLE KEYS */;
INSERT INTO `branch_contacts` VALUES (1,1,'phone',NULL,NULL,NULL,'+97156469111',1,'2026-03-05 02:21:50','2026-03-05 02:21:50');
/*!40000 ALTER TABLE `branch_contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branch_team_members`
--

DROP TABLE IF EXISTS `branch_team_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branch_team_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_team_members_branch_id_foreign` (`branch_id`),
  CONSTRAINT `branch_team_members_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_team_members`
--

LOCK TABLES `branch_team_members` WRITE;
/*!40000 ALTER TABLE `branch_team_members` DISABLE KEYS */;
/*!40000 ALTER TABLE `branch_team_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branches`
--

DROP TABLE IF EXISTS `branches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `page_title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `page_title_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_title_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_subtitle_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_subtitle_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_description_en` text COLLATE utf8mb4_unicode_ci,
  `hero_description_ar` text COLLATE utf8mb4_unicode_ci,
  `branches_label_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `branches_label_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `details_label_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `details_label_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team_label_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team_label_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `address_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `cover_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `branches_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branches`
--

LOCK TABLES `branches` WRITE;
/*!40000 ALTER TABLE `branches` DISABLE KEYS */;
INSERT INTO `branches` VALUES (1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'KMG','KMG','kmg',NULL,'Dubai ','دبي ',NULL,'United Arab Emirates','الإمارات العربية المتحدة',NULL,'Dubai - Al Ain Road Blue Wave Tower - Office 52 Dubai AE','دبي - طريق العين، برج بلو ويف - مكتب رقم 52، دبي، الإمارات العربية المتحدة',25.0980420,55.3782804,NULL,NULL,1,0,'2026-03-05 02:21:50','2026-03-05 02:40:31');
/*!40000 ALTER TABLE `branches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `brand_category`
--

DROP TABLE IF EXISTS `brand_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brand_category` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `brand_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_brand_category_id_brand_id_unique` (`category_id`,`brand_id`),
  KEY `category_brand_brand_id_foreign` (`brand_id`),
  CONSTRAINT `category_brand_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE,
  CONSTRAINT `category_brand_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brand_category`
--

LOCK TABLES `brand_category` WRITE;
/*!40000 ALTER TABLE `brand_category` DISABLE KEYS */;
/*!40000 ALTER TABLE `brand_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `brand_tractor_model`
--

DROP TABLE IF EXISTS `brand_tractor_model`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brand_tractor_model` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `brand_id` bigint unsigned NOT NULL,
  `tractor_model_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `brand_tractor_model_brand_id_foreign` (`brand_id`),
  KEY `brand_tractor_model_tractor_model_id_foreign` (`tractor_model_id`),
  CONSTRAINT `brand_tractor_model_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE,
  CONSTRAINT `brand_tractor_model_tractor_model_id_foreign` FOREIGN KEY (`tractor_model_id`) REFERENCES `tractor_models` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brand_tractor_model`
--

LOCK TABLES `brand_tractor_model` WRITE;
/*!40000 ALTER TABLE `brand_tractor_model` DISABLE KEYS */;
/*!40000 ALTER TABLE `brand_tractor_model` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brands` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `description_en` text COLLATE utf8mb4_unicode_ci,
  `description_ar` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brands_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (1,'ZIEGLER','حمص','ziegler','branding/٦٦٦٦٦.png',NULL,NULL,NULL,0,1,'2026-03-04 02:08:51','2026-03-11 16:39:15'),(2,'BIOFARM ','BIOFARM ','biofarm','branding/٣٣٣.png',NULL,NULL,NULL,0,1,'2026-03-05 05:12:51','2026-03-11 16:33:31'),(3,'ARGOS','ARGOS','argos','branding/1111.png',NULL,NULL,NULL,0,1,'2026-03-05 05:13:40','2026-03-11 16:30:28'),(4,'MICROCARE','MICROCARE','microcare','branding/٤٤٤٤.png',NULL,NULL,NULL,0,1,'2026-03-05 05:14:18','2026-03-11 16:34:25'),(6,'O.L.KAR','O.L.KAR','olkar','branding/٦٦٦٦.png',NULL,NULL,NULL,0,1,'2026-03-11 16:41:45','2026-03-11 16:41:45');
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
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
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('sobek-cache-356a192b7913b04c54574d18c28d46e6395428ab','i:2;',1773494442),('sobek-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer','i:1773494442;',1773494442),('sobek-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6','i:1;',1773494361),('sobek-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6:timer','i:1773494361;',1773494361);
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
  `expiration` int NOT NULL,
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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `description_en` text COLLATE utf8mb4_unicode_ci,
  `description_ar` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_infos`
--

DROP TABLE IF EXISTS `contact_infos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_infos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_name_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_name_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `address_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_infos`
--

LOCK TABLES `contact_infos` WRITE;
/*!40000 ALTER TABLE `contact_infos` DISABLE KEYS */;
INSERT INTO `contact_infos` VALUES (1,NULL,'MKG Headquarters','المقر الرئيسي MKG','+971502089250',NULL,'+971502089250',NULL,'info@mkg.ae','contact-images/01KKMCDAN003AWAC2JS43B5SH1.jpeg',NULL,'Dubai – Al Ain Road, Blue Wave Tower – Office 52',25.1971970,55.2743760,'Dubai – Al Ain Road, Blue Wave Tower – Office 52, Dubai, AE','دبي – شارع العين، برج بلو ويف – مكتب 52، دبي، الإمارات العربية المتحدة','https://maps.app.goo.gl/jpFTZkgS48FE2Ng3A?g_st=iwb','2026-03-05 03:54:43','2026-03-13 15:57:39'),(2,'اسم الشركة',NULL,NULL,NULL,'contact-images/01KKMBSZ153BGY5QZ03FRRMP50.png',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-03-05 03:54:38','2026-03-13 15:47:05');
/*!40000 ALTER TABLE `contact_infos` ENABLE KEYS */;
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
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
  `attempts` tinyint unsigned NOT NULL,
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
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `collection_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `conversions_disk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` bigint unsigned NOT NULL,
  `manipulations` json NOT NULL,
  `custom_properties` json NOT NULL,
  `generated_conversions` json NOT NULL,
  `responsive_images` json NOT NULL,
  `order_column` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `media_uuid_unique` (`uuid`),
  KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  KEY `media_order_column_index` (`order_column`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=91 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_02_19_062236_create_media_table',1),(5,'2026_02_19_062706_create_brands_table',1),(6,'2026_02_19_062710_create_tractor_types_table',1),(7,'2026_02_19_062719_create_tractor_models_table',1),(8,'2026_02_19_062724_create_tractor_images_table',1),(9,'2026_02_19_062727_create_spare_part_categories_table',1),(10,'2026_02_19_062730_create_spare_parts_table',1),(11,'2026_02_19_062735_create_spare_part_tractor_model_table',1),(12,'2026_02_19_062739_create_orders_table',1),(13,'2026_02_19_062744_create_order_items_table',1),(14,'2026_02_19_062749_create_tractor_requests_table',1),(15,'2026_02_19_062753_create_settings_table',1),(16,'2026_02_19_083553_add_is_admin_to_users_table',1),(17,'2026_02_20_123305_create_brand_tractor_model_table',1),(18,'2026_02_20_141253_create_tractor_variants_table',1),(19,'2026_02_21_003157_create_categories_table',1),(20,'2026_02_21_003233_create_category_brand_table',1),(21,'2026_02_21_004930_rename_category_brand_to_brand_category',1),(22,'2026_02_21_110357_add_image_to_categories_table',1),(23,'2026_02_21_210321_add_engine_description_to_tractor_models_table',1),(24,'2026_02_21_210340_create_specification_groups_table',1),(25,'2026_02_21_210355_create_specification_items_table',1),(26,'2026_02_22_091117_create_blog_posts_table',1),(27,'2026_02_22_201123_add_value_max_to_specification_items_table',1),(28,'2026_02_22_202405_create_specification_values_table',1),(29,'2026_02_22_205157_add_tractor_model_id_to_specification_values_table',1),(30,'2026_02_22_210137_remove_value_from_specification_items_table',1),(31,'2026_02_22_210303_create_specification_values_table',1),(32,'2026_02_22_210855_remove_sort_order_from_specification_values_table',1),(33,'2026_02_23_062830_add_unit_to_specification_values_table',1),(34,'2026_02_23_063244_add_column_labels_to_tractor_models_table',1),(35,'2026_02_23_063758_fix_tractor_variant_id_nullable_in_specification_values',1),(36,'2026_02_23_064753_create_branches_table',1),(37,'2026_02_23_064818_create_branch_contacts_table',1),(38,'2026_02_23_064837_create_branch_team_members_table',1),(39,'2026_02_23_091029_create_agricultural_page_table',1),(40,'2026_02_23_091136_create_agricultural_crops_table',1),(41,'2026_02_23_111907_create_agricultural_contributions_table',1),(42,'2026_02_23_112004_create_agricultural_vision_items_table',1),(43,'2026_02_23_112054_create_agricultural_bullet_points_table',1),(44,'2026_02_23_113921_add_production_fields_to_agricultural_page_table',1),(45,'2026_02_23_114908_add_agricultural_page_id_to_agricultural_crops_table',1),(46,'2026_02_23_115004_add_production_label_to_agricultural_page_table',1),(47,'2026_02_23_210129_add_hero_image_path_to_branches_table',1),(48,'2026_02_26_225506_create_pages_table',1),(49,'2026_02_26_230547_add_about_fields_to_pages_table',1),(50,'2026_02_26_231458_add_hero_image_to_pages_table',1),(51,'2026_02_26_232159_add_about_images_to_pages_table',1),(52,'2026_02_27_130741_add_whatsapp_number_to_pages_table',1),(53,'2026_02_27_155843_add_whatsapp_number_to_tractor_models_table',1),(54,'2026_02_27_163744_add_whatsapp_pdfs_to_pages_table',1),(55,'2026_02_27_164329_add_whatsapp_pdf_labels_to_pages_table',1),(56,'2026_02_27_165424_add_whatsapp_pdfs_to_agricultural_page_table',1),(57,'2026_02_27_171554_add_service_warranty_blocks_to_pages_table',1),(58,'2026_02_27_172134_add_service_overview_image_to_pages_table',1),(59,'2026_03_01_185434_add_multilang_fields_to_agricultural_pages_table',1),(60,'2026_03_01_190553_add_multilang_fields_to_blog_posts_table',1),(61,'2026_03_01_190807_add_multilang_label_to_branch_contacts_table',1),(62,'2026_03_01_190914_add_multilang_fields_to_brands_table',1),(63,'2026_03_01_191024_add_multilang_fields_to_categories_table',1),(64,'2026_03_01_191157_add_multilang_fields_to_orders_table',1),(65,'2026_03_01_191340_add_multilang_fields_to_pages_table',1),(66,'2026_03_01_191638_add_multilang_fields_to_tractor_models_table',1),(67,'2026_03_01_191805_add_multilang_fields_to_tractor_models_table',1),(68,'2026_03_02_200158_alter_title_nullable_on_pages_table',1),(69,'2026_03_02_201116_add_multilang_to_agricultural_crops_table',1),(70,'2026_03_02_201137_add_multilang_to_agricultural_contributions_table',1),(71,'2026_03_02_201149_add_multilang_to_agricultural_vision_items_table',1),(72,'2026_03_02_201251_alter_title_nullable_on_agricultural_crops_table',1),(73,'2026_03_02_202733_add_whatsapp_labels_multilang_to_agricultural_page_table',1),(74,'2026_03_02_204514_add_hero_and_labels_to_branches_table',1),(75,'2026_03_02_204812_add_hero_and_labels_to_branches_table',1),(76,'2026_03_02_205233_add_multilang_to_branch_team_members_table',1),(77,'2026_03_02_205939_make_title_nullable_in_blog_posts_table',1),(78,'2026_03_02_210034_make_slug_nullable_in_blog_posts_table',1),(79,'2026_03_02_210219_make_body_nullable_in_blog_posts_table',1),(80,'2026_03_02_213105_add_production_image_to_agricultural_pages_table',1),(81,'2026_03_04_060816_drop_name_from_brands_table',2),(82,'2026_03_04_075059_add_multilang_fields_to_pages_table',3),(83,'2026_03_04_083229_create_products_table',4),(84,'2026_03_04_083242_create_product_items_table',4),(85,'2026_03_05_062121_modify_name_column_in_branches_table',5),(86,'2026_03_05_070517_create_contact_infos_table',6),(87,'2026_03_05_075354_add_multilang_fields_to_contact_infos_table',7),(88,'2026_03_05_080336_add_lat_lng_to_contact_infos_table',8),(89,'2026_03_13_194549_add_images_to_contact_infos_table',9),(90,'2026_03_13_195628_add_section_image_to_contact_infos_table',10);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `itemable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `itemable_id` bigint unsigned NOT NULL,
  `item_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `part_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `unit_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_itemable_type_itemable_id_index` (`itemable_type`,`itemable_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_name_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_country` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `notes_en` text COLLATE utf8mb4_unicode_ci,
  `notes_ar` text COLLATE utf8mb4_unicode_ci,
  `type` enum('tractor_request','spare_parts_order') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('new','processing','done','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `total_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `whatsapp_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_1_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_1_label_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_1_label_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_2_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_2_label_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_pdf_2_label_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_heading_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_heading_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_intro` text COLLATE utf8mb4_unicode_ci,
  `hero_intro_en` text COLLATE utf8mb4_unicode_ci,
  `hero_intro_ar` text COLLATE utf8mb4_unicode_ci,
  `hero_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about_block` longtext COLLATE utf8mb4_unicode_ci,
  `about_block_en` longtext COLLATE utf8mb4_unicode_ci,
  `about_block_ar` longtext COLLATE utf8mb4_unicode_ci,
  `about_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `partners_intro` text COLLATE utf8mb4_unicode_ci,
  `partners_intro_en` text COLLATE utf8mb4_unicode_ci,
  `partners_intro_ar` text COLLATE utf8mb4_unicode_ci,
  `partners` json DEFAULT NULL,
  `manufacturing_block` longtext COLLATE utf8mb4_unicode_ci,
  `manufacturing_block_en` longtext COLLATE utf8mb4_unicode_ci,
  `manufacturing_block_ar` longtext COLLATE utf8mb4_unicode_ci,
  `manufacturing_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `investment_block` longtext COLLATE utf8mb4_unicode_ci,
  `investment_block_en` longtext COLLATE utf8mb4_unicode_ci,
  `investment_block_ar` longtext COLLATE utf8mb4_unicode_ci,
  `investment_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vision` text COLLATE utf8mb4_unicode_ci,
  `vision_en` text COLLATE utf8mb4_unicode_ci,
  `vision_ar` text COLLATE utf8mb4_unicode_ci,
  `mission` text COLLATE utf8mb4_unicode_ci,
  `mission_en` text COLLATE utf8mb4_unicode_ci,
  `mission_ar` text COLLATE utf8mb4_unicode_ci,
  `values` json DEFAULT NULL,
  `board_message` longtext COLLATE utf8mb4_unicode_ci,
  `board_message_en` longtext COLLATE utf8mb4_unicode_ci,
  `board_message_ar` longtext COLLATE utf8mb4_unicode_ci,
  `service_intro_block` text COLLATE utf8mb4_unicode_ci,
  `service_intro_block_en` longtext COLLATE utf8mb4_unicode_ci,
  `service_intro_block_ar` longtext COLLATE utf8mb4_unicode_ci,
  `service_types_block` text COLLATE utf8mb4_unicode_ci,
  `service_types_block_en` longtext COLLATE utf8mb4_unicode_ci,
  `service_types_block_ar` longtext COLLATE utf8mb4_unicode_ci,
  `service_advantages_block` text COLLATE utf8mb4_unicode_ci,
  `service_advantages_block_en` longtext COLLATE utf8mb4_unicode_ci,
  `service_advantages_block_ar` longtext COLLATE utf8mb4_unicode_ci,
  `warranty_terms_block` text COLLATE utf8mb4_unicode_ci,
  `warranty_terms_block_en` longtext COLLATE utf8mb4_unicode_ci,
  `warranty_terms_block_ar` longtext COLLATE utf8mb4_unicode_ci,
  `board_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_overview_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (2,NULL,'About MKG','عن إم كي جي','about-us','+971502089250',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'MKG ','إم كي جي ',NULL,'MKG is based in Dubai with operations and partners across the Middle East.\n','تقع إم كي جي في دبي ولها عمليات وشركاء في مختلف دول الشرق الأوسط.\n','pages/01KJYK6EDGSZ1WFES3D5GZHR5M.png',NULL,'Established in 2025 with headquarters in Dubai – MKG operates from offices and warehouse premises throughout the Middle East. MKG is now established as one of the fastest growing and largest suppliers of products, Veterinary medicines, feed additives and services in the veterinary care industry. MKG has built an unparalleled reputation for delivering a well-organized and cost effective service by providing personalized services that meet our customers\' specific needs. In addition to a rapidly growing range of veterinary products and equipment with exclusive distribution rights, MKG has an exceptional reputation which is demonstrated by our customer\'s loyalty in the form of repeat business and client referrals. MKG is proud of the communal family spirit fostered within the company, boasting a highly trained and culturally diverse team of young professionals. The team is highly motivated to share their expertise with the veterinary care community, as well as to expand MKG\'s product lines and continue offering the world\'s leading brands products and equipment to our clients\n\n',NULL,'pages/01KKP82QFS0ZT73B7RJQWS2VZ3.jpg',NULL,NULL,NULL,'[]',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'To be the trusted leader in veterinary medicine distribution, advancing animal health and well-being across the UAE, Oman, Africa, and the Middle East, through excellence, innovation, and sustainability.\"\n\n',NULL,NULL,'Delivering exceptional service that goes above and beyond for our valued customers.\n\nUncompromising Quality: Sourcing and distributing top-tier veterinary products, ensuring the highest standards of quality and safety.\n\nEmpowering Expertise: Equipping veterinarians and animal care professionals with cutting-edge knowledge and solutions through continuous education and support.\n',NULL,'[]',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-03-05 04:44:31','2026-03-14 09:20:27');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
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
-- Table structure for table `product_items`
--

DROP TABLE IF EXISTS `product_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `compare_price` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int NOT NULL DEFAULT '0',
  `in_stock` tinyint(1) NOT NULL DEFAULT '1',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attributes` json DEFAULT NULL,
  `specifications` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_items_sku_unique` (`sku`),
  KEY `product_items_product_id_index` (`product_id`),
  KEY `product_items_sku_index` (`sku`),
  KEY `product_items_in_stock_index` (`in_stock`),
  CONSTRAINT `product_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_items`
--

LOCK TABLES `product_items` WRITE;
/*!40000 ALTER TABLE `product_items` DISABLE KEYS */;
INSERT INTO `product_items` VALUES (2,2,'MKG-JOINTER-PRO','Jointer Pro',NULL,'JOINTER-PRO-1KG',0.00,NULL,0,1,'product-items/01KKJ9QC63FEQ9KEH4JVH346BC.jpeg','{\"use\": \"Improves Joint Health in Camels\", \"target\": \"Horses & Camels\"}','{\"form\": \"Powder\", \"size\": \"1 kg\", \"per_unit\": \"100gm\", \"composition\": {\"Collagen\": \"10000gm\", \"Excipients\": \"Qs\", \"Ginger oil\": \"500gm\", \"Glucosamine HCl\": \"7200gm\", \"Hyaluronic acid\": \"250gm\", \"Chondroitin sulphate\": \"4750gm\", \"Methyl sulfonyl methane\": \"20000gm\"}}',1,1,'2026-03-12 02:15:10','2026-03-12 20:32:14'),(3,2,'MKG-MUSCLE-FREE','Muscle Free',NULL,'MUSCLE-FREE-25GM',0.00,NULL,0,1,'product-items/01KKJ9J4EXWYQEY5X7NKAXNZ30.jpeg','{\"use\": \"Stress Reducer & Performance Enhancer\", \"target\": \"Camels\"}','{\"form\": \"Powder\", \"size\": \"25 gm\", \"per_unit\": \"25gm\", \"composition\": {\"Excipients\": \"Qs\", \"Vitamin B1\": \"550gm\", \"Vitamin B2\": \"50gm\", \"Naicinamide\": \"40gm\", \"Vitamin B12\": \"150mcg\", \"Alpha lipoic acid\": \"1300gm\", \"D-Pantothenic acid\": \"550gm\"}}',1,2,'2026-03-12 02:15:10','2026-03-12 20:29:22'),(4,2,'MKG-JOINTER','Jointer',NULL,'JOINTER-50GM',0.00,NULL,0,1,'product-items/01KKJ9S018X2Q4ZD5Z68EJA20P.jpeg','{\"use\": \"Improves Joint Health in Camels\", \"target\": \"Camels\"}','{\"form\": \"Powder\", \"size\": \"50 gm\", \"per_unit\": \"25gm\", \"composition\": {\"Collagen\": \"5000gm\", \"Excipients\": \"Qs\", \"Ginger oil\": \"250gm\", \"Glucosamine HCl\": \"3600gm\", \"Chondroitin sulphate\": \"2375gm\", \"Methyl sulfonyl methane\": \"10000gm\"}}',1,3,'2026-03-12 02:15:10','2026-03-12 20:33:07'),(5,2,'MKG-NEUTRAWIN','Neutrawin',NULL,'NEUTRAWIN-1L',0.00,NULL,0,1,'product-items/01KKJ9FDZCHD4CA2DKX0RCV312.jpeg','{\"use\": \"Diuretic and Urinary Buffer\", \"target\": \"Camels\"}','{\"form\": \"Liquid\", \"size\": \"1 L\", \"per_unit\": \"1000ml\", \"composition\": {\"Excipients\": \"Qs\", \"Sodium acid citrate\": \"282.3gm\"}}',1,4,'2026-03-12 02:15:10','2026-03-12 20:27:54'),(6,2,'MKG-RENIWIN','Reniwin',NULL,'RENIWIN-1L',0.00,NULL,0,1,'product-items/01KKJ9E048RZH2KG3EVYCJH95C.jpeg','{\"use\": \"Herbal Kidney Tonik\", \"target\": \"Horses & Camels\"}','{\"form\": \"Liquid\", \"size\": \"1 L\", \"per_unit\": \"100ml\", \"composition\": {\"Zinger\": \"1000mg\", \"Dandelion\": \"2000mg\", \"Excipients\": \"Qs\", \"Sodium citrate\": \"1gm\", \"Sodium chloride\": \"1gm\", \"Ammonium chloride\": \"1gm\", \"Potassium chloride\": \"Qs\", \"Sodium hydrogen carbonate\": \"1.5gm\"}}',1,5,'2026-03-12 02:15:10','2026-03-12 20:27:07'),(7,2,'MKG-LIVO','Livo',NULL,'LIVO-1L',0.00,NULL,0,1,'product-items/01KKJ9DDVQ0TMXTKKD7CAX2168.jpeg','{\"use\": \"Herbal Liver Tonic\", \"target\": \"Horses\"}','{\"form\": \"Liquid\", \"size\": \"1 L\", \"per_unit\": \"1000ml\", \"composition\": {\"Excipients\": \"Qs\", \"Eclibta alba\": \"10000mg\", \"Ocimum sanctum\": \"20000mg\", \"Phyllanthus emblica\": \"10000mg\", \"Tinospora cordifolia\": \"10000mg\", \"Andrographis paniculata\": \"10000mg\"}}',1,6,'2026-03-12 02:15:10','2026-03-12 20:26:48'),(8,2,'MKG-HEPA-LIVO','Hepa Livo',NULL,'HEPA-LIVO-1L',0.00,NULL,0,1,'product-items/01KKJ9CGNR1AQZYTJTPEVHBN6F.jpeg','{\"use\": \"Liver Tonic\", \"target\": \"Camels\"}','{\"form\": \"Liquid\", \"size\": \"1 L\", \"per_unit\": \"1000ml\", \"composition\": {\"Amino acid\": \"-\", \"Choline chloride\": \"75000mg\", \"Betaine anhydrous\": \"60000mg\", \"Sorbitol (350g/L)\": \"-\", \"L-lysine monohydrochloride\": \"15000mg\", \"Sodium Chloride (D-glucitol)\": \"300g/l\", \"DL-methionine hydroxy analogue\": \"-\", \"Mixture of flavouring compounds\": \"-\"}}',1,7,'2026-03-12 02:15:10','2026-03-12 20:26:18'),(9,2,'MKG-RUJEST-ANTI-ACID','Rujest Anti Acid',NULL,'RUJEST-320GM',0.00,NULL,0,1,'product-items/01KKJ9BWQK2K89VVB7DJ5SKKDZ.jpeg','{\"use\": \"Anti Acid for Camel\", \"target\": \"Camels\"}','{\"form\": \"Powder\", \"size\": \"320 gm\", \"per_unit\": \"320gm\", \"composition\": {\"Excipients\": \"Qs\", \"Gentian Root\": \"19.3gm\", \"Cobalt Sulphate\": \"0.04gm\", \"Calcium Carbonate\": \"220gm\", \"Sodium Propionate\": \"38.55gm\", \"Zinc Sulphate Anhydroud\": \"0.01gm\", \"Copper Sulphate Anhydroud\": \"0.15gm\", \"Sodium Hydrogen Phosphate\": \"10gm\", \"Ferrous Sulphate Anhydroud\": \"0.2gm\", \"Alcaline Magnesium Carbonate\": \"20gm\", \"Manganese Sulphate Anhydroud\": \"0.2gm\"}}',1,8,'2026-03-12 02:15:10','2026-03-12 20:25:58'),(10,2,'MKG-MICRO-AMINO-YEAST','Micro Amino Yeast',NULL,'AMINO-YEAST-1KG',0.00,NULL,0,1,'product-items/01KKJ9B4000HCW7WC1VF9510C9.jpeg','{\"use\": \"Amino Acid Feed Additive\", \"target\": \"Camels\"}','{\"form\": \"Powder\", \"size\": \"1 kg\", \"per_unit\": \"1kg\", \"composition\": {\"L.Lysine\": \"25gm\", \"Beta Glucan\": \"68.25gm\", \"D.L.Methianin\": \"25gm\", \"Mannan oligosaccharide\": \"73.5gm\", \"Calcium Carbonate up to\": \"1kg\"}}',1,9,'2026-03-12 02:15:10','2026-03-12 20:25:32'),(11,2,'MKG-MICROMIX','Micromix',NULL,'MICROMIX-1KG',0.00,NULL,0,1,'product-items/01KKJ9AF0FQ6T4CFMHJYXSQEPW.jpeg','{\"use\": \"Essential Mineral Feed Additive\", \"target\": \"Camels, Horses & Cattle\"}','{\"form\": \"Powder\", \"size\": \"1 kg\", \"per_unit\": \"1kg\", \"composition\": {\"Zinc (Zinc Sulphate %35)\": \"22.7g\", \"Dicalcium Phosphate Up to\": \"1kg\", \"Copper (Copper Sulphate %24)\": \"4.5g\", \"Manganese (Manganese Sulphate %31.8)\": \"46.12g\", \"Phosphorus (Monacalcium Phosphate %22)\": \"161.36g\", \"Selenium Yeast (Saccharomyces cerevisiae)\": \"13.5mg\"}}',1,10,'2026-03-12 02:15:10','2026-03-12 20:25:11'),(12,3,'ARGOS-ESTROBEN','Estroben',NULL,'ESTROBEN-10ML',0.00,NULL,0,1,'product-items/01KKJ9XAAVXECK649B8AVDHFB6.jpeg','{\"dosage\": {\"Ewe\": \"1-2 mL\", \"Sow\": \"1-2 mL\", \"Cows\": \"1-2 mL general; Anestrus: 4 mL; Metritis: 1.5-2 mL\", \"Mares\": \"Anestrus 2-4 mL; Urinary incontinence: 0.8-1.6 mL\", \"Camels\": \"General dose: 1-2 mL; Anestrus 2-4 mL\", \"Queens\": \"0.01 mL\", \"Bitches\": \"0.01-0.1 mL per kg bodyweight\"}, \"indications\": \"Treatment of anestrus. Retained placenta and expulsion of mummified fetus. Pus expulsion in pyometra. Oestrus induction. For avoiding the implantation of a fertilized egg in queens and bitches.\", \"administration\": \"Intramuscular or subcutaneous\", \"target_animals\": \"Bovines, Porcines, Equines, Ovines, Camels, Canines and Felines\"}','{\"form\": \"Injectable Solution\", \"size\": \"10 mL Glass Vials\", \"category\": \"Hormonal\", \"per_unit\": \"100mL\", \"composition\": {\"Estradiol benzoate\": \"250 mg\", \"Formulating agents\": \"qs\"}}',1,1,'2026-03-12 02:19:11','2026-03-12 20:35:29'),(13,3,'ARGOS-MINERCAL','Minercal',NULL,'MINERCAL-250ML',0.00,NULL,0,1,'product-items/01KKJ9XCVVPA2JTN1JP6B4BCJG.jpeg','{\"dosage\": {\"Sheep and Goats\": \"3-5 mL subcutaneous or intramuscular\", \"Calves and Foals\": \"5 mL intramuscular\", \"Cattle and Horses\": \"10 mL intramuscular\"}, \"indications\": \"Coadjuvant in the prevention of Selenium, Phosphorus, Magnesium, Calcium, Vitamin A, E and D deficiencies. Myositis in equines and bovines. White muscle disease.\", \"administration\": \"Intramuscular or subcutaneous\", \"target_animals\": \"Cattle, Horses, Calves, Foals, Sheep, Goats\"}','{\"form\": \"Injectable Solution\", \"size\": \"50, 100 and 250 mL glass vials\", \"category\": \"Vitamins and Minerals\", \"per_unit\": \"100mL\", \"composition\": {\"Vitamin D3\": \"2.000.000 IU\", \"Vitamin E acetate\": \"1.000 IU\", \"Formulating agents\": \"qs\", \"Vitamin A palmitate\": \"2.000.000 IU\", \"Zinc sulphate monohydrate\": \"55 mg\", \"Calcium chloride dihydrate\": \"12 g\", \"Cobalt chloride hexahydrate\": \"55 mg\", \"Copper sulphate pentahydrate\": \"850 mg\", \"Sodium selenite pentahydrate\": \"14 mg\", \"Magnesium hypophosphite trihydrate\": \"2.5 g\"}}',1,2,'2026-03-12 02:19:11','2026-03-12 20:35:31'),(14,3,'ARGOS-CINCOBE','Cincobe',NULL,'CINCOBE-50ML',0.00,NULL,0,1,'product-items/01KKJ9XFJ1RM6HH29ZVEJBVK74.jpeg','{\"dosage\": {\"Cattle and Horses\": \"10 mL daily for 5 days IV or IM\", \"Small dogs and cats\": \"2.5 mL daily for 5 days IM\", \"Sheep, Swine, Big dogs\": \"5 mL daily for 5 days IM\"}, \"indications\": \"Lacking states. Anorexia. Stress. Adynamia. Hypovitaminosis B. Neuritis. Neuralgias. Cachexia. Race horses training.\", \"administration\": \"Intravenous or intramuscular\", \"target_animals\": \"Cattle, Horses, Sheep, Swine, Dogs, Cats\"}','{\"form\": \"Injectable Solution\", \"size\": \"50, 100 and 250 mL glass vials\", \"category\": \"Vitamins\", \"per_unit\": \"100mL\", \"composition\": {\"Nicotinamide\": \"1 g\", \"Thiamine HCl\": \"2 g\", \"Piridoxine HCL\": \"200 mg\", \"Formulating agents\": \"qs\", \"Calcium panthotenate\": \"200 mg\", \"Riboflavin phosphate\": \"100 mg\"}}',1,3,'2026-03-12 02:19:11','2026-03-12 20:35:34'),(15,3,'ARGOS-VITALBE','Vitalbe',NULL,'VITALBE-1000ML',0.00,NULL,0,1,'product-items/01KKJ9XK2G8W928DS52BA3ZY1V.jpeg','{\"dosage\": {\"Dogs over 15kg\": \"150 mL by any indicated route\", \"Calves and Sheep\": \"250 to 500 mL daily for 1 to 7 days\", \"Adult Horses and Cattle\": \"500 to 1000 mL daily for 1 to 7 days\", \"Cats and Dogs up to 10kg\": \"20 to 40 mL IV or 80 mL SC/IP\"}, \"indications\": \"Immediate energy supply. Dehydration, cachexia, hypovitaminosis, training in racehorses, severe diarrhea, surgical interventions, puerperal toxicosis.\", \"administration\": \"Slow intravenous, subcutaneous, or intraperitoneal\", \"target_animals\": \"Horses, Cattle, Calves, Sheep, Cats, Dogs\"}','{\"form\": \"Injectable\", \"size\": \"250, 500 and 1000 mL vials\", \"category\": \"Glucose Solution with Electrolytes and B-Complex Vitamins\", \"per_unit\": \"100mL\", \"composition\": {\"Excipients\": \"q.s.\", \"Nicotinamide\": \"0.10 g\", \"Sodium chloride\": \"0.70 g\", \"Potassium chloride\": \"0.04 g\", \"Pure anhydrous glucose\": \"10 g\", \"Calcium chloride hexahydrate\": \"0.024 g\", \"Magnesium chloride hexahydrate\": \"0.01 g\", \"Riboflavin phosphate (Vitamin B2)\": \"0.015 g\", \"Thiamine hydrochloride (Vitamin B1)\": \"0.05 g\", \"Pyridoxine hydrochloride (Vitamin B6)\": \"0.004 g\"}}',1,4,'2026-03-12 02:19:11','2026-03-12 20:35:38'),(16,4,'BIO-MEGA-EQUI','Mega-Equi',NULL,'MEGA-EQUI-50ML',0.00,NULL,0,1,'product-items/01KKJA0NES2858GMYDM09F339C.jpeg','{\"use\": \"Anabolic injectable of prolonged action for equines\", \"dosage\": {\"150 kg\": \"0.75 mL to 3.30 mL\", \"200 kg\": \"1.00 mL to 4.40 mL\", \"250 kg\": \"1.25 mL to 5.50 mL\", \"300 kg\": \"1.50 mL to 6.60 mL\", \"350 kg\": \"1.75 mL to 7.70 mL\", \"400 kg\": \"2.00 mL to 8.80 mL\", \"450 kg\": \"2.25 mL to 9.90 mL\", \"500 kg\": \"2.50 mL to 11.00 mL\"}, \"administration\": \"Deep intramuscular route\", \"target_animals\": \"Horses\"}','{\"form\": \"Injectable Solution\", \"size\": \"10 mL and 50 mL vials\", \"category\": \"Hormones\", \"per_unit\": \"100mL\", \"composition\": {\"Vehicle q.s.\": \"100.0 mL\", \"Boldenone undecylenate\": \"5.0 g\"}}',1,1,'2026-03-12 02:22:37','2026-03-12 20:37:18'),(17,4,'BIO-COLIRIO','Colirio Biofarm',NULL,'COLIRIO-20ML',0.00,NULL,0,1,'product-items/01KKJA1DPK40WG569QR53VPVYF.jpeg','{\"use\": \"Antibacterial + Anti-inflammatory eye drops\", \"administration\": \"Topical - instill 3 drops into affected eyes every 8 hours for 5 days\", \"target_animals\": \"Cattle, Horses, Sheep, Goats, Pigs, Poultry, Rabbits\"}','{\"form\": \"Eye drops - Topical use\", \"size\": \"Dropper bottle 20 mL\", \"category\": \"Antibiotics/Antimicrobials\", \"per_unit\": \"10mL\", \"composition\": {\"Boric acid\": \"0.020 g\", \"Vehicle q.s.\": \"10.0 mL\", \"Sodium sulfacetamide\": \"0.060 g\", \"Naphazoline hydrochloride\": \"0.010 g\", \"Chlorobutanol (trichlorobutyl alcohol)\": \"0.003 g\"}}',1,2,'2026-03-12 02:22:37','2026-03-12 20:37:43'),(18,4,'BIO-FLORAFARM-EQUI','FLORAFarm Equi',NULL,'FLORAFARM-34G',0.00,NULL,0,1,'product-items/01KKJA36QRCGRBF2RK2CZYM9XJ.jpeg','{\"use\": \"Prebiotic + Probiotic + Vitamins A, C, D, E + B12 - 3 in 1\", \"dosage\": {\"Foals\": \"2 g daily at birth for 7 days\", \"Adult animals\": \"4 g per animal per day\"}, \"administration\": \"Oral use - ready-to-use paste\", \"target_animals\": \"Horses (Foals and Adults)\"}','{\"form\": \"Oral Paste - Green Apple flavor\", \"size\": \"Dosing syringe 34 g\", \"category\": \"Oral Paste Supplements\", \"per_unit\": \"per kg\", \"composition\": {\"Zinc (min)\": \"3,803,000 mg\", \"Biotin (min)\": \"80,000 mg\", \"Cobalt (min)\": \"36,000 mg\", \"Copper (min)\": \"845,000 mg\", \"Selenium (min)\": \"40,500 mg\", \"Vitamin A (min)\": \"179,300,000 UI\", \"Vitamin C (min)\": \"2,800,000 mg\", \"Vitamin D (min)\": \"22,413,000 UI\", \"Vitamin E (min)\": \"815,000 UI\", \"Betaglucan (min)\": \"19,360 g\", \"Vitamin B12 (min)\": \"30,000 mcg\", \"Bacillus subtilis (min)\": \"1.04x10⁸ UFC/g\", \"Saccharomyces cerevisiae\": \"1.00x10⁸ UFC/g\", \"Lactobacillus acidophilus\": \"1.68x10⁸ UFC/g\"}}',1,3,'2026-03-12 02:22:37','2026-03-12 20:38:42'),(19,4,'BIO-OIL-CAMPHOR','Oil with Camphor Compound',NULL,'OIL-CAMPHOR-20ML',0.00,NULL,0,1,'product-items/01KKJA431A6ZQ4FD45BMYXVVKZ.jpeg','{\"use\": \"Expectorant and Stimulant\", \"dosage\": {\"Horses and cattle\": \"10 mL to 20 mL\", \"Pigs, goats and sheep\": \"5 mL to 10 mL\"}, \"administration\": \"Intramuscular route\", \"target_animals\": \"Cattle, Horses, Sheep, Goats, Pigs\"}','{\"form\": \"Injectable Solution\", \"size\": \"10 mL and 20 mL vials\", \"category\": \"Organic Stimulants\", \"per_unit\": \"10mL\", \"composition\": {\"Camphor\": \"1.50 g\", \"Guaiacol\": \"0.25 g\", \"Clorofila\": \"0.02 g\", \"Eucaliptol\": \"0.60 g\", \"Vehicle q.s.\": \"10.0 mL\"}}',1,4,'2026-03-12 02:22:37','2026-03-12 20:39:11'),(20,4,'BIO-ORGANOVIT','Organovit',NULL,'ORGANOVIT-500ML',0.00,NULL,0,1,'product-items/01KKJA54XJJ969S4205GBKKMBE.jpeg','{\"use\": \"Stimulator of organic functions (Organic Modifier)\", \"dosage\": {\"Adult cattle\": \"10 mL\", \"Calves, sheep and goats\": \"5 mL\"}, \"administration\": \"Subcutaneous\", \"target_animals\": \"Cattle, Sheep, Goats\"}','{\"form\": \"Injectable Solution\", \"size\": \"100 mL, 250 mL and 500 mL vials\", \"category\": \"Organic Stimulants\", \"per_unit\": \"100mL\", \"composition\": {\"Glycine\": \"420.0 mg\", \"L-valine\": \"200.0 mg\", \"L-leucine\": \"210.0 mg\", \"Vitamin D\": \"2,000,000.0 UI\", \"Oleic acid\": \"375.0 mg\", \"L-tryptophan\": \"50.0 mg\", \"Vehicle q.s.\": \"100.0 mL\", \"DL-methionine\": \"210.0 mg\", \"Zinc chloride\": \"10.0 mg\", \"Copper sulfate\": \"2.0 mg\", \"Cobalt chloride\": \"13.0 mg\", \"Sodium chloride\": \"42.0 mg\", \"Potassium iodide\": \"15.0 mg\", \"Aluminum hydroxide\": \"30.0 mg\", \"Magnesium chloride\": \"210.0 mg\", \"Vitamin E (acetato)\": \"100.0 UI\", \"Sodium monoglutamate\": \"420.0 mg\", \"Calcium hypophosphite\": \"1500.0 mg\", \"L-lysine Hydrochloride\": \"1000.0 mg\", \"L-arginine hydrochloride\": \"200.0 mg\", \"L-histidine Hydrochloride\": \"210.0 mg\", \"Vitamin B12 (cyanocobalamin)\": \"5000.0 mcg\"}}',1,5,'2026-03-12 02:22:37','2026-03-12 20:39:45'),(21,4,'BIO-HIDRAFARM','HIDRAFarm',NULL,'HIDRAFARM-10G',0.00,NULL,0,1,'product-items/01KKJA61NKSQ87FGC661BGA6R2.jpeg','{\"use\": \"Hydroelectrolytic and energy replenisher\", \"dosage\": {\"Rabbits\": \"5.0 g in 1 liter of drinking water\", \"Adult cattle\": \"20.0 g in 3 liters of drinking water\", \"Adult pigs and birds\": \"2.0 g per liter or 4.0 g per kg feed\", \"Calves, young horses\": \"5.0 g in 1 liter of drinking water\", \"Adult horses, mules and donkeys\": \"40.0 g in 4 liters of drinking water\"}, \"administration\": \"Oral\", \"target_animals\": \"Cattle, Horses, Sheep, Goats, Pigs, Poultry, Rabbits\"}','{\"form\": \"Oral Powder - Milk aroma\", \"size\": \"Display with 12 sachets containing 10g each\", \"category\": \"Oral Powder Supplements\", \"per_unit\": \"per kg\", \"composition\": {\"Sodium (min)\": \"180,000 g\", \"Calcium (max)\": \"5,300,000 mg\", \"Calcium (min)\": \"4,500,000 mg\", \"Chlorine (min)\": \"400,000 g\", \"Magnesium (min)\": \"10,000 g\", \"Potassium (min)\": \"66,000 g\", \"Maltodextrin (min)\": \"170,000 g\"}}',1,6,'2026-03-12 02:22:37','2026-03-12 20:40:15'),(22,4,'BIO-FLUIDO','Fluido Biofarm',NULL,'FLUIDO-200ML',0.00,NULL,0,1,'product-items/01KKJA6P9DGVV3RDEGV29TENSF.jpeg','{\"use\": \"Anti-inflammatory and analgesic for muscular and articular pain\", \"administration\": \"Topical - moisten affected area and rub 2 to 4 minutes with gloves\", \"target_animals\": \"Cattle, Horses, Sheep, Goats, Pigs\"}','{\"form\": \"Spray - Topical use\", \"size\": \"100 mL and 200 mL vial spray\", \"category\": \"Anti-inflammatory/Analgesics\", \"per_unit\": \"100mL\", \"composition\": {\"Camphor\": \"1.0 g\", \"Menthol\": \"1.0 g\", \"Vehicle q.s.\": \"100.0 mL\", \"Methyl salicylate\": \"5.0 g\", \"Turpentine essence\": \"10.0 g\"}}',1,7,'2026-03-12 02:22:37','2026-03-12 20:40:36'),(23,4,'BIO-SOROFARM','SoroFarm',NULL,'SOROFARM-500ML',0.00,NULL,0,1,'product-items/01KKJA8KJYCBXJD3XAEA0K2A28.jpeg','{\"use\": \"Polyvitaminic + Energetic + Antitoxic\", \"dosage\": {\"Calves (subcutaneous)\": \"20 mL to 100 mL\", \"Piglets (subcutaneous)\": \"5 mL to 20 mL\", \"Adult cattle and horses\": \"1000 mL to 2000 mL\", \"Adult cattle (subcutaneous)\": \"100 mL to 300 mL\", \"Foals, calves, sheep, goats, pigs (over 3 months)\": \"500 mL\", \"Foals, calves, young sheep, goats, pigs (under 3m)\": \"20 mL to 50 mL\"}, \"administration\": \"Intravenous, subcutaneous or intraperitoneal route\", \"target_animals\": \"Cattle, Horses, Sheep, Goats, Pigs\"}','{\"form\": \"Injectable Solution\", \"size\": \"500 mL vial (with or without equipment and needle)\", \"category\": \"Organic Stimulants\", \"per_unit\": \"500mL\", \"composition\": {\"Dextrose\": \"50000.0 mg\", \"Vitamin B1\": \"20.0 mg\", \"Vitamin B2\": \"50.0 mg\", \"Vitamin B6\": \"20.0 mg\", \"Nicotinamide\": \"1200.0 mg\", \"Vehicle q.s.\": \"500.0 mL\", \"DL-methionine\": \"3000.0 mg\", \"Sodium chloride\": \"3500.0 mg\", \"Calcium chloride\": \"120.0 mg\", \"Choline chloride\": \"1500.0 mg\", \"Magnesium chloride\": \"200.0 mg\", \"Potassium chloride\": \"200.0 mg\", \"Vitamin B12 ampoule (4mL)\": \"10 mg\"}}',1,8,'2026-03-12 02:22:37','2026-03-12 20:41:39'),(24,4,'BIO-ANTITOXICO','Antitoxico Biofarm',NULL,'ANTITOXICO-100ML',0.00,NULL,0,1,'product-items/01KKJAAMC370JZWSFR43F1MGR1.jpeg','{\"use\": \"Hepatoprotector - Vitaminized Antitoxic\", \"dosage\": {\"Piglets (small animals)\": \"2 mL to 10 mL/day\", \"Cattle and horses (large animals)\": \"20 mL to 100 mL/day\", \"Calves, foals, sheep, goats, pigs (medium animals)\": \"10 mL to 30 mL/day\"}, \"administration\": \"Intramuscular or intravenous route\", \"target_animals\": \"Cattle, Horses, Sheep, Goats, Pigs\"}','{\"form\": \"Injectable Solution\", \"size\": \"20 mL, 50 mL and 100 mL vials\", \"category\": \"Antitoxics\", \"per_unit\": \"100mL\", \"composition\": {\"Glucose\": \"20.00 g\", \"Vehicle q.s.\": \"100.00 mL\", \"Choline chloride\": \"3.00 g\", \"Acetyl-DL-methionine\": \"5.00 g\", \"Riboflavin (Vit. B2)\": \"0.02 g\", \"Nicotinamide (Vit. B3)\": \"3.00 g\", \"Calcium pantothenate (Vit. B5)\": \"0.30 g\", \"Thiamine hydrochloride (Vit. B1)\": \"1.00 g\", \"Pyridoxine hydrochloride (Vit. B6)\": \"0.20 g\"}}',1,9,'2026-03-12 02:22:37','2026-03-12 20:42:45'),(25,4,'BIO-ZOOFORMIN','Zooformin',NULL,'ZOOFORMIN-100ML',0.00,NULL,0,1,'product-items/01KKJA9SK17G32Y1DXN0633PRQ.jpeg','{\"use\": \"Diuretic - Antiseptic\", \"dosage\": {\"Horses and cattle\": \"50 mL to 100 mL\", \"Sheep, goats and pigs\": \"10 mL to 30 mL\"}, \"administration\": \"Intravenous route\", \"target_animals\": \"Cattle, Horses, Sheep, Goats, Pigs\"}','{\"form\": \"Injectable Solution\", \"size\": \"50 mL and 100 mL vials\", \"category\": \"Diuretics\", \"per_unit\": \"100mL\", \"composition\": {\"Vehicle q.s.\": \"100.0 mL\", \"Anhydrous glucose\": \"25.0 g\", \"Hexamethylenetetramine\": \"20.0 g\"}}',1,10,'2026-03-12 02:22:37','2026-03-12 20:42:18'),(26,5,'ZIG-TARANTULA-D6','Tarantula Cubensis D6','تارانتولا كيوبنسيس D6','TARANTULA-D6-100ML',0.00,NULL,0,1,'product-items/01KKJAC1HJKCP3H8G01SA2VW44.jpeg','{\"dosage\": \"As per veterinary doctor instructions\", \"use_ar\": \"مستحضر هوميوباثي مصنوع من الرتيلاء الكوبي بأكمله، يستخدم في الطب البيطري لخصائصه المضادة للالتهابات وتخفيف الآلام وشفاء الجروح وخصائصه المضادة للأورام.\", \"use_en\": \"Homeopathic preparation made from the whole Cuban tarantula. Used in veterinary medicine for its anti-inflammatory, analgesic, wound-healing and antitumor properties.\", \"manufacturer\": \"ZIEGLER GmbH Homöopathika ad us. vet. - Germany\", \"administration\": \"Injectable - as per veterinary instructions\", \"target_animals\": \"Horses, Cattle, Sheep, Goats, Camels\"}','{\"form\": \"Injectable Solution - Liquid dilution\", \"size\": \"100 mL\", \"origin\": \"Made in Germany\", \"category\": \"Homeopathic\", \"composition\": {\"Tarantula cubensis D6\": \"10 g per 10 mL\"}}',1,1,'2026-03-12 02:29:26','2026-03-12 20:43:31'),(27,6,'API-EPRIMEC','Eprimec','إبريمك','EPRIMEC-500ML',0.00,NULL,0,1,'product-items/01KKJADBM8SFXS3J3KSNSQBVE9.jpeg','{\"use\": \"Drug for treatment and prevention of parasitic diseases in animals\", \"dosage\": {\"Pigs\": \"1 mL per 33 kg body weight (300 mcg/kg) intramuscularly\", \"Arctic and other foxes\": \"0.2 mL per 10 kg body weight (200 mcg/kg) subcutaneously or intramuscularly\", \"Cattle, small ruminants, horses, deer and camels\": \"1 mL per 50 kg body weight (200 mcg/kg) subcutaneously or intramuscularly\"}, \"storage\": \"+5°C to +25°C, protected from direct sunlight\", \"features\": [\"Broad-ranging action against internal and external parasites\", \"Long-term protection up to 1 month\", \"Effective against fly larvae\", \"No milk rejections\", \"Suitable for pregnant females\", \"Only 8 days of beef rejection after drug administration\"], \"shelf_life\": \"3 years from manufacture date; 28 days once opened\", \"indications\": \"Nematode diseases: dictyocausalosis, trichostrongylatosis, strongyloidosis, ascariasis, bunostomosis, telaziosis; hypodermatosis, estrosis, psoroptosis, sarcoptosis, sifunculatosis, malophagosis, blowflies and flesh flies. Horses: strongylosis, parascaridosis, oxyurosis, sarcoptosis and gastrophiliasis.\", \"manufacturer\": \"Apicenna - EN.APICENNA.RU\", \"administration\": \"Subcutaneous or intramuscular\", \"target_animals\": \"Cattle, Sheep, Goats, Horses, Deer, Camels, Pigs, Arctic foxes\"}','{\"form\": \"Injectable Solution\", \"size\": \"10 mL, 100 mL and 500 mL vials\", \"category\": \"Antiparasitic Drugs\", \"per_unit\": \"1 mL\", \"composition\": {\"Excipients\": \"up to 1 ml\", \"Eprinomectin\": \"10 mg/ml\"}}',1,1,'2026-03-12 02:30:47','2026-03-12 20:44:14'),(28,6,'API-HEPATOJECT','Hepatoject','هيباتوجيكت','HEPATOJECT-500ML',0.00,NULL,0,1,'product-items/01KKJADE8E7GN077920X0QDXM5.jpeg','{\"use\": \"For treatment of liver diseases of various etiologies in animals\", \"dosage\": {\"Course\": \"1-2 times daily for 5 to 7 days\", \"Horses\": \"50-100 mL per animal\", \"Foals, calves\": \"1 mL per 5-10 kg body weight\", \"Piglets, lambs\": \"3-5 mL per animal\", \"Cattle (adults)\": \"50-100 mL per animal\", \"Pigs, sheep (adults)\": \"10-15 mL per animal\"}, \"storage\": \"+5°C to +25°C, protected from direct sunlight\", \"features\": [\"Wide range of applications\", \"Has anti-ketosis effect\", \"Has choleretic effect\", \"Removes toxins from the body\", \"Restores liver cells\", \"Produces a rapid therapeutic effect\", \"Suitable for various animal species\", \"May be used for animals of any age\", \"Minimal milk rejection period\"], \"shelf_life\": \"3 years from manufacture date; 21 days once opened\", \"indications\": \"Treatment of acute and chronic hepatic diseases of various etiologies, normalize liver function, accelerate liver cell regeneration after endo-and exatoxicosis, somatic and infectious diseases and reduce hepatotoxic effects of other drugs.\", \"manufacturer\": \"Apicenna - EN.APICENNA.RU\", \"administration\": \"Subcutaneous, deep intramuscular or slowly intravenous\", \"target_animals\": \"Horses, Cattle, Pigs, Sheep, Piglets, Lambs, Foals, Calves\"}','{\"form\": \"Injectable Solution\", \"size\": \"20 mL, 100 mL and 500 mL vials\", \"category\": \"Drugs for Treatment and Prevention of Hepatic Diseases\", \"per_unit\": \"1 mL\", \"composition\": {\"Excipients\": \"up to 1 ml\", \"L-citrulline\": \"10 mg/ml\", \"Arginine hydrochloride\": \"40 mg/ml\", \"L-ornithine hydrochloride\": \"15 mg/ml\"}}',1,2,'2026-03-12 02:30:47','2026-03-12 20:44:17'),(29,7,'OLK-METRONIDAZOLE-25','Metronidazole 25% Powder','ميترونيدازول 25% مسحوق','METRONIDAZOLE-25-500G',0.00,NULL,0,1,'product-items/01KKJAEAE53K8AHBSMHMVHGDAE.jpeg','{\"dosage\": {\"Course\": \"10-20 days\", \"Giardiasis\": \"100 mg/kg body weight\", \"General dose\": \"40 mg (10 mg active ingredient) per 1 kg body weight twice a day\"}, \"use_ar\": \"دواء مضاد للميكروبات والطفيليات. يستخدم لعلاج الإسهال الناتج عن الكامبيلوباكتر، التهاب اللثة التقرحي، الجيارديا، داء الأميبا، داء المشعرات، والتهابات اللاهوائية.\", \"use_en\": \"Synthetic antimicrobial and antiprotozoal drug. Treatment of diarrhea caused by Campylobacter spp., ulcerous gingivitis, giardiasis, amebiasis, trichomoniasis, anaerobic infections.\", \"storage\": \"Dry, dark place at 0°C to 20°C (List B)\", \"shelf_life\": \"3 years from the date of manufacture\", \"manufacturer\": \"O.L.KAR. AgroZooVet service - Ukraine - www.agroolkar.com.ua\", \"pharmacology\": \"Active against Trichomonas spp., Gardnerella spp., Giardia spp., Entamoeba histolytica, Balantidium coli, Lamblia spp., and obligate anaerobes Bacteroides spp., Helicobacter pylori, Fusobacterium spp., Veillonela spp., Eubacterium spp., Clostridium spp., Prevotella spp., Peptococcus spp., Peptostreptococcus spp.\", \"administration\": \"Oral\", \"target_animals\": \"Dogs, Cats, Mink\", \"contraindications\": \"Hypersensitivity to the drug, pregnancy (first trimester), lactation\"}','{\"form\": \"Powder - Microcrystalline white or light yellow color\", \"size\": \"10, 50, 100, 500, 1000 g\", \"category\": \"Anthelmintic Agents\", \"per_unit\": \"1 g\", \"packaging\": \"Plastic jars, bags of polyethylene film or laminated foil\", \"composition\": {\"Metronidazole\": \"250 mg per 1 g of drug\"}}',1,1,'2026-03-12 02:32:15','2026-03-12 20:44:46');
/*!40000 ALTER TABLE `product_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name_en` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description_en` text COLLATE utf8mb4_unicode_ci,
  `description_ar` text COLLATE utf8mb4_unicode_ci,
  `main_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gallery` json DEFAULT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `brand_id` bigint unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `specifications` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_brand_id_foreign` (`brand_id`),
  CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (2,'Microcare Formulations','ميكروكير فورميولايشنز','microcare-formulations','Manufacturers of Animal Healthcare Specialities by MKG Vet - Dubai, UAE.','شركة ميكروكير متخصصة في تصنيع مستحضرات الرعاية الصحية للحيوانات.','products/main/01KKGC2TF8G6CWWD5X5CEA36RR.png','[]',NULL,NULL,1,1,NULL,'2026-03-12 02:15:10','2026-03-12 02:34:57'),(3,'Laboratorios Argos S.R.L.','لابوراتوريوس أرجوس','laboratorios-argos-srl','Laboratorios ARGOS S.R.L. is a veterinary pharmaceutical manufacturer specializing in injectable solutions for animal healthcare.','لابوراتوريوس أرجوس شركة متخصصة في تصنيع المستحضرات البيطرية القابلة للحقن للرعاية الصحية للحيوانات.','products/main/01KKGE9PDMNW9PJ2FQH83R0648.png','[]',NULL,NULL,1,2,NULL,'2026-03-12 02:19:11','2026-03-12 03:13:40'),(4,'Biofarm','بيوفارم','biofarm-tecnologia-em-veterinaria','BIOFARM - Tecnologia em veterinária. 30 years of expertise in veterinary pharmaceutical products including hormones, antibiotics, supplements and organic stimulants.','بيوفارم - شركة برازيلية متخصصة في تكنولوجيا المستحضرات البيطرية منذ 30 عامًا.','products/main/01KKGEA7Q0Y2QQNJW2KSTMM3G1.png','[]',NULL,NULL,1,3,NULL,'2026-03-12 02:22:37','2026-03-12 03:13:57'),(5,'Ziegler','زيغلر','ziegler-homoopathika-ad-us-vet','ZIEGLER - Homöopathika ad us. vet. German manufacturer of naturally proven veterinary homeopathic medicines.','زيغلر - شركة ألمانية متخصصة في تصنيع المستحضرات الهوميوباثية البيطرية الطبيعية المجربة.','products/main/01KKGEAS1RBBVT95Y5HF3JPS5A.png','[]',NULL,NULL,1,4,NULL,'2026-03-12 02:29:26','2026-03-12 03:14:15'),(6,'Apicenna','أبيسينا','apicenna-veterinary','Apicenna - Modern veterinary pharmaceutical company specializing in antiparasitic drugs and hepatic disease treatments.','أبيسينا - شركة بيطرية حديثة متخصصة في الأدوية المضادة للطفيليات وعلاج أمراض الكبد.','products/main/01KKGEBERS8HZ6YWWK3J4VGQW5.jpeg','[]',NULL,NULL,1,5,NULL,'2026-03-12 02:30:47','2026-03-12 03:14:37'),(7,'O.L.KAR. Animal Health','أو إل كار - صحة الحيوانات','olkar-animal-health','O.L.KAR. Animal Health - AgroZooVet service, manufacturer of veterinary medicines №1 in Ukraine.','أو إل كار - شركة أوكرانية رائدة في تصنيع الأدوية البيطرية.','products/main/01KKGEBVNPZ627J2KYTARHG6G4.png','[]',NULL,NULL,1,6,NULL,'2026-03-12 02:32:15','2026-03-12 03:14:51');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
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
INSERT INTO `sessions` VALUES ('aDtsJmZnDrUpWfMXJUvDXPNnncA2dl1jSJvmQRSc',1,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36','YTo4OntzOjY6Il90b2tlbiI7czo0MDoid3l0TTN1YXVLWEdoV0V1VklRWFZrMUZJRVQ3aERkaWMxNUJ1bVRCeSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jb250YWN0IjtzOjU6InJvdXRlIjtzOjEyOiJjb250YWN0LnBhZ2UiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjM6InVybCI7YTowOnt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNjk4MTE1YzY0NDRlNTE0MTdhMDE2MzM4OGI4NDMxMzk0NTE3MDg1MzI3OThiYTZiNmYxODk2N2MyZDEyNWNkYiI7czo4OiJmaWxhbWVudCI7YTowOnt9czo2OiJ0YWJsZXMiO2E6MTp7czo0MDoiOTc5MmI2ZGU1NzMxNTZlYzA0NWVhODE4ODFiZTNkM2RfY29sdW1ucyI7YTo0OntpOjA7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6MjoiaWQiO3M6NToibGFiZWwiO3M6MToiIyI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjA7fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo1OiJ0aXRsZSI7czo1OiJsYWJlbCI7czo1OiJUaXRsZSI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjE7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjA7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtOO31pOjI7YTo3OntzOjQ6InR5cGUiO3M6NjoiY29sdW1uIjtzOjQ6Im5hbWUiO3M6NDoic2x1ZyI7czo1OiJsYWJlbCI7czo0OiJTbHVnIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MzthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxNToid2hhdHNhcHBfbnVtYmVyIjtzOjU6ImxhYmVsIjtzOjg6IldoYXRzQXBwIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MDt9fX19',1773496600),('C1NLOeVxogrG6u1T72RpPwYeaYTLAR6fOc9VuYiO',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiTjhzZVk5NGU3aHBWNjk3UWhONHdPREIzTnBSY0p5ZWZRSlVkWFRxcyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jb250YWN0IjtzOjU6InJvdXRlIjtzOjEyOiJjb250YWN0LnBhZ2UiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1773521317),('Sz4ggq029qPk70k6S3hAXFix67l3Zaf5SXLxYOK3',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiR1lReDZDeTFidk82M00xWXZtb2JZZXREWjdQb1lDUTBVSVV6WTZuOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1773554539);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'site_name','Sobek','general','2026-03-03 15:15:57','2026-03-03 15:15:57'),(2,'site_name_en','Sobek','general','2026-03-03 15:15:57','2026-03-03 15:15:57'),(3,'site_name_ar','سوبيك','general','2026-03-03 15:15:57','2026-03-03 15:15:57'),(4,'site_email','info@mkg.ae','contact','2026-03-03 15:15:57','2026-03-05 04:12:33'),(5,'site_phone','+971502089250','contact','2026-03-03 15:15:57','2026-03-13 15:24:14'),(6,'whatsapp_number','+971502089250','contact','2026-03-03 15:15:57','2026-03-13 15:24:14'),(7,'site_address','Dubai – Al Ain Road, Blue Wave Tower – Office 52, Dubai, AE','contact','2026-03-03 15:15:57','2026-03-05 04:12:33'),(8,'site_address_en','Cairo, Egypt','contact','2026-03-03 15:15:57','2026-03-03 15:15:57'),(9,'site_address_ar','القاهرة، مصر','contact','2026-03-03 15:15:57','2026-03-03 15:15:57'),(10,'facebook_url','https://www.instagram.com/mkg_vet?igsh=MXVidGVldzFpYWppeQ%3D%3D&utm_source=qr','social','2026-03-03 15:15:57','2026-03-13 15:24:30'),(11,'instagram_url','https://www.instagram.com/mkg_vet?igsh=MXVidGVldzFpYWppeQ%3D%3D&utm_source=qr','social','2026-03-03 15:15:57','2026-03-13 15:26:15'),(12,'meta_title','Sobek — Tractors & Parts','seo','2026-03-03 15:15:57','2026-03-03 15:15:57'),(13,'meta_description','Agricultural & Industrial Tractors and Spare Parts','seo','2026-03-03 15:15:57','2026-03-03 15:15:57'),(14,'meta_title_en',NULL,'seo','2026-03-03 15:15:57','2026-03-05 03:22:28'),(15,'meta_description_en',NULL,'seo','2026-03-03 15:15:57','2026-03-05 03:22:28'),(16,'meta_title_ar',NULL,'seo','2026-03-03 15:15:57','2026-03-05 03:22:28'),(17,'meta_description_ar',NULL,'seo','2026-03-03 15:15:57','2026-03-05 03:22:28'),(18,'hero_video_type','url','hero','2026-03-03 15:15:57','2026-03-04 02:07:20'),(19,'hero_title','Welcome to <span class=\"text-gold-500\">Sobek</span>','hero','2026-03-03 15:15:57','2026-03-03 15:15:57'),(20,'hero_subtitle','Your trusted source for Agricultural & Industrial Tractors and Spare Parts','hero','2026-03-03 15:15:57','2026-03-03 15:15:57'),(21,'hero_title_en','<h2 class=\"text-2xl font-semibold\">   A great visit with our partner factory    <span class=\"text-gold-500\">PVS Group of Companies (Microcare Formulation)</span> </h2>','hero','2026-03-03 15:15:57','2026-03-12 20:46:58'),(22,'hero_subtitle_en',NULL,'hero','2026-03-03 15:15:57','2026-03-05 03:27:24'),(23,'hero_title_ar','مرحباً بك في <span class=\"text-gold-500\">KMG</span>','hero','2026-03-03 15:15:57','2026-03-03 15:37:00'),(24,'hero_subtitle_ar',NULL,'hero','2026-03-03 15:15:57','2026-03-05 03:27:24'),(25,'header_tagline_en',NULL,'header','2026-03-03 15:15:57','2026-03-03 15:43:53'),(26,'header_tagline_ar',NULL,'header','2026-03-03 15:15:57','2026-03-03 15:43:53'),(27,'header_bg_scrolled','#ffffff','header','2026-03-03 15:15:57','2026-03-03 15:15:57'),(28,'header_text_scrolled','#0a1a1a','header','2026-03-03 15:15:57','2026-03-03 15:15:57'),(29,'header_bg_default','transparent','header','2026-03-03 15:15:57','2026-03-03 15:15:57'),(30,'header_accent_color','#7cd5fe','header','2026-03-03 15:15:57','2026-03-03 15:40:08'),(31,'primary_color','#7cd5fe','general','2026-03-03 15:31:59','2026-03-03 15:31:59'),(32,'secondary_color','#7cd5fe','general','2026-03-03 15:31:59','2026-03-03 15:32:11'),(33,'header_logo','branding/01KKP81EGYAWCHNNGAY5HNXK6M.png','header','2026-03-03 15:31:59','2026-03-14 09:19:45'),(34,'meta_keywords',NULL,'seo','2026-03-03 15:31:59','2026-03-03 15:31:59'),(35,'hero_video_url','https://www.youtube.com/watch?v=x9C0TsDedQo','hero','2026-03-04 02:07:20','2026-03-05 02:14:40');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spare_part_categories`
--

DROP TABLE IF EXISTS `spare_part_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `spare_part_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `spare_part_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spare_part_categories`
--

LOCK TABLES `spare_part_categories` WRITE;
/*!40000 ALTER TABLE `spare_part_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `spare_part_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spare_part_tractor_model`
--

DROP TABLE IF EXISTS `spare_part_tractor_model`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `spare_part_tractor_model` (
  `spare_part_id` bigint unsigned NOT NULL,
  `tractor_model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`spare_part_id`,`tractor_model_id`),
  KEY `spare_part_tractor_model_tractor_model_id_foreign` (`tractor_model_id`),
  CONSTRAINT `spare_part_tractor_model_spare_part_id_foreign` FOREIGN KEY (`spare_part_id`) REFERENCES `spare_parts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `spare_part_tractor_model_tractor_model_id_foreign` FOREIGN KEY (`tractor_model_id`) REFERENCES `tractor_models` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spare_part_tractor_model`
--

LOCK TABLES `spare_part_tractor_model` WRITE;
/*!40000 ALTER TABLE `spare_part_tractor_model` DISABLE KEYS */;
/*!40000 ALTER TABLE `spare_part_tractor_model` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spare_parts`
--

DROP TABLE IF EXISTS `spare_parts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `spare_parts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `spare_part_category_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `part_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `stock` int unsigned NOT NULL DEFAULT '0',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `spare_parts_slug_unique` (`slug`),
  UNIQUE KEY `spare_parts_part_number_unique` (`part_number`),
  KEY `spare_parts_spare_part_category_id_foreign` (`spare_part_category_id`),
  CONSTRAINT `spare_parts_spare_part_category_id_foreign` FOREIGN KEY (`spare_part_category_id`) REFERENCES `spare_part_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spare_parts`
--

LOCK TABLES `spare_parts` WRITE;
/*!40000 ALTER TABLE `spare_parts` DISABLE KEYS */;
/*!40000 ALTER TABLE `spare_parts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `specification_groups`
--

DROP TABLE IF EXISTS `specification_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `specification_groups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tractor_model_id` bigint unsigned NOT NULL,
  `group_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `specification_groups_tractor_model_id_foreign` (`tractor_model_id`),
  CONSTRAINT `specification_groups_tractor_model_id_foreign` FOREIGN KEY (`tractor_model_id`) REFERENCES `tractor_models` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `specification_groups`
--

LOCK TABLES `specification_groups` WRITE;
/*!40000 ALTER TABLE `specification_groups` DISABLE KEYS */;
/*!40000 ALTER TABLE `specification_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `specification_items`
--

DROP TABLE IF EXISTS `specification_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `specification_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `specification_group_id` bigint unsigned NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `specification_items_specification_group_id_foreign` (`specification_group_id`),
  CONSTRAINT `specification_items_specification_group_id_foreign` FOREIGN KEY (`specification_group_id`) REFERENCES `specification_groups` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `specification_items`
--

LOCK TABLES `specification_items` WRITE;
/*!40000 ALTER TABLE `specification_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `specification_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `specification_values`
--

DROP TABLE IF EXISTS `specification_values`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `specification_values` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tractor_model_id` bigint unsigned NOT NULL,
  `specification_item_id` bigint unsigned NOT NULL,
  `tractor_variant_id` bigint unsigned DEFAULT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value_max` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unit` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `specification_values_specification_item_id_foreign` (`specification_item_id`),
  KEY `specification_values_tractor_variant_id_foreign` (`tractor_variant_id`),
  KEY `specification_values_tractor_model_id_foreign` (`tractor_model_id`),
  CONSTRAINT `specification_values_specification_item_id_foreign` FOREIGN KEY (`specification_item_id`) REFERENCES `specification_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `specification_values_tractor_model_id_foreign` FOREIGN KEY (`tractor_model_id`) REFERENCES `tractor_models` (`id`) ON DELETE CASCADE,
  CONSTRAINT `specification_values_tractor_variant_id_foreign` FOREIGN KEY (`tractor_variant_id`) REFERENCES `tractor_variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `specification_values`
--

LOCK TABLES `specification_values` WRITE;
/*!40000 ALTER TABLE `specification_values` DISABLE KEYS */;
/*!40000 ALTER TABLE `specification_values` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tractor_images`
--

DROP TABLE IF EXISTS `tractor_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tractor_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tractor_model_id` bigint unsigned NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alt_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tractor_images_tractor_model_id_foreign` (`tractor_model_id`),
  CONSTRAINT `tractor_images_tractor_model_id_foreign` FOREIGN KEY (`tractor_model_id`) REFERENCES `tractor_models` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tractor_images`
--

LOCK TABLES `tractor_images` WRITE;
/*!40000 ALTER TABLE `tractor_images` DISABLE KEYS */;
/*!40000 ALTER TABLE `tractor_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tractor_models`
--

DROP TABLE IF EXISTS `tractor_models`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tractor_models` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tractor_type_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `horsepower` int unsigned DEFAULT NULL,
  `engine` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `description_en` longtext COLLATE utf8mb4_unicode_ci,
  `description_ar` longtext COLLATE utf8mb4_unicode_ci,
  `year` year DEFAULT NULL,
  `specifications` json DEFAULT NULL,
  `brochure_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `whatsapp_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value_label` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value_label_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value_label_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value_max_label` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value_max_label_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value_max_label_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value_unit_label` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value_unit_label_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value_unit_label_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title_en` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title_ar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `meta_description_en` text COLLATE utf8mb4_unicode_ci,
  `meta_description_ar` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tractor_models_slug_unique` (`slug`),
  KEY `tractor_models_tractor_type_id_foreign` (`tractor_type_id`),
  CONSTRAINT `tractor_models_tractor_type_id_foreign` FOREIGN KEY (`tractor_type_id`) REFERENCES `tractor_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tractor_models`
--

LOCK TABLES `tractor_models` WRITE;
/*!40000 ALTER TABLE `tractor_models` DISABLE KEYS */;
/*!40000 ALTER TABLE `tractor_models` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tractor_requests`
--

DROP TABLE IF EXISTS `tractor_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tractor_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `tractor_model_id` bigint unsigned NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tractor_requests_order_id_foreign` (`order_id`),
  KEY `tractor_requests_tractor_model_id_foreign` (`tractor_model_id`),
  CONSTRAINT `tractor_requests_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tractor_requests_tractor_model_id_foreign` FOREIGN KEY (`tractor_model_id`) REFERENCES `tractor_models` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tractor_requests`
--

LOCK TABLES `tractor_requests` WRITE;
/*!40000 ALTER TABLE `tractor_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `tractor_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tractor_types`
--

DROP TABLE IF EXISTS `tractor_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tractor_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `brand_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tractor_types_slug_unique` (`slug`),
  KEY `tractor_types_brand_id_foreign` (`brand_id`),
  CONSTRAINT `tractor_types_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tractor_types`
--

LOCK TABLES `tractor_types` WRITE;
/*!40000 ALTER TABLE `tractor_types` DISABLE KEYS */;
/*!40000 ALTER TABLE `tractor_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tractor_variants`
--

DROP TABLE IF EXISTS `tractor_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tractor_variants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tractor_model_id` bigint unsigned NOT NULL,
  `brand_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `horsepower` int DEFAULT NULL,
  `year` int DEFAULT NULL,
  `price` decimal(12,2) DEFAULT NULL,
  `specs` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tractor_variants_tractor_model_id_foreign` (`tractor_model_id`),
  KEY `tractor_variants_brand_id_foreign` (`brand_id`),
  CONSTRAINT `tractor_variants_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tractor_variants_tractor_model_id_foreign` FOREIGN KEY (`tractor_model_id`) REFERENCES `tractor_models` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tractor_variants`
--

LOCK TABLES `tractor_variants` WRITE;
/*!40000 ALTER TABLE `tractor_variants` DISABLE KEYS */;
/*!40000 ALTER TABLE `tractor_variants` ENABLE KEYS */;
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
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Sobek Admin','admin@sobek.com',NULL,'$2y$12$G576iVkJXrNgwLSIH3gNqeHJX4DFEcT1NW3RHFPRHsuX1ikPqCwoG',0,'eMHv6Rxsise502hPTzuOOBAIWWhS02rK0cFVTVaAWLTOtySrIzO016KFA1SK','2026-03-03 15:15:57','2026-03-03 15:15:57');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-03-15 10:06:33
