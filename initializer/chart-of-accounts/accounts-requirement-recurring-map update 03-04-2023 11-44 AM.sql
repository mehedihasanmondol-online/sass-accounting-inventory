-- mysqldump-php https://github.com/ifsnop/mysqldump-php
--
-- Host: localhost	Database: accounting_inventory
-- ------------------------------------------------------
-- Server version 	5.5.5-10.1.33-MariaDB
-- Date: Mon, 03 Apr 2023 11:44:02 +0600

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
  `api_configuration` text NOT NULL,
  `api_configuration_type` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `secondary_account_id` (`secondary_account_id`),
  KEY `business_type_id` (`business_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=145 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_heads`
--

LOCK TABLES `accounts_heads` WRITE;
/*!40000 ALTER TABLE `accounts_heads` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_heads` VALUES (1,1,1,'Cash on Hand - NTS','','','2022-04-20 11:51:18',1,'cash',0.0000000000,'',''),(2,2,1,'Accounts Receivable','','','2022-02-16 11:45:22',1,'',0.0000000000,'',''),(3,3,1,'Inventory','','','2022-02-16 11:45:41',1,'',0.0000000000,'',''),(4,4,1,'Property','','','2022-02-16 11:46:03',1,'',0.0000000000,'',''),(5,5,1,'Decrease in value','','','2022-02-16 11:46:26',1,'',0.0000000000,'',''),(6,6,1,'Short-Term','','','2022-02-16 11:46:49',1,'',0.0000000000,'',''),(7,7,1,'Long-Term','','','2022-02-16 11:47:14',1,'',0.0000000000,'',''),(8,8,1,'Investment','','','2022-02-16 11:47:35',1,'',0.0000000000,'',''),(9,9,1,'Customer opening balance','','','2022-02-16 11:47:55',2,'',0.0000000000,'',''),(10,9,1,'Stock opening balance','','','2022-02-16 11:48:05',2,'',0.0000000000,'',''),(11,9,1,'Cash and Bank opening balance','','','2022-02-16 11:48:13',2,'',0.0000000000,'',''),(12,10,1,'Cash and Bank Transfer','','','2022-02-16 11:48:37',1,'',0.0000000000,'',''),(13,10,1,'Earning transfer','','','2022-02-16 11:48:46',1,'',0.0000000000,'',''),(14,11,1,'Bank loan','','','2022-02-16 11:49:29',1,'',0.0000000000,'',''),(15,12,1,'Accounts Payable','','','2022-02-16 11:49:50',1,'',0.0000000000,'',''),(16,13,1,'Vat','','','2022-02-16 11:50:15',1,'',0.0000000000,'',''),(17,14,1,'Short-Term','','','2022-02-16 11:50:36',1,'',0.0000000000,'',''),(18,14,1,'To tax authority','','','2022-02-16 11:50:46',1,'',0.0000000000,'',''),(19,14,1,'Inventory adjustment','','','2022-02-16 11:50:55',1,'',0.0000000000,'',''),(20,14,1,'Cash adjustment','','','2022-02-16 11:51:03',1,'',0.0000000000,'',''),(21,15,1,'Long-Term','','','2022-02-16 11:51:32',1,'',0.0000000000,'',''),(22,16,1,'Opening supplier balance','','','2022-02-16 11:51:52',1,'',0.0000000000,'',''),(23,17,1,'Owner Investment / Drawings','','','2022-02-16 11:52:30',1,'',0.0000000000,'',''),(24,18,1,'Owner\'s Equity','','','2022-02-16 11:52:46',1,'',0.0000000000,'',''),(25,20,1,'Sales','','','2022-02-16 11:53:39',1,'',0.0000000000,'',''),(26,21,1,'Purchase discount','','','2022-02-16 11:53:59',1,'',0.0000000000,'',''),(27,22,1,'Other income','','','2022-02-16 11:54:17',1,'',0.0000000000,'',''),(28,23,1,'Transport cost','','','2022-02-16 11:54:34',1,'',0.0000000000,'',''),(29,23,1,'Labor cost','','','2022-02-16 11:54:44',1,'',0.0000000000,'',''),(30,23,1,'Round amount in','','','2022-02-16 11:54:51',1,'',0.0000000000,'',''),(31,23,1,'Return policy reduce','','','2022-02-16 11:55:00',1,'',0.0000000000,'',''),(32,24,1,'Operating income','','','2022-02-16 11:55:17',1,'',0.0000000000,'',''),(33,25,1,'Purchase vat','','','2022-02-16 11:55:49',1,'',0.0000000000,'',''),(34,25,1,'Transport cost','','','2022-02-16 11:55:58',1,'',0.0000000000,'',''),(35,25,1,'Labor cost','','','2022-02-16 11:56:08',1,'',0.0000000000,'',''),(36,26,1,'Cost of Goods Sold','','','2022-02-16 11:56:25',1,'',0.0000000000,'',''),(37,27,1,'Payroll â€“ Salary & Wages','','','2022-02-16 11:56:43',1,'',0.0000000000,'',''),(38,28,1,'Other expense','','','2022-02-16 11:57:02',1,'',0.0000000000,'',''),(39,29,1,'Round amount out','','','2022-02-16 11:57:23',1,'',0.0000000000,'',''),(40,29,1,'Return fine','','','2022-02-16 11:57:30',1,'',0.0000000000,'',''),(41,30,1,'Invoice discount','','','2022-02-16 11:57:52',1,'',0.0000000000,'',''),(42,31,1,'Resale items','','','2022-02-16 11:58:12',1,'',0.0000000000,'',''),(43,32,1,'Office Rent','','','2022-03-24 12:14:17',1,'',0.0000000000,'',''),(44,33,2,'Stock','','','2022-02-16 11:59:52',1,'',0.0000000000,'',''),(45,33,2,'Size stock','','','2022-02-16 11:59:59',1,'',0.0000000000,'',''),(46,14,1,'Inventory return','','','2022-02-16 15:04:20',1,'',0.0000000000,'',''),(47,14,1,'Inventory purchase','','','2022-02-16 15:43:40',2,'',0.0000000000,'',''),(48,14,1,'Income via voucher','','','2022-02-16 16:28:43',1,'',0.0000000000,'',''),(49,6,1,'Expense via voucher','','','2022-02-16 16:29:04',1,'',0.0000000000,'',''),(50,1,1,'Islami Bank Bangladesh Ltd  - NTS','A/C: 20502220100012015','','2022-04-20 11:51:28',1,'bank',0.0000000000,'',''),(51,1,1,'Alarafha islami Bank Bangladesh Ltd  - NTS','A/C: 1171020000981','','2022-04-20 11:51:38',1,'bank',0.0000000000,'',''),(52,32,1,'Business Promotion','','','2022-02-16 19:35:41',1,'',0.0000000000,'',''),(53,32,1,'Cartage & Freight','','','2022-02-16 19:36:18',1,'',0.0000000000,'',''),(54,32,1,'Contribution Fund','','','2022-02-16 19:36:48',1,'',0.0000000000,'',''),(55,32,1,'Directors Remuneration','','','2022-02-16 19:37:06',1,'',0.0000000000,'',''),(56,32,1,'Electricity Bill','','','2022-02-16 19:37:18',1,'',0.0000000000,'',''),(57,32,1,'Entertainment','','','2022-02-16 19:37:29',1,'',0.0000000000,'',''),(58,32,1,'Fees & Expenses','','','2022-02-16 19:37:40',1,'',0.0000000000,'',''),(59,32,1,'House Maintenance','','','2022-02-16 19:38:04',1,'',0.0000000000,'',''),(60,32,1,'Insurance','','','2022-02-16 19:38:15',1,'',0.0000000000,'',''),(61,32,1,'Mailing & Communication','','','2022-02-16 19:38:30',1,'',0.0000000000,'',''),(62,32,1,'Misc. Expenses','','','2022-02-16 19:38:46',1,'',0.0000000000,'',''),(63,32,1,'Mobile Bill','','','2022-02-16 19:38:58',1,'',0.0000000000,'',''),(64,32,1,'News Paper Bill','','','2022-02-16 19:39:09',1,'',0.0000000000,'',''),(65,32,1,'Office Maintenance','','','2022-02-16 19:39:22',1,'',0.0000000000,'',''),(66,32,1,'Operational Maintenance','','','2022-02-16 19:39:36',1,'',0.0000000000,'',''),(67,32,1,' Paper & Stationary','','','2022-02-16 19:39:57',1,'',0.0000000000,'',''),(68,32,1,'Salary & Allowances','','','2022-02-16 19:40:09',1,'',0.0000000000,'',''),(69,32,1,'Sales Commission','','','2022-02-16 19:40:22',1,'',0.0000000000,'',''),(70,32,1,'Tender Schedule','','','2022-02-16 19:40:34',1,'',0.0000000000,'',''),(71,32,1,'Travelling Conveyance','','','2022-02-16 19:40:49',1,'',0.0000000000,'',''),(72,32,1,'Vehicle Maintenance','','','2022-02-16 19:40:59',1,'',0.0000000000,'',''),(73,32,1,' Water & Sewerage Bill','','','2022-02-16 19:41:10',1,'',0.0000000000,'',''),(74,14,1,'Advance collection from customer','','','2022-02-16 20:58:53',1,'',0.0000000000,'',''),(75,6,1,'Advance payment to supplier','','','2022-02-16 20:58:25',1,'',0.0000000000,'',''),(76,18,1,'Customer opening balance','','','2022-03-01 12:16:31',1,'',0.0000000000,'',''),(77,18,1,'Supplier opening balance','','','2022-03-01 12:16:48',1,'',0.0000000000,'',''),(78,17,1,'Opening cash and bank','','','2022-03-01 12:17:35',1,'',0.0000000000,'',''),(79,18,1,'Opening stock','','','2022-03-01 12:19:42',1,'',0.0000000000,'',''),(80,34,1,'Sales return','','','2022-03-02 13:06:05',2,'',0.0000000000,'',''),(81,34,1,'Change in','','','2022-03-02 13:06:13',2,'',0.0000000000,'',''),(82,35,1,'Sales return','','','2022-03-02 13:15:51',2,'',0.0000000000,'',''),(83,35,1,'Change in','','','2022-03-02 13:16:01',2,'',0.0000000000,'',''),(84,25,1,'Sales return','','','2022-03-02 13:18:36',1,'',0.0000000000,'',''),(85,25,1,'Change in','','','2022-03-02 13:18:43',1,'',0.0000000000,'',''),(86,20,1,'Change out','','','2022-03-02 13:20:47',1,'',0.0000000000,'',''),(87,1,1,'Customer wallet','','','2022-03-04 21:01:10',2,'self',0.0000000000,'',''),(88,36,1,'Bulk collection','','','2022-03-05 15:43:51',2,'',0.0000000000,'',''),(89,37,1,'Bulk payment','','','2022-03-05 15:44:16',2,'',0.0000000000,'',''),(90,38,1,'Bulk customer transaction','','','2022-03-05 16:01:41',1,'',0.0000000000,'[]',''),(91,20,1,'Bulk income from invoice','','','2022-03-05 16:10:31',1,'',0.0000000000,'',''),(92,39,1,'Bulk supplier transaction','','','2022-03-05 16:14:15',1,'',0.0000000000,'[]',''),(93,25,1,'Bulk payment to bill','','','2022-03-05 16:15:49',1,'',0.0000000000,'',''),(94,32,1,'Import by L/C ','','','2022-03-22 15:42:04',1,'',0.0000000000,'',''),(95,32,1,'Local Purchase','','','2022-03-23 13:53:20',1,'',0.0000000000,'',''),(96,32,1,'Bank Charges','','','2022-03-24 12:08:38',1,'',0.0000000000,'',''),(97,32,1,'Income Tax','','','2022-03-24 12:10:11',1,'',0.0000000000,'',''),(98,32,1,'Jakat','','','2022-03-24 12:11:32',1,'',0.0000000000,'',''),(99,32,1,'Legal Expenses','','','2022-03-24 12:12:27',1,'',0.0000000000,'',''),(100,32,1,'Office Decoration','','','2022-03-24 12:13:49',1,'',0.0000000000,'',''),(101,32,1,'Overseas Tour','','','2022-03-24 12:14:52',1,'',0.0000000000,'',''),(102,32,1,'Printing','','','2022-03-24 12:15:30',1,'',0.0000000000,'',''),(103,32,1,'Profit on Investment','','','2022-03-24 12:16:01',1,'',0.0000000000,'',''),(104,32,1,'Advance Salary','','','2022-03-24 15:13:01',1,'',0.0000000000,'',''),(105,1,1,'Islami Bank Bangladesh Ltd - EMT','A/C: 20502220100276513','','2022-04-20 11:50:49',1,'bank',0.0000000000,'',''),(106,1,1,'Alarafha islami Bank Bangladesh Ltd - EMT','A/C: 1171020008405','','2022-04-20 11:50:40',1,'bank',0.0000000000,'',''),(107,1,1,'Cash on hand - EMT','Cash on Hand','','2022-04-20 11:50:26',1,'cash',0.0000000000,'',''),(108,32,1,'Import Suspense Sundries ','','','2022-04-20 11:38:00',1,'',0.0000000000,'',''),(109,22,1,'Advance Against Salary ','','','2022-04-20 11:38:56',1,'',0.0000000000,'',''),(110,32,1,' Short Loan ','','','2022-04-20 11:38:10',1,'',0.0000000000,'',''),(111,24,1,' Short Loan ','','','2022-04-09 10:58:48',2,'cash',0.0000000000,'',''),(112,22,1,'Short Loan','','','2022-04-20 11:39:06',1,'',0.0000000000,'',''),(113,32,1,'Earnest Money ','','','2022-04-20 11:38:18',1,'',0.0000000000,'',''),(114,32,1,'Festival  Bonus','','','2022-04-26 10:54:34',1,'',0.0000000000,'',''),(115,24,1,'Earnest Money ','','','2022-06-09 16:55:41',2,'',0.0000000000,'',''),(116,22,1,'Earnest Money','','','2022-06-09 17:06:39',1,'',0.0000000000,'',''),(117,40,1,'Cash and bank receive','','','2022-06-13 16:58:30',1,'',0.0000000000,'',''),(118,30,1,'Bonus payout','','','2022-06-15 23:56:33',1,'',0.0000000000,'',''),(119,10,1,'Stock transfer','','','2022-06-16 00:00:08',1,'',0.0000000000,'',''),(120,20,1,'Sale bulk collection adjustment','','','2022-06-16 00:01:42',1,'',0.0000000000,'',''),(121,25,1,'Purchase bulk payment adjustment','','','2022-06-16 00:02:22',1,'',0.0000000000,'',''),(122,8,1,'Fixes Assets ','','','2022-06-23 14:25:00',1,'',0.0000000000,'',''),(123,41,1,'Sale bulk collection adjustment','','','2022-06-24 11:30:30',1,'',0.0000000000,'',''),(124,42,1,'Purchase bulk payment adjustment','','','2022-06-24 11:31:29',2,'',0.0000000000,'',''),(125,43,1,'Raw material','','','2022-06-24 11:33:56',1,'',0.0000000000,'',''),(126,44,1,'Finish goods','','','2022-06-24 11:34:48',1,'',0.0000000000,'',''),(127,44,1,'Pipeline','','','2022-06-24 11:35:06',1,'',0.0000000000,'',''),(128,43,1,'Pipeline','','','2022-06-24 11:35:54',1,'',0.0000000000,'',''),(129,43,1,'Refurbished','','','2022-06-24 11:36:20',1,'',0.0000000000,'',''),(130,45,1,'Purchase bulk payment adjustment','','','2022-06-24 11:51:22',1,'',0.0000000000,'',''),(131,8,1,'Fixed deposit','','','2022-06-30 14:01:09',1,'',0.0000000000,'',''),(132,24,1,'Bank Guarantee','','','2022-07-27 15:34:15',2,'',0.0000000000,'',''),(133,22,1,'Bank Guarantee','','','2022-07-27 15:38:27',1,'',0.0000000000,'',''),(134,20,1,'Service','','','2022-11-01 21:14:31',1,'',0.0000000000,'',''),(135,28,1,'Redex courier charge','','','2023-03-08 21:00:05',1,'',0.0000000000,'[]',''),(136,1,1,'RedX Wallet','','','2023-03-08 21:00:53',1,'bank',0.0000000000,'[]',''),(137,30,1,'Settlement discount','','','2023-03-08 21:01:56',1,'',0.0000000000,'[]',''),(138,46,1,'Collection from supplier','','','2023-03-22 09:44:42',1,'',0.0000000000,'[]',''),(139,47,1,'Payment to customer','','','2023-03-22 09:46:13',1,'',0.0000000000,'[]',''),(140,48,1,'Bulk payment','','','2023-03-22 10:02:44',2,'',0.0000000000,'[]',''),(141,49,1,'Customer bulk payment','','','2023-03-22 10:14:27',1,'',0.0000000000,'[]',''),(142,50,1,'Supplier bulk collection','','','2023-03-22 10:47:17',1,'',0.0000000000,'[]',''),(143,38,1,'Bulk payment','','','2023-03-22 16:33:58',2,'',0.0000000000,'[]',''),(144,25,1,'Other cost','','','2023-04-02 23:25:12',1,'',0.0000000000,'[]','');
/*!40000 ALTER TABLE `accounts_heads` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_heads` with 144 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_mask`
--

LOCK TABLES `accounts_mask` WRITE;
/*!40000 ALTER TABLE `accounts_mask` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_mask` VALUES (1,44,2,'stock'),(2,45,2,'size_stock'),(50,26,1,'cost_of_goods_sold'),(51,32,1,'operating_expense'),(52,25,1,'operating_expense_other'),(53,2,1,'accounts_receivable'),(54,15,1,'accounts_payable'),(55,1,1,'bank_cash'),(56,25,1,'sale'),(57,42,1,'purchase'),(58,3,1,'inventory'),(59,16,1,'sales_tax'),(60,135,1,'RedX_courier_charge'),(61,136,1,'RedX_wallet');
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
) ENGINE=InnoDB AUTO_INCREMENT=481 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accounts_report_templates`
--

LOCK TABLES `accounts_report_templates` WRITE;
/*!40000 ALTER TABLE `accounts_report_templates` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `accounts_report_templates` VALUES (351,'cash_flow',20,1,'operating_activities'),(352,'cash_flow',18,1,'operating_activities'),(353,'cash_flow',31,1,'operating_activities'),(354,'cash_flow',32,1,'operating_activities'),(355,'cash_flow',24,1,'operating_activities'),(356,'cash_flow',25,1,'operating_activities'),(357,'cash_flow',6,1,'operating_activities'),(358,'cash_flow',4,1,'investing_activities'),(359,'cash_flow',2,1,'investing_activities'),(360,'cash_flow',17,1,'financing_activities'),(361,'cash_flow',11,1,'financing_activities'),(362,'cash_flow',10,1,'financing_activities'),(463,'voucher_accounts',28,1,'payment'),(464,'voucher_accounts',13,1,'payment'),(465,'voucher_accounts',17,1,'payment'),(466,'voucher_accounts',27,1,'payment'),(467,'voucher_accounts',32,1,'payment'),(468,'voucher_accounts',4,1,'payment'),(469,'voucher_accounts',8,1,'payment'),(470,'voucher_accounts',11,1,'payment'),(471,'voucher_accounts',39,1,'payment_to_supplier'),(472,'voucher_accounts',39,1,'collection_from_supplier'),(473,'voucher_accounts',22,1,'collection'),(474,'voucher_accounts',11,1,'collection'),(475,'voucher_accounts',4,1,'collection'),(476,'voucher_accounts',38,1,'collection_from_customer'),(477,'voucher_accounts',38,1,'payment_to_customer'),(478,'voucher_accounts',30,1,'customer_balance_adjustment'),(479,'voucher_accounts',4,1,'recurring_in'),(480,'voucher_accounts',11,1,'recurring_out');
/*!40000 ALTER TABLE `accounts_report_templates` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `accounts_report_templates` with 30 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=8779 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_elements_in_accounts`
--

LOCK TABLES `document_elements_in_accounts` WRITE;
/*!40000 ALTER TABLE `document_elements_in_accounts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `document_elements_in_accounts` VALUES (5684,3,7,44,2,'','accounts_head','accural','credit'),(5685,3,63,44,2,'','accounts_head','accural','credit'),(5686,2,9,44,2,'','accounts_head','accural','debit'),(5687,4,14,44,2,'','accounts_head','accural','debit'),(5688,4,16,44,2,'','accounts_head','accural','credit'),(5689,6,27,44,2,'','accounts_head','accural','debit'),(5690,7,31,44,2,'','accounts_head','accural','credit'),(5691,57,133,44,2,'','accounts_head','accural','debit'),(5692,8,36,44,2,'','accounts_head','accural','credit'),(5693,9,40,44,2,'','accounts_head','accural','debit'),(5694,10,43,44,2,'','accounts_head','accural','credit'),(5695,14,51,44,2,'','accounts_head','accural','credit'),(5696,14,53,44,2,'','accounts_head','accural','debit'),(5697,40,108,44,2,'','accounts_head','accural','credit'),(5698,40,109,44,2,'','accounts_head','accural','debit'),(5699,41,114,44,2,'','accounts_head','accural','credit'),(5700,41,115,44,2,'','accounts_head','accural','debit'),(5701,43,119,44,2,'','accounts_head','accural','credit'),(5702,43,120,44,2,'','accounts_head','accural','debit'),(5703,17,59,44,2,'','accounts_head','accural','debit'),(8547,1,1,28,1,'','accounts_head','accural','credit'),(8548,1,1,2,1,'','accounts_head','accural','debit'),(8549,1,2,41,1,'','accounts_head','accural','debit'),(8550,1,2,2,1,'','accounts_head','accural','credit'),(8551,1,3,16,1,'','accounts_head','accural','credit'),(8552,1,3,2,1,'','accounts_head','accural','debit'),(8553,1,4,25,1,'','accounts_head','accural','credit'),(8554,1,4,2,1,'','accounts_head','accural','debit'),(8555,1,116,118,1,'','accounts_head','accural','debit'),(8556,1,116,17,1,'','accounts_head','accural','credit'),(8557,1,5,1,1,'','secondary_account','accural','debit'),(8558,1,5,2,1,'','accounts_head','accural','credit'),(8559,1,5,1,1,'','secondary_account','cash_equivalent','debit'),(8560,1,5,25,1,'','accounts_head','cash_equivalent','credit'),(8561,1,6,39,1,'','accounts_head','accural','debit'),(8562,1,6,2,1,'','accounts_head','accural','credit'),(8563,1,62,29,1,'','accounts_head','accural','credit'),(8564,1,62,2,1,'','accounts_head','accural','debit'),(8565,1,123,134,1,'','accounts_head','accural','credit'),(8566,1,123,2,1,'','accounts_head','accural','debit'),(8567,3,73,36,1,'','accounts_head','accural','debit'),(8568,3,73,3,1,'','accounts_head','accural','credit'),(8569,2,8,2,1,'','accounts_head','accural','credit'),(8570,2,8,84,1,'','accounts_head','accural','debit'),(8571,2,10,31,1,'','accounts_head','accural','credit'),(8572,2,10,2,1,'','accounts_head','accural','debit'),(8573,2,11,1,1,'','secondary_account','accural','credit'),(8574,2,11,2,1,'','accounts_head','accural','debit'),(8575,2,11,1,1,'','secondary_account','cash_equivalent','credit'),(8576,2,11,25,1,'','accounts_head','cash_equivalent','debit'),(8577,2,12,30,1,'','accounts_head','accural','credit'),(8578,2,12,2,1,'','accounts_head','accural','debit'),(8579,2,105,3,1,'','accounts_head','accural','debit'),(8580,2,105,46,1,'','accounts_head','accural','credit'),(8581,4,13,2,1,'','accounts_head','accural','credit'),(8582,4,13,85,1,'','accounts_head','accural','debit'),(8583,4,15,2,1,'','accounts_head','accural','debit'),(8584,4,15,86,1,'','accounts_head','accural','credit'),(8585,4,17,1,1,'','secondary_account','accural','credit'),(8586,4,17,2,1,'','accounts_head','accural','debit'),(8587,4,17,1,1,'','secondary_account','cash_equivalent','credit'),(8588,4,17,85,1,'','accounts_head','cash_equivalent','debit'),(8589,4,18,1,1,'','secondary_account','accural','debit'),(8590,4,18,2,1,'','accounts_head','accural','credit'),(8591,4,18,1,1,'','secondary_account','cash_equivalent','debit'),(8592,4,18,86,1,'','accounts_head','cash_equivalent','credit'),(8593,4,19,30,1,'','accounts_head','accural','credit'),(8594,4,19,2,1,'','accounts_head','accural','debit'),(8595,4,20,39,1,'','accounts_head','accural','debit'),(8596,4,20,2,1,'','accounts_head','accural','credit'),(8597,4,74,36,1,'','accounts_head','accural','debit'),(8598,4,74,3,1,'','accounts_head','accural','credit'),(8599,4,103,3,1,'','accounts_head','accural','debit'),(8600,4,103,46,1,'','accounts_head','accural','credit'),(8601,5,21,2,1,'','accounts_head','accural','credit'),(8602,5,21,25,1,'','accounts_head','accural','debit'),(8603,6,23,34,1,'','accounts_head','accural','debit'),(8604,6,23,15,1,'','accounts_head','accural','credit'),(8605,6,64,35,1,'','accounts_head','accural','debit'),(8606,6,64,15,1,'','accounts_head','accural','credit'),(8607,6,24,26,1,'','accounts_head','accural','credit'),(8608,6,24,15,1,'','accounts_head','accural','debit'),(8609,6,25,33,1,'','accounts_head','accural','debit'),(8610,6,25,15,1,'','accounts_head','accural','credit'),(8611,6,26,15,1,'','accounts_head','accural','credit'),(8612,6,26,42,1,'','accounts_head','accural','debit'),(8613,6,28,1,1,'','secondary_account','accural','credit'),(8614,6,28,15,1,'','accounts_head','accural','debit'),(8615,6,28,1,1,'','secondary_account','cash_equivalent','credit'),(8616,6,28,42,1,'','accounts_head','cash_equivalent','debit'),(8617,6,29,30,1,'','accounts_head','accural','credit'),(8618,6,29,15,1,'','accounts_head','accural','debit'),(8619,6,101,3,1,'','accounts_head','accural','debit'),(8620,6,101,19,1,'','accounts_head','accural','credit'),(8621,7,30,15,1,'','accounts_head','accural','debit'),(8622,7,30,42,1,'','accounts_head','accural','credit'),(8623,7,32,40,1,'','accounts_head','accural','debit'),(8624,7,32,15,1,'','accounts_head','accural','credit'),(8625,7,33,1,1,'','secondary_account','accural','debit'),(8626,7,33,15,1,'','accounts_head','accural','credit'),(8627,7,33,1,1,'','secondary_account','cash_equivalent','debit'),(8628,7,33,42,1,'','accounts_head','cash_equivalent','credit'),(8629,7,34,39,1,'','accounts_head','accural','debit'),(8630,7,34,15,1,'','accounts_head','accural','credit'),(8631,7,71,19,1,'','accounts_head','accural','debit'),(8632,7,71,3,1,'','accounts_head','accural','credit'),(8633,57,134,3,1,'','accounts_head','accural','debit'),(8634,57,134,19,1,'','accounts_head','accural','credit'),(8635,8,72,119,1,'','accounts_head','accural','debit'),(8636,8,72,3,1,'','accounts_head','accural','credit'),(8637,9,39,3,1,'','accounts_head','accural','debit'),(8638,9,39,19,1,'','accounts_head','accural','credit'),(8639,10,70,36,1,'','accounts_head','accural','debit'),(8640,10,70,3,1,'','accounts_head','accural','credit'),(8641,58,135,15,1,'','accounts_head','accural','debit'),(8642,58,135,42,1,'','accounts_head','accural','credit'),(8643,15,55,1,1,'','secondary_account','accural','debit'),(8644,15,55,48,1,'','accounts_head','accural','credit'),(8645,15,55,1,1,'','secondary_account','cash_equivalent','debit'),(8646,15,55,48,1,'','accounts_head','cash_equivalent','credit'),(8647,15,5154,4,1,'','secondary_account','accural','credit'),(8648,15,5154,21,1,'','accounts_head','accural','debit'),(8649,15,51511,11,1,'','secondary_account','accural','credit'),(8650,15,51511,7,1,'','accounts_head','accural','debit'),(8651,15,51522,22,1,'','secondary_account','accural','credit'),(8652,15,51522,6,1,'','accounts_head','accural','debit'),(8653,16,57,1,1,'','secondary_account','accural','credit'),(8654,16,57,49,1,'','accounts_head','accural','debit'),(8655,16,57,1,1,'','secondary_account','cash_equivalent','credit'),(8656,16,57,49,1,'','accounts_head','cash_equivalent','debit'),(8657,16,5164,4,1,'','secondary_account','accural','debit'),(8658,16,5164,21,1,'','accounts_head','accural','credit'),(8659,16,5168,8,1,'','secondary_account','accural','debit'),(8660,16,5168,21,1,'','accounts_head','accural','credit'),(8661,16,51611,11,1,'','secondary_account','accural','debit'),(8662,16,51611,7,1,'','accounts_head','accural','credit'),(8663,16,51613,13,1,'','secondary_account','accural','debit'),(8664,16,51613,18,1,'','accounts_head','accural','credit'),(8665,16,51617,17,1,'','secondary_account','accural','credit'),(8666,16,51617,8,1,'','accounts_head','accural','debit'),(8667,16,51627,27,1,'','secondary_account','accural','debit'),(8668,16,51627,17,1,'','accounts_head','accural','credit'),(8669,16,51628,28,1,'','secondary_account','accural','debit'),(8670,16,51628,17,1,'','accounts_head','accural','credit'),(8671,16,51632,32,1,'','secondary_account','accural','debit'),(8672,16,51632,17,1,'','accounts_head','accural','credit'),(8673,29,81,1,1,'','secondary_account','accural','debit'),(8674,29,81,91,1,'','accounts_head','accural','credit'),(8675,29,81,1,1,'','secondary_account','cash_equivalent','debit'),(8676,29,81,91,1,'','accounts_head','cash_equivalent','credit'),(8677,29,121,91,1,'','accounts_head','accural','debit'),(8678,29,121,90,1,'','accounts_head','accural','credit'),(8679,29,52938,38,1,'','secondary_account','accural','debit'),(8680,29,52938,2,1,'','accounts_head','accural','credit'),(8681,53,55330,30,1,'','secondary_account','accural','debit'),(8682,53,55330,2,1,'','accounts_head','accural','credit'),(8683,30,82,1,1,'','secondary_account','accural','credit'),(8684,30,82,93,1,'','accounts_head','accural','debit'),(8685,30,82,1,1,'','secondary_account','cash_equivalent','credit'),(8686,30,82,93,1,'','accounts_head','cash_equivalent','debit'),(8687,30,122,93,1,'','accounts_head','accural','credit'),(8688,30,122,92,1,'','accounts_head','accural','debit'),(8689,30,53039,39,1,'','secondary_account','accural','credit'),(8690,30,53039,15,1,'','accounts_head','accural','debit'),(8691,26,76,1,1,'','secondary_account','accural','credit'),(8692,26,76,12,1,'','accounts_head','accural','debit'),(8693,26,76,1,1,'','secondary_account','cash_equivalent','credit'),(8694,26,76,12,1,'','accounts_head','cash_equivalent','debit'),(8695,27,77,1,1,'','secondary_account','accural','debit'),(8696,27,77,12,1,'','accounts_head','accural','credit'),(8697,27,77,1,1,'','secondary_account','cash_equivalent','debit'),(8698,27,77,12,1,'','accounts_head','cash_equivalent','credit'),(8699,54,129,1,1,'','secondary_account','accural','credit'),(8700,54,129,141,1,'','accounts_head','accural','debit'),(8701,54,129,1,1,'','secondary_account','cash_equivalent','credit'),(8702,54,129,141,1,'','accounts_head','cash_equivalent','debit'),(8703,54,130,2,1,'','accounts_head','accural','credit'),(8704,54,130,90,1,'','accounts_head','accural','debit'),(8705,54,55438,38,1,'','secondary_account','accural','credit'),(8706,54,55438,2,1,'','accounts_head','accural','debit'),(8707,55,131,1,1,'','secondary_account','accural','debit'),(8708,55,131,142,1,'','accounts_head','accural','credit'),(8709,55,131,1,1,'','secondary_account','cash_equivalent','debit'),(8710,55,131,142,1,'','accounts_head','cash_equivalent','credit'),(8711,55,132,15,1,'','accounts_head','accural','debit'),(8712,55,132,92,1,'','accounts_head','accural','credit'),(8713,55,55539,39,1,'','secondary_account','accural','debit'),(8714,55,55539,15,1,'','accounts_head','accural','credit'),(8715,59,136,1,1,'','secondary_account','accural','debit'),(8716,59,136,49,1,'','accounts_head','accural','credit'),(8717,59,136,1,1,'','secondary_account','cash_equivalent','debit'),(8718,59,136,49,1,'','accounts_head','cash_equivalent','credit'),(8719,59,5594,4,1,'','secondary_account','accural','credit'),(8720,59,5594,15,1,'','secondary_account','accural','debit'),(8721,60,137,1,1,'','secondary_account','accural','credit'),(8722,60,137,48,1,'','accounts_head','accural','debit'),(8723,60,137,1,1,'','secondary_account','cash_equivalent','credit'),(8724,60,137,48,1,'','accounts_head','cash_equivalent','debit'),(8725,60,56011,11,1,'','secondary_account','accural','debit'),(8726,60,56011,7,1,'','accounts_head','accural','credit'),(8727,28,79,24,1,'','accounts_head','accural','credit'),(8728,28,79,13,1,'','accounts_head','accural','debit'),(8729,14,50,125,1,'','accounts_head','accural','debit'),(8730,14,50,3,1,'','accounts_head','accural','credit'),(8731,14,52,3,1,'','accounts_head','accural','debit'),(8732,14,52,126,1,'','accounts_head','accural','credit'),(8733,14,138,35,1,'','accounts_head','accural','debit'),(8734,14,138,3,1,'','accounts_head','accural','credit'),(8735,14,139,34,1,'','accounts_head','accural','debit'),(8736,14,139,3,1,'','accounts_head','accural','credit'),(8737,14,140,144,1,'','accounts_head','accural','debit'),(8738,14,140,3,1,'','accounts_head','accural','credit'),(8739,40,106,125,1,'','accounts_head','accural','debit'),(8740,40,106,3,1,'','accounts_head','accural','credit'),(8741,40,107,3,1,'','accounts_head','accural','debit'),(8742,40,107,127,1,'','accounts_head','accural','credit'),(8743,40,144,35,1,'','accounts_head','accural','debit'),(8744,40,144,3,1,'','accounts_head','accural','credit'),(8745,40,145,34,1,'','accounts_head','accural','debit'),(8746,40,145,3,1,'','accounts_head','accural','credit'),(8747,40,146,144,1,'','accounts_head','accural','debit'),(8748,40,146,3,1,'','accounts_head','accural','credit'),(8749,41,112,128,1,'','accounts_head','accural','debit'),(8750,41,112,3,1,'','accounts_head','accural','credit'),(8751,41,113,3,1,'','accounts_head','accural','debit'),(8752,41,113,126,1,'','accounts_head','accural','credit'),(8753,41,141,35,1,'','accounts_head','accural','debit'),(8754,41,141,3,1,'','accounts_head','accural','credit'),(8755,41,142,34,1,'','accounts_head','accural','debit'),(8756,41,142,3,1,'','accounts_head','accural','credit'),(8757,41,143,144,1,'','accounts_head','accural','debit'),(8758,41,143,3,1,'','accounts_head','accural','credit'),(8759,43,117,129,1,'','accounts_head','accural','debit'),(8760,43,117,3,1,'','accounts_head','accural','credit'),(8761,43,118,3,1,'','accounts_head','accural','debit'),(8762,43,118,126,1,'','accounts_head','accural','credit'),(8763,43,147,35,1,'','accounts_head','accural','debit'),(8764,43,147,3,1,'','accounts_head','accural','credit'),(8765,43,148,34,1,'','accounts_head','accural','debit'),(8766,43,148,3,1,'','accounts_head','accural','credit'),(8767,43,149,144,1,'','accounts_head','accural','debit'),(8768,43,149,3,1,'','accounts_head','accural','credit'),(8769,17,58,3,1,'','accounts_head','accural','debit'),(8770,17,58,79,1,'','accounts_head','accural','credit'),(8771,18,60,2,1,'','accounts_head','accural','debit'),(8772,18,60,76,1,'','accounts_head','accural','credit'),(8773,18,78,15,1,'','accounts_head','accural','credit'),(8774,18,78,77,1,'','accounts_head','accural','debit'),(8775,19,61,1,1,'','secondary_account','accural','debit'),(8776,19,61,78,1,'','accounts_head','accural','credit'),(8777,19,61,1,1,'','secondary_account','cash_equivalent','debit'),(8778,19,61,78,1,'','accounts_head','cash_equivalent','credit');
/*!40000 ALTER TABLE `document_elements_in_accounts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `document_elements_in_accounts` with 252 row(s)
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
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `secondary_accounts`
--

LOCK TABLES `secondary_accounts` WRITE;
/*!40000 ALTER TABLE `secondary_accounts` DISABLE KEYS */;
SET autocommit=0;
INSERT INTO `secondary_accounts` VALUES (1,1,1,'Cash and Bank','','','2022-02-16 11:44:45',1),(2,1,1,'Expected Payments from Customers','','','2022-02-16 11:45:11',1),(3,1,1,'Inventory','','','2022-02-16 11:45:32',1),(4,1,1,'Property, Plant, Equipment','','','2022-02-16 11:45:54',1),(5,1,1,'Depreciation and Amortization','','','2022-02-16 11:46:13',1),(6,1,1,'Other Short-Term Asset','','','2022-02-16 11:46:36',1),(7,1,1,'Other Long-Term Asset','','','2022-02-16 11:47:01',1),(8,1,1,'Investments','','','2022-02-16 11:47:26',1),(9,1,1,'Opening balance','','','2022-02-16 11:47:46',2),(10,1,1,'Assets Transfer','','','2022-02-16 11:48:28',1),(11,2,1,'Loan','','','2022-02-16 11:49:21',1),(12,2,1,'Expected Payments to Supplier','','','2022-02-16 11:49:40',1),(13,2,1,'Sales Taxes','','','2022-02-16 11:50:06',1),(14,2,1,'Other Short-Term Liability','','','2022-02-16 11:50:25',1),(15,2,1,'Other Long-Term Liability','','','2022-02-16 11:51:21',1),(16,2,1,'Opening balance','','','2022-02-16 11:51:43',1),(17,3,1,'Business Owner Contribution and Drawing','','','2022-02-16 11:52:20',1),(18,3,1,'Retained Earnings','','','2022-02-16 11:52:38',1),(19,3,1,'INCOME','','','2022-02-16 11:52:58',2),(20,4,1,'Income','','','2022-02-16 11:53:32',1),(21,4,1,'Discount','','','2022-02-16 11:53:49',1),(22,4,1,'Other Income','','','2022-02-16 11:54:07',1),(23,4,1,'Gain On','','','2022-02-16 11:54:26',1),(24,4,1,'Operating income','','','2022-02-16 11:55:08',1),(25,5,1,'System Expense','','','2022-02-16 11:55:40',1),(26,5,1,'Cost of Goods Sold','','','2022-02-16 11:56:16',1),(27,5,1,'Payroll Expense','','','2022-02-16 11:56:36',1),(28,5,1,'Other expense','','','2022-02-16 11:56:53',1),(29,5,1,'Loss On','','','2022-02-16 11:57:11',1),(30,5,1,'Discount','','','2022-02-16 11:57:41',1),(31,5,1,'Purchase','','','2022-02-16 11:58:02',1),(32,5,1,'Operating Expense','','','2022-02-16 11:58:22',1),(33,6,2,'Stock','','','2022-02-16 11:59:49',1),(34,2,1,'Return','','','2022-03-02 13:05:54',2),(35,5,1,'Return','','','2022-03-02 13:15:40',2),(36,4,1,'Bulk collection','','','2022-03-05 15:43:40',2),(37,5,1,'Bulk payment','','','2022-03-05 15:44:06',2),(38,1,1,'Bulk customer transaction','','','2022-03-05 16:01:30',1),(39,2,1,'Bulk supplier transaction','','','2022-03-05 16:14:05',1),(40,2,1,'Receive','','','2022-06-13 16:58:25',1),(41,1,1,'Sale bulk collection adjustment','','','2022-06-24 11:29:50',1),(42,5,1,'Purchase bulk payment adjustment','','','2022-06-24 11:31:18',2),(43,1,1,'Assets manufacture','','','2022-06-24 11:33:29',1),(44,3,1,'Equity manufacture','','','2022-06-24 11:34:31',1),(45,2,1,'Purchase bulk payment adjustment','','','2022-06-24 11:51:14',1),(46,4,1,'Collection from supplier','','','2023-03-22 09:44:14',1),(47,5,1,'Payment to customer','','','2023-03-22 09:46:04',1),(48,5,1,'Bulk payment','','','2023-03-22 10:02:13',2),(49,5,1,'Customer bulk payment','','','2023-03-22 10:14:13',1),(50,4,1,'Supplier bulk collection','','','2023-03-22 10:47:01',1);
/*!40000 ALTER TABLE `secondary_accounts` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;

-- Dumped table `secondary_accounts` with 50 row(s)
--

/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on: Mon, 03 Apr 2023 11:44:02 +0600
