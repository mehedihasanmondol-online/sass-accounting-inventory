-- mysqldump-php https://github.com/ifsnop/mysqldump-php
--
-- Host: localhost	Database: accounting_inventory
-- ------------------------------------------------------
-- Server version 	5.5.5-10.1.33-MariaDB
-- Date: Mon, 14 Feb 2022 12:54:43 +0600

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `accesses`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `accesses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL,
  `type_option` varchar(250) DEFAULT NULL,
  `value` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `type` (`type`)
) ENGINE=InnoDB AUTO_INCREMENT=129 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accesses`
--

LOCK TABLES `accesses` WRITE;
/*!40000 ALTER TABLE `accesses` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accesses` VALUES (1,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','95',1,'0000-00-00 00:00:00'),(2,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','96',1,'0000-00-00 00:00:00'),(3,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','142',1,'0000-00-00 00:00:00'),(4,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','97',1,'0000-00-00 00:00:00'),(5,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','98',1,'0000-00-00 00:00:00'),(6,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','120',1,'0000-00-00 00:00:00'),(7,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','119',1,'0000-00-00 00:00:00'),(8,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','126',1,'0000-00-00 00:00:00'),(9,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','168',1,'0000-00-00 00:00:00'),(10,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','42',1,'0000-00-00 00:00:00'),(11,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','115',1,'0000-00-00 00:00:00'),(12,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','116',1,'0000-00-00 00:00:00'),(13,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','157',1,'0000-00-00 00:00:00'),(14,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','161',1,'0000-00-00 00:00:00'),(15,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','160',1,'0000-00-00 00:00:00'),(16,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','174',1,'0000-00-00 00:00:00'),(17,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','175',1,'0000-00-00 00:00:00'),(18,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','162',1,'0000-00-00 00:00:00'),(19,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','34',1,'0000-00-00 00:00:00'),(20,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','158',1,'0000-00-00 00:00:00'),(21,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','102',1,'0000-00-00 00:00:00'),(22,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','164',1,'0000-00-00 00:00:00'),(23,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','100',1,'0000-00-00 00:00:00'),(24,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','38',1,'0000-00-00 00:00:00'),(25,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','23',1,'0000-00-00 00:00:00'),(26,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','13',1,'0000-00-00 00:00:00'),(27,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','152',1,'0000-00-00 00:00:00'),(28,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','155',1,'0000-00-00 00:00:00'),(29,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','7',1,'0000-00-00 00:00:00'),(30,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','72',1,'0000-00-00 00:00:00'),(31,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','171',1,'0000-00-00 00:00:00'),(32,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','170',1,'0000-00-00 00:00:00'),(33,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','173',1,'0000-00-00 00:00:00'),(34,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','105',1,'0000-00-00 00:00:00'),(35,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','107',1,'0000-00-00 00:00:00'),(36,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','144',1,'0000-00-00 00:00:00'),(37,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','106',1,'0000-00-00 00:00:00'),(38,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','75',1,'0000-00-00 00:00:00'),(39,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','76',1,'0000-00-00 00:00:00'),(40,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','74',1,'0000-00-00 00:00:00'),(41,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','83',1,'0000-00-00 00:00:00'),(42,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','84',1,'0000-00-00 00:00:00'),(43,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','124',1,'0000-00-00 00:00:00'),(44,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','156',1,'0000-00-00 00:00:00'),(45,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','111',1,'0000-00-00 00:00:00'),(46,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','143',1,'0000-00-00 00:00:00'),(47,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','112',1,'0000-00-00 00:00:00'),(48,'001000000000100000000110000000001000000000000000000000000000000000','access_menu','admin','33',1,'0000-00-00 00:00:00'),(49,'001000000000100000000110000000001000000000000000000000000000000000','permission_branch','admin','026000000000100000000110000000001000000000000000000000000000000000',1,'0000-00-00 00:00:00'),(50,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','1',1,'0000-00-00 00:00:00'),(51,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','2',1,'0000-00-00 00:00:00'),(52,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3',1,'0000-00-00 00:00:00'),(53,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','300211',1,'0000-00-00 00:00:00'),(54,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003111',1,'0000-00-00 00:00:00'),(55,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003112',1,'0000-00-00 00:00:00'),(56,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003113',1,'0000-00-00 00:00:00'),(57,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003114',1,'0000-00-00 00:00:00'),(58,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003117',1,'0000-00-00 00:00:00'),(59,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003118',1,'0000-00-00 00:00:00'),(60,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003119',1,'0000-00-00 00:00:00'),(61,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3002121',1,'0000-00-00 00:00:00'),(62,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30031211',1,'0000-00-00 00:00:00'),(63,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','300213',1,'0000-00-00 00:00:00'),(64,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003131',1,'0000-00-00 00:00:00'),(65,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','300212',1,'0000-00-00 00:00:00'),(66,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003121',1,'0000-00-00 00:00:00'),(67,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003123',1,'0000-00-00 00:00:00'),(68,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003127',1,'0000-00-00 00:00:00'),(69,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003129',1,'0000-00-00 00:00:00'),(70,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','300214',1,'0000-00-00 00:00:00'),(71,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003141',1,'0000-00-00 00:00:00'),(72,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003143',1,'0000-00-00 00:00:00'),(73,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003147',1,'0000-00-00 00:00:00'),(74,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003149',1,'0000-00-00 00:00:00'),(75,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','300215',1,'0000-00-00 00:00:00'),(76,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003151',1,'0000-00-00 00:00:00'),(77,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003153',1,'0000-00-00 00:00:00'),(78,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003157',1,'0000-00-00 00:00:00'),(79,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30011',1,'0000-00-00 00:00:00'),(80,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','300226',1,'0000-00-00 00:00:00'),(81,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003261',1,'0000-00-00 00:00:00'),(82,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003263',1,'0000-00-00 00:00:00'),(83,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003265',1,'0000-00-00 00:00:00'),(84,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003267',1,'0000-00-00 00:00:00'),(85,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003269',1,'0000-00-00 00:00:00'),(86,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','300227',1,'0000-00-00 00:00:00'),(87,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003271',1,'0000-00-00 00:00:00'),(88,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003273',1,'0000-00-00 00:00:00'),(89,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003277',1,'0000-00-00 00:00:00'),(90,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003279',1,'0000-00-00 00:00:00'),(91,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','300228',1,'0000-00-00 00:00:00'),(92,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003281',1,'0000-00-00 00:00:00'),(93,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003283',1,'0000-00-00 00:00:00'),(94,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3003287',1,'0000-00-00 00:00:00'),(95,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3002210',1,'0000-00-00 00:00:00'),(96,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30032101',1,'0000-00-00 00:00:00'),(97,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30032103',1,'0000-00-00 00:00:00'),(98,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30032107',1,'0000-00-00 00:00:00'),(99,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30012',1,'0000-00-00 00:00:00'),(100,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3002515',1,'0000-00-00 00:00:00'),(101,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035151',1,'0000-00-00 00:00:00'),(102,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035153',1,'0000-00-00 00:00:00'),(103,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035157',1,'0000-00-00 00:00:00'),(104,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035159',1,'0000-00-00 00:00:00'),(105,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3002516',1,'0000-00-00 00:00:00'),(106,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035161',1,'0000-00-00 00:00:00'),(107,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035163',1,'0000-00-00 00:00:00'),(108,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035167',1,'0000-00-00 00:00:00'),(109,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035169',1,'0000-00-00 00:00:00'),(110,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3002529',1,'0000-00-00 00:00:00'),(111,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035291',1,'0000-00-00 00:00:00'),(112,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035293',1,'0000-00-00 00:00:00'),(113,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035297',1,'0000-00-00 00:00:00'),(114,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035299',1,'0000-00-00 00:00:00'),(115,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3002530',1,'0000-00-00 00:00:00'),(116,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035301',1,'0000-00-00 00:00:00'),(117,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035303',1,'0000-00-00 00:00:00'),(118,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035307',1,'0000-00-00 00:00:00'),(119,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035309',1,'0000-00-00 00:00:00'),(120,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3002526',1,'0000-00-00 00:00:00'),(121,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035261',1,'0000-00-00 00:00:00'),(122,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035263',1,'0000-00-00 00:00:00'),(123,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30035267',1,'0000-00-00 00:00:00'),(124,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30015',1,'0000-00-00 00:00:00'),(125,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','3002828',1,'0000-00-00 00:00:00'),(126,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30038281',1,'0000-00-00 00:00:00'),(127,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30038287',1,'0000-00-00 00:00:00'),(128,'001000000000100000000110000000001000000000000000000000000000000000','permission_part','admin','30018',1,'0000-00-00 00:00:00');
/*!40000 ALTER TABLE `accesses` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accesses` with 128 row(s)
--

--
-- Table structure for table `accounts`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `accounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_id` varchar(250) DEFAULT NULL,
  `document_id` varchar(250) DEFAULT NULL,
  `source_id` varchar(250) DEFAULT NULL,
  `amount` decimal(25,10) NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `ending_balance_calculate` int(11) NOT NULL,
  `transaction_method` varchar(250) DEFAULT NULL,
  `account_id` varchar(250) DEFAULT NULL,
  `description` text NOT NULL,
  `subjective_amount` decimal(25,10) NOT NULL COMMENT 'its means. how many transaction amount for this account amount',
  `advance_source_id` varchar(100) NOT NULL DEFAULT '',
  `transaction_type` varchar(50) NOT NULL DEFAULT '',
  `document_element_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_id` (`document_id`),
  KEY `source_id` (`source_id`),
  KEY `branch_id` (`branch_id`),
  KEY `account_source` (`account_id`),
  KEY `time` (`time`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts`
--

LOCK TABLES `accounts` WRITE;
/*!40000 ALTER TABLE `accounts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts` VALUES (1,'026000000000100000000110000000001000000000000000000000000000000000','009000000088800000000110000000011000000000000000000000000000000016','',55.0000000000,1,'2022-02-13 23:11:28',0,'accural','14','Voucher item Office rent',0.0000000000,'14','credit',5168),(2,'026000000000100000000110000000001000000000000000000000000000000000','009000000088900000000110000000011000000000000000000000000000000016','',50.0000000000,1,'2022-02-13 23:12:36',0,'accural','14','Voucher item Office rent',0.0000000000,'14','credit',5168);
/*!40000 ALTER TABLE `accounts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts` with 2 row(s)
--

--
-- Table structure for table `accounts_default_map`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `accounts_default_map` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `secondary_account_id` int(11) NOT NULL,
  `document_type_option_id` int(11) NOT NULL,
  `accounts_head_map_id` int(11) NOT NULL,
  `business_type_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `secondary_account_id` (`secondary_account_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_default_map`
--

LOCK TABLES `accounts_default_map` WRITE;
/*!40000 ALTER TABLE `accounts_default_map` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `accounts_default_map` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_default_map` with 0 row(s)
--

--
-- Table structure for table `accounts_ending_balances`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `accounts_ending_balances` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `source_id` varchar(250) DEFAULT NULL,
  `account_id` varchar(250) DEFAULT NULL,
  `amount` decimal(25,10) NOT NULL,
  `time` datetime NOT NULL,
  `branch_id` varchar(250) DEFAULT NULL,
  `transaction_method` varchar(100) NOT NULL DEFAULT '',
  `document_source_wise_total` text,
  `total_debit` decimal(25,10) NOT NULL,
  `total_credit` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `source_id` (`source_id`),
  KEY `account_id` (`account_id`),
  KEY `time` (`time`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_ending_balances`
--

LOCK TABLES `accounts_ending_balances` WRITE;
/*!40000 ALTER TABLE `accounts_ending_balances` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_ending_balances` VALUES (1,'','14',-105.0000000000,'2022-02-13 23:12:36','026000000000100000000110000000001000000000000000000000000000000000','accural',NULL,0.0000000000,105.0000000000),(2,'','14',-105.0000000000,'2022-02-13 23:12:36','','accural',NULL,0.0000000000,105.0000000000),(3,'','14',0.0000000000,'2022-02-13 00:00:01','026000000000100000000110000000001000000000000000000000000000000000','cash_equivalent',NULL,0.0000000000,0.0000000000),(4,'','14',0.0000000000,'2022-02-13 00:00:01','026000000000100000000110000000001000000000000000000000000000000000','cash',NULL,0.0000000000,0.0000000000),(5,'','14',0.0000000000,'2022-02-13 00:00:01','','cash_equivalent',NULL,0.0000000000,0.0000000000),(6,'','14',0.0000000000,'2022-02-13 00:00:01','','cash',NULL,0.0000000000,0.0000000000);
/*!40000 ALTER TABLE `accounts_ending_balances` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_ending_balances` with 6 row(s)
--

--
-- Table structure for table `accounts_head_map`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `accounts_head_map` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `account_id` int(11) NOT NULL,
  `document_type_option_id` int(11) NOT NULL,
  `document_element_id` int(11) NOT NULL,
  `business_type_id` int(11) NOT NULL,
  `transaction_method` varchar(40) NOT NULL DEFAULT '',
  `transaction_type` varchar(10) NOT NULL DEFAULT '',
  `adjustment_account_id` int(11) NOT NULL,
  `adjustment_transaction_type` varchar(10) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `business_type_id` (`business_type_id`),
  KEY `account_id` (`account_id`),
  KEY `document_type_id` (`document_type_option_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_head_map`
--

LOCK TABLES `accounts_head_map` WRITE;
/*!40000 ALTER TABLE `accounts_head_map` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `accounts_head_map` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_head_map` with 0 row(s)
--

--
-- Table structure for table `accounts_heads`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `accounts_heads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `secondary_account_id` int(11) NOT NULL,
  `business_type_id` int(11) NOT NULL,
  `name` varchar(200) DEFAULT '',
  `description` text NOT NULL,
  `icon` text NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `bank_type` varchar(100) NOT NULL DEFAULT '',
  `balance` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `secondary_account_id` (`secondary_account_id`),
  KEY `business_type_id` (`business_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_heads`
--

LOCK TABLES `accounts_heads` WRITE;
/*!40000 ALTER TABLE `accounts_heads` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_heads` VALUES (1,1,1,'Accounts recevable','dd','','2022-02-13 12:58:29',1,'',0.0000000000),(2,2,1,'Accounts payable','','','2022-02-12 15:37:54',1,'',0.0000000000),(3,3,1,'CAsh','','','2022-02-12 15:38:13',1,'cash',0.0000000000),(4,4,1,'Sales','','','2022-02-12 15:38:58',1,'',0.0000000000),(5,5,1,'t1','','','2022-02-13 12:08:50',2,'',0.0000000000),(6,3,1,'Bkash','','','2022-02-13 12:12:22',1,'mobile_bank',0.0000000000),(7,3,1,'Sonali bank','','','2022-02-13 12:14:12',1,'bank',0.0000000000),(8,3,1,'ddd','','','2022-02-13 12:16:59',1,'bank',0.0000000000),(9,3,1,'rerr','','','2022-02-13 12:17:35',1,'',0.0000000000),(10,3,1,'sdfdfdf','','','2022-02-13 12:18:21',1,'cash',0.0000000000),(11,3,1,'eeeeee','','','2022-02-13 12:18:38',1,'bank',0.0000000000),(12,3,1,'Rupali bank','','','2022-02-13 12:57:16',1,'bank',0.0000000000),(13,3,1,'Rocket','','','2022-02-13 12:57:38',1,'mobile_bank',0.0000000000),(14,8,1,'Office rent','','','2022-02-13 22:31:24',1,'',0.0000000000);
/*!40000 ALTER TABLE `accounts_heads` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_heads` with 14 row(s)
--

--
-- Table structure for table `accounts_last_updates`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `accounts_last_updates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `account_id` int(11) NOT NULL,
  `branch_id` varchar(200) NOT NULL DEFAULT '',
  `source_id` varchar(100) NOT NULL DEFAULT '',
  `accural_balance` decimal(25,10) NOT NULL,
  `cash_equivalent_balance` decimal(25,10) NOT NULL,
  `cash_balance` decimal(25,10) NOT NULL,
  `total_accural_balance_credit` decimal(25,10) NOT NULL,
  `total_cash_equivalent_balance_credit` decimal(25,10) NOT NULL,
  `total_cash_balance_credit` decimal(25,10) NOT NULL,
  `total_accural_balance_debit` decimal(25,10) NOT NULL,
  `total_cash_equivalent_balance_debit` decimal(25,10) NOT NULL,
  `total_cash_balance_debit` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `account_id` (`account_id`),
  KEY `branch_id` (`branch_id`),
  KEY `source_id` (`source_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_last_updates`
--

LOCK TABLES `accounts_last_updates` WRITE;
/*!40000 ALTER TABLE `accounts_last_updates` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_last_updates` VALUES (1,14,'026000000000100000000110000000001000000000000000000000000000000000','',-105.0000000000,0.0000000000,0.0000000000,105.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000),(2,14,'','',-105.0000000000,0.0000000000,0.0000000000,105.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000);
/*!40000 ALTER TABLE `accounts_last_updates` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_last_updates` with 2 row(s)
--

--
-- Table structure for table `accounts_mask`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `accounts_mask` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `accounts_id` int(11) NOT NULL,
  `business_type_id` int(11) NOT NULL,
  `mask` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `business_type_id` (`business_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_mask`
--

LOCK TABLES `accounts_mask` WRITE;
/*!40000 ALTER TABLE `accounts_mask` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_mask` VALUES (1,3,1,'bank_cash');
/*!40000 ALTER TABLE `accounts_mask` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_mask` with 1 row(s)
--

--
-- Table structure for table `accounts_report_templates`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `accounts_report_templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `template` varchar(250) NOT NULL DEFAULT '',
  `accounts_id` int(11) NOT NULL,
  `business_type_id` int(11) NOT NULL,
  `mask` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `business_type_id` (`business_type_id`),
  KEY `template` (`template`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_report_templates`
--

LOCK TABLES `accounts_report_templates` WRITE;
/*!40000 ALTER TABLE `accounts_report_templates` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_report_templates` VALUES (1,'voucher_accounts',8,1,'payment');
/*!40000 ALTER TABLE `accounts_report_templates` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_report_templates` with 1 row(s)
--

--
-- Table structure for table `activities`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(250) DEFAULT NULL,
  `affected_id` varchar(250) DEFAULT NULL,
  `table_name` varchar(100) NOT NULL,
  `device` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `description` text,
  `link` text NOT NULL,
  `action` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `time` (`time`),
  KEY `user_id` (`user_id`),
  KEY `affected_id` (`affected_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activities`
--

LOCK TABLES `activities` WRITE;
/*!40000 ALTER TABLE `activities` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `activities` VALUES (1,'000000000000400000000000000000000000000000000000000000000000000000','009000000088800000000110000000011000000000000000000000000000000016','receipts','1','2022-02-13 23:11:28','Transactions Expense added. #TE111124','receipt/payment/009000000088800000000110000000011000000000000000000000000000000016','add'),(2,'000000000000400000000000000000000000000000000000000000000000000000','009000000088900000000110000000011000000000000000000000000000000016','receipts','1','2022-02-13 23:12:36','Transactions Expense added. #TE111125','receipt/payment/009000000088900000000110000000011000000000000000000000000000000016','add');
/*!40000 ALTER TABLE `activities` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `activities` with 2 row(s)
--

--
-- Table structure for table `admins`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(70) NOT NULL DEFAULT '',
  `second_contact` varchar(20) NOT NULL DEFAULT '',
  `joining_date` date NOT NULL,
  `basic_salary` float NOT NULL,
  `designation` int(11) NOT NULL,
  `blood_group` int(11) NOT NULL,
  `address` text NOT NULL,
  `active` int(11) NOT NULL,
  `maximum_device_allow` int(11) NOT NULL,
  `nid` text NOT NULL,
  `signature` text NOT NULL,
  `login_schedule_switch` int(11) NOT NULL,
  `signature_switch` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `login_schedule` text NOT NULL,
  `tag` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `admins` VALUES (1,'001000000000100000000110000000001000000000000000000000000000000000','','2022-02-13',1000,6,8,'Dhaka',1,1,'static/app/assets/img/default/no-image.png','static/app/assets/img/default/no-image.png',0,0,'2022-02-13 12:41:38','\"\"',7);
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `admins` with 1 row(s)
--

--
-- Table structure for table `authorize_tokens`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `authorize_tokens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `token` varchar(250) DEFAULT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `expire` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `authorize_tokens`
--

LOCK TABLES `authorize_tokens` WRITE;
/*!40000 ALTER TABLE `authorize_tokens` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `authorize_tokens` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `authorize_tokens` with 0 row(s)
--

--
-- Table structure for table `bank_cash_increments`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bank_cash_increments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `bank_id` int(11) NOT NULL,
  `amount` decimal(25,10) NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_id` (`document_id`),
  KEY `bank_id` (`bank_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bank_cash_increments`
--

LOCK TABLES `bank_cash_increments` WRITE;
/*!40000 ALTER TABLE `bank_cash_increments` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `bank_cash_increments` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `bank_cash_increments` with 0 row(s)
--

--
-- Table structure for table `bank_cashes`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bank_cashes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bank_id` varchar(250) DEFAULT NULL,
  `name` text,
  `account_number` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL,
  `description` text,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `balance` decimal(25,10) NOT NULL,
  `source` varchar(250) DEFAULT NULL COMMENT 'customer or vendor user id',
  PRIMARY KEY (`id`),
  KEY `bank_id` (`bank_id`),
  KEY `source` (`source`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bank_cashes`
--

LOCK TABLES `bank_cashes` WRITE;
/*!40000 ALTER TABLE `bank_cashes` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `bank_cashes` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `bank_cashes` with 0 row(s)
--

--
-- Table structure for table `bill_damage_out_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bill_damage_out_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `unit_id` (`unit_id`),
  KEY `document_id` (`document_id`),
  KEY `branch_item_id` (`branch_item_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bill_damage_out_items`
--

LOCK TABLES `bill_damage_out_items` WRITE;
/*!40000 ALTER TABLE `bill_damage_out_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `bill_damage_out_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `bill_damage_out_items` with 0 row(s)
--

--
-- Table structure for table `bill_damage_outs`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bill_damage_outs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `grand_total` decimal(25,10) NOT NULL,
  `net_payable_amount` decimal(25,10) NOT NULL,
  `issue_date` datetime NOT NULL,
  `note` text,
  `memo_number` varchar(250) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `memo_number` (`memo_number`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bill_damage_outs`
--

LOCK TABLES `bill_damage_outs` WRITE;
/*!40000 ALTER TABLE `bill_damage_outs` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `bill_damage_outs` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `bill_damage_outs` with 0 row(s)
--

--
-- Table structure for table `bill_purchase_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bill_purchase_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `labor_cost` decimal(25,10) NOT NULL,
  `labor_cost_amount` decimal(25,10) NOT NULL,
  `labor_cost_type` varchar(250) DEFAULT NULL,
  `commission` decimal(25,10) NOT NULL,
  `commission_amount` decimal(25,10) NOT NULL,
  `commission_type` varchar(250) DEFAULT NULL,
  `vat` decimal(25,10) NOT NULL,
  `vat_amount` decimal(25,10) NOT NULL,
  `vat_type` varchar(250) DEFAULT NULL,
  `grand_line_total` decimal(25,10) NOT NULL,
  `rate_per_unit` decimal(25,10) NOT NULL,
  `distribution_amount` decimal(25,10) NOT NULL COMMENT 'distribution quantity  as this line unit id/not default unit',
  `return_quantity` decimal(25,10) NOT NULL,
  `tax_account_id` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `unit_id` (`unit_id`),
  KEY `document_id` (`document_id`),
  KEY `branch_item_id` (`branch_item_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bill_purchase_items`
--

LOCK TABLES `bill_purchase_items` WRITE;
/*!40000 ALTER TABLE `bill_purchase_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `bill_purchase_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `bill_purchase_items` with 0 row(s)
--

--
-- Table structure for table `bill_purchase_return_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bill_purchase_return_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `branch_item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `remark` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`),
  KEY `item_id` (`branch_item_id`),
  KEY `unit_id` (`unit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bill_purchase_return_items`
--

LOCK TABLES `bill_purchase_return_items` WRITE;
/*!40000 ALTER TABLE `bill_purchase_return_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `bill_purchase_return_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `bill_purchase_return_items` with 0 row(s)
--

--
-- Table structure for table `bill_purchase_returns`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bill_purchase_returns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `document_id_of` varchar(100) NOT NULL DEFAULT '',
  `issue_date` datetime NOT NULL,
  `net_payable_amount` decimal(25,10) NOT NULL,
  `round_amount` decimal(25,10) NOT NULL,
  `policy_reduce` decimal(25,10) NOT NULL,
  `total_fine` decimal(25,10) NOT NULL,
  `note` text,
  `grand_total` decimal(25,10) NOT NULL,
  `total_policy_reduce` decimal(25,10) NOT NULL,
  `total_paid_amount` decimal(25,10) NOT NULL,
  `paid_amount_of_root` decimal(25,10) NOT NULL COMMENT 'Total paid amount of this root document invoice or bill',
  `payment_modes` text,
  `bank_reconciliation` int(11) NOT NULL,
  `bank_reconciliation_type` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`),
  KEY `document_id_of` (`document_id_of`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bill_purchase_returns`
--

LOCK TABLES `bill_purchase_returns` WRITE;
/*!40000 ALTER TABLE `bill_purchase_returns` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `bill_purchase_returns` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `bill_purchase_returns` with 0 row(s)
--

--
-- Table structure for table `bill_purchases`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bill_purchases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `grand_total` decimal(25,10) NOT NULL,
  `actual_total_price` decimal(25,10) NOT NULL,
  `total_vat` decimal(25,10) NOT NULL,
  `total_labor_cost` decimal(25,10) NOT NULL,
  `total_transport_cost` decimal(25,10) NOT NULL,
  `total_commission` decimal(25,10) NOT NULL,
  `net_payable_amount` decimal(25,10) NOT NULL,
  `round_amount` decimal(25,10) NOT NULL,
  `issue_date` datetime NOT NULL,
  `due_day` varchar(250) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `note` text,
  `discount` decimal(25,10) NOT NULL,
  `discount_type` varchar(250) DEFAULT NULL,
  `flat_discount` decimal(25,10) NOT NULL,
  `total_paid_amount` decimal(25,10) NOT NULL,
  `total_return_amount` decimal(25,10) NOT NULL,
  `payment_modes` text,
  `bank_reconciliation` int(11) NOT NULL,
  `bank_reconciliation_type` varchar(250) DEFAULT NULL,
  `notify_date` date NOT NULL,
  `memo_number` varchar(250) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `memo_number` (`memo_number`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bill_purchases`
--

LOCK TABLES `bill_purchases` WRITE;
/*!40000 ALTER TABLE `bill_purchases` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `bill_purchases` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `bill_purchases` with 0 row(s)
--

--
-- Table structure for table `bill_transfer_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bill_transfer_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `grand_line_total` decimal(25,10) NOT NULL,
  `rate_per_unit` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `unit_id` (`unit_id`),
  KEY `document_id` (`document_id`),
  KEY `branch_item_id` (`branch_item_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bill_transfer_items`
--

LOCK TABLES `bill_transfer_items` WRITE;
/*!40000 ALTER TABLE `bill_transfer_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `bill_transfer_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `bill_transfer_items` with 0 row(s)
--

--
-- Table structure for table `bill_transfers`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bill_transfers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `grand_total` decimal(25,10) NOT NULL,
  `actual_total_price` decimal(25,10) NOT NULL,
  `total_labor_cost` decimal(25,10) NOT NULL,
  `total_transport_cost` decimal(25,10) NOT NULL,
  `net_payable_amount` decimal(25,10) NOT NULL,
  `issue_date` datetime NOT NULL,
  `note` text,
  `memo_number` varchar(250) NOT NULL,
  `receive_document_id` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `memo_number` (`memo_number`),
  KEY `document_id` (`document_id`),
  KEY `receive_document_id` (`receive_document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bill_transfers`
--

LOCK TABLES `bill_transfers` WRITE;
/*!40000 ALTER TABLE `bill_transfers` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `bill_transfers` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `bill_transfers` with 0 row(s)
--

--
-- Table structure for table `branch_bank_cashes`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branch_bank_cashes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_id` varchar(250) DEFAULT NULL,
  `bank_id` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_id` (`branch_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_bank_cashes`
--

LOCK TABLES `branch_bank_cashes` WRITE;
/*!40000 ALTER TABLE `branch_bank_cashes` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `branch_bank_cashes` VALUES (1,'026000000000100000000110000000001000000000000000000000000000000000','3',1,'2022-02-13 10:21:41');
/*!40000 ALTER TABLE `branch_bank_cashes` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `branch_bank_cashes` with 1 row(s)
--

--
-- Table structure for table `branch_item_increments`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branch_item_increments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_item_id` varchar(250) DEFAULT NULL,
  `quantity` decimal(25,10) NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `flat_quantity` decimal(25,10) NOT NULL,
  `time` datetime NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `branch_item_id` (`branch_item_id`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_item_increments`
--

LOCK TABLES `branch_item_increments` WRITE;
/*!40000 ALTER TABLE `branch_item_increments` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `branch_item_increments` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `branch_item_increments` with 0 row(s)
--

--
-- Table structure for table `branch_item_sizes`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branch_item_sizes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `item_size_id` int(11) NOT NULL,
  `item_id` varchar(100) NOT NULL DEFAULT '',
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `stock` decimal(25,10) NOT NULL,
  `branch_id` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`),
  KEY `branch_item_id` (`branch_item_id`),
  KEY `branch_item_size_id` (`branch_item_size_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_item_sizes`
--

LOCK TABLES `branch_item_sizes` WRITE;
/*!40000 ALTER TABLE `branch_item_sizes` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `branch_item_sizes` VALUES (1,'027000000000100000000110000000001000000000000000000000000000000001',1,'004000000000100000000110000000001000000000000000000000000000000000','2022-02-13 09:13:09',1,'015000000000100000000110000000001004000000000100000000110000000001',0.0000000000,'026000000000100000000110000000001000000000000000000000000000000000');
/*!40000 ALTER TABLE `branch_item_sizes` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `branch_item_sizes` with 1 row(s)
--

--
-- Table structure for table `branch_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branch_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `branch_item_id` varchar(250) DEFAULT NULL,
  `stock` decimal(25,10) NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `average_rate` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_id` (`branch_id`),
  KEY `branch_item_id` (`branch_item_id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_items`
--

LOCK TABLES `branch_items` WRITE;
/*!40000 ALTER TABLE `branch_items` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `branch_items` VALUES (1,'026000000000100000000110000000001000000000000000000000000000000000','004000000000100000000110000000001000000000000000000000000000000000','015000000000100000000110000000001004000000000100000000110000000001',0.0000000000,'2022-02-13 09:13:09',1,0.0000000000);
/*!40000 ALTER TABLE `branch_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `branch_items` with 1 row(s)
--

--
-- Table structure for table `branches`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_id` varchar(250) DEFAULT NULL,
  `member_id` varchar(250) DEFAULT NULL,
  `name` text,
  `contact_number` varchar(250) DEFAULT NULL,
  `country` varchar(250) DEFAULT NULL,
  `post_code` varchar(250) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `web_address` varchar(250) DEFAULT NULL,
  `address` text,
  `since` varchar(250) DEFAULT NULL,
  `number_of_employee` varchar(250) DEFAULT NULL,
  `banner` text,
  `logo` text,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `recurring_service_cron_date` date NOT NULL,
  `service_notification_cron_date` date NOT NULL,
  `due_notification_cron_date` date NOT NULL,
  `incharge_person` varchar(250) DEFAULT NULL,
  `type` varchar(200) NOT NULL DEFAULT '',
  `banner_switch` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_id` (`branch_id`),
  KEY `member_id` (`member_id`),
  KEY `type` (`type`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branches`
--

LOCK TABLES `branches` WRITE;
/*!40000 ALTER TABLE `branches` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `branches` VALUES (1,'026000000000100000000110000000001000000000000000000000000000000000','O1111','Office 1','','','','','','Dhaka','','','static/app/assets/img/default/banner-long.jpg','static/app/assets/img/default/logo.png','2022-02-13 09:10:40',1,'0000-00-00','0000-00-00','0000-00-00','','office',1);
/*!40000 ALTER TABLE `branches` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `branches` with 1 row(s)
--

--
-- Table structure for table `business_categories`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `business_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(250) DEFAULT NULL,
  `settings` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `stock_category` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `business_categories`
--

LOCK TABLES `business_categories` WRITE;
/*!40000 ALTER TABLE `business_categories` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `business_categories` VALUES (1,'Trading','',1,'2022-02-12 15:36:36',0);
/*!40000 ALTER TABLE `business_categories` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `business_categories` with 1 row(s)
--

--
-- Table structure for table `checked_documents`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `checked_documents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(100) NOT NULL DEFAULT '',
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `status` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `document_id` (`document_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `checked_documents`
--

LOCK TABLES `checked_documents` WRITE;
/*!40000 ALTER TABLE `checked_documents` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `checked_documents` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `checked_documents` with 0 row(s)
--

--
-- Table structure for table `cron_reports`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cron_reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(250) DEFAULT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `report` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `short_message` text,
  `solutioner` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cron_type` (`type`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cron_reports`
--

LOCK TABLES `cron_reports` WRITE;
/*!40000 ALTER TABLE `cron_reports` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `cron_reports` VALUES (1,'ending_balance_update',NULL,1,'{\"errors\":[],\"messages\":[],\"data\":[],\"status\":1,\"limit\":500,\"last_sl\":0,\"current_date\":\"2022-02-14 12:31:32\",\"search_date\":\"2022-02-13\"}',1,'2022-02-14 12:31:32','Done',''),(2,'ending_balance_update',NULL,1,'{\"errors\":[],\"messages\":[],\"data\":[],\"status\":1,\"limit\":500,\"last_sl\":0,\"current_date\":\"2022-02-14 12:33:54\",\"search_date\":\"2022-02-13\"}',1,'2022-02-14 12:33:54','Done',''),(3,'ending_balance_update',NULL,1,'{\"errors\":[],\"messages\":[],\"data\":[],\"status\":1,\"limit\":500,\"last_sl\":0,\"current_date\":\"2022-02-14 12:37:31\",\"search_date\":\"2022-02-13\"}',1,'2022-02-14 12:37:31','Done',''),(4,'ending_balance_update',NULL,1,'{\"errors\":[],\"messages\":[],\"data\":[],\"status\":1,\"limit\":500,\"last_sl\":0,\"current_date\":\"2022-02-14 12:43:48\",\"search_date\":\"2022-02-13\"}',1,'2022-02-14 12:43:48','Done',''),(5,'ending_balance_update',NULL,1,'{\"errors\":[],\"messages\":[],\"data\":[],\"status\":1,\"limit\":500,\"last_sl\":0,\"current_date\":\"2022-02-14 12:44:43\",\"search_date\":\"2022-02-13\"}',1,'2022-02-14 12:44:43','Done','');
/*!40000 ALTER TABLE `cron_reports` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `cron_reports` with 5 row(s)
--

--
-- Table structure for table `customer_conversation`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_conversation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(250) NOT NULL DEFAULT '',
  `message` text NOT NULL,
  `sender` varchar(250) NOT NULL DEFAULT '',
  `receiver` varchar(250) NOT NULL DEFAULT '',
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `message_category` varchar(250) NOT NULL DEFAULT '',
  `seen` int(11) NOT NULL,
  `file` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `title` (`title`),
  KEY `sender` (`sender`),
  KEY `receiver` (`receiver`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_conversation`
--

LOCK TABLES `customer_conversation` WRITE;
/*!40000 ALTER TABLE `customer_conversation` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `customer_conversation` VALUES (1,'SI1111295','<p>Invoice Created of SI1111295 at Royal Gold Pvt. Ltd.</p>','009000000085400000000110000000011000000000000000000000000000000001','012000000000100000000110000000001000000000000000000000000000000000','2022-02-13 09:13:32',1,'notify',0,''),(2,'SI1111296','<p>Invoice Created of SI1111296 at Royal Gold Pvt. Ltd.</p>','009000000085500000000110000000011000000000000000000000000000000001','012000000000100000000110000000001000000000000000000000000000000000','2022-02-13 09:17:30',1,'notify',0,''),(3,'SI1111296','<p>Invoice Payment Reminder Royal Gold Pvt. Ltd.&nbsp;&nbsp; Unpaid&nbsp; SI1111296</p>','009000000085500000000110000000011000000000000000000000000000000001','012000000000100000000110000000001000000000000000000000000000000000','2022-02-13 15:03:11',1,'notify',0,''),(4,'SI1111297','<p>Invoice Created of SI1111297 at Royal Gold Pvt. Ltd.</p>','009000000086400000000110000000011000000000000000000000000000000001','012000000000100000000110000000001000000000000000000000000000000000','2022-02-13 22:27:20',1,'notify',0,''),(5,'SI1111298','<p>Invoice Created of SI1111298 at Royal Gold Pvt. Ltd.</p>','009000000086500000000110000000011000000000000000000000000000000001','012000000000100000000110000000001000000000000000000000000000000000','2022-02-13 22:27:49',1,'notify',0,''),(6,'SI1111298','<p>Invoice Payment Reminder Royal Gold Pvt. Ltd.&nbsp;&nbsp; Unpaid&nbsp; SI1111298</p>','009000000086500000000110000000011000000000000000000000000000000001','012000000000100000000110000000001000000000000000000000000000000000','2022-02-13 22:27:56',1,'notify',0,'');
/*!40000 ALTER TABLE `customer_conversation` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `customer_conversation` with 6 row(s)
--

--
-- Table structure for table `customer_conversation_bulk`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_conversation_bulk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(250) NOT NULL DEFAULT '',
  `sender` varchar(250) NOT NULL DEFAULT '',
  `total_customer` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `message` text NOT NULL,
  `total_seen` int(11) NOT NULL,
  `total_push_pull_delivered` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_conversation_bulk`
--

LOCK TABLES `customer_conversation_bulk` WRITE;
/*!40000 ALTER TABLE `customer_conversation_bulk` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `customer_conversation_bulk` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `customer_conversation_bulk` with 0 row(s)
--

--
-- Table structure for table `customer_conversation_pairs`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_conversation_pairs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `owner` varchar(250) NOT NULL DEFAULT '',
  `peer` varchar(250) NOT NULL DEFAULT '',
  `title` varchar(250) NOT NULL DEFAULT '',
  `last_time` datetime NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `owner` (`owner`),
  KEY `title` (`title`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_conversation_pairs`
--

LOCK TABLES `customer_conversation_pairs` WRITE;
/*!40000 ALTER TABLE `customer_conversation_pairs` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `customer_conversation_pairs` VALUES (1,'009000000085400000000110000000011000000000000000000000000000000001','012000000000100000000110000000001000000000000000000000000000000000','SI1111295','2022-02-13 09:13:32','0000-00-00 00:00:00',0),(2,'012000000000100000000110000000001000000000000000000000000000000000','009000000085400000000110000000011000000000000000000000000000000001','SI1111295','2022-02-13 09:13:32','0000-00-00 00:00:00',0),(3,'009000000085500000000110000000011000000000000000000000000000000001','012000000000100000000110000000001000000000000000000000000000000000','SI1111296','2022-02-13 15:03:11','0000-00-00 00:00:00',0),(4,'012000000000100000000110000000001000000000000000000000000000000000','009000000085500000000110000000011000000000000000000000000000000001','SI1111296','2022-02-13 15:03:11','0000-00-00 00:00:00',0),(5,'009000000086400000000110000000011000000000000000000000000000000001','012000000000100000000110000000001000000000000000000000000000000000','SI1111297','2022-02-13 22:27:20','0000-00-00 00:00:00',0),(6,'012000000000100000000110000000001000000000000000000000000000000000','009000000086400000000110000000011000000000000000000000000000000001','SI1111297','2022-02-13 22:27:20','0000-00-00 00:00:00',0),(7,'009000000086500000000110000000011000000000000000000000000000000001','012000000000100000000110000000001000000000000000000000000000000000','SI1111298','2022-02-13 22:27:56','0000-00-00 00:00:00',0),(8,'012000000000100000000110000000001000000000000000000000000000000000','009000000086500000000110000000011000000000000000000000000000000001','SI1111298','2022-02-13 22:27:56','0000-00-00 00:00:00',0);
/*!40000 ALTER TABLE `customer_conversation_pairs` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `customer_conversation_pairs` with 8 row(s)
--

--
-- Table structure for table `customers`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(70) NOT NULL DEFAULT '',
  `bangla_name` text NOT NULL,
  `address` text NOT NULL,
  `address_in_english` text NOT NULL,
  `contact_person` varchar(250) NOT NULL DEFAULT '',
  `location` int(11) NOT NULL,
  `second_contact` varchar(20) NOT NULL DEFAULT '',
  `active` int(11) NOT NULL,
  `sale_person` varchar(70) NOT NULL DEFAULT '',
  `time` datetime NOT NULL,
  `balance` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `customers` VALUES (1,'012000000000100000000110000000001000000000000000000000000000000000','','bagon','undefined','Shift student',0,'',1,'','2022-02-13 09:11:18',0.0000000000);
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `customers` with 1 row(s)
--

--
-- Table structure for table `delete_reasons`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `delete_reasons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(250) DEFAULT NULL,
  `reason` text NOT NULL,
  `table_name` varchar(250) DEFAULT NULL,
  `affected_id` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `delete_type` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delete_reasons`
--

LOCK TABLES `delete_reasons` WRITE;
/*!40000 ALTER TABLE `delete_reasons` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `delete_reasons` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `delete_reasons` with 0 row(s)
--

--
-- Table structure for table `devices`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `devices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(250) DEFAULT NULL,
  `ip` varchar(250) DEFAULT NULL,
  `device_info` text,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `name` varchar(250) DEFAULT NULL,
  `brand_name` varchar(250) DEFAULT NULL,
  `model_number` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL,
  `version` varchar(250) DEFAULT NULL,
  `platform` varchar(250) DEFAULT NULL,
  `client_type` varchar(250) DEFAULT NULL,
  `client_name` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `ip` (`ip`),
  KEY `type` (`type`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `devices`
--

LOCK TABLES `devices` WRITE;
/*!40000 ALTER TABLE `devices` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `devices` VALUES (1,'000000000000400000000000000000000000000000000000000000000000000000','127.0.0.1','','2022-02-12 15:24:06',1,'Windows','','','desktop','10','x64','browser','Firefox'),(2,'001000000000100000000110000000001000000000000000000000000000000000','127.0.0.1','','2022-02-13 12:48:01',1,'Windows','','','desktop','10','x64','browser','Firefox');
/*!40000 ALTER TABLE `devices` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `devices` with 2 row(s)
--

--
-- Table structure for table `document_base_stocks`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `document_base_stocks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_id` varchar(100) NOT NULL DEFAULT '',
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `stock` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_item_id` (`branch_item_id`),
  KEY `document_id` (`document_id`),
  KEY `branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_base_stocks`
--

LOCK TABLES `document_base_stocks` WRITE;
/*!40000 ALTER TABLE `document_base_stocks` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `document_base_stocks` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `document_base_stocks` with 0 row(s)
--

--
-- Table structure for table `document_coordinators`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `document_coordinators` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `coordinator` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `coordinator` (`coordinator`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_coordinators`
--

LOCK TABLES `document_coordinators` WRITE;
/*!40000 ALTER TABLE `document_coordinators` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `document_coordinators` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `document_coordinators` with 0 row(s)
--

--
-- Table structure for table `document_element_transactions`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `document_element_transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_id` varchar(100) NOT NULL DEFAULT '',
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `document_type_option_id` varchar(100) NOT NULL DEFAULT '',
  `business_category_type` varchar(50) NOT NULL DEFAULT '',
  `document_element_id` int(11) NOT NULL,
  `secondary_alternate_account_id` int(11) NOT NULL,
  `source` varchar(100) NOT NULL DEFAULT '',
  `advance_source` varchar(100) NOT NULL DEFAULT '',
  `amount` decimal(25,10) NOT NULL,
  `description` text NOT NULL,
  `subjective_amount` decimal(25,10) NOT NULL,
  `time` datetime NOT NULL,
  `tag` varchar(50) NOT NULL DEFAULT '' COMMENT 'its will be cash,cash_equivalent',
  PRIMARY KEY (`id`),
  KEY `branch_id` (`branch_id`),
  KEY `document_id` (`document_id`),
  KEY `time` (`time`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_element_transactions`
--

LOCK TABLES `document_element_transactions` WRITE;
/*!40000 ALTER TABLE `document_element_transactions` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `document_element_transactions` VALUES (1,'026000000000100000000110000000001000000000000000000000000000000000','009000000088800000000110000000011000000000000000000000000000000016','16','finance',5168,14,'','14',55.0000000000,'Voucher item Office rent',0.0000000000,'2022-02-13 23:11:28',''),(2,'026000000000100000000110000000001000000000000000000000000000000000','009000000088900000000110000000011000000000000000000000000000000016','16','finance',5168,14,'','14',50.0000000000,'Voucher item Office rent',0.0000000000,'2022-02-13 23:12:36','');
/*!40000 ALTER TABLE `document_element_transactions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `document_element_transactions` with 2 row(s)
--

--
-- Table structure for table `document_elements_in_accounts`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `document_elements_in_accounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_type_option_id` int(11) NOT NULL,
  `document_element_id` int(11) NOT NULL,
  `accounts_id` int(11) NOT NULL,
  `business_type_id` int(11) NOT NULL,
  `account_selection_type` varchar(50) NOT NULL DEFAULT '' COMMENT 'secondary_account/accounts_head',
  `transaction_method` varchar(50) NOT NULL DEFAULT '',
  `transaction_type` varchar(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `business_type_id` (`business_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_elements_in_accounts`
--

LOCK TABLES `document_elements_in_accounts` WRITE;
/*!40000 ALTER TABLE `document_elements_in_accounts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `document_elements_in_accounts` VALUES (31,1,4,1,1,'accounts_head','accural','debit'),(32,1,4,4,1,'accounts_head','accural','credit'),(33,1,5,3,1,'secondary_account','cash_equivalent','debit'),(34,1,5,4,1,'accounts_head','cash_equivalent','credit'),(35,1,5,3,1,'secondary_account','accural','debit'),(36,1,5,1,1,'accounts_head','accural','credit'),(37,6,26,2,1,'accounts_head','accural','credit'),(38,16,5168,8,1,'secondary_account','accural','credit');
/*!40000 ALTER TABLE `document_elements_in_accounts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `document_elements_in_accounts` with 8 row(s)
--

--
-- Table structure for table `document_helpers`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `document_helpers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(250) DEFAULT NULL,
  `document_type` varchar(250) DEFAULT NULL,
  `document_type_option` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL,
  `value` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_helpers`
--

LOCK TABLES `document_helpers` WRITE;
/*!40000 ALTER TABLE `document_helpers` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `document_helpers` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `document_helpers` with 0 row(s)
--

--
-- Table structure for table `documents`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `documents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_id` varchar(250) DEFAULT NULL,
  `document_id` varchar(250) DEFAULT NULL,
  `type` int(11) NOT NULL,
  `type_option` int(11) NOT NULL,
  `member_id` varchar(250) DEFAULT NULL,
  `receiver_id` varchar(100) NOT NULL DEFAULT '',
  `creator_id` varchar(100) NOT NULL DEFAULT '',
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `payment_status` int(11) NOT NULL,
  `delivery_status` int(11) NOT NULL,
  `requisition_status` int(11) NOT NULL,
  `check_status` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_id` (`document_id`),
  KEY `branch_id` (`branch_id`),
  KEY `type_option` (`type_option`),
  KEY `time` (`time`),
  KEY `member_id` (`member_id`),
  KEY `receiver_id` (`receiver_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documents`
--

LOCK TABLES `documents` WRITE;
/*!40000 ALTER TABLE `documents` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `documents` VALUES (1,'026000000000100000000110000000001000000000000000000000000000000000','009000000088800000000110000000011000000000000000000000000000000016',5,16,'TE111124','','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 23:11:28',1,0,0,0,0),(2,'026000000000100000000110000000001000000000000000000000000000000000','009000000088900000000110000000011000000000000000000000000000000016',5,16,'TE111125','','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 23:12:36',1,0,0,0,0);
/*!40000 ALTER TABLE `documents` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `documents` with 2 row(s)
--

--
-- Table structure for table `invoice_delivery_challan_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_delivery_challan_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(250) DEFAULT NULL,
  `rate` decimal(25,10) NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `return_quantity` decimal(25,10) NOT NULL,
  `bonus_quantity` decimal(25,10) NOT NULL,
  `change_in_line_total` decimal(25,10) NOT NULL,
  `change_out_line_total` decimal(25,10) NOT NULL,
  `change_balance` decimal(25,10) NOT NULL,
  `change_in_quantity` decimal(25,10) NOT NULL,
  `change_out_quantity` decimal(25,10) NOT NULL,
  `invoice_bonus_quantity_available` int(11) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`),
  KEY `item_id` (`branch_item_id`),
  KEY `unit_id` (`unit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_delivery_challan_items`
--

LOCK TABLES `invoice_delivery_challan_items` WRITE;
/*!40000 ALTER TABLE `invoice_delivery_challan_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_delivery_challan_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_delivery_challan_items` with 0 row(s)
--

--
-- Table structure for table `invoice_delivery_challans`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_delivery_challans` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `document_id_of` varchar(100) NOT NULL DEFAULT '',
  `change_in_total` decimal(25,10) NOT NULL,
  `change_out_total` decimal(25,10) NOT NULL,
  `change_balance` decimal(25,10) NOT NULL,
  `issue_date` datetime NOT NULL,
  `total_amount` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`),
  KEY `document_row_id_of` (`document_id_of`),
  KEY `issue_date` (`issue_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_delivery_challans`
--

LOCK TABLES `invoice_delivery_challans` WRITE;
/*!40000 ALTER TABLE `invoice_delivery_challans` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_delivery_challans` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_delivery_challans` with 0 row(s)
--

--
-- Table structure for table `invoice_delivery_change_in_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_delivery_change_in_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `challan_id` varchar(100) NOT NULL,
  `branch_item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `flat_rate` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`),
  KEY `item_id` (`branch_item_id`),
  KEY `challan_id` (`challan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_delivery_change_in_items`
--

LOCK TABLES `invoice_delivery_change_in_items` WRITE;
/*!40000 ALTER TABLE `invoice_delivery_change_in_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_delivery_change_in_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_delivery_change_in_items` with 0 row(s)
--

--
-- Table structure for table `invoice_delivery_change_out_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_delivery_change_out_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `challan_id` varchar(100) NOT NULL,
  `branch_item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `rate` decimal(25,10) NOT NULL,
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `flat_rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`),
  KEY `item_id` (`branch_item_id`),
  KEY `unit_id` (`unit_id`),
  KEY `challan_id` (`challan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_delivery_change_out_items`
--

LOCK TABLES `invoice_delivery_change_out_items` WRITE;
/*!40000 ALTER TABLE `invoice_delivery_change_out_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_delivery_change_out_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_delivery_change_out_items` with 0 row(s)
--

--
-- Table structure for table `invoice_delivery_changes`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_delivery_changes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `change_in_total` decimal(25,10) NOT NULL,
  `change_out_total` decimal(25,10) NOT NULL,
  `grand_total` decimal(25,10) NOT NULL,
  `net_payable_amount` decimal(25,10) NOT NULL,
  `round_amount` decimal(25,10) NOT NULL,
  `note` text NOT NULL,
  `total_paid_amount` decimal(25,10) NOT NULL,
  `issue_date` datetime NOT NULL,
  `bank_reconciliation` int(11) NOT NULL,
  `payment_amount` decimal(25,10) NOT NULL,
  `payment_type` varchar(100) NOT NULL DEFAULT '' COMMENT 'payment,collection',
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_delivery_changes`
--

LOCK TABLES `invoice_delivery_changes` WRITE;
/*!40000 ALTER TABLE `invoice_delivery_changes` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_delivery_changes` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_delivery_changes` with 0 row(s)
--

--
-- Table structure for table `invoice_draft_sale_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_draft_sale_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `flat_rate` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `labor_cost` decimal(25,10) NOT NULL,
  `labor_cost_amount` decimal(25,10) NOT NULL,
  `labor_cost_type` varchar(250) DEFAULT NULL,
  `commission` decimal(25,10) NOT NULL,
  `commission_amount` decimal(25,10) NOT NULL,
  `commission_type` varchar(250) DEFAULT NULL,
  `vat` decimal(25,10) NOT NULL,
  `flat_vat` decimal(25,10) NOT NULL,
  `vat_type` varchar(250) DEFAULT NULL,
  `grand_line_total` decimal(25,10) NOT NULL,
  `rate_per_unit` decimal(25,10) NOT NULL,
  `distribution_amount` decimal(25,10) NOT NULL COMMENT 'distribution quantity  as this line unit id/not default unit',
  `return_quantity` decimal(25,10) NOT NULL,
  `delivered_quantity` decimal(25,10) NOT NULL,
  `purchase_price_data` text,
  `line_purchase_price` decimal(25,10) NOT NULL,
  `tax_account_id` varchar(250) DEFAULT NULL,
  `changed_quantity` decimal(25,10) NOT NULL,
  `canceled_quantity` decimal(25,10) NOT NULL,
  `bonus_quantity` decimal(25,10) NOT NULL,
  `bonus_amount` decimal(25,10) NOT NULL,
  `bonus_id` varchar(250) DEFAULT NULL,
  `delivered_bonus_quantity` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `unit_id` (`unit_id`),
  KEY `document_id` (`document_id`),
  KEY `branch_item_id` (`branch_item_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_draft_sale_items`
--

LOCK TABLES `invoice_draft_sale_items` WRITE;
/*!40000 ALTER TABLE `invoice_draft_sale_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_draft_sale_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_draft_sale_items` with 0 row(s)
--

--
-- Table structure for table `invoice_draft_sales`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_draft_sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `grand_total` decimal(25,10) NOT NULL,
  `actual_total_price` decimal(25,10) NOT NULL,
  `total_vat` decimal(25,10) NOT NULL,
  `total_labor_cost` decimal(25,10) NOT NULL,
  `total_transport_cost` decimal(25,10) NOT NULL,
  `total_commission` decimal(25,10) NOT NULL,
  `net_payable_amount` decimal(25,10) NOT NULL,
  `round_amount` decimal(25,10) NOT NULL,
  `issue_date` datetime NOT NULL,
  `due_day` varchar(250) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `note` text,
  `discount` decimal(25,10) NOT NULL,
  `discount_type` varchar(250) DEFAULT NULL,
  `flat_discount` decimal(25,10) NOT NULL,
  `total_paid_amount` decimal(25,10) NOT NULL,
  `total_return_amount` decimal(25,10) NOT NULL,
  `payment_modes` text,
  `bank_reconciliation` int(11) NOT NULL,
  `bank_reconciliation_type` varchar(250) DEFAULT NULL,
  `notify_date` date NOT NULL,
  `total_purchase_price` decimal(25,10) NOT NULL,
  `withdrawal_paid_amount` decimal(25,10) NOT NULL COMMENT 'total return back payment amount',
  `net_withdrawal_amount` decimal(25,10) NOT NULL COMMENT 'total return back amount by return delete',
  `memo_number` varchar(250) NOT NULL,
  `sales_coordinator` varchar(250) DEFAULT NULL,
  `change_total` decimal(25,10) NOT NULL,
  `change_delivered_total` decimal(25,10) NOT NULL,
  `change_balance` decimal(25,10) NOT NULL,
  `total_cancel_amount` decimal(25,10) NOT NULL,
  `deliverable` int(11) NOT NULL,
  `bonus_total` decimal(25,10) NOT NULL,
  `vat` decimal(25,10) NOT NULL,
  `vat_type` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `sales_coordinator` (`sales_coordinator`),
  KEY `memo_number` (`memo_number`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_draft_sales`
--

LOCK TABLES `invoice_draft_sales` WRITE;
/*!40000 ALTER TABLE `invoice_draft_sales` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_draft_sales` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_draft_sales` with 0 row(s)
--

--
-- Table structure for table `invoice_sale_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_sale_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `flat_rate` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `labor_cost` decimal(25,10) NOT NULL,
  `labor_cost_amount` decimal(25,10) NOT NULL,
  `labor_cost_type` varchar(250) DEFAULT NULL,
  `commission` decimal(25,10) NOT NULL,
  `commission_amount` decimal(25,10) NOT NULL,
  `commission_type` varchar(250) DEFAULT NULL,
  `vat` decimal(25,10) NOT NULL,
  `flat_vat` decimal(25,10) NOT NULL,
  `vat_type` varchar(250) DEFAULT NULL,
  `grand_line_total` decimal(25,10) NOT NULL,
  `rate_per_unit` decimal(25,10) NOT NULL,
  `distribution_amount` decimal(25,10) NOT NULL COMMENT 'distribution quantity  as this line unit id/not default unit',
  `return_quantity` decimal(25,10) NOT NULL,
  `delivered_quantity` decimal(25,10) NOT NULL,
  `purchase_price_data` text,
  `line_purchase_price` decimal(25,10) NOT NULL,
  `tax_account_id` varchar(250) DEFAULT NULL,
  `changed_quantity` decimal(25,10) NOT NULL,
  `canceled_quantity` decimal(25,10) NOT NULL,
  `bonus_quantity` decimal(25,10) NOT NULL,
  `bonus_amount` decimal(25,10) NOT NULL,
  `bonus_id` varchar(250) DEFAULT NULL,
  `delivered_bonus_quantity` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `unit_id` (`unit_id`),
  KEY `document_id` (`document_id`),
  KEY `branch_item_id` (`branch_item_id`) USING BTREE,
  KEY `branch_item_size_id` (`branch_item_size_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_sale_items`
--

LOCK TABLES `invoice_sale_items` WRITE;
/*!40000 ALTER TABLE `invoice_sale_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_sale_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_sale_items` with 0 row(s)
--

--
-- Table structure for table `invoice_sale_return_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_sale_return_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `challan_id` varchar(100) NOT NULL,
  `branch_item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`),
  KEY `item_id` (`branch_item_id`),
  KEY `unit_id` (`unit_id`),
  KEY `challan_id` (`challan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_sale_return_items`
--

LOCK TABLES `invoice_sale_return_items` WRITE;
/*!40000 ALTER TABLE `invoice_sale_return_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_sale_return_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_sale_return_items` with 0 row(s)
--

--
-- Table structure for table `invoice_sale_returns`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_sale_returns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `issue_date` datetime NOT NULL,
  `net_payable_amount` decimal(25,10) NOT NULL,
  `round_amount` decimal(25,10) NOT NULL,
  `policy_reduce` decimal(25,10) NOT NULL,
  `total_fine` decimal(25,10) NOT NULL,
  `note` text,
  `grand_total` decimal(25,10) NOT NULL,
  `total_policy_reduce` decimal(25,10) NOT NULL,
  `total_paid_amount` decimal(25,10) NOT NULL,
  `paid_amount_of_root` decimal(25,10) NOT NULL COMMENT 'Total paid amount of this root document invoice or bill',
  `payment_modes` text,
  `bank_reconciliation` int(11) NOT NULL,
  `bank_reconciliation_type` varchar(250) DEFAULT NULL,
  `support_document_row_id` varchar(250) DEFAULT NULL,
  `return_coordinator` varchar(250) DEFAULT NULL,
  `delivery_document_row_id` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`),
  KEY `support_document_row_id` (`support_document_row_id`),
  KEY `return_coordinator` (`return_coordinator`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_sale_returns`
--

LOCK TABLES `invoice_sale_returns` WRITE;
/*!40000 ALTER TABLE `invoice_sale_returns` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_sale_returns` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_sale_returns` with 0 row(s)
--

--
-- Table structure for table `invoice_sales`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `grand_total` decimal(25,10) NOT NULL,
  `actual_total_price` decimal(25,10) NOT NULL,
  `total_vat` decimal(25,10) NOT NULL,
  `total_labor_cost` decimal(25,10) NOT NULL,
  `total_transport_cost` decimal(25,10) NOT NULL,
  `total_commission` decimal(25,10) NOT NULL,
  `net_payable_amount` decimal(25,10) NOT NULL,
  `round_amount` decimal(25,10) NOT NULL,
  `issue_date` datetime NOT NULL,
  `due_day` varchar(250) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `note` text,
  `discount` decimal(25,10) NOT NULL,
  `discount_type` varchar(250) DEFAULT NULL,
  `flat_discount` decimal(25,10) NOT NULL,
  `total_paid_amount` decimal(25,10) NOT NULL,
  `total_return_amount` decimal(25,10) NOT NULL,
  `payment_modes` text,
  `bank_reconciliation` int(11) NOT NULL,
  `bank_reconciliation_type` varchar(250) DEFAULT NULL,
  `notify_date` date NOT NULL,
  `total_purchase_price` decimal(25,10) NOT NULL,
  `withdrawal_paid_amount` decimal(25,10) NOT NULL COMMENT 'total return back payment amount',
  `net_withdrawal_amount` decimal(25,10) NOT NULL COMMENT 'total return back amount by return delete',
  `memo_number` varchar(250) NOT NULL,
  `sales_coordinator` varchar(250) DEFAULT NULL,
  `change_total` decimal(25,10) NOT NULL,
  `change_delivered_total` decimal(25,10) NOT NULL,
  `change_balance` decimal(25,10) NOT NULL,
  `total_cancel_amount` decimal(25,10) NOT NULL,
  `deliverable` int(11) NOT NULL,
  `bonus_total` decimal(25,10) NOT NULL,
  `vat` decimal(25,10) NOT NULL,
  `vat_type` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `sales_coordinator` (`sales_coordinator`),
  KEY `memo_number` (`memo_number`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_sales`
--

LOCK TABLES `invoice_sales` WRITE;
/*!40000 ALTER TABLE `invoice_sales` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_sales` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_sales` with 0 row(s)
--

--
-- Table structure for table `invoice_undelivered_cancel_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_undelivered_cancel_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `remarks` text NOT NULL,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_undelivered_cancel_items`
--

LOCK TABLES `invoice_undelivered_cancel_items` WRITE;
/*!40000 ALTER TABLE `invoice_undelivered_cancel_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_undelivered_cancel_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_undelivered_cancel_items` with 0 row(s)
--

--
-- Table structure for table `invoice_undelivered_cancel_records`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_undelivered_cancel_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `document_id_of` varchar(100) NOT NULL DEFAULT '',
  `total_amount` decimal(25,10) NOT NULL,
  `note` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_id` (`document_id`),
  KEY `document_id_of` (`document_id_of`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_undelivered_cancel_records`
--

LOCK TABLES `invoice_undelivered_cancel_records` WRITE;
/*!40000 ALTER TABLE `invoice_undelivered_cancel_records` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_undelivered_cancel_records` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_undelivered_cancel_records` with 0 row(s)
--

--
-- Table structure for table `item_bonus_quantities`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item_bonus_quantities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` varchar(250) DEFAULT NULL,
  `minimum` decimal(25,10) NOT NULL,
  `bonus` decimal(25,10) NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_bonus_quantities`
--

LOCK TABLES `item_bonus_quantities` WRITE;
/*!40000 ALTER TABLE `item_bonus_quantities` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `item_bonus_quantities` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `item_bonus_quantities` with 0 row(s)
--

--
-- Table structure for table `item_part_numbers`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item_part_numbers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` varchar(250) NOT NULL DEFAULT '',
  `part_number_id` varchar(250) NOT NULL DEFAULT '',
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_part_numbers`
--

LOCK TABLES `item_part_numbers` WRITE;
/*!40000 ALTER TABLE `item_part_numbers` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `item_part_numbers` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `item_part_numbers` with 0 row(s)
--

--
-- Table structure for table `item_promotion_rules`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item_promotion_rules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `bonus_category` varchar(250) DEFAULT NULL,
  `bonus_type` varchar(250) DEFAULT NULL,
  `sale_quantity` decimal(25,10) NOT NULL,
  `amount` decimal(25,10) NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_promotion_rules`
--

LOCK TABLES `item_promotion_rules` WRITE;
/*!40000 ALTER TABLE `item_promotion_rules` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `item_promotion_rules` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `item_promotion_rules` with 0 row(s)
--

--
-- Table structure for table `item_racks`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item_racks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` varchar(250) NOT NULL DEFAULT '',
  `rack_id` varchar(250) NOT NULL DEFAULT '',
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_racks`
--

LOCK TABLES `item_racks` WRITE;
/*!40000 ALTER TABLE `item_racks` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `item_racks` VALUES (1,'004000000000100000000110000000001000000000000000000000000000000000','2',1,'2022-02-13 09:13:09');
/*!40000 ALTER TABLE `item_racks` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `item_racks` with 1 row(s)
--

--
-- Table structure for table `item_sizes`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item_sizes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` varchar(100) NOT NULL DEFAULT '',
  `size_id` varchar(250) NOT NULL DEFAULT '',
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_sizes`
--

LOCK TABLES `item_sizes` WRITE;
/*!40000 ALTER TABLE `item_sizes` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `item_sizes` VALUES (1,'004000000000100000000110000000001000000000000000000000000000000000','1','2022-02-13 09:13:09',1);
/*!40000 ALTER TABLE `item_sizes` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `item_sizes` with 1 row(s)
--

--
-- Table structure for table `item_specifications`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item_specifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `special_item_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `name` text,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `special_item_id` (`special_item_id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_specifications`
--

LOCK TABLES `item_specifications` WRITE;
/*!40000 ALTER TABLE `item_specifications` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `item_specifications` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `item_specifications` with 0 row(s)
--

--
-- Table structure for table `item_units`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item_units` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_name` text,
  `unit_amount` decimal(25,10) NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_units`
--

LOCK TABLES `item_units` WRITE;
/*!40000 ALTER TABLE `item_units` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `item_units` VALUES (1,'004000000000100000000110000000001000000000000000000000000000000000','Pcs',1.0000000000,1,'2022-02-13 09:13:09');
/*!40000 ALTER TABLE `item_units` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `item_units` with 1 row(s)
--

--
-- Table structure for table `items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` varchar(250) DEFAULT NULL,
  `name` text,
  `code` varchar(250) DEFAULT NULL,
  `category_id` varchar(250) DEFAULT NULL,
  `selling_price` decimal(25,10) NOT NULL,
  `purchase_price` decimal(25,10) NOT NULL,
  `offer_price` decimal(25,10) NOT NULL,
  `barcode` varchar(250) DEFAULT NULL,
  `image` text NOT NULL,
  `notification_switch` int(11) NOT NULL,
  `notification_amount` decimal(25,10) NOT NULL,
  `vat_type` varchar(250) DEFAULT NULL,
  `vat_amount` decimal(25,10) NOT NULL,
  `sale_labor_cost_type` varchar(250) DEFAULT NULL,
  `sale_labor_cost_amount` decimal(25,10) NOT NULL,
  `purchase_labor_cost_type` varchar(250) NOT NULL,
  `purchase_labor_cost_amount` decimal(25,10) NOT NULL,
  `sale_commission_type` varchar(250) NOT NULL,
  `sale_commission_amount` decimal(25,10) NOT NULL,
  `purchase_commission_type` varchar(250) NOT NULL,
  `purchase_commission_amount` decimal(25,10) NOT NULL,
  `default_unit_id` varchar(250) DEFAULT NULL,
  `preview_unit_id` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `for_sale` int(11) NOT NULL,
  `for_purchase` int(11) NOT NULL,
  `stock_trace` int(11) NOT NULL,
  `first_in_first_out` int(11) NOT NULL,
  `average_price_day` int(11) NOT NULL,
  `tax_account_id` varchar(250) DEFAULT NULL,
  `alternate_name` text,
  `model_number` varchar(250) DEFAULT NULL,
  `style` varchar(250) NOT NULL DEFAULT '',
  `brand_id` varchar(250) DEFAULT NULL,
  `group_id` text,
  `bangla_item_name` text,
  `promotion_status` int(11) NOT NULL,
  `promotion_start_time` datetime NOT NULL,
  `promotion_end_time` datetime NOT NULL,
  `promotion_category` varchar(250) DEFAULT NULL,
  `account_id` int(11) NOT NULL,
  `member_id` varchar(100) NOT NULL DEFAULT '',
  `country_of_origin` varchar(250) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`),
  KEY `code` (`code`),
  KEY `barcode` (`barcode`),
  KEY `model_number` (`model_number`),
  KEY `brand` (`brand_id`),
  KEY `category_id` (`category_id`),
  KEY `member_id` (`member_id`),
  KEY `style` (`style`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `items`
--

LOCK TABLES `items` WRITE;
/*!40000 ALTER TABLE `items` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `items` VALUES (1,'004000000000100000000110000000001000000000000000000000000000000000','Item1','sss','4',10.0000000000,5.0000000000,0.0000000000,'','static/app/assets/img/default/item.png',0,0.0000000000,'flat',0.0000000000,NULL,0.0000000000,'',0.0000000000,'',0.0000000000,'',0.0000000000,'1','',1,'2022-02-13 09:13:09',0,0,0,0,0,'',NULL,'','ss','3','5','',0,'0000-00-00 00:00:00','0000-00-00 00:00:00','',0,'I1111','');
/*!40000 ALTER TABLE `items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `items` with 1 row(s)
--

--
-- Table structure for table `last_updates`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `last_updates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(250) DEFAULT NULL,
  `type_option` varchar(250) DEFAULT NULL,
  `value` text,
  `user_id` varchar(250) DEFAULT NULL,
  `device` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `type` (`type`),
  KEY `option` (`type_option`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=115914 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `last_updates`
--

LOCK TABLES `last_updates` WRITE;
/*!40000 ALTER TABLE `last_updates` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `last_updates` VALUES (1,'system_designer','user_id','4','0','0','2019-09-12 21:23:48'),(2,'system_designer','member_id','4','0','0','2019-09-12 21:23:49'),(3,'customer','user_id','73','0','0','2019-09-12 21:26:00'),(4,'customer','member_id','62','0','0','2019-09-12 21:26:00'),(5,'branch','user_id','1','1','1','2019-09-12 23:57:49'),(6,'branch','member_id','2','1','1','2019-09-12 23:57:50'),(7,'activate_branch','000000000000100000000000000000000000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2019-09-12 23:58:20'),(8,'bank_cash','user_id','19','1','1','2019-09-12 23:59:22'),(9,'document','user_id','9','2','1','2019-09-12 23:59:46'),(10,'sms_recharge','member_id','7','2','1','2019-09-12 23:59:46'),(11,'document','user_id','798','1','1','2019-09-12 23:59:56'),(12,'sms_memo','member_id','4','1','1','2019-09-12 23:59:56'),(13,'item','user_id','74','1','1','2020-06-28 20:21:45'),(14,'stock_increment','member_id','79','1','1','2019-10-14 20:33:09'),(15,'document','user_id','8','1','4','2019-10-15 08:35:44'),(16,'cash_sale','member_id','4','1','4','2019-10-15 08:35:44'),(18,'cash_memo','member_id','4','1','4','2019-10-15 08:35:46'),(19,'customer','user_id','54','1','1','2020-06-28 21:21:35'),(20,'customer','member_id','54','1','1','2020-06-28 21:21:35'),(21,'cash_sale','member_id','158','1','1','2019-10-17 10:27:20'),(23,'cash_memo','member_id','59','1','1','2019-10-17 10:27:21'),(26,'sale_delete','member_id','6','1','1','2019-10-21 22:13:31'),(27,'document','user_id','17','1','6','2019-10-22 00:03:10'),(28,'recurring_service','member_id','17','1','6','2019-10-22 00:03:10'),(29,'recurring_service','member_id','41','1','1','2019-10-22 00:14:10'),(30,'activate_branch','000000000000200000000000000000000000000000000000000000000000000000','011000000000100000000010000000001000000000000000000000000000000000','','','2019-10-24 11:31:16'),(31,'customer','user_id','23','1','2','2019-10-26 09:13:20'),(32,'customer','member_id','23','1','2','2019-10-26 09:13:20'),(33,'document','user_id','68','1','2','2019-11-09 11:35:17'),(34,'cash_sale','member_id','38','1','2','2019-11-09 11:35:17'),(36,'cash_memo','member_id','29','1','2','2019-11-09 13:28:37'),(37,'item','user_id','9','1','2','2019-11-12 18:58:46'),(38,'stock_increment','member_id','1','1','2','2019-11-13 11:12:19'),(44,'branch','user_id','1','1','2','2019-11-26 12:15:47'),(45,'branch','member_id','1','1','2','2019-11-26 12:15:47'),(47,'document','user_id','4','1','8','2019-11-29 00:14:06'),(48,'cash_sale','member_id','2','1','8','2019-11-29 00:14:06'),(49,'cash_memo','member_id','2','1','8','2019-11-29 00:14:07'),(50,'admin','user_id','17','1','1','2019-12-02 12:55:35'),(51,'admin','member_id','17','1','1','2019-12-02 12:55:35'),(53,'admin','user_id','33','0','0','2019-12-11 00:22:39'),(54,'admin','member_id','31','0','0','2019-12-11 00:22:39'),(55,'payment','member_id','84','1','1','2019-12-16 21:14:19'),(56,'vendor','user_id','36','1','1','2019-12-28 15:30:19'),(57,'vendor','member_id','36','1','1','2019-12-28 15:30:19'),(58,'cash_bill','member_id','74','1','1','2019-12-28 15:30:38'),(65,'collection','member_id','18','1','1','2020-02-29 10:07:07'),(66,'receipt_memo','member_id','48','1','1','2020-02-29 13:23:43'),(67,'initial_balance','member_id','50','1','1','2020-05-04 13:19:04'),(86,'bill_memo','member_id','21','1','1','2020-05-20 12:40:57'),(93,'tax_payment','member_id','5','1','1','2020-05-20 15:03:55'),(97,'bill_return','member_id','27','1','1','2020-05-21 14:34:56'),(98,'sale_return','member_id','9','1','1','2020-05-22 11:42:17'),(101,'return_bill_delete','member_id','17','1','1','2020-05-26 12:39:57'),(108,'branch_item','user_id','33','1','1','2020-05-27 16:56:02'),(118,'admin','user_id','4','3','2','2020-06-05 12:07:29'),(119,'admin','member_id','4','3','2','2020-06-05 12:07:29'),(120,'admin','user_id','2','2','1','2020-06-05 23:37:44'),(121,'admin','member_id','2','2','1','2020-06-05 23:37:44'),(123,'branch_vendor','011000000000100000000010000000001000000000000000000000000000000000','006000000002900000000010000000001000000000000000000000000000000000','','','2020-06-06 10:34:13'),(124,'branch_vendor','011000000000100000000010000000002000000000000000000000000000000000','006000000003000000000010000000001000000000000000000000000000000000','','','2020-06-06 10:34:13'),(125,'distribution_bill','member_id','9','1','1','2020-06-06 10:34:14'),(126,'distributed_bill','member_id','9','1','1','2020-06-06 10:34:14'),(128,'distributed_bill_memo','member_id','5','1','1','2020-06-06 12:19:02'),(130,'branch_vendor','011000000000100000000010000000001000000000000000000000000000000000','006000000003200000000010000000001000000000000000000000000000000000','','','2020-06-06 12:32:36'),(131,'branch_vendor','011000000000100000000010000000002000000000000000000000000000000000','006000000003300000000010000000001000000000000000000000000000000000','','','2020-06-06 12:32:36'),(132,'transfer_bill','member_id','11','1','1','2020-06-06 12:51:41'),(133,'transferred_bill','member_id','11','1','1','2020-06-06 12:51:41'),(134,'transferred_bill_memo','member_id','3','1','1','2020-06-06 12:56:57'),(135,'transport','user_id','1','1','1','2020-06-06 16:31:09'),(136,'transport','member_id','1','1','1','2020-06-06 16:31:09'),(137,'special_item','user_id','1','1','1','2020-06-06 18:26:42'),(138,'special_item','member_id','1','1','1','2020-06-06 18:26:42'),(141,'materials_and_finished_goods','member_id','5','1','1','2020-06-07 17:27:01'),(142,'sms_memo','member_id','2','2','1','2020-06-09 12:16:19'),(143,'one_time_service','member_id','7','1','1','2020-06-09 22:19:09'),(144,'service_memo','member_id','11','1','1','2020-06-09 22:21:09'),(145,'synced_number','','80','1','1','2020-06-27 10:39:30'),(146,'map_source','user_id','6','1','1','2020-06-28 20:21:45'),(148,'customer_vendor_item','user_id','18','1','1','2020-07-04 20:12:06'),(151,'customer_vendor_stock_increment','member_id','3','1','1','2020-07-05 18:48:49'),(152,'recognition_slip','user_id','2','1','1','2020-07-06 12:35:47'),(153,'sale_recognition','member_id','16','1','1','2020-07-06 20:29:58'),(154,'delivery_challan','member_id','8','1','1','2020-07-07 10:58:48'),(157,'activate_branch','000000000000300000000000000000000000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-07-07 23:44:34'),(158,'item','user_id','202','13','11','2020-07-08 21:46:07'),(159,'customer','user_id','49','13','11','2020-07-08 21:48:46'),(160,'customer','member_id','49','13','11','2020-07-08 21:48:46'),(161,'branch_item','user_id','203','13','11','2020-07-08 21:51:25'),(162,'document','user_id','127','13','11','2020-07-08 21:51:25'),(163,'stock_increment','member_id','8','13','11','2020-07-08 21:51:25'),(164,'cash_sale','member_id','45','13','11','2020-07-08 21:51:57'),(165,'customer_vendor_item','user_id','59','13','11','2020-07-08 21:51:57'),(167,'vendor','user_id','7','13','11','2020-07-08 21:59:13'),(168,'vendor','member_id','7','13','11','2020-07-08 21:59:13'),(169,'sale_recognition','member_id','10','13','11','2020-07-08 22:00:17'),(170,'delivery_challan','member_id','36','13','11','2020-07-08 22:00:57'),(171,'branch_vendor','011000000000100000000010000000001000000000000000000000000000000000','006000000000200000000130000000011000000000000000000000000000000000','','','2020-07-09 22:29:37'),(172,'branch_vendor','011000000000100000000010000000002000000000000000000000000000000000','006000000000300000000130000000011000000000000000000000000000000000','','','2020-07-09 22:29:37'),(173,'transfer_bill','member_id','4','13','11','2020-07-09 22:29:37'),(174,'transferred_bill','member_id','4','13','11','2020-07-09 22:29:37'),(175,'stock_recognition','member_id','4','13','11','2020-07-09 22:30:49'),(176,'document','user_id','5','1','10','2020-07-10 11:39:15'),(177,'cash_sale','member_id','3','1','10','2020-07-10 11:39:15'),(178,'customer_vendor_item','user_id','0','1','10','2020-07-10 11:39:15'),(179,'admin','user_id','11','13','11','2020-07-12 11:26:26'),(180,'admin','member_id','11','13','11','2020-07-12 11:26:26'),(184,'sale_return','member_id','5','13','11','2020-07-12 20:38:06'),(185,'cash_bill','member_id','5','13','11','2020-07-12 20:41:28'),(188,'show_room','user_id','1','13','11','2020-07-12 21:49:51'),(189,'show_room','member_id','1','13','11','2020-07-12 21:49:51'),(192,'activate_branch','001000000001100000000130000000011000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-07-13 06:11:39'),(193,'document','user_id','1','13','14','2020-07-13 14:59:57'),(194,'cash_sale','member_id','1','13','14','2020-07-13 14:59:57'),(195,'customer_vendor_item','user_id','0','13','14','2020-07-13 14:59:57'),(196,'document','user_id','3','24','15','2020-07-13 16:26:15'),(197,'sale_recognition','member_id','1','24','15','2020-07-13 16:26:15'),(198,'delivery_challan','member_id','1','24','15','2020-07-13 16:26:56'),(199,'stock_recognition','member_id','1','24','15','2020-07-13 16:40:29'),(200,'show_room','user_id','1','24','17','2020-07-13 22:55:34'),(201,'show_room','member_id','1','24','17','2020-07-13 22:55:34'),(202,'branch','user_id','1','24','17','2020-07-13 23:40:47'),(203,'branch','member_id','1','24','17','2020-07-13 23:40:47'),(204,'activate_branch','001000000000500000000130000000011000000000000000000000000000000000','011000000000100000000010000000001000000000000000000000000000000000','','','2020-07-14 13:12:15'),(205,'admin','user_id','2','18','18','2020-07-14 13:14:29'),(206,'admin','member_id','2','18','18','2020-07-14 13:14:29'),(207,'sale_return','member_id','1','1','10','2020-07-14 13:29:12'),(208,'sale_recognition','member_id','1','1','10','2020-07-14 13:44:15'),(209,'admin','user_id','1','18','21','2020-07-14 13:45:37'),(210,'admin','member_id','1','18','21','2020-07-14 13:45:37'),(211,'activate_branch','001000000000100000000180000000021000000000000000000000000000000000','011000000000100000000240000000015000000000000000000000000000000000','','','2020-07-14 14:44:33'),(212,'vendor','user_id','13','24','15','2020-07-14 15:01:43'),(213,'vendor','member_id','13','24','15','2020-07-14 15:01:43'),(214,'document','user_id','3','27','22','2020-07-14 15:35:21'),(215,'delivery_challan','member_id','1','27','22','2020-07-14 15:35:21'),(216,'admin','user_id','20','27','22','2020-07-14 16:59:12'),(217,'admin','member_id','20','27','22','2020-07-14 16:59:12'),(218,'activate_branch','001000000000100000000180000000018000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-07-14 17:31:05'),(219,'show_room','user_id','2','25','19','2020-07-14 17:48:39'),(220,'show_room','member_id','2','25','19','2020-07-14 17:48:39'),(221,'activate_branch','001000000000200000000180000000018000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-07-14 22:49:25'),(222,'document','user_id','5','26','25','2020-07-14 23:49:29'),(223,'sale_return','member_id','2','26','25','2020-07-14 23:49:29'),(224,'show_room','user_id','2','27','22','2020-07-15 10:04:27'),(225,'show_room','member_id','2','27','22','2020-07-15 10:04:27'),(226,'document','user_id','77','26','20','2020-07-15 13:02:02'),(227,'stock_out_recognition','member_id','1','26','20','2020-07-15 13:02:02'),(230,'cash_sale','member_id','14','26','20','2020-07-15 22:06:15'),(231,'customer_vendor_item','user_id','29','26','20','2020-07-15 22:06:15'),(234,'activate_branch','','011000000000100000000010000000002000000000000000000000000000000000','','','2020-07-15 23:10:28'),(239,'sale_recognition','member_id','6','26','20','2020-07-16 13:34:28'),(240,'stock_recognition','member_id','39','26','20','2020-07-16 15:55:21'),(242,'delivery_challan','member_id','7','26','20','2020-07-16 16:01:04'),(243,'branch_item','user_id','100','27','26','2020-07-16 16:01:50'),(244,'document','user_id','18','27','26','2020-07-16 16:01:50'),(245,'stock_increment','member_id','1','27','26','2020-07-16 16:01:50'),(246,'admin','user_id','8','24','15','2020-07-16 17:35:19'),(247,'admin','member_id','8','24','15','2020-07-16 17:35:19'),(248,'branch','user_id','1','24','15','2020-07-16 17:58:08'),(249,'branch','member_id','1','24','15','2020-07-16 17:58:08'),(250,'document','user_id','4','13','31','2020-07-17 19:33:22'),(251,'cash_sale','member_id','3','13','31','2020-07-17 19:33:22'),(252,'customer_vendor_item','user_id','0','13','31','2020-07-17 19:38:00'),(253,'damage_out','member_id','1','13','31','2020-07-17 19:57:41'),(255,'cash_sale','member_id','13','27','26','2020-07-18 14:31:37'),(256,'vendor','user_id','4','27','26','2020-07-18 14:45:06'),(257,'vendor','member_id','4','27','26','2020-07-18 14:45:06'),(258,'delivery_challan','member_id','2','27','26','2020-07-18 14:50:59'),(259,'branch_vendor','011000000000100000000010000000002000000000000000000000000000000000','006000000000300000000270000000026000000000000000000000000000000000','','','2020-07-18 15:10:22'),(260,'branch_vendor','011000000000100000000010000000001000000000000000000000000000000000','006000000000400000000270000000026000000000000000000000000000000000','','','2020-07-18 15:10:22'),(261,'transfer_bill','member_id','1','27','26','2020-07-18 15:10:22'),(262,'transferred_bill','member_id','1','27','26','2020-07-18 15:10:22'),(263,'activate_branch','001000000001900000000270000000022000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-07-18 15:35:04'),(264,'document','user_id','9','50','32','2020-07-18 15:36:08'),(265,'cash_sale','member_id','5','50','32','2020-07-18 15:36:08'),(266,'stock_recognition','member_id','2','50','32','2020-07-18 15:54:47'),(267,'sale_recognition','member_id','1','50','32','2020-07-18 16:22:14'),(268,'delivery_challan','member_id','1','50','32','2020-07-18 16:24:59'),(269,'cash_sale','member_id','2','27','22','2020-07-18 17:03:32'),(270,'document','user_id','13','50','33','2020-07-18 17:59:30'),(271,'cash_sale','member_id','6','50','33','2020-07-18 17:59:30'),(272,'customer_vendor_item','user_id','9','50','33','2020-07-18 17:59:31'),(273,'stock_recognition','member_id','3','50','33','2020-07-18 18:06:25'),(274,'delivery_challan','member_id','3','50','33','2020-07-18 18:17:09'),(277,'damage_out','member_id','2','13','11','2020-07-18 23:21:11'),(279,'bill_return','member_id','1','13','11','2020-07-18 23:23:33'),(323,'stock_out_recognition','member_id','3','13','11','2020-07-19 11:14:48'),(324,'vendor','user_id','1','26','20','2020-07-19 12:22:46'),(325,'vendor','member_id','1','26','20','2020-07-19 12:22:46'),(329,'document','user_id','2','13','35','2020-07-19 21:16:02'),(330,'cash_sale','member_id','1','13','35','2020-07-19 21:16:02'),(331,'customer_vendor_item','user_id','0','13','35','2020-07-19 21:16:02'),(332,'delivery_challan','member_id','1','13','35','2020-07-19 21:17:31'),(333,'document','user_id','7','50','36','2020-07-19 22:12:45'),(334,'cash_sale','member_id','5','50','36','2020-07-19 22:12:45'),(335,'customer_vendor_item','user_id','9','50','36','2020-07-19 22:12:45'),(339,'delivery_challan','member_id','1','50','36','2020-07-19 22:16:41'),(345,'sale_recognition','member_id','1','50','36','2020-07-19 22:37:07'),(353,'document','user_id','6','13','38','2020-07-20 15:43:21'),(354,'cash_sale','member_id','2','13','38','2020-07-20 15:43:21'),(355,'customer_vendor_item','user_id','1','13','38','2020-07-20 15:43:21'),(356,'delivery_challan','member_id','2','13','38','2020-07-20 15:48:18'),(357,'stock_recognition','member_id','2','13','38','2020-07-20 17:25:08'),(358,'customer_vendor_item','user_id','1','27','22','2020-07-20 18:30:55'),(360,'document','user_id','4','50','41','2020-07-20 23:08:12'),(361,'cash_sale','member_id','1','50','41','2020-07-20 23:08:12'),(362,'customer_vendor_item','user_id','2','50','41','2020-07-20 23:08:12'),(365,'sale_recognition','member_id','3','50','41','2020-07-20 23:22:30'),(366,'document','user_id','2','27','43','2020-07-21 13:13:32'),(367,'cash_sale','member_id','2','27','43','2020-07-21 13:13:32'),(368,'customer_vendor_item','user_id','1','27','43','2020-07-21 13:13:32'),(369,'document','user_id','1','24','42','2020-07-21 13:13:46'),(370,'cash_sale','member_id','1','24','42','2020-07-21 13:13:46'),(382,'document','user_id','4','50','45','2020-07-21 21:51:07'),(383,'cash_sale','member_id','1','50','45','2020-07-21 21:51:07'),(384,'customer_vendor_item','user_id','2','50','45','2020-07-21 21:51:07'),(387,'delivery_challan','member_id','2','50','45','2020-07-21 21:51:31'),(388,'sale_recognition','member_id','1','50','45','2020-07-21 22:30:53'),(389,'sale_return','member_id','2','26','20','2020-07-21 22:33:21'),(390,'cash_bill','member_id','2','26','20','2020-07-21 22:37:43'),(392,'bill_return','member_id','2','26','20','2020-07-21 22:40:27'),(395,'transfer_bill','member_id','2','26','20','2020-07-22 13:16:36'),(396,'transferred_bill','member_id','2','26','20','2020-07-22 13:16:36'),(397,'branch_item','user_id','1','26','20','2020-07-22 13:16:36'),(398,'document','user_id','14','1','46','2020-07-22 13:28:57'),(399,'cash_sale','member_id','7','1','46','2020-07-22 13:28:57'),(400,'customer_vendor_item','user_id','2','1','46','2020-07-22 13:28:57'),(402,'item','user_id','1','50','33','2020-07-22 19:02:58'),(408,'sale_recognition','member_id','1','50','33','2020-07-22 19:15:27'),(409,'document','user_id','8','50','47','2020-07-22 21:47:48'),(410,'stock_out_recognition','member_id','1','50','47','2020-07-22 21:47:48'),(411,'cash_bill','member_id','1','50','47','2020-07-22 21:50:06'),(412,'customer_vendor_item','user_id','1','50','47','2020-07-22 21:50:06'),(414,'bill_return','member_id','1','50','47','2020-07-22 21:52:55'),(415,'sale_recognition','member_id','3','50','47','2020-07-22 22:00:48'),(416,'delivery_challan','member_id','1','50','47','2020-07-22 22:05:10'),(417,'sale_return','member_id','1','50','47','2020-07-22 22:07:33'),(418,'document','user_id','1','50','48','2020-07-23 23:50:37'),(419,'stock_recognition','member_id','1','50','48','2020-07-23 23:50:37'),(420,'delivery_challan','member_id','6','1','46','2020-07-25 05:08:50'),(422,'sale_recognition','member_id','1','1','46','2020-07-25 05:14:10'),(424,'document','user_id','3','13','50','2020-07-25 11:59:20'),(425,'cash_sale','member_id','1','13','50','2020-07-25 11:59:20'),(426,'customer_vendor_item','user_id','0','13','50','2020-07-25 11:59:20'),(427,'delivery_challan','member_id','1','13','50','2020-07-25 11:59:48'),(428,'stock_recognition','member_id','1','13','50','2020-07-25 12:08:55'),(429,'document','user_id','1','13','51','2020-07-25 12:51:44'),(430,'cash_sale','member_id','1','13','51','2020-07-25 12:51:44'),(431,'customer_vendor_item','user_id','0','13','51','2020-07-25 12:51:44'),(433,'document','user_id','8','50','52','2020-07-25 21:05:15'),(434,'cash_sale','member_id','2','50','52','2020-07-25 21:05:15'),(435,'customer_vendor_item','user_id','6','50','52','2020-07-25 21:05:15'),(440,'sale_recognition','member_id','4','50','52','2020-07-25 21:07:36'),(441,'delivery_challan','member_id','2','50','52','2020-07-25 21:10:27'),(446,'document','user_id','141','50','54','2020-07-26 10:57:14'),(447,'cash_sale','member_id','66','50','54','2020-07-26 10:57:14'),(448,'customer_vendor_item','user_id','414','50','54','2020-07-26 10:57:14'),(452,'delivery_challan','member_id','30','50','54','2020-07-26 11:04:36'),(453,'cash_bill','member_id','4','50','54','2020-07-26 11:08:52'),(455,'stock_recognition','member_id','12','50','54','2020-07-26 12:04:17'),(467,'sale_recognition','member_id','25','50','54','2020-07-26 12:21:32'),(470,'activate_branch','001000000002000000000270000000022000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-07-26 13:34:58'),(471,'document','user_id','162','51','44','2020-07-26 13:37:38'),(472,'stock_recognition','member_id','113','51','44','2020-07-26 13:37:38'),(473,'stock_out_recognition','member_id','1','51','44','2020-07-26 13:45:15'),(474,'transfer_bill','member_id','1','51','44','2020-07-26 13:47:39'),(475,'transferred_bill','member_id','1','51','44','2020-07-26 13:47:39'),(476,'branch_item','user_id','0','51','44','2020-07-26 13:47:39'),(477,'damage_out','member_id','2','51','44','2020-07-26 13:49:36'),(478,'cash_bill','member_id','3','51','44','2020-07-26 13:52:47'),(479,'customer_vendor_item','user_id','104','51','44','2020-07-26 13:52:47'),(480,'bill_return','member_id','1','51','44','2020-07-26 13:55:36'),(485,'admin','user_id','1','25','19','2020-07-26 15:42:07'),(486,'admin','member_id','1','25','19','2020-07-26 15:42:07'),(487,'sale_return','member_id','1','50','54','2020-07-26 16:11:24'),(488,'stock_out_recognition','member_id','1','50','54','2020-07-26 16:19:48'),(489,'transfer_bill','member_id','1','50','54','2020-07-26 17:53:19'),(490,'transferred_bill','member_id','1','50','54','2020-07-26 17:53:19'),(491,'branch_item','user_id','1','50','54','2020-07-26 17:53:19'),(494,'cash_sale','member_id','8','51','44','2020-07-27 11:12:31'),(499,'delivery_challan','member_id','22','51','44','2020-07-27 11:16:24'),(501,'sale_return','member_id','1','51','44','2020-07-27 11:35:41'),(502,'sale_recognition','member_id','9','51','44','2020-07-27 11:39:22'),(571,'document','user_id','5','50','58','2020-07-27 22:03:32'),(572,'cash_sale','member_id','2','50','58','2020-07-27 22:03:32'),(573,'customer_vendor_item','user_id','4','50','58','2020-07-27 22:03:32'),(578,'delivery_challan','member_id','2','50','58','2020-07-27 22:17:27'),(579,'sale_recognition','member_id','1','50','58','2020-07-27 22:18:20'),(682,'document','user_id','2','13','59','2020-07-28 17:17:51'),(683,'cash_sale','member_id','1','13','59','2020-07-28 17:17:51'),(684,'customer_vendor_item','user_id','0','13','59','2020-07-28 17:17:51'),(685,'delivery_challan','member_id','1','13','59','2020-07-28 17:18:18'),(686,'item','user_id','1','50','54','2020-07-28 17:18:59'),(736,'document','user_id','1','13','60','2020-07-28 19:17:00'),(737,'cash_sale','member_id','1','13','60','2020-07-28 19:17:00'),(738,'customer_vendor_item','user_id','0','13','60','2020-07-28 19:17:00'),(807,'activate_branch','001000000001000000000130000000011000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-07-29 13:02:10'),(831,'cash_sale','member_id','1','26','25','2020-07-30 14:17:15'),(832,'customer_vendor_item','user_id','1','26','25','2020-07-30 14:17:15'),(834,'delivery_challan','member_id','2','26','25','2020-07-30 14:17:44'),(835,'document','user_id','4','50','65','2020-07-30 21:14:46'),(836,'cash_sale','member_id','4','50','65','2020-07-30 21:14:46'),(837,'customer_vendor_item','user_id','30','50','65','2020-07-30 21:14:46'),(869,'document','user_id','2','50','68','2020-08-02 21:17:00'),(870,'cash_sale','member_id','2','50','68','2020-08-02 21:17:00'),(871,'customer_vendor_item','user_id','4','50','68','2020-08-02 21:17:00'),(876,'document','user_id','6','50','71','2020-08-04 19:49:49'),(877,'cash_sale','member_id','6','50','71','2020-08-04 19:49:49'),(878,'customer_vendor_item','user_id','19','50','71','2020-08-04 19:49:49'),(1002,'activate_branch','001000000000800000000240000000015000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-08-05 14:43:02'),(1081,'document','user_id','238','51','82','2020-08-06 10:48:55'),(1082,'delivery_challan','member_id','26','51','82','2020-08-06 10:48:55'),(1083,'sale_recognition','member_id','47','51','82','2020-08-06 10:52:29'),(1084,'document','user_id','112','50','83','2020-08-06 11:00:52'),(1085,'sale_recognition','member_id','10','50','83','2020-08-06 11:00:52'),(1086,'delivery_challan','member_id','34','50','83','2020-08-06 11:07:41'),(1087,'cash_sale','member_id','40','50','83','2020-08-06 11:13:22'),(1088,'customer_vendor_item','user_id','1401','50','83','2020-08-06 11:13:22'),(1095,'cash_sale','member_id','36','51','82','2020-08-06 11:27:28'),(1096,'customer_vendor_item','user_id','874','51','82','2020-08-06 11:27:28'),(1101,'stock_recognition','member_id','20','50','83','2020-08-06 11:28:25'),(1102,'document','user_id','9','26','84','2020-08-06 11:47:06'),(1103,'stock_recognition','member_id','2','26','84','2020-08-06 11:47:06'),(1104,'cash_sale','member_id','1','26','84','2020-08-06 11:49:46'),(1105,'customer_vendor_item','user_id','0','26','84','2020-08-06 11:49:47'),(1106,'delivery_challan','member_id','1','26','84','2020-08-06 11:50:16'),(1146,'stock_out_recognition','member_id','2','50','83','2020-08-06 12:25:55'),(1147,'transfer_bill','member_id','1','50','83','2020-08-06 12:54:59'),(1148,'transferred_bill','member_id','1','50','83','2020-08-06 12:54:59'),(1149,'branch_item','user_id','0','50','83','2020-08-06 12:54:59'),(1150,'stock_recognition','member_id','124','51','82','2020-08-06 12:58:06'),(1151,'sale_return','member_id','2','26','84','2020-08-06 13:32:59'),(1190,'transfer_bill','member_id','1','26','84','2020-08-06 13:55:58'),(1191,'transferred_bill','member_id','1','26','84','2020-08-06 13:55:58'),(1192,'branch_item','user_id','2','26','84','2020-08-06 13:55:58'),(1207,'sale_return','member_id','3','50','83','2020-08-06 16:09:28'),(1208,'delivery_change','member_id','1','50','83','2020-08-06 16:29:16'),(1210,'sale_return','member_id','1','51','82','2020-08-06 18:34:02'),(1211,'delivery_change','member_id','1','26','84','2020-08-06 19:48:57'),(1217,'document','user_id','1','13','95','2020-08-08 16:28:27'),(1218,'cash_sale','member_id','1','13','95','2020-08-08 16:28:27'),(1219,'customer_vendor_item','user_id','0','13','95','2020-08-08 16:28:27'),(1220,'document','user_id','5','50','94','2020-08-08 23:14:00'),(1221,'cash_sale','member_id','1','50','94','2020-08-08 23:14:00'),(1222,'customer_vendor_item','user_id','6','50','94','2020-08-08 23:14:00'),(1229,'delivery_challan','member_id','1','50','94','2020-08-08 23:14:18'),(1230,'sale_return','member_id','1','50','94','2020-08-08 23:19:42'),(1231,'delivery_change','member_id','2','50','94','2020-08-08 23:23:58'),(1232,'document','user_id','3','26','104','2020-08-09 20:54:25'),(1233,'cash_sale','member_id','2','26','104','2020-08-09 20:54:25'),(1234,'customer_vendor_item','user_id','30','26','104','2020-08-09 20:54:25'),(1265,'cash_bill','member_id','1','26','104','2020-08-10 10:24:21'),(1266,'admin','user_id','1','27','108','2020-08-10 15:29:32'),(1267,'admin','member_id','1','27','108','2020-08-10 15:29:32'),(1268,'activate_branch','001000000000100000000270000000108000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-08-10 16:47:36'),(1269,'document','user_id','22','56','117','2020-08-10 20:27:00'),(1270,'delivery_challan','member_id','7','56','117','2020-08-10 20:27:00'),(1271,'cash_sale','member_id','3','56','117','2020-08-10 20:32:14'),(1272,'customer_vendor_item','user_id','11','56','117','2020-08-10 20:32:15'),(1273,'document','user_id','3','26','122','2020-08-11 15:42:33'),(1274,'cash_sale','member_id','1','26','122','2020-08-11 15:42:33'),(1275,'customer_vendor_item','user_id','1','26','122','2020-08-11 15:42:33'),(1277,'delivery_challan','member_id','1','26','122','2020-08-11 15:42:52'),(1278,'sale_return','member_id','1','26','122','2020-08-11 15:43:44'),(1279,'document','user_id','9','26','123','2020-08-11 16:28:48'),(1280,'cash_sale','member_id','3','26','123','2020-08-11 16:28:48'),(1281,'customer_vendor_item','user_id','32','26','123','2020-08-11 16:28:48'),(1282,'document','user_id','3','13','125','2020-08-11 16:40:51'),(1283,'undelivered_cancel','member_id','1','13','125','2020-08-11 16:40:51'),(1284,'stock_recognition','member_id','1','13','125','2020-08-11 17:50:58'),(1285,'document','user_id','937','57','130','2020-08-12 10:26:40'),(1286,'stock_recognition','member_id','937','57','130','2020-08-12 10:26:40'),(1287,'document','user_id','1200','26','131','2020-08-12 15:05:41'),(1288,'cash_bill','member_id','36','26','131','2020-08-12 15:05:41'),(1289,'customer_vendor_item','user_id','175','26','131','2020-08-12 15:05:41'),(1316,'stock_recognition','member_id','39','26','131','2020-08-12 15:50:35'),(1317,'item','user_id','3261','13','74','2020-08-12 17:23:56'),(1318,'customer','user_id','3628','13','74','2020-08-12 17:24:45'),(1319,'customer','member_id','3628','13','74','2020-08-12 17:24:45'),(1320,'branch_item','user_id','13657','13','74','2020-08-12 17:26:04'),(1321,'document','user_id','98','13','74','2020-08-12 17:26:05'),(1322,'stock_increment','member_id','89','13','74','2020-08-12 17:26:05'),(1323,'activate_branch','001000000000600000000240000000015000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-08-12 18:17:39'),(1324,'item','user_id','2','51','82','2020-08-12 19:22:40'),(1399,'vendor','user_id','87','24','86','2020-08-13 09:37:16'),(1400,'vendor','member_id','87','24','86','2020-08-13 09:37:16'),(1401,'cash_sale','member_id','34','26','131','2020-08-13 10:47:51'),(1403,'sale_recognition','member_id','6','26','131','2020-08-13 10:48:03'),(1404,'delivery_challan','member_id','29','26','131','2020-08-13 10:48:45'),(1540,'customer','user_id','2','51','82','2020-08-13 15:05:40'),(1541,'customer','member_id','2','51','82','2020-08-13 15:05:40'),(1683,'item','user_id','1','50','83','2020-08-13 17:13:45'),(1852,'sale_recognition','member_id','7','56','117','2020-08-16 13:39:02'),(1853,'sale_return','member_id','1','56','117','2020-08-16 13:55:27'),(2036,'undelivered_cancel','member_id','3','26','131','2020-08-16 21:28:38'),(2037,'sale_return','member_id','2','26','131','2020-08-16 21:31:37'),(2038,'item','user_id','262','26','131','2020-08-16 22:02:26'),(2259,'vendor','user_id','1','56','117','2020-08-17 20:06:50'),(2260,'vendor','member_id','1','56','117','2020-08-17 20:06:50'),(2261,'cash_sale','member_id','9','13','74','2020-08-18 08:21:32'),(2262,'customer_vendor_item','user_id','19','13','74','2020-08-18 08:21:32'),(2403,'stock_increment','member_id','6','26','123','2020-08-18 16:33:14'),(2404,'branch_item','user_id','4','26','123','2020-08-18 16:35:55'),(2405,'branch_item','user_id','1','13','125','2020-08-18 16:52:07'),(2406,'stock_increment','member_id','1','13','125','2020-08-18 16:52:07'),(2407,'document','user_id','6','26','140','2020-08-18 21:46:44'),(2408,'cash_sale','member_id','2','26','140','2020-08-18 21:46:44'),(2409,'customer_vendor_item','user_id','1','26','140','2020-08-18 21:46:44'),(2411,'sale_recognition','member_id','2','26','140','2020-08-18 21:46:55'),(2412,'delivery_challan','member_id','2','26','140','2020-08-18 21:47:22'),(2613,'vendor','user_id','3','24','145','2020-08-22 18:53:47'),(2614,'vendor','member_id','3','24','145','2020-08-22 18:53:47'),(2615,'vendor','user_id','7','26','131','2020-08-23 10:52:02'),(2616,'vendor','member_id','7','26','131','2020-08-23 10:52:02'),(2781,'branch_item','user_id','1028','26','131','2020-08-24 12:13:40'),(2782,'stock_increment','member_id','1028','26','131','2020-08-24 12:13:40'),(2918,'document','user_id','4','23','147','2020-08-26 13:24:59'),(2919,'cash_sale','member_id','3','23','147','2020-08-26 13:24:59'),(2920,'customer_vendor_item','user_id','94','23','147','2020-08-26 13:24:59'),(2945,'customer','user_id','1','50','83','2020-08-26 13:35:23'),(2946,'customer','member_id','1','50','83','2020-08-26 13:35:23'),(2959,'admin','user_id','3','24','86','2020-08-27 11:17:55'),(2960,'admin','member_id','3','24','86','2020-08-27 11:17:55'),(3019,'activate_branch','001000000000100000000240000000086000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-08-27 15:22:06'),(3020,'document','user_id','465','58','148','2020-08-27 16:11:04'),(3021,'stock_recognition','member_id','465','58','148','2020-08-27 16:11:04'),(3350,'document','user_id','34','1','78','2020-08-28 19:28:07'),(3351,'cash_sale','member_id','3','1','78','2020-08-28 19:28:07'),(3352,'customer_vendor_item','user_id','10','1','78','2020-08-28 19:28:07'),(3516,'stock_recognition','member_id','2','56','117','2020-08-29 12:54:43'),(3517,'cash_bill','member_id','2','56','117','2020-08-29 14:52:09'),(3521,'document','user_id','1','50','149','2020-08-29 16:01:22'),(3522,'cash_sale','member_id','1','50','149','2020-08-29 16:01:22'),(3523,'customer_vendor_item','user_id','11','50','149','2020-08-29 16:01:22'),(3535,'document','user_id','8','50','150','2020-08-29 16:08:32'),(3536,'cash_sale','member_id','8','50','150','2020-08-29 16:08:32'),(3537,'customer_vendor_item','user_id','33','50','150','2020-08-29 16:08:32'),(3571,'document','user_id','16','26','152','2020-08-30 00:00:01'),(3572,'undelivered_cancel','member_id','2','26','152','2020-08-30 00:00:01'),(3573,'document','user_id','1650','56','154','2020-08-30 11:16:38'),(3574,'cash_sale','member_id','2','56','154','2020-08-30 11:16:38'),(3575,'customer_vendor_item','user_id','772','56','154','2020-08-30 11:16:38'),(3605,'sale_recognition','member_id','5','56','154','2020-08-30 11:43:47'),(3606,'delivery_challan','member_id','7','56','154','2020-08-30 11:52:24'),(3607,'stock_recognition','member_id','120','56','154','2020-08-30 12:02:21'),(3610,'document','user_id','368','50','153','2020-08-30 13:01:47'),(3611,'cash_sale','member_id','142','50','153','2020-08-30 13:01:47'),(3612,'customer_vendor_item','user_id','2015','50','153','2020-08-30 13:01:47'),(3652,'delivery_challan','member_id','144','50','153','2020-08-30 13:02:30'),(3653,'document','user_id','843','56','155','2020-08-30 17:10:31'),(3654,'stock_recognition','member_id','3','56','155','2020-08-30 17:10:31'),(3655,'cash_sale','member_id','2','56','155','2020-08-30 17:14:55'),(3656,'customer_vendor_item','user_id','685','56','155','2020-08-30 17:14:55'),(3664,'delivery_challan','member_id','2','56','155','2020-08-30 17:15:19'),(3665,'sale_return','member_id','1','56','155','2020-08-30 17:31:48'),(3666,'cash_bill','member_id','682','56','155','2020-08-30 17:34:40'),(3669,'undelivered_cancel','member_id','1','56','155','2020-08-30 17:49:33'),(3670,'customer','user_id','1814','1','78','2020-08-30 19:06:52'),(3671,'customer','member_id','1814','1','78','2020-08-30 19:06:52'),(3672,'item','user_id','1646','1','78','2020-08-30 19:07:12'),(3673,'branch_item','user_id','1000','1','78','2020-08-30 19:08:09'),(3674,'stock_increment','member_id','2','1','78','2020-08-30 19:08:09'),(3675,'branch_item','user_id','5584','1','91','2020-08-30 19:11:48'),(3676,'document','user_id','18','1','91','2020-08-30 19:11:48'),(3677,'stock_increment','member_id','14','1','91','2020-08-30 19:11:48'),(3678,'vendor','user_id','17','24','156','2020-08-30 21:08:46'),(3679,'vendor','member_id','17','24','156','2020-08-30 21:08:46'),(3680,'cash_sale','member_id','6','26','152','2020-08-30 22:27:11'),(3681,'customer_vendor_item','user_id','52','26','152','2020-08-30 22:27:12'),(3688,'sale_recognition','member_id','1','26','152','2020-08-30 22:28:07'),(3689,'delivery_challan','member_id','1','26','152','2020-08-30 22:28:49'),(3690,'sale_return','member_id','1','26','152','2020-08-30 22:30:15'),(3737,'stock_recognition','member_id','5','26','152','2020-08-31 00:11:40'),(4100,'stock_out_recognition','member_id','21','26','131','2020-08-31 15:40:59'),(4156,'document','user_id','4','27','108','2020-08-31 18:18:44'),(4157,'cash_sale','member_id','4','27','108','2020-08-31 18:18:44'),(4158,'customer_vendor_item','user_id','4','27','108','2020-08-31 18:18:44'),(4180,'cash_sale','member_id','1','1','91','2020-09-01 08:30:14'),(4181,'customer_vendor_item','user_id','7','1','91','2020-09-01 08:30:14'),(4189,'sale_recognition','member_id','3','1','91','2020-09-01 08:32:24'),(4199,'activate_branch','001000000001400000000270000000022000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-09-01 10:29:25'),(4200,'activate_branch','001000000000200000000270000000022000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-09-01 10:29:59'),(4201,'activate_branch','001000000000100000000270000000022000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-09-01 10:32:08'),(4202,'activate_branch','001000000000800000000270000000022000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-09-01 10:32:41'),(4224,'transfer_bill','member_id','1','26','131','2020-09-01 12:43:24'),(4225,'transferred_bill','member_id','1','26','131','2020-09-01 12:43:24'),(4319,'stock_recognition','member_id','81','50','153','2020-09-01 19:36:26'),(4320,'stock_out_recognition','member_id','2','51','82','2020-09-02 00:08:22'),(4321,'transfer_bill','member_id','1','51','82','2020-09-02 09:06:21'),(4322,'transferred_bill','member_id','1','51','82','2020-09-02 09:06:21'),(4323,'branch_item','user_id','0','51','82','2020-09-02 09:06:21'),(4382,'vendor','user_id','1','27','108','2020-09-02 17:04:10'),(4383,'vendor','member_id','1','27','108','2020-09-02 17:04:10'),(4483,'document','user_id','200','51','172','2020-09-02 21:56:53'),(4484,'stock_recognition','member_id','52','51','172','2020-09-02 21:56:53'),(4485,'stock_out_recognition','member_id','20','51','172','2020-09-02 22:10:09'),(4537,'cash_sale','member_id','63','51','172','2020-09-03 12:36:58'),(4538,'customer_vendor_item','user_id','1173','51','172','2020-09-03 12:36:58'),(4550,'delivery_challan','member_id','65','51','172','2020-09-03 12:37:11'),(4666,'customer','user_id','59','26','131','2020-09-03 15:20:14'),(4667,'customer','member_id','59','26','131','2020-09-03 15:20:14'),(4788,'activate_branch','001000000000500000000270000000022000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2020-09-03 17:40:24'),(5024,'document','user_id','2','51','176','2020-09-04 12:42:01'),(5025,'stock_recognition','member_id','1','51','176','2020-09-04 12:42:01'),(5026,'stock_out_recognition','member_id','1','51','176','2020-09-04 13:00:04'),(5267,'stock_out_recognition','member_id','1','50','153','2020-09-05 21:48:24'),(5370,'customer','user_id','7','51','172','2020-09-06 13:54:28'),(5371,'customer','member_id','7','51','172','2020-09-06 13:54:28'),(5737,'document','user_id','1023','57','183','2020-09-07 12:46:37'),(5738,'stock_recognition','member_id','1023','57','183','2020-09-07 12:46:37'),(5850,'document','user_id','2647','58','185','2020-09-07 15:09:08'),(5851,'stock_recognition','member_id','2647','58','185','2020-09-07 15:09:08'),(6672,'delivery_challan','member_id','1','23','147','2020-09-08 20:36:41'),(6673,'item','user_id','37','56','155','2020-09-08 21:11:01'),(6674,'branch_item','user_id','152','56','155','2020-09-08 21:17:17'),(6675,'stock_increment','member_id','152','56','155','2020-09-08 21:17:17'),(6724,'document','user_id','287','51','189','2020-09-09 12:15:36'),(6725,'delivery_challan','member_id','118','51','189','2020-09-09 12:15:36'),(6727,'cash_sale','member_id','111','51','189','2020-09-09 12:57:08'),(6728,'customer_vendor_item','user_id','1612','51','189','2020-09-09 12:57:08'),(6779,'stock_recognition','member_id','28','51','189','2020-09-09 15:46:19'),(7157,'stock_out_recognition','member_id','30','51','189','2020-09-10 15:50:41'),(7792,'customer','user_id','1','51','189','2020-09-14 10:17:10'),(7793,'customer','member_id','1','51','189','2020-09-14 10:17:10'),(8152,'document','user_id','502','50','200','2020-09-14 19:56:29'),(8153,'cash_sale','member_id','235','50','200','2020-09-14 19:56:29'),(8154,'customer_vendor_item','user_id','3235','50','200','2020-09-14 19:56:29'),(8184,'delivery_challan','member_id','245','50','200','2020-09-14 20:33:04'),(9673,'document','user_id','342','51','210','2020-09-19 15:11:54'),(9674,'cash_sale','member_id','128','51','210','2020-09-19 15:11:54'),(9675,'customer_vendor_item','user_id','1833','51','210','2020-09-19 15:11:54'),(9705,'delivery_challan','member_id','116','51','210','2020-09-19 15:17:38'),(9707,'stock_out_recognition','member_id','33','51','210','2020-09-19 15:27:36'),(9751,'stock_recognition','member_id','41','51','210','2020-09-19 15:37:05'),(11030,'customer','user_id','7','51','210','2020-09-24 16:33:54'),(11031,'customer','member_id','7','51','210','2020-09-24 16:33:54'),(11270,'customer','user_id','11','50','200','2020-09-26 15:36:37'),(11271,'customer','member_id','11','50','200','2020-09-26 15:36:37'),(11555,'document','user_id','1','51','209','2020-09-27 20:26:26'),(11556,'delivery_challan','member_id','1','51','209','2020-09-27 20:26:26'),(11557,'document','user_id','1','50','198','2020-09-27 20:26:37'),(11558,'delivery_challan','member_id','1','50','198','2020-09-27 20:26:37'),(12625,'stock_recognition','member_id','8','50','200','2020-10-01 16:34:56'),(12735,'document','user_id','12','23','223','2020-10-01 20:03:26'),(12736,'cash_sale','member_id','6','23','223','2020-10-01 20:03:26'),(12737,'customer_vendor_item','user_id','64','23','223','2020-10-01 20:03:26'),(12821,'item','user_id','7','51','210','2020-10-03 17:51:23'),(13007,'delivery_challan','member_id','6','23','223','2020-10-03 20:24:13'),(13010,'stock_out_recognition','member_id','6','50','200','2020-10-03 20:50:33'),(13284,'branch_item','user_id','24','51','210','2020-10-04 18:49:29'),(13285,'stock_increment','member_id','24','51','210','2020-10-04 18:49:29'),(13286,'item','user_id','2','50','200','2020-10-04 18:49:49'),(13287,'branch_item','user_id','8','50','200','2020-10-04 18:49:49'),(13288,'stock_increment','member_id','8','50','200','2020-10-04 18:49:49'),(13390,'document','user_id','1','51','229','2020-10-04 21:02:33'),(13391,'delivery_challan','member_id','1','51','229','2020-10-04 21:02:33'),(13392,'document','user_id','3292','57','232','2020-10-04 21:36:45'),(13393,'stock_recognition','member_id','3292','57','232','2020-10-04 21:36:45'),(13403,'document','user_id','139','51','236','2020-10-05 11:53:51'),(13404,'cash_sale','member_id','53','51','236','2020-10-05 11:53:51'),(13405,'customer_vendor_item','user_id','752','51','236','2020-10-05 11:53:51'),(13407,'delivery_challan','member_id','45','51','236','2020-10-05 11:54:55'),(13417,'stock_recognition','member_id','10','51','236','2020-10-05 12:59:27'),(13419,'item','user_id','6','51','236','2020-10-05 13:37:32'),(13420,'branch_item','user_id','24','51','236','2020-10-05 13:37:32'),(13421,'stock_increment','member_id','24','51','236','2020-10-05 13:37:32'),(13521,'customer','user_id','5','51','236','2020-10-05 15:21:07'),(13522,'customer','member_id','5','51','236','2020-10-05 15:21:07'),(13563,'stock_out_recognition','member_id','7','51','236','2020-10-05 17:20:57'),(14164,'document','user_id','1','51','240','2020-10-06 20:30:03'),(14165,'delivery_challan','member_id','1','51','240','2020-10-06 20:30:03'),(14181,'document','user_id','3','51','241','2020-10-06 23:36:24'),(14182,'delivery_challan','member_id','3','51','241','2020-10-06 23:36:24'),(14944,'document','user_id','608','51','246','2020-10-10 09:49:46'),(14945,'delivery_challan','member_id','181','51','246','2020-10-10 09:49:46'),(14957,'cash_sale','member_id','193','51','246','2020-10-10 11:17:53'),(14958,'customer_vendor_item','user_id','3419','51','246','2020-10-10 11:17:53'),(14984,'stock_out_recognition','member_id','21','51','246','2020-10-10 11:58:36'),(14985,'customer','user_id','31','51','246','2020-10-10 12:23:07'),(14986,'customer','member_id','31','51','246','2020-10-10 12:23:07'),(15029,'document','user_id','9226','50','252','2020-10-10 13:23:34'),(15030,'delivery_challan','member_id','4347','50','252','2020-10-10 13:23:34'),(15031,'cash_sale','member_id','4379','50','252','2020-10-10 13:35:55'),(15032,'customer_vendor_item','user_id','40174','50','252','2020-10-10 13:35:55'),(15045,'stock_recognition','member_id','85','51','246','2020-10-10 13:39:09'),(15056,'customer','user_id','97','50','252','2020-10-10 14:07:17'),(15057,'customer','member_id','97','50','252','2020-10-10 14:07:17'),(15183,'branch_item','user_id','16','50','252','2020-10-10 16:15:14'),(15184,'stock_increment','member_id','16','50','252','2020-10-10 16:15:15'),(15636,'item','user_id','32','51','246','2020-10-11 19:57:43'),(15637,'branch_item','user_id','128','51','246','2020-10-11 19:57:43'),(15638,'stock_increment','member_id','128','51','246','2020-10-11 19:57:43'),(15838,'item','user_id','3','50','252','2020-10-12 14:55:00'),(16203,'document','user_id','4','51','258','2020-10-12 20:33:08'),(16204,'delivery_challan','member_id','4','51','258','2020-10-12 20:33:08'),(16868,'stock_out_recognition','member_id','6','50','252','2020-10-14 14:16:36'),(17759,'item','user_id','2','27','141','2020-10-15 21:58:14'),(17760,'branch_item','user_id','2','27','141','2020-10-15 21:58:14'),(17761,'document','user_id','2','27','141','2020-10-15 21:58:14'),(17762,'stock_increment','member_id','2','27','141','2020-10-15 21:58:14'),(18386,'document','user_id','3','23','276','2020-10-17 21:56:06'),(18387,'cash_sale','member_id','2','23','276','2020-10-17 21:56:06'),(18388,'customer_vendor_item','user_id','22','23','276','2020-10-17 21:56:06'),(18411,'delivery_challan','member_id','1','23','276','2020-10-17 22:40:21'),(19058,'document','user_id','1','57','238','2020-10-18 18:28:45'),(19059,'stock_recognition','member_id','1','57','238','2020-10-18 18:28:45'),(20600,'admin','user_id','1','24','279','2020-10-21 11:20:17'),(20601,'admin','member_id','1','24','279','2020-10-21 11:20:17'),(20749,'document','user_id','595','51','292','2020-10-21 15:44:33'),(20750,'cash_sale','member_id','268','51','292','2020-10-21 15:44:33'),(20751,'customer_vendor_item','user_id','4329','51','292','2020-10-21 15:44:34'),(20883,'delivery_challan','member_id','241','51','292','2020-10-21 16:39:18'),(21295,'stock_recognition','member_id','71','51','292','2020-10-21 21:43:29'),(21353,'customer','user_id','24','51','292','2020-10-22 10:49:11'),(21354,'customer','member_id','24','51','292','2020-10-22 10:49:11'),(21391,'stock_out_recognition','member_id','15','51','292','2020-10-22 11:52:18'),(22969,'admin','user_id','3','24','300','2020-10-27 12:45:08'),(22970,'admin','member_id','3','24','300','2020-10-27 12:45:08'),(24551,'document','user_id','3','23','295','2020-10-28 20:36:05'),(24552,'cash_sale','member_id','3','23','295','2020-10-28 20:36:05'),(24553,'customer_vendor_item','user_id','14','23','295','2020-10-28 20:36:05'),(25519,'document','user_id','4','23','316','2020-10-29 22:39:19'),(25520,'cash_sale','member_id','2','23','316','2020-10-29 22:39:19'),(25521,'customer_vendor_item','user_id','4','23','316','2020-10-29 22:39:19'),(25525,'delivery_challan','member_id','2','23','316','2020-10-29 22:40:11'),(25528,'document','user_id','276','26','321','2020-10-31 11:15:43'),(25529,'undelivered_cancel','member_id','3','26','321','2020-10-31 11:15:43'),(25581,'item','user_id','36','26','321','2020-10-31 13:28:58'),(25582,'branch_item','user_id','144','26','321','2020-10-31 13:28:58'),(25583,'stock_increment','member_id','144','26','321','2020-10-31 13:28:58'),(26157,'document','user_id','1','51','294','2020-10-31 22:29:59'),(26158,'delivery_challan','member_id','1','51','294','2020-10-31 22:29:59'),(26775,'stock_recognition','member_id','53','50','252','2020-11-01 21:53:26'),(27563,'document','user_id','14','23','330','2020-11-02 21:24:03'),(27564,'cash_sale','member_id','9','23','330','2020-11-02 21:24:03'),(27565,'customer_vendor_item','user_id','57','23','330','2020-11-02 21:24:03'),(27582,'delivery_challan','member_id','5','23','330','2020-11-02 21:25:07'),(27609,'customer','user_id','3','23','330','2020-11-02 21:39:34'),(27610,'customer','member_id','3','23','330','2020-11-02 21:39:34'),(27766,'delivery_challan','member_id','63','26','321','2020-11-03 15:58:00'),(28411,'cash_sale','member_id','7','26','321','2020-11-04 10:23:01'),(28412,'customer_vendor_item','user_id','40','26','321','2020-11-04 10:23:01'),(28657,'document','user_id','932','51','340','2020-11-04 18:40:26'),(28658,'cash_sale','member_id','430','51','340','2020-11-04 18:40:26'),(28659,'customer_vendor_item','user_id','4776','51','340','2020-11-04 18:40:26'),(28667,'customer','user_id','34','51','340','2020-11-04 18:48:28'),(28668,'customer','member_id','34','51','340','2020-11-04 18:48:28'),(28670,'delivery_challan','member_id','385','51','340','2020-11-04 18:51:30'),(28925,'document','user_id','1','57','343','2020-11-04 21:45:16'),(28926,'stock_recognition','member_id','1','57','343','2020-11-04 21:45:16'),(29023,'stock_recognition','member_id','106','51','340','2020-11-04 22:46:42'),(29377,'stock_out_recognition','member_id','11','51','340','2020-11-05 14:34:46'),(29450,'document','user_id','2','51','348','2020-11-05 16:32:47'),(29451,'delivery_challan','member_id','2','51','348','2020-11-05 16:32:47'),(30277,'customer','user_id','4','26','321','2020-11-05 23:56:43'),(30278,'customer','member_id','4','26','321','2020-11-05 23:56:43'),(30379,'stock_recognition','member_id','59','26','321','2020-11-06 00:33:00'),(30414,'cash_bill','member_id','1348','56','154','2020-11-06 11:31:05'),(30633,'item','user_id','234','26','359','2020-11-08 15:55:35'),(30634,'branch_item','user_id','932','26','359','2020-11-08 15:55:35'),(30635,'document','user_id','1188','26','359','2020-11-08 15:55:35'),(30636,'stock_increment','member_id','932','26','359','2020-11-08 15:55:35'),(30699,'document','user_id','14140','58','365','2020-11-08 17:14:06'),(30700,'stock_recognition','member_id','13168','58','365','2020-11-08 17:14:06'),(30769,'document','user_id','14','23','367','2020-11-08 18:47:19'),(30770,'cash_sale','member_id','9','23','367','2020-11-08 18:47:19'),(30771,'customer_vendor_item','user_id','87','23','367','2020-11-08 18:47:19'),(30775,'delivery_challan','member_id','5','23','367','2020-11-08 18:47:33'),(31439,'document','user_id','1936','57','373','2020-11-09 14:12:05'),(31440,'stock_recognition','member_id','1936','57','373','2020-11-09 14:12:05'),(32048,'stock_out_recognition','member_id','1','26','359','2020-11-10 10:44:44'),(32049,'cash_sale','member_id','70','26','359','2020-11-10 11:07:21'),(32050,'customer_vendor_item','user_id','570','26','359','2020-11-10 11:07:21'),(32051,'delivery_challan','member_id','161','26','359','2020-11-10 11:07:31'),(32122,'stock_recognition','member_id','13','26','359','2020-11-10 11:14:48'),(35371,'document','user_id','38','26','391','2020-11-14 13:31:30'),(35372,'cash_bill','member_id','32','26','391','2020-11-14 13:31:30'),(35373,'customer_vendor_item','user_id','32','26','391','2020-11-14 13:31:30'),(35601,'stock_recognition','member_id','6','26','391','2020-11-14 19:00:34'),(37343,'customer','user_id','4','51','400','2020-11-17 10:52:46'),(37344,'customer','member_id','4','51','400','2020-11-17 10:52:46'),(37345,'document','user_id','219','51','400','2020-11-17 11:09:36'),(37346,'cash_sale','member_id','100','51','400','2020-11-17 11:09:36'),(37347,'customer_vendor_item','user_id','1269','51','400','2020-11-17 11:09:36'),(37385,'stock_recognition','member_id','8','51','400','2020-11-17 12:33:07'),(37386,'stock_out_recognition','member_id','4','51','400','2020-11-17 12:47:33'),(37404,'delivery_challan','member_id','107','51','400','2020-11-17 13:20:13'),(37682,'vendor','user_id','2','26','359','2020-11-17 18:10:40'),(37683,'vendor','member_id','2','26','359','2020-11-17 18:10:40'),(38802,'cash_bill','member_id','3','26','359','2020-11-19 11:58:09'),(39260,'document','user_id','1341','51','420','2020-11-19 18:14:55'),(39261,'cash_sale','member_id','624','51','420','2020-11-19 18:14:55'),(39262,'customer_vendor_item','user_id','7446','51','420','2020-11-19 18:14:55'),(39522,'document','user_id','841','57','423','2020-11-19 21:40:20'),(39523,'stock_recognition','member_id','841','57','423','2020-11-19 21:40:20'),(39524,'stock_recognition','member_id','76','51','420','2020-11-21 10:23:18'),(39525,'customer','user_id','55','51','420','2020-11-21 10:46:09'),(39526,'customer','member_id','55','51','420','2020-11-21 10:46:09'),(39698,'delivery_challan','member_id','620','51','420','2020-11-21 12:23:03'),(39714,'stock_out_recognition','member_id','21','51','420','2020-11-21 13:40:24'),(42794,'document','user_id','2099','57','444','2020-11-26 15:06:33'),(42795,'stock_recognition','member_id','2099','57','444','2020-11-26 15:06:33'),(43467,'undelivered_cancel','member_id','2','26','359','2020-11-28 13:22:46'),(44637,'document','user_id','1','57','445','2020-11-30 14:24:50'),(44638,'stock_recognition','member_id','1','57','445','2020-11-30 14:24:50'),(48107,'document','user_id','65','23','471','2020-12-05 17:19:58'),(48108,'cash_sale','member_id','37','23','471','2020-12-05 17:19:58'),(48109,'customer_vendor_item','user_id','309','23','471','2020-12-05 17:19:58'),(49213,'delivery_challan','member_id','28','23','471','2020-12-06 21:33:35'),(49752,'document','user_id','1357','57','490','2020-12-07 20:03:53'),(49753,'stock_recognition','member_id','1357','57','490','2020-12-07 20:03:53'),(50920,'document','user_id','3978','51','496','2020-12-10 10:38:23'),(50921,'stock_recognition','member_id','273','51','496','2020-12-10 10:38:23'),(50922,'stock_out_recognition','member_id','70','51','496','2020-12-10 10:43:35'),(50929,'customer','user_id','99','51','496','2020-12-10 11:20:25'),(50930,'customer','member_id','99','51','496','2020-12-10 11:20:25'),(51010,'delivery_challan','member_id','1860','51','496','2020-12-10 12:14:06'),(51021,'cash_sale','member_id','1706','51','496','2020-12-10 12:39:17'),(51022,'customer_vendor_item','user_id','16089','51','496','2020-12-10 12:39:18'),(52681,'item','user_id','42','56','154','2020-12-14 14:29:58'),(52682,'branch_item','user_id','168','56','154','2020-12-14 14:29:58'),(52683,'stock_increment','member_id','168','56','154','2020-12-14 14:29:58'),(52989,'document','user_id','2','57','488','2020-12-14 18:21:19'),(52990,'stock_recognition','member_id','2','57','488','2020-12-14 18:21:19'),(55888,'document','user_id','2446','57','513','2020-12-21 18:38:06'),(55889,'stock_recognition','member_id','2441','57','513','2020-12-21 18:38:06'),(55971,'document','user_id','1','57','510','2020-12-21 19:27:55'),(55972,'stock_recognition','member_id','1','57','510','2020-12-21 19:27:55'),(56644,'vendor','user_id','4','56','154','2020-12-23 12:43:21'),(56645,'vendor','member_id','4','56','154','2020-12-23 12:43:21'),(64097,'cash_sale_draft','member_id','69','51','496','2021-01-04 17:34:01'),(64108,'cash_sale_draft','member_id','425','50','252','2021-01-04 17:42:55'),(64109,'document','user_id','1','32','503','2021-01-04 17:48:53'),(64110,'cash_sale_draft','member_id','1','32','503','2021-01-04 17:48:53'),(64817,'cash_sale_draft','member_id','5','26','359','2021-01-05 15:45:59'),(65218,'stock_recognition_draft','member_id','5','57','513','2021-01-05 22:51:57'),(65219,'stock_recognition_draft','member_id','1','26','359','2021-01-06 10:50:20'),(65871,'customer','user_id','1','26','359','2021-01-06 19:10:57'),(65872,'customer','member_id','1','26','359','2021-01-06 19:10:57'),(66023,'document','user_id','13','57','543','2021-01-06 20:40:49'),(66024,'stock_recognition','member_id','13','57','543','2021-01-06 20:40:49'),(66211,'document','user_id','7391','57','544','2021-01-06 21:48:10'),(66212,'stock_recognition','member_id','6516','57','544','2021-01-06 21:48:10'),(66690,'stock_recognition_draft','member_id','875','57','544','2021-01-07 19:26:22'),(67196,'stock_recognition_draft','member_id','972','58','365','2021-01-09 14:29:53'),(67318,'document','user_id','1','26','360','2021-01-09 18:20:38'),(67319,'delivery_challan','member_id','1','26','360','2021-01-09 18:20:38'),(67984,'document','user_id','1','23','518','2021-01-10 20:49:21'),(67985,'delivery_challan','member_id','1','23','518','2021-01-10 20:49:21'),(68074,'document','user_id','12','58','366','2021-01-11 11:58:14'),(68075,'stock_recognition','member_id','12','58','366','2021-01-11 11:58:14'),(68119,'document','user_id','2258','26','555','2021-01-11 14:08:04'),(68120,'delivery_challan','member_id','231','26','555','2021-01-11 14:08:04'),(68371,'item','user_id','227','26','555','2021-01-11 17:17:31'),(68372,'branch_item','user_id','908','26','555','2021-01-11 17:17:31'),(68373,'stock_increment','member_id','908','26','555','2021-01-11 17:17:32'),(72834,'document','user_id','1','24','466','2021-01-18 14:40:08'),(72835,'cash_sale','member_id','1','24','466','2021-01-18 14:40:08'),(72836,'customer_vendor_item','user_id','1','24','466','2021-01-18 14:40:08'),(73301,'document','user_id','23','57','565','2021-01-19 10:48:33'),(73302,'stock_recognition','member_id','11','57','565','2021-01-19 10:48:33'),(75504,'stock_recognition_draft','member_id','272','26','555','2021-01-24 18:51:53'),(75627,'vendor','user_id','10','26','555','2021-01-25 12:18:05'),(75628,'vendor','member_id','10','26','555','2021-01-25 12:18:05'),(76666,'activate_branch','001000000000100000000240000000279000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2021-01-27 12:59:56'),(76667,'cash_bill','member_id','30','26','555','2021-01-27 13:59:19'),(76668,'customer_vendor_item','user_id','156','26','555','2021-01-27 13:59:20'),(76894,'undelivered_cancel','member_id','60','26','555','2021-01-27 17:52:18'),(77801,'stock_recognition_draft','member_id','12','57','565','2021-01-30 18:04:49'),(77873,'stock_out_recognition','member_id','15','1','78','2021-01-30 21:40:03'),(78423,'document','user_id','1','23','593','2021-01-31 22:11:30'),(78424,'cash_sale_draft','member_id','1','23','593','2021-01-31 22:11:30'),(79675,'cash_sale_draft','member_id','310','26','555','2021-02-03 11:54:08'),(79676,'cash_sale','member_id','119','26','555','2021-02-03 12:07:12'),(79741,'document','user_id','2','1','387','2021-02-03 14:45:19'),(79742,'cash_sale_draft','member_id','1','1','387','2021-02-03 14:45:19'),(79743,'cash_sale','member_id','1','1','387','2021-02-03 14:47:36'),(79744,'customer_vendor_item','user_id','0','1','387','2021-02-03 14:47:36'),(80074,'stock_recognition','member_id','326','26','555','2021-02-04 12:10:48'),(80434,'document','user_id','706','51','610','2021-02-06 14:19:18'),(80435,'delivery_challan','member_id','332','51','610','2021-02-06 14:19:18'),(80436,'stock_recognition','member_id','48','51','610','2021-02-06 14:21:44'),(80437,'stock_out_recognition','member_id','16','51','610','2021-02-06 14:25:58'),(80438,'cash_sale','member_id','287','51','610','2021-02-06 14:40:11'),(80439,'customer_vendor_item','user_id','2482','51','610','2021-02-06 14:40:11'),(80586,'customer','user_id','24','51','610','2021-02-06 16:59:30'),(80587,'customer','member_id','24','51','610','2021-02-06 16:59:30'),(80711,'cash_sale_draft','member_id','23','51','610','2021-02-06 18:34:41'),(83493,'document','user_id','2111','57','630','2021-02-15 11:21:35'),(83494,'stock_recognition','member_id','1726','57','630','2021-02-15 11:21:35'),(83559,'stock_recognition_draft','member_id','385','57','630','2021-02-15 12:35:11'),(84831,'document','user_id','3','26','578','2021-02-20 17:47:26'),(84832,'cash_sale_draft','member_id','1','26','578','2021-02-20 17:47:26'),(84833,'stock_recognition_draft','member_id','2','26','578','2021-02-20 17:50:36'),(84880,'document','user_id','121','51','640','2021-02-22 10:59:30'),(84881,'delivery_challan','member_id','53','51','640','2021-02-22 10:59:30'),(84882,'cash_sale','member_id','52','51','640','2021-02-22 11:07:49'),(84883,'customer_vendor_item','user_id','429','51','640','2021-02-22 11:07:50'),(84905,'stock_recognition','member_id','5','51','640','2021-02-22 11:24:10'),(84906,'stock_out_recognition','member_id','4','51','640','2021-02-22 11:27:13'),(85271,'customer','user_id','1','51','640','2021-02-22 20:35:35'),(85272,'customer','member_id','1','51','640','2021-02-22 20:35:35'),(85273,'cash_sale_draft','member_id','7','51','640','2021-02-22 21:22:08'),(85586,'document','user_id','2','57','639','2021-02-24 16:18:12'),(85587,'stock_recognition','member_id','2','57','639','2021-02-24 16:18:12'),(85777,'document','user_id','85','51','655','2021-02-25 10:20:41'),(85778,'delivery_challan','member_id','40','51','655','2021-02-25 10:20:41'),(85779,'cash_sale','member_id','34','51','655','2021-02-25 10:27:14'),(85780,'customer_vendor_item','user_id','231','51','655','2021-02-25 10:27:14'),(85791,'stock_recognition','member_id','7','51','655','2021-02-25 11:33:17'),(85792,'stock_out_recognition','member_id','4','51','655','2021-02-25 11:46:24'),(85802,'customer','user_id','4','51','655','2021-02-25 11:59:07'),(85803,'customer','member_id','4','51','655','2021-02-25 11:59:07'),(85906,'customer','user_id','1','26','555','2021-02-25 15:05:35'),(85907,'customer','member_id','1','26','555','2021-02-25 15:05:35'),(86243,'activate_branch','001000000000100000000250000000019000000000000000000000000000000000','011000000000100000000010000000002000000000000000000000000000000000','','','2021-02-28 10:34:49'),(86368,'document','user_id','186','51','673','2021-03-01 12:26:18'),(86369,'cash_sale','member_id','83','51','673','2021-03-01 12:26:18'),(86370,'customer_vendor_item','user_id','1112','51','673','2021-03-01 12:26:18'),(86712,'delivery_challan','member_id','76','51','673','2021-03-01 13:05:35'),(86983,'customer','user_id','5','51','673','2021-03-01 18:10:03'),(86984,'customer','member_id','5','51','673','2021-03-01 18:10:03'),(87002,'cash_sale_draft','member_id','14','51','673','2021-03-01 18:39:44'),(87209,'stock_recognition','member_id','5','51','673','2021-03-02 10:46:56'),(87234,'stock_out_recognition','member_id','8','51','673','2021-03-02 10:54:36'),(88376,'document','user_id','3','57','631','2021-03-06 10:50:03'),(88377,'stock_recognition','member_id','3','57','631','2021-03-06 10:50:03'),(88587,'document','user_id','168','51','700','2021-03-07 10:22:41'),(88588,'stock_recognition','member_id','6','51','700','2021-03-07 10:22:41'),(88589,'stock_out_recognition','member_id','6','51','700','2021-03-07 10:32:40'),(88590,'cash_sale','member_id','86','51','700','2021-03-07 11:56:08'),(88591,'customer_vendor_item','user_id','489','51','700','2021-03-07 11:56:09'),(88613,'delivery_challan','member_id','63','51','700','2021-03-07 12:13:10'),(88615,'admin','user_id','5','27','681','2021-03-07 13:28:37'),(88616,'admin','member_id','5','27','681','2021-03-07 13:28:37'),(88617,'activate_branch','001000000000100000000270000000681000000000000000000000000000000000','011000000000100000000240000000015000000000000000000000000000000000','','','2021-03-07 13:30:18'),(88618,'document','user_id','1','65','702','2021-03-07 13:31:11'),(88619,'cash_sale','member_id','1','65','702','2021-03-07 13:31:11'),(88620,'customer_vendor_item','user_id','1','65','702','2021-03-07 13:31:12'),(88622,'activate_branch','001000000000200000000270000000681000000000000000000000000000000000','011000000000100000000240000000015000000000000000000000000000000000','','','2021-03-07 13:46:36'),(88623,'activate_branch','001000000000300000000270000000681000000000000000000000000000000000','011000000000100000000240000000017000000000000000000000000000000000','','','2021-03-07 13:50:53'),(88660,'activate_branch','001000000000500000000270000000681000000000000000000000000000000000','011000000000100000000240000000017000000000000000000000000000000000','','','2021-03-07 14:21:35'),(88983,'cash_sale_draft','member_id','7','51','700','2021-03-07 19:17:44'),(89247,'customer','user_id','2','51','700','2021-03-08 18:25:13'),(89248,'customer','member_id','2','51','700','2021-03-08 18:25:13'),(89539,'document','user_id','178','51','726','2021-03-10 10:57:03'),(89540,'cash_sale','member_id','67','51','726','2021-03-10 10:57:03'),(89541,'customer_vendor_item','user_id','432','51','726','2021-03-10 10:57:04'),(89588,'delivery_challan','member_id','81','51','726','2021-03-10 12:33:43'),(89615,'stock_recognition','member_id','8','51','726','2021-03-10 12:43:02'),(89616,'stock_out_recognition','member_id','6','51','726','2021-03-10 12:58:23'),(89737,'cash_sale_draft','member_id','16','51','726','2021-03-10 17:14:23'),(89881,'document','user_id','5957','57','732','2021-03-11 11:02:07'),(89882,'stock_recognition','member_id','5309','57','732','2021-03-11 11:02:07'),(89885,'document','user_id','7','57','733','2021-03-11 12:56:43'),(89886,'stock_recognition','member_id','7','57','733','2021-03-11 12:56:43'),(90006,'stock_recognition_draft','member_id','548','57','732','2021-03-11 17:50:04'),(90108,'customer','user_id','4','51','726','2021-03-13 13:51:59'),(90109,'customer','member_id','4','51','726','2021-03-13 13:51:59'),(90120,'document','user_id','1','51','742','2021-03-14 11:39:06'),(90121,'cash_sale','member_id','1','51','742','2021-03-14 11:39:06'),(90122,'customer_vendor_item','user_id','22','51','742','2021-03-14 11:39:07'),(90356,'stock_recognition','member_id','14','1','78','2021-03-14 16:43:35'),(90521,'document','user_id','281','51','747','2021-03-15 10:31:03'),(90522,'stock_out_recognition','member_id','10','51','747','2021-03-15 10:31:03'),(90523,'stock_recognition','member_id','55','51','747','2021-03-15 10:49:09'),(90567,'cash_sale','member_id','105','51','747','2021-03-15 11:55:21'),(90568,'customer_vendor_item','user_id','625','51','747','2021-03-15 11:55:21'),(90577,'delivery_challan','member_id','98','51','747','2021-03-15 12:21:49'),(90649,'customer','user_id','9','51','747','2021-03-15 16:39:45'),(90650,'customer','member_id','9','51','747','2021-03-15 16:39:45'),(90726,'cash_sale_draft','member_id','13','51','747','2021-03-15 19:27:19'),(91653,'document','user_id','221','51','760','2021-03-21 09:59:41'),(91654,'delivery_challan','member_id','104','51','760','2021-03-21 09:59:41'),(91655,'document','user_id','1','65','712','2021-03-21 12:03:39'),(91656,'stock_recognition','member_id','1','65','712','2021-03-21 12:03:39'),(91657,'stock_recognition','member_id','6','51','760','2021-03-21 12:32:04'),(91754,'cash_sale','member_id','96','51','760','2021-03-21 18:23:17'),(91755,'customer_vendor_item','user_id','773','51','760','2021-03-21 18:23:17'),(91757,'cash_sale_draft','member_id','12','51','760','2021-03-21 18:31:54'),(91870,'stock_out_recognition','member_id','3','51','760','2021-03-22 10:48:32'),(91936,'document','user_id','3','65','772','2021-03-22 14:00:02'),(91937,'stock_recognition_draft','member_id','1','65','772','2021-03-22 14:00:02'),(92218,'stock_recognition','member_id','2','65','772','2021-03-22 18:26:20'),(92335,'document','user_id','36','65','770','2021-03-22 20:45:47'),(92336,'stock_recognition','member_id','23','65','770','2021-03-22 20:45:47'),(92337,'delivery_challan','member_id','6','65','770','2021-03-22 20:47:37'),(92353,'stock_recognition_draft','member_id','3','65','770','2021-03-22 21:19:29'),(92354,'document','user_id','18','66','769','2021-03-22 21:22:34'),(92355,'stock_recognition','member_id','15','66','769','2021-03-22 21:22:34'),(92356,'cash_sale','member_id','4','65','770','2021-03-22 21:44:02'),(92357,'customer_vendor_item','user_id','26','65','770','2021-03-22 21:44:02'),(92427,'cash_sale_draft','member_id','1','66','769','2021-03-23 12:09:23'),(92428,'cash_sale','member_id','1','66','769','2021-03-23 12:10:20'),(92429,'customer_vendor_item','user_id','20','66','769','2021-03-23 12:10:20'),(92724,'document','user_id','21','67','715','2021-03-23 17:55:23'),(92725,'stock_recognition_draft','member_id','1','67','715','2021-03-23 17:55:23'),(92726,'customer','user_id','2','51','760','2021-03-23 18:04:03'),(92727,'customer','member_id','2','51','760','2021-03-23 18:04:03'),(92814,'stock_recognition_draft','member_id','1','66','769','2021-03-24 11:32:47'),(92864,'cash_sale_draft','member_id','1','67','715','2021-03-24 14:16:52'),(92872,'document','user_id','7','69','709','2021-03-24 15:44:41'),(92873,'stock_recognition_draft','member_id','1','69','709','2021-03-24 15:44:41'),(93276,'document','user_id','23','65','805','2021-03-24 20:49:51'),(93277,'stock_recognition','member_id','15','65','805','2021-03-24 20:49:51'),(93278,'document','user_id','198','51','807','2021-03-25 11:08:40'),(93279,'stock_recognition','member_id','8','51','807','2021-03-25 11:08:40'),(93293,'stock_out_recognition','member_id','8','51','807','2021-03-25 11:37:14'),(93294,'cash_sale','member_id','86','51','807','2021-03-25 11:45:02'),(93295,'customer_vendor_item','user_id','561','51','807','2021-03-25 11:45:03'),(93397,'delivery_challan','member_id','89','51','807','2021-03-25 12:04:00'),(93468,'document','user_id','1','65','812','2021-03-25 16:09:39'),(93469,'stock_recognition','member_id','1','65','812','2021-03-25 16:09:39'),(93479,'cash_sale_draft','member_id','7','51','807','2021-03-25 16:19:38'),(93549,'cash_sale','member_id','10','67','715','2021-03-25 17:24:43'),(93550,'customer_vendor_item','user_id','32','67','715','2021-03-25 17:24:44'),(93590,'stock_recognition_draft','member_id','2','65','805','2021-03-27 11:26:53'),(93591,'cash_sale_draft','member_id','2','69','709','2021-03-27 11:43:56'),(93592,'cash_sale','member_id','2','65','805','2021-03-27 12:12:25'),(93593,'customer_vendor_item','user_id','29','65','805','2021-03-27 12:12:25'),(93625,'document','user_id','1','66','815','2021-03-27 12:19:55'),(93626,'cash_sale','member_id','1','66','815','2021-03-27 12:19:55'),(93627,'customer_vendor_item','user_id','1','66','815','2021-03-27 12:19:56'),(93729,'customer','user_id','5','51','807','2021-03-27 16:08:10'),(93730,'customer','member_id','5','51','807','2021-03-27 16:08:10'),(93839,'cash_sale','member_id','4','69','709','2021-03-27 17:56:27'),(93840,'customer_vendor_item','user_id','27','69','709','2021-03-27 17:56:28'),(94012,'document','user_id','8','26','572','2021-03-28 17:30:31'),(94013,'stock_recognition_draft','member_id','1','26','572','2021-03-28 17:30:31'),(94014,'stock_recognition','member_id','1','26','572','2021-03-28 17:31:34'),(94080,'item','user_id','1','26','572','2021-03-28 18:43:38'),(94081,'branch_item','user_id','4','26','572','2021-03-28 18:43:38'),(94082,'stock_increment','member_id','4','26','572','2021-03-28 18:43:39'),(94109,'cash_sale_draft','member_id','2','26','572','2021-03-28 19:03:16'),(94365,'document','user_id','3044','51','827','2021-03-31 11:36:50'),(94366,'stock_recognition','member_id','156','51','827','2021-03-31 11:36:50'),(94367,'stock_out_recognition','member_id','87','51','827','2021-03-31 11:46:08'),(94368,'delivery_challan','member_id','1368','51','827','2021-03-31 11:53:08'),(94369,'cash_sale','member_id','1251','51','827','2021-03-31 12:06:33'),(94370,'customer_vendor_item','user_id','12025','51','827','2021-03-31 12:06:33'),(94376,'cash_sale_draft','member_id','181','51','827','2021-03-31 14:49:12'),(94446,'stock_recognition','member_id','4','67','715','2021-03-31 17:57:59'),(94447,'customer','user_id','38','51','827','2021-03-31 18:08:21'),(94448,'customer','member_id','38','51','827','2021-03-31 18:08:21'),(99222,'stock_recognition_draft','member_id','1','51','827','2021-04-21 20:11:19'),(104611,'cash_sale_draft','member_id','7','57','732','2021-05-23 12:16:21'),(104620,'cash_sale','member_id','47','57','732','2021-05-23 13:34:16'),(104621,'customer_vendor_item','user_id','314','57','732','2021-05-23 13:34:17'),(104738,'delivery_challan','member_id','5','67','715','2021-05-23 18:07:36'),(104744,'delivery_challan','member_id','46','57','732','2021-05-23 18:16:49'),(106484,'document','user_id','8','23','887','2021-05-29 19:04:18'),(106485,'delivery_challan','member_id','7','23','887','2021-05-29 19:04:18'),(107230,'document','user_id','2557','57','901','2021-05-31 18:05:05'),(107231,'stock_recognition','member_id','2291','57','901','2021-05-31 18:05:05'),(107421,'sale_recognition','member_id','1','65','805','2021-05-31 21:46:46'),(107422,'delivery_challan','member_id','1','65','805','2021-05-31 21:47:18'),(107423,'transfer_bill','member_id','1','65','805','2021-05-31 21:49:46'),(107424,'transferred_bill','member_id','1','65','805','2021-05-31 21:49:46'),(107425,'branch_item','user_id','0','65','805','2021-05-31 21:49:46'),(107590,'stock_recognition_draft','member_id','99','57','901','2021-06-01 16:49:12'),(107902,'document','user_id','3','57','902','2021-06-02 11:28:11'),(107903,'stock_recognition','member_id','1','57','902','2021-06-02 11:28:11'),(108164,'transfer_bill','member_id','1','26','555','2021-06-02 17:08:11'),(108165,'transferred_bill','member_id','1','26','555','2021-06-02 17:08:11'),(108239,'cash_sale','member_id','76','57','901','2021-06-02 18:00:25'),(108240,'customer_vendor_item','user_id','444','57','901','2021-06-02 18:00:25'),(108241,'delivery_challan','member_id','75','57','901','2021-06-02 18:01:12'),(108397,'cash_sale_draft','member_id','16','57','901','2021-06-02 19:17:34'),(109699,'cash_sale_draft','member_id','2','57','902','2021-06-05 20:17:16'),(110128,'document','user_id','96','56','911','2021-06-07 11:02:08'),(110129,'cash_bill','member_id','92','56','911','2021-06-07 11:02:08'),(110130,'customer_vendor_item','user_id','57','56','911','2021-06-07 11:02:08'),(110420,'stock_recognition','member_id','1','23','887','2021-06-07 18:20:53'),(114833,'branch_item','user_id','4','56','911','2021-06-16 14:17:03'),(114834,'stock_increment','member_id','4','56','911','2021-06-16 14:17:03'),(115560,'document','user_id','84','1','921','2021-06-22 09:40:11'),(115561,'cash_sale_draft','member_id','12','1','921','2021-06-22 09:40:11'),(115562,'cash_sale','member_id','58','1','921','2021-06-22 09:45:23'),(115563,'customer_vendor_item','user_id','216','1','921','2021-06-22 09:45:24'),(115620,'delivery_challan','member_id','10','1','921','2021-06-22 13:09:59'),(115780,'sale_recognition','member_id','1','1','921','2021-06-23 10:14:57'),(115782,'stock_recognition','member_id','1','1','921','2021-06-24 10:45:15'),(115783,'transfer_bill','member_id','1','1','921','2021-06-24 10:45:45'),(115784,'transferred_bill','member_id','1','1','921','2021-06-24 10:45:45'),(115785,'branch_item','user_id','0','1','921','2021-06-24 10:45:45'),(115812,'admin','user_id','10','1','920','0000-00-00 00:00:00'),(115813,'admin','member_id','10','1','920','0000-00-00 00:00:00'),(115814,'admin','user_id','4','11','923','2021-07-12 16:22:50'),(115815,'admin','member_id','4','11','923','2021-07-12 16:22:50'),(115818,'vendor','user_id','8','11','923','2021-07-14 18:12:59'),(115819,'vendor','member_id','8','11','923','2021-07-14 18:12:59'),(115820,'vendor','user_id','2','12','924','2021-07-15 12:51:41'),(115821,'vendor','member_id','2','12','924','2021-07-15 12:51:41'),(115822,'customer','user_id','18','11','923','2021-07-15 21:59:35'),(115823,'customer','member_id','18','11','923','2021-07-15 21:59:35'),(115828,'delivery_center','user_id','6','11','923','2021-07-16 06:19:31'),(115829,'delivery_center','member_id','6','11','923','2021-07-16 06:19:31'),(115830,'office','user_id','3','11','923','2021-07-16 10:35:28'),(115831,'office','member_id','3','11','923','2021-07-16 10:35:28'),(115832,'factory','user_id','1','11','923','2021-07-16 10:35:53'),(115833,'factory','member_id','1','11','923','2021-07-16 10:35:53'),(115835,'item','user_id','31','11','923','2021-07-16 11:54:50'),(115836,'item','member_id','31','11','923','2021-07-16 11:54:50'),(115838,'branch_item','user_id','197','11','923','2021-07-17 14:10:18'),(115846,'activate_branch','','026000000000200000000110000000923000000000000000000000000000000000','000000000000400000000000000000000000000000000000000000000000000000','923','2021-07-18 12:23:04'),(115847,'document','user_id','889','11','11','2021-08-03 11:27:50'),(115848,'11','member_id','298','11','11','2021-08-03 11:27:50'),(115849,'warehouse','user_id','1','11','923','2021-08-06 11:27:00'),(115850,'warehouse','member_id','1','11','923','2021-08-06 11:27:00'),(115851,'13','member_id','124','11','11','2021-08-08 18:03:29'),(115853,'617','member_id','61','11','11','2021-08-09 10:04:14'),(115859,'15','member_id','46','11','11','2021-08-13 17:42:18'),(115862,'121','member_id','45','11','11','2021-08-17 10:48:38'),(115864,'12','member_id','11','11','11','2021-08-18 22:35:01'),(115868,'14','member_id','14','11','11','2021-08-19 13:40:18'),(115869,'722','member_id','77','11','11','2021-08-27 14:49:20'),(115870,'62','member_id','2','11','11','2021-09-11 22:47:08'),(115871,'26','member_id','75','11','11','2021-09-11 22:49:37'),(115873,'27','member_id','11','11','11','2021-09-12 02:23:36'),(115875,'28','member_id','11','11','11','2021-09-12 14:31:30'),(115876,'29','member_id','6','11','11','2021-09-13 12:01:27'),(115878,'210','member_id','4','11','11','2021-09-13 22:11:54'),(115879,'515','member_id','3','11','11','2021-09-14 15:32:37'),(115880,'516','member_id','25','11','11','2021-09-14 20:39:35'),(115881,'312','member_id','15','11','11','2021-09-15 10:23:38'),(115882,'323','member_id','15','11','11','2021-09-15 10:23:38'),(115883,'313','member_id','1','11','11','2021-09-16 11:30:58'),(115884,'324','member_id','3','11','11','2021-09-16 11:30:58'),(115885,'325','member_id','4','11','11','2021-09-16 23:34:00'),(115888,'526','member_id','1','11','11','2021-10-03 12:18:17'),(115889,'527','member_id','1','11','11','2021-10-03 12:18:17'),(115890,'618','member_id','7','11','11','2021-10-04 09:07:39'),(115891,'828','member_id','4','11','11','2021-10-15 11:01:32'),(115892,'activate_branch','','026000000000200000000110000000923000000000000000000000000000000000','001000000001000000000010000000920000000000000000000000000000000000','925','2021-10-18 21:50:11'),(115893,'619','member_id','24','11','11','2021-10-19 14:45:36'),(115894,'activate_branch','','026000000000200000000110000000923000000000000000000000000000000000','001000000001000000000010000000920000000000000000000000000000000000','926','2021-10-26 10:24:26'),(115895,'warehouse','user_id','1','5','926','2021-10-26 12:30:37'),(115896,'warehouse','member_id','1','5','926','2021-10-26 12:30:37'),(115897,'529','member_id','1','11','11','2022-01-19 08:57:34'),(115898,'branch_item_size','user_id','109','11','923','2022-01-29 15:49:13'),(115899,'activate_branch','','026000000000200000000110000000923000000000000000000000000000000000','000000000000400000000000000000000000000000000000000000000000000000','930','2022-02-04 10:19:24'),(115900,'document','user_id','1','5','5','2022-02-05 13:00:30'),(115901,'121','member_id','1','5','5','2022-02-05 13:00:30'),(115902,'office','user_id','1','11','1','2022-02-13 09:10:40'),(115903,'office','member_id','1','11','1','2022-02-13 09:10:40'),(115904,'customer','user_id','1','11','1','2022-02-13 09:11:18'),(115905,'customer','member_id','1','11','1','2022-02-13 09:11:18'),(115906,'item','user_id','1','11','1','2022-02-13 09:13:09'),(115907,'item','member_id','1','11','1','2022-02-13 09:13:09'),(115908,'branch_item','user_id','1','11','1','2022-02-13 09:13:09'),(115909,'branch_item_size','user_id','1','11','1','2022-02-13 09:13:09'),(115910,'admin','user_id','1','11','1','2022-02-13 12:41:38'),(115911,'admin','member_id','1','11','1','2022-02-13 12:41:38'),(115912,'vendor','user_id','1','11','1','2022-02-13 21:36:21'),(115913,'vendor','member_id','1','11','1','2022-02-13 21:36:21');
/*!40000 ALTER TABLE `last_updates` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `last_updates` with 1055 row(s)
--

--
-- Table structure for table `manufacture_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_row_id` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL COMMENT 'raw_material/finished_goods',
  `item_id` varchar(250) DEFAULT NULL,
  `rate` decimal(25,10) NOT NULL,
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `purchase_price_data` text,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_row_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_items`
--

LOCK TABLES `manufacture_items` WRITE;
/*!40000 ALTER TABLE `manufacture_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_items` with 0 row(s)
--

--
-- Table structure for table `manufactures`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufactures` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_row_id` varchar(250) DEFAULT NULL,
  `issue_date` date NOT NULL,
  `note` text NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `creator_id` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_row_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufactures`
--

LOCK TABLES `manufactures` WRITE;
/*!40000 ALTER TABLE `manufactures` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufactures` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufactures` with 0 row(s)
--

--
-- Table structure for table `notifications`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(250) DEFAULT NULL,
  `sender_id` varchar(250) DEFAULT NULL,
  `user_id` varchar(250) DEFAULT NULL COMMENT 'as a receiver ',
  `short_message` text,
  `message` text,
  `read_status` int(11) NOT NULL,
  `branch_id` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `type` (`type`),
  KEY `user_id` (`user_id`),
  KEY `branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `notifications` with 0 row(s)
--

--
-- Table structure for table `otp_tokens`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `otp_tokens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category` varchar(250) DEFAULT NULL,
  `token` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `expire` datetime NOT NULL,
  `mobile` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `otp_tokens`
--

LOCK TABLES `otp_tokens` WRITE;
/*!40000 ALTER TABLE `otp_tokens` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `otp_tokens` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `otp_tokens` with 0 row(s)
--

--
-- Table structure for table `page_videos`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `page_videos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page` varchar(250) DEFAULT NULL,
  `source_key` text NOT NULL,
  `category` text NOT NULL,
  `title` text NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `page` (`page`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `page_videos`
--

LOCK TABLES `page_videos` WRITE;
/*!40000 ALTER TABLE `page_videos` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `page_videos` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `page_videos` with 0 row(s)
--

--
-- Table structure for table `payments`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(250) NOT NULL,
  `document_id` varchar(100) DEFAULT NULL,
  `document_id_of` varchar(100) NOT NULL DEFAULT '',
  `bank_id` varchar(250) DEFAULT NULL,
  `amount` decimal(25,10) NOT NULL,
  `date` date NOT NULL,
  `transaction_number` varchar(250) DEFAULT NULL,
  `note` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `payment_mode` varchar(250) DEFAULT NULL,
  `to_bank_id` varchar(250) DEFAULT NULL,
  `reconciliation_payment` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `document_row_id` (`document_id`),
  KEY `bank_id` (`bank_id`),
  KEY `document_id_of` (`document_id_of`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `payments` with 0 row(s)
--

--
-- Table structure for table `primary_accounts`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `primary_accounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `business_type_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL DEFAULT '',
  `description` text NOT NULL,
  `icon` text NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `business_type_id` (`business_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `primary_accounts`
--

LOCK TABLES `primary_accounts` WRITE;
/*!40000 ALTER TABLE `primary_accounts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `primary_accounts` VALUES (1,1,'Assets','','','2022-02-12 15:36:56',1),(2,1,'Liablities','','','2022-02-12 15:37:30',1),(3,1,'Income','','','2022-02-12 15:38:46',1),(4,1,'Expense','','','2022-02-13 10:57:24',1),(5,1,'Equity','','','2022-02-13 11:12:10',1);
/*!40000 ALTER TABLE `primary_accounts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `primary_accounts` with 5 row(s)
--

--
-- Table structure for table `profiles`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profiles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(70) DEFAULT NULL,
  `member_id` varchar(250) NOT NULL DEFAULT '',
  `mobile` varchar(15) NOT NULL DEFAULT '',
  `email` varchar(250) NOT NULL DEFAULT '',
  `name` varchar(250) NOT NULL DEFAULT '',
  `image` text NOT NULL,
  `password` varchar(250) NOT NULL DEFAULT '',
  `type` varchar(50) NOT NULL DEFAULT '',
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `mobile` (`mobile`),
  KEY `type` (`type`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profiles`
--

LOCK TABLES `profiles` WRITE;
/*!40000 ALTER TABLE `profiles` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `profiles` VALUES (11,'000000000000400000000000000000000000000000000000000000000000000000','S4','01770557082','dfgdffgdfg@gmail.co','System designer1','media/images/2021/08/21/system_designerprofile6120aea7891a0.jpg','325588ee3b9b45f3a61424525082c1f7','system_designer',1),(54,'012000000000100000000110000000001000000000000000000000000000000000','CR1111','01638113335','','Customer1','static/app/assets/img/default/profile.png','d1abc421d5b4ea97b1051eb9959d8b2f','customer',1),(55,'001000000000100000000110000000001000000000000000000000000000000000','A1111','01936171991','email@gmail.com','Admin1','static/app/assets/img/default/profile.png','325588ee3b9b45f3a61424525082c1f7','admin',1),(56,'006000000000100000000110000000001000000000000000000000000000000000','V1111','01638113335333','','Vendor1','static/app/assets/img/default/profile.png','4984897feba11c488d9b53b3a4af04be','vendor',1);
/*!40000 ALTER TABLE `profiles` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `profiles` with 4 row(s)
--

--
-- Table structure for table `push_pull_notifications`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `push_pull_notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subscription_id` int(11) NOT NULL,
  `campaign_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `data` text NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `delivered` int(11) NOT NULL,
  `countable_row` int(11) NOT NULL COMMENT '1 notification many device so all device=1 notification',
  PRIMARY KEY (`id`),
  KEY `subscription_id` (`subscription_id`),
  KEY `campaign_id` (`campaign_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `push_pull_notifications`
--

LOCK TABLES `push_pull_notifications` WRITE;
/*!40000 ALTER TABLE `push_pull_notifications` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `push_pull_notifications` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `push_pull_notifications` with 0 row(s)
--

--
-- Table structure for table `push_pull_subscriptions`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `push_pull_subscriptions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `endpoint` text NOT NULL,
  `publicKey` text NOT NULL,
  `authToken` text NOT NULL,
  `user_id` varchar(250) NOT NULL DEFAULT '',
  `device_id` int(11) NOT NULL,
  `contentEncoding` text NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `push_pull_subscriptions`
--

LOCK TABLES `push_pull_subscriptions` WRITE;
/*!40000 ALTER TABLE `push_pull_subscriptions` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `push_pull_subscriptions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `push_pull_subscriptions` with 0 row(s)
--

--
-- Table structure for table `qna`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `qna` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` text,
  `answer` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qna`
--

LOCK TABLES `qna` WRITE;
/*!40000 ALTER TABLE `qna` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `qna` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `qna` with 0 row(s)
--

--
-- Table structure for table `receipt_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `receipt_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `account_id` int(11) NOT NULL,
  `amount` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receipt_items`
--

LOCK TABLES `receipt_items` WRITE;
/*!40000 ALTER TABLE `receipt_items` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `receipt_items` VALUES (1,'009000000088800000000110000000011000000000000000000000000000000016',14,55.0000000000),(2,'009000000088900000000110000000011000000000000000000000000000000016',14,50.0000000000);
/*!40000 ALTER TABLE `receipt_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `receipt_items` with 2 row(s)
--

--
-- Table structure for table `receipts`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `receipts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `grand_total` decimal(25,10) NOT NULL,
  `net_payable_amount` decimal(25,10) NOT NULL,
  `total_paid_amount` decimal(25,10) NOT NULL,
  `issue_date` date NOT NULL,
  `note` text NOT NULL,
  `payment_modes` text NOT NULL,
  `bank_reconciliation` int(11) NOT NULL,
  `bank_reconciliation_type` varchar(250) DEFAULT NULL,
  `memo_number` varchar(250) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receipts`
--

LOCK TABLES `receipts` WRITE;
/*!40000 ALTER TABLE `receipts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `receipts` VALUES (1,'009000000088800000000110000000011000000000000000000000000000000016',55.0000000000,55.0000000000,0.0000000000,'2022-02-13','','',0,NULL,''),(2,'009000000088900000000110000000011000000000000000000000000000000016',50.0000000000,50.0000000000,0.0000000000,'2022-02-13','','',0,NULL,'');
/*!40000 ALTER TABLE `receipts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `receipts` with 2 row(s)
--

--
-- Table structure for table `receipts_contra`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `receipts_contra` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL,
  `issue_date` datetime NOT NULL,
  `note` text NOT NULL,
  `memo_number` varchar(250) NOT NULL DEFAULT '',
  `receive_document_id` varchar(100) NOT NULL,
  `amount` decimal(25,10) NOT NULL,
  `bank_id` int(11) NOT NULL,
  `receive_bank_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receipts_contra`
--

LOCK TABLES `receipts_contra` WRITE;
/*!40000 ALTER TABLE `receipts_contra` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `receipts_contra` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `receipts_contra` with 0 row(s)
--

--
-- Table structure for table `referral_bonus_records`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `referral_bonus_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `referrer` varchar(250) DEFAULT NULL,
  `referral_user` varchar(250) DEFAULT NULL,
  `payment_document_row_id` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `referrer` (`referrer`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `referral_bonus_records`
--

LOCK TABLES `referral_bonus_records` WRITE;
/*!40000 ALTER TABLE `referral_bonus_records` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `referral_bonus_records` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `referral_bonus_records` with 0 row(s)
--

--
-- Table structure for table `referrer_tokens`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `referrer_tokens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(250) DEFAULT NULL,
  `token` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `referrer_tokens`
--

LOCK TABLES `referrer_tokens` WRITE;
/*!40000 ALTER TABLE `referrer_tokens` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `referrer_tokens` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `referrer_tokens` with 0 row(s)
--

--
-- Table structure for table `reports`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text,
  `report_template` varchar(250) DEFAULT NULL,
  `report_type` varchar(250) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `source` varchar(250) DEFAULT NULL,
  `branch` varchar(250) DEFAULT NULL,
  `remarks` text,
  `creator_id` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `creator_id` (`creator_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reports`
--

LOCK TABLES `reports` WRITE;
/*!40000 ALTER TABLE `reports` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `reports` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `reports` with 0 row(s)
--

--
-- Table structure for table `requisition_draft_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `requisition_draft_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `grand_line_total` decimal(25,10) NOT NULL,
  `rate_per_unit` decimal(25,10) NOT NULL,
  `delivered_quantity` decimal(25,10) NOT NULL,
  `delivered_unit_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `unit_id` (`unit_id`),
  KEY `document_id` (`document_id`),
  KEY `branch_item_id` (`branch_item_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `requisition_draft_items`
--

LOCK TABLES `requisition_draft_items` WRITE;
/*!40000 ALTER TABLE `requisition_draft_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `requisition_draft_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `requisition_draft_items` with 0 row(s)
--

--
-- Table structure for table `requisition_drafts`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `requisition_drafts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `grand_total` decimal(25,10) NOT NULL,
  `actual_total_price` decimal(25,10) NOT NULL,
  `total_labor_cost` decimal(25,10) NOT NULL,
  `total_transport_cost` decimal(25,10) NOT NULL,
  `net_payable_amount` decimal(25,10) NOT NULL,
  `issue_date` datetime NOT NULL,
  `note` text,
  `memo_number` varchar(250) NOT NULL,
  `receive_document_id` varchar(100) NOT NULL DEFAULT '',
  `receive_branch_id` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `memo_number` (`memo_number`),
  KEY `document_id` (`document_id`),
  KEY `receive_document_id` (`receive_document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `requisition_drafts`
--

LOCK TABLES `requisition_drafts` WRITE;
/*!40000 ALTER TABLE `requisition_drafts` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `requisition_drafts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `requisition_drafts` with 0 row(s)
--

--
-- Table structure for table `requisition_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `requisition_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `grand_line_total` decimal(25,10) NOT NULL,
  `rate_per_unit` decimal(25,10) NOT NULL,
  `delivered_quantity` decimal(25,10) NOT NULL,
  `delivered_unit_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `unit_id` (`unit_id`),
  KEY `document_id` (`document_id`),
  KEY `branch_item_id` (`branch_item_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `requisition_items`
--

LOCK TABLES `requisition_items` WRITE;
/*!40000 ALTER TABLE `requisition_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `requisition_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `requisition_items` with 0 row(s)
--

--
-- Table structure for table `requisitions`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `requisitions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `grand_total` decimal(25,10) NOT NULL,
  `actual_total_price` decimal(25,10) NOT NULL,
  `total_labor_cost` decimal(25,10) NOT NULL,
  `total_transport_cost` decimal(25,10) NOT NULL,
  `net_payable_amount` decimal(25,10) NOT NULL,
  `issue_date` datetime NOT NULL,
  `note` text,
  `memo_number` varchar(250) NOT NULL,
  `receive_document_id` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `memo_number` (`memo_number`),
  KEY `document_id` (`document_id`),
  KEY `receive_document_id` (`receive_document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `requisitions`
--

LOCK TABLES `requisitions` WRITE;
/*!40000 ALTER TABLE `requisitions` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `requisitions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `requisitions` with 0 row(s)
--

--
-- Table structure for table `routed_history`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `routed_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page` text NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=179 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `routed_history`
--

LOCK TABLES `routed_history` WRITE;
/*!40000 ALTER TABLE `routed_history` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `routed_history` VALUES (1,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:23:26',1),(2,'business-categories','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:23:31',1),(3,'business-categories','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:23:58',1),(4,'logout','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:24:00',1),(5,'business-categories','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:24:06',1),(6,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:35:06',1),(7,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:35:08',1),(8,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:35:38',1),(9,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:36:03',1),(10,'business-categories','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:36:09',1),(11,'add-business-category','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:36:28',1),(12,'business-categories','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:36:36',1),(13,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:36:39',1),(14,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:36:41',1),(15,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:38:17',1),(16,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:38:39',1),(17,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:39:01',1),(18,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:39:05',1),(19,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:39:34',1),(20,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-12 15:39:36',1),(21,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:09:52',1),(22,'branches/office','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:10:27',1),(23,'add-branch/office','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:10:29',1),(24,'branches/office','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:10:41',1),(25,'branches/office','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:10:47',1),(26,'items','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:10:53',1),(27,'invoice/sale','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:11:00',1),(28,'items','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:12:18',1),(29,'add-item','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:12:20',1),(30,'items','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:13:09',1),(31,'invoice/sale','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:13:20',1),(32,'document-elements-in-accounts/13','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:14:06',1),(33,'document-elements-in-accounts/13','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:14:24',1),(34,'business-categories','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:14:43',1),(35,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:14:46',1),(36,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:14:48',1),(37,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:14:50',1),(38,'settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:14:59',1),(39,'transactions-report','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:18:20',1),(40,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:48:08',1),(41,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 09:54:47',1),(42,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:16:25',1),(43,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:16:27',1),(44,'invoice/sale','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:16:48',1),(45,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:17:04',1),(46,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:21:36',1),(47,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:21:48',1),(48,'invoice/sale','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:21:55',1),(49,'business-categories','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:22:45',1),(50,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:22:49',1),(51,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:23:01',1),(52,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:23:28',1),(53,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:23:33',1),(54,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:25:51',1),(55,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:25:53',1),(56,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:25:55',1),(57,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:25:56',1),(58,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:33:41',1),(59,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:34:14',1),(60,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:35:30',1),(61,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:35:46',1),(62,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:37:46',1),(63,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:39:02',1),(64,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:39:54',1),(65,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:45:20',1),(66,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:45:50',1),(67,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:47:14',1),(68,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:51:21',1),(69,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:54:48',1),(70,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:55:54',1),(71,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:56:20',1),(72,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:56:43',1),(73,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:56:59',1),(74,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:57:09',1),(75,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:57:12',1),(76,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 10:59:15',1),(77,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 11:01:11',1),(78,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 11:07:32',1),(79,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 11:09:34',1),(80,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 11:11:38',1),(81,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 11:46:08',1),(82,'invoice/sale','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 11:46:10',1),(83,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 11:53:39',1),(84,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 11:55:40',1),(85,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 11:55:58',1),(86,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 11:59:22',1),(87,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:04:31',1),(88,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:05:55',1),(89,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:08:39',1),(90,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:11:15',1),(91,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:14:00',1),(92,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:16:50',1),(93,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:17:22',1),(94,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:17:59',1),(95,'voucher-accounts-mask/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:18:54',1),(96,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:18:56',1),(97,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:19:21',1),(98,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:30:09',1),(99,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:32:02',1),(100,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:33:01',1),(101,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:33:16',1),(102,'transactions-report','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:33:31',1),(103,'stock-report','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:33:42',1),(104,'profit-and-loss-report','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:33:46',1),(105,'trial-balance-report','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:33:58',1),(106,'profit-and-loss-report','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:34:14',1),(107,'stock-report','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:34:15',1),(108,'transactions-report','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:34:16',1),(109,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:39:03',1),(110,'handlers/admin','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:39:13',1),(111,'add-controller/admin','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:39:15',1),(112,'profile/A1111','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:41:39',1),(113,'settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:41:47',1),(114,'profile/A1111','001000000000100000000110000000001000000000000000000000000000000000','2022-02-13 12:48:02',1),(115,'chart-of-accounts','001000000000100000000110000000001000000000000000000000000000000000','2022-02-13 12:48:08',1),(116,'chart-of-accounts/1','001000000000100000000110000000001000000000000000000000000000000000','2022-02-13 12:48:08',1),(117,'chart-of-accounts','001000000000100000000110000000001000000000000000000000000000000000','2022-02-13 12:50:56',1),(118,'chart-of-accounts/1','001000000000100000000110000000001000000000000000000000000000000000','2022-02-13 12:50:56',1),(119,'profile/A1111','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:54:17',1),(120,'invoice/sale','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:54:18',1),(121,'add-controller/admin','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:54:21',1),(122,'handlers/admin','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:54:22',1),(123,'chart-of-accounts/1','001000000000100000000110000000001000000000000000000000000000000000','2022-02-13 12:54:31',1),(124,'chart-of-accounts/1','001000000000100000000110000000001000000000000000000000000000000000','2022-02-13 12:55:50',1),(125,'edit-profile/001000000000100000000110000000001000000000000000000000000000000000','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 12:59:49',1),(126,'chart-of-accounts/1','001000000000100000000110000000001000000000000000000000000000000000','2022-02-13 13:00:55',1),(127,'chart-of-accounts/1','001000000000100000000110000000001000000000000000000000000000000000','2022-02-13 13:01:30',1),(128,'chart-of-accounts/1','001000000000100000000110000000001000000000000000000000000000000000','2022-02-13 13:02:35',1),(129,'chart-of-accounts/1','001000000000100000000110000000001000000000000000000000000000000000','2022-02-13 13:03:06',1),(130,'business-categories','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 14:01:16',1),(131,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 14:01:20',1),(132,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 14:01:31',1),(133,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 14:53:55',1),(134,'invoice/sale','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 14:54:19',1),(135,'invoice/sale','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 14:57:23',1),(136,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 15:02:20',1),(137,'accounts-mask/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 15:02:24',1),(138,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 15:02:56',1),(139,'invoice/sale','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 15:03:01',1),(140,'accounts-mask/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 15:06:51',1),(141,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 15:06:51',1),(142,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 15:07:20',1),(143,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 15:07:42',1),(144,'accounts-mask/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 15:07:44',1),(145,'accounts-mask/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 15:12:49',1),(146,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 15:13:10',1),(147,'voucher-accounts-mask/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 15:13:12',1),(148,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 15:13:29',1),(149,'bill/purchase','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 21:34:23',1),(150,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 21:34:40',1),(151,'chart-of-accounts/settings','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 21:35:29',1),(152,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 21:35:33',1),(153,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 21:43:05',1),(154,'invoice/sale','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 22:27:12',1),(155,'transactions-report','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 22:29:01',1),(156,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 22:30:26',1),(157,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 22:30:37',1),(158,'voucher-accounts-mask/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 22:30:56',1),(159,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 22:31:03',1),(160,'voucher-accounts-mask/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 22:31:32',1),(161,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 22:31:48',1),(162,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 22:31:49',1),(163,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 22:32:37',1),(164,'invoice/sale','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 22:32:59',1),(165,'receipt/payment','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 22:33:06',1),(166,'transactions-report','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 22:33:33',1),(167,'receipt/payment','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 22:53:19',1),(168,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 23:05:37',1),(169,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 23:11:11',1),(170,'receipt/payment','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 23:11:18',1),(171,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 23:11:52',1),(172,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 23:12:25',1),(173,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-02-13 23:16:14',1),(174,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-02-14 08:30:40',1),(175,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-02-14 11:41:50',1),(176,'business-categories','000000000000400000000000000000000000000000000000000000000000000000','2022-02-14 12:33:26',1),(177,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-14 12:33:28',1),(178,'document-elements-in-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-02-14 12:33:30',1);
/*!40000 ALTER TABLE `routed_history` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `routed_history` with 178 row(s)
--

--
-- Table structure for table `secondary_accounts`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `secondary_accounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `primary_account_id` int(11) NOT NULL,
  `business_type_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL DEFAULT '',
  `description` text NOT NULL,
  `icon` text NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `primay_account_id` (`primary_account_id`),
  KEY `business_type_id` (`business_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `secondary_accounts`
--

LOCK TABLES `secondary_accounts` WRITE;
/*!40000 ALTER TABLE `secondary_accounts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `secondary_accounts` VALUES (1,1,1,'Payments from customer','','','2022-02-12 15:37:12',1),(2,2,1,'Payments to vendor','','','2022-02-12 15:37:47',1),(3,1,1,'BAnk cash','','','2022-02-12 15:38:05',1),(4,3,1,'Income','','','2022-02-12 15:38:52',1),(5,1,1,'test','','','2022-02-13 10:51:37',1),(6,1,1,'test2','','','2022-02-13 10:55:01',1),(7,4,1,'Expense','','','2022-02-13 10:57:38',1),(8,4,1,'Operating expense','','','2022-02-13 22:31:17',1);
/*!40000 ALTER TABLE `secondary_accounts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `secondary_accounts` with 8 row(s)
--

--
-- Table structure for table `service_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `service_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_row_id` varchar(250) DEFAULT NULL,
  `account_id` varchar(250) DEFAULT NULL,
  `source` varchar(250) DEFAULT NULL COMMENT 'document source name',
  `amount` decimal(25,10) NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_items`
--

LOCK TABLES `service_items` WRITE;
/*!40000 ALTER TABLE `service_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `service_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `service_items` with 0 row(s)
--

--
-- Table structure for table `services`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_row_id` varchar(250) DEFAULT NULL,
  `receiver_id` varchar(250) DEFAULT NULL,
  `net_payable_amount` decimal(25,10) NOT NULL,
  `total_paid_amount` decimal(25,10) NOT NULL,
  `issue_date` date NOT NULL,
  `start_date` date NOT NULL,
  `days_of_period` int(11) NOT NULL,
  `note` text NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `payment_modes` text NOT NULL,
  `bank_reconciliation` int(11) NOT NULL,
  `creator_id` varchar(250) DEFAULT NULL,
  `image` text,
  `bank_reconciliation_type` varchar(250) DEFAULT NULL,
  `recurring_date` date NOT NULL,
  `notify_date` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_row_id`),
  KEY `receiver_id` (`receiver_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `services` with 0 row(s)
--

--
-- Table structure for table `settings`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(250) DEFAULT NULL,
  `type_option` varchar(250) DEFAULT NULL,
  `value` text,
  `user_id` varchar(250) DEFAULT NULL,
  `device` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `type` (`type`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=562 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `settings` VALUES (2,'software_multiple_branch','','1','','','2019-09-22 13:54:44'),(4,'software_invoice_bill_options','','{\"vat\":1,\"vat_type\":\"invoice\"}','','','2019-09-22 18:59:21'),(5,'software_service','','1','','','2019-09-22 19:05:19'),(10,'software_document_authorization','','{\"cash_sale\":0,\"sale_return\":0,\"cash_bill\":0,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"collection\":0,\"payment\":0,\"service\":0}','','','2019-09-23 12:06:49'),(13,'software_about_page_seo','','{\"title\":\"Heeshab software\",\"content\":\"specific content not ready at this time.\",\"keywords\":\"heeshab,software,others\",\"image\":\"media\\/images\\/2021\\/11\\/07\\/about_page_seo61874e46c6771.jpg\"}','','','2019-10-02 09:19:01'),(14,'software_about_page_rsc','','{\"first_line\":\"\\u0995\\u09cd\\u09b7\\u09c1\\u09a6\\u09cd\\u09b0 \\u0993 \\u09ae\\u09be\\u099d\\u09be\\u09b0\\u09bf \\u09aa\\u09cd\\u09b0\\u09a4\\u09bf\\u09b7\\u09cd\\u09a0\\u09be\\u09a8\\u09c7\\u09b0 \",\"second_line\":\"\\u099c\\u09a8\\u09cd\\u09af \\u09b8\\u09ae\\u09cd\\u09aa\\u09c1\\u09b0\\u09cd\\u09a8 \\u09b8\\u09ab\\u09cd\\u099f\\u0993\\u09df\\u09cd\\u09af\\u09be\\u09b0\",\"third_line\":\"\\u0986\\u099c\\u09c0\\u09ac\\u09a8 \\u09ab\\u09cd\\u09b0\\u09bf \\u09ac\\u09cd\\u09af\\u09ac\\u09b9\\u09be\\u09b0 \\u0995\\u09b0\\u09c1\\u09a8\",\"third_line_icon\":\"help_outline\",\"third_line_icon_title\":\"Third line icon title\",\"fourth_line\":\"\\u0985\\u09cd\\u09af\\u09be\\u0995\\u09be\\u0989\\u09a8\\u09cd\\u099f\\u09bf\\u0982, \\u0987\\u09a8\\u09ad\\u09c7\\u09a8\\u09cd\\u099f\\u09b0\\u09c0, \\u09aa\\u09b8\",\"video_title\":\"\\u098f\\u0995 \\u09a8\\u099c\\u09b0\\u09c7\",\"video_link\":\"https:\\/\\/www.youtube.com\\/embed\\/6NC_ODHu5jg\"}','','','2019-10-02 10:14:52'),(15,'software_about_page_attention','','{\"big_size\":\"\\u09ab\\u09cd\\u09b0\\u09bf \\u09af\\u09be\\u099a\\u09be\\u0987 \\u0995\\u09b0\\u09c1\\u09a8 \\u0964 \\u09a4\\u09be\\u09b0\\u09aa\\u09b0 \\u09ae\\u09a8\\u09cd\\u09a4\\u09ac\\u09cd\\u09af \\u0995\\u09b0\\u09c1\\u09a8 \\u0964 \",\"small_size\":\"\\u0995\\u09b2 +88(013123456)-52-53\"}','','','2019-10-02 10:54:31'),(70,'software_about_page_banner_bg','','media/images/2020/06/16/about_page_banner_bg5ee82b3e3a22d.png','','','2019-10-07 19:05:58'),(71,'software_about_page_socials','','{\"facebook\":\"facebook.com\\/\",\"twitter\":\"\",\"linkedin\":\"\",\"youtube\":\"\"}','','','2019-10-07 21:11:49'),(72,'software_about_page_footer_links','','{\"link_1\":{\"name\":\"About\",\"link\":\"about.com\"},\"link_2\":{\"name\":\"Contact us\",\"link\":\"sdf\"},\"link_3\":{\"name\":\"Support\",\"link\":\"\"},\"link_4\":{\"name\":\"\",\"link\":\"\"}}','','','2019-10-07 21:45:50'),(73,'software_about_page_script','','<script></script>','','','2019-10-07 22:48:42'),(74,'software_pos','','1','','','2019-10-14 20:35:00'),(75,'software_pos_print_notes','','[]','','','2019-10-14 20:38:02'),(76,'software_logo','','media/images/2021/10/27/software_logo61792b0f1c208.png','','','2019-10-15 09:23:00'),(77,'software_pos_print_logo','','{\"logo_switch\":\"0\",\"image\":\"media\\/images\\/2019\\/10\\/16\\/Pos_print_logo5da6bf0cc514e.png\"}','','','2019-10-15 14:50:33'),(78,'software_about_page_form_heading','','asds','','','2019-10-16 06:32:50'),(79,'software_about_page_price_plan_heading','','Price plan heading full','','','2019-10-22 12:35:45'),(81,'software_about_page_default_price_plan','','3','','','2019-10-22 16:12:25'),(82,'software_about_page_faq_image','','media/images/2019/10/22/about_page_faq_image5daedbcce98bc.png','','','2019-10-22 16:37:01'),(84,'software_offline','','{\"customer_limit\":\"200\",\"invoice_limit\":\"300\",\"active\":0}','','','2019-11-22 12:29:35'),(97,'software_https','','0','','','2019-12-10 06:25:12'),(131,'software_accounts_map','','9','','','2019-12-12 10:35:36'),(163,'software_cash_equivalent_accounts_heads','','422,430','','','2020-02-06 12:12:00'),(194,'software_balance_sheet_template','','[{\"parent\":\"assets\",\"bank_and_cash\":[\"557\",\"516\"]},{\"parent\":\"assets\",\"other_current\":[]},{\"parent\":\"assets\",\"long_term\":[]},{\"parent\":\"liabilities\",\"current\":[]},{\"parent\":\"liabilities\",\"long_term\":[]},{\"parent\":\"equity\",\"other\":[]},{\"parent\":\"equity\",\"retained_earnings\":[]}]','','','2020-05-09 11:51:08'),(195,'software_cash_flow_template','','[{\"parent\":\"operating_activities\",\"sales\":[\"516\"]},{\"parent\":\"operating_activities\",\"purchases\":[\"569\"]},{\"parent\":\"operating_activities\",\"inventory\":[\"509\"]},{\"parent\":\"operating_activities\",\"payroll\":[],\"flow_type\":\"out\"},{\"parent\":\"operating_activities\",\"sales_taxes\":[],\"flow_type\":\"in\"},{\"parent\":\"operating_activities\",\"other\":[],\"flow_type\":\"in\"},{\"parent\":\"investing_activities\",\"property,_plant,_equipment\":[\"524\"]},{\"parent\":\"investing_activities\",\"other\":[],\"flow_type\":\"out\"},{\"parent\":\"financing_activities\",\"loans_and_lines_of_credit\":[],\"flow_type\":\"in\"},{\"parent\":\"financing_activities\",\"owners_and_shareholders\":[],\"flow_type\":\"in\"},{\"parent\":\"financing_activities\",\"other\":[],\"flow_type\":\"in\"}]','','','2020-05-12 12:23:41'),(275,'software_host_manager','','vesta','','','2020-06-08 05:07:57'),(506,'software_about_page_custom_price_logo','','media/images/2021/11/10/about_page_logo618bc29df0601.png','','','2020-06-21 20:35:25'),(516,'software_title','','Royal Gold ERP- digitCare','','','2020-07-07 23:46:54'),(517,'software_currency','','à§³','','','2020-07-07 23:47:22'),(518,'software_company_name','','Royal Gold Pvt. Ltd.','','','2020-07-07 23:50:01'),(519,'software_login_banner','','media/images/2020/07/10/software_login_banner5f082dc12ef2e.jpg','','','2020-07-07 23:54:26'),(520,'software_recurring_service','','0','','','2020-07-07 23:56:39'),(521,'software_favicon','','media/images/2020/07/08/software_favicon5f05810aec0cc.png','','','2020-07-08 14:17:14'),(522,'software_construction_mode','','{\"date\":\"2022-03-06\",\"time\":\"20:00\",\"active\":0}','','','2020-08-30 19:06:34'),(523,'software_time_format','','d m Y ','','','2020-12-26 21:59:10'),(524,'software_ending_balance_update','','{\"day\":1,\"hour\":2,\"active\":1}','','','2021-10-09 21:57:25'),(525,'software_business_type_id','','1','','','2021-10-16 08:56:23'),(526,'software_stock_business_type_id','','14','','','2021-10-16 09:01:26'),(528,'software_branch_types','','{\"delivery_center\":0,\"office\":1,\"showroom\":0,\"factory\":0,\"warehouse\":1}','','','2021-10-17 10:29:08'),(531,'pos_layout','controller','list','000000000000400000000000000000000000000000000000000000000000000000','923','2021-10-29 22:03:15'),(532,'software_default_customer','','012000000001400000000110000000923000000000000000000000000000000000','','','2021-11-01 15:02:15'),(533,'software_payment_method','','3','','','2021-11-01 15:58:43'),(534,'software_about_page_brand_heading','','Ownerable brands','','','2021-11-09 13:22:11'),(535,'software_about_page_call_to_action','','{\"heading\":\"\\u0986\\u09ae\\u09be\\u09a6\\u09c7\\u09b0 \\u09b8\\u09be\\u09a5\\u09c7 \\u0995\\u09a5\\u09be \\u09ac\\u09b2\\u09c1\\u09a8 thakun\",\"number\":\"01779282747\"}','','','2021-11-09 19:54:31'),(536,'software_about_page_price_info','','{\"price_plan_heading\":\"Price plan heading\",\"default_price_dialog\":\"Default price dialog\",\"default_price_description\":\"Default price description\",\"custom_price_dialog\":\"Custom price dialog\",\"custom_price_button\":\"Custom button\"}','','','2021-11-10 12:57:07'),(537,'software_about_page_thread','','{\"heading\":\"dfdf\",\"description\":\"dfdf\",\"button_name\":\"df\",\"button_link\":\"ujhuh\",\"image\":\"media\\/images\\/2021\\/11\\/10\\/about_page_thread618b8be06defd.png\"}','','','2021-11-10 15:04:16'),(538,'software_app_active_status','','1','','','2021-11-16 02:01:58'),(547,'software_customer_bulk_message_templates','','{\"welcome\":\"Welcome\",\"wish\":\"Wish\",\"invoice_created\":\"<p>Invoice Created of {{document_member_id}} at {{company_name}}<\\/p>\",\"invoice_delivered\":\"<p>Invoice Delivered {{company_name}}&nbsp; {{user_name}}<\\/p>\",\"invoice_over_notice\":\"<p>Invoice Over Notice {{due_amount}} {{total_amount}}<\\/p>\",\"invoice_payment_reminder\":\"<p>Invoice Payment Reminder {{company_name}}&nbsp;&nbsp; {{payment_status}}&nbsp; {{document_member_id}}<\\/p>\",\"invoice_canceled\":\"<p>{{user_name}} Invoice Canceled&nbsp;{{total_amount}}&nbsp;<\\/p><p>{{issue_date}}&nbsp;{{payment_status}}&nbsp;<\\/p>\"}','','','2022-01-11 10:30:15'),(550,'software_required_documents','','{\"invoice\":{\"sale\":1,\"draft\":1,\"challan\":1,\"return\":1,\"change\":1,\"undelivered\":1,\"cancel\":1},\"bill\":{\"purchase\":1,\"return\":1,\"transfer\":1,\"receive\":1,\"damage\":1},\"receipt\":{\"collection\":1,\"payment\":1,\"collection_from_customer\":1,\"payment_to_supplier\":1,\"contra\":1,\"contra-receive\":1},\"transfer\":{\"earning-transfer\":1},\"opening_balance\":{\"stock\":1,\"user\":1,\"bank_cash\":1}}','','','2022-01-19 08:25:06'),(554,'pos_layout','controller','grid','000000000000400000000000000000000000000000000000000000000000000000','930','2022-02-04 10:19:28'),(555,'pos_layout','controller','list','001000000001000000000010000000920000000000000000000000000000000000','926','2022-02-05 13:01:02'),(556,'software_item_additional_fields','','{\"model_number\":0,\"size\":1,\"style\":1,\"rack\":1,\"parts_number\":0,\"country_of_origin\":0}','','','2022-02-06 15:03:46'),(557,'software_payment_method','','71','000000000000400000000000000000000000000000000000000000000000000000','923','2022-02-09 07:26:11'),(558,'software_payment_method','controller','71','000000000000400000000000000000000000000000000000000000000000000000','923','2022-02-09 07:30:11'),(559,'software_engagement','','0','','','2022-02-09 08:42:06'),(560,'software_invoice_optional_inputs','','{\"vat\":0,\"add_item\":1,\"vat_type\":\"item\"}','','','2022-02-09 08:59:59'),(561,'software_payment_method','controller','3','000000000000400000000000000000000000000000000000000000000000000000','1','2022-02-13 15:03:11');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `settings` with 57 row(s)
--

--
-- Table structure for table `sms_recharges`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sms_recharges` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_row_id` varchar(250) DEFAULT NULL,
  `receiver_id` varchar(250) DEFAULT NULL,
  `net_payable_amount` decimal(25,10) NOT NULL,
  `total_paid_amount` decimal(25,10) NOT NULL,
  `issue_date` date NOT NULL,
  `note` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `payment_modes` text,
  `bank_reconciliation` int(11) NOT NULL,
  `creator_id` varchar(250) DEFAULT NULL,
  `bank_reconciliation_type` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_row_id`),
  KEY `receiver_id` (`receiver_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sms_recharges`
--

LOCK TABLES `sms_recharges` WRITE;
/*!40000 ALTER TABLE `sms_recharges` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `sms_recharges` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `sms_recharges` with 0 row(s)
--

--
-- Table structure for table `sms_reports`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sms_reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL,
  `amount` double NOT NULL,
  `rate_per_sms` double NOT NULL,
  `status` int(11) NOT NULL,
  `message` text NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `sms_id` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `time` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sms_reports`
--

LOCK TABLES `sms_reports` WRITE;
/*!40000 ALTER TABLE `sms_reports` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `sms_reports` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `sms_reports` with 0 row(s)
--

--
-- Table structure for table `special_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `special_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` varchar(250) DEFAULT NULL,
  `member_id` varchar(250) DEFAULT NULL,
  `name` text,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `units` text,
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`),
  KEY `member_id` (`member_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `special_items`
--

LOCK TABLES `special_items` WRITE;
/*!40000 ALTER TABLE `special_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `special_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `special_items` with 0 row(s)
--

--
-- Table structure for table `sub_domains`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sub_domains` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sub_domain` varchar(250) DEFAULT NULL,
  `customer_id` varchar(250) DEFAULT NULL,
  `db_engine` varchar(250) DEFAULT NULL,
  `db_host` text,
  `db_name` varchar(250) DEFAULT NULL,
  `db_user_name` varchar(250) DEFAULT NULL,
  `db_password` varchar(250) DEFAULT NULL,
  `domain` varchar(250) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sub_domain` (`sub_domain`),
  KEY `domain` (`domain`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sub_domains`
--

LOCK TABLES `sub_domains` WRITE;
/*!40000 ALTER TABLE `sub_domains` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `sub_domains` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `sub_domains` with 0 row(s)
--

--
-- Table structure for table `support_images`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `support_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `support_id` varchar(250) DEFAULT NULL,
  `image` text,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `support_id` (`support_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `support_images`
--

LOCK TABLES `support_images` WRITE;
/*!40000 ALTER TABLE `support_images` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `support_images` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `support_images` with 0 row(s)
--

--
-- Table structure for table `synced_from_offline`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `synced_from_offline` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `table_name` varchar(250) DEFAULT NULL,
  `device` varchar(250) DEFAULT NULL,
  `user_row_id` varchar(250) DEFAULT NULL,
  `synced_number` varchar(250) DEFAULT NULL,
  `data` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `synced_number` (`synced_number`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `synced_from_offline`
--

LOCK TABLES `synced_from_offline` WRITE;
/*!40000 ALTER TABLE `synced_from_offline` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `synced_from_offline` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `synced_from_offline` with 0 row(s)
--

--
-- Table structure for table `system_designers`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `system_designers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(70) NOT NULL DEFAULT '',
  `second_contact` varchar(20) NOT NULL DEFAULT '',
  `joining_date` date NOT NULL,
  `basic_salary` decimal(25,10) NOT NULL,
  `designation` int(11) NOT NULL,
  `blood_group` int(11) NOT NULL,
  `address` text NOT NULL,
  `active` int(11) NOT NULL,
  `maximum_device_allow` int(11) NOT NULL,
  `nid` text NOT NULL,
  `signature` text NOT NULL,
  `login_schedule_switch` int(11) NOT NULL,
  `signature_switch` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `login_schedule` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `system_designers`
--

LOCK TABLES `system_designers` WRITE;
/*!40000 ALTER TABLE `system_designers` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `system_designers` VALUES (2,'001000000001400000000000000000000000000000000000000000000000000000','5487845878487','2021-07-01',100000.0000000000,706,341,'Dhaka',2,0,'','',0,1,'2021-07-12 12:43:23','\"\"'),(3,'001000000001500000000000000000000000000000000000000000000000000000','01779282747','2021-07-07',100000.0000000000,701,346,'Dhaka',2,0,'','',0,1,'2021-07-12 12:47:20','\"\"'),(4,'001000000001600000000000000000000000000000000000000000000000000000','sdfsdf','0000-00-00',0.0000000000,701,341,'sdfsdf',2,0,'','',0,1,'2021-07-12 12:49:48','\"\"'),(5,'001000000001700000000000000000000000000000000000000000000000000000','','0000-00-00',0.0000000000,706,341,'',2,0,'','',0,1,'2021-07-12 12:50:25','\"\"'),(6,'000000000000400000000000000000000000000000000000000000000000000000','','2021-07-21',100000.0000000000,710,341,'Dhaka',1,0,'media/images/2021/07/14/system_designernid60ee69cf30662.jpg','static/app/assets/img/default/no-image.png',0,0,'2022-01-21 21:21:15','\"\\\"\\\\\\\"\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\"\\\\\\\"\\\"\"');
/*!40000 ALTER TABLE `system_designers` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `system_designers` with 5 row(s)
--

--
-- Table structure for table `tags`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tags` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tag` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `type` (`type`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tags`
--

LOCK TABLES `tags` WRITE;
/*!40000 ALTER TABLE `tags` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `tags` VALUES (1,'Xl','item_size',1,'2022-02-13 09:11:37'),(2,'Rack1','item_rack',1,'2022-02-13 09:11:43'),(3,'Brand1','item_brand',1,'2022-02-13 09:11:52'),(4,'Category1','item_category',1,'2022-02-13 09:11:57'),(5,'Group','item_group',1,'2022-02-13 09:13:05'),(6,'Admin','designation',1,'2022-02-13 12:39:50'),(7,'T','tag',1,'2022-02-13 12:40:00'),(8,'B+','blood_group',1,'2022-02-13 12:40:07');
/*!40000 ALTER TABLE `tags` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `tags` with 8 row(s)
--

--
-- Table structure for table `transfer_earnings`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `transfer_earnings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL,
  `start_date` datetime NOT NULL,
  `issue_date` datetime NOT NULL,
  `note` text NOT NULL,
  `amount` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transfer_earnings`
--

LOCK TABLES `transfer_earnings` WRITE;
/*!40000 ALTER TABLE `transfer_earnings` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `transfer_earnings` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `transfer_earnings` with 0 row(s)
--

--
-- Table structure for table `transports`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `transports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transport_id` varchar(250) DEFAULT NULL,
  `member_id` varchar(250) DEFAULT NULL,
  `name` text,
  `number` varchar(250) DEFAULT NULL,
  `model` varchar(250) DEFAULT NULL,
  `driver` text,
  `description` text,
  `image` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `transport_id` (`transport_id`),
  KEY `member_id` (`member_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transports`
--

LOCK TABLES `transports` WRITE;
/*!40000 ALTER TABLE `transports` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `transports` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `transports` with 0 row(s)
--

--
-- Table structure for table `user_sales_records`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_sales_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(250) DEFAULT NULL,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `document_id` (`document_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_sales_records`
--

LOCK TABLES `user_sales_records` WRITE;
/*!40000 ALTER TABLE `user_sales_records` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `user_sales_records` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `user_sales_records` with 0 row(s)
--

--
-- Table structure for table `vendors`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(70) NOT NULL DEFAULT '',
  `bangla_name` text NOT NULL,
  `address` text NOT NULL,
  `contact_person` varchar(250) NOT NULL DEFAULT '',
  `second_contact` varchar(20) NOT NULL DEFAULT '',
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `vendor_type` varchar(100) DEFAULT '',
  `balance` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendors`
--

LOCK TABLES `vendors` WRITE;
/*!40000 ALTER TABLE `vendors` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `vendors` VALUES (1,'006000000000100000000110000000001000000000000000000000000000000000','','bagon','Shift student','',1,'2022-02-13 21:36:21','',0.0000000000);
/*!40000 ALTER TABLE `vendors` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `vendors` with 1 row(s)
--

/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on: Mon, 14 Feb 2022 12:54:45 +0600
