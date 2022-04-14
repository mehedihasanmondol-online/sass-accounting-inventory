-- mysqldump-php https://github.com/ifsnop/mysqldump-php
--
-- Host: localhost	Database: admin_digitcare
-- ------------------------------------------------------
-- Server version 	5.5.5-10.1.48-MariaDB-0+deb9u2
-- Date: Thu, 14 Apr 2022 09:44:12 +0600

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
) ENGINE=InnoDB AUTO_INCREMENT=96 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_heads`
--

LOCK TABLES `accounts_heads` WRITE;
/*!40000 ALTER TABLE `accounts_heads` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_heads` VALUES (1,1,1,'Cash on Hand','','','2022-02-16 11:44:58',1,'cash',0.0000000000),(2,2,1,'Accounts Receivable','','','2022-02-16 11:45:22',1,'',0.0000000000),(3,3,1,'Inventory','','','2022-02-16 11:45:41',1,'',0.0000000000),(4,4,1,'Property','','','2022-02-16 11:46:03',1,'',0.0000000000),(5,5,1,'Decrease in value','','','2022-02-16 11:46:26',1,'',0.0000000000),(6,6,1,'Short-Term','','','2022-02-16 11:46:49',1,'',0.0000000000),(7,7,1,'Long-Term','','','2022-02-16 11:47:14',1,'',0.0000000000),(8,8,1,'Investment','','','2022-02-16 11:47:35',1,'',0.0000000000),(9,9,1,'Customer opening balance','','','2022-02-16 11:47:55',2,'',0.0000000000),(10,9,1,'Stock opening balance','','','2022-02-16 11:48:05',2,'',0.0000000000),(11,9,1,'Cash and Bank opening balance','','','2022-02-16 11:48:13',2,'',0.0000000000),(12,10,1,'Cash and Bank Transfer','','','2022-02-16 11:48:37',1,'',0.0000000000),(13,10,1,'Earning transfer','','','2022-02-16 11:48:46',1,'',0.0000000000),(14,11,1,'Bank loan','','','2022-02-16 11:49:29',1,'',0.0000000000),(15,12,1,'Accounts Payable','','','2022-02-16 11:49:50',1,'',0.0000000000),(16,13,1,'Vat','','','2022-02-16 11:50:15',1,'',0.0000000000),(17,14,1,'Short-Term','','','2022-02-16 11:50:36',1,'',0.0000000000),(18,14,1,'To tax authority','','','2022-02-16 11:50:46',1,'',0.0000000000),(19,14,1,'Inventory adjustment','','','2022-02-16 11:50:55',1,'',0.0000000000),(20,14,1,'Cash adjustment','','','2022-02-16 11:51:03',1,'',0.0000000000),(21,15,1,'Long-Term','','','2022-02-16 11:51:32',1,'',0.0000000000),(22,16,1,'Opening supplier balance','','','2022-02-16 11:51:52',1,'',0.0000000000),(23,17,1,'Owner Investment / Drawings','','','2022-02-16 11:52:30',1,'',0.0000000000),(24,18,1,'Owner\'s Equity','','','2022-02-16 11:52:46',1,'',0.0000000000),(25,20,1,'Sales','','','2022-02-16 11:53:39',1,'',0.0000000000),(26,21,1,'Purchase discount','','','2022-02-16 11:53:59',1,'',0.0000000000),(27,22,1,'Other income','','','2022-02-16 11:54:17',1,'',0.0000000000),(28,23,1,'Transport cost','','','2022-02-16 11:54:34',1,'',0.0000000000),(29,23,1,'Labor cost','','','2022-02-16 11:54:44',1,'',0.0000000000),(30,23,1,'Round amount in','','','2022-02-16 11:54:51',1,'',0.0000000000),(31,23,1,'Return policy reduce','','','2022-02-16 11:55:00',1,'',0.0000000000),(32,24,1,'Operating income','','','2022-02-16 11:55:17',1,'',0.0000000000),(33,25,1,'Purchase vat','','','2022-02-16 11:55:49',1,'',0.0000000000),(34,25,1,'Transport cost','','','2022-02-16 11:55:58',1,'',0.0000000000),(35,25,1,'Labor cost','','','2022-02-16 11:56:08',1,'',0.0000000000),(36,26,1,'Cost of Goods Sold','','','2022-02-16 11:56:25',1,'',0.0000000000),(37,27,1,'Payroll â€“ Salary & Wages','','','2022-02-16 11:56:43',1,'',0.0000000000),(38,28,1,'Other expense','','','2022-02-16 11:57:02',1,'',0.0000000000),(39,29,1,'Round amount out','','','2022-02-16 11:57:23',1,'',0.0000000000),(40,29,1,'Return fine','','','2022-02-16 11:57:30',1,'',0.0000000000),(41,30,1,'Invoice discount','','','2022-02-16 11:57:52',1,'',0.0000000000),(42,31,1,'Resale items','','','2022-02-16 11:58:12',1,'',0.0000000000),(43,32,1,'Office rent','','','2022-02-16 11:58:32',1,'',0.0000000000),(44,33,2,'Stock','','','2022-02-16 11:59:52',1,'',0.0000000000),(45,33,2,'Size stock','','','2022-02-16 11:59:59',2,'',0.0000000000),(46,14,1,'Inventory return','','','2022-02-16 15:04:20',1,'',0.0000000000),(47,14,1,'Inventory purchase','','','2022-02-16 15:43:40',2,'',0.0000000000),(48,14,1,'Income via voucher','','','2022-02-16 16:28:43',1,'',0.0000000000),(49,6,1,'Expense via voucher','','','2022-02-16 16:29:04',1,'',0.0000000000),(50,1,1,'Islami Bank Bangladesh Ltd.','A/C: 20502220100012015','','2022-02-16 19:32:18',1,'bank',0.0000000000),(51,1,1,'Alarafha islami Bank Bangladesh Ltd.','A/C: 1171020000981','','2022-02-16 19:32:51',1,'bank',0.0000000000),(52,32,1,'Business Promotion','','','2022-02-16 19:35:41',1,'',0.0000000000),(53,32,1,'Cartage & Freight','','','2022-02-16 19:36:18',1,'',0.0000000000),(54,32,1,'Contribution Fund','','','2022-02-16 19:36:48',1,'',0.0000000000),(55,32,1,'Directors Remuneration','','','2022-02-16 19:37:06',1,'',0.0000000000),(56,32,1,'Electricity Bill','','','2022-02-16 19:37:18',1,'',0.0000000000),(57,32,1,'Entertainment','','','2022-02-16 19:37:29',1,'',0.0000000000),(58,32,1,'Fees & Expenses','','','2022-02-16 19:37:40',1,'',0.0000000000),(59,32,1,'House Maintenance','','','2022-02-16 19:38:04',1,'',0.0000000000),(60,32,1,'Insurance','','','2022-02-16 19:38:15',1,'',0.0000000000),(61,32,1,'Mailing & Communication','','','2022-02-16 19:38:30',1,'',0.0000000000),(62,32,1,'Misc. Expenses','','','2022-02-16 19:38:46',1,'',0.0000000000),(63,32,1,'Mobile Bill','','','2022-02-16 19:38:58',1,'',0.0000000000),(64,32,1,'News Paper Bill','','','2022-02-16 19:39:09',1,'',0.0000000000),(65,32,1,'Office Maintenance','','','2022-02-16 19:39:22',1,'',0.0000000000),(66,32,1,'Operational Maintenance','','','2022-02-16 19:39:36',1,'',0.0000000000),(67,32,1,' Paper & Stationary','','','2022-02-16 19:39:57',1,'',0.0000000000),(68,32,1,'Salary & Allowances','','','2022-02-16 19:40:09',1,'',0.0000000000),(69,32,1,'Sales Commission','','','2022-02-16 19:40:22',1,'',0.0000000000),(70,32,1,'Tender Schedule','','','2022-02-16 19:40:34',1,'',0.0000000000),(71,32,1,'Travelling Conveyance','','','2022-02-16 19:40:49',1,'',0.0000000000),(72,32,1,'Vehicle Maintenance','','','2022-02-16 19:40:59',1,'',0.0000000000),(73,32,1,' Water & Sewerage Bill','','','2022-02-16 19:41:10',1,'',0.0000000000),(74,14,1,'Advance collection from customer','','','2022-02-16 20:58:53',1,'',0.0000000000),(75,6,1,'Advance payment to supplier','','','2022-02-16 20:58:25',1,'',0.0000000000),(76,18,1,'Customer opening balance','','','2022-03-01 12:16:31',1,'',0.0000000000),(77,18,1,'Supplier opening balance','','','2022-03-01 12:16:48',1,'',0.0000000000),(78,17,1,'Opening cash and bank','','','2022-03-01 12:17:35',1,'',0.0000000000),(79,18,1,'Opening stock','','','2022-03-01 12:19:42',1,'',0.0000000000),(80,34,1,'Sales return','','','2022-03-02 13:06:05',2,'',0.0000000000),(81,34,1,'Change in','','','2022-03-02 13:06:13',2,'',0.0000000000),(82,35,1,'Sales return','','','2022-03-02 13:15:51',2,'',0.0000000000),(83,35,1,'Change in','','','2022-03-02 13:16:01',2,'',0.0000000000),(84,25,1,'Sales return','','','2022-03-02 13:18:36',1,'',0.0000000000),(85,25,1,'Change in','','','2022-03-02 13:18:43',1,'',0.0000000000),(86,20,1,'Change out','','','2022-03-02 13:20:47',1,'',0.0000000000),(87,1,1,'Customer wallet','','','2022-03-04 21:01:10',2,'self',0.0000000000),(88,36,1,'Bulk collection','','','2022-03-05 15:43:51',2,'',0.0000000000),(89,37,1,'Bulk payment','','','2022-03-05 15:44:16',2,'',0.0000000000),(90,38,1,'Bulk collection','','','2022-03-05 16:01:41',1,'',0.0000000000),(91,20,1,'Bulk income from invoice','','','2022-03-05 16:10:31',1,'',0.0000000000),(92,39,1,'Bulk payment','','','2022-03-05 16:14:15',1,'',0.0000000000),(93,25,1,'Bulk payment to bill','','','2022-03-05 16:15:49',1,'',0.0000000000),(94,14,1,'Inventory finish goods','','','2022-04-05 12:54:14',1,'',0.0000000000),(95,14,1,'Inventory pipeline','','','2022-04-05 12:58:27',1,'',0.0000000000);
/*!40000 ALTER TABLE `accounts_heads` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_heads` with 95 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_mask`
--

LOCK TABLES `accounts_mask` WRITE;
/*!40000 ALTER TABLE `accounts_mask` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_mask` VALUES (1,44,2,'stock'),(2,45,2,'size_stock'),(26,26,1,'cost_of_goods_sold'),(27,32,1,'operating_expense'),(28,25,1,'operating_expense_other'),(29,2,1,'accounts_receivable'),(30,15,1,'accounts_payable'),(31,1,1,'bank_cash'),(32,25,1,'sale'),(33,42,1,'purchase'),(34,3,1,'inventory'),(35,16,1,'sales_tax');
/*!40000 ALTER TABLE `accounts_mask` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_mask` with 12 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=322 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_report_templates`
--

LOCK TABLES `accounts_report_templates` WRITE;
/*!40000 ALTER TABLE `accounts_report_templates` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_report_templates` VALUES (303,'voucher_accounts',28,1,'payment'),(304,'voucher_accounts',13,1,'payment'),(305,'voucher_accounts',17,1,'payment'),(306,'voucher_accounts',27,1,'payment'),(307,'voucher_accounts',32,1,'payment'),(308,'voucher_accounts',39,1,'payment_to_supplier'),(309,'voucher_accounts',4,1,'collection'),(310,'voucher_accounts',22,1,'collection'),(311,'voucher_accounts',38,1,'collection_from_customer'),(312,'cash_flow',20,1,'operating_activities'),(313,'cash_flow',18,1,'operating_activities'),(314,'cash_flow',31,1,'operating_activities'),(315,'cash_flow',32,1,'operating_activities'),(316,'cash_flow',24,1,'operating_activities'),(317,'cash_flow',25,1,'operating_activities'),(318,'cash_flow',4,1,'investing_activities'),(319,'cash_flow',2,1,'investing_activities'),(320,'cash_flow',17,1,'financing_activities'),(321,'cash_flow',11,1,'financing_activities');
/*!40000 ALTER TABLE `accounts_report_templates` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_report_templates` with 19 row(s)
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
  KEY `business_type_id` (`business_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4509 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_elements_in_accounts`
--

LOCK TABLES `document_elements_in_accounts` WRITE;
/*!40000 ALTER TABLE `document_elements_in_accounts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `document_elements_in_accounts` VALUES (4338,3,7,44,2,'','accounts_head','accural','credit'),(4339,3,63,44,2,'','accounts_head','accural','credit'),(4340,2,9,44,2,'','accounts_head','accural','debit'),(4341,4,14,44,2,'','accounts_head','accural','debit'),(4342,4,16,44,2,'','accounts_head','accural','credit'),(4343,6,27,44,2,'','accounts_head','accural','debit'),(4344,7,31,44,2,'','accounts_head','accural','credit'),(4345,8,36,44,2,'','accounts_head','accural','credit'),(4346,9,40,44,2,'','accounts_head','accural','debit'),(4347,10,43,44,2,'','accounts_head','accural','credit'),(4348,14,51,44,2,'','accounts_head','accural','credit'),(4349,14,53,44,2,'','accounts_head','accural','debit'),(4350,40,108,44,2,'','accounts_head','accural','credit'),(4351,40,109,44,2,'','accounts_head','accural','debit'),(4352,41,114,44,2,'','accounts_head','accural','credit'),(4353,41,115,44,2,'','accounts_head','accural','debit'),(4354,17,59,44,2,'','accounts_head','accural','debit'),(4355,1,1,28,1,'','accounts_head','accural','credit'),(4356,1,1,2,1,'','accounts_head','accural','debit'),(4357,1,2,41,1,'','accounts_head','accural','debit'),(4358,1,2,2,1,'','accounts_head','accural','credit'),(4359,1,3,16,1,'','accounts_head','accural','credit'),(4360,1,3,2,1,'','accounts_head','accural','debit'),(4361,1,4,25,1,'','accounts_head','accural','credit'),(4362,1,4,2,1,'','accounts_head','accural','debit'),(4363,1,5,1,1,'','secondary_account','accural','debit'),(4364,1,5,2,1,'','accounts_head','accural','credit'),(4365,1,5,1,1,'','secondary_account','cash_equivalent','debit'),(4366,1,5,25,1,'','accounts_head','cash_equivalent','credit'),(4367,1,6,39,1,'','accounts_head','accural','debit'),(4368,1,6,2,1,'','accounts_head','accural','credit'),(4369,1,62,29,1,'','accounts_head','accural','credit'),(4370,1,62,2,1,'','accounts_head','accural','debit'),(4371,3,73,36,1,'','accounts_head','accural','debit'),(4372,3,73,3,1,'','accounts_head','accural','credit'),(4373,2,8,2,1,'','accounts_head','accural','credit'),(4374,2,8,84,1,'','accounts_head','accural','debit'),(4375,2,10,31,1,'','accounts_head','accural','credit'),(4376,2,10,2,1,'','accounts_head','accural','debit'),(4377,2,11,1,1,'','secondary_account','accural','credit'),(4378,2,11,2,1,'','accounts_head','accural','debit'),(4379,2,11,1,1,'','secondary_account','cash_equivalent','credit'),(4380,2,11,25,1,'','accounts_head','cash_equivalent','debit'),(4381,2,12,30,1,'','accounts_head','accural','credit'),(4382,2,12,2,1,'','accounts_head','accural','debit'),(4383,2,105,3,1,'','accounts_head','accural','debit'),(4384,2,105,46,1,'','accounts_head','accural','credit'),(4385,4,13,2,1,'','accounts_head','accural','credit'),(4386,4,13,85,1,'','accounts_head','accural','debit'),(4387,4,15,2,1,'','accounts_head','accural','debit'),(4388,4,15,86,1,'','accounts_head','accural','credit'),(4389,4,17,1,1,'','secondary_account','accural','credit'),(4390,4,17,2,1,'','accounts_head','accural','debit'),(4391,4,17,1,1,'','secondary_account','cash_equivalent','credit'),(4392,4,17,85,1,'','accounts_head','cash_equivalent','debit'),(4393,4,18,1,1,'','secondary_account','accural','debit'),(4394,4,18,2,1,'','accounts_head','accural','credit'),(4395,4,18,1,1,'','secondary_account','cash_equivalent','debit'),(4396,4,18,86,1,'','accounts_head','cash_equivalent','credit'),(4397,4,19,30,1,'','accounts_head','accural','credit'),(4398,4,19,2,1,'','accounts_head','accural','debit'),(4399,4,20,39,1,'','accounts_head','accural','debit'),(4400,4,20,2,1,'','accounts_head','accural','credit'),(4401,4,74,36,1,'','accounts_head','accural','debit'),(4402,4,74,3,1,'','accounts_head','accural','credit'),(4403,4,103,3,1,'','accounts_head','accural','debit'),(4404,4,103,46,1,'','accounts_head','accural','credit'),(4405,5,21,2,1,'','accounts_head','accural','credit'),(4406,5,21,25,1,'','accounts_head','accural','debit'),(4407,6,23,34,1,'','accounts_head','accural','debit'),(4408,6,23,15,1,'','accounts_head','accural','credit'),(4409,6,64,35,1,'','accounts_head','accural','debit'),(4410,6,64,15,1,'','accounts_head','accural','credit'),(4411,6,24,26,1,'','accounts_head','accural','credit'),(4412,6,24,15,1,'','accounts_head','accural','debit'),(4413,6,25,33,1,'','accounts_head','accural','debit'),(4414,6,25,15,1,'','accounts_head','accural','credit'),(4415,6,26,15,1,'','accounts_head','accural','credit'),(4416,6,26,42,1,'','accounts_head','accural','debit'),(4417,6,28,1,1,'','secondary_account','accural','credit'),(4418,6,28,15,1,'','accounts_head','accural','debit'),(4419,6,28,1,1,'','secondary_account','cash_equivalent','credit'),(4420,6,28,42,1,'','accounts_head','cash_equivalent','debit'),(4421,6,29,30,1,'','accounts_head','accural','credit'),(4422,6,29,15,1,'','accounts_head','accural','debit'),(4423,6,101,3,1,'','accounts_head','accural','debit'),(4424,6,101,19,1,'','accounts_head','accural','credit'),(4425,7,30,15,1,'','accounts_head','accural','debit'),(4426,7,30,42,1,'','accounts_head','accural','credit'),(4427,7,32,40,1,'','accounts_head','accural','debit'),(4428,7,32,15,1,'','accounts_head','accural','credit'),(4429,7,33,1,1,'','secondary_account','accural','debit'),(4430,7,33,15,1,'','accounts_head','accural','credit'),(4431,7,33,1,1,'','secondary_account','cash_equivalent','debit'),(4432,7,33,42,1,'','accounts_head','cash_equivalent','credit'),(4433,7,34,39,1,'','accounts_head','accural','debit'),(4434,7,34,15,1,'','accounts_head','accural','credit'),(4435,7,71,36,1,'','accounts_head','accural','debit'),(4436,7,71,3,1,'','accounts_head','accural','credit'),(4437,8,72,36,1,'','accounts_head','accural','debit'),(4438,8,72,3,1,'','accounts_head','accural','credit'),(4439,9,39,3,1,'','accounts_head','accural','debit'),(4440,9,39,19,1,'','accounts_head','accural','credit'),(4441,10,70,36,1,'','accounts_head','accural','debit'),(4442,10,70,3,1,'','accounts_head','accural','credit'),(4443,15,55,1,1,'','secondary_account','accural','debit'),(4444,15,55,48,1,'','accounts_head','accural','credit'),(4445,15,55,1,1,'','secondary_account','cash_equivalent','debit'),(4446,15,55,48,1,'','accounts_head','cash_equivalent','credit'),(4447,15,5154,4,1,'','secondary_account','accural','debit'),(4448,15,5154,8,1,'','accounts_head','accural','credit'),(4449,15,51522,22,1,'','secondary_account','accural','credit'),(4450,15,51522,6,1,'','accounts_head','accural','debit'),(4451,16,57,1,1,'','secondary_account','accural','credit'),(4452,16,57,49,1,'','accounts_head','accural','debit'),(4453,16,57,1,1,'','secondary_account','cash_equivalent','credit'),(4454,16,57,49,1,'','accounts_head','cash_equivalent','debit'),(4455,16,51613,13,1,'','secondary_account','accural','debit'),(4456,16,51613,18,1,'','accounts_head','accural','credit'),(4457,16,51617,17,1,'','secondary_account','accural','credit'),(4458,16,51617,24,1,'','accounts_head','accural','debit'),(4459,16,51627,27,1,'','secondary_account','accural','debit'),(4460,16,51627,6,1,'','accounts_head','accural','credit'),(4461,16,51628,28,1,'','secondary_account','accural','debit'),(4462,16,51628,6,1,'','accounts_head','accural','credit'),(4463,16,51632,32,1,'','secondary_account','accural','debit'),(4464,16,51632,6,1,'','accounts_head','accural','credit'),(4465,29,81,1,1,'','secondary_account','accural','debit'),(4466,29,81,91,1,'','accounts_head','accural','credit'),(4467,29,81,1,1,'','secondary_account','cash_equivalent','debit'),(4468,29,81,91,1,'','accounts_head','cash_equivalent','credit'),(4469,29,52938,38,1,'','secondary_account','accural','debit'),(4470,29,52938,2,1,'','accounts_head','accural','credit'),(4471,30,82,1,1,'','secondary_account','accural','credit'),(4472,30,82,93,1,'','accounts_head','accural','debit'),(4473,30,82,1,1,'','secondary_account','cash_equivalent','credit'),(4474,30,82,93,1,'','accounts_head','cash_equivalent','debit'),(4475,30,53039,39,1,'','secondary_account','accural','credit'),(4476,30,53039,15,1,'','accounts_head','accural','debit'),(4477,26,76,1,1,'','secondary_account','accural','credit'),(4478,26,76,12,1,'','accounts_head','accural','debit'),(4479,26,76,1,1,'','secondary_account','cash_equivalent','credit'),(4480,26,76,12,1,'','accounts_head','cash_equivalent','debit'),(4481,27,77,1,1,'','secondary_account','accural','debit'),(4482,27,77,12,1,'','accounts_head','accural','credit'),(4483,27,77,1,1,'','secondary_account','cash_equivalent','debit'),(4484,27,77,12,1,'','accounts_head','cash_equivalent','debit'),(4485,28,79,24,1,'','accounts_head','accural','credit'),(4486,28,79,13,1,'','accounts_head','accural','debit'),(4487,14,50,36,1,'','accounts_head','accural','debit'),(4488,14,50,3,1,'','accounts_head','accural','credit'),(4489,14,52,3,1,'','accounts_head','accural','debit'),(4490,14,52,94,1,'','accounts_head','accural','credit'),(4491,40,106,36,1,'','accounts_head','accural','debit'),(4492,40,106,3,1,'','accounts_head','accural','credit'),(4493,40,107,3,1,'','accounts_head','accural','debit'),(4494,40,107,95,1,'','accounts_head','accural','credit'),(4495,41,112,3,1,'','accounts_head','accural','credit'),(4496,41,112,95,1,'','accounts_head','accural','debit'),(4497,41,113,3,1,'','accounts_head','accural','debit'),(4498,41,113,94,1,'','accounts_head','accural','credit'),(4499,17,58,3,1,'','accounts_head','accural','debit'),(4500,17,58,79,1,'','accounts_head','accural','credit'),(4501,18,60,2,1,'','accounts_head','accural','debit'),(4502,18,60,76,1,'','accounts_head','accural','credit'),(4503,18,78,15,1,'','accounts_head','accural','credit'),(4504,18,78,77,1,'','accounts_head','accural','debit'),(4505,19,61,1,1,'','secondary_account','accural','debit'),(4506,19,61,78,1,'','accounts_head','accural','credit'),(4507,19,61,1,1,'','secondary_account','cash_equivalent','debit'),(4508,19,61,78,1,'','accounts_head','cash_equivalent','credit');
/*!40000 ALTER TABLE `document_elements_in_accounts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `document_elements_in_accounts` with 171 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `secondary_accounts`
--

LOCK TABLES `secondary_accounts` WRITE;
/*!40000 ALTER TABLE `secondary_accounts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `secondary_accounts` VALUES (1,1,1,'Cash and Bank','','','2022-02-16 11:44:45',1),(2,1,1,'Expected Payments from Customers','','','2022-02-16 11:45:11',1),(3,1,1,'Inventory','','','2022-02-16 11:45:32',1),(4,1,1,'Property, Plant, Equipment','','','2022-02-16 11:45:54',1),(5,1,1,'Depreciation and Amortization','','','2022-02-16 11:46:13',1),(6,1,1,'Other Short-Term Asset','','','2022-02-16 11:46:36',1),(7,1,1,'Other Long-Term Asset','','','2022-02-16 11:47:01',1),(8,1,1,'Investments','','','2022-02-16 11:47:26',1),(9,1,1,'Opening balance','','','2022-02-16 11:47:46',2),(10,1,1,'Transfer','','','2022-02-16 11:48:28',1),(11,2,1,'Loan','','','2022-02-16 11:49:21',1),(12,2,1,'Expected Payments to Supplier','','','2022-02-16 11:49:40',1),(13,2,1,'Sales Taxes','','','2022-02-16 11:50:06',1),(14,2,1,'Other Short-Term Liability','','','2022-02-16 11:50:25',1),(15,2,1,'Other Long-Term Liability','','','2022-02-16 11:51:21',1),(16,2,1,'Opening balance','','','2022-02-16 11:51:43',1),(17,3,1,'Business Owner Contribution and Drawing','','','2022-02-16 11:52:20',1),(18,3,1,'Retained Earnings','','','2022-02-16 11:52:38',1),(19,3,1,'INCOME','','','2022-02-16 11:52:58',2),(20,4,1,'Income','','','2022-02-16 11:53:32',1),(21,4,1,'Discount','','','2022-02-16 11:53:49',1),(22,4,1,'Other Income','','','2022-02-16 11:54:07',1),(23,4,1,'Gain On','','','2022-02-16 11:54:26',1),(24,4,1,'Operating income','','','2022-02-16 11:55:08',1),(25,5,1,'System Expense','','','2022-02-16 11:55:40',1),(26,5,1,'Cost of Goods Sold','','','2022-02-16 11:56:16',1),(27,5,1,'Payroll Expense','','','2022-02-16 11:56:36',1),(28,5,1,'Other expense','','','2022-02-16 11:56:53',1),(29,5,1,'Loss On','','','2022-02-16 11:57:11',1),(30,5,1,'Discount','','','2022-02-16 11:57:41',1),(31,5,1,'Purchase','','','2022-02-16 11:58:02',1),(32,5,1,'Operating Expense','','','2022-02-16 11:58:22',1),(33,6,2,'Stock','','','2022-02-16 11:59:49',1),(34,2,1,'Return','','','2022-03-02 13:05:54',2),(35,5,1,'Return','','','2022-03-02 13:15:40',2),(36,4,1,'Bulk collection','','','2022-03-05 15:43:40',2),(37,5,1,'Bulk payment','','','2022-03-05 15:44:06',2),(38,1,1,'Bulk collection','','','2022-03-05 16:01:30',1),(39,2,1,'Bulk payment','','','2022-03-05 16:14:05',1);
/*!40000 ALTER TABLE `secondary_accounts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `secondary_accounts` with 39 row(s)
--

/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on: Thu, 14 Apr 2022 09:44:12 +0600
