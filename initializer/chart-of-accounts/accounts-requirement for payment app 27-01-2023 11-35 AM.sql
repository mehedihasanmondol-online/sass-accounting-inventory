-- mysqldump-php https://github.com/ifsnop/mysqldump-php
--
-- Host: localhost	Database: accounting_inventory
-- ------------------------------------------------------
-- Server version 	5.5.5-10.1.33-MariaDB
-- Date: Fri, 27 Jan 2023 11:35:37 +0600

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
) ENGINE=InnoDB AUTO_INCREMENT=137 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_heads`
--

LOCK TABLES `accounts_heads` WRITE;
/*!40000 ALTER TABLE `accounts_heads` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_heads` VALUES (1,1,1,'Cash on Hand - NTS','','','2022-04-20 11:51:18',1,'cash',0.0000000000),(2,2,1,'Accounts Receivable','','','2022-02-16 11:45:22',1,'',0.0000000000),(3,3,1,'Inventory','','','2022-02-16 11:45:41',1,'',0.0000000000),(4,4,1,'Property','','','2022-02-16 11:46:03',1,'',0.0000000000),(5,5,1,'Decrease in value','','','2022-02-16 11:46:26',1,'',0.0000000000),(6,6,1,'Short-Term','','','2022-02-16 11:46:49',1,'',0.0000000000),(7,7,1,'Long-Term','','','2022-02-16 11:47:14',1,'',0.0000000000),(8,8,1,'Investment','','','2022-02-16 11:47:35',1,'',0.0000000000),(9,9,1,'Customer opening balance','','','2022-02-16 11:47:55',2,'',0.0000000000),(10,9,1,'Stock opening balance','','','2022-02-16 11:48:05',2,'',0.0000000000),(11,9,1,'Cash and Bank opening balance','','','2022-02-16 11:48:13',2,'',0.0000000000),(12,10,1,'Cash and Bank Transfer','','','2022-02-16 11:48:37',1,'',0.0000000000),(13,10,1,'Earning transfer','','','2022-02-16 11:48:46',1,'',0.0000000000),(14,11,1,'Bank loan','','','2022-02-16 11:49:29',1,'',0.0000000000),(15,12,1,'Accounts Payable','','','2022-02-16 11:49:50',1,'',0.0000000000),(16,13,1,'Vat','','','2022-02-16 11:50:15',1,'',0.0000000000),(17,14,1,'Short-Term','','','2022-02-16 11:50:36',1,'',0.0000000000),(18,14,1,'To tax authority','','','2022-02-16 11:50:46',1,'',0.0000000000),(19,14,1,'Inventory adjustment','','','2022-02-16 11:50:55',1,'',0.0000000000),(20,14,1,'Cash adjustment','','','2022-02-16 11:51:03',1,'',0.0000000000),(21,15,1,'Long-Term','','','2022-02-16 11:51:32',1,'',0.0000000000),(22,16,1,'Opening supplier balance','','','2022-02-16 11:51:52',1,'',0.0000000000),(23,17,1,'Owner Investment / Drawings','','','2022-02-16 11:52:30',1,'',0.0000000000),(24,18,1,'Owner\'s Equity','','','2022-02-16 11:52:46',1,'',0.0000000000),(25,20,1,'Sales','','','2022-02-16 11:53:39',1,'',0.0000000000),(26,21,1,'Purchase discount','','','2022-02-16 11:53:59',1,'',0.0000000000),(27,22,1,'Other income','','','2022-02-16 11:54:17',1,'',0.0000000000),(28,23,1,'Transport cost','','','2022-02-16 11:54:34',1,'',0.0000000000),(29,23,1,'Labor cost','','','2022-02-16 11:54:44',1,'',0.0000000000),(30,23,1,'Round amount in','','','2022-02-16 11:54:51',1,'',0.0000000000),(31,23,1,'Return policy reduce','','','2022-02-16 11:55:00',1,'',0.0000000000),(32,24,1,'Operating income','','','2022-02-16 11:55:17',1,'',0.0000000000),(33,25,1,'Purchase vat','','','2022-02-16 11:55:49',1,'',0.0000000000),(34,25,1,'Transport cost','','','2022-02-16 11:55:58',1,'',0.0000000000),(35,25,1,'Labor cost','','','2022-02-16 11:56:08',1,'',0.0000000000),(36,26,1,'Cost of Goods Sold','','','2022-02-16 11:56:25',1,'',0.0000000000),(37,27,1,'Payroll â€“ Salary & Wages','','','2022-02-16 11:56:43',1,'',0.0000000000),(38,28,1,'Other expense','','','2022-02-16 11:57:02',1,'',0.0000000000),(39,29,1,'Round amount out','','','2022-02-16 11:57:23',1,'',0.0000000000),(40,29,1,'Return fine','','','2022-02-16 11:57:30',1,'',0.0000000000),(41,30,1,'Invoice discount','','','2022-02-16 11:57:52',1,'',0.0000000000),(42,31,1,'Resale items','','','2022-02-16 11:58:12',1,'',0.0000000000),(43,32,1,'Office Rent','','','2022-03-24 12:14:17',1,'',0.0000000000),(44,33,2,'Stock','','','2022-02-16 11:59:52',1,'',0.0000000000),(45,33,2,'Size stock','','','2022-02-16 11:59:59',1,'',0.0000000000),(46,14,1,'Inventory return','','','2022-02-16 15:04:20',1,'',0.0000000000),(47,14,1,'Inventory purchase','','','2022-02-16 15:43:40',2,'',0.0000000000),(48,14,1,'Income via voucher','','','2022-02-16 16:28:43',1,'',0.0000000000),(49,6,1,'Expense via voucher','','','2022-02-16 16:29:04',1,'',0.0000000000),(50,1,1,'Islami Bank Bangladesh Ltd  - NTS','A/C: 20502220100012015','','2022-04-20 11:51:28',1,'bank',0.0000000000),(51,1,1,'Alarafha islami Bank Bangladesh Ltd  - NTS','A/C: 1171020000981','','2022-04-20 11:51:38',1,'bank',0.0000000000),(52,32,1,'Business Promotion','','','2022-02-16 19:35:41',1,'',0.0000000000),(53,32,1,'Cartage & Freight','','','2022-02-16 19:36:18',1,'',0.0000000000),(54,32,1,'Contribution Fund','','','2022-02-16 19:36:48',1,'',0.0000000000),(55,32,1,'Directors Remuneration','','','2022-02-16 19:37:06',1,'',0.0000000000),(56,32,1,'Electricity Bill','','','2022-02-16 19:37:18',1,'',0.0000000000),(57,32,1,'Entertainment','','','2022-02-16 19:37:29',1,'',0.0000000000),(58,32,1,'Fees & Expenses','','','2022-02-16 19:37:40',1,'',0.0000000000),(59,32,1,'House Maintenance','','','2022-02-16 19:38:04',1,'',0.0000000000),(60,32,1,'Insurance','','','2022-02-16 19:38:15',1,'',0.0000000000),(61,32,1,'Mailing & Communication','','','2022-02-16 19:38:30',1,'',0.0000000000),(62,32,1,'Misc. Expenses','','','2022-02-16 19:38:46',1,'',0.0000000000),(63,32,1,'Mobile Bill','','','2022-02-16 19:38:58',1,'',0.0000000000),(64,32,1,'News Paper Bill','','','2022-02-16 19:39:09',1,'',0.0000000000),(65,32,1,'Office Maintenance','','','2022-02-16 19:39:22',1,'',0.0000000000),(66,32,1,'Operational Maintenance','','','2022-02-16 19:39:36',1,'',0.0000000000),(67,32,1,' Paper & Stationary','','','2022-02-16 19:39:57',1,'',0.0000000000),(68,32,1,'Salary & Allowances','','','2022-02-16 19:40:09',1,'',0.0000000000),(69,32,1,'Sales Commission','','','2022-02-16 19:40:22',1,'',0.0000000000),(70,32,1,'Tender Schedule','','','2022-02-16 19:40:34',1,'',0.0000000000),(71,32,1,'Travelling Conveyance','','','2022-02-16 19:40:49',1,'',0.0000000000),(72,32,1,'Vehicle Maintenance','','','2022-02-16 19:40:59',1,'',0.0000000000),(73,32,1,' Water & Sewerage Bill','','','2022-02-16 19:41:10',1,'',0.0000000000),(74,14,1,'Advance collection from customer','','','2022-02-16 20:58:53',1,'',0.0000000000),(75,6,1,'Advance payment to supplier','','','2022-02-16 20:58:25',1,'',0.0000000000),(76,18,1,'Customer opening balance','','','2022-03-01 12:16:31',1,'',0.0000000000),(77,18,1,'Supplier opening balance','','','2022-03-01 12:16:48',1,'',0.0000000000),(78,17,1,'Opening cash and bank','','','2022-03-01 12:17:35',1,'',0.0000000000),(79,18,1,'Opening stock','','','2022-03-01 12:19:42',1,'',0.0000000000),(80,34,1,'Sales return','','','2022-03-02 13:06:05',2,'',0.0000000000),(81,34,1,'Change in','','','2022-03-02 13:06:13',2,'',0.0000000000),(82,35,1,'Sales return','','','2022-03-02 13:15:51',2,'',0.0000000000),(83,35,1,'Change in','','','2022-03-02 13:16:01',2,'',0.0000000000),(84,25,1,'Sales return','','','2022-03-02 13:18:36',1,'',0.0000000000),(85,25,1,'Change in','','','2022-03-02 13:18:43',1,'',0.0000000000),(86,20,1,'Change out','','','2022-03-02 13:20:47',1,'',0.0000000000),(87,1,1,'Customer wallet','','','2022-03-04 21:01:10',2,'self',0.0000000000),(88,36,1,'Bulk collection','','','2022-03-05 15:43:51',2,'',0.0000000000),(89,37,1,'Bulk payment','','','2022-03-05 15:44:16',2,'',0.0000000000),(90,38,1,'Bulk collection','','','2022-03-05 16:01:41',1,'',0.0000000000),(91,20,1,'Bulk income from invoice','','','2022-03-05 16:10:31',1,'',0.0000000000),(92,39,1,'Bulk payment','','','2022-03-05 16:14:15',1,'',0.0000000000),(93,25,1,'Bulk payment to bill','','','2022-03-05 16:15:49',1,'',0.0000000000),(94,32,1,'Import by L/C ','','','2022-03-22 15:42:04',1,'',0.0000000000),(95,32,1,'Local Purchase','','','2022-03-23 13:53:20',1,'',0.0000000000),(96,32,1,'Bank Charges','','','2022-03-24 12:08:38',1,'',0.0000000000),(97,32,1,'Income Tax','','','2022-03-24 12:10:11',1,'',0.0000000000),(98,32,1,'Jakat','','','2022-03-24 12:11:32',1,'',0.0000000000),(99,32,1,'Legal Expenses','','','2022-03-24 12:12:27',1,'',0.0000000000),(100,32,1,'Office Decoration','','','2022-03-24 12:13:49',1,'',0.0000000000),(101,32,1,'Overseas Tour','','','2022-03-24 12:14:52',1,'',0.0000000000),(102,32,1,'Printing','','','2022-03-24 12:15:30',1,'',0.0000000000),(103,32,1,'Profit on Investment','','','2022-03-24 12:16:01',1,'',0.0000000000),(104,32,1,'Advance Salary','','','2022-03-24 15:13:01',1,'',0.0000000000),(105,1,1,'Islami Bank Bangladesh Ltd - EMT','A/C: 20502220100276513','','2022-04-20 11:50:49',1,'bank',0.0000000000),(106,1,1,'Alarafha islami Bank Bangladesh Ltd - EMT','A/C: 1171020008405','','2022-04-20 11:50:40',1,'bank',0.0000000000),(107,1,1,'Cash on hand - EMT','Cash on Hand','','2022-04-20 11:50:26',1,'cash',0.0000000000),(108,32,1,'Import Suspense Sundries ','','','2022-04-20 11:38:00',1,'',0.0000000000),(109,22,1,'Advance Against Salary ','','','2022-04-20 11:38:56',1,'',0.0000000000),(110,32,1,' Short Loan ','','','2022-04-20 11:38:10',1,'',0.0000000000),(111,24,1,' Short Loan ','','','2022-04-09 10:58:48',2,'cash',0.0000000000),(112,22,1,'Short Loan','','','2022-04-20 11:39:06',1,'',0.0000000000),(113,32,1,'Earnest Money ','','','2022-04-20 11:38:18',1,'',0.0000000000),(114,32,1,'Festival  Bonus','','','2022-04-26 10:54:34',1,'',0.0000000000),(115,24,1,'Earnest Money ','','','2022-06-09 16:55:41',2,'',0.0000000000),(116,22,1,'Earnest Money','','','2022-06-09 17:06:39',1,'',0.0000000000),(117,40,1,'Cash and bank receive','','','2022-06-13 16:58:30',1,'',0.0000000000),(118,30,1,'Bonus payout','','','2022-06-15 23:56:33',1,'',0.0000000000),(119,10,1,'Stock transfer','','','2022-06-16 00:00:08',1,'',0.0000000000),(120,20,1,'Sale bulk collection adjustment','','','2022-06-16 00:01:42',1,'',0.0000000000),(121,25,1,'Purchase bulk payment adjustment','','','2022-06-16 00:02:22',1,'',0.0000000000),(122,8,1,'Fixes Assets ','','','2022-06-23 14:25:00',1,'',0.0000000000),(123,41,1,'Sale bulk collection adjustment','','','2022-06-24 11:30:30',1,'',0.0000000000),(124,42,1,'Purchase bulk payment adjustment','','','2022-06-24 11:31:29',2,'',0.0000000000),(125,43,1,'Raw material','','','2022-06-24 11:33:56',1,'',0.0000000000),(126,44,1,'Finish goods','','','2022-06-24 11:34:48',1,'',0.0000000000),(127,44,1,'Pipeline','','','2022-06-24 11:35:06',1,'',0.0000000000),(128,43,1,'Pipeline','','','2022-06-24 11:35:54',1,'',0.0000000000),(129,43,1,'Refurbished','','','2022-06-24 11:36:20',1,'',0.0000000000),(130,45,1,'Purchase bulk payment adjustment','','','2022-06-24 11:51:22',1,'',0.0000000000),(131,8,1,'Fixed deposit','','','2022-06-30 14:01:09',1,'',0.0000000000),(132,24,1,'Bank Guarantee','','','2022-07-27 15:34:15',2,'',0.0000000000),(133,22,1,'Bank Guarantee','','','2022-07-27 15:38:27',1,'',0.0000000000),(134,20,1,'Service','','','2022-11-01 21:14:31',1,'',0.0000000000),(135,39,1,'Affiliation','','','2023-01-22 09:13:46',1,'',0.0000000000),(136,6,1,'Payout commission','','','2023-01-27 10:55:55',1,'',0.0000000000);
/*!40000 ALTER TABLE `accounts_heads` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_heads` with 136 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_mask`
--

LOCK TABLES `accounts_mask` WRITE;
/*!40000 ALTER TABLE `accounts_mask` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_mask` VALUES (1,44,2,'stock'),(2,45,2,'size_stock'),(62,26,1,'cost_of_goods_sold'),(63,32,1,'operating_expense'),(64,25,1,'operating_expense_other'),(65,2,1,'accounts_receivable'),(66,15,1,'accounts_payable'),(67,1,1,'bank_cash'),(68,25,1,'sale'),(69,42,1,'purchase'),(70,3,1,'inventory'),(71,16,1,'sales_tax'),(72,90,1,'online_collection'),(73,135,1,'reference_commission');
/*!40000 ALTER TABLE `accounts_mask` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_mask` with 14 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=6593 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_elements_in_accounts`
--

LOCK TABLES `document_elements_in_accounts` WRITE;
/*!40000 ALTER TABLE `document_elements_in_accounts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `document_elements_in_accounts` VALUES (3874,3,7,44,2,'','accounts_head','accural','credit'),(3875,3,63,44,2,'','accounts_head','accural','credit'),(3876,2,9,44,2,'','accounts_head','accural','debit'),(3877,4,14,44,2,'','accounts_head','accural','debit'),(3878,4,16,44,2,'','accounts_head','accural','credit'),(3879,6,27,44,2,'','accounts_head','accural','debit'),(3880,7,31,44,2,'','accounts_head','accural','credit'),(3881,8,36,44,2,'','accounts_head','accural','credit'),(3882,9,40,44,2,'','accounts_head','accural','debit'),(3883,10,43,44,2,'','accounts_head','accural','credit'),(3884,14,51,44,2,'','accounts_head','accural','credit'),(3885,14,53,44,2,'','accounts_head','accural','debit'),(3886,40,108,44,2,'','accounts_head','accural','credit'),(3887,40,109,44,2,'','accounts_head','accural','debit'),(3888,41,114,44,2,'','accounts_head','accural','credit'),(3889,41,115,44,2,'','accounts_head','accural','debit'),(3890,43,119,44,2,'','accounts_head','accural','credit'),(3891,43,120,44,2,'','accounts_head','accural','debit'),(3892,17,59,44,2,'','accounts_head','accural','debit'),(6409,1,1,28,1,'','accounts_head','accural','credit'),(6410,1,1,2,1,'','accounts_head','accural','debit'),(6411,1,2,41,1,'','accounts_head','accural','debit'),(6412,1,2,2,1,'','accounts_head','accural','credit'),(6413,1,3,16,1,'','accounts_head','accural','credit'),(6414,1,3,2,1,'','accounts_head','accural','debit'),(6415,1,4,25,1,'','accounts_head','accural','credit'),(6416,1,4,2,1,'','accounts_head','accural','debit'),(6417,1,116,118,1,'','accounts_head','accural','debit'),(6418,1,116,17,1,'','accounts_head','accural','credit'),(6419,1,5,1,1,'','secondary_account','accural','debit'),(6420,1,5,2,1,'','accounts_head','accural','credit'),(6421,1,5,1,1,'','secondary_account','cash_equivalent','debit'),(6422,1,5,25,1,'','accounts_head','cash_equivalent','credit'),(6423,1,6,39,1,'','accounts_head','accural','debit'),(6424,1,6,2,1,'','accounts_head','accural','credit'),(6425,1,62,29,1,'','accounts_head','accural','credit'),(6426,1,62,2,1,'','accounts_head','accural','debit'),(6427,1,123,134,1,'','accounts_head','accural','credit'),(6428,1,123,2,1,'','accounts_head','accural','debit'),(6429,3,73,36,1,'','accounts_head','accural','debit'),(6430,3,73,3,1,'','accounts_head','accural','credit'),(6431,2,8,2,1,'','accounts_head','accural','credit'),(6432,2,8,84,1,'','accounts_head','accural','debit'),(6433,2,10,31,1,'','accounts_head','accural','credit'),(6434,2,10,2,1,'','accounts_head','accural','debit'),(6435,2,11,1,1,'','secondary_account','accural','credit'),(6436,2,11,2,1,'','accounts_head','accural','debit'),(6437,2,11,1,1,'','secondary_account','cash_equivalent','credit'),(6438,2,11,25,1,'','accounts_head','cash_equivalent','debit'),(6439,2,12,30,1,'','accounts_head','accural','credit'),(6440,2,12,2,1,'','accounts_head','accural','debit'),(6441,2,105,3,1,'','accounts_head','accural','debit'),(6442,2,105,46,1,'','accounts_head','accural','credit'),(6443,4,13,2,1,'','accounts_head','accural','credit'),(6444,4,13,85,1,'','accounts_head','accural','debit'),(6445,4,15,2,1,'','accounts_head','accural','debit'),(6446,4,15,86,1,'','accounts_head','accural','credit'),(6447,4,17,1,1,'','secondary_account','accural','credit'),(6448,4,17,2,1,'','accounts_head','accural','debit'),(6449,4,17,1,1,'','secondary_account','cash_equivalent','credit'),(6450,4,17,85,1,'','accounts_head','cash_equivalent','debit'),(6451,4,18,1,1,'','secondary_account','accural','debit'),(6452,4,18,2,1,'','accounts_head','accural','credit'),(6453,4,18,1,1,'','secondary_account','cash_equivalent','debit'),(6454,4,18,86,1,'','accounts_head','cash_equivalent','credit'),(6455,4,19,30,1,'','accounts_head','accural','credit'),(6456,4,19,2,1,'','accounts_head','accural','debit'),(6457,4,20,39,1,'','accounts_head','accural','debit'),(6458,4,20,2,1,'','accounts_head','accural','credit'),(6459,4,74,36,1,'','accounts_head','accural','debit'),(6460,4,74,3,1,'','accounts_head','accural','credit'),(6461,4,103,3,1,'','accounts_head','accural','debit'),(6462,4,103,46,1,'','accounts_head','accural','credit'),(6463,5,21,2,1,'','accounts_head','accural','credit'),(6464,5,21,25,1,'','accounts_head','accural','debit'),(6465,6,23,34,1,'','accounts_head','accural','debit'),(6466,6,23,15,1,'','accounts_head','accural','credit'),(6467,6,64,35,1,'','accounts_head','accural','debit'),(6468,6,64,15,1,'','accounts_head','accural','credit'),(6469,6,24,26,1,'','accounts_head','accural','credit'),(6470,6,24,15,1,'','accounts_head','accural','debit'),(6471,6,25,33,1,'','accounts_head','accural','debit'),(6472,6,25,15,1,'','accounts_head','accural','credit'),(6473,6,26,15,1,'','accounts_head','accural','credit'),(6474,6,26,42,1,'','accounts_head','accural','debit'),(6475,6,28,1,1,'','secondary_account','accural','credit'),(6476,6,28,15,1,'','accounts_head','accural','debit'),(6477,6,28,1,1,'','secondary_account','cash_equivalent','credit'),(6478,6,28,42,1,'','accounts_head','cash_equivalent','debit'),(6479,6,29,30,1,'','accounts_head','accural','credit'),(6480,6,29,15,1,'','accounts_head','accural','debit'),(6481,6,101,3,1,'','accounts_head','accural','debit'),(6482,6,101,19,1,'','accounts_head','accural','credit'),(6483,7,30,15,1,'','accounts_head','accural','debit'),(6484,7,30,42,1,'','accounts_head','accural','credit'),(6485,7,32,40,1,'','accounts_head','accural','debit'),(6486,7,32,15,1,'','accounts_head','accural','credit'),(6487,7,33,1,1,'','secondary_account','accural','debit'),(6488,7,33,15,1,'','accounts_head','accural','credit'),(6489,7,33,1,1,'','secondary_account','cash_equivalent','debit'),(6490,7,33,42,1,'','accounts_head','cash_equivalent','credit'),(6491,7,34,39,1,'','accounts_head','accural','debit'),(6492,7,34,15,1,'','accounts_head','accural','credit'),(6493,7,71,19,1,'','accounts_head','accural','debit'),(6494,7,71,3,1,'','accounts_head','accural','credit'),(6495,8,72,119,1,'','accounts_head','accural','debit'),(6496,8,72,3,1,'','accounts_head','accural','credit'),(6497,9,39,3,1,'','accounts_head','accural','debit'),(6498,9,39,19,1,'','accounts_head','accural','credit'),(6499,10,70,36,1,'','accounts_head','accural','debit'),(6500,10,70,3,1,'','accounts_head','accural','credit'),(6501,15,55,1,1,'','secondary_account','accural','debit'),(6502,15,55,48,1,'','accounts_head','accural','credit'),(6503,15,55,1,1,'','secondary_account','cash_equivalent','debit'),(6504,15,55,48,1,'','accounts_head','cash_equivalent','credit'),(6505,15,51522,22,1,'','secondary_account','accural','credit'),(6506,15,51522,6,1,'','accounts_head','accural','debit'),(6507,16,57,1,1,'','secondary_account','accural','credit'),(6508,16,57,49,1,'','accounts_head','accural','debit'),(6509,16,57,1,1,'','secondary_account','cash_equivalent','credit'),(6510,16,57,49,1,'','accounts_head','cash_equivalent','debit'),(6511,16,5164,4,1,'','secondary_account','accural','debit'),(6512,16,5164,21,1,'','accounts_head','accural','credit'),(6513,16,5168,8,1,'','secondary_account','accural','debit'),(6514,16,5168,21,1,'','accounts_head','accural','credit'),(6515,16,51613,13,1,'','secondary_account','accural','debit'),(6516,16,51613,18,1,'','accounts_head','accural','credit'),(6517,16,51617,17,1,'','secondary_account','accural','credit'),(6518,16,51617,8,1,'','accounts_head','accural','debit'),(6519,16,51627,27,1,'','secondary_account','accural','debit'),(6520,16,51627,17,1,'','accounts_head','accural','credit'),(6521,16,51628,28,1,'','secondary_account','accural','debit'),(6522,16,51628,17,1,'','accounts_head','accural','credit'),(6523,16,51632,32,1,'','secondary_account','accural','debit'),(6524,16,51632,17,1,'','accounts_head','accural','credit'),(6525,29,81,1,1,'','secondary_account','accural','debit'),(6526,29,81,91,1,'','accounts_head','accural','credit'),(6527,29,81,1,1,'','secondary_account','cash_equivalent','debit'),(6528,29,81,91,1,'','accounts_head','cash_equivalent','credit'),(6529,29,121,91,1,'','accounts_head','accural','debit'),(6530,29,121,90,1,'','accounts_head','accural','credit'),(6531,29,52938,38,1,'','secondary_account','accural','debit'),(6532,29,52938,2,1,'','accounts_head','accural','credit'),(6533,30,82,1,1,'','secondary_account','accural','credit'),(6534,30,82,93,1,'','accounts_head','accural','debit'),(6535,30,82,1,1,'','secondary_account','cash_equivalent','credit'),(6536,30,82,93,1,'','accounts_head','cash_equivalent','debit'),(6537,30,122,93,1,'','accounts_head','accural','credit'),(6538,30,122,92,1,'','accounts_head','accural','debit'),(6539,30,53039,39,1,'','secondary_account','accural','credit'),(6540,30,53039,15,1,'','accounts_head','accural','debit'),(6541,26,76,1,1,'','secondary_account','accural','credit'),(6542,26,76,12,1,'','accounts_head','accural','debit'),(6543,26,76,1,1,'','secondary_account','cash_equivalent','credit'),(6544,26,76,12,1,'','accounts_head','cash_equivalent','debit'),(6545,27,77,1,1,'','secondary_account','accural','debit'),(6546,27,77,12,1,'','accounts_head','accural','credit'),(6547,27,77,1,1,'','secondary_account','cash_equivalent','debit'),(6548,27,77,12,1,'','accounts_head','cash_equivalent','credit'),(6549,47,124,1,1,'','secondary_account','accural','credit'),(6550,47,124,15,1,'','accounts_head','accural','debit'),(6551,47,124,1,1,'','secondary_account','cash_equivalent','credit'),(6552,47,124,15,1,'','accounts_head','cash_equivalent','debit'),(6553,49,125,1,1,'','secondary_account','accural','debit'),(6554,49,125,2,1,'','accounts_head','accural','credit'),(6555,49,125,1,1,'','secondary_account','cash_equivalent','debit'),(6556,49,125,25,1,'','accounts_head','cash_equivalent','credit'),(6557,49,126,2,1,'','accounts_head','accural','debit'),(6558,49,126,25,1,'','accounts_head','accural','credit'),(6559,50,127,1,1,'','secondary_account','accural','credit'),(6560,50,127,15,1,'','accounts_head','accural','debit'),(6561,50,127,1,1,'','secondary_account','cash_equivalent','credit'),(6562,50,127,136,1,'','accounts_head','cash_equivalent','debit'),(6563,50,128,15,1,'','accounts_head','accural','credit'),(6564,50,128,136,1,'','accounts_head','accural','debit'),(6565,28,79,24,1,'','accounts_head','accural','credit'),(6566,28,79,13,1,'','accounts_head','accural','debit'),(6567,14,50,125,1,'','accounts_head','accural','debit'),(6568,14,50,3,1,'','accounts_head','accural','credit'),(6569,14,52,3,1,'','accounts_head','accural','debit'),(6570,14,52,126,1,'','accounts_head','accural','credit'),(6571,40,106,125,1,'','accounts_head','accural','debit'),(6572,40,106,3,1,'','accounts_head','accural','credit'),(6573,40,107,3,1,'','accounts_head','accural','debit'),(6574,40,107,127,1,'','accounts_head','accural','credit'),(6575,41,112,128,1,'','accounts_head','accural','debit'),(6576,41,112,3,1,'','accounts_head','accural','credit'),(6577,41,113,3,1,'','accounts_head','accural','debit'),(6578,41,113,126,1,'','accounts_head','accural','credit'),(6579,43,117,129,1,'','accounts_head','accural','debit'),(6580,43,117,3,1,'','accounts_head','accural','credit'),(6581,43,118,3,1,'','accounts_head','accural','debit'),(6582,43,118,126,1,'','accounts_head','accural','credit'),(6583,17,58,3,1,'','accounts_head','accural','debit'),(6584,17,58,79,1,'','accounts_head','accural','credit'),(6585,18,60,2,1,'','accounts_head','accural','debit'),(6586,18,60,76,1,'','accounts_head','accural','credit'),(6587,18,78,15,1,'','accounts_head','accural','credit'),(6588,18,78,77,1,'','accounts_head','accural','debit'),(6589,19,61,1,1,'','secondary_account','accural','debit'),(6590,19,61,78,1,'','accounts_head','accural','credit'),(6591,19,61,1,1,'','secondary_account','cash_equivalent','debit'),(6592,19,61,78,1,'','accounts_head','cash_equivalent','credit');
/*!40000 ALTER TABLE `document_elements_in_accounts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `document_elements_in_accounts` with 203 row(s)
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

/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on: Fri, 27 Jan 2023 11:35:37 +0600
