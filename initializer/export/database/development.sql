-- mysqldump-php https://github.com/ifsnop/mysqldump-php
--
-- Host: localhost	Database: accounting_inventory
-- ------------------------------------------------------
-- Server version 	5.5.5-10.1.33-MariaDB
-- Date: Sun, 11 Dec 2022 12:08:02 +0600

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accesses`
--

LOCK TABLES `accesses` WRITE;
/*!40000 ALTER TABLE `accesses` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `accesses` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accesses` with 0 row(s)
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
  `user_id` varchar(100) DEFAULT '',
  `amount` decimal(25,10) NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `ending_balance_calculate` int(11) NOT NULL,
  `transaction_method` varchar(250) DEFAULT NULL,
  `account_id` varchar(250) DEFAULT NULL,
  `description` text NOT NULL,
  `subjective_amount` decimal(25,10) NOT NULL COMMENT 'its means. how many transaction amount for this account amount',
  `service_id` varchar(100) NOT NULL DEFAULT '',
  `additional_service_id` varchar(100) NOT NULL DEFAULT '',
  `transaction_type` varchar(50) NOT NULL DEFAULT '',
  `document_element_id` int(11) NOT NULL,
  `connector_id` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `document_id` (`document_id`),
  KEY `branch_id` (`branch_id`),
  KEY `time` (`time`),
  KEY `user_id` (`user_id`) USING BTREE,
  KEY `account_id` (`account_id`) USING BTREE,
  KEY `service_id` (`service_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts`
--

LOCK TABLES `accounts` WRITE;
/*!40000 ALTER TABLE `accounts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts` VALUES (1,'022000000000100000000110000000001000000000000000000000000000000000','009000000000700000000000000000000000000000000000000000000000000029','012000000000100000000110000000001000000000000000000000000000000000',100.0000000000,1,'2022-12-07 15:43:27',0,'accural','51','Collection - Sale bulk collection adjustment - Customer 1(CR1111)',0.0000000000,'','','debit',81,''),(2,'022000000000100000000110000000001000000000000000000000000000000000','009000000000700000000000000000000000000000000000000000000000000029','012000000000100000000110000000001000000000000000000000000000000000',100.0000000000,1,'2022-12-07 15:43:27',0,'accural','91','Collection - Sale bulk collection adjustment - Customer 1(CR1111)',0.0000000000,'','','credit',81,''),(3,'022000000000100000000110000000001000000000000000000000000000000000','009000000000700000000000000000000000000000000000000000000000000029','012000000000100000000110000000001000000000000000000000000000000000',100.0000000000,1,'2022-12-07 15:43:27',0,'cash_equivalent','51','Collection - Sale bulk collection adjustment - Customer 1(CR1111)',0.0000000000,'','','debit',81,''),(4,'022000000000100000000110000000001000000000000000000000000000000000','009000000000700000000000000000000000000000000000000000000000000029','012000000000100000000110000000001000000000000000000000000000000000',100.0000000000,1,'2022-12-07 15:43:27',0,'cash_equivalent','91','Collection - Sale bulk collection adjustment - Customer 1(CR1111)',0.0000000000,'','','credit',81,''),(5,'022000000000100000000110000000001000000000000000000000000000000000','009000000000900000000000000000000000000000000000000000000000000029','012000000000100000000110000000001000000000000000000000000000000000',100.0000000000,1,'2022-12-07 15:47:47',0,'accural','51','Collection - Sale bulk collection adjustment - Customer 1(CR1111)',0.0000000000,'','','debit',81,''),(6,'022000000000100000000110000000001000000000000000000000000000000000','009000000000900000000000000000000000000000000000000000000000000029','012000000000100000000110000000001000000000000000000000000000000000',100.0000000000,1,'2022-12-07 15:47:47',0,'accural','91','Collection - Sale bulk collection adjustment - Customer 1(CR1111)',0.0000000000,'','','credit',81,''),(7,'022000000000100000000110000000001000000000000000000000000000000000','009000000000900000000000000000000000000000000000000000000000000029','012000000000100000000110000000001000000000000000000000000000000000',100.0000000000,1,'2022-12-07 15:47:47',0,'cash_equivalent','51','Collection - Sale bulk collection adjustment - Customer 1(CR1111)',0.0000000000,'','','debit',81,''),(8,'022000000000100000000110000000001000000000000000000000000000000000','009000000000900000000000000000000000000000000000000000000000000029','012000000000100000000110000000001000000000000000000000000000000000',100.0000000000,1,'2022-12-07 15:47:47',0,'cash_equivalent','91','Collection - Sale bulk collection adjustment - Customer 1(CR1111)',0.0000000000,'','','credit',81,'');
/*!40000 ALTER TABLE `accounts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts` with 8 row(s)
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
  `user_id` varchar(100) DEFAULT '',
  `service_id` varchar(100) NOT NULL DEFAULT '',
  `additional_service_id` varchar(100) NOT NULL DEFAULT '',
  `account_id` varchar(250) DEFAULT NULL,
  `amount` decimal(25,10) NOT NULL,
  `time` datetime NOT NULL,
  `branch_id` varchar(250) DEFAULT NULL,
  `connector_id` varchar(100) NOT NULL DEFAULT '',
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
  KEY `multi_column_index` (`branch_id`,`account_id`,`user_id`,`service_id`,`additional_service_id`,`connector_id`,`time`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_ending_balances`
--

LOCK TABLES `accounts_ending_balances` WRITE;
/*!40000 ALTER TABLE `accounts_ending_balances` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_ending_balances` VALUES (1,'012000000000100000000110000000001000000000000000000000000000000000','','','51',0.0000000000,'2022-12-07 15:47:47','022000000000100000000110000000001000000000000000000000000000000000','',200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000),(2,'012000000000100000000110000000001000000000000000000000000000000000','','','51',0.0000000000,'2022-12-07 15:47:47','','',200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000),(3,'','','','51',0.0000000000,'2022-12-07 15:47:47','022000000000100000000110000000001000000000000000000000000000000000','',200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000),(4,'','','','51',0.0000000000,'2022-12-07 15:47:47','','',200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000),(5,'012000000000100000000110000000001000000000000000000000000000000000','','','91',0.0000000000,'2022-12-07 15:47:47','022000000000100000000110000000001000000000000000000000000000000000','',200.0000000000,200.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000),(6,'012000000000100000000110000000001000000000000000000000000000000000','','','91',0.0000000000,'2022-12-07 15:47:47','','',200.0000000000,200.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000),(7,'','','','91',0.0000000000,'2022-12-07 15:47:47','022000000000100000000110000000001000000000000000000000000000000000','',200.0000000000,200.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000),(8,'','','','91',0.0000000000,'2022-12-07 15:47:47','','',200.0000000000,200.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000);
/*!40000 ALTER TABLE `accounts_ending_balances` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_ending_balances` with 8 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=135 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_heads`
--

LOCK TABLES `accounts_heads` WRITE;
/*!40000 ALTER TABLE `accounts_heads` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_heads` VALUES (1,1,1,'Cash on Hand - NTS','','','2022-04-20 11:51:18',1,'cash',0.0000000000),(2,2,1,'Accounts Receivable','','','2022-02-16 11:45:22',1,'',0.0000000000),(3,3,1,'Inventory','','','2022-02-16 11:45:41',1,'',0.0000000000),(4,4,1,'Property','','','2022-02-16 11:46:03',1,'',0.0000000000),(5,5,1,'Decrease in value','','','2022-02-16 11:46:26',1,'',0.0000000000),(6,6,1,'Short-Term','','','2022-02-16 11:46:49',1,'',0.0000000000),(7,7,1,'Long-Term','','','2022-02-16 11:47:14',1,'',0.0000000000),(8,8,1,'Investment','','','2022-02-16 11:47:35',1,'',0.0000000000),(9,9,1,'Customer opening balance','','','2022-02-16 11:47:55',2,'',0.0000000000),(10,9,1,'Stock opening balance','','','2022-02-16 11:48:05',2,'',0.0000000000),(11,9,1,'Cash and Bank opening balance','','','2022-02-16 11:48:13',2,'',0.0000000000),(12,10,1,'Cash and Bank Transfer','','','2022-02-16 11:48:37',1,'',0.0000000000),(13,10,1,'Earning transfer','','','2022-02-16 11:48:46',1,'',0.0000000000),(14,11,1,'Bank loan','','','2022-02-16 11:49:29',1,'',0.0000000000),(15,12,1,'Accounts Payable','','','2022-02-16 11:49:50',1,'',0.0000000000),(16,13,1,'Vat','','','2022-02-16 11:50:15',1,'',0.0000000000),(17,14,1,'Short-Term','','','2022-02-16 11:50:36',1,'',0.0000000000),(18,14,1,'To tax authority','','','2022-02-16 11:50:46',1,'',0.0000000000),(19,14,1,'Inventory adjustment','','','2022-02-16 11:50:55',1,'',0.0000000000),(20,14,1,'Cash adjustment','','','2022-02-16 11:51:03',1,'',0.0000000000),(21,15,1,'Long-Term','','','2022-02-16 11:51:32',1,'',0.0000000000),(22,16,1,'Opening supplier balance','','','2022-02-16 11:51:52',1,'',0.0000000000),(23,17,1,'Owner Investment / Drawings','','','2022-02-16 11:52:30',1,'',0.0000000000),(24,18,1,'Owner\'s Equity','','','2022-02-16 11:52:46',1,'',0.0000000000),(25,20,1,'Sales','','','2022-02-16 11:53:39',1,'',0.0000000000),(26,21,1,'Purchase discount','','','2022-02-16 11:53:59',1,'',0.0000000000),(27,22,1,'Other income','','','2022-02-16 11:54:17',1,'',0.0000000000),(28,23,1,'Transport cost','','','2022-02-16 11:54:34',1,'',0.0000000000),(29,23,1,'Labor cost','','','2022-02-16 11:54:44',1,'',0.0000000000),(30,23,1,'Round amount in','','','2022-02-16 11:54:51',1,'',0.0000000000),(31,23,1,'Return policy reduce','','','2022-02-16 11:55:00',1,'',0.0000000000),(32,24,1,'Operating income','','','2022-02-16 11:55:17',1,'',0.0000000000),(33,25,1,'Purchase vat','','','2022-02-16 11:55:49',1,'',0.0000000000),(34,25,1,'Transport cost','','','2022-02-16 11:55:58',1,'',0.0000000000),(35,25,1,'Labor cost','','','2022-02-16 11:56:08',1,'',0.0000000000),(36,26,1,'Cost of Goods Sold','','','2022-02-16 11:56:25',1,'',0.0000000000),(37,27,1,'Payroll â€“ Salary & Wages','','','2022-02-16 11:56:43',1,'',0.0000000000),(38,28,1,'Other expense','','','2022-02-16 11:57:02',1,'',0.0000000000),(39,29,1,'Round amount out','','','2022-02-16 11:57:23',1,'',0.0000000000),(40,29,1,'Return fine','','','2022-02-16 11:57:30',1,'',0.0000000000),(41,30,1,'Invoice discount','','','2022-02-16 11:57:52',1,'',0.0000000000),(42,31,1,'Resale items','','','2022-02-16 11:58:12',1,'',0.0000000000),(43,32,1,'Office Rent','','','2022-03-24 12:14:17',1,'',0.0000000000),(44,33,2,'Stock','','','2022-02-16 11:59:52',1,'',0.0000000000),(45,33,2,'Size stock','','','2022-02-16 11:59:59',1,'',0.0000000000),(46,14,1,'Inventory return','','','2022-02-16 15:04:20',1,'',0.0000000000),(47,14,1,'Inventory purchase','','','2022-02-16 15:43:40',2,'',0.0000000000),(48,14,1,'Income via voucher','','','2022-02-16 16:28:43',1,'',0.0000000000),(49,6,1,'Expense via voucher','','','2022-02-16 16:29:04',1,'',0.0000000000),(50,1,1,'Islami Bank Bangladesh Ltd  - NTS','A/C: 20502220100012015','','2022-04-20 11:51:28',1,'bank',0.0000000000),(51,1,1,'Alarafha islami Bank Bangladesh Ltd  - NTS','A/C: 1171020000981','','2022-04-20 11:51:38',1,'bank',0.0000000000),(52,32,1,'Business Promotion','','','2022-02-16 19:35:41',1,'',0.0000000000),(53,32,1,'Cartage & Freight','','','2022-02-16 19:36:18',1,'',0.0000000000),(54,32,1,'Contribution Fund','','','2022-02-16 19:36:48',1,'',0.0000000000),(55,32,1,'Directors Remuneration','','','2022-02-16 19:37:06',1,'',0.0000000000),(56,32,1,'Electricity Bill','','','2022-02-16 19:37:18',1,'',0.0000000000),(57,32,1,'Entertainment','','','2022-02-16 19:37:29',1,'',0.0000000000),(58,32,1,'Fees & Expenses','','','2022-02-16 19:37:40',1,'',0.0000000000),(59,32,1,'House Maintenance','','','2022-02-16 19:38:04',1,'',0.0000000000),(60,32,1,'Insurance','','','2022-02-16 19:38:15',1,'',0.0000000000),(61,32,1,'Mailing & Communication','','','2022-02-16 19:38:30',1,'',0.0000000000),(62,32,1,'Misc. Expenses','','','2022-02-16 19:38:46',1,'',0.0000000000),(63,32,1,'Mobile Bill','','','2022-02-16 19:38:58',1,'',0.0000000000),(64,32,1,'News Paper Bill','','','2022-02-16 19:39:09',1,'',0.0000000000),(65,32,1,'Office Maintenance','','','2022-02-16 19:39:22',1,'',0.0000000000),(66,32,1,'Operational Maintenance','','','2022-02-16 19:39:36',1,'',0.0000000000),(67,32,1,' Paper & Stationary','','','2022-02-16 19:39:57',1,'',0.0000000000),(68,32,1,'Salary & Allowances','','','2022-02-16 19:40:09',1,'',0.0000000000),(69,32,1,'Sales Commission','','','2022-02-16 19:40:22',1,'',0.0000000000),(70,32,1,'Tender Schedule','','','2022-02-16 19:40:34',1,'',0.0000000000),(71,32,1,'Travelling Conveyance','','','2022-02-16 19:40:49',1,'',0.0000000000),(72,32,1,'Vehicle Maintenance','','','2022-02-16 19:40:59',1,'',0.0000000000),(73,32,1,' Water & Sewerage Bill','','','2022-02-16 19:41:10',1,'',0.0000000000),(74,14,1,'Advance collection from customer','','','2022-02-16 20:58:53',1,'',0.0000000000),(75,6,1,'Advance payment to supplier','','','2022-02-16 20:58:25',1,'',0.0000000000),(76,18,1,'Customer opening balance','','','2022-03-01 12:16:31',1,'',0.0000000000),(77,18,1,'Supplier opening balance','','','2022-03-01 12:16:48',1,'',0.0000000000),(78,17,1,'Opening cash and bank','','','2022-03-01 12:17:35',1,'',0.0000000000),(79,18,1,'Opening stock','','','2022-03-01 12:19:42',1,'',0.0000000000),(80,34,1,'Sales return','','','2022-03-02 13:06:05',2,'',0.0000000000),(81,34,1,'Change in','','','2022-03-02 13:06:13',2,'',0.0000000000),(82,35,1,'Sales return','','','2022-03-02 13:15:51',2,'',0.0000000000),(83,35,1,'Change in','','','2022-03-02 13:16:01',2,'',0.0000000000),(84,25,1,'Sales return','','','2022-03-02 13:18:36',1,'',0.0000000000),(85,25,1,'Change in','','','2022-03-02 13:18:43',1,'',0.0000000000),(86,20,1,'Change out','','','2022-03-02 13:20:47',1,'',0.0000000000),(87,1,1,'Customer wallet','','','2022-03-04 21:01:10',2,'self',0.0000000000),(88,36,1,'Bulk collection','','','2022-03-05 15:43:51',2,'',0.0000000000),(89,37,1,'Bulk payment','','','2022-03-05 15:44:16',2,'',0.0000000000),(90,38,1,'Bulk collection','','','2022-03-05 16:01:41',1,'',0.0000000000),(91,20,1,'Bulk income from invoice','','','2022-03-05 16:10:31',1,'',0.0000000000),(92,39,1,'Bulk payment','','','2022-03-05 16:14:15',1,'',0.0000000000),(93,25,1,'Bulk payment to bill','','','2022-03-05 16:15:49',1,'',0.0000000000),(94,32,1,'Import by L/C ','','','2022-03-22 15:42:04',1,'',0.0000000000),(95,32,1,'Local Purchase','','','2022-03-23 13:53:20',1,'',0.0000000000),(96,32,1,'Bank Charges','','','2022-03-24 12:08:38',1,'',0.0000000000),(97,32,1,'Income Tax','','','2022-03-24 12:10:11',1,'',0.0000000000),(98,32,1,'Jakat','','','2022-03-24 12:11:32',1,'',0.0000000000),(99,32,1,'Legal Expenses','','','2022-03-24 12:12:27',1,'',0.0000000000),(100,32,1,'Office Decoration','','','2022-03-24 12:13:49',1,'',0.0000000000),(101,32,1,'Overseas Tour','','','2022-03-24 12:14:52',1,'',0.0000000000),(102,32,1,'Printing','','','2022-03-24 12:15:30',1,'',0.0000000000),(103,32,1,'Profit on Investment','','','2022-03-24 12:16:01',1,'',0.0000000000),(104,32,1,'Advance Salary','','','2022-03-24 15:13:01',1,'',0.0000000000),(105,1,1,'Islami Bank Bangladesh Ltd - EMT','A/C: 20502220100276513','','2022-04-20 11:50:49',1,'bank',0.0000000000),(106,1,1,'Alarafha islami Bank Bangladesh Ltd - EMT','A/C: 1171020008405','','2022-04-20 11:50:40',1,'bank',0.0000000000),(107,1,1,'Cash on hand - EMT','Cash on Hand','','2022-04-20 11:50:26',1,'cash',0.0000000000),(108,32,1,'Import Suspense Sundries ','','','2022-04-20 11:38:00',1,'',0.0000000000),(109,22,1,'Advance Against Salary ','','','2022-04-20 11:38:56',1,'',0.0000000000),(110,32,1,' Short Loan ','','','2022-04-20 11:38:10',1,'',0.0000000000),(111,24,1,' Short Loan ','','','2022-04-09 10:58:48',2,'cash',0.0000000000),(112,22,1,'Short Loan','','','2022-04-20 11:39:06',1,'',0.0000000000),(113,32,1,'Earnest Money ','','','2022-04-20 11:38:18',1,'',0.0000000000),(114,32,1,'Festival  Bonus','','','2022-04-26 10:54:34',1,'',0.0000000000),(115,24,1,'Earnest Money ','','','2022-06-09 16:55:41',2,'',0.0000000000),(116,22,1,'Earnest Money','','','2022-06-09 17:06:39',1,'',0.0000000000),(117,40,1,'Cash and bank receive','','','2022-06-13 16:58:30',1,'',0.0000000000),(118,30,1,'Bonus payout','','','2022-06-15 23:56:33',1,'',0.0000000000),(119,10,1,'Stock transfer','','','2022-06-16 00:00:08',1,'',0.0000000000),(120,20,1,'Sale bulk collection adjustment','','','2022-06-16 00:01:42',1,'',0.0000000000),(121,25,1,'Purchase bulk payment adjustment','','','2022-06-16 00:02:22',1,'',0.0000000000),(122,8,1,'Fixes Assets ','','','2022-06-23 14:25:00',1,'',0.0000000000),(123,41,1,'Sale bulk collection adjustment','','','2022-06-24 11:30:30',1,'',0.0000000000),(124,42,1,'Purchase bulk payment adjustment','','','2022-06-24 11:31:29',2,'',0.0000000000),(125,43,1,'Raw material','','','2022-06-24 11:33:56',1,'',0.0000000000),(126,44,1,'Finish goods','','','2022-06-24 11:34:48',1,'',0.0000000000),(127,44,1,'Pipeline','','','2022-06-24 11:35:06',1,'',0.0000000000),(128,43,1,'Pipeline','','','2022-06-24 11:35:54',1,'',0.0000000000),(129,43,1,'Refurbished','','','2022-06-24 11:36:20',1,'',0.0000000000),(130,45,1,'Purchase bulk payment adjustment','','','2022-06-24 11:51:22',1,'',0.0000000000),(131,8,1,'Fixed deposit','','','2022-06-30 14:01:09',1,'',0.0000000000),(132,24,1,'Bank Guarantee','','','2022-07-27 15:34:15',2,'',0.0000000000),(133,22,1,'Bank Guarantee','','','2022-07-27 15:38:27',1,'',0.0000000000),(134,20,1,'Service','','','2022-11-01 21:14:31',1,'',0.0000000000);
/*!40000 ALTER TABLE `accounts_heads` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_heads` with 134 row(s)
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
  `user_id` varchar(100) NOT NULL DEFAULT '',
  `service_id` varchar(100) NOT NULL DEFAULT '',
  `additional_service_id` varchar(100) NOT NULL DEFAULT '',
  `connector_id` varchar(100) NOT NULL DEFAULT '',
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
  KEY `multi_column_index` (`branch_id`,`account_id`,`user_id`,`service_id`,`additional_service_id`,`connector_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_last_updates`
--

LOCK TABLES `accounts_last_updates` WRITE;
/*!40000 ALTER TABLE `accounts_last_updates` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_last_updates` VALUES (1,51,'022000000000100000000110000000001000000000000000000000000000000000','012000000000100000000110000000001000000000000000000000000000000000','','','',200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000),(2,51,'','012000000000100000000110000000001000000000000000000000000000000000','','','',200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000),(3,51,'022000000000100000000110000000001000000000000000000000000000000000','','','','',200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000),(4,51,'','','','','',200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000),(5,91,'022000000000100000000110000000001000000000000000000000000000000000','012000000000100000000110000000001000000000000000000000000000000000','','','',200.0000000000,200.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000),(6,91,'','012000000000100000000110000000001000000000000000000000000000000000','','','',200.0000000000,200.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000),(7,91,'022000000000100000000110000000001000000000000000000000000000000000','','','','',200.0000000000,200.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000),(8,91,'','','','','',200.0000000000,200.0000000000,0.0000000000,200.0000000000,200.0000000000,0.0000000000,0.0000000000,0.0000000000,0.0000000000);
/*!40000 ALTER TABLE `accounts_last_updates` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_last_updates` with 8 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_mask`
--

LOCK TABLES `accounts_mask` WRITE;
/*!40000 ALTER TABLE `accounts_mask` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_mask` VALUES (1,44,2,'stock'),(2,45,2,'size_stock'),(27,26,1,'cost_of_goods_sold'),(28,32,1,'operating_expense'),(29,25,1,'operating_expense_other'),(30,2,1,'accounts_receivable'),(31,15,1,'accounts_payable'),(32,1,1,'bank_cash'),(33,25,1,'sale'),(34,42,1,'purchase'),(35,3,1,'inventory'),(36,16,1,'sales_tax'),(37,120,1,'online_collection');
/*!40000 ALTER TABLE `accounts_mask` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_mask` with 13 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=363 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_report_templates`
--

LOCK TABLES `accounts_report_templates` WRITE;
/*!40000 ALTER TABLE `accounts_report_templates` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_report_templates` VALUES (341,'voucher_accounts',28,1,'payment'),(342,'voucher_accounts',13,1,'payment'),(343,'voucher_accounts',17,1,'payment'),(344,'voucher_accounts',27,1,'payment'),(345,'voucher_accounts',32,1,'payment'),(346,'voucher_accounts',4,1,'payment'),(347,'voucher_accounts',8,1,'payment'),(348,'voucher_accounts',39,1,'payment_to_supplier'),(349,'voucher_accounts',22,1,'collection'),(350,'voucher_accounts',38,1,'collection_from_customer'),(351,'cash_flow',20,1,'operating_activities'),(352,'cash_flow',18,1,'operating_activities'),(353,'cash_flow',31,1,'operating_activities'),(354,'cash_flow',32,1,'operating_activities'),(355,'cash_flow',24,1,'operating_activities'),(356,'cash_flow',25,1,'operating_activities'),(357,'cash_flow',6,1,'operating_activities'),(358,'cash_flow',4,1,'investing_activities'),(359,'cash_flow',2,1,'investing_activities'),(360,'cash_flow',17,1,'financing_activities'),(361,'cash_flow',11,1,'financing_activities'),(362,'cash_flow',10,1,'financing_activities');
/*!40000 ALTER TABLE `accounts_report_templates` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_report_templates` with 22 row(s)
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
  `ddddd` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `time` (`time`),
  KEY `user_id` (`user_id`),
  KEY `affected_id` (`affected_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activities`
--

LOCK TABLES `activities` WRITE;
/*!40000 ALTER TABLE `activities` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `activities` VALUES (1,'','009000000000700000000000000000000000000000000000000000000000000029','receipts','','2022-12-07 15:43:02','Transactions Income from customer added. #TIFC4','receipt/collection_from_customer/009000000000700000000000000000000000000000000000000000000000000029','add',0),(2,'','009000000000800000000000000000000000000000000000000000000000000022','payments','','2022-12-07 15:43:02','Payment 1 request. #P14','payment/all/009000000000800000000000000000000000000000000000000000000000000022','request',0),(3,'000000000000400000000000000000000000000000000000000000000000000000','009000000000800000000000000000000000000000000000000000000000000022','payments','2','2022-12-07 15:43:28','Payment 1 added. #P14','payment/all/009000000000800000000000000000000000000000000000000000000000000022','add',0),(4,'','009000000000900000000000000000000000000000000000000000000000000029','receipts','','2022-12-07 15:47:16','Transactions Income from customer added. #TIFC5','receipt/collection_from_customer/009000000000900000000000000000000000000000000000000000000000000029','add',0),(5,'','009000000001000000000000000000000000000000000000000000000000000022','payments','','2022-12-07 15:47:16','Payment 1 request. #P15','payment/all/009000000001000000000000000000000000000000000000000000000000000022','request',0),(6,'000000000000400000000000000000000000000000000000000000000000000000','009000000001000000000000000000000000000000000000000000000000000022','payments','2','2022-12-07 15:47:48','Payment 1 added. #P15','payment/all/009000000001000000000000000000000000000000000000000000000000000022','add',0),(8,'','009000000001100000000000000000000000000000000000000000000000000029','receipts','','2022-12-08 06:57:06','Transactions Income from customer added. #TIFC6','receipt/collection_from_customer/009000000001100000000000000000000000000000000000000000000000000029','add',0),(9,'','009000000001200000000000000000000000000000000000000000000000000022','payments','','2022-12-08 06:57:06','Payment 1 request. #P16','payment/all/009000000001200000000000000000000000000000000000000000000000000022','request',0),(10,'','009000000001300000000000000000000000000000000000000000000000000029','receipts','','2022-12-08 06:59:05','Transactions Income from customer added. #TIFC7','receipt/collection_from_customer/009000000001300000000000000000000000000000000000000000000000000029','add',0),(11,'','009000000001400000000000000000000000000000000000000000000000000022','payments','','2022-12-08 06:59:05','Payment 1 request. #P17','payment/all/009000000001400000000000000000000000000000000000000000000000000022','request',0),(12,'','009000000001500000000000000000000000000000000000000000000000000029','receipts','','2022-12-08 07:16:50','Transactions Income from customer added. #TIFC8','receipt/collection_from_customer/009000000001500000000000000000000000000000000000000000000000000029','add',0),(13,'','009000000001600000000000000000000000000000000000000000000000000022','payments','','2022-12-08 07:16:50','Payment 1 request. #P18','payment/all/009000000001600000000000000000000000000000000000000000000000000022','request',0);
/*!40000 ALTER TABLE `activities` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `activities` with 12 row(s)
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `admins` with 0 row(s)
--

--
-- Table structure for table `advance_payment_adjustments`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `advance_payment_adjustments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL,
  `active` int(11) NOT NULL,
  `remain_amount` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `advance_payment_adjustments`
--

LOCK TABLES `advance_payment_adjustments` WRITE;
/*!40000 ALTER TABLE `advance_payment_adjustments` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `advance_payment_adjustments` VALUES (1,'009000000000800000000000000000000000000000000000000000000000000022',0,100.0000000000),(2,'009000000001000000000000000000000000000000000000000000000000000022',0,100.0000000000),(3,'009000000001200000000000000000000000000000000000000000000000000022',0,100.0000000000),(4,'009000000001400000000000000000000000000000000000000000000000000022',0,100.0000000000),(5,'009000000001600000000000000000000000000000000000000000000000000022',0,100.0000000000);
/*!40000 ALTER TABLE `advance_payment_adjustments` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `advance_payment_adjustments` with 5 row(s)
--

--
-- Table structure for table `auditors`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `auditors` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auditors`
--

LOCK TABLES `auditors` WRITE;
/*!40000 ALTER TABLE `auditors` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `auditors` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `auditors` with 0 row(s)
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
-- Table structure for table `auto_payments`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `auto_payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `receipt_document_id` varchar(100) NOT NULL DEFAULT '',
  `payment_document_id` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auto_payments`
--

LOCK TABLES `auto_payments` WRITE;
/*!40000 ALTER TABLE `auto_payments` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `auto_payments` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `auto_payments` with 0 row(s)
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
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `batch` int(11) NOT NULL,
  `expire_date` date NOT NULL,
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
-- Table structure for table `bill_draft_purchase_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bill_draft_purchase_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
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
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `unit_id` (`unit_id`),
  KEY `document_id` (`document_id`),
  KEY `branch_item_id` (`branch_item_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bill_draft_purchase_items`
--

LOCK TABLES `bill_draft_purchase_items` WRITE;
/*!40000 ALTER TABLE `bill_draft_purchase_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `bill_draft_purchase_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `bill_draft_purchase_items` with 0 row(s)
--

--
-- Table structure for table `bill_draft_purchases`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bill_draft_purchases` (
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
  `lc_number` varchar(100) NOT NULL DEFAULT '',
  `lc_date` date NOT NULL,
  `exchange_rate` decimal(25,10) NOT NULL,
  `exchange_currency` varchar(50) NOT NULL DEFAULT '',
  `ind_number` varchar(200) NOT NULL DEFAULT '',
  `ind_date` date NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `memo_number` (`memo_number`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bill_draft_purchases`
--

LOCK TABLES `bill_draft_purchases` WRITE;
/*!40000 ALTER TABLE `bill_draft_purchases` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `bill_draft_purchases` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `bill_draft_purchases` with 0 row(s)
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
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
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
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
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
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `remark` text NOT NULL,
  `expire_date` date NOT NULL,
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
  `batch` int(11) NOT NULL,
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
  `lc_number` varchar(100) NOT NULL DEFAULT '',
  `lc_date` date NOT NULL,
  `exchange_rate` decimal(25,10) NOT NULL,
  `exchange_currency` varchar(50) NOT NULL DEFAULT '',
  `ind_number` varchar(100) NOT NULL DEFAULT '',
  `ind_date` date NOT NULL,
  `batch` int(11) NOT NULL,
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
-- Table structure for table `bill_receive_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bill_receive_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `grand_line_total` decimal(25,10) NOT NULL,
  `rate_per_unit` decimal(25,10) NOT NULL,
  `delivered_quantity` decimal(25,10) NOT NULL,
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
  `transfer_branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `transfer_branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `transfer_branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `transfer_combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `transfer_expire_date` date NOT NULL,
  `transfer_batch` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `unit_id` (`unit_id`),
  KEY `document_id` (`document_id`),
  KEY `branch_item_id` (`branch_item_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bill_receive_items`
--

LOCK TABLES `bill_receive_items` WRITE;
/*!40000 ALTER TABLE `bill_receive_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `bill_receive_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `bill_receive_items` with 0 row(s)
--

--
-- Table structure for table `bill_receives`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bill_receives` (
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
  `transfer_document_id` varchar(100) NOT NULL DEFAULT '',
  `receive_date` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `memo_number` (`memo_number`),
  KEY `document_id` (`document_id`),
  KEY `transfer_document_id` (`transfer_document_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bill_receives`
--

LOCK TABLES `bill_receives` WRITE;
/*!40000 ALTER TABLE `bill_receives` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `bill_receives` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `bill_receives` with 0 row(s)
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
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `grand_line_total` decimal(25,10) NOT NULL,
  `rate_per_unit` decimal(25,10) NOT NULL,
  `delivered_quantity` decimal(25,10) NOT NULL,
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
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
  `confirmation` int(11) NOT NULL,
  `delivery_status` int(11) NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_bank_cashes`
--

LOCK TABLES `branch_bank_cashes` WRITE;
/*!40000 ALTER TABLE `branch_bank_cashes` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `branch_bank_cashes` VALUES (1,'022000000000100000000110000000001000000000000000000000000000000000','50',1,'2022-12-07 21:03:55'),(2,'022000000000100000000110000000001000000000000000000000000000000000','106',0,'2022-12-07 21:03:58'),(3,'022000000000100000000110000000001000000000000000000000000000000000','51',1,'2022-12-07 21:04:01');
/*!40000 ALTER TABLE `branch_bank_cashes` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `branch_bank_cashes` with 3 row(s)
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
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `flat_quantity` decimal(25,10) NOT NULL,
  `time` datetime NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `batch` int(11) NOT NULL,
  `expire_date` date NOT NULL,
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
-- Table structure for table `branch_item_inventory_types`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branch_item_inventory_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `item_inventory_type_id` int(11) NOT NULL,
  `item_id` varchar(100) NOT NULL DEFAULT '',
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `stock` decimal(25,10) NOT NULL,
  `branch_id` varchar(100) NOT NULL DEFAULT '',
  `stock_value` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`),
  KEY `branch_item_id` (`branch_item_id`),
  KEY `branch_item_inventory_type_id` (`branch_item_inventory_type_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_item_inventory_types`
--

LOCK TABLES `branch_item_inventory_types` WRITE;
/*!40000 ALTER TABLE `branch_item_inventory_types` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `branch_item_inventory_types` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `branch_item_inventory_types` with 0 row(s)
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
  `stock_value` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`),
  KEY `branch_item_id` (`branch_item_id`),
  KEY `branch_item_size_id` (`branch_item_size_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_item_sizes`
--

LOCK TABLES `branch_item_sizes` WRITE;
/*!40000 ALTER TABLE `branch_item_sizes` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `branch_item_sizes` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `branch_item_sizes` with 0 row(s)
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
  `stock_value` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_id` (`branch_id`),
  KEY `branch_item_id` (`branch_item_id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_items`
--

LOCK TABLES `branch_items` WRITE;
/*!40000 ALTER TABLE `branch_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `branch_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `branch_items` with 0 row(s)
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
  `map_switch` int(11) NOT NULL,
  `latitude` varchar(100) NOT NULL DEFAULT '0',
  `longitude` varchar(100) NOT NULL DEFAULT '0',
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
INSERT INTO `branches` VALUES (1,'022000000000100000000110000000001000000000000000000000000000000000','D1111','Ecommerce','','','','','','mirpur','','','https://cdn.digitcare.click/static/app/assets/img/default/banner-long.jpg','https://cdn.digitcare.click/static/app/assets/img/default/logo.png','2022-12-07 08:28:57',1,'0000-00-00','0000-00-00','0000-00-00','','delivery_center',1,0,'','');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `business_categories`
--

LOCK TABLES `business_categories` WRITE;
/*!40000 ALTER TABLE `business_categories` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `business_categories` VALUES (1,'Trading','',1,'2022-02-16 11:44:20',0),(2,'Stock','',1,'2022-02-16 11:59:18',1);
/*!40000 ALTER TABLE `business_categories` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `business_categories` with 2 row(s)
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
-- Table structure for table `combined_additional_stocks`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `combined_additional_stocks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `size_id` int(11) NOT NULL,
  `inventory_type_id` int(11) NOT NULL,
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `stock` decimal(25,10) NOT NULL,
  `stock_value` decimal(25,10) NOT NULL,
  `active` int(11) NOT NULL,
  `item_id` varchar(100) NOT NULL DEFAULT '',
  `branch_id` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `combined_stock_id` (`combined_stock_id`),
  KEY `branch_item_id` (`branch_item_id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `combined_additional_stocks`
--

LOCK TABLES `combined_additional_stocks` WRITE;
/*!40000 ALTER TABLE `combined_additional_stocks` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `combined_additional_stocks` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `combined_additional_stocks` with 0 row(s)
--

--
-- Table structure for table `courier_areas`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `courier_areas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `courier_id` varchar(250) NOT NULL,
  `area_id` varchar(250) NOT NULL,
  `rule_id` varchar(250) NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `courier_id` (`courier_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courier_areas`
--

LOCK TABLES `courier_areas` WRITE;
/*!40000 ALTER TABLE `courier_areas` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `courier_areas` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `courier_areas` with 0 row(s)
--

--
-- Table structure for table `courier_pricing_rule_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `courier_pricing_rule_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rule_id` varchar(250) NOT NULL,
  `unit` double NOT NULL,
  `rate` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `rule_id` (`rule_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courier_pricing_rule_items`
--

LOCK TABLES `courier_pricing_rule_items` WRITE;
/*!40000 ALTER TABLE `courier_pricing_rule_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `courier_pricing_rule_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `courier_pricing_rule_items` with 0 row(s)
--

--
-- Table structure for table `courier_pricing_rules`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `courier_pricing_rules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(250) NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courier_pricing_rules`
--

LOCK TABLES `courier_pricing_rules` WRITE;
/*!40000 ALTER TABLE `courier_pricing_rules` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `courier_pricing_rules` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `courier_pricing_rules` with 0 row(s)
--

--
-- Table structure for table `couriers`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `couriers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text,
  `description` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `default_courier` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `couriers`
--

LOCK TABLES `couriers` WRITE;
/*!40000 ALTER TABLE `couriers` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `couriers` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `couriers` with 0 row(s)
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cron_reports`
--

LOCK TABLES `cron_reports` WRITE;
/*!40000 ALTER TABLE `cron_reports` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `cron_reports` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `cron_reports` with 0 row(s)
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
  `reference` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `title` (`title`),
  KEY `sender` (`sender`),
  KEY `receiver` (`receiver`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_conversation`
--

LOCK TABLES `customer_conversation` WRITE;
/*!40000 ALTER TABLE `customer_conversation` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `customer_conversation` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `customer_conversation` with 0 row(s)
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
  `total_push_pull_processed` int(11) NOT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_conversation_pairs`
--

LOCK TABLES `customer_conversation_pairs` WRITE;
/*!40000 ALTER TABLE `customer_conversation_pairs` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `customer_conversation_pairs` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `customer_conversation_pairs` with 0 row(s)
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
  `death_date` date NOT NULL,
  `balance` decimal(25,10) NOT NULL,
  `gender` varchar(250) NOT NULL DEFAULT '',
  `birth_date` date NOT NULL,
  `doctor` varchar(100) NOT NULL DEFAULT '',
  `doctor_institute` varchar(100) NOT NULL DEFAULT '',
  `patient` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `customers` VALUES (1,'012000000000100000000110000000001000000000000000000000000000000000','','bagoan','','87878',0,'',1,'','2022-12-07 08:35:21','0000-00-00',0.0000000000,'','0000-00-00','','',0),(2,'012000000000200000000000000000000000000000000000000000000000000000','','Dhaka','','Mahadi',0,'',1,'','2022-12-07 19:18:09','0000-00-00',0.0000000000,'','0000-00-00','','',0);
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `customers` with 2 row(s)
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
  `description` text NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `devices`
--

LOCK TABLES `devices` WRITE;
/*!40000 ALTER TABLE `devices` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `devices` VALUES (1,'000000000000400000000000000000000000000000000000000000000000000000','127.0.0.1','','2022-12-07 08:34:29',1,'Windows','','','desktop','10','x64','browser','Chrome'),(2,'000000000000400000000000000000000000000000000000000000000000000000','127.0.0.1','','2022-12-07 08:35:33',1,'Windows','','','desktop','10','x64','browser','Firefox'),(3,'012000000000100000000110000000001000000000000000000000000000000000','127.0.0.1','','2022-12-08 06:47:07',1,'Windows','','','desktop','10','x64','browser','Chrome');
/*!40000 ALTER TABLE `devices` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `devices` with 3 row(s)
--

--
-- Table structure for table `distributor_stocks`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `distributor_stocks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `distributor_id` varchar(100) NOT NULL DEFAULT '',
  `item_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `min` double NOT NULL,
  `max` double NOT NULL,
  `stock` double(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_item_id` (`branch_item_id`),
  KEY `distributor_id` (`distributor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `distributor_stocks`
--

LOCK TABLES `distributor_stocks` WRITE;
/*!40000 ALTER TABLE `distributor_stocks` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `distributor_stocks` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `distributor_stocks` with 0 row(s)
--

--
-- Table structure for table `doctor_institutes`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `doctor_institutes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(100) NOT NULL,
  `tag_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctor_institutes`
--

LOCK TABLES `doctor_institutes` WRITE;
/*!40000 ALTER TABLE `doctor_institutes` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `doctor_institutes` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `doctor_institutes` with 0 row(s)
--

--
-- Table structure for table `doctor_sale_records`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `doctor_sale_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `user_id` varchar(100) NOT NULL DEFAULT '',
  `institute_id` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctor_sale_records`
--

LOCK TABLES `doctor_sale_records` WRITE;
/*!40000 ALTER TABLE `doctor_sale_records` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `doctor_sale_records` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `doctor_sale_records` with 0 row(s)
--

--
-- Table structure for table `doctors`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `doctors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(70) NOT NULL DEFAULT '',
  `second_contact` varchar(20) NOT NULL DEFAULT '',
  `joining_date` date NOT NULL,
  `basic_salary` decimal(25,10) NOT NULL,
  `designation` int(11) NOT NULL,
  `blood_group` int(11) NOT NULL,
  `address` text NOT NULL,
  `active` int(11) NOT NULL,
  `nid` text NOT NULL,
  `signature` text NOT NULL,
  `login_schedule_switch` int(11) NOT NULL,
  `signature_switch` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `login_schedule` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctors`
--

LOCK TABLES `doctors` WRITE;
/*!40000 ALTER TABLE `doctors` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `doctors` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `doctors` with 0 row(s)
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
  `additional_stock_id` varchar(100) NOT NULL DEFAULT '',
  `stock` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `active` int(11) NOT NULL,
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_item_id` (`branch_item_id`),
  KEY `branch_id` (`branch_id`),
  KEY `expire_date` (`expire_date`)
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
  `user_id` varchar(100) NOT NULL DEFAULT '' COMMENT 'customer,vendor',
  `service_id` varchar(100) NOT NULL DEFAULT '',
  `additional_service_id` text NOT NULL,
  `amount` decimal(25,10) NOT NULL,
  `description` text NOT NULL,
  `subjective_amount` decimal(25,10) NOT NULL,
  `time` datetime NOT NULL,
  `tag` varchar(50) NOT NULL DEFAULT '' COMMENT 'its will be cash,cash_equivalent',
  `connector_id` text NOT NULL COMMENT 'sale_person,coordinator,doctor',
  `expire_date` date NOT NULL,
  `batch` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `branch_id` (`branch_id`),
  KEY `document_id` (`document_id`),
  KEY `time` (`time`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_element_transactions`
--

LOCK TABLES `document_element_transactions` WRITE;
/*!40000 ALTER TABLE `document_element_transactions` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `document_element_transactions` VALUES (1,'022000000000100000000110000000001000000000000000000000000000000000','009000000000700000000000000000000000000000000000000000000000000029','29','finance',52920,120,'012000000000100000000110000000001000000000000000000000000000000000','','',100.0000000000,'Voucher item Sale bulk collection adjustment',0.0000000000,'2022-12-07 15:43:02','','','0000-00-00','0'),(2,'022000000000100000000110000000001000000000000000000000000000000000','009000000000700000000000000000000000000000000000000000000000000029','29','finance',81,51,'012000000000100000000110000000001000000000000000000000000000000000','','',100.0000000000,'Collection - Sale bulk collection adjustment - Customer 1(CR1111)',0.0000000000,'2022-12-07 15:43:27','bank','','0000-00-00','0'),(3,'022000000000100000000110000000001000000000000000000000000000000000','009000000000900000000000000000000000000000000000000000000000000029','29','finance',52920,120,'012000000000100000000110000000001000000000000000000000000000000000','','',100.0000000000,'Voucher item Sale bulk collection adjustment',0.0000000000,'2022-12-07 15:47:16','','','0000-00-00','0'),(4,'022000000000100000000110000000001000000000000000000000000000000000','009000000000900000000000000000000000000000000000000000000000000029','29','finance',81,51,'012000000000100000000110000000001000000000000000000000000000000000','','',100.0000000000,'Collection - Sale bulk collection adjustment - Customer 1(CR1111)',0.0000000000,'2022-12-07 15:47:47','bank','','0000-00-00','0'),(5,'022000000000100000000110000000001000000000000000000000000000000000','009000000001100000000000000000000000000000000000000000000000000029','29','finance',52920,120,'012000000000100000000110000000001000000000000000000000000000000000','','',100.0000000000,'Voucher item Sale bulk collection adjustment',0.0000000000,'2022-12-08 06:57:06','','','0000-00-00','0'),(6,'022000000000100000000110000000001000000000000000000000000000000000','009000000001300000000000000000000000000000000000000000000000000029','29','finance',52920,120,'012000000000100000000110000000001000000000000000000000000000000000','','',100.0000000000,'Voucher item Sale bulk collection adjustment',0.0000000000,'2022-12-08 06:59:05','','','0000-00-00','0'),(7,'022000000000100000000110000000001000000000000000000000000000000000','009000000001500000000000000000000000000000000000000000000000000029','29','finance',52920,120,'012000000000100000000110000000001000000000000000000000000000000000','','',100.0000000000,'Voucher item Sale bulk collection adjustment',0.0000000000,'2022-12-08 07:16:50','','','0000-00-00','0');
/*!40000 ALTER TABLE `document_element_transactions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `document_element_transactions` with 7 row(s)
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
  `generated_by` varchar(20) NOT NULL COMMENT 'auto,manual',
  `account_selection_type` varchar(50) NOT NULL,
  `transaction_method` varchar(50) NOT NULL,
  `transaction_type` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `business_type_id` (`business_type_id`),
  KEY `accounts_id` (`accounts_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5514 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_elements_in_accounts`
--

LOCK TABLES `document_elements_in_accounts` WRITE;
/*!40000 ALTER TABLE `document_elements_in_accounts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `document_elements_in_accounts` VALUES (3874,3,7,44,2,'','accounts_head','accural','credit'),(3875,3,63,44,2,'','accounts_head','accural','credit'),(3876,2,9,44,2,'','accounts_head','accural','debit'),(3877,4,14,44,2,'','accounts_head','accural','debit'),(3878,4,16,44,2,'','accounts_head','accural','credit'),(3879,6,27,44,2,'','accounts_head','accural','debit'),(3880,7,31,44,2,'','accounts_head','accural','credit'),(3881,8,36,44,2,'','accounts_head','accural','credit'),(3882,9,40,44,2,'','accounts_head','accural','debit'),(3883,10,43,44,2,'','accounts_head','accural','credit'),(3884,14,51,44,2,'','accounts_head','accural','credit'),(3885,14,53,44,2,'','accounts_head','accural','debit'),(3886,40,108,44,2,'','accounts_head','accural','credit'),(3887,40,109,44,2,'','accounts_head','accural','debit'),(3888,41,114,44,2,'','accounts_head','accural','credit'),(3889,41,115,44,2,'','accounts_head','accural','debit'),(3890,43,119,44,2,'','accounts_head','accural','credit'),(3891,43,120,44,2,'','accounts_head','accural','debit'),(3892,17,59,44,2,'','accounts_head','accural','debit'),(5346,1,1,28,1,'','accounts_head','accural','credit'),(5347,1,1,2,1,'','accounts_head','accural','debit'),(5348,1,2,41,1,'','accounts_head','accural','debit'),(5349,1,2,2,1,'','accounts_head','accural','credit'),(5350,1,3,16,1,'','accounts_head','accural','credit'),(5351,1,3,2,1,'','accounts_head','accural','debit'),(5352,1,4,25,1,'','accounts_head','accural','credit'),(5353,1,4,2,1,'','accounts_head','accural','debit'),(5354,1,116,118,1,'','accounts_head','accural','debit'),(5355,1,116,17,1,'','accounts_head','accural','credit'),(5356,1,5,1,1,'','secondary_account','accural','debit'),(5357,1,5,2,1,'','accounts_head','accural','credit'),(5358,1,5,1,1,'','secondary_account','cash_equivalent','debit'),(5359,1,5,25,1,'','accounts_head','cash_equivalent','credit'),(5360,1,6,39,1,'','accounts_head','accural','debit'),(5361,1,6,2,1,'','accounts_head','accural','credit'),(5362,1,62,29,1,'','accounts_head','accural','credit'),(5363,1,62,2,1,'','accounts_head','accural','debit'),(5364,1,123,134,1,'','accounts_head','accural','credit'),(5365,1,123,2,1,'','accounts_head','accural','debit'),(5366,3,73,36,1,'','accounts_head','accural','debit'),(5367,3,73,3,1,'','accounts_head','accural','credit'),(5368,2,8,2,1,'','accounts_head','accural','credit'),(5369,2,8,84,1,'','accounts_head','accural','debit'),(5370,2,10,31,1,'','accounts_head','accural','credit'),(5371,2,10,2,1,'','accounts_head','accural','debit'),(5372,2,11,1,1,'','secondary_account','accural','credit'),(5373,2,11,2,1,'','accounts_head','accural','debit'),(5374,2,11,1,1,'','secondary_account','cash_equivalent','credit'),(5375,2,11,25,1,'','accounts_head','cash_equivalent','debit'),(5376,2,12,30,1,'','accounts_head','accural','credit'),(5377,2,12,2,1,'','accounts_head','accural','debit'),(5378,2,105,3,1,'','accounts_head','accural','debit'),(5379,2,105,46,1,'','accounts_head','accural','credit'),(5380,4,13,2,1,'','accounts_head','accural','credit'),(5381,4,13,85,1,'','accounts_head','accural','debit'),(5382,4,15,2,1,'','accounts_head','accural','debit'),(5383,4,15,86,1,'','accounts_head','accural','credit'),(5384,4,17,1,1,'','secondary_account','accural','credit'),(5385,4,17,2,1,'','accounts_head','accural','debit'),(5386,4,17,1,1,'','secondary_account','cash_equivalent','credit'),(5387,4,17,85,1,'','accounts_head','cash_equivalent','debit'),(5388,4,18,1,1,'','secondary_account','accural','debit'),(5389,4,18,2,1,'','accounts_head','accural','credit'),(5390,4,18,1,1,'','secondary_account','cash_equivalent','debit'),(5391,4,18,86,1,'','accounts_head','cash_equivalent','credit'),(5392,4,19,30,1,'','accounts_head','accural','credit'),(5393,4,19,2,1,'','accounts_head','accural','debit'),(5394,4,20,39,1,'','accounts_head','accural','debit'),(5395,4,20,2,1,'','accounts_head','accural','credit'),(5396,4,74,36,1,'','accounts_head','accural','debit'),(5397,4,74,3,1,'','accounts_head','accural','credit'),(5398,4,103,3,1,'','accounts_head','accural','debit'),(5399,4,103,46,1,'','accounts_head','accural','credit'),(5400,5,21,2,1,'','accounts_head','accural','credit'),(5401,5,21,25,1,'','accounts_head','accural','debit'),(5402,6,23,34,1,'','accounts_head','accural','debit'),(5403,6,23,15,1,'','accounts_head','accural','credit'),(5404,6,64,35,1,'','accounts_head','accural','debit'),(5405,6,64,15,1,'','accounts_head','accural','credit'),(5406,6,24,26,1,'','accounts_head','accural','credit'),(5407,6,24,15,1,'','accounts_head','accural','debit'),(5408,6,25,33,1,'','accounts_head','accural','debit'),(5409,6,25,15,1,'','accounts_head','accural','credit'),(5410,6,26,15,1,'','accounts_head','accural','credit'),(5411,6,26,42,1,'','accounts_head','accural','debit'),(5412,6,28,1,1,'','secondary_account','accural','credit'),(5413,6,28,15,1,'','accounts_head','accural','debit'),(5414,6,28,1,1,'','secondary_account','cash_equivalent','credit'),(5415,6,28,42,1,'','accounts_head','cash_equivalent','debit'),(5416,6,29,30,1,'','accounts_head','accural','credit'),(5417,6,29,15,1,'','accounts_head','accural','debit'),(5418,6,101,3,1,'','accounts_head','accural','debit'),(5419,6,101,19,1,'','accounts_head','accural','credit'),(5420,7,30,15,1,'','accounts_head','accural','debit'),(5421,7,30,42,1,'','accounts_head','accural','credit'),(5422,7,32,40,1,'','accounts_head','accural','debit'),(5423,7,32,15,1,'','accounts_head','accural','credit'),(5424,7,33,1,1,'','secondary_account','accural','debit'),(5425,7,33,15,1,'','accounts_head','accural','credit'),(5426,7,33,1,1,'','secondary_account','cash_equivalent','debit'),(5427,7,33,42,1,'','accounts_head','cash_equivalent','credit'),(5428,7,34,39,1,'','accounts_head','accural','debit'),(5429,7,34,15,1,'','accounts_head','accural','credit'),(5430,7,71,19,1,'','accounts_head','accural','debit'),(5431,7,71,3,1,'','accounts_head','accural','credit'),(5432,8,72,119,1,'','accounts_head','accural','debit'),(5433,8,72,3,1,'','accounts_head','accural','credit'),(5434,9,39,3,1,'','accounts_head','accural','debit'),(5435,9,39,19,1,'','accounts_head','accural','credit'),(5436,10,70,36,1,'','accounts_head','accural','debit'),(5437,10,70,3,1,'','accounts_head','accural','credit'),(5438,15,55,1,1,'','secondary_account','accural','debit'),(5439,15,55,48,1,'','accounts_head','accural','credit'),(5440,15,55,1,1,'','secondary_account','cash_equivalent','debit'),(5441,15,55,48,1,'','accounts_head','cash_equivalent','credit'),(5442,15,51522,22,1,'','secondary_account','accural','credit'),(5443,15,51522,6,1,'','accounts_head','accural','debit'),(5444,16,57,1,1,'','secondary_account','accural','credit'),(5445,16,57,49,1,'','accounts_head','accural','debit'),(5446,16,57,1,1,'','secondary_account','cash_equivalent','credit'),(5447,16,57,49,1,'','accounts_head','cash_equivalent','debit'),(5448,16,5164,4,1,'','secondary_account','accural','debit'),(5449,16,5164,21,1,'','accounts_head','accural','credit'),(5450,16,5168,8,1,'','secondary_account','accural','debit'),(5451,16,5168,21,1,'','accounts_head','accural','credit'),(5452,16,51613,13,1,'','secondary_account','accural','debit'),(5453,16,51613,18,1,'','accounts_head','accural','credit'),(5454,16,51617,17,1,'','secondary_account','accural','credit'),(5455,16,51617,8,1,'','accounts_head','accural','debit'),(5456,16,51627,27,1,'','secondary_account','accural','debit'),(5457,16,51627,17,1,'','accounts_head','accural','credit'),(5458,16,51628,28,1,'','secondary_account','accural','debit'),(5459,16,51628,17,1,'','accounts_head','accural','credit'),(5460,16,51632,32,1,'','secondary_account','accural','debit'),(5461,16,51632,17,1,'','accounts_head','accural','credit'),(5462,29,81,1,1,'','secondary_account','accural','debit'),(5463,29,81,91,1,'','accounts_head','accural','credit'),(5464,29,81,1,1,'','secondary_account','cash_equivalent','debit'),(5465,29,81,91,1,'','accounts_head','cash_equivalent','credit'),(5466,29,121,91,1,'','accounts_head','accural','debit'),(5467,29,121,90,1,'','accounts_head','accural','credit'),(5468,29,52938,38,1,'','secondary_account','accural','debit'),(5469,29,52938,2,1,'','accounts_head','accural','credit'),(5470,30,82,1,1,'','secondary_account','accural','credit'),(5471,30,82,93,1,'','accounts_head','accural','debit'),(5472,30,82,1,1,'','secondary_account','cash_equivalent','credit'),(5473,30,82,93,1,'','accounts_head','cash_equivalent','debit'),(5474,30,122,93,1,'','accounts_head','accural','credit'),(5475,30,122,92,1,'','accounts_head','accural','debit'),(5476,30,53039,39,1,'','secondary_account','accural','credit'),(5477,30,53039,15,1,'','accounts_head','accural','debit'),(5478,26,76,1,1,'','secondary_account','accural','credit'),(5479,26,76,12,1,'','accounts_head','accural','debit'),(5480,26,76,1,1,'','secondary_account','cash_equivalent','credit'),(5481,26,76,12,1,'','accounts_head','cash_equivalent','debit'),(5482,27,77,1,1,'','secondary_account','accural','debit'),(5483,27,77,12,1,'','accounts_head','accural','credit'),(5484,27,77,1,1,'','secondary_account','cash_equivalent','debit'),(5485,27,77,12,1,'','accounts_head','cash_equivalent','credit'),(5486,28,79,24,1,'','accounts_head','accural','credit'),(5487,28,79,13,1,'','accounts_head','accural','debit'),(5488,14,50,125,1,'','accounts_head','accural','debit'),(5489,14,50,3,1,'','accounts_head','accural','credit'),(5490,14,52,3,1,'','accounts_head','accural','debit'),(5491,14,52,126,1,'','accounts_head','accural','credit'),(5492,40,106,125,1,'','accounts_head','accural','debit'),(5493,40,106,3,1,'','accounts_head','accural','credit'),(5494,40,107,3,1,'','accounts_head','accural','debit'),(5495,40,107,127,1,'','accounts_head','accural','credit'),(5496,41,112,128,1,'','accounts_head','accural','debit'),(5497,41,112,3,1,'','accounts_head','accural','credit'),(5498,41,113,3,1,'','accounts_head','accural','debit'),(5499,41,113,126,1,'','accounts_head','accural','credit'),(5500,43,117,129,1,'','accounts_head','accural','debit'),(5501,43,117,3,1,'','accounts_head','accural','credit'),(5502,43,118,3,1,'','accounts_head','accural','debit'),(5503,43,118,126,1,'','accounts_head','accural','credit'),(5504,17,58,3,1,'','accounts_head','accural','debit'),(5505,17,58,79,1,'','accounts_head','accural','credit'),(5506,18,60,2,1,'','accounts_head','accural','debit'),(5507,18,60,76,1,'','accounts_head','accural','credit'),(5508,18,78,15,1,'','accounts_head','accural','credit'),(5509,18,78,77,1,'','accounts_head','accural','debit'),(5510,19,61,1,1,'','secondary_account','accural','debit'),(5511,19,61,78,1,'','accounts_head','accural','credit'),(5512,19,61,1,1,'','secondary_account','cash_equivalent','debit'),(5513,19,61,78,1,'','accounts_head','cash_equivalent','credit');
/*!40000 ALTER TABLE `document_elements_in_accounts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `document_elements_in_accounts` with 187 row(s)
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
-- Table structure for table `document_notes`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `document_notes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `issue_date` date NOT NULL,
  `note` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_notes`
--

LOCK TABLES `document_notes` WRITE;
/*!40000 ALTER TABLE `document_notes` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `document_notes` VALUES (10,'009000000000100000000000000000000000000000000000000000000000000029','2022-12-07','sdsd'),(11,'009000000000500000000000000000000000000000000000000000000000000029','2022-12-07','fgf');
/*!40000 ALTER TABLE `document_notes` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `document_notes` with 2 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documents`
--

LOCK TABLES `documents` WRITE;
/*!40000 ALTER TABLE `documents` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `documents` VALUES (1,'022000000000100000000110000000001000000000000000000000000000000000','009000000000700000000000000000000000000000000000000000000000000029',5,29,'TIFC4','012000000000100000000110000000001000000000000000000000000000000000','','2022-12-07 15:43:02',1,1,0,0,0),(2,'022000000000100000000110000000001000000000000000000000000000000000','009000000000800000000000000000000000000000000000000000000000000022',7,22,'P14','012000000000100000000110000000001000000000000000000000000000000000','','2022-12-07 15:43:02',1,0,0,0,0),(3,'022000000000100000000110000000001000000000000000000000000000000000','009000000000900000000000000000000000000000000000000000000000000029',5,29,'TIFC5','012000000000100000000110000000001000000000000000000000000000000000','','2022-12-07 15:47:16',1,1,0,0,0),(4,'022000000000100000000110000000001000000000000000000000000000000000','009000000001000000000000000000000000000000000000000000000000000022',7,22,'P15','012000000000100000000110000000001000000000000000000000000000000000','','2022-12-07 15:47:16',1,0,0,0,0),(6,'022000000000100000000110000000001000000000000000000000000000000000','009000000001100000000000000000000000000000000000000000000000000029',5,29,'TIFC6','012000000000100000000110000000001000000000000000000000000000000000','','2022-12-08 06:57:06',1,0,0,0,0),(7,'022000000000100000000110000000001000000000000000000000000000000000','009000000001200000000000000000000000000000000000000000000000000022',7,22,'P16','012000000000100000000110000000001000000000000000000000000000000000','','2022-12-08 06:57:06',1,0,0,0,0),(8,'022000000000100000000110000000001000000000000000000000000000000000','009000000001300000000000000000000000000000000000000000000000000029',5,29,'TIFC7','012000000000100000000110000000001000000000000000000000000000000000','','2022-12-08 06:59:05',1,0,0,0,0),(9,'022000000000100000000110000000001000000000000000000000000000000000','009000000001400000000000000000000000000000000000000000000000000022',7,22,'P17','012000000000100000000110000000001000000000000000000000000000000000','','2022-12-08 06:59:05',1,0,0,0,0),(10,'022000000000100000000110000000001000000000000000000000000000000000','009000000001500000000000000000000000000000000000000000000000000029',5,29,'TIFC8','012000000000100000000110000000001000000000000000000000000000000000','','2022-12-08 07:16:50',1,0,0,0,0),(11,'022000000000100000000110000000001000000000000000000000000000000000','009000000001600000000000000000000000000000000000000000000000000022',7,22,'P18','012000000000100000000110000000001000000000000000000000000000000000','','2022-12-08 07:16:50',1,0,0,0,0);
/*!40000 ALTER TABLE `documents` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `documents` with 10 row(s)
--

--
-- Table structure for table `dynamic_pages`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dynamic_pages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `label` varchar(250) DEFAULT NULL,
  `name` text,
  `title` text,
  `description` text,
  `content` text NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `label` (`label`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dynamic_pages`
--

LOCK TABLES `dynamic_pages` WRITE;
/*!40000 ALTER TABLE `dynamic_pages` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `dynamic_pages` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `dynamic_pages` with 0 row(s)
--

--
-- Table structure for table `ecommerce_page_brands`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ecommerce_page_brands` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `heading` text,
  `description` text,
  `image` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `link` text NOT NULL,
  `priority` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ecommerce_page_brands`
--

LOCK TABLES `ecommerce_page_brands` WRITE;
/*!40000 ALTER TABLE `ecommerce_page_brands` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `ecommerce_page_brands` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `ecommerce_page_brands` with 0 row(s)
--

--
-- Table structure for table `ecommerce_search_keywords`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ecommerce_search_keywords` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `device_id` int(11) NOT NULL,
  `keyword` varchar(250) NOT NULL DEFAULT '',
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `device_id` (`device_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ecommerce_search_keywords`
--

LOCK TABLES `ecommerce_search_keywords` WRITE;
/*!40000 ALTER TABLE `ecommerce_search_keywords` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `ecommerce_search_keywords` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `ecommerce_search_keywords` with 0 row(s)
--

--
-- Table structure for table `file_execution_status`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `file_execution_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(250) NOT NULL DEFAULT '',
  `response` text NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `file_execution_status`
--

LOCK TABLES `file_execution_status` WRITE;
/*!40000 ALTER TABLE `file_execution_status` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `file_execution_status` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `file_execution_status` with 0 row(s)
--

--
-- Table structure for table `footer_section_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `footer_section_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `caption` text NOT NULL,
  `link` text NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `footer_section_id` int(11) NOT NULL,
  `type` varchar(250) NOT NULL,
  `priority` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `footer_section_id` (`footer_section_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `footer_section_items`
--

LOCK TABLES `footer_section_items` WRITE;
/*!40000 ALTER TABLE `footer_section_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `footer_section_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `footer_section_items` with 0 row(s)
--

--
-- Table structure for table `footer_sections`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `footer_sections` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `footer_sections`
--

LOCK TABLES `footer_sections` WRITE;
/*!40000 ALTER TABLE `footer_sections` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `footer_sections` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `footer_sections` with 0 row(s)
--

--
-- Table structure for table `generated_document_base_stocks`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `generated_document_base_stocks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_id` varchar(100) NOT NULL,
  `document_id` varchar(100) NOT NULL,
  `branch_item_id` varchar(100) NOT NULL,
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
-- Dumping data for table `generated_document_base_stocks`
--

LOCK TABLES `generated_document_base_stocks` WRITE;
/*!40000 ALTER TABLE `generated_document_base_stocks` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `generated_document_base_stocks` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `generated_document_base_stocks` with 0 row(s)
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
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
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
  `batch` int(11) NOT NULL,
  `expire_date` date NOT NULL,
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
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `flat_rate` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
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
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `rate` decimal(25,10) NOT NULL,
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `flat_rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `line_purchase_price` decimal(25,10) NOT NULL,
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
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
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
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
-- Table structure for table `invoice_draft_sale_services`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_draft_sale_services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `service_id` int(11) NOT NULL,
  `cost` decimal(25,10) NOT NULL,
  `last_status_id` int(11) NOT NULL,
  `last_processor_id` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_draft_sale_services`
--

LOCK TABLES `invoice_draft_sale_services` WRITE;
/*!40000 ALTER TABLE `invoice_draft_sale_services` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_draft_sale_services` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_draft_sale_services` with 0 row(s)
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
  `adjustment_discount` decimal(25,10) NOT NULL,
  `service_total` decimal(25,10) NOT NULL,
  `shipping_address` text NOT NULL,
  `courier_id` int(11) NOT NULL,
  `courier_area` int(11) NOT NULL,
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
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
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
  KEY `branch_item_size_id` (`branch_item_size_id`),
  KEY `branch_item_inventory_type_id` (`branch_item_inventory_type_id`)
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
-- Table structure for table `invoice_sale_order_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_sale_order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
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
  KEY `branch_item_size_id` (`branch_item_size_id`),
  KEY `branch_item_inventory_type_id` (`branch_item_inventory_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_sale_order_items`
--

LOCK TABLES `invoice_sale_order_items` WRITE;
/*!40000 ALTER TABLE `invoice_sale_order_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_sale_order_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_sale_order_items` with 0 row(s)
--

--
-- Table structure for table `invoice_sale_orders`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_sale_orders` (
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
  `adjustment_discount` decimal(25,10) NOT NULL,
  `service_total` decimal(25,10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_coordinator` (`sales_coordinator`),
  KEY `memo_number` (`memo_number`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_sale_orders`
--

LOCK TABLES `invoice_sale_orders` WRITE;
/*!40000 ALTER TABLE `invoice_sale_orders` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_sale_orders` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_sale_orders` with 0 row(s)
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
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `rate` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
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
-- Table structure for table `invoice_sale_service_process_status`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_sale_service_process_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `user_id` varchar(100) NOT NULL DEFAULT '',
  `sale_service_id` int(11) NOT NULL,
  `status_id` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_sale_service_process_status`
--

LOCK TABLES `invoice_sale_service_process_status` WRITE;
/*!40000 ALTER TABLE `invoice_sale_service_process_status` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_sale_service_process_status` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_sale_service_process_status` with 0 row(s)
--

--
-- Table structure for table `invoice_sale_services`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_sale_services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `service_id` int(11) NOT NULL,
  `cost` decimal(25,10) NOT NULL,
  `last_status_id` int(11) NOT NULL,
  `last_processor_id` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `document_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_sale_services`
--

LOCK TABLES `invoice_sale_services` WRITE;
/*!40000 ALTER TABLE `invoice_sale_services` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `invoice_sale_services` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `invoice_sale_services` with 0 row(s)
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
  `adjustment_discount` decimal(25,10) NOT NULL,
  `service_total` decimal(25,10) NOT NULL,
  `shipping_address` text NOT NULL,
  `courier_id` int(11) NOT NULL,
  `courier_area` int(11) NOT NULL,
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
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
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
-- Table structure for table `item_batches`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item_batches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `batch` varchar(250) NOT NULL DEFAULT '',
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_batches`
--

LOCK TABLES `item_batches` WRITE;
/*!40000 ALTER TABLE `item_batches` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `item_batches` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `item_batches` with 0 row(s)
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
-- Table structure for table `item_inventory_types`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item_inventory_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` varchar(100) NOT NULL DEFAULT '',
  `inventory_type_id` varchar(250) NOT NULL DEFAULT '',
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_inventory_types`
--

LOCK TABLES `item_inventory_types` WRITE;
/*!40000 ALTER TABLE `item_inventory_types` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `item_inventory_types` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `item_inventory_types` with 0 row(s)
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_racks`
--

LOCK TABLES `item_racks` WRITE;
/*!40000 ALTER TABLE `item_racks` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `item_racks` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `item_racks` with 0 row(s)
--

--
-- Table structure for table `item_reviews`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item_reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `review` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_id` (`document_id`) USING BTREE,
  KEY `branch_item_id` (`branch_item_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_reviews`
--

LOCK TABLES `item_reviews` WRITE;
/*!40000 ALTER TABLE `item_reviews` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `item_reviews` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `item_reviews` with 0 row(s)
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_sizes`
--

LOCK TABLES `item_sizes` WRITE;
/*!40000 ALTER TABLE `item_sizes` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `item_sizes` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `item_sizes` with 0 row(s)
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
-- Table structure for table `item_stock_alerts`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `item_stock_alerts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `min` double NOT NULL,
  `max` double NOT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_item_id` (`branch_item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_stock_alerts`
--

LOCK TABLES `item_stock_alerts` WRITE;
/*!40000 ALTER TABLE `item_stock_alerts` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `item_stock_alerts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `item_stock_alerts` with 0 row(s)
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `item_units`
--

LOCK TABLES `item_units` WRITE;
/*!40000 ALTER TABLE `item_units` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `item_units` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `item_units` with 0 row(s)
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
  `rack_id` varchar(250) NOT NULL,
  `expire_day` int(11) NOT NULL,
  `weight_per_unit` double NOT NULL,
  `short_description` text NOT NULL,
  `description` text NOT NULL,
  `video` text NOT NULL,
  `url_name` varchar(250) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`),
  KEY `code` (`code`),
  KEY `barcode` (`barcode`),
  KEY `model_number` (`model_number`),
  KEY `brand` (`brand_id`),
  KEY `category_id` (`category_id`),
  KEY `member_id` (`member_id`),
  KEY `style` (`style`),
  KEY `rack_id` (`rack_id`),
  KEY `url_name` (`url_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `items`
--

LOCK TABLES `items` WRITE;
/*!40000 ALTER TABLE `items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `items` with 0 row(s)
--

--
-- Table structure for table `last_updates`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `last_updates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(250) NOT NULL DEFAULT '',
  `type_option` varchar(250) NOT NULL DEFAULT '',
  `value` text NOT NULL,
  `user_id` varchar(250) NOT NULL DEFAULT '',
  `device` varchar(250) NOT NULL DEFAULT '',
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `type` (`type`),
  KEY `option` (`type_option`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=116207 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `last_updates`
--

LOCK TABLES `last_updates` WRITE;
/*!40000 ALTER TABLE `last_updates` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `last_updates` VALUES (1,'system_designer','user_id','4','0','0','2019-09-12 21:23:48'),(2,'system_designer','member_id','4','0','0','2019-09-12 21:23:49'),(115991,'system_designer','user_id','4','11','1','2022-07-08 23:25:51'),(115992,'system_designer','member_id','4','11','1','2022-07-08 23:25:51'),(116174,'delivery_center','user_id','1','11','1','2022-12-07 08:28:57'),(116175,'delivery_center','member_id','1','11','1','2022-12-07 08:28:57'),(116176,'customer','user_id','2','11','1','2022-12-07 08:35:21'),(116177,'customer','member_id','2','11','1','2022-12-07 08:35:21'),(116204,'document','user_id','16','','','2022-12-07 15:32:23'),(116205,'529','member_id','8','','','2022-12-07 15:32:23'),(116206,'722','member_id','8','','','2022-12-07 15:32:23');
/*!40000 ALTER TABLE `last_updates` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `last_updates` with 11 row(s)
--

--
-- Table structure for table `manufacture_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_row_id` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL,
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
-- Table structure for table `manufacture_pipeline_to_finish_goods`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_pipeline_to_finish_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `issue_date` date NOT NULL,
  `note` text NOT NULL,
  `memo_number` varchar(250) NOT NULL DEFAULT '',
  `grand_total` decimal(25,10) NOT NULL,
  `material_grand_total` decimal(25,10) NOT NULL,
  `batch` varchar(250) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_pipeline_to_finish_goods`
--

LOCK TABLES `manufacture_pipeline_to_finish_goods` WRITE;
/*!40000 ALTER TABLE `manufacture_pipeline_to_finish_goods` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_pipeline_to_finish_goods` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_pipeline_to_finish_goods` with 0 row(s)
--

--
-- Table structure for table `manufacture_pipeline_to_finish_goods_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_pipeline_to_finish_goods_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `rate` decimal(25,10) NOT NULL,
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_pipeline_to_finish_goods_items`
--

LOCK TABLES `manufacture_pipeline_to_finish_goods_items` WRITE;
/*!40000 ALTER TABLE `manufacture_pipeline_to_finish_goods_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_pipeline_to_finish_goods_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_pipeline_to_finish_goods_items` with 0 row(s)
--

--
-- Table structure for table `manufacture_pipeline_to_finish_goods_material_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_pipeline_to_finish_goods_material_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `rate` decimal(25,10) NOT NULL,
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_pipeline_to_finish_goods_material_items`
--

LOCK TABLES `manufacture_pipeline_to_finish_goods_material_items` WRITE;
/*!40000 ALTER TABLE `manufacture_pipeline_to_finish_goods_material_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_pipeline_to_finish_goods_material_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_pipeline_to_finish_goods_material_items` with 0 row(s)
--

--
-- Table structure for table `manufacture_raw_to_finish_goods`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_raw_to_finish_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `issue_date` date NOT NULL,
  `note` text NOT NULL,
  `memo_number` varchar(250) NOT NULL DEFAULT '',
  `grand_total` decimal(25,10) NOT NULL,
  `material_grand_total` decimal(25,10) NOT NULL,
  `batch` varchar(250) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_raw_to_finish_goods`
--

LOCK TABLES `manufacture_raw_to_finish_goods` WRITE;
/*!40000 ALTER TABLE `manufacture_raw_to_finish_goods` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_raw_to_finish_goods` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_raw_to_finish_goods` with 0 row(s)
--

--
-- Table structure for table `manufacture_raw_to_finish_goods_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_raw_to_finish_goods_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `rate` decimal(25,10) NOT NULL,
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_raw_to_finish_goods_items`
--

LOCK TABLES `manufacture_raw_to_finish_goods_items` WRITE;
/*!40000 ALTER TABLE `manufacture_raw_to_finish_goods_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_raw_to_finish_goods_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_raw_to_finish_goods_items` with 0 row(s)
--

--
-- Table structure for table `manufacture_raw_to_finish_goods_material_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_raw_to_finish_goods_material_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `rate` decimal(25,10) NOT NULL,
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_raw_to_finish_goods_material_items`
--

LOCK TABLES `manufacture_raw_to_finish_goods_material_items` WRITE;
/*!40000 ALTER TABLE `manufacture_raw_to_finish_goods_material_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_raw_to_finish_goods_material_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_raw_to_finish_goods_material_items` with 0 row(s)
--

--
-- Table structure for table `manufacture_raw_to_pipeline_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_raw_to_pipeline_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `rate` decimal(25,10) NOT NULL,
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_raw_to_pipeline_items`
--

LOCK TABLES `manufacture_raw_to_pipeline_items` WRITE;
/*!40000 ALTER TABLE `manufacture_raw_to_pipeline_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_raw_to_pipeline_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_raw_to_pipeline_items` with 0 row(s)
--

--
-- Table structure for table `manufacture_raw_to_pipeline_material_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_raw_to_pipeline_material_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `rate` decimal(25,10) NOT NULL,
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_raw_to_pipeline_material_items`
--

LOCK TABLES `manufacture_raw_to_pipeline_material_items` WRITE;
/*!40000 ALTER TABLE `manufacture_raw_to_pipeline_material_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_raw_to_pipeline_material_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_raw_to_pipeline_material_items` with 0 row(s)
--

--
-- Table structure for table `manufacture_raw_to_pipelines`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_raw_to_pipelines` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `issue_date` date NOT NULL,
  `note` text NOT NULL,
  `memo_number` varchar(250) NOT NULL DEFAULT '',
  `grand_total` decimal(25,10) NOT NULL,
  `material_grand_total` decimal(25,10) NOT NULL,
  `batch` varchar(250) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_raw_to_pipelines`
--

LOCK TABLES `manufacture_raw_to_pipelines` WRITE;
/*!40000 ALTER TABLE `manufacture_raw_to_pipelines` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_raw_to_pipelines` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_raw_to_pipelines` with 0 row(s)
--

--
-- Table structure for table `manufacture_refurbished_to_finish_goods`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_refurbished_to_finish_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `issue_date` date NOT NULL,
  `note` text NOT NULL,
  `memo_number` varchar(250) NOT NULL DEFAULT '',
  `grand_total` decimal(25,10) NOT NULL,
  `material_grand_total` decimal(25,10) NOT NULL,
  `batch` varchar(250) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_refurbished_to_finish_goods`
--

LOCK TABLES `manufacture_refurbished_to_finish_goods` WRITE;
/*!40000 ALTER TABLE `manufacture_refurbished_to_finish_goods` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_refurbished_to_finish_goods` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_refurbished_to_finish_goods` with 0 row(s)
--

--
-- Table structure for table `manufacture_refurbished_to_finish_goods_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_refurbished_to_finish_goods_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `rate` decimal(25,10) NOT NULL,
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_refurbished_to_finish_goods_items`
--

LOCK TABLES `manufacture_refurbished_to_finish_goods_items` WRITE;
/*!40000 ALTER TABLE `manufacture_refurbished_to_finish_goods_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_refurbished_to_finish_goods_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_refurbished_to_finish_goods_items` with 0 row(s)
--

--
-- Table structure for table `manufacture_refurbished_to_finish_goods_material_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_refurbished_to_finish_goods_material_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `document_id` varchar(250) DEFAULT NULL,
  `branch_item_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_size_id` varchar(100) NOT NULL DEFAULT '',
  `branch_item_inventory_type_id` varchar(100) NOT NULL DEFAULT '',
  `combined_stock_id` varchar(100) NOT NULL DEFAULT '',
  `rate` decimal(25,10) NOT NULL,
  `quantity` decimal(25,10) NOT NULL,
  `flat_quantity` decimal(25,10) NOT NULL,
  `line_total` decimal(25,10) NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `expire_date` date NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_refurbished_to_finish_goods_material_items`
--

LOCK TABLES `manufacture_refurbished_to_finish_goods_material_items` WRITE;
/*!40000 ALTER TABLE `manufacture_refurbished_to_finish_goods_material_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_refurbished_to_finish_goods_material_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_refurbished_to_finish_goods_material_items` with 0 row(s)
--

--
-- Table structure for table `manufacture_template_finish_goods`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_template_finish_goods` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `template_row_id` int(11) NOT NULL,
  `item_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `size_id` int(11) NOT NULL,
  `unit_id` int(11) NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `template_row_id` (`template_row_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_template_finish_goods`
--

LOCK TABLES `manufacture_template_finish_goods` WRITE;
/*!40000 ALTER TABLE `manufacture_template_finish_goods` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_template_finish_goods` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_template_finish_goods` with 0 row(s)
--

--
-- Table structure for table `manufacture_template_pipeline_items`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_template_pipeline_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `template_row_id` int(11) NOT NULL,
  `item_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `size_id` int(11) NOT NULL,
  `unit_id` int(11) NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `template_row_id` (`template_row_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_template_pipeline_items`
--

LOCK TABLES `manufacture_template_pipeline_items` WRITE;
/*!40000 ALTER TABLE `manufacture_template_pipeline_items` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_template_pipeline_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_template_pipeline_items` with 0 row(s)
--

--
-- Table structure for table `manufacture_template_raw_materials`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_template_raw_materials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `template_row_id` int(11) NOT NULL,
  `item_id` varchar(100) NOT NULL DEFAULT '',
  `quantity` decimal(25,10) NOT NULL,
  `size_id` int(11) NOT NULL,
  `unit_id` int(11) NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `template_row_id` (`template_row_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_template_raw_materials`
--

LOCK TABLES `manufacture_template_raw_materials` WRITE;
/*!40000 ALTER TABLE `manufacture_template_raw_materials` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_template_raw_materials` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_template_raw_materials` with 0 row(s)
--

--
-- Table structure for table `manufacture_templates`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `manufacture_templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `job_title` varchar(250) NOT NULL DEFAULT '',
  `template_id` varchar(250) NOT NULL DEFAULT '',
  `pipeline_processing` int(11) NOT NULL,
  `note` text NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `template_id` (`template_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `manufacture_templates`
--

LOCK TABLES `manufacture_templates` WRITE;
/*!40000 ALTER TABLE `manufacture_templates` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `manufacture_templates` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `manufacture_templates` with 0 row(s)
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
-- Table structure for table `message_queue`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `message_queue` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `receiver_id` varchar(250) NOT NULL,
  `message` text NOT NULL,
  `time` datetime NOT NULL,
  `expire_time` datetime NOT NULL,
  `receiver_type` varchar(100) NOT NULL,
  `active` int(11) NOT NULL,
  `mobile` varchar(250) NOT NULL,
  `institute_id` varchar(250) NOT NULL,
  `freeze` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `time` (`time`),
  KEY `expire_time` (`expire_time`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `message_queue`
--

LOCK TABLES `message_queue` WRITE;
/*!40000 ALTER TABLE `message_queue` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `message_queue` VALUES (1,'','customer_registration','2022-12-07 08:35:22','2022-12-07 08:37:22','',0,'01638113335','',0),(2,'','Your payment amount  of 100 and net payable amount 0 done at 7 Dec, 2022 3:32 PM . you can check http://accounting-inventory.com/receipt/collection_from_customer_money_receipt/009000000000200000000000000000000000000000000000000000000000000022','2022-12-07 15:32:24','2022-12-07 15:34:24','',0,'01638113335','',0),(3,'','Your payment amount  of 100 and net payable amount 0 done at 7 Dec, 2022 3:39 PM . you can check http://accounting-inventory.com/receipt/collection_from_customer_money_receipt/009000000000400000000000000000000000000000000000000000000000000022','2022-12-07 15:39:04','2022-12-07 15:41:04','',0,'01638113335','',0),(4,'','customer_registration','2022-12-07 19:18:09','2022-12-07 19:20:09','',0,'017705570824444','',0);
/*!40000 ALTER TABLE `message_queue` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `message_queue` with 4 row(s)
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
-- Table structure for table `patient_therapy_schedules`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `patient_therapy_schedules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(100) NOT NULL DEFAULT '',
  `date` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `patient_therapy_schedules`
--

LOCK TABLES `patient_therapy_schedules` WRITE;
/*!40000 ALTER TABLE `patient_therapy_schedules` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `patient_therapy_schedules` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `patient_therapy_schedules` with 0 row(s)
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
  `response_url` text NOT NULL,
  `image` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `document_row_id` (`document_id`),
  KEY `bank_id` (`bank_id`),
  KEY `document_id_of` (`document_id_of`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `payments` VALUES (1,'','009000000000800000000000000000000000000000000000000000000000000022','009000000000700000000000000000000000000000000000000000000000000029','51',100.0000000000,'2022-12-07','dfdf','',0,'2022-12-07 15:43:02','',NULL,1,'http://localhost/api/customer/CustomerInvoicePackageAdd.php?customer_id=41&package_id=3','https://cdn.digitcare.click/static/app/assets/img/default/profile.png'),(2,'','009000000001000000000000000000000000000000000000000000000000000022','009000000000900000000000000000000000000000000000000000000000000029','51',100.0000000000,'2022-12-07','ffg','',0,'2022-12-07 15:47:16','',NULL,1,'http://localhost/api/customer/CustomerInvoicePackageAdd.php?customer_id=41&package_id=3','https://cdn.digitcare.click/static/app/assets/img/default/profile.png'),(3,'','009000000001200000000000000000000000000000000000000000000000000022','009000000001100000000000000000000000000000000000000000000000000029','51',100.0000000000,'2022-12-08','dfdf','',0,'2022-12-08 06:57:06','',NULL,1,'http://localhost/api/customer/CustomerInvoicePackageAdd.php?customer_id=41&package_id=3',''),(4,'012000000000100000000110000000001000000000000000000000000000000000','009000000001400000000000000000000000000000000000000000000000000022','009000000001300000000000000000000000000000000000000000000000000029','51',100.0000000000,'2022-12-08','asdsa','',0,'2022-12-08 06:59:05','',NULL,1,'http://localhost/api/customer/CustomerInvoicePackageAdd.php?customer_id=41&package_id=3',''),(5,'012000000000100000000110000000001000000000000000000000000000000000','009000000001600000000000000000000000000000000000000000000000000022','009000000001500000000000000000000000000000000000000000000000000029','51',100.0000000000,'2022-12-08','fgfg','',0,'2022-12-08 07:16:50','',NULL,1,'http://localhost/api/customer/CustomerInvoicePackageAdd.php?customer_id=41&package_id=3','https://cdn.digitcare.click/web/uploads/media/images/2022/12/08/payment_proof_image63913afc746e4.webp');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `payments` with 5 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `primary_accounts`
--

LOCK TABLES `primary_accounts` WRITE;
/*!40000 ALTER TABLE `primary_accounts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `primary_accounts` VALUES (1,1,'Assets','','','2022-02-16 11:44:32',1),(2,1,'LIABILITIES','','','2022-02-16 11:49:08',1),(3,1,'EQUITY','','','2022-02-16 11:52:08',1),(4,1,'INCOME','','','2022-02-16 11:53:17',1),(5,1,'EXPENSE','','','2022-02-16 11:55:29',1),(6,2,'Assets','','','2022-02-16 11:59:39',1);
/*!40000 ALTER TABLE `primary_accounts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `primary_accounts` with 6 row(s)
--

--
-- Table structure for table `product_section_blocks`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_section_blocks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `section_id` varchar(250) DEFAULT NULL,
  `name` varchar(250) DEFAULT NULL,
  `block_type` varchar(250) DEFAULT NULL,
  `description` varchar(250) DEFAULT NULL COMMENT 'its will be item id also',
  `image` text,
  `link` text,
  `button_text` varchar(250) NOT NULL DEFAULT '',
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `priority` int(11) NOT NULL,
  `additional` varchar(250) DEFAULT NULL COMMENT 'it will be branch id',
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `description` (`description`),
  KEY `section_id` (`section_id`),
  KEY `additional_info` (`additional`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_section_blocks`
--

LOCK TABLES `product_section_blocks` WRITE;
/*!40000 ALTER TABLE `product_section_blocks` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `product_section_blocks` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `product_section_blocks` with 0 row(s)
--

--
-- Table structure for table `product_sections`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_sections` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `layout_type` varchar(250) DEFAULT NULL,
  `block_per_line` double NOT NULL,
  `name` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `priority` int(11) NOT NULL,
  `small_device_width` int(11) NOT NULL,
  `medium_device_width` int(11) NOT NULL,
  `large_device_width` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_sections`
--

LOCK TABLES `product_sections` WRITE;
/*!40000 ALTER TABLE `product_sections` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `product_sections` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `product_sections` with 0 row(s)
--

--
-- Table structure for table `profile_tags`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profile_tags` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(100) NOT NULL,
  `tag_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profile_tags`
--

LOCK TABLES `profile_tags` WRITE;
/*!40000 ALTER TABLE `profile_tags` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `profile_tags` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `profile_tags` with 0 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=125 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profiles`
--

LOCK TABLES `profiles` WRITE;
/*!40000 ALTER TABLE `profiles` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `profiles` VALUES (11,'000000000000400000000000000000000000000000000000000000000000000000','S4','01770557082','dfgdffgdfg@gmail.co','System designer1','https://cdn.digitcare.click/0/uploads/media/images/2022/10/07/system_designerprofile633f6cd0623b7.webp','325588ee3b9b45f3a61424525082c1f7','system_designer',1),(81,'000000000000100000000110000000001000000000000000000000000000000000','S1111','01719883366','shayaduzzaman@yahoo.com','Shayaduzzaman','https://cdn.digitcare.click/static/app/assets/img/default/profile.png','3021ef3655db0b6538368f5e3935f7a0','system_designer',2),(82,'000000000000200000000110000000001000000000000000000000000000000000','S1112','01975581141','website.page71@gmail.com','Md. Rabiul islam','https://cdn.digitcare.click/static/app/assets/img/default/profile.png','a3afc760e480c5e10999087addbe5030','system_designer',2),(86,'000000000000300000000110000000001000000000000000000000000000000000','S1113','01719883366','shayaduzzaman@yahoo.com','Shayaduzzaman','https://cdn.digitcare.click/static/app/assets/img/default/profile.png','183b9eed947d1475723281b842621718','system_designer',1),(87,'000000000000400000000110000000001000000000000000000000000000000000','S1114','01975581141','website.page71@gmail.com','Md. Rabiul islam','https://cdn.digitcare.click/static/app/assets/img/default/profile.png','40e13f282d3ae24e1b1634f2693fdd3d','system_designer',1),(123,'012000000000100000000110000000001000000000000000000000000000000000','CR1111','01638113335','','Customer 1','https://cdn.digitcare.click/static/app/assets/img/default/profile.png','325588ee3b9b45f3a61424525082c1f7','customer',1),(124,'012000000000200000000000000000000000000000000000000000000000000000','CR2','017705570824444','','Company5','https://cdn.digitcare.click/static/app/assets/img/default/profile.png','10a2cacf5e5ef9bf21354093a18f9776','customer',1);
/*!40000 ALTER TABLE `profiles` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `profiles` with 7 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receipt_items`
--

LOCK TABLES `receipt_items` WRITE;
/*!40000 ALTER TABLE `receipt_items` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `receipt_items` VALUES (1,'009000000000700000000000000000000000000000000000000000000000000029',120,100.0000000000),(2,'009000000000900000000000000000000000000000000000000000000000000029',120,100.0000000000),(4,'009000000001100000000000000000000000000000000000000000000000000029',120,100.0000000000),(5,'009000000001300000000000000000000000000000000000000000000000000029',120,100.0000000000),(6,'009000000001500000000000000000000000000000000000000000000000000029',120,100.0000000000);
/*!40000 ALTER TABLE `receipt_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `receipt_items` with 5 row(s)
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
  `reference_profile_id` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `document_row_id` (`document_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `receipts`
--

LOCK TABLES `receipts` WRITE;
/*!40000 ALTER TABLE `receipts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `receipts` VALUES (1,'009000000000700000000000000000000000000000000000000000000000000029',100.0000000000,100.0000000000,100.0000000000,'2022-12-07','','',0,NULL,'',''),(2,'009000000000900000000000000000000000000000000000000000000000000029',100.0000000000,100.0000000000,100.0000000000,'2022-12-07','','',0,NULL,'',''),(4,'009000000001100000000000000000000000000000000000000000000000000029',100.0000000000,100.0000000000,0.0000000000,'2022-12-08','','',1,NULL,'',''),(5,'009000000001300000000000000000000000000000000000000000000000000029',100.0000000000,100.0000000000,0.0000000000,'2022-12-08','','',1,NULL,'',''),(6,'009000000001500000000000000000000000000000000000000000000000000029',100.0000000000,100.0000000000,0.0000000000,'2022-12-08','','',1,NULL,'','');
/*!40000 ALTER TABLE `receipts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `receipts` with 5 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=139 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `routed_history`
--

LOCK TABLES `routed_history` WRITE;
/*!40000 ALTER TABLE `routed_history` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `routed_history` VALUES (1,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:28:37',1),(2,'branches/delivery_center','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:28:43',1),(3,'add-branch/delivery_center','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:28:45',1),(4,'branches/delivery_center','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:28:57',1),(5,'branches/delivery_center','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:29:02',1),(6,'business-categories','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:29:23',1),(7,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:29:30',1),(8,'accounts-mask/1','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:29:33',1),(9,'voucher-accounts-mask/1','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:29:51',1),(10,'voucher-accounts-mask/1','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:34:30',1),(11,'customers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:34:54',1),(12,'add-customer','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:34:56',1),(13,'customers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:35:22',1),(14,'customers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:35:34',1),(15,'customers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:37:40',1),(16,'customers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:37:44',1),(17,'customers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:39:23',1),(18,'services','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:47:38',1),(19,'services','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 08:47:51',1),(20,'services','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 09:04:37',1),(21,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 09:04:44',1),(22,'customers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 09:05:19',1),(23,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 09:06:23',1),(24,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 09:06:54',1),(25,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 09:07:30',1),(26,'services','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 09:08:14',1),(27,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 09:08:18',1),(28,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 09:09:08',1),(29,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 09:09:33',1),(30,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 09:09:55',1),(31,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 10:05:54',1),(32,'business-categories','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 10:30:05',1),(33,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 10:30:09',1),(34,'business-categories','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 10:49:02',1),(35,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 10:49:03',1),(36,'business-categories','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 10:49:05',1),(37,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 10:49:07',1),(38,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 11:02:48',1),(39,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 11:03:54',1),(40,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:00:01',1),(41,'receipt/collection_from_customer','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:00:06',1),(42,'receipt/collection_from_customer','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:32:39',1),(43,'receipt/collection_from_customer','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:40:04',1),(44,'receipt/collection_from_customer','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:42:18',1),(45,'customers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:42:40',1),(46,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:42:44',1),(47,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:43:05',1),(48,'receipt/collection_from_customer','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:43:11',1),(49,'payment-reconciliations','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:43:22',1),(50,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:44:58',1),(51,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:46:16',1),(52,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:46:55',1),(53,'route-history-report','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:47:24',1),(54,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:47:25',1),(55,'receipt/collection_from_customer','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:47:39',1),(56,'payment-reconciliations','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:47:42',1),(57,'route-history-report','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:47:51',1),(58,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:47:52',1),(59,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:49:26',1),(60,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 15:51:06',1),(61,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 16:17:43',1),(62,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 16:18:14',1),(63,'customers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 19:18:24',1),(64,'customers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 19:21:41',1),(65,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 19:22:25',1),(66,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 21:03:27',1),(67,'chart-of-accounts','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 21:03:50',1),(68,'chart-of-accounts/1','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 21:03:50',1),(69,'settings','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 21:33:29',1),(70,'settings','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 21:33:32',1),(71,'settings','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 21:34:58',1),(72,'settings','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 21:35:09',1),(73,'settings','000000000000400000000000000000000000000000000000000000000000000000','2022-12-07 21:36:27',1),(74,'settings','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:22:35',1),(75,'payment-reconciliations','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:33:22',1),(76,'payment-reconciliations','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:42:02',1),(77,'customers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:42:33',1),(78,'customer/CR2','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:42:38',1),(79,'customers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:42:40',1),(80,'customer/CR1111','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:42:42',1),(81,'customer/CR1111','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:42:48',1),(82,'customers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:43:02',1),(83,'customer/CR1111','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:43:06',1),(84,'customer/CR1111','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:45:37',1),(85,'customer/CR1111','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:45:43',1),(86,'customer/CR1111','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:45:47',1),(87,'edit-customer/012000000000100000000110000000001000000000000000000000000000000000','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:46:57',1),(88,'customer/CR1111','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:47:03',1),(89,'customers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:47:03',1),(90,'home','012000000000100000000110000000001000000000000000000000000000000000','2022-12-08 06:47:09',1),(91,'shopping','012000000000100000000110000000001000000000000000000000000000000000','2022-12-08 06:47:09',1),(92,'profile/CR1111','012000000000100000000110000000001000000000000000000000000000000000','2022-12-08 06:47:11',1),(93,'customer/CR1111','012000000000100000000110000000001000000000000000000000000000000000','2022-12-08 06:47:11',1),(94,'customer/CR1111','012000000000100000000110000000001000000000000000000000000000000000','2022-12-08 06:47:17',1),(95,'profile/CR1111','012000000000100000000110000000001000000000000000000000000000000000','2022-12-08 06:47:20',1),(96,'customer/CR1111','012000000000100000000110000000001000000000000000000000000000000000','2022-12-08 06:47:21',1),(97,'profile/CR1111','012000000000100000000110000000001000000000000000000000000000000000','2022-12-08 06:47:24',1),(98,'customer/CR1111','012000000000100000000110000000001000000000000000000000000000000000','2022-12-08 06:47:24',1),(99,'profile/CR1111','012000000000100000000110000000001000000000000000000000000000000000','2022-12-08 06:47:27',1),(100,'customer/CR1111','012000000000100000000110000000001000000000000000000000000000000000','2022-12-08 06:47:28',1),(101,'customer/CR2','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:47:39',1),(102,'customer/CR2','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:50:14',1),(103,'edit-customer/012000000000200000000000000000000000000000000000000000000000000000','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:50:18',1),(104,'customer/CR2','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:50:20',1),(105,'customer/CR2','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:50:24',1),(106,'customer/CR1111','012000000000100000000110000000001000000000000000000000000000000000','2022-12-08 06:50:35',1),(107,'payment-reconciliations','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:50:59',1),(108,'settings','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:56:09',1),(109,'settings','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:56:25',1),(110,'app-activation','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:56:34',1),(111,'payment-reconciliations','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 06:57:19',1),(112,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-12-08 07:17:18',1),(113,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 10:54:44',1),(114,'payment-reconciliations','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 10:54:50',1),(115,'payment-reconciliations','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 10:55:20',1),(116,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 10:59:29',1),(117,'handlers/admin','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:39:41',1),(118,'add-controller/admin','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:44:17',1),(119,'items','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:44:54',1),(120,'add-item','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:45:09',1),(121,'invoice/sale','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:45:45',1),(122,'bill/purchase','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:46:16',1),(123,'receipt/payment','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:46:32',1),(124,'courier-pricing-rules','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:46:55',1),(125,'couriers','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:47:49',1),(126,'product-sections','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:48:14',1),(127,'sliders','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:48:36',1),(128,'dynamic-page-manager','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:48:55',1),(129,'footer-sections','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:49:17',1),(130,'ecommerce-other-settings','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:49:38',1),(131,'handlers/admin','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:51:07',1),(132,'add-controller/admin','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:51:11',1),(133,'settings','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:51:55',1),(134,'settings','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 11:57:42',1),(135,'ecommerce-other-settings','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 12:02:33',1),(136,'shopping','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 12:02:39',1),(137,'shopping','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 12:07:20',1),(138,'initiate','000000000000400000000000000000000000000000000000000000000000000000','2022-12-11 12:07:58',1);
/*!40000 ALTER TABLE `routed_history` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `routed_history` with 138 row(s)
--

--
-- Table structure for table `sale_representative_distributors`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sale_representative_distributors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(100) NOT NULL,
  `distributor_id` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sale_representative_distributors`
--

LOCK TABLES `sale_representative_distributors` WRITE;
/*!40000 ALTER TABLE `sale_representative_distributors` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `sale_representative_distributors` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `sale_representative_distributors` with 0 row(s)
--

--
-- Table structure for table `sale_representatives`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sale_representatives` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(70) NOT NULL DEFAULT '',
  `second_contact` varchar(20) NOT NULL DEFAULT '',
  `joining_date` date NOT NULL,
  `basic_salary` decimal(25,10) NOT NULL,
  `designation` int(11) NOT NULL,
  `blood_group` int(11) NOT NULL,
  `address` text NOT NULL,
  `active` int(11) NOT NULL,
  `nid` text NOT NULL,
  `signature` text NOT NULL,
  `login_schedule_switch` int(11) NOT NULL,
  `signature_switch` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `login_schedule` text NOT NULL,
  `last_active_time` datetime NOT NULL,
  `last_latitude` varchar(100) NOT NULL DEFAULT '0',
  `last_longitude` varchar(100) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `last_active_time` (`last_active_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sale_representatives`
--

LOCK TABLES `sale_representatives` WRITE;
/*!40000 ALTER TABLE `sale_representatives` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `sale_representatives` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `sale_representatives` with 0 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `secondary_accounts`
--

LOCK TABLES `secondary_accounts` WRITE;
/*!40000 ALTER TABLE `secondary_accounts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `secondary_accounts` VALUES (1,1,1,'Cash and Bank','','','2022-02-16 11:44:45',1),(2,1,1,'Expected Payments from Customers','','','2022-02-16 11:45:11',1),(3,1,1,'Inventory','','','2022-02-16 11:45:32',1),(4,1,1,'Property, Plant, Equipment','','','2022-02-16 11:45:54',1),(5,1,1,'Depreciation and Amortization','','','2022-02-16 11:46:13',1),(6,1,1,'Other Short-Term Asset','','','2022-02-16 11:46:36',1),(7,1,1,'Other Long-Term Asset','','','2022-02-16 11:47:01',1),(8,1,1,'Investments','','','2022-02-16 11:47:26',1),(9,1,1,'Opening balance','','','2022-02-16 11:47:46',2),(10,1,1,'Assets Transfer','','','2022-02-16 11:48:28',1),(11,2,1,'Loan','','','2022-02-16 11:49:21',1),(12,2,1,'Expected Payments to Supplier','','','2022-02-16 11:49:40',1),(13,2,1,'Sales Taxes','','','2022-02-16 11:50:06',1),(14,2,1,'Other Short-Term Liability','','','2022-02-16 11:50:25',1),(15,2,1,'Other Long-Term Liability','','','2022-02-16 11:51:21',1),(16,2,1,'Opening balance','','','2022-02-16 11:51:43',1),(17,3,1,'Business Owner Contribution and Drawing','','','2022-02-16 11:52:20',1),(18,3,1,'Retained Earnings','','','2022-02-16 11:52:38',1),(19,3,1,'INCOME','','','2022-02-16 11:52:58',2),(20,4,1,'Income','','','2022-02-16 11:53:32',1),(21,4,1,'Discount','','','2022-02-16 11:53:49',1),(22,4,1,'Other Income','','','2022-02-16 11:54:07',1),(23,4,1,'Gain On','','','2022-02-16 11:54:26',1),(24,4,1,'Operating income','','','2022-02-16 11:55:08',1),(25,5,1,'System Expense','','','2022-02-16 11:55:40',1),(26,5,1,'Cost of Goods Sold','','','2022-02-16 11:56:16',1),(27,5,1,'Payroll Expense','','','2022-02-16 11:56:36',1),(28,5,1,'Other expense','','','2022-02-16 11:56:53',1),(29,5,1,'Loss On','','','2022-02-16 11:57:11',1),(30,5,1,'Discount','','','2022-02-16 11:57:41',1),(31,5,1,'Purchase','','','2022-02-16 11:58:02',1),(32,5,1,'Operating Expense','','','2022-02-16 11:58:22',1),(33,6,2,'Stock','','','2022-02-16 11:59:49',1),(34,2,1,'Return','','','2022-03-02 13:05:54',2),(35,5,1,'Return','','','2022-03-02 13:15:40',2),(36,4,1,'Bulk collection','','','2022-03-05 15:43:40',2),(37,5,1,'Bulk payment','','','2022-03-05 15:44:06',2),(38,1,1,'Bulk collection','','','2022-03-05 16:01:30',1),(39,2,1,'Bulk payment','','','2022-03-05 16:14:05',1),(40,2,1,'Receive','','','2022-06-13 16:58:25',1),(41,1,1,'Sale bulk collection adjustment','','','2022-06-24 11:29:50',1),(42,5,1,'Purchase bulk payment adjustment','','','2022-06-24 11:31:18',2),(43,1,1,'Assets manufacture','','','2022-06-24 11:33:29',1),(44,3,1,'Equity manufacture','','','2022-06-24 11:34:31',1),(45,2,1,'Purchase bulk payment adjustment','','','2022-06-24 11:51:14',1);
/*!40000 ALTER TABLE `secondary_accounts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `secondary_accounts` with 45 row(s)
--

--
-- Table structure for table `service_process_status`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `service_process_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `service_id` int(11) NOT NULL,
  `status_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_process_status`
--

LOCK TABLES `service_process_status` WRITE;
/*!40000 ALTER TABLE `service_process_status` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `service_process_status` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `service_process_status` with 0 row(s)
--

--
-- Table structure for table `services`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `cost` decimal(25,10) NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`)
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
  `type` varchar(250) DEFAULT '',
  `type_option` varchar(250) DEFAULT '',
  `value` text,
  `user_id` varchar(250) DEFAULT '',
  `device` varchar(250) DEFAULT '',
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `type` (`type`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=630 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `settings` VALUES (2,'software_multiple_branch','','1','','','2019-09-22 13:54:44'),(4,'software_invoice_bill_options','','{\"vat\":1,\"vat_type\":\"invoice\"}','','','2019-09-22 18:59:21'),(10,'software_document_authorization','','{\"cash_sale\":0,\"sale_return\":0,\"cash_bill\":0,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"collection\":0,\"payment\":0,\"service\":0}','','','2019-09-23 12:06:49'),(13,'software_about_page_seo','','{\"title\":\"Heeshab software\",\"content\":\"specific content not ready at this time.\",\"keywords\":\"heeshab,software,others\",\"image\":\"media\\/images\\/2021\\/11\\/07\\/about_page_seo61874e46c6771.jpg\"}','','','2019-10-02 09:19:01'),(14,'software_about_page_rsc','','{\"first_line\":\"\\u0995\\u09cd\\u09b7\\u09c1\\u09a6\\u09cd\\u09b0 \\u0993 \\u09ae\\u09be\\u099d\\u09be\\u09b0\\u09bf \\u09aa\\u09cd\\u09b0\\u09a4\\u09bf\\u09b7\\u09cd\\u09a0\\u09be\\u09a8\\u09c7\\u09b0 \",\"second_line\":\"\\u099c\\u09a8\\u09cd\\u09af \\u09b8\\u09ae\\u09cd\\u09aa\\u09c1\\u09b0\\u09cd\\u09a8 \\u09b8\\u09ab\\u09cd\\u099f\\u0993\\u09df\\u09cd\\u09af\\u09be\\u09b0\",\"third_line\":\"\\u0986\\u099c\\u09c0\\u09ac\\u09a8 \\u09ab\\u09cd\\u09b0\\u09bf \\u09ac\\u09cd\\u09af\\u09ac\\u09b9\\u09be\\u09b0 \\u0995\\u09b0\\u09c1\\u09a8\",\"third_line_icon\":\"help_outline\",\"third_line_icon_title\":\"Third line icon title\",\"fourth_line\":\"\\u0985\\u09cd\\u09af\\u09be\\u0995\\u09be\\u0989\\u09a8\\u09cd\\u099f\\u09bf\\u0982, \\u0987\\u09a8\\u09ad\\u09c7\\u09a8\\u09cd\\u099f\\u09b0\\u09c0, \\u09aa\\u09b8\",\"video_title\":\"\\u098f\\u0995 \\u09a8\\u099c\\u09b0\\u09c7\",\"video_link\":\"https:\\/\\/www.youtube.com\\/embed\\/6NC_ODHu5jg\"}','','','2019-10-02 10:14:52'),(15,'software_about_page_attention','','{\"big_size\":\"\\u09ab\\u09cd\\u09b0\\u09bf \\u09af\\u09be\\u099a\\u09be\\u0987 \\u0995\\u09b0\\u09c1\\u09a8 \\u0964 \\u09a4\\u09be\\u09b0\\u09aa\\u09b0 \\u09ae\\u09a8\\u09cd\\u09a4\\u09ac\\u09cd\\u09af \\u0995\\u09b0\\u09c1\\u09a8 \\u0964 \",\"small_size\":\"\\u0995\\u09b2 +88(013123456)-52-53\"}','','','2019-10-02 10:54:31'),(70,'software_about_page_banner_bg','','media/images/2020/06/16/about_page_banner_bg5ee82b3e3a22d.png','','','2019-10-07 19:05:58'),(71,'software_about_page_socials','','{\"facebook\":\"facebook.com\\/\",\"twitter\":\"\",\"linkedin\":\"\",\"youtube\":\"\"}','','','2019-10-07 21:11:49'),(72,'software_about_page_footer_links','','{\"link_1\":{\"name\":\"About\",\"link\":\"about.com\"},\"link_2\":{\"name\":\"Contact us\",\"link\":\"sdf\"},\"link_3\":{\"name\":\"Support\",\"link\":\"\"},\"link_4\":{\"name\":\"\",\"link\":\"\"}}','','','2019-10-07 21:45:50'),(73,'software_about_page_script','','<script></script>','','','2019-10-07 22:48:42'),(74,'software_pos','','1','','','2022-09-04 11:22:41'),(75,'software_pos_print_notes','','[]','','','2019-10-14 20:38:02'),(77,'software_pos_print_logo','','{\"logo_switch\":\"0\",\"image\":\"media\\/images\\/2019\\/10\\/16\\/Pos_print_logo5da6bf0cc514e.png\"}','','','2019-10-15 14:50:33'),(78,'software_about_page_form_heading','','asds','','','2019-10-16 06:32:50'),(79,'software_about_page_price_plan_heading','','Price plan heading full','','','2019-10-22 12:35:45'),(81,'software_about_page_default_price_plan','','3','','','2019-10-22 16:12:25'),(82,'software_about_page_faq_image','','media/images/2019/10/22/about_page_faq_image5daedbcce98bc.png','','','2019-10-22 16:37:01'),(84,'software_offline','','{\"customer_limit\":\"200\",\"invoice_limit\":\"300\",\"active\":0}','','','2019-11-22 12:29:35'),(97,'software_https','','0','','','2019-12-10 06:25:12'),(131,'software_accounts_map','','9','','','2019-12-12 10:35:36'),(163,'software_cash_equivalent_accounts_heads','','422,430','','','2020-02-06 12:12:00'),(194,'software_balance_sheet_template','','[{\"parent\":\"assets\",\"bank_and_cash\":[\"557\",\"516\"]},{\"parent\":\"assets\",\"other_current\":[]},{\"parent\":\"assets\",\"long_term\":[]},{\"parent\":\"liabilities\",\"current\":[]},{\"parent\":\"liabilities\",\"long_term\":[]},{\"parent\":\"equity\",\"other\":[]},{\"parent\":\"equity\",\"retained_earnings\":[]}]','','','2020-05-09 11:51:08'),(195,'software_cash_flow_template','','[{\"parent\":\"operating_activities\",\"sales\":[\"516\"]},{\"parent\":\"operating_activities\",\"purchases\":[\"569\"]},{\"parent\":\"operating_activities\",\"inventory\":[\"509\"]},{\"parent\":\"operating_activities\",\"payroll\":[],\"flow_type\":\"out\"},{\"parent\":\"operating_activities\",\"sales_taxes\":[],\"flow_type\":\"in\"},{\"parent\":\"operating_activities\",\"other\":[],\"flow_type\":\"in\"},{\"parent\":\"investing_activities\",\"property,_plant,_equipment\":[\"524\"]},{\"parent\":\"investing_activities\",\"other\":[],\"flow_type\":\"out\"},{\"parent\":\"financing_activities\",\"loans_and_lines_of_credit\":[],\"flow_type\":\"in\"},{\"parent\":\"financing_activities\",\"owners_and_shareholders\":[],\"flow_type\":\"in\"},{\"parent\":\"financing_activities\",\"other\":[],\"flow_type\":\"in\"}]','','','2020-05-12 12:23:41'),(275,'software_host_manager','','vesta','','','2020-06-08 05:07:57'),(506,'software_about_page_custom_price_logo','','media/images/2021/11/10/about_page_logo618bc29df0601.png','','','2020-06-21 20:35:25'),(516,'software_title','','Computer vally - digitCare','','','2022-11-16 09:42:59'),(517,'software_currency','','à§³','','','2020-07-07 23:47:22'),(518,'software_company_name','','Royal Gold Pvt. Ltd.','','','2020-07-07 23:50:01'),(519,'software_login_banner','','media/images/2020/07/10/software_login_banner5f082dc12ef2e.jpg','','','2020-07-07 23:54:26'),(520,'software_recurring_service','','0','','','2020-07-07 23:56:39'),(521,'software_favicon','','media/images/2020/07/08/software_favicon5f05810aec0cc.png','','','2020-07-08 14:17:14'),(522,'software_construction_mode','','{\"date\":\"2022-03-21\",\"time\":\"20:00\",\"active\":0}','','','2020-08-30 19:06:34'),(523,'software_time_format','','d m Y ','','','2020-12-26 21:59:10'),(524,'software_ending_balance_update','','{\"day\":1,\"hour\":2,\"active\":1}','','','2021-10-09 21:57:25'),(525,'software_business_type_id','','1','','','2021-10-16 08:56:23'),(526,'software_stock_business_type_id','','2','','','2021-10-16 09:01:26'),(528,'software_branch_types','','{\"delivery_center\":1,\"office\":0,\"showroom\":0,\"factory\":0,\"warehouse\":0}','','','2022-09-28 15:13:36'),(531,'pos_layout','controller','list','000000000000400000000000000000000000000000000000000000000000000000','923','2021-10-29 22:03:15'),(532,'software_default_customer','','012000000000100000000110000000002000000000000000000000000000000000','','','2022-11-24 19:39:47'),(533,'software_payment_method','','51','','','2022-12-08 07:16:50'),(534,'software_about_page_brand_heading','','Ownerable brands','','','2021-11-09 13:22:11'),(535,'software_about_page_call_to_action','','{\"heading\":\"\\u0986\\u09ae\\u09be\\u09a6\\u09c7\\u09b0 \\u09b8\\u09be\\u09a5\\u09c7 \\u0995\\u09a5\\u09be \\u09ac\\u09b2\\u09c1\\u09a8 thakun\",\"number\":\"01779282747\"}','','','2021-11-09 19:54:31'),(536,'software_about_page_price_info','','{\"price_plan_heading\":\"Price plan heading\",\"default_price_dialog\":\"Default price dialog\",\"default_price_description\":\"Default price description\",\"custom_price_dialog\":\"Custom price dialog\",\"custom_price_button\":\"Custom button\"}','','','2021-11-10 12:57:07'),(537,'software_about_page_thread','','{\"heading\":\"dfdf\",\"description\":\"dfdf\",\"button_name\":\"df\",\"button_link\":\"ujhuh\",\"image\":\"media\\/images\\/2021\\/11\\/10\\/about_page_thread618b8be06defd.png\"}','','','2021-11-10 15:04:16'),(538,'software_app_active_status','','1','','','2021-11-16 02:01:58'),(554,'pos_layout','controller','grid','000000000000400000000000000000000000000000000000000000000000000000','930','2022-02-04 10:19:28'),(555,'pos_layout','controller','list','001000000001000000000010000000920000000000000000000000000000000000','926','2022-02-05 13:01:02'),(557,'software_payment_method','','71','000000000000400000000000000000000000000000000000000000000000000000','923','2022-02-09 07:26:11'),(558,'software_payment_method','controller','71','000000000000400000000000000000000000000000000000000000000000000000','923','2022-02-09 07:30:11'),(559,'software_engagement','','1','','','2022-11-02 09:52:35'),(560,'software_invoice_optional_inputs','','{\"vat_type\":\"item\",\"vat\":0,\"add_item\":1}','','','2022-10-19 06:04:50'),(561,'software_payment_method','controller','3','000000000000400000000000000000000000000000000000000000000000000000','1','2022-02-13 15:03:11'),(562,'software_payment_method','controller','1','000000000000400000000000000000000000000000000000000000000000000000','3','2022-02-19 21:53:07'),(563,'software_payment_method','controller','50','000000000000400000000000000000000000000000000000000000000000000000','14','2022-02-23 17:33:24'),(564,'pos_layout','controller','grid','000000000000400000000000000000000000000000000000000000000000000000','1','2022-11-21 11:07:30'),(565,'software_payment_method','controller','1','000000000000400000000000000000000000000000000000000000000000000000','115','2022-04-16 14:48:30'),(567,'software_doctor_and_patient','','1','','','2022-10-03 06:40:01'),(570,'software_appVersion','','0.4','','','2022-06-20 12:05:41'),(571,'software_email','','noyon.developer@gmail.com','','','2022-07-08 23:29:33'),(572,'software_service','','{\"active\":1,\"default_process_status\":[\"26\",\"28\",\"25\",\"27\"]}','','','2022-08-27 22:51:32'),(573,'pos_layout','controller','grid','000000000000400000000000000000000000000000000000000000000000000000','260','2022-09-03 12:22:09'),(577,'payment_method','controller','1','000000000000400000000000000000000000000000000000000000000000000000','260','2022-09-03 13:32:34'),(578,'software_payment_method','controller','1','000000000000400000000000000000000000000000000000000000000000000000','260','2022-09-02 08:34:57'),(581,'pos_print','controller','{\"printer_type\":\"mobile_bluetooth\",\"printer_value\":\"\",\"paper_size\":\"48\"}','000000000000400000000000000000000000000000000000000000000000000000','260','2022-09-03 13:11:51'),(583,'software_pos_print_view','','{\"logo_switch\":1,\"image\":\"https:\\/\\/cdn.digitcare.click\\/0\\/uploads\\/media\\/images\\/2022\\/09\\/07\\/software_pos_print_view6318116293caa.png\",\"notes\":[\"note2\",\"note3\",\"note 1\"]}','','','2022-09-07 09:35:04'),(584,'payment_method','controller','1','000000000000400000000000000000000000000000000000000000000000000000','1','2022-11-21 11:05:23'),(585,'pos_print','controller','{\"printer_type\":\"windows_usb\",\"printer_value\":\"RONGTA 80mm Series Printer\",\"paper_size\":\"80\"}','000000000000400000000000000000000000000000000000000000000000000000','1','2022-09-06 17:03:19'),(586,'software_distribution','','0','','','2022-11-29 08:13:09'),(587,'pos_print','controller','{\"printer_type\":\"\",\"printer_value\":\"\",\"paper_size\":\"48\"}','032000000000200000000110000000001000000000000000000000000000000000','6','2022-09-11 06:25:44'),(588,'pos_layout','controller','list','032000000000200000000110000000001000000000000000000000000000000000','6','2022-09-17 14:11:28'),(589,'software_required_documents','','{\"invoice\":{\"sale\":1,\"draft\":1,\"challan\":1,\"return\":1,\"change\":1,\"undelivered\":1,\"cancel\":1,\"invoice_money_receipt\":1,\"change_money_receipt\":1,\"sale_order\":1,\"requisition\":1},\"bill\":{\"purchase\":1,\"return\":1,\"transfer\":1,\"receive\":1,\"damage\":1,\"draft\":1},\"receipt\":{\"collection\":1,\"payment\":1,\"collection_from_customer\":1,\"payment_to_supplier\":1,\"contra\":1,\"contra-receive\":1,\"collection_from_customer_money_receipt\":1},\"transfer\":{\"earning-transfer\":1},\"manufacture\":{\"raw_to_finish_goods\":0,\"raw_to_pipeline\":0,\"pipeline_to_finish_goods\":0,\"refurbished_to_finish_goods\":0},\"opening_balance\":{\"stock\":1,\"user\":1,\"bank_cash\":1}}','','','2022-11-22 13:30:32'),(590,'pos_layout','controller','grid','032000000000300000000110000000001000000000000000000000000000000000','8','2022-09-13 07:58:17'),(591,'software_store_locator','','{\"scan_range\":\"2\",\"active\":1}','','','2022-09-15 10:20:51'),(593,'store_locator_scan_range','controller','1','000000000000400000000000000000000000000000000000000000000000000000','1','2022-09-15 12:21:20'),(594,'store_locator_scan_range','controller','0.07','032000000000200000000110000000001000000000000000000000000000000000','6','2022-09-15 20:32:11'),(595,'pos_layout','controller','list','032000000000200000000110000000001000000000000000000000000000000000','9','2022-09-16 12:42:03'),(599,'software_sms_expiration_minute','','2','','','2022-10-03 10:53:29'),(600,'software_customer_bulk_promotion_switches','','{\"admin_registration\":\"1\",\"customer_registration\":\"1\",\"supplier_registration\":\"1\",\"distributor_registration\":\"1\",\"sale_representative_registration\":\"1\",\"payment_done\":\"1\",\"delivery_done\":\"1\",\"sale_return_done\":\"1\",\"due_date_arrived\":\"1\",\"invoice_canceled\":\"1\",\"bank_reconciliation_date_arrived\":\"1\",\"document_delete_done\":\"1\",\"admin_suspend\":\"1\"}','','','2022-10-04 08:03:06'),(601,'software_customer_bulk_message_templates','','{\"admin_registration\":\"admin_registration\",\"customer_registration\":\"customer_registration\",\"supplier_registration\":\"supplier_registration\",\"distributor_registration\":\"distributor_registration\",\"sale_representative_registration\":\"sale_representative_registration\",\"payment_done\":\"<p>Your payment amount {{payment_amount}} of {{total_amount}} and net payable amount {{due_amount}} done at {{issue_date}} . you can check {{document_preview_link}}<\\/p>\",\"delivery_done\":\"<p>delivery_done {{mobile}} {{total_amount}} {{issue_date}} {{document_preview_link}}<\\/p>\",\"sale_return_done\":\"sale_return_done\",\"due_date_arrived\":\"due_date_arrived\",\"invoice_canceled\":\"invoice_canceled\",\"bank_reconciliation_date_arrived\":\"bank_reconciliation_date_arrived\",\"document_delete_done\":\"document_delete_done\",\"admin_suspend\":\"admin_suspend\"}','','','2022-10-04 08:48:38'),(604,'software_user_location_activity','','0','','','2022-10-29 06:39:02'),(606,'software_item_additional_fields','','{\"model_number\":{\"active\":1,\"required\":1,\"unique\":1,\"selectize_view\":1,\"document_view\":1},\"size\":{\"active\":0,\"required\":0,\"unique\":0,\"selectize_view\":0,\"document_view\":0},\"style\":{\"active\":1,\"required\":0,\"unique\":0,\"selectize_view\":0,\"document_view\":0},\"rack\":{\"active\":0,\"required\":0,\"unique\":0,\"selectize_view\":0,\"document_view\":0},\"parts_number\":{\"active\":0,\"required\":0,\"unique\":0,\"selectize_view\":0,\"document_view\":0},\"country_of_origin\":{\"active\":0,\"required\":0,\"unique\":0,\"selectize_view\":0,\"document_view\":0},\"group\":{\"active\":1,\"required\":0,\"unique\":0,\"selectize_view\":0,\"document_view\":0},\"brand\":{\"active\":1,\"required\":0,\"unique\":0,\"selectize_view\":0,\"document_view\":0},\"category\":{\"active\":1,\"required\":0,\"unique\":0,\"selectize_view\":0,\"document_view\":0},\"code\":{\"active\":0,\"required\":0,\"unique\":0,\"selectize_view\":0,\"document_view\":0},\"barcode\":{\"active\":0,\"required\":0,\"unique\":0,\"selectize_view\":0,\"document_view\":0},\"stock_alert\":{\"active\":0,\"required\":0,\"unique\":0,\"selectize_view\":0,\"document_view\":0},\"batch\":{\"active\":0,\"required\":0,\"unique\":0,\"selectize_view\":0,\"document_view\":0},\"inventory_type\":{\"active\":0,\"required\":0,\"unique\":0,\"selectize_view\":0,\"document_view\":0}}','','','2022-11-24 19:51:12'),(607,'pos_print','controller','{\"printer_type\":\"\",\"printer_value\":\"\",\"paper_size\":\"48\"}','032000000000100000000110000000001000000000000000000000000000000000','6','2022-10-19 06:13:27'),(608,'pos_layout','controller','grid','032000000000100000000110000000001000000000000000000000000000000000','6','2022-11-21 11:52:06'),(609,'software_payment_method','controller','1','000000000000400000000000000000000000000000000000000000000000000000','313','2022-11-01 07:36:40'),(610,'software_payment_method','controller','1','000000000000400000000000000000000000000000000000000000000000000000','314','2022-11-05 14:45:30'),(611,'software_phone','','01312345653','','','2022-11-11 10:01:30'),(613,'software_ecommerce','','1','','','2022-11-29 08:13:11'),(614,'software_ecommerce_seo','','{\"title\":\"title\",\"content\":\"vvvv\",\"image\":\"https:\\/\\/cdn.digitcare.click\\/0\\/uploads\\/media\\/images\\/2022\\/11\\/16\\/ecommerce_page_seo6374459a9940e.webp\",\"keywords\":\"ecommer,ecommerce\",\"script\":\"\"}','','','2022-11-16 09:31:33'),(618,'software_ecommerce_socials','','{\"facebook\":\"ddd\",\"twitter\":\"dd\",\"linkedin\":\"\",\"youtube\":\"\"}','','','2022-11-16 08:52:31'),(619,'software_ecommerce_brand_heading','','brand heading','','','2022-11-16 09:42:43'),(620,'software_ecommerce_assurance','','{\"bonus\":{\"icon\":\"card_giftcard\",\"heading\":\"BONUS PLUS\",\"description\":\"Make fun of shopping and collect bonuses\"},\"shipping\":{\"icon\":\"local_shipping\",\"heading\":\"FREE SHIPPING\",\"description\":\"Free shipping on all orders over $100\"},\"guarantee\":{\"icon\":\"monetization_on\",\"heading\":\"MONEY BACK GUARANTEE\",\"description\":\"30 Days money return guarantee\"},\"support\":{\"icon\":\"history\",\"heading\":\"ONLINE SUPPORT 24\\/7\",\"description\":\"Call us: (+100) 123 456 7890\"}}','','','2022-11-16 12:11:05'),(621,'software_payment_method','controller','50','012000000000300000000110000000001000000000000000000000000000000000','13','2022-11-17 12:12:43'),(622,'software_ecommerce_logo','','{\"image\":\"https:\\/\\/cdn.digitcare.click\\/0\\/uploads\\/media\\/images\\/2022\\/11\\/29\\/ecommerce_page_logo638551a77dcc0.webp\",\"image_switch\":1,\"text\":\"Logo\"}','','','2022-11-29 06:26:18'),(623,'software_ecommerce_login_banner','','https://cdn.digitcare.click/0/uploads/media/images/2022/11/22/ecommerce_page_login_banner637c9e5dd39d8.webp','','','2022-11-22 16:03:11'),(624,'pos_layout','controller','list','032000000000100000000110000000001000000000000000000000000000000000','5','2022-11-29 08:10:12'),(625,'pos_layout','controller','grid','001000000000100000000110000000002000000000000000000000000000000000','7','2022-12-04 13:04:14'),(626,'software_payment_method','controller','1','001000000000100000000110000000002000000000000000000000000000000000','7','2022-12-04 12:54:46'),(627,'payment_method','controller','1','001000000000100000000110000000002000000000000000000000000000000000','7','2022-12-04 13:08:46'),(628,'software_payment_method','controller','51','','','2022-12-07 15:32:24'),(629,'software_app_balance_view','','1','','','2022-12-08 06:56:15');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `settings` with 100 row(s)
--

--
-- Table structure for table `slider_images`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `slider_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slider_id` varchar(250) DEFAULT NULL,
  `name` varchar(250) NOT NULL DEFAULT '',
  `image` text,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `caption` varchar(250) DEFAULT NULL,
  `link` text,
  `button_text` varchar(250) NOT NULL DEFAULT '',
  `priority` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `support_id` (`slider_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `slider_images`
--

LOCK TABLES `slider_images` WRITE;
/*!40000 ALTER TABLE `slider_images` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `slider_images` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `slider_images` with 0 row(s)
--

--
-- Table structure for table `sliders`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sliders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(250) DEFAULT NULL,
  `location` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `location` (`location`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sliders`
--

LOCK TABLES `sliders` WRITE;
/*!40000 ALTER TABLE `sliders` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `sliders` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `sliders` with 0 row(s)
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
-- Table structure for table `stores`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `store_id` varchar(250) DEFAULT NULL,
  `member_id` varchar(250) DEFAULT NULL,
  `name` text,
  `contact_number` varchar(250) DEFAULT NULL,
  `country` varchar(250) DEFAULT NULL,
  `post_code` varchar(250) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `web_address` varchar(250) DEFAULT NULL,
  `address` text,
  `since` varchar(250) DEFAULT NULL,
  `banner` text,
  `logo` text,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `sale_representative_id` varchar(100) NOT NULL,
  `latitude` varchar(100) NOT NULL DEFAULT '0',
  `longitude` varchar(100) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `member_id` (`member_id`),
  KEY `sale_representative_id` (`sale_representative_id`),
  KEY `store_id` (`store_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stores`
--

LOCK TABLES `stores` WRITE;
/*!40000 ALTER TABLE `stores` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `stores` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `stores` with 0 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `system_designers`
--

LOCK TABLES `system_designers` WRITE;
/*!40000 ALTER TABLE `system_designers` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `system_designers` VALUES (2,'001000000001400000000000000000000000000000000000000000000000000000','5487845878487','2021-07-01',100000.0000000000,706,341,'Dhaka',2,0,'','',0,1,'2021-07-12 12:43:23','\"\"'),(3,'001000000001500000000000000000000000000000000000000000000000000000','01779282747','2021-07-07',100000.0000000000,701,346,'Dhaka',2,0,'','',0,1,'2021-07-12 12:47:20','\"\"'),(4,'001000000001600000000000000000000000000000000000000000000000000000','sdfsdf','0000-00-00',0.0000000000,701,341,'sdfsdf',2,0,'','',0,1,'2021-07-12 12:49:48','\"\"'),(5,'001000000001700000000000000000000000000000000000000000000000000000','','0000-00-00',0.0000000000,706,341,'',2,0,'','',0,1,'2021-07-12 12:50:25','\"\"'),(6,'000000000000400000000000000000000000000000000000000000000000000000','','2021-07-21',100000.0000000000,12,0,'Dhaka',1,0,'media/images/2021/07/14/system_designernid60ee69cf30662.jpg','static/app/assets/img/default/no-image.png',0,0,'2022-01-21 21:21:15','\"\\\"\\\\\\\"\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\"\\\\\\\\\\\\\\\"\\\\\\\"\\\"\"'),(7,'000000000000100000000110000000001000000000000000000000000000000000','5487845878487','0000-00-00',0.0000000000,12,20,'',2,0,'https://cdn.digitcare.click/static/app/assets/img/default/no-image.png','https://cdn.digitcare.click/static/app/assets/img/default/no-image.png',0,0,'2022-07-08 23:25:51','\"\"'),(8,'000000000000200000000110000000001000000000000000000000000000000000','5487845878487','0000-00-00',0.0000000000,12,20,'mirpur',2,0,'https://cdn.digitcare.click/static/app/assets/img/default/no-image.png','https://cdn.digitcare.click/static/app/assets/img/default/no-image.png',0,0,'2022-07-08 23:34:34','\"\"'),(12,'000000000000300000000110000000001000000000000000000000000000000000','5487845878487','0000-00-00',0.0000000000,12,20,'mirpur',1,0,'https://cdn.digitcare.click/static/app/assets/img/default/no-image.png','https://cdn.digitcare.click/static/app/assets/img/default/no-image.png',0,0,'2022-07-08 23:39:57','\"\"'),(13,'000000000000400000000110000000001000000000000000000000000000000000','5487845878487','0000-00-00',0.0000000000,12,20,'Dhaka',1,0,'https://cdn.digitcare.click/static/app/assets/img/default/no-image.png','https://cdn.digitcare.click/static/app/assets/img/default/no-image.png',0,0,'2022-07-08 23:41:21','\"\"');
/*!40000 ALTER TABLE `system_designers` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `system_designers` with 9 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tags`
--

LOCK TABLES `tags` WRITE;
/*!40000 ALTER TABLE `tags` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `tags` VALUES (12,'Doctor','designation',1,'2022-06-06 16:31:59'),(20,'B+','blood_group',1,'2022-06-13 10:42:04'),(30,'Admin','designation',2,'2022-08-29 16:06:33'),(36,'SR','designation',1,'2022-09-12 17:18:32'),(40,'Admin','designation',1,'2022-09-29 09:24:53'),(42,'Auditor','designation',1,'2022-10-02 06:29:54');
/*!40000 ALTER TABLE `tags` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `tags` with 6 row(s)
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
-- Table structure for table `user_location_activity`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_location_activity` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(100) NOT NULL DEFAULT '',
  `last_active_time` datetime NOT NULL,
  `last_latitude` varchar(100) NOT NULL DEFAULT '0',
  `last_longitude` varchar(100) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `last_active_time` (`last_active_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_location_activity`
--

LOCK TABLES `user_location_activity` WRITE;
/*!40000 ALTER TABLE `user_location_activity` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `user_location_activity` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `user_location_activity` with 0 row(s)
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendors`
--

LOCK TABLES `vendors` WRITE;
/*!40000 ALTER TABLE `vendors` DISABLE KEYS */;
SET autocommit=0;
/*!40000 ALTER TABLE `vendors` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `vendors` with 0 row(s)
--

/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on: Sun, 11 Dec 2022 12:08:04 +0600
