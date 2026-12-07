/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: ev_sarj_db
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
-- Table structure for table `bildirim_kayitlari`
--

DROP TABLE IF EXISTS `bildirim_kayitlari`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bildirim_kayitlari` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `surucu_id` bigint(20) unsigned NOT NULL,
  `sarj_islemi_id` bigint(20) unsigned NOT NULL,
  `kanal` varchar(30) NOT NULL,
  `mesaj` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bildirim_kayitlari_surucu_id_foreign` (`surucu_id`),
  KEY `bildirim_kayitlari_sarj_islemi_id_foreign` (`sarj_islemi_id`),
  CONSTRAINT `bildirim_kayitlari_sarj_islemi_id_foreign` FOREIGN KEY (`sarj_islemi_id`) REFERENCES `sarj_islemleri` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bildirim_kayitlari_surucu_id_foreign` FOREIGN KEY (`surucu_id`) REFERENCES `suruculer` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bildirim_kayitlari`
--

LOCK TABLES `bildirim_kayitlari` WRITE;
/*!40000 ALTER TABLE `bildirim_kayitlari` DISABLE KEYS */;
INSERT INTO `bildirim_kayitlari` VALUES
(1,1,1,'arac_ekrani','[ARAÇ EKRANI - Tesla Model Y Long Range] DC-SUPER-01 ünitesinde 30 kWh enerji yüklendi (330 TL). Kalan bakiye: 770 TL. İyi yolculuklar!','2026-12-07 13:49:06','2026-12-07 13:49:06'),
(2,2,2,'mobil','[MOBİL UYGULAMA] Sayın Mert Deniz Kopuz, Škoda Enyaq Coupé RS aracınız için 25 kWh şarj tamamlandı. Kesilen: 175 TL | Kalan Bakiye: 575 TL.','2026-12-07 13:49:06','2026-12-07 13:49:06'),
(3,1,3,'arac_ekrani','[ARAÇ EKRANI - Tesla Model Y Long Range] DC-SUPER-01 ünitesinde 30 kWh enerji yüklendi (210 TL). Kalan bakiye: 560 TL. İyi yolculuklar!','2026-12-07 14:46:24','2026-12-07 14:46:24'),
(4,1,4,'arac_ekrani','[ARAÇ EKRANI - Tesla Model Y Long Range] DC-SUPER-01 ünitesinde 30 kWh enerji yüklendi (330 TL). Kalan bakiye: 230 TL. İyi yolculuklar!','2026-12-07 14:49:32','2026-12-07 14:49:32'),
(5,1,5,'arac_ekrani','[ARAÇ EKRANI - Tesla Model Y Long Range] DC-SUPER-01 ünitesinde 30 kWh enerji yüklendi (330 TL). Kalan bakiye: 150 TL. İyi yolculuklar!','2026-12-07 17:15:03','2026-12-07 17:15:03'),
(6,1,6,'arac_ekrani','[ARAÇ EKRANI - Tesla Model Y Long Range] DC-SUPER-01 ünitesinde 1 kWh enerji yüklendi (7 TL). Kalan bakiye: 143 TL. İyi yolculuklar!','2026-12-07 17:22:10','2026-12-07 17:22:10'),
(7,1,7,'arac_ekrani','[ARAÇ EKRANI - Tesla Model Y Long Range] DC-SUPER-01 ünitesinde 1 kWh enerji yüklendi (11 TL). Kalan bakiye: 132 TL. İyi yolculuklar!','2026-12-07 17:22:22','2026-12-07 17:22:22');
/*!40000 ALTER TABLE `bildirim_kayitlari` ENABLE KEYS */;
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
  `expiration` bigint(20) NOT NULL,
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
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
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
  `attempts` smallint(5) unsigned NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
(4,'2026_12_07_124858_create_suruculer_table',1),
(5,'2026_12_07_125323_create_sarj_islemleri_table',1),
(6,'2026_12_07_125629_create_bildirim_kayitlari_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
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
-- Table structure for table `sarj_islemleri`
--

DROP TABLE IF EXISTS `sarj_islemleri`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sarj_islemleri` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `surucu_id` bigint(20) unsigned NOT NULL,
  `tarife_tipi` varchar(30) NOT NULL,
  `enerji_kwh` decimal(8,2) NOT NULL,
  `birim_fiyat` decimal(8,2) NOT NULL,
  `toplam_tutar` decimal(10,2) NOT NULL,
  `istasyon_kodu` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sarj_islemleri_surucu_id_foreign` (`surucu_id`),
  CONSTRAINT `sarj_islemleri_surucu_id_foreign` FOREIGN KEY (`surucu_id`) REFERENCES `suruculer` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sarj_islemleri`
--

LOCK TABLES `sarj_islemleri` WRITE;
/*!40000 ALTER TABLE `sarj_islemleri` DISABLE KEYS */;
INSERT INTO `sarj_islemleri` VALUES
(1,1,'hizli',30.00,11.00,330.00,'DC-SUPER-01','2026-12-07 13:49:06','2026-12-07 13:49:06'),
(2,2,'standart',25.00,7.00,175.00,'AC-AVM-03','2026-12-07 13:49:06','2026-12-07 13:49:06'),
(3,1,'standart',30.00,7.00,210.00,'DC-SUPER-01','2026-12-07 14:46:24','2026-12-07 14:46:24'),
(4,1,'hizli',30.00,11.00,330.00,'DC-SUPER-01','2026-12-07 14:49:32','2026-12-07 14:49:32'),
(5,1,'hizli',30.00,11.00,330.00,'DC-SUPER-01','2026-12-07 17:15:03','2026-12-07 17:15:03'),
(6,1,'standart',1.00,7.00,7.00,'DC-SUPER-01','2026-12-07 17:22:10','2026-12-07 17:22:10'),
(7,1,'hizli',1.00,11.00,11.00,'DC-SUPER-01','2026-12-07 17:22:22','2026-12-07 17:22:22');
/*!40000 ALTER TABLE `sarj_islemleri` ENABLE KEYS */;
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suruculer`
--

DROP TABLE IF EXISTS `suruculer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `suruculer` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ad_soyad` varchar(100) NOT NULL,
  `plaka` varchar(20) NOT NULL,
  `arac_modeli` varchar(100) NOT NULL,
  `bakiye` decimal(10,2) NOT NULL DEFAULT 0.00,
  `bildirim_tercihi` varchar(30) NOT NULL DEFAULT 'arac_ekrani',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `suruculer_plaka_unique` (`plaka`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suruculer`
--

LOCK TABLES `suruculer` WRITE;
/*!40000 ALTER TABLE `suruculer` DISABLE KEYS */;
INSERT INTO `suruculer` VALUES
(1,'Ali Emre Ünal','34 PJ 2899','Tesla Model Y Long Range',132.00,'arac_ekrani','2026-12-07 13:49:06','2026-12-07 17:22:22'),
(2,'Mert Deniz Kopuz','34 SKD 412','Škoda Enyaq Coupé RS',575.00,'mobil','2026-12-07 13:49:06','2026-12-07 13:49:06'),
(3,'Oğuz Asil','06 TSL 303','Tesla Model 3 Highland',420.00,'sms','2026-12-07 13:49:06','2026-12-07 13:49:06'),
(4,'Ziya Eren Yılmaz','35 ELR 108','Škoda Elroq 85',140.00,'arac_ekrani','2026-12-07 13:49:06','2026-12-07 13:49:06');
/*!40000 ALTER TABLE `suruculer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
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
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-07 23:22:43
