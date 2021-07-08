-- phpMyAdmin SQL Dump
-- version 4.8.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 08, 2021 at 05:38 PM
-- Server version: 10.1.33-MariaDB
-- PHP Version: 7.2.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `accounting_inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_page_videos`
--

CREATE TABLE `about_page_videos` (
  `id` int(11) NOT NULL,
  `source_key` text NOT NULL,
  `category` text NOT NULL,
  `title` text NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `accesses`
--

CREATE TABLE `accesses` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL,
  `type_option` varchar(250) DEFAULT NULL,
  `value` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(11) NOT NULL,
  `branch_id` varchar(250) DEFAULT NULL,
  `document_id` varchar(250) DEFAULT NULL,
  `source_id` varchar(250) DEFAULT NULL,
  `amount` double NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `ending_balance_calculate` int(11) NOT NULL,
  `method` varchar(250) DEFAULT NULL,
  `advance_source` varchar(250) DEFAULT NULL,
  `account_source` varchar(250) DEFAULT NULL,
  `document_source` varchar(250) DEFAULT NULL,
  `note` text,
  `subjective_amount` double NOT NULL COMMENT 'its means. how many transaction amount for this account amount'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `accounts_categories`
--

CREATE TABLE `accounts_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `accounts_categories`
--

INSERT INTO `accounts_categories` (`id`, `name`, `time`, `active`) VALUES
(1, 'Enterprise', '2019-12-21 10:41:33', 1),
(2, 'ISP', '2019-12-21 12:19:13', 1),
(3, 'Financial', '2020-02-03 10:39:10', 1),
(4, 'Trading', '2020-04-25 10:37:33', 1);

-- --------------------------------------------------------

--
-- Table structure for table `accounts_ending_balances`
--

CREATE TABLE `accounts_ending_balances` (
  `id` int(11) NOT NULL,
  `source_id` varchar(250) DEFAULT NULL,
  `account_id` varchar(250) DEFAULT NULL,
  `amount` double NOT NULL,
  `time` datetime NOT NULL,
  `branch_id` varchar(250) DEFAULT NULL,
  `method` varchar(250) DEFAULT NULL,
  `document_source_wise_total` text,
  `total_debit` double NOT NULL,
  `total_credit` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `accounts_maps`
--

CREATE TABLE `accounts_maps` (
  `id` int(11) NOT NULL,
  `name` text,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `accounts_category` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `accounts_maps`
--

INSERT INTO `accounts_maps` (`id`, `name`, `time`, `active`, `accounts_category`) VALUES
(1, 'Enterprise', '2019-12-11 09:39:22', 1, '1'),
(2, 'ISp', '2019-12-11 10:41:29', 2, NULL),
(3, 'ISP', '2019-12-21 12:19:27', 1, '2'),
(4, 'Financial', '2020-02-03 10:39:21', 1, '3'),
(5, 'Trading', '2020-04-25 10:37:43', 1, '4');

-- --------------------------------------------------------

--
-- Table structure for table `account_information`
--

CREATE TABLE `account_information` (
  `id` int(11) NOT NULL,
  `type` varchar(250) DEFAULT NULL,
  `type_option` varchar(250) DEFAULT NULL,
  `source_id` varchar(250) DEFAULT NULL,
  `source_option` varchar(250) DEFAULT NULL,
  `amount` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `affected_id` varchar(250) DEFAULT NULL,
  `action` varchar(250) DEFAULT NULL,
  `device` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `description` text,
  `affected_name` text NOT NULL,
  `link` text NOT NULL,
  `image` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `user_id` varchar(70) NOT NULL DEFAULT '',
  `name` text NOT NULL,
  `second_contact` varchar(20) NOT NULL DEFAULT '',
  `joining_date` date NOT NULL,
  `basic_salary` double NOT NULL,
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
  `image` text NOT NULL,
  `login_schedule` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `analytics_last_updates`
--

CREATE TABLE `analytics_last_updates` (
  `id` int(11) NOT NULL,
  `branch_id` varchar(250) NOT NULL,
  `sl` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `authorized_documents`
--

CREATE TABLE `authorized_documents` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `document_row_id` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `authorize_tokens`
--

CREATE TABLE `authorize_tokens` (
  `id` int(11) NOT NULL,
  `token` varchar(250) DEFAULT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `expire` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `bank_cashes`
--

CREATE TABLE `bank_cashes` (
  `id` int(11) NOT NULL,
  `bank_id` varchar(250) DEFAULT NULL,
  `name` text,
  `account_number` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL,
  `description` text,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `balance` double NOT NULL,
  `source` varchar(250) DEFAULT NULL COMMENT 'customer or vendor user id'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `bank_cashes`
--

INSERT INTO `bank_cashes` (`id`, `bank_id`, `name`, `account_number`, `type`, `description`, `time`, `active`, `balance`, `source`) VALUES
(16, '010000000001600000000010000000001000000000000000000000000000000000', 'Cash 1', '1', 'cash', '', '2020-05-14 13:21:19', 1, 0, NULL),
(17, '010000000001700000000010000000001000000000000000000000000000000000', 'Cash 2', '2', 'cash', '', '2020-06-09 12:06:47', 1, 0, NULL),
(18, '010000000001800000000010000000001000000000000000000000000000000000', 'Self account w', '1', 'self', 'For any type user', '2020-05-21 13:16:34', 1, 0, NULL),
(19, '010000000001900000000010000000001000000000000000000000000000000000', 'Bkash', '1779282747', 'mobile_bank', '', '2020-06-19 06:05:48', 1, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bank_cash_initial_amounts`
--

CREATE TABLE `bank_cash_initial_amounts` (
  `id` int(11) NOT NULL,
  `bank_id` varchar(250) DEFAULT NULL,
  `amount` double NOT NULL,
  `description` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` int(11) NOT NULL,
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
  `incharge_person` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `branch_id`, `member_id`, `name`, `contact_number`, `country`, `post_code`, `email`, `web_address`, `address`, `since`, `number_of_employee`, `banner`, `logo`, `time`, `active`, `recurring_service_cron_date`, `service_notification_cron_date`, `due_notification_cron_date`, `incharge_person`) VALUES
(1, '011000000000100000000010000000001000000000000000000000000000000000', 'B111', 'Shila Delivery Center', '6887987987', '3', '4055', 'company@gmil.com', 'http://web.com', '18/2 Madanpal Lane, Nawabpur, Dhaka', '1120', '10', 'static/app/assets/img/default/banner-long.jpg', 'media/images/2020/08/06/Branch_logo5f2af582a8a77.png', '2019-09-12 23:57:49', 1, '0000-00-00', '0000-00-00', '0000-00-00', '001000000000700000000240000000015000000000000000000000000000000000'),
(2, '011000000000100000000010000000002000000000000000000000000000000000', 'B121', '19 NO Delivery Center ', '85787878', '3', '7055', 'dkf@gmail.com', 'http://main.com', '19 NO Madanpal Lane, Nawabpur, Dhaka-110  ', '1245', '12', 'media/images/2020/07/23/branch_banner5f197a0621aa3.jpg', 'media/images/2020/08/06/Branch_logo5f2af52ce8765.png', '2019-11-26 12:15:47', 1, '0000-00-00', '0000-00-00', '0000-00-00', '001000000001000000000130000000011000000000000000000000000000000000'),
(3, '011000000000100000000240000000017000000000000000000000000000000000', 'B24171', 'Tejgoan Delivery Center ', '', '', '', '', '', '429-32 Tejgoan, Tejgoan-I/A, Dhaka ', '', '', 'media/images/2020/07/23/branch_banner5f197d4b56c7b.jpg', 'media/images/2020/08/06/Branch_logo5f2af5481c4dc.png', '2020-07-13 23:40:47', 1, '0000-00-00', '0000-00-00', '0000-00-00', '001000000000100000000130000000011000000000000000000000000000000000'),
(4, '011000000000100000000240000000015000000000000000000000000000000000', 'B24151', '26 Delivery Center  ', '', '', '', '', '', '26 Madanpal Lane, Nawabpur, Dhaka', '', '', 'static/app/assets/img/default/banner-long.jpg', 'media/images/2020/08/06/Branch_logo5f2af55c5c7e5.png', '2020-07-16 17:58:08', 1, '0000-00-00', '0000-00-00', '0000-00-00', '001000000000400000000240000000015000000000000000000000000000000000');

-- --------------------------------------------------------

--
-- Table structure for table `branch_bank_cashes`
--

CREATE TABLE `branch_bank_cashes` (
  `id` int(11) NOT NULL,
  `branch_id` varchar(250) DEFAULT NULL,
  `bank_id` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `branch_bank_cashes`
--

INSERT INTO `branch_bank_cashes` (`id`, `branch_id`, `bank_id`, `active`, `time`) VALUES
(8, '011000000000100000000010000000001000000000000000000000000000000000', '010000000001900000000010000000001000000000000000000000000000000000', 1, '2020-06-09 13:12:35');

-- --------------------------------------------------------

--
-- Table structure for table `branch_items`
--

CREATE TABLE `branch_items` (
  `id` int(11) NOT NULL,
  `branch_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `branch_item_id` varchar(250) DEFAULT NULL,
  `stock` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `average_rate` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `branch_item_increments`
--

CREATE TABLE `branch_item_increments` (
  `id` int(11) NOT NULL,
  `branch_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `branch_item_id` varchar(250) DEFAULT NULL,
  `amount` double NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `flat_amount` double NOT NULL,
  `date` date NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `price` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `business_categories`
--

CREATE TABLE `business_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(250) DEFAULT NULL,
  `settings` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `accounts_map` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `business_categories`
--

INSERT INTO `business_categories` (`id`, `name`, `settings`, `active`, `time`, `accounts_map`) VALUES
(1, 'Enterprise', 'Array', 2, '2019-10-05 11:04:25', NULL),
(2, 'Enterprise', '{\"sms\":{\"rate\":\"0\",\"handler\":1,\"invoice\":1,\"invoice_minimum_amount\":\"500\",\"service\":0,\"service_minimum_amount\":\"500\"},\"share_description\":1,\"recurring_service\":0,\"service_notification\":0,\"due_notification\":0,\"multiple_branch\":0,\"pos\":0,\"invoice_bill_options\":{\"vat\":0,\"commission\":0,\"labor_cost\":0,\"special_item\":0,\"transport\":0},\"required_documents\":{\"cash_sale\":1,\"sale_return\":0,\"cash_bill\":1,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"receipt\":0,\"service\":0},\"document_authorization\":{\"cash_sale\":0,\"sale_return\":0,\"cash_bill\":0,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"collection\":0,\"payment\":0,\"service\":0},\"pos_print_width\":{\"active\":\"custom\",\"regular\":\"300\",\"custom\":\"400\"}}', 2, '2019-10-05 11:05:10', NULL),
(3, 'ISP', '{\"sms\":{\"rate\":\"0\",\"handler\":1,\"invoice\":0,\"invoice_minimum_amount\":\"500\",\"service\":1,\"service_minimum_amount\":\"300\"},\"share_description\":1,\"recurring_service\":0,\"service_notification\":0,\"due_notification\":0,\"multiple_branch\":0,\"pos\":0,\"invoice_bill_options\":{\"vat\":0,\"commission\":0,\"labor_cost\":0,\"special_item\":0,\"transport\":0},\"required_documents\":{\"cash_sale\":0,\"sale_return\":0,\"cash_bill\":0,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"receipt\":0,\"service\":1},\"document_authorization\":{\"cash_sale\":0,\"sale_return\":0,\"cash_bill\":0,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"collection\":0,\"payment\":0,\"service\":1},\"pos_print_width\":{\"active\":\"regular\",\"regular\":\"300\",\"custom\":\"400\"}}', 2, '2019-10-05 11:06:33', NULL),
(4, 'Enterprise', '{\"sms\":{\"rate\":\"1\",\"handler\":1,\"invoice\":1,\"invoice_minimum_amount\":\"500\",\"service\":1,\"service_minimum_amount\":\"500\"},\"recurring_service\":0,\"service_notification\":0,\"due_notification\":0,\"multiple_branch\":0,\"pos\":0,\"invoice_bill_options\":{\"vat\":0,\"commission\":0,\"labor_cost\":0,\"special_item\":0,\"transport\":0},\"required_documents\":{\"cash_sale\":1,\"sale_return\":0,\"cash_bill\":1,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"receipt\":0,\"service\":0},\"document_authorization\":{\"cash_sale\":0,\"sale_return\":0,\"cash_bill\":0,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"collection\":0,\"payment\":0,\"service\":0},\"pos_print_width\":{\"active\":\"regular\",\"regular\":\"300\",\"custom\":\"400\"}}', 1, '2019-10-05 18:02:07', '1'),
(5, 'ISP', '{\"sms\":{\"rate\":\"0.50\",\"handler\":1,\"invoice\":0,\"invoice_minimum_amount\":\"500\",\"service\":1,\"service_minimum_amount\":\"500\"},\"recurring_service\":0,\"service_notification\":0,\"due_notification\":0,\"multiple_branch\":0,\"pos\":0,\"invoice_bill_options\":{\"vat\":0,\"commission\":0,\"labor_cost\":0,\"special_item\":0,\"transport\":0},\"required_documents\":{\"cash_sale\":1,\"sale_return\":0,\"cash_bill\":1,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"receipt\":0,\"service\":1},\"document_authorization\":{\"cash_sale\":0,\"sale_return\":0,\"cash_bill\":0,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"collection\":0,\"payment\":0,\"service\":0}}', 1, '2019-10-05 18:02:54', '3'),
(6, 'Business category 3', '{\"sms\":{\"rate\":\"0\",\"handler\":0,\"invoice\":0,\"invoice_minimum_amount\":\"500\",\"service\":0,\"service_minimum_amount\":\"500\"},\"recurring_service\":0,\"service_notification\":0,\"due_notification\":0,\"multiple_branch\":0,\"pos\":0,\"invoice_bill_options\":{\"vat\":0,\"commission\":0,\"labor_cost\":0,\"special_item\":0,\"transport\":0},\"required_documents\":{\"cash_sale\":1,\"sale_return\":0,\"cash_bill\":1,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"receipt\":0,\"service\":0},\"document_authorization\":{\"cash_sale\":0,\"sale_return\":0,\"cash_bill\":0,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"collection\":0,\"payment\":0,\"service\":0},\"pos_print_width\":{\"active\":\"regular\",\"regular\":\"300\",\"custom\":\"400\"}}', 1, '2019-12-11 13:39:51', '2'),
(7, 'Trading', '{\"sms\":{\"rate\":\"0\",\"handler\":0,\"invoice\":0,\"invoice_minimum_amount\":\"500\",\"service\":0,\"service_minimum_amount\":\"500\"},\"recurring_service\":0,\"service_notification\":0,\"due_notification\":0,\"multiple_branch\":0,\"pos\":0,\"invoice_bill_options\":{\"vat\":0,\"commission\":0,\"labor_cost\":0,\"special_item\":0,\"transport\":0},\"required_documents\":{\"cash_sale\":1,\"sale_return\":0,\"cash_bill\":1,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"receipt\":1,\"service\":0},\"document_authorization\":{\"cash_sale\":0,\"sale_return\":0,\"cash_bill\":0,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"collection\":0,\"payment\":0,\"service\":0}}', 1, '2020-04-25 15:32:12', '5');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(250) DEFAULT NULL,
  `parent_id` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `checked_documents`
--

CREATE TABLE `checked_documents` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `status` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `controllers`
--

CREATE TABLE `controllers` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `member_id` varchar(250) DEFAULT NULL,
  `name` varchar(250) DEFAULT NULL,
  `mobile` varchar(250) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `password` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `joining_date` datetime NOT NULL,
  `nid` text,
  `basic_salary` double NOT NULL,
  `designation` varchar(250) DEFAULT NULL,
  `second_contact` varchar(250) DEFAULT NULL,
  `blood_group` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `image` text,
  `department` varchar(250) DEFAULT NULL,
  `address` text,
  `signature_switch` int(11) NOT NULL,
  `signature` text,
  `login_schedule_switch` int(11) NOT NULL,
  `login_schedule` text,
  `token_user` int(11) NOT NULL,
  `authorize_token` varchar(250) DEFAULT NULL,
  `sub_domain` varchar(250) DEFAULT NULL,
  `maximum_device_allow` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `controllers`
--

INSERT INTO `controllers` (`id`, `user_id`, `member_id`, `name`, `mobile`, `email`, `password`, `active`, `joining_date`, `nid`, `basic_salary`, `designation`, `second_contact`, `blood_group`, `time`, `image`, `department`, `address`, `signature_switch`, `signature`, `login_schedule_switch`, `login_schedule`, `token_user`, `authorize_token`, `sub_domain`, `maximum_device_allow`) VALUES
(1, '000000000000100000000000000000000000000000000000000000000000000000', 'S001', 'Noyon mondol', '01638113335', 'hasanmahadi889@gmil.com', '325588ee3b9b45f3a61424525082c1f7', 1, '2019-09-12 00:00:00', 'static/app/assets/img/default/no-image.png', 0, '1', '1779282747', '', '2020-07-10 10:23:20', 'media/images/2020/07/10/system_designerprofile5f07ed387e465.jpg', '', '', 0, 'static/app/assets/img/default/no-image.png', 0, '', 0, NULL, NULL, 0),
(13, '000000000000300000000000000000000000000000000000000000000000000000', 'S003', 'Shayaduzzaman', '01719883366', 'bizcare24@gmail.com', '183b9eed947d1475723281b842621718', 1, '2020-07-07 00:00:00', 'static/app/assets/img/default/no-image.png', 0, '1', '1312345652', '2', '2020-07-19 00:49:48', 'media/images/2020/07/19/system_designerprofile5f13444c87400.jpg', '', 'Pallabi', 1, 'media/images/2020/07/18/system_designersignature5f132f22aaeb4.jpg', 0, '', 0, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `cron_reports`
--

CREATE TABLE `cron_reports` (
  `id` int(11) NOT NULL,
  `cron_type` varchar(250) DEFAULT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `report` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `short_message` text,
  `solutioner` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `user_id` varchar(70) NOT NULL DEFAULT '',
  `company_name` text NOT NULL,
  `company_bangla_name` text NOT NULL,
  `address` text NOT NULL,
  `address_in_english` text NOT NULL,
  `contact_person` varchar(250) NOT NULL DEFAULT '',
  `location` int(11) NOT NULL,
  `second_contact` varchar(20) NOT NULL DEFAULT '',
  `active` int(11) NOT NULL,
  `sales_person` varchar(70) NOT NULL DEFAULT '',
  `image` text NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `customer_vendors`
--

CREATE TABLE `customer_vendors` (
  `id` int(11) NOT NULL,
  `branch_id` varchar(250) DEFAULT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `member_id` varchar(250) DEFAULT NULL,
  `name` varchar(250) DEFAULT NULL,
  `company_name` varchar(250) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `mobile` varchar(250) DEFAULT NULL,
  `address_line_1` text,
  `address_line_2` text,
  `area` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `image` text,
  `nid` text,
  `trade_license` text,
  `balance` double NOT NULL,
  `referrer` varchar(250) DEFAULT NULL,
  `referral_bonus_level` int(11) NOT NULL,
  `sms_balance` double NOT NULL,
  `database_update` int(11) NOT NULL,
  `database_update_time` datetime NOT NULL,
  `database_update_message` text,
  `business_category` varchar(250) DEFAULT NULL,
  `ware_house_type` varchar(250) DEFAULT NULL,
  `bangla_company_name` text,
  `contact_person` text,
  `second_contact` varchar(250) DEFAULT NULL,
  `sales_person` varchar(250) DEFAULT NULL,
  `english_address` text NOT NULL,
  `alternate_name` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `customer_vendor_items`
--

CREATE TABLE `customer_vendor_items` (
  `id` int(11) NOT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `stock` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `average_rate` double NOT NULL,
  `user_item_id` varchar(250) NOT NULL,
  `user_id` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `customer_vendor_item_increments`
--

CREATE TABLE `customer_vendor_item_increments` (
  `id` int(11) NOT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `user_item_id` varchar(250) DEFAULT NULL,
  `amount` double NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `flat_amount` double NOT NULL,
  `date` date NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `price` double NOT NULL,
  `user_id` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `custom_software_appointments`
--

CREATE TABLE `custom_software_appointments` (
  `id` int(11) NOT NULL,
  `name` text,
  `mobile` varchar(250) DEFAULT NULL,
  `company_name` text,
  `address` text,
  `meeting_time_start` datetime NOT NULL,
  `meeting_time_end` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `damage_outs`
--

CREATE TABLE `damage_outs` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `creator` varchar(250) DEFAULT NULL,
  `note` text,
  `net_payable_amount` double NOT NULL,
  `grand_total` double NOT NULL,
  `round_amount` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `damage_out_items`
--

CREATE TABLE `damage_out_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `rate` double NOT NULL,
  `line_total` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `deleted_invoice_bills`
--

CREATE TABLE `deleted_invoice_bills` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `document_row_id_of` varchar(250) DEFAULT NULL,
  `creator_id` varchar(250) DEFAULT NULL,
  `net_payable_amount` double NOT NULL,
  `total_paid_amount` double NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `delete_reasons`
--

CREATE TABLE `delete_reasons` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `reason` text NOT NULL,
  `table_name` varchar(250) DEFAULT NULL,
  `affected_id` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `delete_type` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_challans`
--

CREATE TABLE `delivery_challans` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `document_row_id_of` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `creator` varchar(250) DEFAULT NULL,
  `change_total` double NOT NULL,
  `change_delivered_total` double NOT NULL,
  `change_balance` double NOT NULL,
  `issue_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_challan_items`
--

CREATE TABLE `delivery_challan_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `changed_quantity` double NOT NULL,
  `return_quantity` double NOT NULL,
  `bonus_quantity` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_changes`
--

CREATE TABLE `delivery_changes` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `document_row_id_of` varchar(250) DEFAULT NULL,
  `delivered_total` double NOT NULL,
  `change_total` double NOT NULL,
  `grand_total` double NOT NULL,
  `net_payable_amount` double NOT NULL,
  `round_amount` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `creator` varchar(250) DEFAULT NULL,
  `note` text NOT NULL,
  `total_paid_amount` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_change_items`
--

CREATE TABLE `delivery_change_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `rate` double NOT NULL,
  `line_total` double NOT NULL,
  `remarks` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_change_new_items`
--

CREATE TABLE `delivery_change_new_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `rate` double NOT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `line_total` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `remarks` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `devices`
--

CREATE TABLE `devices` (
  `id` int(11) NOT NULL,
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
  `client_name` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `devices`
--

INSERT INTO `devices` (`id`, `user_id`, `ip`, `device_info`, `time`, `active`, `name`, `brand_name`, `model_number`, `type`, `version`, `platform`, `client_type`, `client_name`) VALUES
(5, '001000000000200000000020000000001000000000000000000000000000000000', '127.0.0.1', '', '2019-10-16 21:18:27', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, '000000000000200000000000000000000000000000000000000000000000000000', '127.0.0.1', '', '2019-10-24 11:31:13', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(9, '001000000000100000000010000000001000000000000000000000000000000000', '127.0.0.1', '', '2019-12-02 12:55:49', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(13, '001000000001100000000130000000011000000000000000000000000000000000', '113.11.35.196', '', '2020-07-13 06:11:30', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(15, '001000000001100000000130000000011000000000000000000000000000000000', '123.200.14.169', '', '2020-07-13 15:30:15', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(16, '001000000001100000000130000000011000000000000000000000000000000000', '27.147.133.70', '', '2020-07-13 18:12:54', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(17, '001000000001100000000130000000011000000000000000000000000000000000', '103.113.15.8', '', '2020-07-13 22:30:06', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(18, '001000000000500000000130000000011000000000000000000000000000000000', '123.200.14.169', '', '2020-07-14 13:11:46', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(19, '001000000000100000000180000000018000000000000000000000000000000000', '123.200.14.169', '', '2020-07-14 13:15:17', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(20, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', '', '2020-07-14 13:27:29', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(21, '001000000000500000000130000000011000000000000000000000000000000000', '27.147.133.70', '', '2020-07-14 13:43:15', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(22, '001000000000100000000180000000021000000000000000000000000000000000', '27.147.133.70', '', '2020-07-14 14:16:09', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(23, '001000000000200000000180000000018000000000000000000000000000000000', '27.147.133.70', '', '2020-07-14 15:41:19', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(25, '001000000000200000000180000000018000000000000000000000000000000000', '202.144.201.161', '', '2020-07-14 22:43:59', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(26, '001000000000100000000180000000021000000000000000000000000000000000', '123.200.14.169', '', '2020-07-16 15:21:29', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(29, '001000000000100000000180000000021000000000000000000000000000000000', '180.148.214.174', '', '2020-07-16 21:24:04', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(32, '001000000001900000000270000000022000000000000000000000000000000000', '123.200.14.169', '', '2020-07-18 14:23:08', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(33, '001000000001900000000270000000022000000000000000000000000000000000', '27.147.133.70', '', '2020-07-18 17:56:44', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(34, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.9.144', '', '2020-07-18 21:03:11', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(36, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.14.155', '', '2020-07-19 22:06:23', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(37, '001000000000200000000180000000018000000000000000000000000000000000', '123.200.14.169', '', '2020-07-20 14:44:17', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(39, '001000000002000000000270000000022000000000000000000000000000000000', '123.200.14.169', '', '2020-07-20 17:06:45', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(41, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.9.159', '', '2020-07-20 22:57:58', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(42, '001000000001100000000130000000011000000000000000000000000000000000', '116.68.192.154', '', '2020-07-21 13:01:39', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(43, '001000000000100000000180000000021000000000000000000000000000000000', '116.68.192.154', '', '2020-07-21 13:12:42', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(44, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', '', '2020-07-21 14:09:46', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(45, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.10.142', '', '2020-07-21 21:49:47', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(47, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.10.139', '', '2020-07-22 21:39:02', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(48, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.9.155', '', '2020-07-23 23:44:28', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(49, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.10.133', '', '2020-07-24 16:20:49', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(52, '001000000001900000000270000000022000000000000000000000000000000000', '42.0.7.240', '', '2020-07-25 20:41:32', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(54, '001000000001900000000270000000022000000000000000000000000000000000', '116.68.192.154', '', '2020-07-26 10:46:39', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(55, '001000000000100000000180000000018000000000000000000000000000000000', '116.68.192.154', '', '2020-07-26 13:31:17', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(56, '001000000000500000000240000000015000000000000000000000000000000000', '123.200.14.169', '', '2020-07-26 15:54:02', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(57, '001000000002000000000270000000022000000000000000000000000000000000', '27.147.133.70', '', '2020-07-27 11:33:14', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(58, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.14.133', '', '2020-07-27 21:59:49', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(61, '001000000002000000000270000000022000000000000000000000000000000000', '37.111.199.28', '', '2020-07-28 17:54:01', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(62, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', '', '2020-07-29 12:56:32', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(63, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.203.35', '', '2020-07-29 13:05:36', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(64, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.14.142', '', '2020-07-29 20:58:41', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(65, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.14.146', '', '2020-07-30 21:00:06', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(66, '001000000000800000000240000000015000000000000000000000000000000000', '103.120.33.69', '', '2020-07-31 13:34:19', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(67, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.8.128', '', '2020-07-31 20:05:31', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(68, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.14.144', '', '2020-08-02 21:15:16', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(69, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.10.136', '', '2020-08-03 19:20:39', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(70, '001000000000800000000240000000015000000000000000000000000000000000', '103.120.33.75', '', '2020-08-03 22:28:03', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(71, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.10.137', '', '2020-08-04 19:38:50', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(72, '001000000002000000000270000000022000000000000000000000000000000000', '119.30.39.78', '', '2020-08-05 12:13:20', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(73, '001000000000800000000240000000015000000000000000000000000000000000', '116.68.192.154', '', '2020-08-05 14:42:08', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(75, '001000000000100000000180000000018000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-06 10:04:39', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(76, '001000000000100000000180000000018000000000000000000000000000000000', '27.147.133.70', NULL, '2020-08-06 10:09:41', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(77, '001000000000100000000180000000021000000000000000000000000000000000', '27.147.133.70', NULL, '2020-08-06 10:13:19', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(79, '001000000000100000000180000000021000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-06 10:21:56', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(80, '001000000000100000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-06 10:24:55', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(81, '001000000002000000000270000000022000000000000000000000000000000000', '27.147.133.70', NULL, '2020-08-06 10:39:30', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(82, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-06 10:41:20', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(83, '001000000001900000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-06 10:41:21', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(84, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-06 10:53:55', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(86, '001000000001100000000130000000011000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-06 15:14:01', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(88, '001000000000800000000240000000015000000000000000000000000000000000', '27.147.133.70', NULL, '2020-08-06 15:41:00', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(89, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-06 17:58:02', 2, 'Android', 'Huawei', 'GR5 (2017)', 'smartphone', '7.0', '', 'browser', 'Chrome Mobile'),
(93, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.10.140', NULL, '2020-08-07 15:57:46', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(94, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.13.132', NULL, '2020-08-07 21:07:36', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(96, '001000000000200000000180000000018000000000000000000000000000000000', '116.58.200.156', NULL, '2020-08-08 17:35:27', 2, 'Android', 'Huawei', 'GR5 (2017)', 'smartphone', '7.0', '', 'browser', 'Chrome Mobile'),
(97, '001000000000200000000180000000018000000000000000000000000000000000', '27.147.133.70', NULL, '2020-08-08 18:16:07', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(98, '001000000000200000000180000000018000000000000000000000000000000000', '27.147.133.70', NULL, '2020-08-08 18:20:37', 2, 'Android', 'Huawei', 'GR5 (2017)', 'smartphone', '7.0', '', 'browser', 'Chrome Mobile'),
(99, '001000000001900000000270000000022000000000000000000000000000000000', '27.147.133.70', NULL, '2020-08-08 18:24:46', 2, 'Android', 'Xiaomi', 'Redmi 7', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(100, '001000000002000000000270000000022000000000000000000000000000000000', '27.147.133.70', NULL, '2020-08-08 18:29:51', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(101, '001000000000200000000180000000018000000000000000000000000000000000', '27.147.133.70', NULL, '2020-08-08 19:43:35', 2, 'Android', 'Huawei', 'GR5 (2017)', 'smartphone', '7.0', '', 'browser', 'Chrome Mobile'),
(102, '001000000000200000000180000000018000000000000000000000000000000000', '27.147.133.70', NULL, '2020-08-08 19:44:19', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(103, '001000000000100000000180000000021000000000000000000000000000000000', '27.147.133.70', NULL, '2020-08-09 10:03:57', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(104, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-09 11:59:53', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(105, '001000000000600000000240000000015000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-09 13:21:55', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(106, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-09 16:34:38', 2, 'Windows', '', '', 'desktop', '7', '', 'browser', 'Chrome'),
(107, '001000000000200000000180000000018000000000000000000000000000000000', '202.144.201.164', NULL, '2020-08-09 23:52:14', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(108, '001000000000100000000180000000021000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-10 10:51:42', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(109, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-10 16:36:43', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(110, '001000000000100000000270000000108000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-10 16:41:21', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(111, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-10 16:43:35', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(112, '001000000000100000000270000000108000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-10 16:44:15', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(113, '001000000000100000000270000000108000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-10 17:23:33', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(114, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-10 17:29:17', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(115, '001000000000100000000270000000108000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-10 17:40:32', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(116, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-10 18:03:59', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(117, '001000000000800000000240000000015000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-10 19:01:49', 2, 'Windows', '', '', 'desktop', '7', '', 'browser', 'Chrome'),
(118, '001000000000100000000270000000108000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-11 11:08:21', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(119, '001000000000400000000240000000015000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-11 11:09:35', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(120, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-11 12:17:31', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(121, '001000000000200000000180000000018000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-11 15:17:43', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(122, '001000000000200000000180000000018000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-11 15:36:59', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(123, '001000000000200000000180000000018000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-11 15:44:05', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(124, '001000000000200000000180000000018000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-11 15:50:52', 2, 'Android', 'Huawei', 'GR5 (2017)', 'smartphone', '7.0', '', 'browser', 'Chrome Mobile'),
(126, '001000000000200000000180000000018000000000000000000000000000000000', '113.11.35.196', NULL, '2020-08-11 16:45:33', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(127, '001000000000100000000270000000108000000000000000000000000000000000', '113.11.35.196', NULL, '2020-08-11 21:28:47', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Firefox'),
(128, '001000000000100000000270000000108000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-12 09:23:27', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(129, '001000000000100000000270000000108000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-12 09:40:46', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(130, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-12 10:20:51', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(131, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-12 10:41:09', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(132, '001000000000600000000240000000015000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-12 18:15:44', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(135, '001000000000600000000240000000015000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-13 16:27:03', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(140, '001000000000200000000180000000018000000000000000000000000000000000', '202.144.201.131', NULL, '2020-08-16 23:46:23', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(141, '001000000000100000000180000000021000000000000000000000000000000000', '180.148.214.174', NULL, '2020-08-18 21:09:02', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(145, '001000000001100000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-22 18:45:13', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(146, '001000000000100000000180000000021000000000000000000000000000000000', '202.134.10.134', NULL, '2020-08-23 15:33:59', 2, 'Android', 'Samsung', 'GALAXY A5 (2016)', 'smartphone', '7.0', '', 'browser', 'Chrome Mobile'),
(147, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-23 18:06:24', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(148, '001000000000100000000240000000086000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-27 13:56:12', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(149, '001000000001900000000270000000022000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-29 15:26:44', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(150, '001000000001900000000270000000022000000000000000000000000000000000', '123.200.14.169', NULL, '2020-08-29 16:06:07', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Firefox'),
(152, '001000000000200000000180000000018000000000000000000000000000000000', '202.144.201.164', NULL, '2020-08-29 21:55:28', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(153, '001000000001900000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-30 10:14:35', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(154, '001000000000800000000240000000015000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-30 10:57:04', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(155, '001000000000800000000240000000015000000000000000000000000000000000', '116.68.192.154', NULL, '2020-08-30 17:04:41', 2, 'Windows', '', '', 'desktop', '7', '', 'browser', 'Chrome'),
(156, '001000000001100000000130000000011000000000000000000000000000000000', '103.113.14.130', NULL, '2020-08-30 21:05:24', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(157, '001000000001900000000270000000022000000000000000000000000000000000', '202.134.14.148', NULL, '2020-08-30 23:52:07', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(158, '001000000001100000000130000000011000000000000000000000000000000000', '103.113.15.5', NULL, '2020-08-31 00:07:13', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(160, '001000000001400000000270000000022000000000000000000000000000000000', '123.200.14.169', NULL, '2020-09-01 10:29:04', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(161, '001000000000200000000270000000022000000000000000000000000000000000', '123.200.14.169', NULL, '2020-09-01 10:29:56', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(162, '001000000000100000000270000000022000000000000000000000000000000000', '123.200.14.169', NULL, '2020-09-01 10:32:04', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(163, '001000000000800000000270000000022000000000000000000000000000000000', '123.200.14.169', NULL, '2020-09-01 10:32:39', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(166, '001000000000100000000180000000021000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-02 08:53:56', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(167, '001000000001000000000130000000011000000000000000000000000000000000', '119.30.39.7', NULL, '2020-09-02 09:21:26', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(168, '001000000001900000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-02 09:31:12', 2, 'Android', 'Xiaomi', 'Redmi 7', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(170, '001000000000100000000180000000021000000000000000000000000000000000', '42.0.4.234', NULL, '2020-09-02 18:33:08', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(171, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-02 18:37:00', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(172, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-02 20:40:48', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(173, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.253.235', NULL, '2020-09-02 22:18:06', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(174, '001000000000500000000270000000022000000000000000000000000000000000', '123.200.14.169', NULL, '2020-09-03 17:39:22', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(176, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-04 12:19:49', 2, 'Windows', '', '', 'desktop', '7', '', 'browser', 'Chrome'),
(181, '001000000001100000000130000000011000000000000000000000000000000000', '37.111.199.195', NULL, '2020-09-06 18:52:03', 2, 'Android', 'Xiaomi', 'MI MAX 2', 'smartphone', '7.1.1', '', 'browser', 'Chrome Mobile'),
(182, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-07 12:36:21', 2, 'Android', 'Samsung', 'GALAXY J2 Prime', 'phablet', '6.0.1', '', 'browser', 'Chrome Mobile'),
(183, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-07 12:44:16', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(185, '001000000000100000000240000000086000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-07 15:06:14', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(186, '001000000002000000000270000000022000000000000000000000000000000000', '123.108.244.98', NULL, '2020-09-08 10:17:17', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(187, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-08 11:12:45', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(188, '001000000002000000000270000000022000000000000000000000000000000000', '119.30.39.250', NULL, '2020-09-09 10:18:17', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(189, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-09 12:00:16', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(190, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-09 15:47:40', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(191, '001000000000100000000240000000086000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-09 15:56:46', 2, 'Android', 'Samsung', 'GALAXY J7 Prime', 'smartphone', '8.1.0', '', 'browser', 'Chrome Mobile'),
(195, '001000000002000000000270000000022000000000000000000000000000000000', '119.30.47.140', NULL, '2020-09-12 10:41:30', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(196, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.253.235', NULL, '2020-09-13 10:09:46', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(198, '001000000001900000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-14 17:46:02', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(199, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-14 17:46:08', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(200, '001000000001900000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-14 17:51:54', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(201, '001000000001900000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-14 18:06:29', 2, 'Android', 'Xiaomi', 'Redmi 7', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(202, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-14 18:59:55', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(203, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-15 11:11:28', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(204, '001000000000100000000240000000086000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-15 11:33:07', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(205, '001000000001100000000130000000011000000000000000000000000000000000', '123.200.14.169', NULL, '2020-09-16 12:18:39', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(206, '001000000001100000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-16 16:12:49', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(207, '001000000001100000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-16 19:55:16', 2, 'Android', 'Xiaomi', 'MI MAX 2', 'smartphone', '7.1.1', '', 'browser', 'Chrome Mobile'),
(208, '001000000002000000000270000000022000000000000000000000000000000000', '139.59.13.100', NULL, '2020-09-19 12:39:59', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(209, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-19 14:49:53', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(210, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-09-19 14:51:47', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(211, '001000000001100000000130000000011000000000000000000000000000000000', '37.111.204.17', NULL, '2020-09-19 19:19:37', 2, 'Android', 'Xiaomi', 'MI MAX 2', 'smartphone', '7.1.1', '', 'browser', 'Chrome Mobile'),
(214, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.253.235', NULL, '2020-09-20 15:38:52', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(216, '001000000001000000000130000000011000000000000000000000000000000000', '103.100.232.42', NULL, '2020-09-24 21:11:14', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(223, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-01 20:00:45', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(224, '001000000001100000000130000000011000000000000000000000000000000000', '119.30.47.78', NULL, '2020-10-02 21:52:20', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(227, '001000000001000000000130000000011000000000000000000000000000000000', '119.30.41.92', NULL, '2020-10-04 10:05:10', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(229, '001000000002000000000270000000022000000000000000000000000000000000', '37.111.218.216', NULL, '2020-10-04 16:12:48', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(230, '001000000001000000000130000000011000000000000000000000000000000000', '119.30.46.180', NULL, '2020-10-04 20:13:08', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(231, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-04 20:57:46', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(232, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-04 21:34:51', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(233, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-04 21:37:04', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(234, '001000000002000000000270000000022000000000000000000000000000000000', '37.111.198.165', NULL, '2020-10-05 10:32:15', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(235, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-05 10:57:18', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(236, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-05 11:31:43', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(238, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-05 20:15:03', 2, 'Android', 'Samsung', 'GALAXY J2 Prime', 'phablet', '6.0.1', '', 'browser', 'Chrome Mobile'),
(239, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.253.235', NULL, '2020-10-06 10:08:51', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(240, '001000000002000000000270000000022000000000000000000000000000000000', '123.108.244.56', NULL, '2020-10-06 18:09:20', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(241, '001000000002000000000270000000022000000000000000000000000000000000', '119.30.41.207', NULL, '2020-10-06 23:35:53', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(244, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.204.160', NULL, '2020-10-08 16:07:36', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(245, '001000000000100000000180000000021000000000000000000000000000000000', '123.200.14.169', NULL, '2020-10-10 09:44:46', 2, 'Android', 'Samsung', 'GALAXY A5 (2016)', 'smartphone', '7.0', '', 'browser', 'Chrome Mobile'),
(246, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-10 09:47:52', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(247, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.198.148', NULL, '2020-10-10 11:08:51', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(248, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.253.235', NULL, '2020-10-10 11:18:24', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(249, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.197.144', NULL, '2020-10-10 12:28:27', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(250, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-10 12:41:55', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(251, '001000000000100000000180000000021000000000000000000000000000000000', '123.200.14.169', NULL, '2020-10-10 13:13:28', 2, 'Android', 'Samsung', 'GALAXY A10', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(252, '001000000001900000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-10 13:22:17', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(253, '001000000001900000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-10 13:36:38', 1, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(256, '001000000001000000000130000000011000000000000000000000000000000000', '119.30.46.196', NULL, '2020-10-10 17:31:40', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(258, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-11 10:28:01', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(259, '001000000001900000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-11 11:46:02', 1, 'Android', 'Xiaomi', 'Redmi 7', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(263, '001000000000800000000240000000015000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-11 19:30:01', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(264, '001000000000500000000240000000015000000000000000000000000000000000', '123.200.14.169', NULL, '2020-10-12 18:10:02', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(266, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.218.220', NULL, '2020-10-13 13:23:36', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(267, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-13 15:22:33', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(268, '001000000002000000000270000000022000000000000000000000000000000000', '123.108.244.205', NULL, '2020-10-14 10:44:06', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(269, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.193.165', NULL, '2020-10-15 10:10:18', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(274, '001000000001000000000130000000011000000000000000000000000000000000', '123.108.246.8', NULL, '2020-10-17 13:42:56', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(275, '001000000001100000000130000000011000000000000000000000000000000000', '123.200.14.169', NULL, '2020-10-17 17:39:41', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Firefox'),
(276, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-17 21:29:57', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(278, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-18 11:27:07', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(279, '001000000001100000000130000000011000000000000000000000000000000000', '123.200.14.169', NULL, '2020-10-18 13:09:02', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(281, '001000000000100000000180000000021000000000000000000000000000000000', '123.108.246.124', NULL, '2020-10-18 21:17:36', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(282, '001000000000100000000180000000021000000000000000000000000000000000', '37.111.217.178', NULL, '2020-10-19 14:28:46', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(283, '001000000001100000000130000000011000000000000000000000000000000000', '103.113.15.8', NULL, '2020-10-19 20:59:09', 2, 'Android', 'Xiaomi', 'MI MAX 2', 'smartphone', '7.1.1', '', 'browser', 'Chrome Mobile'),
(284, '001000000002000000000270000000022000000000000000000000000000000000', '37.111.196.231', NULL, '2020-10-20 11:42:11', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(285, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.233.5', NULL, '2020-10-20 12:02:30', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(286, '001000000001000000000130000000011000000000000000000000000000000000', '119.30.32.2', NULL, '2020-10-20 18:54:35', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(288, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.234.75', NULL, '2020-10-21 10:08:58', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(289, '001000000002000000000270000000022000000000000000000000000000000000', '68.183.235.166', NULL, '2020-10-21 13:03:44', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(292, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-21 15:11:54', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(293, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.234.75', NULL, '2020-10-21 17:52:21', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(294, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-21 17:55:25', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(295, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-21 18:10:38', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(296, '001000000001100000000130000000011000000000000000000000000000000000', '119.30.39.23', NULL, '2020-10-21 18:57:04', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(299, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.245.155', NULL, '2020-10-22 10:26:58', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(300, '001000000001100000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-22 11:26:06', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(301, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-22 13:16:30', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(302, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.204.240', NULL, '2020-10-22 17:29:08', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(311, '001000000001000000000130000000011000000000000000000000000000000000', '123.108.246.132', NULL, '2020-10-27 18:46:12', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(312, '001000000001000000000130000000011000000000000000000000000000000000', '123.108.246.15', NULL, '2020-10-28 15:39:11', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(314, '001000000001100000000130000000011000000000000000000000000000000000', '119.30.32.76', NULL, '2020-10-28 21:50:20', 2, 'Android', 'Xiaomi', 'MI MAX 2', 'smartphone', '7.1.1', '', 'browser', 'Chrome Mobile'),
(315, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.195.71', NULL, '2020-10-29 21:25:19', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(316, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-29 21:57:36', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(318, '001000000001100000000130000000011000000000000000000000000000000000', '103.113.12.8', NULL, '2020-10-30 09:00:09', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(319, '001000000000200000000180000000018000000000000000000000000000000000', '202.144.201.194', NULL, '2020-10-30 09:04:02', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(321, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-31 11:04:55', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(322, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.193.141', NULL, '2020-10-31 14:43:13', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(323, '001000000000100000000180000000021000000000000000000000000000000000', '119.30.39.108', NULL, '2020-10-31 14:43:24', 2, 'Android', 'Samsung', 'GALAXY A5 (2016)', 'smartphone', '7.0', '', 'browser', 'Chrome Mobile'),
(324, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-10-31 15:51:28', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(325, '001000000001000000000130000000011000000000000000000000000000000000', '123.108.244.65', NULL, '2020-10-31 21:02:14', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(326, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.203.124', NULL, '2020-11-01 17:10:18', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(327, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-02 12:17:28', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(328, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.202.151', NULL, '2020-11-02 16:28:30', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(330, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-02 21:09:11', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(332, '001000000002000000000270000000022000000000000000000000000000000000', '104.248.152.45', NULL, '2020-11-03 10:59:21', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(333, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.196.138', NULL, '2020-11-03 13:49:08', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(334, '001000000001000000000130000000011000000000000000000000000000000000', '119.30.41.238', NULL, '2020-11-03 21:59:52', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(336, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.217.177', NULL, '2020-11-04 01:52:57', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(337, '001000000001100000000130000000011000000000000000000000000000000000', '123.200.14.169', NULL, '2020-11-04 11:44:18', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(338, '001000000002000000000270000000022000000000000000000000000000000000', '157.230.250.104', NULL, '2020-11-04 12:00:33', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(339, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-04 16:17:33', 2, 'Windows', '', '', 'desktop', '7', '', 'browser', 'Chrome'),
(340, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-04 16:54:00', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(343, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-04 21:42:28', 2, 'Windows', '', '', 'desktop', '7', '', 'browser', 'Chrome'),
(344, '001000000000100000000180000000021000000000000000000000000000000000', '180.148.214.174', NULL, '2020-11-04 22:42:54', 2, 'Android', 'Samsung', 'GALAXY A5 (2016)', 'smartphone', '7.0', '', 'browser', 'Chrome Mobile'),
(345, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.197.171', NULL, '2020-11-04 22:45:46', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(346, '001000000001100000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-05 11:09:32', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(347, '001000000001100000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-05 11:48:33', 2, 'Android', 'Xiaomi', 'MI MAX 2', 'smartphone', '7.1.1', '', 'browser', 'Chrome Mobile'),
(348, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-05 12:44:54', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(349, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-05 13:31:21', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(353, '001000000001100000000130000000011000000000000000000000000000000000', '103.113.15.8', NULL, '2020-11-05 22:58:26', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(354, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-06 00:30:34', 2, 'Android', 'Samsung', 'GALAXY J2 Prime', 'phablet', '6.0.1', '', 'browser', 'Chrome Mobile'),
(355, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-06 02:50:36', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(356, '001000000001100000000130000000011000000000000000000000000000000000', '37.111.205.134', NULL, '2020-11-06 13:16:21', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(358, '001000000000100000000180000000021000000000000000000000000000000000', '27.147.133.70', NULL, '2020-11-07 17:22:15', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Firefox'),
(359, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-07 17:24:05', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(360, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-07 17:26:44', 2, 'Android', 'Huawei', 'GR5 (2017)', 'smartphone', '7.0', '', 'browser', 'Chrome Mobile'),
(361, '001000000001100000000130000000011000000000000000000000000000000000', '103.113.15.8', NULL, '2020-11-07 18:01:23', 2, 'Android', 'Xiaomi', 'MI MAX 2', 'smartphone', '7.1.1', '', 'browser', 'Chrome Mobile'),
(363, '001000000000800000000240000000015000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-07 18:45:19', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(365, '001000000000100000000240000000086000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-08 17:12:04', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(366, '001000000000100000000240000000086000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-08 17:12:26', 1, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(367, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-08 18:44:59', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(368, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-08 18:48:32', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(370, '001000000000100000000180000000021000000000000000000000000000000000', '37.111.203.205', NULL, '2020-11-09 13:25:45', 2, 'Android', 'Samsung', 'SM-A217F', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(371, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-09 13:28:40', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(373, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-09 14:09:21', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(374, '001000000001100000000130000000011000000000000000000000000000000000', '203.76.100.50', NULL, '2020-11-09 17:24:59', 2, 'Android', 'Xiaomi', 'MI MAX 2', 'smartphone', '7.1.1', '', 'browser', 'Chrome Mobile');
INSERT INTO `devices` (`id`, `user_id`, `ip`, `device_info`, `time`, `active`, `name`, `brand_name`, `model_number`, `type`, `version`, `platform`, `client_type`, `client_name`) VALUES
(376, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-10 10:32:58', 2, 'Android', 'Samsung', 'GALAXY J2 Prime', 'phablet', '6.0.1', '', 'browser', 'Chrome Mobile'),
(377, '001000000000100000000240000000086000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-10 10:33:48', 1, 'Android', 'Samsung', 'GALAXY J7 Prime', 'smartphone', '8.1.0', '', 'browser', 'Chrome Mobile'),
(379, '001000000001100000000130000000011000000000000000000000000000000000', '119.30.38.156', NULL, '2020-11-10 18:27:57', 2, 'Android', 'Xiaomi', 'MI MAX 2', 'smartphone', '7.1.1', '', 'browser', 'Chrome Mobile'),
(380, '001000000001100000000130000000011000000000000000000000000000000000', '37.111.193.202', NULL, '2020-11-10 19:35:55', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(385, '001000000000100000000270000000108000000000000000000000000000000000', '123.200.14.169', NULL, '2020-11-12 11:38:02', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(386, '001000000000100000000180000000021000000000000000000000000000000000', '123.200.14.169', NULL, '2020-11-12 13:53:11', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(389, '001000000001000000000130000000011000000000000000000000000000000000', '103.100.232.42', NULL, '2020-11-13 21:16:16', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(390, '001000000001000000000130000000011000000000000000000000000000000000', '103.100.232.42', NULL, '2020-11-13 21:46:49', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(391, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-14 10:28:17', 2, 'Windows', '', '', 'desktop', '7', '', 'browser', 'Chrome'),
(393, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.4', NULL, '2020-11-14 15:00:55', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(394, '001000000002000000000270000000022000000000000000000000000000000000', '142.93.40.221', NULL, '2020-11-15 10:49:23', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(395, '001000000002000000000270000000022000000000000000000000000000000000', '104.248.152.57', NULL, '2020-11-16 11:54:00', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(398, '001000000000100000000180000000021000000000000000000000000000000000', '180.148.214.174', NULL, '2020-11-16 20:37:38', 2, 'Android', 'Samsung', 'SM-A217F', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(400, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-17 10:16:53', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(401, '001000000002000000000270000000022000000000000000000000000000000000', '157.230.252.110', NULL, '2020-11-17 11:49:05', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(404, '001000000000100000000180000000021000000000000000000000000000000000', '123.200.14.169', NULL, '2020-11-17 14:28:09', 2, 'Android', 'Samsung', 'SM-A217F', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(405, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-17 15:19:06', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(406, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-17 17:56:27', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(407, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-17 20:27:04', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(408, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-17 22:30:36', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(409, '001000000001000000000130000000011000000000000000000000000000000000', '38.86.135.239', NULL, '2020-11-17 22:43:45', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(410, '001000000002000000000270000000022000000000000000000000000000000000', '68.183.235.166', NULL, '2020-11-18 12:03:54', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(412, '001000000002000000000270000000022000000000000000000000000000000000', '142.93.216.81', NULL, '2020-11-18 21:36:19', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(414, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.249.115', NULL, '2020-11-19 13:52:08', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(418, '001000000000100000000180000000021000000000000000000000000000000000', '180.148.214.174', NULL, '2020-11-19 16:46:50', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(419, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-19 16:47:33', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(420, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-19 18:05:45', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(423, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-19 21:38:59', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(426, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-21 10:23:53', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(427, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-21 10:53:15', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(431, '001000000000100000000270000000108000000000000000000000000000000000', '139.59.7.47', NULL, '2020-11-21 19:32:29', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(432, '001000000001000000000130000000011000000000000000000000000000000000', '38.86.135.27', NULL, '2020-11-21 21:19:24', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(434, '001000000001000000000130000000011000000000000000000000000000000000', '162.251.61.97', NULL, '2020-11-22 18:36:27', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(436, '001000000000100000000240000000086000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-24 13:03:40', 1, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(439, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.4', NULL, '2020-11-24 22:26:04', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(440, '001000000002000000000270000000022000000000000000000000000000000000', '157.230.252.110', NULL, '2020-11-25 10:39:49', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(441, '001000000001000000000130000000011000000000000000000000000000000000', '38.91.100.169', NULL, '2020-11-25 13:44:57', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(444, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-26 15:04:45', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(445, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-26 15:04:58', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(447, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-11-26 17:01:22', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(448, '001000000000200000000180000000018000000000000000000000000000000000', '167.88.61.133', NULL, '2020-11-26 17:18:46', 2, 'Android', 'Huawei', 'GR5 (2017)', 'smartphone', '7.0', '', 'browser', 'Chrome Mobile'),
(450, '001000000001100000000130000000011000000000000000000000000000000000', '203.76.100.50', NULL, '2020-11-28 13:30:26', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(451, '001000000001000000000130000000011000000000000000000000000000000000', '38.86.135.238', NULL, '2020-11-29 13:14:36', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(452, '001000000002000000000270000000022000000000000000000000000000000000', '178.128.114.43', NULL, '2020-11-29 15:30:08', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(454, '001000000001000000000130000000011000000000000000000000000000000000', '188.165.32.235', NULL, '2020-11-29 18:38:30', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(456, '001000000000100000000270000000108000000000000000000000000000000000', '139.59.7.47', NULL, '2020-11-29 19:30:25', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(458, '001000000000100000000240000000279000000000000000000000000000000000', '119.148.57.130', NULL, '2020-11-30 13:28:20', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(459, '001000000000100000000240000000279000000000000000000000000000000000', '123.200.14.169', NULL, '2020-11-30 13:56:45', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(460, '001000000001100000000130000000011000000000000000000000000000000000', '123.200.14.169', NULL, '2020-11-30 14:56:08', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(462, '001000000001100000000130000000011000000000000000000000000000000000', '103.113.15.8', NULL, '2020-11-30 21:59:01', 2, 'Android', 'Xiaomi', 'MI MAX 2', 'smartphone', '7.1.1', '', 'browser', 'Chrome Mobile'),
(463, '001000000001100000000130000000011000000000000000000000000000000000', '37.111.193.194', NULL, '2020-12-02 07:56:34', 2, 'Android', 'Xiaomi', 'MI MAX 2', 'smartphone', '7.1.1', '', 'browser', 'Chrome Mobile'),
(464, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-02 11:05:59', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(465, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-02 23:35:08', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(466, '001000000001100000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-03 16:13:01', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(469, '001000000001100000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-03 18:44:11', 2, 'Android', 'Xiaomi', 'MI MAX 2', 'smartphone', '7.1.1', '', 'browser', 'Chrome Mobile'),
(471, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-03 21:37:41', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(472, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.4', NULL, '2020-12-05 14:39:51', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(481, '001000000002000000000270000000022000000000000000000000000000000000', '134.209.106.143', NULL, '2020-12-06 12:23:56', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(483, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.48', NULL, '2020-12-06 17:42:03', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(485, '001000000001000000000130000000011000000000000000000000000000000000', '38.86.135.239', NULL, '2020-12-07 15:17:20', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(487, '001000000000100000000180000000021000000000000000000000000000000000', '119.30.39.150', NULL, '2020-12-07 19:17:28', 2, 'Android', 'Samsung', 'SM-A217F', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(488, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-07 19:19:11', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(490, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-07 20:02:50', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(493, '001000000000600000000240000000015000000000000000000000000000000000', '123.200.14.169', NULL, '2020-12-08 10:16:22', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(494, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-09 10:15:31', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(496, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-10 10:31:18', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(499, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-12 10:34:30', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(501, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.249.229', NULL, '2020-12-14 10:54:08', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(503, '001000000000500000000270000000022000000000000000000000000000000000', '123.200.14.169', NULL, '2020-12-15 10:44:00', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(504, '001000000000200000000180000000018000000000000000000000000000000000', '167.88.61.81', NULL, '2020-12-17 16:38:37', 2, 'Android', 'Huawei', 'GR5 (2017)', 'smartphone', '7.0', '', 'browser', 'Chrome Mobile'),
(506, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.249.236', NULL, '2020-12-20 10:47:19', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(507, '001000000001000000000130000000011000000000000000000000000000000000', '38.86.135.75', NULL, '2020-12-20 13:35:31', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(508, '001000000000100000000180000000021000000000000000000000000000000000', '123.200.14.169', NULL, '2020-12-20 14:43:11', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(509, '001000000000100000000270000000108000000000000000000000000000000000', '178.128.86.17', NULL, '2020-12-20 18:37:57', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(510, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-21 13:21:05', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(511, '001000000001000000000130000000011000000000000000000000000000000000', '188.165.32.235', NULL, '2020-12-21 18:09:46', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(513, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-21 18:36:47', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(514, '001000000000100000000180000000021000000000000000000000000000000000', '42.0.6.225', NULL, '2020-12-21 19:24:54', 2, 'Android', 'Samsung', 'SM-A217F', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(515, '001000000001000000000130000000011000000000000000000000000000000000', '42.0.6.225', NULL, '2020-12-21 19:26:47', 2, 'Android', 'Samsung', 'SM-A217F', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(516, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-21 19:46:37', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(517, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-21 19:47:56', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(518, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-21 22:03:35', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(519, '001000000001000000000130000000011000000000000000000000000000000000', '38.86.135.75', NULL, '2020-12-21 22:08:59', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(521, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.48', NULL, '2020-12-22 21:49:49', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(522, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2020-12-23 20:19:40', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(524, '001000000000200000000180000000018000000000000000000000000000000000', '123.200.14.169', NULL, '2020-12-26 11:29:46', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(526, '001000000000100000000270000000108000000000000000000000000000000000', '178.128.59.245', NULL, '2020-12-30 18:22:51', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(529, '001000000002000000000270000000022000000000000000000000000000000000', '188.166.251.153', NULL, '2021-01-02 11:08:39', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(530, '001000000000100000000180000000021000000000000000000000000000000000', '119.148.57.130', NULL, '2021-01-02 12:08:51', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(532, '001000000001000000000130000000011000000000000000000000000000000000', '103.100.232.42', NULL, '2021-01-02 16:03:12', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(533, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2021-01-02 19:27:58', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(539, '001000000000100000000180000000021000000000000000000000000000000000', '123.200.14.169', NULL, '2021-01-06 11:28:46', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(542, '001000000000100000000180000000021000000000000000000000000000000000', '180.148.214.174', NULL, '2021-01-06 20:08:03', 2, 'Android', 'Samsung', 'SM-A217F', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(543, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2021-01-06 20:13:34', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(544, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2021-01-06 21:45:35', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(545, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2021-01-07 16:01:49', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(546, '001000000001000000000130000000011000000000000000000000000000000000', '188.165.32.235', NULL, '2021-01-07 21:44:24', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(549, '001000000000500000000270000000022000000000000000000000000000000000', '123.200.14.169', NULL, '2021-01-10 10:59:43', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(555, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2021-01-10 20:07:02', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(563, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2021-01-16 11:48:00', 2, 'Android', 'OPPO', 'CPH2119', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(564, '001000000001000000000130000000011000000000000000000000000000000000', '91.232.105.253', NULL, '2021-01-16 14:07:09', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(565, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2021-01-16 20:51:52', 2, 'Android', 'OPPO', 'CPH2119', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(567, '001000000000100000000180000000021000000000000000000000000000000000', '116.68.192.154', NULL, '2021-01-18 12:32:08', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(568, '001000000001000000000130000000011000000000000000000000000000000000', '38.107.226.146', NULL, '2021-01-21 11:23:27', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(569, '001000000001000000000130000000011000000000000000000000000000000000', '38.86.135.27', NULL, '2021-01-21 11:56:01', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(572, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2021-01-23 13:53:34', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Firefox'),
(576, '001000000001000000000130000000011000000000000000000000000000000000', '38.114.114.67', NULL, '2021-01-24 16:20:51', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(577, '001000000001000000000130000000011000000000000000000000000000000000', '38.86.135.27', NULL, '2021-01-24 18:48:34', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(578, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2021-01-24 18:55:33', 1, 'Android', 'Huawei', 'GR5 (2017)', 'smartphone', '7.0', '', 'browser', 'Chrome Mobile'),
(579, '001000000001000000000130000000011000000000000000000000000000000000', '38.91.101.4', NULL, '2021-01-24 20:40:11', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(580, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-01-25 13:18:55', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(581, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-01-25 13:49:20', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(582, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.23', NULL, '2021-01-25 16:02:19', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(583, '001000000001000000000130000000011000000000000000000000000000000000', '38.143.66.99', NULL, '2021-01-25 17:51:15', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(584, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.191', NULL, '2021-01-26 19:28:29', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(585, '001000000000100000000240000000279000000000000000000000000000000000', '123.200.14.169', NULL, '2021-01-27 12:42:21', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(586, '001000000001000000000130000000011000000000000000000000000000000000', '167.88.61.119', NULL, '2021-01-27 13:20:58', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(589, '001000000001000000000130000000011000000000000000000000000000000000', '38.107.226.146', NULL, '2021-01-30 12:29:04', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(590, '001000000000200000000180000000018000000000000000000000000000000000', '123.200.14.169', NULL, '2021-01-30 14:07:36', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(591, '001000000000100000000180000000021000000000000000000000000000000000', '103.214.159.74', NULL, '2021-01-31 21:07:30', 2, 'Android', 'Samsung', 'SM-A217F', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(592, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-01-31 21:09:05', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(593, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-01-31 21:28:27', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(594, '001000000001000000000130000000011000000000000000000000000000000000', '38.143.66.99', NULL, '2021-02-01 16:55:01', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(595, '001000000001000000000130000000011000000000000000000000000000000000', '162.251.61.97', NULL, '2021-02-01 22:27:07', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(596, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-01 22:44:13', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(597, '001000000001000000000130000000011000000000000000000000000000000000', '167.88.61.119', NULL, '2021-02-02 13:54:14', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(598, '001000000001000000000130000000011000000000000000000000000000000000', '38.114.114.67', NULL, '2021-02-02 14:30:21', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(599, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.23', NULL, '2021-02-03 14:06:31', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(601, '001000000001000000000130000000011000000000000000000000000000000000', '38.86.135.84', NULL, '2021-02-03 16:50:39', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(603, '001000000002000000000270000000022000000000000000000000000000000000', '209.97.184.131', NULL, '2021-02-04 11:43:45', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(604, '001000000001000000000130000000011000000000000000000000000000000000', '38.75.137.249', NULL, '2021-02-04 14:18:01', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(605, '001000000000100000000180000000021000000000000000000000000000000000', '27.147.133.70', NULL, '2021-02-04 14:31:56', 2, 'Windows', '', '', 'desktop', '7', 'x64', 'browser', 'Chrome'),
(606, '001000000000100000000180000000021000000000000000000000000000000000', '37.111.199.43', NULL, '2021-02-06 11:38:10', 2, 'Android', 'Samsung', 'SM-A217F', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(607, '001000000002000000000270000000022000000000000000000000000000000000', '178.128.226.249', NULL, '2021-02-06 11:41:22', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(608, '001000000000100000000180000000021000000000000000000000000000000000', '103.214.159.74', NULL, '2021-02-06 14:00:17', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(609, '001000000001000000000130000000011000000000000000000000000000000000', '38.143.66.99', NULL, '2021-02-06 14:01:31', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(610, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-06 14:18:38', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(611, '001000000001000000000130000000011000000000000000000000000000000000', '38.114.114.67', NULL, '2021-02-06 18:55:56', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(612, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-07 10:32:11', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(614, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.9', NULL, '2021-02-07 14:51:48', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(616, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.247.169', NULL, '2021-02-08 10:40:20', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(617, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-08 11:07:03', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(618, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-08 11:41:10', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(619, '001000000001000000000130000000011000000000000000000000000000000000', '38.75.137.249', NULL, '2021-02-08 12:57:02', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(620, '001000000001000000000130000000011000000000000000000000000000000000', '103.100.232.42', NULL, '2021-02-09 10:11:36', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(621, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-09 11:44:17', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(627, '001000000000100000000180000000021000000000000000000000000000000000', '37.111.202.183', NULL, '2021-02-13 09:47:51', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(628, '001000000001000000000130000000011000000000000000000000000000000000', '38.121.43.51', NULL, '2021-02-13 16:06:14', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(629, '001000000002000000000270000000022000000000000000000000000000000000', '188.166.239.164', NULL, '2021-02-14 10:47:59', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(630, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-15 11:20:23', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(631, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-15 11:20:45', 2, 'Android', 'OPPO', 'CPH2119', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(632, '001000000000100000000270000000108000000000000000000000000000000000', '178.128.82.140', NULL, '2021-02-16 17:42:25', 2, 'Android', 'OPPO', 'CPH2119', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(633, '001000000002000000000270000000022000000000000000000000000000000000', '104.248.153.27', NULL, '2021-02-17 10:35:22', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(634, '001000000001100000000130000000011000000000000000000000000000000000', '119.30.38.62', NULL, '2021-02-17 13:15:51', 2, 'Android', 'OPPO', 'CPH2059', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(635, '001000000001000000000130000000011000000000000000000000000000000000', '38.86.135.27', NULL, '2021-02-17 15:36:18', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(638, '001000000002000000000270000000022000000000000000000000000000000000', '37.111.197.139', NULL, '2021-02-20 13:19:43', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(639, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-20 21:02:11', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(640, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-22 10:59:07', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(641, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.249.103', NULL, '2021-02-22 11:09:22', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(642, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.247.176', NULL, '2021-02-22 13:30:40', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(643, '001000000002000000000270000000022000000000000000000000000000000000', '119.30.32.166', NULL, '2021-02-22 16:49:12', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(645, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-22 17:55:32', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(646, '001000000001100000000130000000011000000000000000000000000000000000', '103.113.15.8', NULL, '2021-02-22 21:40:12', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(650, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-24 14:17:12', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(651, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-24 14:22:49', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(652, '001000000000100000000180000000021000000000000000000000000000000000', '123.108.244.74', NULL, '2021-02-24 19:38:52', 2, 'Android', 'Samsung', 'SM-A217F', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(655, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-25 10:18:40', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(656, '001000000002000000000270000000022000000000000000000000000000000000', '68.183.235.166', NULL, '2021-02-25 10:21:12', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(657, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-25 11:19:37', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(658, '001000000002000000000270000000022000000000000000000000000000000000', '104.248.153.27', NULL, '2021-02-25 11:28:14', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(660, '001000000001000000000130000000011000000000000000000000000000000000', '103.100.232.42', NULL, '2021-02-27 08:54:17', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(662, '001000000001000000000130000000011000000000000000000000000000000000', '38.143.66.99', NULL, '2021-02-27 13:37:40', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(664, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.245.139', NULL, '2021-02-27 15:35:07', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(665, '001000000001100000000130000000011000000000000000000000000000000000', '123.200.14.169', NULL, '2021-02-28 09:51:16', 2, 'Android', 'OPPO', 'CPH2059', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(666, '001000000002000000000270000000022000000000000000000000000000000000', '37.111.217.71', NULL, '2021-02-28 10:01:01', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(667, '001000000000100000000250000000019000000000000000000000000000000000', '123.200.14.169', NULL, '2021-02-28 10:33:02', 1, 'Mac', 'Apple', '', 'desktop', '11.1.0', '', 'browser', 'Chrome'),
(668, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-02-28 15:14:09', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(669, '001000000001000000000130000000011000000000000000000000000000000000', '38.75.137.249', NULL, '2021-02-28 17:08:10', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(670, '001000000001000000000130000000011000000000000000000000000000000000', '167.88.61.119', NULL, '2021-02-28 20:07:06', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(671, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.245.155', NULL, '2021-03-01 10:25:22', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(672, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.249.103', NULL, '2021-03-01 11:45:06', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(673, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-01 12:24:23', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(674, '001000000001100000000130000000011000000000000000000000000000000000', '37.111.201.103', NULL, '2021-03-01 15:38:31', 2, 'Android', 'OPPO', 'CPH2059', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(675, '001000000002000000000270000000022000000000000000000000000000000000', '134.209.106.143', NULL, '2021-03-01 15:47:23', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(676, '001000000001000000000130000000011000000000000000000000000000000000', '38.121.43.51', NULL, '2021-03-01 16:47:35', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(678, '001000000001000000000130000000011000000000000000000000000000000000', '38.91.101.4', NULL, '2021-03-01 20:54:17', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(680, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-02 10:17:19', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(681, '001000000000100000000180000000021000000000000000000000000000000000', '123.200.14.169', NULL, '2021-03-02 10:20:07', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(682, '001000000001000000000130000000011000000000000000000000000000000000', '38.107.226.146', NULL, '2021-03-02 12:16:53', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(683, '001000000002000000000270000000022000000000000000000000000000000000', '37.111.217.84', NULL, '2021-03-03 10:30:46', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(687, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.191', NULL, '2021-03-03 15:16:14', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(688, '001000000001000000000130000000011000000000000000000000000000000000', '38.121.43.51', NULL, '2021-03-03 16:30:12', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(689, '001000000001000000000130000000011000000000000000000000000000000000', '38.75.137.249', NULL, '2021-03-03 17:14:51', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(690, '001000000002000000000270000000022000000000000000000000000000000000', '188.166.239.164', NULL, '2021-03-04 10:16:12', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(691, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-04 13:50:40', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(693, '001000000001000000000130000000011000000000000000000000000000000000', '38.114.114.67', NULL, '2021-03-04 16:33:12', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(694, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-04 18:46:02', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(696, '001000000001000000000130000000011000000000000000000000000000000000', '167.88.61.119', NULL, '2021-03-06 13:12:12', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(697, '001000000001000000000130000000011000000000000000000000000000000000', '162.251.61.97', NULL, '2021-03-06 15:52:02', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(698, '001000000001000000000130000000011000000000000000000000000000000000', '38.107.226.146', NULL, '2021-03-06 18:11:58', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(699, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-06 19:01:16', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(700, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-07 10:10:31', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(701, '001000000002000000000270000000022000000000000000000000000000000000', '37.111.236.70', NULL, '2021-03-07 10:27:09', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(702, '001000000000100000000270000000681000000000000000000000000000000000', '123.200.14.169', NULL, '2021-03-07 13:30:09', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(703, '001000000000200000000270000000681000000000000000000000000000000000', '123.200.14.169', NULL, '2021-03-07 13:46:21', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(704, '001000000000300000000270000000681000000000000000000000000000000000', '123.200.14.169', NULL, '2021-03-07 13:50:48', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(705, '001000000000500000000270000000681000000000000000000000000000000000', '123.200.14.169', NULL, '2021-03-07 14:21:25', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(706, '001000000001100000000130000000011000000000000000000000000000000000', '203.76.100.50', NULL, '2021-03-07 15:48:07', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(707, '001000000000300000000270000000681000000000000000000000000000000000', '203.76.100.50', NULL, '2021-03-07 15:49:24', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(708, '001000000001000000000130000000011000000000000000000000000000000000', '38.143.66.99', NULL, '2021-03-07 16:27:04', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(709, '001000000000500000000270000000681000000000000000000000000000000000', '203.76.100.50', NULL, '2021-03-07 16:27:55', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(710, '001000000001000000000130000000011000000000000000000000000000000000', '38.121.43.51', NULL, '2021-03-07 17:39:37', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(711, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.245.125', NULL, '2021-03-07 18:19:21', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(712, '001000000000100000000270000000681000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-07 18:23:51', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(713, '001000000001000000000130000000011000000000000000000000000000000000', '38.86.135.27', NULL, '2021-03-07 18:43:47', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(714, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-07 21:03:48', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(715, '001000000000300000000270000000681000000000000000000000000000000000', '203.76.100.50', NULL, '2021-03-08 10:21:13', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(716, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-08 10:31:44', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(717, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-08 10:32:16', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(719, '001000000002000000000270000000022000000000000000000000000000000000', '68.183.80.115', NULL, '2021-03-08 13:43:09', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(721, '001000000002000000000270000000022000000000000000000000000000000000', '206.189.30.248', NULL, '2021-03-08 18:00:54', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(724, '001000000002000000000270000000022000000000000000000000000000000000', '134.209.106.248', NULL, '2021-03-09 15:02:16', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(725, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-09 16:14:55', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(726, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-10 10:49:44', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(727, '001000000002000000000270000000022000000000000000000000000000000000', '104.248.153.27', NULL, '2021-03-10 12:26:14', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(728, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-10 13:08:23', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(732, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-11 11:00:38', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(733, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-11 11:05:32', 2, 'Android', 'OPPO', 'CPH2119', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(734, '001000000002000000000270000000022000000000000000000000000000000000', '68.183.235.166', NULL, '2021-03-11 16:01:24', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(735, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-11 19:54:03', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(736, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.245.155', NULL, '2021-03-13 12:57:27', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(737, '001000000001000000000130000000011000000000000000000000000000000000', '119.30.38.250', NULL, '2021-03-13 13:14:40', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(742, '001000000002000000000270000000022000000000000000000000000000000000', '119.30.38.89', NULL, '2021-03-14 10:38:58', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(745, '001000000001000000000130000000011000000000000000000000000000000000', '38.91.100.198', NULL, '2021-03-14 16:30:49', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(747, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-15 10:11:16', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(748, '001000000002000000000270000000022000000000000000000000000000000000', '206.189.30.248', NULL, '2021-03-15 19:21:56', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(749, '001000000002000000000270000000022000000000000000000000000000000000', '37.111.197.128', NULL, '2021-03-16 16:56:58', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(750, '001000000001000000000130000000011000000000000000000000000000000000', '38.75.137.249', NULL, '2021-03-16 17:31:46', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(751, '001000000001900000000270000000022000000000000000000000000000000000', '27.131.14.6', NULL, '2021-03-17 09:34:47', 1, 'Android', 'Xiaomi', 'Redmi 7', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(752, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-18 09:54:25', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(753, '001000000002000000000270000000022000000000000000000000000000000000', '68.183.235.166', NULL, '2021-03-18 14:17:50', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(757, '001000000000100000000250000000019000000000000000000000000000000000', '116.68.201.130', NULL, '2021-03-18 21:19:38', 1, 'Mac', 'Apple', '', 'desktop', '11.2.3', '', 'browser', 'Chrome'),
(758, '001000000002000000000270000000022000000000000000000000000000000000', '142.93.216.150', NULL, '2021-03-20 11:10:46', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(760, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-21 09:56:45', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(761, '001000000002000000000270000000022000000000000000000000000000000000', '167.172.161.48', NULL, '2021-03-21 09:58:44', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(763, '001000000000200000000270000000681000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-21 11:37:27', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(764, '001000000000200000000270000000681000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-21 12:09:01', 2, 'Android', 'Vivo', '1906', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(766, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.23', NULL, '2021-03-21 16:18:40', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(768, '001000000002000000000270000000022000000000000000000000000000000000', '139.59.153.79', NULL, '2021-03-22 10:10:16', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(769, '001000000000200000000270000000681000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-22 11:23:16', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(770, '001000000000100000000270000000681000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-22 12:10:40', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(771, '001000000000200000000270000000681000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-22 12:35:38', 2, 'Android', 'Vivo', '1906', 'smartphone', '9', '', 'browser', 'Chrome Mobile');
INSERT INTO `devices` (`id`, `user_id`, `ip`, `device_info`, `time`, `active`, `name`, `brand_name`, `model_number`, `type`, `version`, `platform`, `client_type`, `client_name`) VALUES
(772, '001000000000100000000270000000681000000000000000000000000000000000', '27.147.205.116', NULL, '2021-03-22 13:18:55', 2, 'Android', 'Xiaomi', 'Redmi 8', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(773, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-22 13:24:35', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(775, '001000000000200000000270000000681000000000000000000000000000000000', '119.30.39.27', NULL, '2021-03-22 21:10:29', 2, 'Android', 'Vivo', '1906', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(776, '001000000000100000000270000000681000000000000000000000000000000000', '116.204.228.230', NULL, '2021-03-23 10:56:16', 2, 'Android', 'Xiaomi', 'Redmi 8', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(777, '001000000002000000000270000000022000000000000000000000000000000000', '104.248.153.27', NULL, '2021-03-23 11:23:24', 2, 'Android', 'Vivo', '1904', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(778, '001000000000100000000180000000021000000000000000000000000000000000', '123.200.14.169', NULL, '2021-03-23 18:16:32', 1, 'Android', 'Samsung', 'SM-A217F', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(779, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.9', NULL, '2021-03-23 18:18:31', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(782, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-23 20:20:59', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(784, '001000000000100000000180000000021000000000000000000000000000000000', '27.147.133.70', NULL, '2021-03-24 11:26:06', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(785, '001000000000100000000270000000681000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-24 11:27:48', 1, 'Android', 'Xiaomi', 'Redmi 8', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(786, '001000000000200000000270000000681000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-24 11:30:39', 1, 'Android', 'Vivo', '1906', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(787, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-24 11:37:39', 2, 'Android', 'Vivo', '1904', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(791, '001000000000200000000270000000681000000000000000000000000000000000', '119.30.38.35', NULL, '2021-03-24 12:28:28', 1, 'Android', 'Vivo', '1906', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(792, '001000000001000000000130000000011000000000000000000000000000000000', '38.143.66.99', NULL, '2021-03-24 12:31:23', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(797, '001000000002000000000270000000022000000000000000000000000000000000', '178.128.226.89', NULL, '2021-03-24 14:12:36', 2, 'Android', 'Vivo', '1904', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(798, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-24 15:53:07', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(800, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.245.174', NULL, '2021-03-24 17:33:40', 2, 'Android', 'Vivo', '1904', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(803, '001000000000100000000240000000300000000000000000000000000000000000', '206.189.65.108', NULL, '2021-03-24 20:07:00', 1, 'Android', 'OPPO', 'CPH2119', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(804, '001000000000100000000270000000108000000000000000000000000000000000', '206.189.65.108', NULL, '2021-03-24 20:07:40', 2, 'Android', 'OPPO', 'CPH2119', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(805, '001000000000100000000270000000681000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-24 20:44:15', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(806, '001000000000100000000270000000681000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-24 20:47:17', 1, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(807, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-25 10:35:05', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(809, '001000000001000000000130000000011000000000000000000000000000000000', '167.88.61.9', NULL, '2021-03-25 14:02:06', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(811, '001000000002000000000270000000022000000000000000000000000000000000', '165.22.249.229', NULL, '2021-03-25 15:24:36', 2, 'Android', 'Vivo', '1904', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(812, '001000000000100000000270000000681000000000000000000000000000000000', '27.147.205.116', NULL, '2021-03-25 16:07:30', 1, 'Android', 'Xiaomi', 'Redmi 8', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(813, '001000000002000000000270000000022000000000000000000000000000000000', '68.183.80.115', NULL, '2021-03-25 16:32:25', 2, 'Android', 'Vivo', '1904', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(815, '001000000000200000000270000000681000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-27 11:32:14', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(816, '001000000002000000000270000000022000000000000000000000000000000000', '104.248.153.27', NULL, '2021-03-27 13:01:18', 2, 'Android', 'Vivo', '1904', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(817, '001000000000100000000270000000681000000000000000000000000000000000', '27.147.205.113', NULL, '2021-03-27 13:34:02', 1, 'Android', 'Xiaomi', 'Redmi 8', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(818, '001000000001000000000130000000011000000000000000000000000000000000', '38.114.114.67', NULL, '2021-03-27 14:39:46', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(819, '001000000001000000000130000000011000000000000000000000000000000000', '38.86.135.27', NULL, '2021-03-27 17:22:30', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(820, '001000000002000000000270000000022000000000000000000000000000000000', '209.97.184.131', NULL, '2021-03-27 18:41:26', 2, 'Android', 'Vivo', '1904', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(822, '001000000002000000000270000000022000000000000000000000000000000000', '159.89.112.220', NULL, '2021-03-28 16:39:10', 2, 'Android', 'Vivo', '1904', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(825, '001000000002000000000270000000022000000000000000000000000000000000', '206.189.30.248', NULL, '2021-03-29 10:48:48', 2, 'Android', 'Vivo', '1904', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(826, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-29 15:53:50', 1, 'Android', 'Vivo', '1904', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(827, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-31 11:01:28', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(831, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.203.11', NULL, '2021-03-31 13:18:12', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(832, '001000000000100000000240000000086000000000000000000000000000000000', '116.68.192.154', NULL, '2021-03-31 14:40:49', 1, 'Android', 'OPPO', 'CPH2119', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(835, '001000000001000000000130000000011000000000000000000000000000000000', '119.30.32.183', NULL, '2021-03-31 18:48:32', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(839, '001000000001900000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-04-06 10:25:22', 1, 'Android', 'Xiaomi', 'Redmi 7', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(841, '001000000001000000000130000000011000000000000000000000000000000000', '162.251.61.97', NULL, '2021-04-07 12:40:49', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(843, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.23', NULL, '2021-04-08 12:23:14', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(844, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-04-08 12:32:56', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(845, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-04-08 14:07:23', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(848, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-04-11 19:48:51', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(851, '001000000001000000000130000000011000000000000000000000000000000000', '38.143.66.134', NULL, '2021-04-12 18:05:37', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(854, '001000000000200000000180000000018000000000000000000000000000000000', '38.143.66.99', NULL, '2021-04-20 13:04:19', 1, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(855, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.197.162', NULL, '2021-04-22 13:13:08', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(856, '001000000000200000000180000000018000000000000000000000000000000000', '37.111.197.162', NULL, '2021-04-22 13:13:40', 1, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(857, '001000000000600000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-04-24 13:41:04', 1, 'Android', 'OPPO', 'CPH2119', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(858, '001000000001000000000130000000011000000000000000000000000000000000', '119.30.38.18', NULL, '2021-04-24 14:19:17', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(859, '001000000001000000000130000000011000000000000000000000000000000000', '38.75.137.249', NULL, '2021-04-24 19:07:39', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(860, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.193.151', NULL, '2021-04-24 21:40:54', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(861, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.197.234', NULL, '2021-04-25 14:16:15', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(862, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-04-26 14:32:23', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(863, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.213.194', NULL, '2021-04-26 17:03:26', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(864, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-04-26 19:18:23', 2, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(865, '001000000001000000000130000000011000000000000000000000000000000000', '38.86.135.27', NULL, '2021-04-27 10:43:39', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(866, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-04-27 19:48:33', 2, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(869, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.191', NULL, '2021-04-29 12:12:22', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(871, '001000000000100000000270000000108000000000000000000000000000000000', '157.119.239.254', NULL, '2021-04-30 20:20:35', 2, 'Android', 'OPPO', 'CPH2119', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(873, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.211.36', NULL, '2021-05-02 13:16:12', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(874, '001000000001000000000130000000011000000000000000000000000000000000', '38.114.114.67', NULL, '2021-05-02 18:40:47', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(875, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.9', NULL, '2021-05-03 13:52:01', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(876, '001000000001000000000130000000011000000000000000000000000000000000', '38.68.134.202', NULL, '2021-05-03 14:21:06', 2, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(877, '001000000000100000000180000000021000000000000000000000000000000000', '27.147.133.70', NULL, '2021-05-04 12:36:03', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Firefox'),
(878, '001000000001000000000130000000011000000000000000000000000000000000', '38.91.101.4', NULL, '2021-05-04 12:37:58', 1, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(879, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-05-04 15:45:48', 1, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(882, '001000000002000000000270000000022000000000000000000000000000000000', '116.68.192.154', NULL, '2021-05-06 19:19:12', 1, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(884, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-05-11 11:30:48', 1, 'Android', 'OPPO', 'CPH2083', 'smartphone', '9', '', 'browser', 'Chrome Mobile'),
(886, '001000000000100000000180000000021000000000000000000000000000000000', '103.114.97.114', NULL, '2021-05-15 16:21:31', 1, 'Android', 'Samsung', 'SM-A217F', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(887, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-05-17 11:52:39', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(888, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.210.37', NULL, '2021-05-18 11:47:02', 1, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(889, '001000000001100000000130000000011000000000000000000000000000000000', '123.200.14.169', NULL, '2021-05-18 14:48:04', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(890, '001000000001000000000130000000011000000000000000000000000000000000', '37.111.196.182', NULL, '2021-05-18 18:25:36', 1, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(893, '001000000001000000000130000000011000000000000000000000000000000000', '85.208.110.178', NULL, '2021-05-22 17:53:53', 1, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(901, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2021-05-31 18:01:43', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(902, '001000000000100000000270000000108000000000000000000000000000000000', '116.68.192.154', NULL, '2021-05-31 18:02:38', 1, 'Android', 'OPPO', 'CPH2119', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(910, '001000000002000000000270000000022000000000000000000000000000000000', '142.93.216.150', NULL, '2021-06-05 16:01:29', 1, 'Android', 'Vivo', '1904', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(911, '001000000000800000000240000000015000000000000000000000000000000000', '116.68.192.154', NULL, '2021-06-06 17:12:39', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Chrome'),
(916, '001000000000200000000180000000018000000000000000000000000000000000', '116.68.192.154', NULL, '2021-06-15 11:35:25', 1, 'Android', '', '', 'smartphone', '10', '', 'browser', 'Chrome Mobile'),
(918, '001000000001000000000130000000011000000000000000000000000000000000', '116.68.192.154', NULL, '2021-06-16 18:07:06', 1, 'Android', 'OPPO', 'CPH2119', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(919, '001000000002000000000270000000022000000000000000000000000000000000', '142.93.211.64', NULL, '2021-06-16 18:32:52', 1, 'Android', 'Vivo', '1904', 'smartphone', '11', '', 'browser', 'Chrome Mobile'),
(920, '000000000000100000000000000000000000000000000000000000000000000000', '127.0.0.1', NULL, '2021-07-08 20:37:38', 1, 'Windows', '', '', 'desktop', '10', 'x64', 'browser', 'Firefox');

-- --------------------------------------------------------

--
-- Table structure for table `distribute_bills`
--

CREATE TABLE `distribute_bills` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `document_row_id_of` varchar(250) DEFAULT NULL COMMENT 'root bill/distribution bill row id',
  `receiver_id` varchar(250) DEFAULT NULL,
  `net_payable_amount` double NOT NULL,
  `issue_date` date NOT NULL,
  `round_amount` double NOT NULL,
  `total_paid_amount` double NOT NULL,
  `note` text NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `purchase_rate_net_payable_amount` double NOT NULL,
  `purchase_rate_round_amount` double NOT NULL,
  `payment_modes` text,
  `bank_reconciliation` int(11) NOT NULL,
  `creator_id` varchar(250) DEFAULT NULL,
  `bank_reconciliation_type` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `distribute_bill_items`
--

CREATE TABLE `distribute_bill_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `rate` double NOT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `line_total` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `purchase_rate` double NOT NULL,
  `purchase_rate_line_total` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `branch_id` varchar(250) DEFAULT NULL,
  `document_id` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL,
  `type_option` varchar(250) DEFAULT NULL,
  `member_id` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `authorization_status` int(11) NOT NULL,
  `payment_status` varchar(250) DEFAULT NULL,
  `delivery_status` varchar(250) DEFAULT NULL,
  `recognition_status` varchar(250) DEFAULT NULL,
  `check_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `document_base_stocks`
--

CREATE TABLE `document_base_stocks` (
  `id` int(11) NOT NULL,
  `branch_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `stock` double NOT NULL,
  `rate` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `document_coordinators`
--

CREATE TABLE `document_coordinators` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `coordinator` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `document_helpers`
--

CREATE TABLE `document_helpers` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `document_type` varchar(250) DEFAULT NULL,
  `document_type_option` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL,
  `value` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `draft_invoice_bills`
--

CREATE TABLE `draft_invoice_bills` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `receiver_id` varchar(250) DEFAULT NULL,
  `grand_total` double NOT NULL,
  `actual_total_price` double NOT NULL,
  `total_vat` double NOT NULL,
  `total_labor_cost` double NOT NULL,
  `total_transport_cost` double NOT NULL,
  `total_commission` double NOT NULL,
  `net_payable_amount` double NOT NULL,
  `round_amount` double NOT NULL,
  `issue_date` datetime NOT NULL,
  `due_day` varchar(250) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `note` text,
  `discount` double NOT NULL,
  `discount_type` varchar(250) DEFAULT NULL,
  `flat_discount` double NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `total_paid_amount` double NOT NULL,
  `creator_id` varchar(250) DEFAULT NULL,
  `total_return_amount` double NOT NULL,
  `distribution_status` int(11) NOT NULL,
  `payment_modes` text,
  `bank_reconciliation` int(11) NOT NULL,
  `bank_reconciliation_type` varchar(250) DEFAULT NULL,
  `notify_date` date NOT NULL,
  `item_discounts` text,
  `total_purchase_price` double NOT NULL,
  `withdrawal_paid_amount` double NOT NULL,
  `net_withdrawal_amount` double NOT NULL,
  `image` text,
  `memo_number` text NOT NULL,
  `sales_coordinator` varchar(250) DEFAULT NULL,
  `change_total` double NOT NULL,
  `change_delivered_total` double NOT NULL,
  `change_balance` double NOT NULL,
  `total_cancel_amount` double NOT NULL,
  `deliverable` int(11) NOT NULL,
  `bonus_total` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `draft_invoice_bill_items`
--

CREATE TABLE `draft_invoice_bill_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `rate` double NOT NULL,
  `line_total` double NOT NULL,
  `labor_cost` double NOT NULL,
  `labor_cost_amount` double NOT NULL,
  `labor_cost_type` varchar(250) DEFAULT NULL,
  `commission` double NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `commission_amount` double NOT NULL,
  `commission_type` varchar(250) DEFAULT NULL,
  `vat` double NOT NULL,
  `vat_amount` double NOT NULL,
  `vat_type` varchar(250) DEFAULT NULL,
  `grand_line_total` double NOT NULL,
  `rate_per_unit` double NOT NULL,
  `distribution_amount` double NOT NULL,
  `return_quantity` double NOT NULL,
  `delivered_quantity` double NOT NULL,
  `purchase_price_data` text,
  `line_purchase_price` double NOT NULL,
  `tax_account_id` varchar(250) DEFAULT NULL,
  `changed_quantity` double NOT NULL,
  `canceled_quantity` double NOT NULL,
  `bonus_quantity` double NOT NULL,
  `bonus_amount` double NOT NULL,
  `bonus_id` varchar(250) DEFAULT NULL,
  `delivered_bonus_quantity` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `draft_recognition_slips`
--

CREATE TABLE `draft_recognition_slips` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `document_row_id_of` varchar(250) DEFAULT NULL,
  `ware_house_id` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `creator` varchar(250) DEFAULT NULL,
  `note` text,
  `memo_number` varchar(250) DEFAULT NULL,
  `issue_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `draft_recognition_slip_items`
--

CREATE TABLE `draft_recognition_slip_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `dynamic_pages`
--

CREATE TABLE `dynamic_pages` (
  `id` int(11) NOT NULL,
  `label` varchar(250) DEFAULT NULL,
  `name` text,
  `title` text,
  `description` text,
  `content` text NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `dynamic_report_templates`
--

CREATE TABLE `dynamic_report_templates` (
  `id` int(11) NOT NULL,
  `name` text,
  `template` text,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `id` int(11) NOT NULL,
  `heading` text,
  `description` text,
  `image` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `features`
--

INSERT INTO `features` (`id`, `heading`, `description`, `image`, `active`, `time`) VALUES
(1, 'Feature 1', 'sdfsd', 'static/app/assets/img/default/no-image.png', 2, '2019-10-02 12:16:35'),
(2, 'Feature 2', 'noe', 'media/images/2019/10/02/feature5d9441a931661.jpg', 2, '2019-10-02 12:20:24'),
(3, 'Heading 4', 'not desck', 'media/images/2019/10/02/feature5d948d571cd4a.jpg', 2, '2019-10-02 13:51:07'),
(4, 'Heading 5', 'sdfdsf', 'media/images/2019/10/02/feature5d94572ca2c16.jpg', 2, '2019-10-02 13:52:12'),
(5, 'Heading 6', 'sdfds', 'media/images/2019/10/02/feature5d9457fbe9478.jpg', 2, '2019-10-02 13:55:39'),
(6, 'Heading 4', 'sdfdsf', 'media/images/2019/10/02/feature5d945837ccd2e.jpg', 2, '2019-10-02 13:56:39'),
(7, 'Feature 1', 'dsfdsf', 'media/images/2019/10/02/feature5d945a1ccd7a7.jpg', 1, '2019-10-02 14:04:44'),
(8, 'sadsad', 'asdasd', 'media/images/2019/10/02/feature5d945a62dae67.jpg', 2, '2019-10-02 14:05:54'),
(9, 'heading 9', 'sdfd', 'media/images/2019/10/02/feature5d945e560b574.jpg', 2, '2019-10-02 14:22:45'),
(10, 'heading 10', 'sdfd', 'media/images/2019/10/02/feature5d945e9d93944.jpg', 2, '2019-10-02 14:23:57'),
(11, 'heading 10', 'sdfd', 'media/images/2019/10/02/feature5d945ed2d3191.jpg', 2, '2019-10-02 14:24:50'),
(12, 'sdfdf', 'sdfdf', 'media/images/2019/10/02/feature5d945f39ada2a.jpg', 2, '2019-10-02 14:26:33'),
(13, 'werwerewr', 'werwer', 'media/images/2019/10/02/feature5d945fde2de16.jpg', 2, '2019-10-02 14:29:18'),
(14, 'sadfdsf', 'sdfsdf', 'media/images/2019/10/02/feature5d946094dea6f.jpg', 2, '2019-10-02 14:32:20'),
(15, 'dsa', 'asdas', 'media/images/2019/10/02/feature5d9460ff6b218.jpg', 2, '2019-10-02 14:34:07'),
(16, 'sdfd', 'sdf', 'media/images/2019/10/02/feature5d946171a37de.jpg', 2, '2019-10-02 14:36:01'),
(17, 'Heading 5', 'sdfsd', 'media/images/2019/10/02/feature5d94d3b16a718.jpg', 2, '2019-10-02 22:43:29'),
(18, 'sdfdf', 'sdfsdf', 'media/images/2019/10/02/feature5d94d41c6152e.jpg', 2, '2019-10-02 22:45:16'),
(19, 'Heading 5', 'sdf', 'media/images/2019/10/02/feature5d94d62c27541.jpg', 2, '2019-10-02 22:54:04');

-- --------------------------------------------------------

--
-- Table structure for table `gdns`
--

CREATE TABLE `gdns` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `note` text,
  `remarks` text,
  `issue_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `gdn_items`
--

CREATE TABLE `gdn_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `invoice_document_row_id` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `generated_accounts_ending_balances`
--

CREATE TABLE `generated_accounts_ending_balances` (
  `id` int(11) NOT NULL,
  `source_id` varchar(250) DEFAULT NULL,
  `account_id` varchar(250) DEFAULT NULL,
  `amount` double NOT NULL,
  `time` datetime NOT NULL,
  `branch_id` varchar(250) DEFAULT NULL,
  `method` varchar(250) DEFAULT NULL,
  `document_source_wise_total` text,
  `total_debit` double NOT NULL,
  `total_credit` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `generated_stocks`
--

CREATE TABLE `generated_stocks` (
  `id` int(11) NOT NULL,
  `branch_id` varchar(250) NOT NULL,
  `branch_item_id` varchar(250) NOT NULL,
  `amount` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_bills`
--

CREATE TABLE `invoice_bills` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `receiver_id` varchar(250) DEFAULT NULL,
  `grand_total` double NOT NULL,
  `actual_total_price` double NOT NULL,
  `total_vat` double NOT NULL,
  `total_labor_cost` double NOT NULL,
  `total_transport_cost` double NOT NULL,
  `total_commission` double NOT NULL,
  `net_payable_amount` double NOT NULL,
  `round_amount` double NOT NULL,
  `issue_date` datetime NOT NULL,
  `due_day` varchar(250) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `note` text,
  `discount` double NOT NULL,
  `discount_type` varchar(250) DEFAULT NULL,
  `flat_discount` double NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `total_paid_amount` double NOT NULL,
  `creator_id` varchar(250) DEFAULT NULL,
  `total_return_amount` double NOT NULL,
  `distribution_status` int(11) NOT NULL,
  `payment_modes` text,
  `bank_reconciliation` int(11) NOT NULL,
  `bank_reconciliation_type` varchar(250) DEFAULT NULL,
  `notify_date` date NOT NULL,
  `item_discounts` text,
  `total_purchase_price` double NOT NULL,
  `withdrawal_paid_amount` double NOT NULL COMMENT 'total return back payment amount',
  `net_withdrawal_amount` double NOT NULL COMMENT 'total return back amount by return delete',
  `image` text,
  `memo_number` varchar(250) NOT NULL,
  `sales_coordinator` varchar(250) DEFAULT NULL,
  `change_total` double NOT NULL,
  `change_delivered_total` double NOT NULL,
  `change_balance` double NOT NULL,
  `total_cancel_amount` double NOT NULL,
  `deliverable` int(11) NOT NULL,
  `bonus_total` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_bill_items`
--

CREATE TABLE `invoice_bill_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `rate` double NOT NULL,
  `line_total` double NOT NULL,
  `labor_cost` double NOT NULL,
  `labor_cost_amount` double NOT NULL,
  `labor_cost_type` varchar(250) DEFAULT NULL,
  `commission` double NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `commission_amount` double NOT NULL,
  `commission_type` varchar(250) DEFAULT NULL,
  `vat` double NOT NULL,
  `vat_amount` double NOT NULL,
  `vat_type` varchar(250) DEFAULT NULL,
  `grand_line_total` double NOT NULL,
  `rate_per_unit` double NOT NULL,
  `distribution_amount` double NOT NULL COMMENT 'distribution quantity  as this line unit id/not default unit',
  `return_quantity` double NOT NULL,
  `delivered_quantity` double NOT NULL,
  `purchase_price_data` text,
  `line_purchase_price` double NOT NULL,
  `tax_account_id` varchar(250) DEFAULT NULL,
  `changed_quantity` double NOT NULL,
  `canceled_quantity` double NOT NULL,
  `bonus_quantity` double NOT NULL,
  `bonus_amount` double NOT NULL,
  `bonus_id` varchar(250) DEFAULT NULL,
  `delivered_bonus_quantity` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_bill_item_adjustments`
--

CREATE TABLE `invoice_bill_item_adjustments` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `tax_account_id` varchar(250) DEFAULT NULL,
  `ware_house_id` varchar(250) DEFAULT NULL,
  `adjusted_quantity` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_bill_returns`
--

CREATE TABLE `invoice_bill_returns` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `document_row_id_of` varchar(250) DEFAULT NULL,
  `issue_date` datetime NOT NULL,
  `net_payable_amount` double NOT NULL,
  `round_amount` double NOT NULL,
  `policy_reduce` double NOT NULL,
  `total_fine` double NOT NULL,
  `note` text,
  `remarks` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `grand_total` double NOT NULL,
  `total_policy_reduce` double NOT NULL,
  `total_paid_amount` double NOT NULL,
  `paid_amount_of_root` double NOT NULL COMMENT 'Total paid amount of this root document invoice or bill',
  `payment_modes` text,
  `bank_reconciliation` int(11) NOT NULL,
  `bank_reconciliation_type` varchar(250) DEFAULT NULL,
  `support_document_row_id` varchar(250) DEFAULT NULL,
  `return_coordinator` varchar(250) DEFAULT NULL,
  `delivery_document_row_id` varchar(250) DEFAULT NULL,
  `creator` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_bill_return_items`
--

CREATE TABLE `invoice_bill_return_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `document_row_id_of` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `rate` double NOT NULL,
  `line_total` double NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `remarks` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_bill_transports`
--

CREATE TABLE `invoice_bill_transports` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `transport` varchar(250) DEFAULT NULL,
  `cost_type` varchar(250) DEFAULT NULL,
  `amount` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `branch_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `name` text,
  `code` varchar(250) DEFAULT NULL,
  `category` varchar(250) DEFAULT NULL,
  `selling_price` double NOT NULL,
  `purchase_price` double NOT NULL,
  `offer_price` double NOT NULL,
  `barcode` varchar(250) DEFAULT NULL,
  `image` text NOT NULL,
  `notification_switch` int(11) NOT NULL,
  `notification_amount` double NOT NULL,
  `vat_type` varchar(250) DEFAULT NULL,
  `vat_amount` double NOT NULL,
  `sale_labor_cost_type` varchar(250) DEFAULT NULL,
  `sale_labor_cost_amount` double NOT NULL,
  `purchase_labor_cost_type` varchar(250) NOT NULL,
  `purchase_labor_cost_amount` double NOT NULL,
  `sale_commission_type` varchar(250) NOT NULL,
  `sale_commission_amount` double NOT NULL,
  `purchase_commission_type` varchar(250) NOT NULL,
  `purchase_commission_amount` double NOT NULL,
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
  `brand` varchar(250) DEFAULT NULL,
  `group_id` text,
  `bangla_item_name` text,
  `promotion_status` int(11) NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `promotion_category` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `item_bonus_quantities`
--

CREATE TABLE `item_bonus_quantities` (
  `id` int(11) NOT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `minimum` int(11) NOT NULL,
  `bonus` int(11) NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `item_promotion_rules`
--

CREATE TABLE `item_promotion_rules` (
  `id` int(11) NOT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `bonus_category` varchar(250) DEFAULT NULL,
  `bonus_type` varchar(250) DEFAULT NULL,
  `sale_quantity` double NOT NULL,
  `amount` double NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `item_specifications`
--

CREATE TABLE `item_specifications` (
  `id` int(11) NOT NULL,
  `special_item_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `name` text,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `item_units`
--

CREATE TABLE `item_units` (
  `id` int(11) NOT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_name` text,
  `unit_amount` double NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `last_updates`
--

CREATE TABLE `last_updates` (
  `id` int(11) NOT NULL,
  `type` varchar(250) DEFAULT NULL,
  `type_option` varchar(250) DEFAULT NULL,
  `value` text,
  `user_row_id` varchar(250) DEFAULT NULL,
  `device` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `source` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `last_updates`
--

INSERT INTO `last_updates` (`id`, `type`, `type_option`, `value`, `user_row_id`, `device`, `time`, `source`) VALUES
(1, 'system_designer', 'user_id', '3', '0', '0', '2019-09-12 21:23:48', ''),
(2, 'system_designer', 'member_id', '3', '0', '0', '2019-09-12 21:23:49', ''),
(3, 'customer', 'user_id', '73', '0', '0', '2019-09-12 21:26:00', ''),
(4, 'customer', 'member_id', '62', '0', '0', '2019-09-12 21:26:00', ''),
(5, 'branch', 'user_id', '1', '1', '1', '2019-09-12 23:57:49', ''),
(6, 'branch', 'member_id', '2', '1', '1', '2019-09-12 23:57:50', ''),
(7, 'activate_branch', '000000000000100000000000000000000000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2019-09-12 23:58:20', ''),
(8, 'bank_cash', 'user_id', '19', '1', '1', '2019-09-12 23:59:22', ''),
(9, 'document', 'user_id', '9', '2', '1', '2019-09-12 23:59:46', ''),
(10, 'sms_recharge', 'member_id', '7', '2', '1', '2019-09-12 23:59:46', ''),
(11, 'document', 'user_id', '798', '1', '1', '2019-09-12 23:59:56', ''),
(12, 'sms_memo', 'member_id', '4', '1', '1', '2019-09-12 23:59:56', ''),
(13, 'item', 'user_id', '74', '1', '1', '2020-06-28 20:21:45', ''),
(14, 'stock_increment', 'member_id', '79', '1', '1', '2019-10-14 20:33:09', ''),
(15, 'document', 'user_id', '8', '1', '4', '2019-10-15 08:35:44', ''),
(16, 'cash_sale', 'member_id', '4', '1', '4', '2019-10-15 08:35:44', ''),
(18, 'cash_memo', 'member_id', '4', '1', '4', '2019-10-15 08:35:46', ''),
(19, 'customer', 'user_id', '54', '1', '1', '2020-06-28 21:21:35', ''),
(20, 'customer', 'member_id', '54', '1', '1', '2020-06-28 21:21:35', ''),
(21, 'cash_sale', 'member_id', '158', '1', '1', '2019-10-17 10:27:20', ''),
(23, 'cash_memo', 'member_id', '59', '1', '1', '2019-10-17 10:27:21', ''),
(26, 'sale_delete', 'member_id', '6', '1', '1', '2019-10-21 22:13:31', ''),
(27, 'document', 'user_id', '17', '1', '6', '2019-10-22 00:03:10', ''),
(28, 'recurring_service', 'member_id', '17', '1', '6', '2019-10-22 00:03:10', ''),
(29, 'recurring_service', 'member_id', '41', '1', '1', '2019-10-22 00:14:10', ''),
(30, 'activate_branch', '000000000000200000000000000000000000000000000000000000000000000000', '011000000000100000000010000000001000000000000000000000000000000000', '', '', '2019-10-24 11:31:16', ''),
(31, 'customer', 'user_id', '23', '1', '2', '2019-10-26 09:13:20', ''),
(32, 'customer', 'member_id', '23', '1', '2', '2019-10-26 09:13:20', ''),
(33, 'document', 'user_id', '68', '1', '2', '2019-11-09 11:35:17', ''),
(34, 'cash_sale', 'member_id', '38', '1', '2', '2019-11-09 11:35:17', ''),
(36, 'cash_memo', 'member_id', '29', '1', '2', '2019-11-09 13:28:37', ''),
(37, 'item', 'user_id', '9', '1', '2', '2019-11-12 18:58:46', ''),
(38, 'stock_increment', 'member_id', '1', '1', '2', '2019-11-13 11:12:19', ''),
(44, 'branch', 'user_id', '1', '1', '2', '2019-11-26 12:15:47', ''),
(45, 'branch', 'member_id', '1', '1', '2', '2019-11-26 12:15:47', ''),
(47, 'document', 'user_id', '4', '1', '8', '2019-11-29 00:14:06', ''),
(48, 'cash_sale', 'member_id', '2', '1', '8', '2019-11-29 00:14:06', ''),
(49, 'cash_memo', 'member_id', '2', '1', '8', '2019-11-29 00:14:07', ''),
(50, 'admin', 'user_id', '13', '1', '1', '2019-12-02 12:55:35', ''),
(51, 'admin', 'member_id', '13', '1', '1', '2019-12-02 12:55:35', ''),
(53, 'admin', 'user_id', '33', '0', '0', '2019-12-11 00:22:39', ''),
(54, 'admin', 'member_id', '31', '0', '0', '2019-12-11 00:22:39', ''),
(55, 'payment', 'member_id', '84', '1', '1', '2019-12-16 21:14:19', ''),
(56, 'vendor', 'user_id', '36', '1', '1', '2019-12-28 15:30:19', ''),
(57, 'vendor', 'member_id', '36', '1', '1', '2019-12-28 15:30:19', ''),
(58, 'cash_bill', 'member_id', '74', '1', '1', '2019-12-28 15:30:38', ''),
(65, 'collection', 'member_id', '18', '1', '1', '2020-02-29 10:07:07', ''),
(66, 'receipt_memo', 'member_id', '48', '1', '1', '2020-02-29 13:23:43', ''),
(67, 'initial_balance', 'member_id', '50', '1', '1', '2020-05-04 13:19:04', ''),
(86, 'bill_memo', 'member_id', '21', '1', '1', '2020-05-20 12:40:57', ''),
(93, 'tax_payment', 'member_id', '5', '1', '1', '2020-05-20 15:03:55', ''),
(97, 'bill_return', 'member_id', '27', '1', '1', '2020-05-21 14:34:56', ''),
(98, 'sale_return', 'member_id', '9', '1', '1', '2020-05-22 11:42:17', ''),
(101, 'return_bill_delete', 'member_id', '17', '1', '1', '2020-05-26 12:39:57', ''),
(108, 'branch_item', 'user_id', '33', '1', '1', '2020-05-27 16:56:02', ''),
(118, 'admin', 'user_id', '4', '3', '2', '2020-06-05 12:07:29', ''),
(119, 'admin', 'member_id', '4', '3', '2', '2020-06-05 12:07:29', ''),
(120, 'admin', 'user_id', '2', '2', '1', '2020-06-05 23:37:44', ''),
(121, 'admin', 'member_id', '2', '2', '1', '2020-06-05 23:37:44', ''),
(123, 'branch_vendor', '011000000000100000000010000000001000000000000000000000000000000000', '006000000002900000000010000000001000000000000000000000000000000000', '', '', '2020-06-06 10:34:13', NULL),
(124, 'branch_vendor', '011000000000100000000010000000002000000000000000000000000000000000', '006000000003000000000010000000001000000000000000000000000000000000', '', '', '2020-06-06 10:34:13', NULL),
(125, 'distribution_bill', 'member_id', '9', '1', '1', '2020-06-06 10:34:14', NULL),
(126, 'distributed_bill', 'member_id', '9', '1', '1', '2020-06-06 10:34:14', NULL),
(128, 'distributed_bill_memo', 'member_id', '5', '1', '1', '2020-06-06 12:19:02', ''),
(130, 'branch_vendor', '011000000000100000000010000000001000000000000000000000000000000000', '006000000003200000000010000000001000000000000000000000000000000000', '', '', '2020-06-06 12:32:36', NULL),
(131, 'branch_vendor', '011000000000100000000010000000002000000000000000000000000000000000', '006000000003300000000010000000001000000000000000000000000000000000', '', '', '2020-06-06 12:32:36', NULL),
(132, 'transfer_bill', 'member_id', '11', '1', '1', '2020-06-06 12:51:41', NULL),
(133, 'transferred_bill', 'member_id', '11', '1', '1', '2020-06-06 12:51:41', NULL),
(134, 'transferred_bill_memo', 'member_id', '3', '1', '1', '2020-06-06 12:56:57', ''),
(135, 'transport', 'user_id', '1', '1', '1', '2020-06-06 16:31:09', ''),
(136, 'transport', 'member_id', '1', '1', '1', '2020-06-06 16:31:09', ''),
(137, 'special_item', 'user_id', '1', '1', '1', '2020-06-06 18:26:42', ''),
(138, 'special_item', 'member_id', '1', '1', '1', '2020-06-06 18:26:42', ''),
(141, 'materials_and_finished_goods', 'member_id', '5', '1', '1', '2020-06-07 17:27:01', ''),
(142, 'sms_memo', 'member_id', '2', '2', '1', '2020-06-09 12:16:19', ''),
(143, 'one_time_service', 'member_id', '7', '1', '1', '2020-06-09 22:19:09', ''),
(144, 'service_memo', 'member_id', '11', '1', '1', '2020-06-09 22:21:09', ''),
(145, 'synced_number', '', '80', '1', '1', '2020-06-27 10:39:30', ''),
(146, 'map_source', 'user_id', '6', '1', '1', '2020-06-28 20:21:45', NULL),
(148, 'customer_vendor_item', 'user_id', '18', '1', '1', '2020-07-04 20:12:06', ''),
(151, 'customer_vendor_stock_increment', 'member_id', '3', '1', '1', '2020-07-05 18:48:49', ''),
(152, 'recognition_slip', 'user_id', '2', '1', '1', '2020-07-06 12:35:47', ''),
(153, 'sale_recognition', 'member_id', '16', '1', '1', '2020-07-06 20:29:58', ''),
(154, 'delivery_challan', 'member_id', '8', '1', '1', '2020-07-07 10:58:48', ''),
(157, 'activate_branch', '000000000000300000000000000000000000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-07-07 23:44:34', ''),
(158, 'item', 'user_id', '202', '13', '11', '2020-07-08 21:46:07', ''),
(159, 'customer', 'user_id', '49', '13', '11', '2020-07-08 21:48:46', ''),
(160, 'customer', 'member_id', '49', '13', '11', '2020-07-08 21:48:46', ''),
(161, 'branch_item', 'user_id', '203', '13', '11', '2020-07-08 21:51:25', ''),
(162, 'document', 'user_id', '127', '13', '11', '2020-07-08 21:51:25', ''),
(163, 'stock_increment', 'member_id', '8', '13', '11', '2020-07-08 21:51:25', ''),
(164, 'cash_sale', 'member_id', '45', '13', '11', '2020-07-08 21:51:57', ''),
(165, 'customer_vendor_item', 'user_id', '59', '13', '11', '2020-07-08 21:51:57', ''),
(167, 'vendor', 'user_id', '7', '13', '11', '2020-07-08 21:59:13', ''),
(168, 'vendor', 'member_id', '7', '13', '11', '2020-07-08 21:59:13', ''),
(169, 'sale_recognition', 'member_id', '10', '13', '11', '2020-07-08 22:00:17', ''),
(170, 'delivery_challan', 'member_id', '36', '13', '11', '2020-07-08 22:00:57', ''),
(171, 'branch_vendor', '011000000000100000000010000000001000000000000000000000000000000000', '006000000000200000000130000000011000000000000000000000000000000000', '', '', '2020-07-09 22:29:37', NULL),
(172, 'branch_vendor', '011000000000100000000010000000002000000000000000000000000000000000', '006000000000300000000130000000011000000000000000000000000000000000', '', '', '2020-07-09 22:29:37', NULL),
(173, 'transfer_bill', 'member_id', '4', '13', '11', '2020-07-09 22:29:37', NULL),
(174, 'transferred_bill', 'member_id', '4', '13', '11', '2020-07-09 22:29:37', NULL),
(175, 'stock_recognition', 'member_id', '4', '13', '11', '2020-07-09 22:30:49', ''),
(176, 'document', 'user_id', '5', '1', '10', '2020-07-10 11:39:15', ''),
(177, 'cash_sale', 'member_id', '3', '1', '10', '2020-07-10 11:39:15', ''),
(178, 'customer_vendor_item', 'user_id', '0', '1', '10', '2020-07-10 11:39:15', ''),
(179, 'admin', 'user_id', '11', '13', '11', '2020-07-12 11:26:26', ''),
(180, 'admin', 'member_id', '11', '13', '11', '2020-07-12 11:26:26', ''),
(184, 'sale_return', 'member_id', '5', '13', '11', '2020-07-12 20:38:06', ''),
(185, 'cash_bill', 'member_id', '5', '13', '11', '2020-07-12 20:41:28', ''),
(188, 'show_room', 'user_id', '1', '13', '11', '2020-07-12 21:49:51', ''),
(189, 'show_room', 'member_id', '1', '13', '11', '2020-07-12 21:49:51', ''),
(192, 'activate_branch', '001000000001100000000130000000011000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-07-13 06:11:39', ''),
(193, 'document', 'user_id', '1', '13', '14', '2020-07-13 14:59:57', ''),
(194, 'cash_sale', 'member_id', '1', '13', '14', '2020-07-13 14:59:57', ''),
(195, 'customer_vendor_item', 'user_id', '0', '13', '14', '2020-07-13 14:59:57', ''),
(196, 'document', 'user_id', '3', '24', '15', '2020-07-13 16:26:15', ''),
(197, 'sale_recognition', 'member_id', '1', '24', '15', '2020-07-13 16:26:15', ''),
(198, 'delivery_challan', 'member_id', '1', '24', '15', '2020-07-13 16:26:56', ''),
(199, 'stock_recognition', 'member_id', '1', '24', '15', '2020-07-13 16:40:29', ''),
(200, 'show_room', 'user_id', '1', '24', '17', '2020-07-13 22:55:34', ''),
(201, 'show_room', 'member_id', '1', '24', '17', '2020-07-13 22:55:34', ''),
(202, 'branch', 'user_id', '1', '24', '17', '2020-07-13 23:40:47', ''),
(203, 'branch', 'member_id', '1', '24', '17', '2020-07-13 23:40:47', ''),
(204, 'activate_branch', '001000000000500000000130000000011000000000000000000000000000000000', '011000000000100000000010000000001000000000000000000000000000000000', '', '', '2020-07-14 13:12:15', ''),
(205, 'admin', 'user_id', '2', '18', '18', '2020-07-14 13:14:29', ''),
(206, 'admin', 'member_id', '2', '18', '18', '2020-07-14 13:14:29', ''),
(207, 'sale_return', 'member_id', '1', '1', '10', '2020-07-14 13:29:12', ''),
(208, 'sale_recognition', 'member_id', '1', '1', '10', '2020-07-14 13:44:15', ''),
(209, 'admin', 'user_id', '1', '18', '21', '2020-07-14 13:45:37', ''),
(210, 'admin', 'member_id', '1', '18', '21', '2020-07-14 13:45:37', ''),
(211, 'activate_branch', '001000000000100000000180000000021000000000000000000000000000000000', '011000000000100000000240000000015000000000000000000000000000000000', '', '', '2020-07-14 14:44:33', ''),
(212, 'vendor', 'user_id', '13', '24', '15', '2020-07-14 15:01:43', ''),
(213, 'vendor', 'member_id', '13', '24', '15', '2020-07-14 15:01:43', ''),
(214, 'document', 'user_id', '3', '27', '22', '2020-07-14 15:35:21', ''),
(215, 'delivery_challan', 'member_id', '1', '27', '22', '2020-07-14 15:35:21', ''),
(216, 'admin', 'user_id', '20', '27', '22', '2020-07-14 16:59:12', ''),
(217, 'admin', 'member_id', '20', '27', '22', '2020-07-14 16:59:12', ''),
(218, 'activate_branch', '001000000000100000000180000000018000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-07-14 17:31:05', ''),
(219, 'show_room', 'user_id', '2', '25', '19', '2020-07-14 17:48:39', ''),
(220, 'show_room', 'member_id', '2', '25', '19', '2020-07-14 17:48:39', ''),
(221, 'activate_branch', '001000000000200000000180000000018000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-07-14 22:49:25', ''),
(222, 'document', 'user_id', '5', '26', '25', '2020-07-14 23:49:29', ''),
(223, 'sale_return', 'member_id', '2', '26', '25', '2020-07-14 23:49:29', ''),
(224, 'show_room', 'user_id', '2', '27', '22', '2020-07-15 10:04:27', ''),
(225, 'show_room', 'member_id', '2', '27', '22', '2020-07-15 10:04:27', ''),
(226, 'document', 'user_id', '77', '26', '20', '2020-07-15 13:02:02', ''),
(227, 'stock_out_recognition', 'member_id', '1', '26', '20', '2020-07-15 13:02:02', ''),
(230, 'cash_sale', 'member_id', '14', '26', '20', '2020-07-15 22:06:15', ''),
(231, 'customer_vendor_item', 'user_id', '29', '26', '20', '2020-07-15 22:06:15', ''),
(234, 'activate_branch', '', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-07-15 23:10:28', ''),
(239, 'sale_recognition', 'member_id', '6', '26', '20', '2020-07-16 13:34:28', ''),
(240, 'stock_recognition', 'member_id', '39', '26', '20', '2020-07-16 15:55:21', ''),
(242, 'delivery_challan', 'member_id', '7', '26', '20', '2020-07-16 16:01:04', ''),
(243, 'branch_item', 'user_id', '100', '27', '26', '2020-07-16 16:01:50', ''),
(244, 'document', 'user_id', '18', '27', '26', '2020-07-16 16:01:50', ''),
(245, 'stock_increment', 'member_id', '1', '27', '26', '2020-07-16 16:01:50', ''),
(246, 'admin', 'user_id', '8', '24', '15', '2020-07-16 17:35:19', ''),
(247, 'admin', 'member_id', '8', '24', '15', '2020-07-16 17:35:19', ''),
(248, 'branch', 'user_id', '1', '24', '15', '2020-07-16 17:58:08', ''),
(249, 'branch', 'member_id', '1', '24', '15', '2020-07-16 17:58:08', ''),
(250, 'document', 'user_id', '4', '13', '31', '2020-07-17 19:33:22', ''),
(251, 'cash_sale', 'member_id', '3', '13', '31', '2020-07-17 19:33:22', ''),
(252, 'customer_vendor_item', 'user_id', '0', '13', '31', '2020-07-17 19:38:00', ''),
(253, 'damage_out', 'member_id', '1', '13', '31', '2020-07-17 19:57:41', ''),
(255, 'cash_sale', 'member_id', '13', '27', '26', '2020-07-18 14:31:37', ''),
(256, 'vendor', 'user_id', '4', '27', '26', '2020-07-18 14:45:06', ''),
(257, 'vendor', 'member_id', '4', '27', '26', '2020-07-18 14:45:06', ''),
(258, 'delivery_challan', 'member_id', '2', '27', '26', '2020-07-18 14:50:59', ''),
(259, 'branch_vendor', '011000000000100000000010000000002000000000000000000000000000000000', '006000000000300000000270000000026000000000000000000000000000000000', '', '', '2020-07-18 15:10:22', NULL),
(260, 'branch_vendor', '011000000000100000000010000000001000000000000000000000000000000000', '006000000000400000000270000000026000000000000000000000000000000000', '', '', '2020-07-18 15:10:22', NULL),
(261, 'transfer_bill', 'member_id', '1', '27', '26', '2020-07-18 15:10:22', NULL),
(262, 'transferred_bill', 'member_id', '1', '27', '26', '2020-07-18 15:10:22', NULL),
(263, 'activate_branch', '001000000001900000000270000000022000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-07-18 15:35:04', ''),
(264, 'document', 'user_id', '9', '50', '32', '2020-07-18 15:36:08', ''),
(265, 'cash_sale', 'member_id', '5', '50', '32', '2020-07-18 15:36:08', ''),
(266, 'stock_recognition', 'member_id', '2', '50', '32', '2020-07-18 15:54:47', ''),
(267, 'sale_recognition', 'member_id', '1', '50', '32', '2020-07-18 16:22:14', ''),
(268, 'delivery_challan', 'member_id', '1', '50', '32', '2020-07-18 16:24:59', ''),
(269, 'cash_sale', 'member_id', '2', '27', '22', '2020-07-18 17:03:32', ''),
(270, 'document', 'user_id', '13', '50', '33', '2020-07-18 17:59:30', ''),
(271, 'cash_sale', 'member_id', '6', '50', '33', '2020-07-18 17:59:30', ''),
(272, 'customer_vendor_item', 'user_id', '9', '50', '33', '2020-07-18 17:59:31', ''),
(273, 'stock_recognition', 'member_id', '3', '50', '33', '2020-07-18 18:06:25', ''),
(274, 'delivery_challan', 'member_id', '3', '50', '33', '2020-07-18 18:17:09', ''),
(277, 'damage_out', 'member_id', '2', '13', '11', '2020-07-18 23:21:11', ''),
(279, 'bill_return', 'member_id', '1', '13', '11', '2020-07-18 23:23:33', ''),
(323, 'stock_out_recognition', 'member_id', '3', '13', '11', '2020-07-19 11:14:48', ''),
(324, 'vendor', 'user_id', '1', '26', '20', '2020-07-19 12:22:46', ''),
(325, 'vendor', 'member_id', '1', '26', '20', '2020-07-19 12:22:46', ''),
(329, 'document', 'user_id', '2', '13', '35', '2020-07-19 21:16:02', ''),
(330, 'cash_sale', 'member_id', '1', '13', '35', '2020-07-19 21:16:02', ''),
(331, 'customer_vendor_item', 'user_id', '0', '13', '35', '2020-07-19 21:16:02', ''),
(332, 'delivery_challan', 'member_id', '1', '13', '35', '2020-07-19 21:17:31', ''),
(333, 'document', 'user_id', '7', '50', '36', '2020-07-19 22:12:45', ''),
(334, 'cash_sale', 'member_id', '5', '50', '36', '2020-07-19 22:12:45', ''),
(335, 'customer_vendor_item', 'user_id', '9', '50', '36', '2020-07-19 22:12:45', ''),
(339, 'delivery_challan', 'member_id', '1', '50', '36', '2020-07-19 22:16:41', ''),
(345, 'sale_recognition', 'member_id', '1', '50', '36', '2020-07-19 22:37:07', ''),
(353, 'document', 'user_id', '6', '13', '38', '2020-07-20 15:43:21', ''),
(354, 'cash_sale', 'member_id', '2', '13', '38', '2020-07-20 15:43:21', ''),
(355, 'customer_vendor_item', 'user_id', '1', '13', '38', '2020-07-20 15:43:21', ''),
(356, 'delivery_challan', 'member_id', '2', '13', '38', '2020-07-20 15:48:18', ''),
(357, 'stock_recognition', 'member_id', '2', '13', '38', '2020-07-20 17:25:08', ''),
(358, 'customer_vendor_item', 'user_id', '1', '27', '22', '2020-07-20 18:30:55', ''),
(360, 'document', 'user_id', '4', '50', '41', '2020-07-20 23:08:12', ''),
(361, 'cash_sale', 'member_id', '1', '50', '41', '2020-07-20 23:08:12', ''),
(362, 'customer_vendor_item', 'user_id', '2', '50', '41', '2020-07-20 23:08:12', ''),
(365, 'sale_recognition', 'member_id', '3', '50', '41', '2020-07-20 23:22:30', ''),
(366, 'document', 'user_id', '2', '27', '43', '2020-07-21 13:13:32', ''),
(367, 'cash_sale', 'member_id', '2', '27', '43', '2020-07-21 13:13:32', ''),
(368, 'customer_vendor_item', 'user_id', '1', '27', '43', '2020-07-21 13:13:32', ''),
(369, 'document', 'user_id', '1', '24', '42', '2020-07-21 13:13:46', ''),
(370, 'cash_sale', 'member_id', '1', '24', '42', '2020-07-21 13:13:46', ''),
(382, 'document', 'user_id', '4', '50', '45', '2020-07-21 21:51:07', ''),
(383, 'cash_sale', 'member_id', '1', '50', '45', '2020-07-21 21:51:07', ''),
(384, 'customer_vendor_item', 'user_id', '2', '50', '45', '2020-07-21 21:51:07', ''),
(387, 'delivery_challan', 'member_id', '2', '50', '45', '2020-07-21 21:51:31', ''),
(388, 'sale_recognition', 'member_id', '1', '50', '45', '2020-07-21 22:30:53', ''),
(389, 'sale_return', 'member_id', '2', '26', '20', '2020-07-21 22:33:21', ''),
(390, 'cash_bill', 'member_id', '2', '26', '20', '2020-07-21 22:37:43', ''),
(392, 'bill_return', 'member_id', '2', '26', '20', '2020-07-21 22:40:27', ''),
(395, 'transfer_bill', 'member_id', '2', '26', '20', '2020-07-22 13:16:36', NULL),
(396, 'transferred_bill', 'member_id', '2', '26', '20', '2020-07-22 13:16:36', NULL),
(397, 'branch_item', 'user_id', '1', '26', '20', '2020-07-22 13:16:36', ''),
(398, 'document', 'user_id', '14', '1', '46', '2020-07-22 13:28:57', ''),
(399, 'cash_sale', 'member_id', '7', '1', '46', '2020-07-22 13:28:57', ''),
(400, 'customer_vendor_item', 'user_id', '2', '1', '46', '2020-07-22 13:28:57', ''),
(402, 'item', 'user_id', '1', '50', '33', '2020-07-22 19:02:58', ''),
(408, 'sale_recognition', 'member_id', '1', '50', '33', '2020-07-22 19:15:27', ''),
(409, 'document', 'user_id', '8', '50', '47', '2020-07-22 21:47:48', ''),
(410, 'stock_out_recognition', 'member_id', '1', '50', '47', '2020-07-22 21:47:48', ''),
(411, 'cash_bill', 'member_id', '1', '50', '47', '2020-07-22 21:50:06', ''),
(412, 'customer_vendor_item', 'user_id', '1', '50', '47', '2020-07-22 21:50:06', ''),
(414, 'bill_return', 'member_id', '1', '50', '47', '2020-07-22 21:52:55', ''),
(415, 'sale_recognition', 'member_id', '3', '50', '47', '2020-07-22 22:00:48', ''),
(416, 'delivery_challan', 'member_id', '1', '50', '47', '2020-07-22 22:05:10', ''),
(417, 'sale_return', 'member_id', '1', '50', '47', '2020-07-22 22:07:33', ''),
(418, 'document', 'user_id', '1', '50', '48', '2020-07-23 23:50:37', ''),
(419, 'stock_recognition', 'member_id', '1', '50', '48', '2020-07-23 23:50:37', ''),
(420, 'delivery_challan', 'member_id', '6', '1', '46', '2020-07-25 05:08:50', ''),
(422, 'sale_recognition', 'member_id', '1', '1', '46', '2020-07-25 05:14:10', ''),
(424, 'document', 'user_id', '3', '13', '50', '2020-07-25 11:59:20', ''),
(425, 'cash_sale', 'member_id', '1', '13', '50', '2020-07-25 11:59:20', ''),
(426, 'customer_vendor_item', 'user_id', '0', '13', '50', '2020-07-25 11:59:20', ''),
(427, 'delivery_challan', 'member_id', '1', '13', '50', '2020-07-25 11:59:48', ''),
(428, 'stock_recognition', 'member_id', '1', '13', '50', '2020-07-25 12:08:55', ''),
(429, 'document', 'user_id', '1', '13', '51', '2020-07-25 12:51:44', ''),
(430, 'cash_sale', 'member_id', '1', '13', '51', '2020-07-25 12:51:44', ''),
(431, 'customer_vendor_item', 'user_id', '0', '13', '51', '2020-07-25 12:51:44', ''),
(433, 'document', 'user_id', '8', '50', '52', '2020-07-25 21:05:15', ''),
(434, 'cash_sale', 'member_id', '2', '50', '52', '2020-07-25 21:05:15', ''),
(435, 'customer_vendor_item', 'user_id', '6', '50', '52', '2020-07-25 21:05:15', ''),
(440, 'sale_recognition', 'member_id', '4', '50', '52', '2020-07-25 21:07:36', ''),
(441, 'delivery_challan', 'member_id', '2', '50', '52', '2020-07-25 21:10:27', ''),
(446, 'document', 'user_id', '141', '50', '54', '2020-07-26 10:57:14', ''),
(447, 'cash_sale', 'member_id', '66', '50', '54', '2020-07-26 10:57:14', ''),
(448, 'customer_vendor_item', 'user_id', '414', '50', '54', '2020-07-26 10:57:14', ''),
(452, 'delivery_challan', 'member_id', '30', '50', '54', '2020-07-26 11:04:36', ''),
(453, 'cash_bill', 'member_id', '4', '50', '54', '2020-07-26 11:08:52', ''),
(455, 'stock_recognition', 'member_id', '12', '50', '54', '2020-07-26 12:04:17', ''),
(467, 'sale_recognition', 'member_id', '25', '50', '54', '2020-07-26 12:21:32', ''),
(470, 'activate_branch', '001000000002000000000270000000022000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-07-26 13:34:58', ''),
(471, 'document', 'user_id', '162', '51', '44', '2020-07-26 13:37:38', ''),
(472, 'stock_recognition', 'member_id', '113', '51', '44', '2020-07-26 13:37:38', ''),
(473, 'stock_out_recognition', 'member_id', '1', '51', '44', '2020-07-26 13:45:15', ''),
(474, 'transfer_bill', 'member_id', '1', '51', '44', '2020-07-26 13:47:39', NULL),
(475, 'transferred_bill', 'member_id', '1', '51', '44', '2020-07-26 13:47:39', NULL),
(476, 'branch_item', 'user_id', '0', '51', '44', '2020-07-26 13:47:39', ''),
(477, 'damage_out', 'member_id', '2', '51', '44', '2020-07-26 13:49:36', ''),
(478, 'cash_bill', 'member_id', '3', '51', '44', '2020-07-26 13:52:47', ''),
(479, 'customer_vendor_item', 'user_id', '104', '51', '44', '2020-07-26 13:52:47', ''),
(480, 'bill_return', 'member_id', '1', '51', '44', '2020-07-26 13:55:36', ''),
(485, 'admin', 'user_id', '1', '25', '19', '2020-07-26 15:42:07', ''),
(486, 'admin', 'member_id', '1', '25', '19', '2020-07-26 15:42:07', ''),
(487, 'sale_return', 'member_id', '1', '50', '54', '2020-07-26 16:11:24', ''),
(488, 'stock_out_recognition', 'member_id', '1', '50', '54', '2020-07-26 16:19:48', ''),
(489, 'transfer_bill', 'member_id', '1', '50', '54', '2020-07-26 17:53:19', NULL),
(490, 'transferred_bill', 'member_id', '1', '50', '54', '2020-07-26 17:53:19', NULL),
(491, 'branch_item', 'user_id', '1', '50', '54', '2020-07-26 17:53:19', ''),
(494, 'cash_sale', 'member_id', '8', '51', '44', '2020-07-27 11:12:31', ''),
(499, 'delivery_challan', 'member_id', '22', '51', '44', '2020-07-27 11:16:24', ''),
(501, 'sale_return', 'member_id', '1', '51', '44', '2020-07-27 11:35:41', ''),
(502, 'sale_recognition', 'member_id', '9', '51', '44', '2020-07-27 11:39:22', ''),
(571, 'document', 'user_id', '5', '50', '58', '2020-07-27 22:03:32', ''),
(572, 'cash_sale', 'member_id', '2', '50', '58', '2020-07-27 22:03:32', ''),
(573, 'customer_vendor_item', 'user_id', '4', '50', '58', '2020-07-27 22:03:32', ''),
(578, 'delivery_challan', 'member_id', '2', '50', '58', '2020-07-27 22:17:27', ''),
(579, 'sale_recognition', 'member_id', '1', '50', '58', '2020-07-27 22:18:20', ''),
(682, 'document', 'user_id', '2', '13', '59', '2020-07-28 17:17:51', ''),
(683, 'cash_sale', 'member_id', '1', '13', '59', '2020-07-28 17:17:51', ''),
(684, 'customer_vendor_item', 'user_id', '0', '13', '59', '2020-07-28 17:17:51', ''),
(685, 'delivery_challan', 'member_id', '1', '13', '59', '2020-07-28 17:18:18', ''),
(686, 'item', 'user_id', '1', '50', '54', '2020-07-28 17:18:59', ''),
(736, 'document', 'user_id', '1', '13', '60', '2020-07-28 19:17:00', ''),
(737, 'cash_sale', 'member_id', '1', '13', '60', '2020-07-28 19:17:00', ''),
(738, 'customer_vendor_item', 'user_id', '0', '13', '60', '2020-07-28 19:17:00', ''),
(807, 'activate_branch', '001000000001000000000130000000011000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-07-29 13:02:10', ''),
(831, 'cash_sale', 'member_id', '1', '26', '25', '2020-07-30 14:17:15', ''),
(832, 'customer_vendor_item', 'user_id', '1', '26', '25', '2020-07-30 14:17:15', ''),
(834, 'delivery_challan', 'member_id', '2', '26', '25', '2020-07-30 14:17:44', ''),
(835, 'document', 'user_id', '4', '50', '65', '2020-07-30 21:14:46', ''),
(836, 'cash_sale', 'member_id', '4', '50', '65', '2020-07-30 21:14:46', ''),
(837, 'customer_vendor_item', 'user_id', '30', '50', '65', '2020-07-30 21:14:46', ''),
(869, 'document', 'user_id', '2', '50', '68', '2020-08-02 21:17:00', ''),
(870, 'cash_sale', 'member_id', '2', '50', '68', '2020-08-02 21:17:00', ''),
(871, 'customer_vendor_item', 'user_id', '4', '50', '68', '2020-08-02 21:17:00', ''),
(876, 'document', 'user_id', '6', '50', '71', '2020-08-04 19:49:49', ''),
(877, 'cash_sale', 'member_id', '6', '50', '71', '2020-08-04 19:49:49', ''),
(878, 'customer_vendor_item', 'user_id', '19', '50', '71', '2020-08-04 19:49:49', ''),
(1002, 'activate_branch', '001000000000800000000240000000015000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-08-05 14:43:02', ''),
(1081, 'document', 'user_id', '238', '51', '82', '2020-08-06 10:48:55', ''),
(1082, 'delivery_challan', 'member_id', '26', '51', '82', '2020-08-06 10:48:55', ''),
(1083, 'sale_recognition', 'member_id', '47', '51', '82', '2020-08-06 10:52:29', ''),
(1084, 'document', 'user_id', '112', '50', '83', '2020-08-06 11:00:52', ''),
(1085, 'sale_recognition', 'member_id', '10', '50', '83', '2020-08-06 11:00:52', ''),
(1086, 'delivery_challan', 'member_id', '34', '50', '83', '2020-08-06 11:07:41', ''),
(1087, 'cash_sale', 'member_id', '40', '50', '83', '2020-08-06 11:13:22', ''),
(1088, 'customer_vendor_item', 'user_id', '1401', '50', '83', '2020-08-06 11:13:22', ''),
(1095, 'cash_sale', 'member_id', '36', '51', '82', '2020-08-06 11:27:28', ''),
(1096, 'customer_vendor_item', 'user_id', '874', '51', '82', '2020-08-06 11:27:28', ''),
(1101, 'stock_recognition', 'member_id', '20', '50', '83', '2020-08-06 11:28:25', ''),
(1102, 'document', 'user_id', '9', '26', '84', '2020-08-06 11:47:06', ''),
(1103, 'stock_recognition', 'member_id', '2', '26', '84', '2020-08-06 11:47:06', ''),
(1104, 'cash_sale', 'member_id', '1', '26', '84', '2020-08-06 11:49:46', ''),
(1105, 'customer_vendor_item', 'user_id', '0', '26', '84', '2020-08-06 11:49:47', ''),
(1106, 'delivery_challan', 'member_id', '1', '26', '84', '2020-08-06 11:50:16', ''),
(1146, 'stock_out_recognition', 'member_id', '2', '50', '83', '2020-08-06 12:25:55', ''),
(1147, 'transfer_bill', 'member_id', '1', '50', '83', '2020-08-06 12:54:59', NULL),
(1148, 'transferred_bill', 'member_id', '1', '50', '83', '2020-08-06 12:54:59', NULL),
(1149, 'branch_item', 'user_id', '0', '50', '83', '2020-08-06 12:54:59', ''),
(1150, 'stock_recognition', 'member_id', '124', '51', '82', '2020-08-06 12:58:06', ''),
(1151, 'sale_return', 'member_id', '2', '26', '84', '2020-08-06 13:32:59', ''),
(1190, 'transfer_bill', 'member_id', '1', '26', '84', '2020-08-06 13:55:58', NULL),
(1191, 'transferred_bill', 'member_id', '1', '26', '84', '2020-08-06 13:55:58', NULL),
(1192, 'branch_item', 'user_id', '2', '26', '84', '2020-08-06 13:55:58', ''),
(1207, 'sale_return', 'member_id', '3', '50', '83', '2020-08-06 16:09:28', ''),
(1208, 'delivery_change', 'member_id', '1', '50', '83', '2020-08-06 16:29:16', ''),
(1210, 'sale_return', 'member_id', '1', '51', '82', '2020-08-06 18:34:02', ''),
(1211, 'delivery_change', 'member_id', '1', '26', '84', '2020-08-06 19:48:57', ''),
(1217, 'document', 'user_id', '1', '13', '95', '2020-08-08 16:28:27', ''),
(1218, 'cash_sale', 'member_id', '1', '13', '95', '2020-08-08 16:28:27', ''),
(1219, 'customer_vendor_item', 'user_id', '0', '13', '95', '2020-08-08 16:28:27', ''),
(1220, 'document', 'user_id', '5', '50', '94', '2020-08-08 23:14:00', ''),
(1221, 'cash_sale', 'member_id', '1', '50', '94', '2020-08-08 23:14:00', ''),
(1222, 'customer_vendor_item', 'user_id', '6', '50', '94', '2020-08-08 23:14:00', ''),
(1229, 'delivery_challan', 'member_id', '1', '50', '94', '2020-08-08 23:14:18', ''),
(1230, 'sale_return', 'member_id', '1', '50', '94', '2020-08-08 23:19:42', ''),
(1231, 'delivery_change', 'member_id', '2', '50', '94', '2020-08-08 23:23:58', ''),
(1232, 'document', 'user_id', '3', '26', '104', '2020-08-09 20:54:25', ''),
(1233, 'cash_sale', 'member_id', '2', '26', '104', '2020-08-09 20:54:25', ''),
(1234, 'customer_vendor_item', 'user_id', '30', '26', '104', '2020-08-09 20:54:25', ''),
(1265, 'cash_bill', 'member_id', '1', '26', '104', '2020-08-10 10:24:21', ''),
(1266, 'admin', 'user_id', '1', '27', '108', '2020-08-10 15:29:32', ''),
(1267, 'admin', 'member_id', '1', '27', '108', '2020-08-10 15:29:32', ''),
(1268, 'activate_branch', '001000000000100000000270000000108000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-08-10 16:47:36', ''),
(1269, 'document', 'user_id', '22', '56', '117', '2020-08-10 20:27:00', ''),
(1270, 'delivery_challan', 'member_id', '7', '56', '117', '2020-08-10 20:27:00', ''),
(1271, 'cash_sale', 'member_id', '3', '56', '117', '2020-08-10 20:32:14', ''),
(1272, 'customer_vendor_item', 'user_id', '11', '56', '117', '2020-08-10 20:32:15', ''),
(1273, 'document', 'user_id', '3', '26', '122', '2020-08-11 15:42:33', ''),
(1274, 'cash_sale', 'member_id', '1', '26', '122', '2020-08-11 15:42:33', ''),
(1275, 'customer_vendor_item', 'user_id', '1', '26', '122', '2020-08-11 15:42:33', ''),
(1277, 'delivery_challan', 'member_id', '1', '26', '122', '2020-08-11 15:42:52', ''),
(1278, 'sale_return', 'member_id', '1', '26', '122', '2020-08-11 15:43:44', ''),
(1279, 'document', 'user_id', '9', '26', '123', '2020-08-11 16:28:48', ''),
(1280, 'cash_sale', 'member_id', '3', '26', '123', '2020-08-11 16:28:48', ''),
(1281, 'customer_vendor_item', 'user_id', '32', '26', '123', '2020-08-11 16:28:48', ''),
(1282, 'document', 'user_id', '3', '13', '125', '2020-08-11 16:40:51', ''),
(1283, 'undelivered_cancel', 'member_id', '1', '13', '125', '2020-08-11 16:40:51', ''),
(1284, 'stock_recognition', 'member_id', '1', '13', '125', '2020-08-11 17:50:58', ''),
(1285, 'document', 'user_id', '937', '57', '130', '2020-08-12 10:26:40', ''),
(1286, 'stock_recognition', 'member_id', '937', '57', '130', '2020-08-12 10:26:40', ''),
(1287, 'document', 'user_id', '1200', '26', '131', '2020-08-12 15:05:41', ''),
(1288, 'cash_bill', 'member_id', '36', '26', '131', '2020-08-12 15:05:41', ''),
(1289, 'customer_vendor_item', 'user_id', '175', '26', '131', '2020-08-12 15:05:41', ''),
(1316, 'stock_recognition', 'member_id', '39', '26', '131', '2020-08-12 15:50:35', ''),
(1317, 'item', 'user_id', '3261', '13', '74', '2020-08-12 17:23:56', ''),
(1318, 'customer', 'user_id', '3628', '13', '74', '2020-08-12 17:24:45', ''),
(1319, 'customer', 'member_id', '3628', '13', '74', '2020-08-12 17:24:45', ''),
(1320, 'branch_item', 'user_id', '13657', '13', '74', '2020-08-12 17:26:04', ''),
(1321, 'document', 'user_id', '98', '13', '74', '2020-08-12 17:26:05', ''),
(1322, 'stock_increment', 'member_id', '89', '13', '74', '2020-08-12 17:26:05', ''),
(1323, 'activate_branch', '001000000000600000000240000000015000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-08-12 18:17:39', ''),
(1324, 'item', 'user_id', '2', '51', '82', '2020-08-12 19:22:40', ''),
(1399, 'vendor', 'user_id', '87', '24', '86', '2020-08-13 09:37:16', ''),
(1400, 'vendor', 'member_id', '87', '24', '86', '2020-08-13 09:37:16', ''),
(1401, 'cash_sale', 'member_id', '34', '26', '131', '2020-08-13 10:47:51', ''),
(1403, 'sale_recognition', 'member_id', '6', '26', '131', '2020-08-13 10:48:03', ''),
(1404, 'delivery_challan', 'member_id', '29', '26', '131', '2020-08-13 10:48:45', ''),
(1540, 'customer', 'user_id', '2', '51', '82', '2020-08-13 15:05:40', ''),
(1541, 'customer', 'member_id', '2', '51', '82', '2020-08-13 15:05:40', ''),
(1683, 'item', 'user_id', '1', '50', '83', '2020-08-13 17:13:45', ''),
(1852, 'sale_recognition', 'member_id', '7', '56', '117', '2020-08-16 13:39:02', ''),
(1853, 'sale_return', 'member_id', '1', '56', '117', '2020-08-16 13:55:27', ''),
(2036, 'undelivered_cancel', 'member_id', '3', '26', '131', '2020-08-16 21:28:38', ''),
(2037, 'sale_return', 'member_id', '2', '26', '131', '2020-08-16 21:31:37', ''),
(2038, 'item', 'user_id', '262', '26', '131', '2020-08-16 22:02:26', ''),
(2259, 'vendor', 'user_id', '1', '56', '117', '2020-08-17 20:06:50', ''),
(2260, 'vendor', 'member_id', '1', '56', '117', '2020-08-17 20:06:50', ''),
(2261, 'cash_sale', 'member_id', '9', '13', '74', '2020-08-18 08:21:32', ''),
(2262, 'customer_vendor_item', 'user_id', '19', '13', '74', '2020-08-18 08:21:32', ''),
(2403, 'stock_increment', 'member_id', '6', '26', '123', '2020-08-18 16:33:14', ''),
(2404, 'branch_item', 'user_id', '4', '26', '123', '2020-08-18 16:35:55', ''),
(2405, 'branch_item', 'user_id', '1', '13', '125', '2020-08-18 16:52:07', ''),
(2406, 'stock_increment', 'member_id', '1', '13', '125', '2020-08-18 16:52:07', ''),
(2407, 'document', 'user_id', '6', '26', '140', '2020-08-18 21:46:44', ''),
(2408, 'cash_sale', 'member_id', '2', '26', '140', '2020-08-18 21:46:44', ''),
(2409, 'customer_vendor_item', 'user_id', '1', '26', '140', '2020-08-18 21:46:44', ''),
(2411, 'sale_recognition', 'member_id', '2', '26', '140', '2020-08-18 21:46:55', ''),
(2412, 'delivery_challan', 'member_id', '2', '26', '140', '2020-08-18 21:47:22', ''),
(2613, 'vendor', 'user_id', '3', '24', '145', '2020-08-22 18:53:47', ''),
(2614, 'vendor', 'member_id', '3', '24', '145', '2020-08-22 18:53:47', ''),
(2615, 'vendor', 'user_id', '7', '26', '131', '2020-08-23 10:52:02', ''),
(2616, 'vendor', 'member_id', '7', '26', '131', '2020-08-23 10:52:02', ''),
(2781, 'branch_item', 'user_id', '1028', '26', '131', '2020-08-24 12:13:40', ''),
(2782, 'stock_increment', 'member_id', '1028', '26', '131', '2020-08-24 12:13:40', ''),
(2918, 'document', 'user_id', '4', '23', '147', '2020-08-26 13:24:59', ''),
(2919, 'cash_sale', 'member_id', '3', '23', '147', '2020-08-26 13:24:59', ''),
(2920, 'customer_vendor_item', 'user_id', '94', '23', '147', '2020-08-26 13:24:59', ''),
(2945, 'customer', 'user_id', '1', '50', '83', '2020-08-26 13:35:23', ''),
(2946, 'customer', 'member_id', '1', '50', '83', '2020-08-26 13:35:23', ''),
(2959, 'admin', 'user_id', '3', '24', '86', '2020-08-27 11:17:55', ''),
(2960, 'admin', 'member_id', '3', '24', '86', '2020-08-27 11:17:55', ''),
(3019, 'activate_branch', '001000000000100000000240000000086000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-08-27 15:22:06', ''),
(3020, 'document', 'user_id', '465', '58', '148', '2020-08-27 16:11:04', ''),
(3021, 'stock_recognition', 'member_id', '465', '58', '148', '2020-08-27 16:11:04', ''),
(3350, 'document', 'user_id', '34', '1', '78', '2020-08-28 19:28:07', ''),
(3351, 'cash_sale', 'member_id', '3', '1', '78', '2020-08-28 19:28:07', ''),
(3352, 'customer_vendor_item', 'user_id', '10', '1', '78', '2020-08-28 19:28:07', ''),
(3516, 'stock_recognition', 'member_id', '2', '56', '117', '2020-08-29 12:54:43', ''),
(3517, 'cash_bill', 'member_id', '2', '56', '117', '2020-08-29 14:52:09', ''),
(3521, 'document', 'user_id', '1', '50', '149', '2020-08-29 16:01:22', ''),
(3522, 'cash_sale', 'member_id', '1', '50', '149', '2020-08-29 16:01:22', ''),
(3523, 'customer_vendor_item', 'user_id', '11', '50', '149', '2020-08-29 16:01:22', ''),
(3535, 'document', 'user_id', '8', '50', '150', '2020-08-29 16:08:32', ''),
(3536, 'cash_sale', 'member_id', '8', '50', '150', '2020-08-29 16:08:32', ''),
(3537, 'customer_vendor_item', 'user_id', '33', '50', '150', '2020-08-29 16:08:32', ''),
(3571, 'document', 'user_id', '16', '26', '152', '2020-08-30 00:00:01', ''),
(3572, 'undelivered_cancel', 'member_id', '2', '26', '152', '2020-08-30 00:00:01', ''),
(3573, 'document', 'user_id', '1650', '56', '154', '2020-08-30 11:16:38', ''),
(3574, 'cash_sale', 'member_id', '2', '56', '154', '2020-08-30 11:16:38', ''),
(3575, 'customer_vendor_item', 'user_id', '772', '56', '154', '2020-08-30 11:16:38', ''),
(3605, 'sale_recognition', 'member_id', '5', '56', '154', '2020-08-30 11:43:47', ''),
(3606, 'delivery_challan', 'member_id', '7', '56', '154', '2020-08-30 11:52:24', ''),
(3607, 'stock_recognition', 'member_id', '120', '56', '154', '2020-08-30 12:02:21', ''),
(3610, 'document', 'user_id', '368', '50', '153', '2020-08-30 13:01:47', ''),
(3611, 'cash_sale', 'member_id', '142', '50', '153', '2020-08-30 13:01:47', ''),
(3612, 'customer_vendor_item', 'user_id', '2015', '50', '153', '2020-08-30 13:01:47', ''),
(3652, 'delivery_challan', 'member_id', '144', '50', '153', '2020-08-30 13:02:30', ''),
(3653, 'document', 'user_id', '843', '56', '155', '2020-08-30 17:10:31', ''),
(3654, 'stock_recognition', 'member_id', '3', '56', '155', '2020-08-30 17:10:31', ''),
(3655, 'cash_sale', 'member_id', '2', '56', '155', '2020-08-30 17:14:55', ''),
(3656, 'customer_vendor_item', 'user_id', '685', '56', '155', '2020-08-30 17:14:55', ''),
(3664, 'delivery_challan', 'member_id', '2', '56', '155', '2020-08-30 17:15:19', ''),
(3665, 'sale_return', 'member_id', '1', '56', '155', '2020-08-30 17:31:48', ''),
(3666, 'cash_bill', 'member_id', '682', '56', '155', '2020-08-30 17:34:40', ''),
(3669, 'undelivered_cancel', 'member_id', '1', '56', '155', '2020-08-30 17:49:33', ''),
(3670, 'customer', 'user_id', '1814', '1', '78', '2020-08-30 19:06:52', ''),
(3671, 'customer', 'member_id', '1814', '1', '78', '2020-08-30 19:06:52', ''),
(3672, 'item', 'user_id', '1646', '1', '78', '2020-08-30 19:07:12', ''),
(3673, 'branch_item', 'user_id', '1000', '1', '78', '2020-08-30 19:08:09', ''),
(3674, 'stock_increment', 'member_id', '2', '1', '78', '2020-08-30 19:08:09', ''),
(3675, 'branch_item', 'user_id', '5584', '1', '91', '2020-08-30 19:11:48', ''),
(3676, 'document', 'user_id', '18', '1', '91', '2020-08-30 19:11:48', ''),
(3677, 'stock_increment', 'member_id', '14', '1', '91', '2020-08-30 19:11:48', ''),
(3678, 'vendor', 'user_id', '17', '24', '156', '2020-08-30 21:08:46', ''),
(3679, 'vendor', 'member_id', '17', '24', '156', '2020-08-30 21:08:46', ''),
(3680, 'cash_sale', 'member_id', '6', '26', '152', '2020-08-30 22:27:11', ''),
(3681, 'customer_vendor_item', 'user_id', '52', '26', '152', '2020-08-30 22:27:12', ''),
(3688, 'sale_recognition', 'member_id', '1', '26', '152', '2020-08-30 22:28:07', ''),
(3689, 'delivery_challan', 'member_id', '1', '26', '152', '2020-08-30 22:28:49', ''),
(3690, 'sale_return', 'member_id', '1', '26', '152', '2020-08-30 22:30:15', ''),
(3737, 'stock_recognition', 'member_id', '5', '26', '152', '2020-08-31 00:11:40', ''),
(4100, 'stock_out_recognition', 'member_id', '21', '26', '131', '2020-08-31 15:40:59', ''),
(4156, 'document', 'user_id', '4', '27', '108', '2020-08-31 18:18:44', ''),
(4157, 'cash_sale', 'member_id', '4', '27', '108', '2020-08-31 18:18:44', ''),
(4158, 'customer_vendor_item', 'user_id', '4', '27', '108', '2020-08-31 18:18:44', ''),
(4180, 'cash_sale', 'member_id', '1', '1', '91', '2020-09-01 08:30:14', ''),
(4181, 'customer_vendor_item', 'user_id', '7', '1', '91', '2020-09-01 08:30:14', ''),
(4189, 'sale_recognition', 'member_id', '3', '1', '91', '2020-09-01 08:32:24', ''),
(4199, 'activate_branch', '001000000001400000000270000000022000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-09-01 10:29:25', ''),
(4200, 'activate_branch', '001000000000200000000270000000022000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-09-01 10:29:59', ''),
(4201, 'activate_branch', '001000000000100000000270000000022000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-09-01 10:32:08', ''),
(4202, 'activate_branch', '001000000000800000000270000000022000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-09-01 10:32:41', ''),
(4224, 'transfer_bill', 'member_id', '1', '26', '131', '2020-09-01 12:43:24', NULL),
(4225, 'transferred_bill', 'member_id', '1', '26', '131', '2020-09-01 12:43:24', NULL),
(4319, 'stock_recognition', 'member_id', '81', '50', '153', '2020-09-01 19:36:26', ''),
(4320, 'stock_out_recognition', 'member_id', '2', '51', '82', '2020-09-02 00:08:22', ''),
(4321, 'transfer_bill', 'member_id', '1', '51', '82', '2020-09-02 09:06:21', NULL),
(4322, 'transferred_bill', 'member_id', '1', '51', '82', '2020-09-02 09:06:21', NULL),
(4323, 'branch_item', 'user_id', '0', '51', '82', '2020-09-02 09:06:21', ''),
(4382, 'vendor', 'user_id', '1', '27', '108', '2020-09-02 17:04:10', ''),
(4383, 'vendor', 'member_id', '1', '27', '108', '2020-09-02 17:04:10', ''),
(4483, 'document', 'user_id', '200', '51', '172', '2020-09-02 21:56:53', ''),
(4484, 'stock_recognition', 'member_id', '52', '51', '172', '2020-09-02 21:56:53', ''),
(4485, 'stock_out_recognition', 'member_id', '20', '51', '172', '2020-09-02 22:10:09', ''),
(4537, 'cash_sale', 'member_id', '63', '51', '172', '2020-09-03 12:36:58', ''),
(4538, 'customer_vendor_item', 'user_id', '1173', '51', '172', '2020-09-03 12:36:58', ''),
(4550, 'delivery_challan', 'member_id', '65', '51', '172', '2020-09-03 12:37:11', ''),
(4666, 'customer', 'user_id', '59', '26', '131', '2020-09-03 15:20:14', ''),
(4667, 'customer', 'member_id', '59', '26', '131', '2020-09-03 15:20:14', ''),
(4788, 'activate_branch', '001000000000500000000270000000022000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2020-09-03 17:40:24', ''),
(5024, 'document', 'user_id', '2', '51', '176', '2020-09-04 12:42:01', ''),
(5025, 'stock_recognition', 'member_id', '1', '51', '176', '2020-09-04 12:42:01', ''),
(5026, 'stock_out_recognition', 'member_id', '1', '51', '176', '2020-09-04 13:00:04', ''),
(5267, 'stock_out_recognition', 'member_id', '1', '50', '153', '2020-09-05 21:48:24', ''),
(5370, 'customer', 'user_id', '7', '51', '172', '2020-09-06 13:54:28', ''),
(5371, 'customer', 'member_id', '7', '51', '172', '2020-09-06 13:54:28', ''),
(5737, 'document', 'user_id', '1023', '57', '183', '2020-09-07 12:46:37', ''),
(5738, 'stock_recognition', 'member_id', '1023', '57', '183', '2020-09-07 12:46:37', ''),
(5850, 'document', 'user_id', '2647', '58', '185', '2020-09-07 15:09:08', ''),
(5851, 'stock_recognition', 'member_id', '2647', '58', '185', '2020-09-07 15:09:08', ''),
(6672, 'delivery_challan', 'member_id', '1', '23', '147', '2020-09-08 20:36:41', ''),
(6673, 'item', 'user_id', '37', '56', '155', '2020-09-08 21:11:01', ''),
(6674, 'branch_item', 'user_id', '152', '56', '155', '2020-09-08 21:17:17', ''),
(6675, 'stock_increment', 'member_id', '152', '56', '155', '2020-09-08 21:17:17', ''),
(6724, 'document', 'user_id', '287', '51', '189', '2020-09-09 12:15:36', ''),
(6725, 'delivery_challan', 'member_id', '118', '51', '189', '2020-09-09 12:15:36', ''),
(6727, 'cash_sale', 'member_id', '111', '51', '189', '2020-09-09 12:57:08', ''),
(6728, 'customer_vendor_item', 'user_id', '1612', '51', '189', '2020-09-09 12:57:08', ''),
(6779, 'stock_recognition', 'member_id', '28', '51', '189', '2020-09-09 15:46:19', ''),
(7157, 'stock_out_recognition', 'member_id', '30', '51', '189', '2020-09-10 15:50:41', ''),
(7792, 'customer', 'user_id', '1', '51', '189', '2020-09-14 10:17:10', ''),
(7793, 'customer', 'member_id', '1', '51', '189', '2020-09-14 10:17:10', ''),
(8152, 'document', 'user_id', '502', '50', '200', '2020-09-14 19:56:29', ''),
(8153, 'cash_sale', 'member_id', '235', '50', '200', '2020-09-14 19:56:29', ''),
(8154, 'customer_vendor_item', 'user_id', '3235', '50', '200', '2020-09-14 19:56:29', ''),
(8184, 'delivery_challan', 'member_id', '245', '50', '200', '2020-09-14 20:33:04', ''),
(9673, 'document', 'user_id', '342', '51', '210', '2020-09-19 15:11:54', ''),
(9674, 'cash_sale', 'member_id', '128', '51', '210', '2020-09-19 15:11:54', ''),
(9675, 'customer_vendor_item', 'user_id', '1833', '51', '210', '2020-09-19 15:11:54', ''),
(9705, 'delivery_challan', 'member_id', '116', '51', '210', '2020-09-19 15:17:38', ''),
(9707, 'stock_out_recognition', 'member_id', '33', '51', '210', '2020-09-19 15:27:36', ''),
(9751, 'stock_recognition', 'member_id', '41', '51', '210', '2020-09-19 15:37:05', ''),
(11030, 'customer', 'user_id', '7', '51', '210', '2020-09-24 16:33:54', ''),
(11031, 'customer', 'member_id', '7', '51', '210', '2020-09-24 16:33:54', ''),
(11270, 'customer', 'user_id', '11', '50', '200', '2020-09-26 15:36:37', ''),
(11271, 'customer', 'member_id', '11', '50', '200', '2020-09-26 15:36:37', ''),
(11555, 'document', 'user_id', '1', '51', '209', '2020-09-27 20:26:26', ''),
(11556, 'delivery_challan', 'member_id', '1', '51', '209', '2020-09-27 20:26:26', ''),
(11557, 'document', 'user_id', '1', '50', '198', '2020-09-27 20:26:37', ''),
(11558, 'delivery_challan', 'member_id', '1', '50', '198', '2020-09-27 20:26:37', ''),
(12625, 'stock_recognition', 'member_id', '8', '50', '200', '2020-10-01 16:34:56', ''),
(12735, 'document', 'user_id', '12', '23', '223', '2020-10-01 20:03:26', ''),
(12736, 'cash_sale', 'member_id', '6', '23', '223', '2020-10-01 20:03:26', ''),
(12737, 'customer_vendor_item', 'user_id', '64', '23', '223', '2020-10-01 20:03:26', ''),
(12821, 'item', 'user_id', '7', '51', '210', '2020-10-03 17:51:23', ''),
(13007, 'delivery_challan', 'member_id', '6', '23', '223', '2020-10-03 20:24:13', ''),
(13010, 'stock_out_recognition', 'member_id', '6', '50', '200', '2020-10-03 20:50:33', ''),
(13284, 'branch_item', 'user_id', '24', '51', '210', '2020-10-04 18:49:29', ''),
(13285, 'stock_increment', 'member_id', '24', '51', '210', '2020-10-04 18:49:29', ''),
(13286, 'item', 'user_id', '2', '50', '200', '2020-10-04 18:49:49', ''),
(13287, 'branch_item', 'user_id', '8', '50', '200', '2020-10-04 18:49:49', ''),
(13288, 'stock_increment', 'member_id', '8', '50', '200', '2020-10-04 18:49:49', ''),
(13390, 'document', 'user_id', '1', '51', '229', '2020-10-04 21:02:33', ''),
(13391, 'delivery_challan', 'member_id', '1', '51', '229', '2020-10-04 21:02:33', ''),
(13392, 'document', 'user_id', '3292', '57', '232', '2020-10-04 21:36:45', ''),
(13393, 'stock_recognition', 'member_id', '3292', '57', '232', '2020-10-04 21:36:45', ''),
(13403, 'document', 'user_id', '139', '51', '236', '2020-10-05 11:53:51', ''),
(13404, 'cash_sale', 'member_id', '53', '51', '236', '2020-10-05 11:53:51', ''),
(13405, 'customer_vendor_item', 'user_id', '752', '51', '236', '2020-10-05 11:53:51', ''),
(13407, 'delivery_challan', 'member_id', '45', '51', '236', '2020-10-05 11:54:55', ''),
(13417, 'stock_recognition', 'member_id', '10', '51', '236', '2020-10-05 12:59:27', ''),
(13419, 'item', 'user_id', '6', '51', '236', '2020-10-05 13:37:32', ''),
(13420, 'branch_item', 'user_id', '24', '51', '236', '2020-10-05 13:37:32', ''),
(13421, 'stock_increment', 'member_id', '24', '51', '236', '2020-10-05 13:37:32', ''),
(13521, 'customer', 'user_id', '5', '51', '236', '2020-10-05 15:21:07', ''),
(13522, 'customer', 'member_id', '5', '51', '236', '2020-10-05 15:21:07', ''),
(13563, 'stock_out_recognition', 'member_id', '7', '51', '236', '2020-10-05 17:20:57', ''),
(14164, 'document', 'user_id', '1', '51', '240', '2020-10-06 20:30:03', ''),
(14165, 'delivery_challan', 'member_id', '1', '51', '240', '2020-10-06 20:30:03', ''),
(14181, 'document', 'user_id', '3', '51', '241', '2020-10-06 23:36:24', ''),
(14182, 'delivery_challan', 'member_id', '3', '51', '241', '2020-10-06 23:36:24', ''),
(14944, 'document', 'user_id', '608', '51', '246', '2020-10-10 09:49:46', ''),
(14945, 'delivery_challan', 'member_id', '181', '51', '246', '2020-10-10 09:49:46', ''),
(14957, 'cash_sale', 'member_id', '193', '51', '246', '2020-10-10 11:17:53', ''),
(14958, 'customer_vendor_item', 'user_id', '3419', '51', '246', '2020-10-10 11:17:53', ''),
(14984, 'stock_out_recognition', 'member_id', '21', '51', '246', '2020-10-10 11:58:36', ''),
(14985, 'customer', 'user_id', '31', '51', '246', '2020-10-10 12:23:07', ''),
(14986, 'customer', 'member_id', '31', '51', '246', '2020-10-10 12:23:07', ''),
(15029, 'document', 'user_id', '9226', '50', '252', '2020-10-10 13:23:34', ''),
(15030, 'delivery_challan', 'member_id', '4347', '50', '252', '2020-10-10 13:23:34', ''),
(15031, 'cash_sale', 'member_id', '4379', '50', '252', '2020-10-10 13:35:55', ''),
(15032, 'customer_vendor_item', 'user_id', '40174', '50', '252', '2020-10-10 13:35:55', ''),
(15045, 'stock_recognition', 'member_id', '85', '51', '246', '2020-10-10 13:39:09', ''),
(15056, 'customer', 'user_id', '97', '50', '252', '2020-10-10 14:07:17', ''),
(15057, 'customer', 'member_id', '97', '50', '252', '2020-10-10 14:07:17', ''),
(15183, 'branch_item', 'user_id', '16', '50', '252', '2020-10-10 16:15:14', ''),
(15184, 'stock_increment', 'member_id', '16', '50', '252', '2020-10-10 16:15:15', ''),
(15636, 'item', 'user_id', '32', '51', '246', '2020-10-11 19:57:43', ''),
(15637, 'branch_item', 'user_id', '128', '51', '246', '2020-10-11 19:57:43', ''),
(15638, 'stock_increment', 'member_id', '128', '51', '246', '2020-10-11 19:57:43', '');
INSERT INTO `last_updates` (`id`, `type`, `type_option`, `value`, `user_row_id`, `device`, `time`, `source`) VALUES
(15838, 'item', 'user_id', '3', '50', '252', '2020-10-12 14:55:00', ''),
(16203, 'document', 'user_id', '4', '51', '258', '2020-10-12 20:33:08', ''),
(16204, 'delivery_challan', 'member_id', '4', '51', '258', '2020-10-12 20:33:08', ''),
(16868, 'stock_out_recognition', 'member_id', '6', '50', '252', '2020-10-14 14:16:36', ''),
(17759, 'item', 'user_id', '2', '27', '141', '2020-10-15 21:58:14', ''),
(17760, 'branch_item', 'user_id', '2', '27', '141', '2020-10-15 21:58:14', ''),
(17761, 'document', 'user_id', '2', '27', '141', '2020-10-15 21:58:14', ''),
(17762, 'stock_increment', 'member_id', '2', '27', '141', '2020-10-15 21:58:14', ''),
(18386, 'document', 'user_id', '3', '23', '276', '2020-10-17 21:56:06', ''),
(18387, 'cash_sale', 'member_id', '2', '23', '276', '2020-10-17 21:56:06', ''),
(18388, 'customer_vendor_item', 'user_id', '22', '23', '276', '2020-10-17 21:56:06', ''),
(18411, 'delivery_challan', 'member_id', '1', '23', '276', '2020-10-17 22:40:21', ''),
(19058, 'document', 'user_id', '1', '57', '238', '2020-10-18 18:28:45', ''),
(19059, 'stock_recognition', 'member_id', '1', '57', '238', '2020-10-18 18:28:45', ''),
(20600, 'admin', 'user_id', '1', '24', '279', '2020-10-21 11:20:17', ''),
(20601, 'admin', 'member_id', '1', '24', '279', '2020-10-21 11:20:17', ''),
(20749, 'document', 'user_id', '595', '51', '292', '2020-10-21 15:44:33', ''),
(20750, 'cash_sale', 'member_id', '268', '51', '292', '2020-10-21 15:44:33', ''),
(20751, 'customer_vendor_item', 'user_id', '4329', '51', '292', '2020-10-21 15:44:34', ''),
(20883, 'delivery_challan', 'member_id', '241', '51', '292', '2020-10-21 16:39:18', ''),
(21295, 'stock_recognition', 'member_id', '71', '51', '292', '2020-10-21 21:43:29', ''),
(21353, 'customer', 'user_id', '24', '51', '292', '2020-10-22 10:49:11', ''),
(21354, 'customer', 'member_id', '24', '51', '292', '2020-10-22 10:49:11', ''),
(21391, 'stock_out_recognition', 'member_id', '15', '51', '292', '2020-10-22 11:52:18', ''),
(22969, 'admin', 'user_id', '3', '24', '300', '2020-10-27 12:45:08', ''),
(22970, 'admin', 'member_id', '3', '24', '300', '2020-10-27 12:45:08', ''),
(24551, 'document', 'user_id', '3', '23', '295', '2020-10-28 20:36:05', ''),
(24552, 'cash_sale', 'member_id', '3', '23', '295', '2020-10-28 20:36:05', ''),
(24553, 'customer_vendor_item', 'user_id', '14', '23', '295', '2020-10-28 20:36:05', ''),
(25519, 'document', 'user_id', '4', '23', '316', '2020-10-29 22:39:19', ''),
(25520, 'cash_sale', 'member_id', '2', '23', '316', '2020-10-29 22:39:19', ''),
(25521, 'customer_vendor_item', 'user_id', '4', '23', '316', '2020-10-29 22:39:19', ''),
(25525, 'delivery_challan', 'member_id', '2', '23', '316', '2020-10-29 22:40:11', ''),
(25528, 'document', 'user_id', '276', '26', '321', '2020-10-31 11:15:43', ''),
(25529, 'undelivered_cancel', 'member_id', '3', '26', '321', '2020-10-31 11:15:43', ''),
(25581, 'item', 'user_id', '36', '26', '321', '2020-10-31 13:28:58', ''),
(25582, 'branch_item', 'user_id', '144', '26', '321', '2020-10-31 13:28:58', ''),
(25583, 'stock_increment', 'member_id', '144', '26', '321', '2020-10-31 13:28:58', ''),
(26157, 'document', 'user_id', '1', '51', '294', '2020-10-31 22:29:59', ''),
(26158, 'delivery_challan', 'member_id', '1', '51', '294', '2020-10-31 22:29:59', ''),
(26775, 'stock_recognition', 'member_id', '53', '50', '252', '2020-11-01 21:53:26', ''),
(27563, 'document', 'user_id', '14', '23', '330', '2020-11-02 21:24:03', ''),
(27564, 'cash_sale', 'member_id', '9', '23', '330', '2020-11-02 21:24:03', ''),
(27565, 'customer_vendor_item', 'user_id', '57', '23', '330', '2020-11-02 21:24:03', ''),
(27582, 'delivery_challan', 'member_id', '5', '23', '330', '2020-11-02 21:25:07', ''),
(27609, 'customer', 'user_id', '3', '23', '330', '2020-11-02 21:39:34', ''),
(27610, 'customer', 'member_id', '3', '23', '330', '2020-11-02 21:39:34', ''),
(27766, 'delivery_challan', 'member_id', '63', '26', '321', '2020-11-03 15:58:00', ''),
(28411, 'cash_sale', 'member_id', '7', '26', '321', '2020-11-04 10:23:01', ''),
(28412, 'customer_vendor_item', 'user_id', '40', '26', '321', '2020-11-04 10:23:01', ''),
(28657, 'document', 'user_id', '932', '51', '340', '2020-11-04 18:40:26', ''),
(28658, 'cash_sale', 'member_id', '430', '51', '340', '2020-11-04 18:40:26', ''),
(28659, 'customer_vendor_item', 'user_id', '4776', '51', '340', '2020-11-04 18:40:26', ''),
(28667, 'customer', 'user_id', '34', '51', '340', '2020-11-04 18:48:28', ''),
(28668, 'customer', 'member_id', '34', '51', '340', '2020-11-04 18:48:28', ''),
(28670, 'delivery_challan', 'member_id', '385', '51', '340', '2020-11-04 18:51:30', ''),
(28925, 'document', 'user_id', '1', '57', '343', '2020-11-04 21:45:16', ''),
(28926, 'stock_recognition', 'member_id', '1', '57', '343', '2020-11-04 21:45:16', ''),
(29023, 'stock_recognition', 'member_id', '106', '51', '340', '2020-11-04 22:46:42', ''),
(29377, 'stock_out_recognition', 'member_id', '11', '51', '340', '2020-11-05 14:34:46', ''),
(29450, 'document', 'user_id', '2', '51', '348', '2020-11-05 16:32:47', ''),
(29451, 'delivery_challan', 'member_id', '2', '51', '348', '2020-11-05 16:32:47', ''),
(30277, 'customer', 'user_id', '4', '26', '321', '2020-11-05 23:56:43', ''),
(30278, 'customer', 'member_id', '4', '26', '321', '2020-11-05 23:56:43', ''),
(30379, 'stock_recognition', 'member_id', '59', '26', '321', '2020-11-06 00:33:00', ''),
(30414, 'cash_bill', 'member_id', '1348', '56', '154', '2020-11-06 11:31:05', ''),
(30633, 'item', 'user_id', '234', '26', '359', '2020-11-08 15:55:35', ''),
(30634, 'branch_item', 'user_id', '932', '26', '359', '2020-11-08 15:55:35', ''),
(30635, 'document', 'user_id', '1188', '26', '359', '2020-11-08 15:55:35', ''),
(30636, 'stock_increment', 'member_id', '932', '26', '359', '2020-11-08 15:55:35', ''),
(30699, 'document', 'user_id', '14140', '58', '365', '2020-11-08 17:14:06', ''),
(30700, 'stock_recognition', 'member_id', '13168', '58', '365', '2020-11-08 17:14:06', ''),
(30769, 'document', 'user_id', '14', '23', '367', '2020-11-08 18:47:19', ''),
(30770, 'cash_sale', 'member_id', '9', '23', '367', '2020-11-08 18:47:19', ''),
(30771, 'customer_vendor_item', 'user_id', '87', '23', '367', '2020-11-08 18:47:19', ''),
(30775, 'delivery_challan', 'member_id', '5', '23', '367', '2020-11-08 18:47:33', ''),
(31439, 'document', 'user_id', '1936', '57', '373', '2020-11-09 14:12:05', ''),
(31440, 'stock_recognition', 'member_id', '1936', '57', '373', '2020-11-09 14:12:05', ''),
(32048, 'stock_out_recognition', 'member_id', '1', '26', '359', '2020-11-10 10:44:44', ''),
(32049, 'cash_sale', 'member_id', '70', '26', '359', '2020-11-10 11:07:21', ''),
(32050, 'customer_vendor_item', 'user_id', '570', '26', '359', '2020-11-10 11:07:21', ''),
(32051, 'delivery_challan', 'member_id', '161', '26', '359', '2020-11-10 11:07:31', ''),
(32122, 'stock_recognition', 'member_id', '13', '26', '359', '2020-11-10 11:14:48', ''),
(35371, 'document', 'user_id', '38', '26', '391', '2020-11-14 13:31:30', ''),
(35372, 'cash_bill', 'member_id', '32', '26', '391', '2020-11-14 13:31:30', ''),
(35373, 'customer_vendor_item', 'user_id', '32', '26', '391', '2020-11-14 13:31:30', ''),
(35601, 'stock_recognition', 'member_id', '6', '26', '391', '2020-11-14 19:00:34', ''),
(37343, 'customer', 'user_id', '4', '51', '400', '2020-11-17 10:52:46', ''),
(37344, 'customer', 'member_id', '4', '51', '400', '2020-11-17 10:52:46', ''),
(37345, 'document', 'user_id', '219', '51', '400', '2020-11-17 11:09:36', ''),
(37346, 'cash_sale', 'member_id', '100', '51', '400', '2020-11-17 11:09:36', ''),
(37347, 'customer_vendor_item', 'user_id', '1269', '51', '400', '2020-11-17 11:09:36', ''),
(37385, 'stock_recognition', 'member_id', '8', '51', '400', '2020-11-17 12:33:07', ''),
(37386, 'stock_out_recognition', 'member_id', '4', '51', '400', '2020-11-17 12:47:33', ''),
(37404, 'delivery_challan', 'member_id', '107', '51', '400', '2020-11-17 13:20:13', ''),
(37682, 'vendor', 'user_id', '2', '26', '359', '2020-11-17 18:10:40', ''),
(37683, 'vendor', 'member_id', '2', '26', '359', '2020-11-17 18:10:40', ''),
(38802, 'cash_bill', 'member_id', '3', '26', '359', '2020-11-19 11:58:09', ''),
(39260, 'document', 'user_id', '1341', '51', '420', '2020-11-19 18:14:55', ''),
(39261, 'cash_sale', 'member_id', '624', '51', '420', '2020-11-19 18:14:55', ''),
(39262, 'customer_vendor_item', 'user_id', '7446', '51', '420', '2020-11-19 18:14:55', ''),
(39522, 'document', 'user_id', '841', '57', '423', '2020-11-19 21:40:20', ''),
(39523, 'stock_recognition', 'member_id', '841', '57', '423', '2020-11-19 21:40:20', ''),
(39524, 'stock_recognition', 'member_id', '76', '51', '420', '2020-11-21 10:23:18', ''),
(39525, 'customer', 'user_id', '55', '51', '420', '2020-11-21 10:46:09', ''),
(39526, 'customer', 'member_id', '55', '51', '420', '2020-11-21 10:46:09', ''),
(39698, 'delivery_challan', 'member_id', '620', '51', '420', '2020-11-21 12:23:03', ''),
(39714, 'stock_out_recognition', 'member_id', '21', '51', '420', '2020-11-21 13:40:24', ''),
(42794, 'document', 'user_id', '2099', '57', '444', '2020-11-26 15:06:33', ''),
(42795, 'stock_recognition', 'member_id', '2099', '57', '444', '2020-11-26 15:06:33', ''),
(43467, 'undelivered_cancel', 'member_id', '2', '26', '359', '2020-11-28 13:22:46', ''),
(44637, 'document', 'user_id', '1', '57', '445', '2020-11-30 14:24:50', ''),
(44638, 'stock_recognition', 'member_id', '1', '57', '445', '2020-11-30 14:24:50', ''),
(48107, 'document', 'user_id', '65', '23', '471', '2020-12-05 17:19:58', ''),
(48108, 'cash_sale', 'member_id', '37', '23', '471', '2020-12-05 17:19:58', ''),
(48109, 'customer_vendor_item', 'user_id', '309', '23', '471', '2020-12-05 17:19:58', ''),
(49213, 'delivery_challan', 'member_id', '28', '23', '471', '2020-12-06 21:33:35', ''),
(49752, 'document', 'user_id', '1357', '57', '490', '2020-12-07 20:03:53', ''),
(49753, 'stock_recognition', 'member_id', '1357', '57', '490', '2020-12-07 20:03:53', ''),
(50920, 'document', 'user_id', '3978', '51', '496', '2020-12-10 10:38:23', ''),
(50921, 'stock_recognition', 'member_id', '273', '51', '496', '2020-12-10 10:38:23', ''),
(50922, 'stock_out_recognition', 'member_id', '70', '51', '496', '2020-12-10 10:43:35', ''),
(50929, 'customer', 'user_id', '99', '51', '496', '2020-12-10 11:20:25', ''),
(50930, 'customer', 'member_id', '99', '51', '496', '2020-12-10 11:20:25', ''),
(51010, 'delivery_challan', 'member_id', '1860', '51', '496', '2020-12-10 12:14:06', ''),
(51021, 'cash_sale', 'member_id', '1706', '51', '496', '2020-12-10 12:39:17', ''),
(51022, 'customer_vendor_item', 'user_id', '16089', '51', '496', '2020-12-10 12:39:18', ''),
(52681, 'item', 'user_id', '42', '56', '154', '2020-12-14 14:29:58', ''),
(52682, 'branch_item', 'user_id', '168', '56', '154', '2020-12-14 14:29:58', ''),
(52683, 'stock_increment', 'member_id', '168', '56', '154', '2020-12-14 14:29:58', ''),
(52989, 'document', 'user_id', '2', '57', '488', '2020-12-14 18:21:19', ''),
(52990, 'stock_recognition', 'member_id', '2', '57', '488', '2020-12-14 18:21:19', ''),
(55888, 'document', 'user_id', '2446', '57', '513', '2020-12-21 18:38:06', ''),
(55889, 'stock_recognition', 'member_id', '2441', '57', '513', '2020-12-21 18:38:06', ''),
(55971, 'document', 'user_id', '1', '57', '510', '2020-12-21 19:27:55', ''),
(55972, 'stock_recognition', 'member_id', '1', '57', '510', '2020-12-21 19:27:55', ''),
(56644, 'vendor', 'user_id', '4', '56', '154', '2020-12-23 12:43:21', ''),
(56645, 'vendor', 'member_id', '4', '56', '154', '2020-12-23 12:43:21', ''),
(64097, 'cash_sale_draft', 'member_id', '69', '51', '496', '2021-01-04 17:34:01', ''),
(64108, 'cash_sale_draft', 'member_id', '425', '50', '252', '2021-01-04 17:42:55', ''),
(64109, 'document', 'user_id', '1', '32', '503', '2021-01-04 17:48:53', ''),
(64110, 'cash_sale_draft', 'member_id', '1', '32', '503', '2021-01-04 17:48:53', ''),
(64817, 'cash_sale_draft', 'member_id', '5', '26', '359', '2021-01-05 15:45:59', ''),
(65218, 'stock_recognition_draft', 'member_id', '5', '57', '513', '2021-01-05 22:51:57', ''),
(65219, 'stock_recognition_draft', 'member_id', '1', '26', '359', '2021-01-06 10:50:20', ''),
(65871, 'customer', 'user_id', '1', '26', '359', '2021-01-06 19:10:57', ''),
(65872, 'customer', 'member_id', '1', '26', '359', '2021-01-06 19:10:57', ''),
(66023, 'document', 'user_id', '13', '57', '543', '2021-01-06 20:40:49', ''),
(66024, 'stock_recognition', 'member_id', '13', '57', '543', '2021-01-06 20:40:49', ''),
(66211, 'document', 'user_id', '7391', '57', '544', '2021-01-06 21:48:10', ''),
(66212, 'stock_recognition', 'member_id', '6516', '57', '544', '2021-01-06 21:48:10', ''),
(66690, 'stock_recognition_draft', 'member_id', '875', '57', '544', '2021-01-07 19:26:22', ''),
(67196, 'stock_recognition_draft', 'member_id', '972', '58', '365', '2021-01-09 14:29:53', ''),
(67318, 'document', 'user_id', '1', '26', '360', '2021-01-09 18:20:38', ''),
(67319, 'delivery_challan', 'member_id', '1', '26', '360', '2021-01-09 18:20:38', ''),
(67984, 'document', 'user_id', '1', '23', '518', '2021-01-10 20:49:21', ''),
(67985, 'delivery_challan', 'member_id', '1', '23', '518', '2021-01-10 20:49:21', ''),
(68074, 'document', 'user_id', '12', '58', '366', '2021-01-11 11:58:14', ''),
(68075, 'stock_recognition', 'member_id', '12', '58', '366', '2021-01-11 11:58:14', ''),
(68119, 'document', 'user_id', '2258', '26', '555', '2021-01-11 14:08:04', ''),
(68120, 'delivery_challan', 'member_id', '231', '26', '555', '2021-01-11 14:08:04', ''),
(68371, 'item', 'user_id', '227', '26', '555', '2021-01-11 17:17:31', ''),
(68372, 'branch_item', 'user_id', '908', '26', '555', '2021-01-11 17:17:31', ''),
(68373, 'stock_increment', 'member_id', '908', '26', '555', '2021-01-11 17:17:32', ''),
(72834, 'document', 'user_id', '1', '24', '466', '2021-01-18 14:40:08', ''),
(72835, 'cash_sale', 'member_id', '1', '24', '466', '2021-01-18 14:40:08', ''),
(72836, 'customer_vendor_item', 'user_id', '1', '24', '466', '2021-01-18 14:40:08', ''),
(73301, 'document', 'user_id', '23', '57', '565', '2021-01-19 10:48:33', ''),
(73302, 'stock_recognition', 'member_id', '11', '57', '565', '2021-01-19 10:48:33', ''),
(75504, 'stock_recognition_draft', 'member_id', '272', '26', '555', '2021-01-24 18:51:53', ''),
(75627, 'vendor', 'user_id', '10', '26', '555', '2021-01-25 12:18:05', ''),
(75628, 'vendor', 'member_id', '10', '26', '555', '2021-01-25 12:18:05', ''),
(76666, 'activate_branch', '001000000000100000000240000000279000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2021-01-27 12:59:56', ''),
(76667, 'cash_bill', 'member_id', '30', '26', '555', '2021-01-27 13:59:19', ''),
(76668, 'customer_vendor_item', 'user_id', '156', '26', '555', '2021-01-27 13:59:20', ''),
(76894, 'undelivered_cancel', 'member_id', '60', '26', '555', '2021-01-27 17:52:18', ''),
(77801, 'stock_recognition_draft', 'member_id', '12', '57', '565', '2021-01-30 18:04:49', ''),
(77873, 'stock_out_recognition', 'member_id', '15', '1', '78', '2021-01-30 21:40:03', ''),
(78423, 'document', 'user_id', '1', '23', '593', '2021-01-31 22:11:30', ''),
(78424, 'cash_sale_draft', 'member_id', '1', '23', '593', '2021-01-31 22:11:30', ''),
(79675, 'cash_sale_draft', 'member_id', '310', '26', '555', '2021-02-03 11:54:08', ''),
(79676, 'cash_sale', 'member_id', '119', '26', '555', '2021-02-03 12:07:12', ''),
(79741, 'document', 'user_id', '2', '1', '387', '2021-02-03 14:45:19', ''),
(79742, 'cash_sale_draft', 'member_id', '1', '1', '387', '2021-02-03 14:45:19', ''),
(79743, 'cash_sale', 'member_id', '1', '1', '387', '2021-02-03 14:47:36', ''),
(79744, 'customer_vendor_item', 'user_id', '0', '1', '387', '2021-02-03 14:47:36', ''),
(80074, 'stock_recognition', 'member_id', '326', '26', '555', '2021-02-04 12:10:48', ''),
(80434, 'document', 'user_id', '706', '51', '610', '2021-02-06 14:19:18', ''),
(80435, 'delivery_challan', 'member_id', '332', '51', '610', '2021-02-06 14:19:18', ''),
(80436, 'stock_recognition', 'member_id', '48', '51', '610', '2021-02-06 14:21:44', ''),
(80437, 'stock_out_recognition', 'member_id', '16', '51', '610', '2021-02-06 14:25:58', ''),
(80438, 'cash_sale', 'member_id', '287', '51', '610', '2021-02-06 14:40:11', ''),
(80439, 'customer_vendor_item', 'user_id', '2482', '51', '610', '2021-02-06 14:40:11', ''),
(80586, 'customer', 'user_id', '24', '51', '610', '2021-02-06 16:59:30', ''),
(80587, 'customer', 'member_id', '24', '51', '610', '2021-02-06 16:59:30', ''),
(80711, 'cash_sale_draft', 'member_id', '23', '51', '610', '2021-02-06 18:34:41', ''),
(83493, 'document', 'user_id', '2111', '57', '630', '2021-02-15 11:21:35', ''),
(83494, 'stock_recognition', 'member_id', '1726', '57', '630', '2021-02-15 11:21:35', ''),
(83559, 'stock_recognition_draft', 'member_id', '385', '57', '630', '2021-02-15 12:35:11', ''),
(84831, 'document', 'user_id', '3', '26', '578', '2021-02-20 17:47:26', ''),
(84832, 'cash_sale_draft', 'member_id', '1', '26', '578', '2021-02-20 17:47:26', ''),
(84833, 'stock_recognition_draft', 'member_id', '2', '26', '578', '2021-02-20 17:50:36', ''),
(84880, 'document', 'user_id', '121', '51', '640', '2021-02-22 10:59:30', ''),
(84881, 'delivery_challan', 'member_id', '53', '51', '640', '2021-02-22 10:59:30', ''),
(84882, 'cash_sale', 'member_id', '52', '51', '640', '2021-02-22 11:07:49', ''),
(84883, 'customer_vendor_item', 'user_id', '429', '51', '640', '2021-02-22 11:07:50', ''),
(84905, 'stock_recognition', 'member_id', '5', '51', '640', '2021-02-22 11:24:10', ''),
(84906, 'stock_out_recognition', 'member_id', '4', '51', '640', '2021-02-22 11:27:13', ''),
(85271, 'customer', 'user_id', '1', '51', '640', '2021-02-22 20:35:35', ''),
(85272, 'customer', 'member_id', '1', '51', '640', '2021-02-22 20:35:35', ''),
(85273, 'cash_sale_draft', 'member_id', '7', '51', '640', '2021-02-22 21:22:08', ''),
(85586, 'document', 'user_id', '2', '57', '639', '2021-02-24 16:18:12', ''),
(85587, 'stock_recognition', 'member_id', '2', '57', '639', '2021-02-24 16:18:12', ''),
(85777, 'document', 'user_id', '85', '51', '655', '2021-02-25 10:20:41', ''),
(85778, 'delivery_challan', 'member_id', '40', '51', '655', '2021-02-25 10:20:41', ''),
(85779, 'cash_sale', 'member_id', '34', '51', '655', '2021-02-25 10:27:14', ''),
(85780, 'customer_vendor_item', 'user_id', '231', '51', '655', '2021-02-25 10:27:14', ''),
(85791, 'stock_recognition', 'member_id', '7', '51', '655', '2021-02-25 11:33:17', ''),
(85792, 'stock_out_recognition', 'member_id', '4', '51', '655', '2021-02-25 11:46:24', ''),
(85802, 'customer', 'user_id', '4', '51', '655', '2021-02-25 11:59:07', ''),
(85803, 'customer', 'member_id', '4', '51', '655', '2021-02-25 11:59:07', ''),
(85906, 'customer', 'user_id', '1', '26', '555', '2021-02-25 15:05:35', ''),
(85907, 'customer', 'member_id', '1', '26', '555', '2021-02-25 15:05:35', ''),
(86243, 'activate_branch', '001000000000100000000250000000019000000000000000000000000000000000', '011000000000100000000010000000002000000000000000000000000000000000', '', '', '2021-02-28 10:34:49', ''),
(86368, 'document', 'user_id', '186', '51', '673', '2021-03-01 12:26:18', ''),
(86369, 'cash_sale', 'member_id', '83', '51', '673', '2021-03-01 12:26:18', ''),
(86370, 'customer_vendor_item', 'user_id', '1112', '51', '673', '2021-03-01 12:26:18', ''),
(86712, 'delivery_challan', 'member_id', '76', '51', '673', '2021-03-01 13:05:35', ''),
(86983, 'customer', 'user_id', '5', '51', '673', '2021-03-01 18:10:03', ''),
(86984, 'customer', 'member_id', '5', '51', '673', '2021-03-01 18:10:03', ''),
(87002, 'cash_sale_draft', 'member_id', '14', '51', '673', '2021-03-01 18:39:44', ''),
(87209, 'stock_recognition', 'member_id', '5', '51', '673', '2021-03-02 10:46:56', ''),
(87234, 'stock_out_recognition', 'member_id', '8', '51', '673', '2021-03-02 10:54:36', ''),
(88376, 'document', 'user_id', '3', '57', '631', '2021-03-06 10:50:03', ''),
(88377, 'stock_recognition', 'member_id', '3', '57', '631', '2021-03-06 10:50:03', ''),
(88587, 'document', 'user_id', '168', '51', '700', '2021-03-07 10:22:41', ''),
(88588, 'stock_recognition', 'member_id', '6', '51', '700', '2021-03-07 10:22:41', ''),
(88589, 'stock_out_recognition', 'member_id', '6', '51', '700', '2021-03-07 10:32:40', ''),
(88590, 'cash_sale', 'member_id', '86', '51', '700', '2021-03-07 11:56:08', ''),
(88591, 'customer_vendor_item', 'user_id', '489', '51', '700', '2021-03-07 11:56:09', ''),
(88613, 'delivery_challan', 'member_id', '63', '51', '700', '2021-03-07 12:13:10', ''),
(88615, 'admin', 'user_id', '5', '27', '681', '2021-03-07 13:28:37', ''),
(88616, 'admin', 'member_id', '5', '27', '681', '2021-03-07 13:28:37', ''),
(88617, 'activate_branch', '001000000000100000000270000000681000000000000000000000000000000000', '011000000000100000000240000000015000000000000000000000000000000000', '', '', '2021-03-07 13:30:18', ''),
(88618, 'document', 'user_id', '1', '65', '702', '2021-03-07 13:31:11', ''),
(88619, 'cash_sale', 'member_id', '1', '65', '702', '2021-03-07 13:31:11', ''),
(88620, 'customer_vendor_item', 'user_id', '1', '65', '702', '2021-03-07 13:31:12', ''),
(88622, 'activate_branch', '001000000000200000000270000000681000000000000000000000000000000000', '011000000000100000000240000000015000000000000000000000000000000000', '', '', '2021-03-07 13:46:36', ''),
(88623, 'activate_branch', '001000000000300000000270000000681000000000000000000000000000000000', '011000000000100000000240000000017000000000000000000000000000000000', '', '', '2021-03-07 13:50:53', ''),
(88660, 'activate_branch', '001000000000500000000270000000681000000000000000000000000000000000', '011000000000100000000240000000017000000000000000000000000000000000', '', '', '2021-03-07 14:21:35', ''),
(88983, 'cash_sale_draft', 'member_id', '7', '51', '700', '2021-03-07 19:17:44', ''),
(89247, 'customer', 'user_id', '2', '51', '700', '2021-03-08 18:25:13', ''),
(89248, 'customer', 'member_id', '2', '51', '700', '2021-03-08 18:25:13', ''),
(89539, 'document', 'user_id', '178', '51', '726', '2021-03-10 10:57:03', ''),
(89540, 'cash_sale', 'member_id', '67', '51', '726', '2021-03-10 10:57:03', ''),
(89541, 'customer_vendor_item', 'user_id', '432', '51', '726', '2021-03-10 10:57:04', ''),
(89588, 'delivery_challan', 'member_id', '81', '51', '726', '2021-03-10 12:33:43', ''),
(89615, 'stock_recognition', 'member_id', '8', '51', '726', '2021-03-10 12:43:02', ''),
(89616, 'stock_out_recognition', 'member_id', '6', '51', '726', '2021-03-10 12:58:23', ''),
(89737, 'cash_sale_draft', 'member_id', '16', '51', '726', '2021-03-10 17:14:23', ''),
(89881, 'document', 'user_id', '5957', '57', '732', '2021-03-11 11:02:07', ''),
(89882, 'stock_recognition', 'member_id', '5309', '57', '732', '2021-03-11 11:02:07', ''),
(89885, 'document', 'user_id', '7', '57', '733', '2021-03-11 12:56:43', ''),
(89886, 'stock_recognition', 'member_id', '7', '57', '733', '2021-03-11 12:56:43', ''),
(90006, 'stock_recognition_draft', 'member_id', '548', '57', '732', '2021-03-11 17:50:04', ''),
(90108, 'customer', 'user_id', '4', '51', '726', '2021-03-13 13:51:59', ''),
(90109, 'customer', 'member_id', '4', '51', '726', '2021-03-13 13:51:59', ''),
(90120, 'document', 'user_id', '1', '51', '742', '2021-03-14 11:39:06', ''),
(90121, 'cash_sale', 'member_id', '1', '51', '742', '2021-03-14 11:39:06', ''),
(90122, 'customer_vendor_item', 'user_id', '22', '51', '742', '2021-03-14 11:39:07', ''),
(90356, 'stock_recognition', 'member_id', '14', '1', '78', '2021-03-14 16:43:35', ''),
(90521, 'document', 'user_id', '281', '51', '747', '2021-03-15 10:31:03', ''),
(90522, 'stock_out_recognition', 'member_id', '10', '51', '747', '2021-03-15 10:31:03', ''),
(90523, 'stock_recognition', 'member_id', '55', '51', '747', '2021-03-15 10:49:09', ''),
(90567, 'cash_sale', 'member_id', '105', '51', '747', '2021-03-15 11:55:21', ''),
(90568, 'customer_vendor_item', 'user_id', '625', '51', '747', '2021-03-15 11:55:21', ''),
(90577, 'delivery_challan', 'member_id', '98', '51', '747', '2021-03-15 12:21:49', ''),
(90649, 'customer', 'user_id', '9', '51', '747', '2021-03-15 16:39:45', ''),
(90650, 'customer', 'member_id', '9', '51', '747', '2021-03-15 16:39:45', ''),
(90726, 'cash_sale_draft', 'member_id', '13', '51', '747', '2021-03-15 19:27:19', ''),
(91653, 'document', 'user_id', '221', '51', '760', '2021-03-21 09:59:41', ''),
(91654, 'delivery_challan', 'member_id', '104', '51', '760', '2021-03-21 09:59:41', ''),
(91655, 'document', 'user_id', '1', '65', '712', '2021-03-21 12:03:39', ''),
(91656, 'stock_recognition', 'member_id', '1', '65', '712', '2021-03-21 12:03:39', ''),
(91657, 'stock_recognition', 'member_id', '6', '51', '760', '2021-03-21 12:32:04', ''),
(91754, 'cash_sale', 'member_id', '96', '51', '760', '2021-03-21 18:23:17', ''),
(91755, 'customer_vendor_item', 'user_id', '773', '51', '760', '2021-03-21 18:23:17', ''),
(91757, 'cash_sale_draft', 'member_id', '12', '51', '760', '2021-03-21 18:31:54', ''),
(91870, 'stock_out_recognition', 'member_id', '3', '51', '760', '2021-03-22 10:48:32', ''),
(91936, 'document', 'user_id', '3', '65', '772', '2021-03-22 14:00:02', ''),
(91937, 'stock_recognition_draft', 'member_id', '1', '65', '772', '2021-03-22 14:00:02', ''),
(92218, 'stock_recognition', 'member_id', '2', '65', '772', '2021-03-22 18:26:20', ''),
(92335, 'document', 'user_id', '36', '65', '770', '2021-03-22 20:45:47', ''),
(92336, 'stock_recognition', 'member_id', '23', '65', '770', '2021-03-22 20:45:47', ''),
(92337, 'delivery_challan', 'member_id', '6', '65', '770', '2021-03-22 20:47:37', ''),
(92353, 'stock_recognition_draft', 'member_id', '3', '65', '770', '2021-03-22 21:19:29', ''),
(92354, 'document', 'user_id', '18', '66', '769', '2021-03-22 21:22:34', ''),
(92355, 'stock_recognition', 'member_id', '15', '66', '769', '2021-03-22 21:22:34', ''),
(92356, 'cash_sale', 'member_id', '4', '65', '770', '2021-03-22 21:44:02', ''),
(92357, 'customer_vendor_item', 'user_id', '26', '65', '770', '2021-03-22 21:44:02', ''),
(92427, 'cash_sale_draft', 'member_id', '1', '66', '769', '2021-03-23 12:09:23', ''),
(92428, 'cash_sale', 'member_id', '1', '66', '769', '2021-03-23 12:10:20', ''),
(92429, 'customer_vendor_item', 'user_id', '20', '66', '769', '2021-03-23 12:10:20', ''),
(92724, 'document', 'user_id', '21', '67', '715', '2021-03-23 17:55:23', ''),
(92725, 'stock_recognition_draft', 'member_id', '1', '67', '715', '2021-03-23 17:55:23', ''),
(92726, 'customer', 'user_id', '2', '51', '760', '2021-03-23 18:04:03', ''),
(92727, 'customer', 'member_id', '2', '51', '760', '2021-03-23 18:04:03', ''),
(92814, 'stock_recognition_draft', 'member_id', '1', '66', '769', '2021-03-24 11:32:47', ''),
(92864, 'cash_sale_draft', 'member_id', '1', '67', '715', '2021-03-24 14:16:52', ''),
(92872, 'document', 'user_id', '7', '69', '709', '2021-03-24 15:44:41', ''),
(92873, 'stock_recognition_draft', 'member_id', '1', '69', '709', '2021-03-24 15:44:41', ''),
(93276, 'document', 'user_id', '23', '65', '805', '2021-03-24 20:49:51', ''),
(93277, 'stock_recognition', 'member_id', '15', '65', '805', '2021-03-24 20:49:51', ''),
(93278, 'document', 'user_id', '198', '51', '807', '2021-03-25 11:08:40', ''),
(93279, 'stock_recognition', 'member_id', '8', '51', '807', '2021-03-25 11:08:40', ''),
(93293, 'stock_out_recognition', 'member_id', '8', '51', '807', '2021-03-25 11:37:14', ''),
(93294, 'cash_sale', 'member_id', '86', '51', '807', '2021-03-25 11:45:02', ''),
(93295, 'customer_vendor_item', 'user_id', '561', '51', '807', '2021-03-25 11:45:03', ''),
(93397, 'delivery_challan', 'member_id', '89', '51', '807', '2021-03-25 12:04:00', ''),
(93468, 'document', 'user_id', '1', '65', '812', '2021-03-25 16:09:39', ''),
(93469, 'stock_recognition', 'member_id', '1', '65', '812', '2021-03-25 16:09:39', ''),
(93479, 'cash_sale_draft', 'member_id', '7', '51', '807', '2021-03-25 16:19:38', ''),
(93549, 'cash_sale', 'member_id', '10', '67', '715', '2021-03-25 17:24:43', ''),
(93550, 'customer_vendor_item', 'user_id', '32', '67', '715', '2021-03-25 17:24:44', ''),
(93590, 'stock_recognition_draft', 'member_id', '2', '65', '805', '2021-03-27 11:26:53', ''),
(93591, 'cash_sale_draft', 'member_id', '2', '69', '709', '2021-03-27 11:43:56', ''),
(93592, 'cash_sale', 'member_id', '2', '65', '805', '2021-03-27 12:12:25', ''),
(93593, 'customer_vendor_item', 'user_id', '29', '65', '805', '2021-03-27 12:12:25', ''),
(93625, 'document', 'user_id', '1', '66', '815', '2021-03-27 12:19:55', ''),
(93626, 'cash_sale', 'member_id', '1', '66', '815', '2021-03-27 12:19:55', ''),
(93627, 'customer_vendor_item', 'user_id', '1', '66', '815', '2021-03-27 12:19:56', ''),
(93729, 'customer', 'user_id', '5', '51', '807', '2021-03-27 16:08:10', ''),
(93730, 'customer', 'member_id', '5', '51', '807', '2021-03-27 16:08:10', ''),
(93839, 'cash_sale', 'member_id', '4', '69', '709', '2021-03-27 17:56:27', ''),
(93840, 'customer_vendor_item', 'user_id', '27', '69', '709', '2021-03-27 17:56:28', ''),
(94012, 'document', 'user_id', '8', '26', '572', '2021-03-28 17:30:31', ''),
(94013, 'stock_recognition_draft', 'member_id', '1', '26', '572', '2021-03-28 17:30:31', ''),
(94014, 'stock_recognition', 'member_id', '1', '26', '572', '2021-03-28 17:31:34', ''),
(94080, 'item', 'user_id', '1', '26', '572', '2021-03-28 18:43:38', ''),
(94081, 'branch_item', 'user_id', '4', '26', '572', '2021-03-28 18:43:38', ''),
(94082, 'stock_increment', 'member_id', '4', '26', '572', '2021-03-28 18:43:39', ''),
(94109, 'cash_sale_draft', 'member_id', '2', '26', '572', '2021-03-28 19:03:16', ''),
(94365, 'document', 'user_id', '3044', '51', '827', '2021-03-31 11:36:50', ''),
(94366, 'stock_recognition', 'member_id', '156', '51', '827', '2021-03-31 11:36:50', ''),
(94367, 'stock_out_recognition', 'member_id', '87', '51', '827', '2021-03-31 11:46:08', ''),
(94368, 'delivery_challan', 'member_id', '1368', '51', '827', '2021-03-31 11:53:08', ''),
(94369, 'cash_sale', 'member_id', '1251', '51', '827', '2021-03-31 12:06:33', ''),
(94370, 'customer_vendor_item', 'user_id', '12025', '51', '827', '2021-03-31 12:06:33', ''),
(94376, 'cash_sale_draft', 'member_id', '181', '51', '827', '2021-03-31 14:49:12', ''),
(94446, 'stock_recognition', 'member_id', '4', '67', '715', '2021-03-31 17:57:59', ''),
(94447, 'customer', 'user_id', '38', '51', '827', '2021-03-31 18:08:21', ''),
(94448, 'customer', 'member_id', '38', '51', '827', '2021-03-31 18:08:21', ''),
(99222, 'stock_recognition_draft', 'member_id', '1', '51', '827', '2021-04-21 20:11:19', ''),
(104611, 'cash_sale_draft', 'member_id', '7', '57', '732', '2021-05-23 12:16:21', ''),
(104620, 'cash_sale', 'member_id', '47', '57', '732', '2021-05-23 13:34:16', ''),
(104621, 'customer_vendor_item', 'user_id', '314', '57', '732', '2021-05-23 13:34:17', ''),
(104738, 'delivery_challan', 'member_id', '5', '67', '715', '2021-05-23 18:07:36', ''),
(104744, 'delivery_challan', 'member_id', '46', '57', '732', '2021-05-23 18:16:49', ''),
(106484, 'document', 'user_id', '8', '23', '887', '2021-05-29 19:04:18', ''),
(106485, 'delivery_challan', 'member_id', '7', '23', '887', '2021-05-29 19:04:18', ''),
(107230, 'document', 'user_id', '2557', '57', '901', '2021-05-31 18:05:05', ''),
(107231, 'stock_recognition', 'member_id', '2291', '57', '901', '2021-05-31 18:05:05', ''),
(107421, 'sale_recognition', 'member_id', '1', '65', '805', '2021-05-31 21:46:46', ''),
(107422, 'delivery_challan', 'member_id', '1', '65', '805', '2021-05-31 21:47:18', ''),
(107423, 'transfer_bill', 'member_id', '1', '65', '805', '2021-05-31 21:49:46', NULL),
(107424, 'transferred_bill', 'member_id', '1', '65', '805', '2021-05-31 21:49:46', NULL),
(107425, 'branch_item', 'user_id', '0', '65', '805', '2021-05-31 21:49:46', ''),
(107590, 'stock_recognition_draft', 'member_id', '99', '57', '901', '2021-06-01 16:49:12', ''),
(107902, 'document', 'user_id', '3', '57', '902', '2021-06-02 11:28:11', ''),
(107903, 'stock_recognition', 'member_id', '1', '57', '902', '2021-06-02 11:28:11', ''),
(108164, 'transfer_bill', 'member_id', '1', '26', '555', '2021-06-02 17:08:11', NULL),
(108165, 'transferred_bill', 'member_id', '1', '26', '555', '2021-06-02 17:08:11', NULL),
(108239, 'cash_sale', 'member_id', '76', '57', '901', '2021-06-02 18:00:25', ''),
(108240, 'customer_vendor_item', 'user_id', '444', '57', '901', '2021-06-02 18:00:25', ''),
(108241, 'delivery_challan', 'member_id', '75', '57', '901', '2021-06-02 18:01:12', ''),
(108397, 'cash_sale_draft', 'member_id', '16', '57', '901', '2021-06-02 19:17:34', ''),
(109699, 'cash_sale_draft', 'member_id', '2', '57', '902', '2021-06-05 20:17:16', ''),
(110128, 'document', 'user_id', '96', '56', '911', '2021-06-07 11:02:08', ''),
(110129, 'cash_bill', 'member_id', '92', '56', '911', '2021-06-07 11:02:08', ''),
(110130, 'customer_vendor_item', 'user_id', '57', '56', '911', '2021-06-07 11:02:08', ''),
(110420, 'stock_recognition', 'member_id', '1', '23', '887', '2021-06-07 18:20:53', ''),
(114833, 'branch_item', 'user_id', '4', '56', '911', '2021-06-16 14:17:03', ''),
(114834, 'stock_increment', 'member_id', '4', '56', '911', '2021-06-16 14:17:03', ''),
(115560, 'document', 'user_id', '84', '1', '921', '2021-06-22 09:40:11', ''),
(115561, 'cash_sale_draft', 'member_id', '12', '1', '921', '2021-06-22 09:40:11', ''),
(115562, 'cash_sale', 'member_id', '58', '1', '921', '2021-06-22 09:45:23', ''),
(115563, 'customer_vendor_item', 'user_id', '216', '1', '921', '2021-06-22 09:45:24', ''),
(115620, 'delivery_challan', 'member_id', '10', '1', '921', '2021-06-22 13:09:59', ''),
(115780, 'sale_recognition', 'member_id', '1', '1', '921', '2021-06-23 10:14:57', ''),
(115782, 'stock_recognition', 'member_id', '1', '1', '921', '2021-06-24 10:45:15', ''),
(115783, 'transfer_bill', 'member_id', '1', '1', '921', '2021-06-24 10:45:45', NULL),
(115784, 'transferred_bill', 'member_id', '1', '1', '921', '2021-06-24 10:45:45', NULL),
(115785, 'branch_item', 'user_id', '0', '1', '921', '2021-06-24 10:45:45', '');

-- --------------------------------------------------------

--
-- Table structure for table `manufactures`
--

CREATE TABLE `manufactures` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `issue_date` date NOT NULL,
  `note` text NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `creator_id` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `manufacture_items`
--

CREATE TABLE `manufacture_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL COMMENT 'raw_material/finished_goods',
  `item_id` varchar(250) DEFAULT NULL,
  `rate` double NOT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `line_total` double NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `purchase_price_data` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `mapping`
--

CREATE TABLE `mapping` (
  `id` int(11) NOT NULL,
  `document_source` int(11) DEFAULT NULL,
  `account_source` int(11) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `accounts_map` varchar(250) DEFAULT NULL,
  `dependency` varchar(250) DEFAULT NULL,
  `transaction_method` varchar(250) DEFAULT NULL COMMENT 'like accural_paid_unpaid,cash_only,cash_equvalient'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `mapping`
--

INSERT INTO `mapping` (`id`, `document_source`, `account_source`, `active`, `accounts_map`, `dependency`, `transaction_method`) VALUES
(3, 24, 504, 1, '5', NULL, 'accural_paid_unpaid,cash_equivalent'),
(5, 23, 524, 1, '5', NULL, 'accural_paid_unpaid,cash_equivalent'),
(9, 379, 489, 1, '5', NULL, 'accural_paid_unpaid'),
(10, 378, 499, 1, '5', NULL, 'accural_paid_unpaid'),
(12, 559, 564, 1, '5', NULL, 'accural_paid_unpaid'),
(13, 559, 500, 1, '5', NULL, 'accural_paid_unpaid'),
(14, 562, 565, 1, '5', NULL, 'accural_paid_unpaid'),
(15, 563, 500, 1, '5', NULL, 'accural_paid_unpaid'),
(17, 403, 500, 1, '5', NULL, 'cash_equivalent,accural_paid_unpaid'),
(18, 406, 504, 1, '5', NULL, 'accural_paid_unpaid,cash_equivalent'),
(19, 407, 500, 1, '5', NULL, 'accural_paid_unpaid,cash_equivalent'),
(21, 41, 516, 1, '5', NULL, 'accural_paid_unpaid'),
(22, 42, 510, 1, '5', NULL, 'accural_paid_unpaid'),
(23, 420, 569, 1, '5', NULL, 'accural_paid_unpaid'),
(24, 96, 570, 1, '5', NULL, 'accural_paid_unpaid'),
(25, 97, 584, 1, '5', NULL, 'accural_paid_unpaid'),
(26, 100, 570, 1, '5', NULL, 'accural_paid_unpaid'),
(27, 99, 584, 1, '5', NULL, 'accural_paid_unpaid'),
(28, 575, 570, 1, '5', NULL, 'accural_paid_unpaid'),
(29, 574, 584, 1, '5', NULL, 'accural_paid_unpaid'),
(30, 592, 570, 1, '5', NULL, 'cash_equivalent'),
(31, 593, 584, 1, '5', NULL, 'cash_equivalent'),
(32, 596, 570, 1, '5', NULL, 'cash_equivalent'),
(33, 595, 584, 1, '5', NULL, 'cash_equivalent'),
(34, 582, 570, 1, '5', NULL, 'cash_equivalent'),
(35, 581, 584, 1, '5', NULL, 'cash_equivalent'),
(37, 20, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(38, 618, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(39, 622, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(40, 27, 506, 1, '5', NULL, 'accural_paid_unpaid'),
(41, 26, 516, 1, '5', NULL, 'accural_paid_unpaid'),
(42, 63, 506, 1, '5', NULL, 'accural_paid_unpaid'),
(43, 64, 500, 1, '5', NULL, 'accural_paid_unpaid'),
(44, 45, 502, 1, '5', NULL, 'accural_paid_unpaid'),
(45, 46, 623, 1, '5', NULL, 'accural_paid_unpaid'),
(47, 67, 502, 1, '5', NULL, 'accural_paid_unpaid'),
(48, 66, 504, 1, '5', NULL, 'accural_paid_unpaid'),
(49, 102, 493, 1, '5', NULL, 'accural_paid_unpaid'),
(50, 114, 623, 1, '5', NULL, 'accural_paid_unpaid'),
(53, 117, 516, 1, '5', NULL, 'accural_paid_unpaid'),
(54, 653, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(55, 650, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(58, 156, 504, 1, '5', NULL, 'accural_paid_unpaid'),
(59, 660, 504, 1, '5', NULL, 'accural_paid_unpaid'),
(60, 135, 504, 1, '5', NULL, 'accural_paid_unpaid'),
(61, 656, 504, 1, '5', NULL, 'accural_paid_unpaid'),
(62, 138, 491, 1, '5', NULL, 'accural_paid_unpaid'),
(63, 138, 500, 1, '5', NULL, 'accural_paid_unpaid'),
(67, 671, 512, 1, '5', NULL, 'accural_paid_unpaid'),
(68, 674, 516, 1, '5', NULL, 'accural_paid_unpaid'),
(70, 678, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(71, 684, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(72, 681, 499, 1, '5', NULL, 'accural_paid_unpaid'),
(73, 231, 690, 1, '5', NULL, 'accural_paid_unpaid'),
(74, 232, 506, 1, '5', NULL, 'accural_paid_unpaid'),
(75, 234, 506, 1, '5', NULL, 'accural_paid_unpaid'),
(76, 409, 695, 1, '5', NULL, 'accural_paid_unpaid'),
(79, 212, 518, 1, '5', NULL, 'accural_paid_unpaid'),
(80, 729, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(82, 958, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(84, 965, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(85, 737, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(87, 973, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(88, 665, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(89, 669, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(90, 1403, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(91, 1405, 614, 1, '5', NULL, 'accural_paid_unpaid'),
(92, 971, 614, 1, '5', NULL, 'accural_paid_unpaid');

-- --------------------------------------------------------

--
-- Table structure for table `map_sources`
--

CREATE TABLE `map_sources` (
  `id` int(11) NOT NULL,
  `name` varchar(250) DEFAULT NULL,
  `parent_id` varchar(250) DEFAULT NULL,
  `comment` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `source_icon` text,
  `source_type` varchar(250) DEFAULT NULL,
  `negative` varchar(250) DEFAULT NULL,
  `transaction_type` varchar(250) DEFAULT NULL,
  `fixed` int(11) NOT NULL,
  `advance_type` varchar(250) DEFAULT NULL,
  `category_id` varchar(250) DEFAULT NULL COMMENT 'accounts_category_id',
  `dependency` varchar(250) DEFAULT NULL COMMENT 'when delete account source with advance_type then delete document source by this dependecy',
  `additional_name` varchar(250) DEFAULT NULL,
  `map_source_id` varchar(250) DEFAULT NULL COMMENT 'its a long id for offline new sales taxes'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `map_sources`
--

INSERT INTO `map_sources` (`id`, `name`, `parent_id`, `comment`, `active`, `time`, `source_icon`, `source_type`, `negative`, `transaction_type`, `fixed`, `advance_type`, `category_id`, `dependency`, `additional_name`, `map_source_id`) VALUES
(1, 'Assets', '0', '12', 1, '2019-06-08 19:05:23', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(2, 'Bank and cash', '1', '8', 1, '2019-06-08 19:06:42', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(3, 'Invoice', '0', '9', 1, '2019-06-08 19:06:55', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(4, 'Discont', '3', '7', 2, '2019-06-08 19:07:06', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(5, 'Discont (1)', '4', '7', 1, '2019-06-08 19:07:06', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(6, 'Discont (2)', '4', '7', 1, '2019-06-08 19:07:06', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(7, 'Labor cost', '3', '9', 2, '2019-06-10 17:16:18', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(8, 'Labor cost (positive)', '7', '9', 1, '2019-06-10 17:16:18', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(9, 'Labor cost (negative)', '7', '9', 1, '2019-06-10 17:16:18', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(10, 'Cash', '1', '7', 2, '2019-06-10 17:28:34', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(11, 'Branch item', '0', '7', 1, '2019-06-11 23:22:54', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(12, 'Stock add', '11', '7', 2, '2019-06-11 23:23:21', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(13, 'Stock add (positive)', '12', '7', 1, '2019-06-11 23:23:21', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(14, 'Stock add (negative)', '12', '7', 1, '2019-06-11 23:23:21', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(15, 'Stock', '11', '7', 2, '2019-06-11 23:41:58', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(16, 'Stock (positive)', '15', '7', 1, '2019-06-11 23:41:58', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(17, 'Stock (negative)', '15', '7', 1, '2019-06-11 23:41:58', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(18, 'Stock increment', '11', '7', 1, '2019-06-11 23:56:53', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(19, 'Stock increment (positive)', '18', '7', 1, '2019-06-11 23:56:53', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(20, 'Stock increment (negative)', '18', '7', 1, '2019-06-11 23:56:53', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(21, 'Bank cash', '0', '7', 1, '2019-06-11 23:58:33', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(22, 'Amount', '21', '7', 1, '2019-06-11 23:58:49', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(23, 'Amount (positive)', '22', '7', 1, '2019-06-11 23:58:49', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(24, 'Amount (negative)', '22', '7', 1, '2019-06-11 23:58:49', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(25, 'CS net payable amount', '3', '8', 1, '2019-06-13 22:39:37', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(26, 'CS net payable amount (positive)', '25', '8', 1, '2019-06-13 22:39:37', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(27, 'CS net payable amount (negative)', '25', '8', 1, '2019-06-13 22:39:37', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(28, 'CS labor cost', '3', '8', 1, '2019-06-13 22:39:53', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(29, 'CS labor cost (positive)', '28', '8', 1, '2019-06-13 22:39:53', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(30, 'CS labor cost (negative)', '28', '8', 1, '2019-06-13 22:39:53', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(31, 'CS transport cost', '3', '8', 1, '2019-06-13 22:40:07', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(32, 'CS transport cost (positive)', '31', '8', 1, '2019-06-13 22:40:07', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(33, 'CS transport cost (negative)', '31', '8', 1, '2019-06-13 22:40:07', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(34, 'CS commission', '3', '7', 1, '2019-06-13 22:40:20', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(35, 'CS commission (positive)', '34', '7', 1, '2019-06-13 22:40:20', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(36, 'CS commission (negative)', '34', '7', 1, '2019-06-13 22:40:20', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(37, 'CS discount', '3', '8', 1, '2019-06-13 22:40:37', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(38, 'CS discount (positive)', '37', '8', 1, '2019-06-13 22:40:37', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(39, 'CS discount (negative)', '37', '8', 1, '2019-06-13 22:40:37', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(40, 'CS item', '3', '8', 1, '2019-06-13 22:40:49', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(41, 'CS item (positive)', '40', '8', 1, '2019-06-13 22:40:49', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(42, 'CS item (negative)', '40', '8', 1, '2019-06-13 22:40:49', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(43, 'Bill', '0', '11', 1, '2019-06-13 22:41:30', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(44, 'CB net payable amount', '43', '11', 1, '2019-06-13 22:41:53', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(45, 'CB net payable amount (positive)', '44', '11', 1, '2019-06-13 22:41:53', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(46, 'CB net payable amount (negative)', '44', '11', 1, '2019-06-13 22:41:53', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(47, 'CB labor cost', '43', '11', 1, '2019-06-13 22:42:13', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(48, 'CB labor cost (positive)', '47', '11', 1, '2019-06-13 22:42:13', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(49, 'CB labor cost (negative)', '47', '11', 1, '2019-06-13 22:42:13', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(50, 'CB transport cost', '43', '11', 1, '2019-06-13 22:42:24', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(51, 'CB transport cost (positive)', '50', '11', 1, '2019-06-13 22:42:24', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(52, 'CB transport cost (negative)', '50', '11', 1, '2019-06-13 22:42:24', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(53, 'CB commission', '43', '11', 1, '2019-06-13 22:42:35', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(54, 'CB commission (positive)', '53', '11', 1, '2019-06-13 22:42:35', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(55, 'CB commission (negative)', '53', '11', 1, '2019-06-13 22:42:35', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(56, 'CB discount', '43', '11', 1, '2019-06-13 22:42:45', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(57, 'CB discount (positive)', '56', '11', 1, '2019-06-13 22:42:45', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(58, 'CB discount (negative)', '56', '11', 1, '2019-06-13 22:42:45', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(59, 'CB item', '43', '11', 1, '2019-06-13 22:42:55', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(60, 'CB item (positive)', '59', '11', 1, '2019-06-13 22:42:55', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(61, 'CB item (negative)', '59', '11', 1, '2019-06-13 22:42:55', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(62, 'Collection', '3', '8', 1, '2019-06-14 17:15:07', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(63, 'Collection (positive)', '62', '8', 1, '2019-06-14 17:15:07', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(64, 'Collection (negative)', '62', '8', 1, '2019-06-14 17:15:07', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(65, 'Payment', '43', '11', 1, '2019-06-14 17:15:49', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(66, 'Payment (positive)', '65', '11', 1, '2019-06-14 17:15:49', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(67, 'Payment (negative)', '65', '11', 1, '2019-06-14 17:15:49', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(68, 'Return net payable amount', '3', '8', 1, '2019-06-15 03:18:53', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(69, 'Return net payable amount (positive)', '68', '8', 1, '2019-06-15 03:18:53', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(70, 'Return net payable amount (negative)', '68', '8', 1, '2019-06-15 03:18:53', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(71, 'Return item', '3', '8', 1, '2019-06-15 03:19:08', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(72, 'Return item (positive)', '71', '8', 1, '2019-06-15 03:19:08', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(73, 'Return item (negative)', '71', '8', 1, '2019-06-15 03:19:08', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(74, 'Return fine', '3', '8', 1, '2019-06-15 03:19:21', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(75, 'Return fine (positive)', '74', '8', 1, '2019-06-15 03:19:21', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(76, 'Return fine (negative)', '74', '8', 1, '2019-06-15 03:19:21', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(77, 'Return net payable amount', '43', '8', 2, '2019-06-15 03:19:58', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(78, 'Return net payable amount (positive)', '77', '8', 1, '2019-06-15 03:19:58', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(79, 'Return net payable amount (negative)', '77', '8', 1, '2019-06-15 03:19:58', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(80, 'Return net payable amount', '43', '11', 1, '2019-06-15 03:20:21', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(81, 'Return net payable amount (positive)', '80', '11', 1, '2019-06-15 03:20:21', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(82, 'Return net payable amount (negative)', '80', '11', 1, '2019-06-15 03:20:21', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(83, 'Return item', '43', '11', 1, '2019-06-15 03:20:35', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(84, 'Return item (positive)', '83', '11', 1, '2019-06-15 03:20:35', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(85, 'Return item (negative)', '83', '11', 1, '2019-06-15 03:20:35', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(86, 'Return fine', '43', '11', 1, '2019-06-15 03:20:49', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(87, 'Return fine (positive)', '86', '11', 1, '2019-06-15 03:20:49', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(88, 'Return fine (negative)', '86', '11', 1, '2019-06-15 03:20:49', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(89, 'Return payment', '3', '8', 1, '2019-06-15 16:02:46', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(90, 'Return payment (positive)', '89', '8', 1, '2019-06-15 16:02:46', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(91, 'Return payment (negative)', '89', '8', 1, '2019-06-15 16:02:46', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(92, 'Return collection', '43', '11', 1, '2019-06-15 16:03:11', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(93, 'Return collection (positive)', '92', '11', 1, '2019-06-15 16:03:11', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(94, 'Return collection (negative)', '92', '11', 1, '2019-06-15 16:03:11', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(95, 'CS vat', '3', '5', 1, '2019-06-21 12:59:31', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(96, 'CS vat (positive)', '95', '5', 1, '2019-06-21 12:59:31', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, 'sale_tax', NULL),
(97, 'CS vat (negative)', '95', '5', 1, '2019-06-21 12:59:31', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(98, 'CB vat', '43', '6', 1, '2019-06-21 12:59:57', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(99, 'CB vat (positive)', '98', '6', 1, '2019-06-21 12:59:57', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(100, 'CB vat (negative)', '98', '6', 1, '2019-06-21 12:59:57', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, 'purchase_tax', NULL),
(101, 'DN net payable amount', '43', '6', 1, '2019-06-26 22:10:08', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(102, 'DN net payable amount (positive)', '101', '6', 1, '2019-06-26 22:10:08', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(103, 'DN net payable amount (negative)', '101', '6', 1, '2019-06-26 22:10:08', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(104, 'DN round amount', '43', '6', 1, '2019-06-26 22:10:21', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(105, 'DN round amount (positive)', '104', '6', 1, '2019-06-26 22:10:21', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(106, 'DN round amount (negative)', '104', '6', 1, '2019-06-26 22:10:21', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(107, 'DN purchase rate net payable amount', '43', '6', 1, '2019-06-26 22:10:41', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(108, 'DN purchase rate net payable amount (positive)', '107', '6', 1, '2019-06-26 22:10:41', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(109, 'DN purchase rate net payable amount (negative)', '107', '6', 1, '2019-06-26 22:10:41', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(110, 'DN purchase rate round amount', '43', '6', 1, '2019-06-26 22:10:53', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(111, 'DN purchase rate round amount (positive)', '110', '6', 1, '2019-06-26 22:10:53', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(112, 'DN purchase rate round amount (negative)', '110', '6', 1, '2019-06-26 22:10:53', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(113, 'DN item', '43', '6', 1, '2019-06-26 22:11:04', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(114, 'DN item (positive)', '113', '6', 1, '2019-06-26 22:11:04', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(115, 'DN item (negative)', '113', '6', 1, '2019-06-26 22:11:04', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(116, 'DT net payable amount', '43', '6', 1, '2019-06-26 22:11:16', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(117, 'DT net payable amount (positive)', '116', '6', 1, '2019-06-26 22:11:16', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(118, 'DT net payable amount (negative)', '116', '6', 1, '2019-06-26 22:11:16', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(119, 'DT round amount', '43', '6', 1, '2019-06-26 22:11:27', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(120, 'DT round amount (positive)', '119', '6', 1, '2019-06-26 22:11:27', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(121, 'DT round amount (negative)', '119', '6', 1, '2019-06-26 22:11:27', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(122, 'DT purchase rate net payable amount', '43', '6', 1, '2019-06-26 22:11:39', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(123, 'DT purchase rate net payable amount (positive)', '122', '6', 1, '2019-06-26 22:11:39', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(124, 'DT purchase rate net payable amount (negative)', '122', '6', 1, '2019-06-26 22:11:39', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(125, 'DT purchase rate round amount', '43', '6', 1, '2019-06-26 22:12:38', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(126, 'DT purchase rate round amount (positive)', '125', '6', 1, '2019-06-26 22:12:38', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(127, 'DT purchase rate round amount (negative)', '125', '6', 1, '2019-06-26 22:12:38', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(128, 'DT item', '43', '6', 1, '2019-06-26 22:12:49', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(129, 'DT item (positive)', '128', '6', 1, '2019-06-26 22:12:49', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(130, 'DT item (negative)', '128', '6', 1, '2019-06-26 22:12:49', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(131, 'Distributed bill memo', '43', '6', 2, '2019-06-27 22:17:14', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(132, 'Distributed bill memo (positive)', '131', '6', 1, '2019-06-27 22:17:14', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(133, 'Distributed bill memo (negative)', '131', '6', 1, '2019-06-27 22:17:14', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(134, 'Distributed bill payment', '43', '6', 1, '2019-06-27 22:20:23', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(135, 'Distributed bill payment (positive)', '134', '6', 1, '2019-06-27 22:20:23', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(136, 'Distributed bill payment (negative)', '134', '6', 1, '2019-06-27 22:20:23', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(137, 'TB net payable amount', '43', '6', 1, '2019-07-01 02:02:08', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(138, 'TB net payable amount (positive)', '137', '6', 1, '2019-07-01 02:02:08', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(139, 'TB net payable amount (negative)', '137', '6', 1, '2019-07-01 02:02:08', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(140, 'TB round amount', '43', '6', 1, '2019-07-01 02:02:27', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(141, 'TB round amount (positive)', '140', '6', 1, '2019-07-01 02:02:27', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(142, 'TB round amount (negative)', '140', '6', 1, '2019-07-01 02:02:27', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(143, 'TB item', '43', '6', 1, '2019-07-01 02:02:39', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(144, 'TB item (positive)', '143', '6', 1, '2019-07-01 02:02:39', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(145, 'TB item (negative)', '143', '6', 1, '2019-07-01 02:02:39', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(146, 'TDB net payable amount', '43', '6', 1, '2019-07-01 02:02:51', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(147, 'TDB net payable amount (positive)', '146', '6', 1, '2019-07-01 02:02:51', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(148, 'TDB net payable amount (negative)', '146', '6', 1, '2019-07-01 02:02:51', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(149, 'TDB round amount', '43', '6', 1, '2019-07-01 02:03:03', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(150, 'TDB round amount (positive)', '149', '6', 1, '2019-07-01 02:03:03', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(151, 'TDB round amount (negative)', '149', '6', 1, '2019-07-01 02:03:03', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(152, 'TDB item', '43', '6', 1, '2019-07-01 02:03:14', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(153, 'TDB item (positive)', '152', '6', 1, '2019-07-01 02:03:14', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(154, 'TDB item (negative)', '152', '6', 1, '2019-07-01 02:03:14', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(155, 'Transferred bill payment', '43', '6', 1, '2019-07-01 02:03:25', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(156, 'Transferred bill payment (positive)', '155', '6', 1, '2019-07-01 02:03:25', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(157, 'Transferred bill payment (negative)', '155', '6', 1, '2019-07-01 02:03:25', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(158, 'CS actual total amount', '3', '5', 1, '2019-07-01 12:04:27', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(159, 'CS actual total amount (positive)', '158', '5', 1, '2019-07-01 12:04:27', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(160, 'CS actual total amount (negative)', '158', '5', 1, '2019-07-01 12:04:27', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(161, 'Return actual total amount', '3', '5', 1, '2019-07-01 12:05:15', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(162, 'Return actual total amount (positive)', '161', '5', 1, '2019-07-01 12:05:15', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(163, 'Return actual total amount (negative)', '161', '5', 1, '2019-07-01 12:05:15', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(164, 'CB actual total amount', '43', '6', 1, '2019-07-01 12:05:41', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(165, 'CB actual total amount (positive)', '164', '6', 1, '2019-07-01 12:05:41', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(166, 'CB actual total amount (negative)', '164', '6', 1, '2019-07-01 12:05:41', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(167, 'Return actual total amount', '43', '6', 1, '2019-07-01 12:05:56', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(168, 'Return actual total amount (positive)', '167', '6', 1, '2019-07-01 12:05:56', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(169, 'Return actual total amount (negative)', '167', '6', 1, '2019-07-01 12:05:56', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(170, 'Receipt', '0', '7', 1, '2019-07-03 01:20:26', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(171, 'Snack', '170', '7', 2, '2019-07-03 01:20:36', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(172, 'Snack (positive)', '171', '7', 1, '2019-07-03 01:20:36', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(173, 'Snack (negative)', '171', '7', 1, '2019-07-03 01:20:36', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(174, 'Office cost', '170', '7', 2, '2019-07-03 01:20:48', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(175, 'Office cost (positive)', '174', '7', 1, '2019-07-03 01:20:48', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(176, 'Office cost (negative)', '174', '7', 1, '2019-07-03 01:20:48', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(177, 'Current bill', '170', '7', 2, '2019-07-03 01:21:15', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(178, 'Current bill (positive)', '177', '7', 1, '2019-07-03 01:21:15', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(179, 'Current bill (negative)', '177', '7', 1, '2019-07-03 01:21:15', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(180, 'Collection', '170', '7', 2, '2019-07-03 13:51:46', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(181, 'Collection (positive)', '180', '7', 1, '2019-07-03 13:51:46', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(182, 'Collection (negative)', '180', '7', 1, '2019-07-03 13:51:46', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(183, 'Payment', '170', '7', 2, '2019-07-03 13:51:57', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(184, 'Payment (positive)', '183', '7', 1, '2019-07-03 13:51:57', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(185, 'Payment (negative)', '183', '7', 1, '2019-07-03 13:51:57', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(186, 'Advance payment', '170', '7', 2, '2019-07-03 17:12:23', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(187, 'Advance payment (positive)', '186', '7', 1, '2019-07-03 17:12:23', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(188, 'Advance payment (negative)', '186', '7', 1, '2019-07-03 17:12:23', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(189, 'Advance collection', '170', '7', 2, '2019-07-03 17:12:47', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(190, 'Advance collection (positive)', '189', '7', 1, '2019-07-03 17:12:47', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(191, 'Advance collection (negative)', '189', '7', 1, '2019-07-03 17:12:47', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(192, 'Owner equity', '0', '8', 1, '2019-07-06 23:35:56', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(193, 'Capital', '192', '8', 1, '2019-07-10 11:50:45', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(194, 'Liability', '0', '12', 1, '2019-07-10 11:51:26', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(195, 'Liability', '194', '12', 1, '2019-07-10 11:53:52', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(196, 'Amount', '11', '13', 1, '2019-07-10 17:27:27', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(197, 'Amount (positive)', '196', '13', 1, '2019-07-10 17:27:27', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(198, 'Amount (negative)', '196', '13', 1, '2019-07-10 17:27:27', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(199, 'Account receivable', '0', '14', 2, '2019-07-10 18:18:01', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(200, 'Account receivable', '1', '14', 1, '2019-07-10 18:18:12', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(201, 'Service', '0', '15', 1, '2019-08-19 22:32:27', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(202, 'Sms', '201', '15', 2, '2019-08-19 22:32:45', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(203, 'Sms (positive)', '202', '15', 1, '2019-08-19 22:32:45', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(204, 'Sms (negative)', '202', '15', 1, '2019-08-19 22:32:45', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(205, 'Hosting', '201', '15', 2, '2019-08-19 22:33:03', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(206, 'Hosting (positive)', '205', '15', 1, '2019-08-19 22:33:03', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(207, 'Hosting (negative)', '205', '15', 1, '2019-08-19 22:33:03', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(208, 'Backup', '201', '15', 2, '2019-08-19 22:33:16', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(209, 'Backup (positive)', '208', '15', 1, '2019-08-19 22:33:16', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(210, 'Backup (negative)', '208', '15', 1, '2019-08-19 22:33:16', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(211, 'Collection', '201', '15', 1, '2019-08-20 16:43:00', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(212, 'Collection (positive)', '211', '15', 1, '2019-08-20 16:43:00', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(213, 'Collection (negative)', '211', '15', 1, '2019-08-20 16:43:00', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(214, '1 Referral bonus', '201', '15', 1, '2019-08-20 18:35:41', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(215, '1 Referral bonus (positive)', '214', '15', 1, '2019-08-20 18:35:41', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(216, '1 Referral bonus (negative)', '214', '15', 1, '2019-08-20 18:35:41', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(217, '2 Referral bonus', '201', '15', 1, '2019-08-20 18:35:56', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(218, '2 Referral bonus (positive)', '217', '15', 1, '2019-08-20 18:35:56', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(219, '2 Referral bonus (negative)', '217', '15', 1, '2019-08-20 18:35:56', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(220, '3 Referral bonus', '201', '15', 1, '2019-08-20 18:36:14', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(221, '3 Referral bonus (positive)', '220', '15', 1, '2019-08-20 18:36:14', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(222, '3 Referral bonus (negative)', '220', '15', 1, '2019-08-20 18:36:14', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(223, 'Customer withdrawal', '170', '16', 2, '2019-09-03 19:49:58', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(224, 'Customer withdrawal (positive)', '223', '16', 1, '2019-09-03 19:49:58', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(225, 'Customer withdrawal (negative)', '223', '16', 1, '2019-09-03 19:49:58', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(226, 'Vendor withdrawal', '170', '16', 2, '2019-09-03 19:51:34', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(227, 'Vendor withdrawal (positive)', '226', '16', 1, '2019-09-03 19:51:34', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(228, 'Vendor withdrawal (negative)', '226', '16', 1, '2019-09-03 19:51:34', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(229, 'SMS', '0', '17', 1, '2019-09-11 18:47:48', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(230, 'Recharge amount', '229', '17', 1, '2019-09-11 18:48:05', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(231, 'Recharge amount (positive)', '230', '17', 1, '2019-09-11 18:48:05', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(232, 'Recharge amount (negative)', '230', '17', 1, '2019-09-11 18:48:05', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(233, 'Collection', '229', '17', 1, '2019-09-11 18:48:19', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(234, 'Collection (positive)', '233', '17', 1, '2019-09-11 18:48:19', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(235, 'Collection (negative)', '233', '17', 1, '2019-09-11 18:48:19', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(236, 'Other', '0', '9', 2, '2019-11-30 17:55:07', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(237, 'Other', '1', '21', 1, '2019-12-16 11:24:51', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(238, 'Other 1`', '237', '21', 1, '2019-12-16 11:25:15', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(239, 'Other 2', '237', '21', 1, '2019-12-16 11:25:26', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(240, 'Income', '0', '22', 1, '2019-12-16 12:40:16', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(241, 'Expenses', '0', '23', 1, '2019-12-16 12:40:40', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(242, 'Entertainment', '240', '24', 2, '2019-12-16 12:43:07', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(243, 'Service', '240', '25', 2, '2019-12-16 12:43:37', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(244, 'Advance collection', '240', '26', 2, '2019-12-16 12:44:21', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(245, 'Office rent', '241', '23', 2, '2019-12-16 12:44:44', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(246, 'Snack', '241', '23', 2, '2019-12-16 12:44:59', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(247, 'Tour', '241', '23', 2, '2019-12-16 12:45:16', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(248, 'Entertainment', '241', '23', 2, '2019-12-16 12:46:08', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(249, 'Operating expense', '241', '23', 2, '2019-12-16 12:46:54', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(250, 'Cost of good sold', '241', '23', 2, '2019-12-16 12:47:10', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(251, 'Entertainment', '170', 'Receipt', 2, '2019-12-16 15:47:02', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(252, 'Entertainment (positive)', '251', 'Receipt', 1, '2019-12-16 15:47:02', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(253, 'Entertainment (negative)', '251', 'Receipt', 1, '2019-12-16 15:47:02', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(254, 'Service', '170', 'Receipt', 2, '2019-12-16 15:48:15', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(255, 'Service (positive)', '254', 'Receipt', 1, '2019-12-16 15:48:15', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(256, 'Service (negative)', '254', 'Receipt', 1, '2019-12-16 15:48:15', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(257, 'Operating expense', '170', 'Receipt', 2, '2019-12-16 15:48:28', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(258, 'Operating expense (positive)', '257', 'Receipt', 1, '2019-12-16 15:48:28', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(259, 'Operating expense (negative)', '257', 'Receipt', 1, '2019-12-16 15:48:28', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(260, 'Lunch', '170', 'details', 2, '2019-12-16 17:56:08', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', NULL, NULL, '', NULL),
(261, 'Lunch (positive)', '260', 'details', 1, '2019-12-16 17:56:08', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', NULL, NULL, '', NULL),
(262, 'Lunch (negative)', '260', 'details', 1, '2019-12-16 17:56:08', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', NULL, NULL, '', NULL),
(263, 'Lunch', '170', 'details', 2, '2019-12-16 18:06:15', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', NULL, NULL, '', NULL),
(264, 'Lunch (positive)', '263', 'details', 1, '2019-12-16 18:06:15', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', NULL, NULL, '', NULL),
(265, 'Lunch (negative)', '263', 'details', 1, '2019-12-16 18:06:15', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', NULL, NULL, '', NULL),
(266, 'Lunch', '170', 'details', 2, '2019-12-16 18:07:12', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', NULL, NULL, '', NULL),
(267, 'Lunch (positive)', '266', 'details', 1, '2019-12-16 18:07:12', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', NULL, NULL, '', NULL),
(268, 'Lunch (negative)', '266', 'details', 1, '2019-12-16 18:07:12', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', NULL, NULL, '', NULL),
(269, 'Paper cost', '170', 'detials', 2, '2019-12-16 18:09:42', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', NULL, NULL, '', NULL),
(270, 'Paper cost (positive)', '269', 'detials', 1, '2019-12-16 18:09:42', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', NULL, NULL, '', NULL),
(271, 'Paper cost (negative)', '269', 'detials', 1, '2019-12-16 18:09:42', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', NULL, NULL, '', NULL),
(272, 'Lunch', '170', 'DEscript for lunch', 2, '2019-12-16 18:30:48', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', NULL, NULL, '', NULL),
(273, 'Lunch (positive)', '272', 'DEscript for lunch', 1, '2019-12-16 18:30:48', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', NULL, NULL, '', NULL),
(274, 'Lunch (negative)', '272', 'DEscript for lunch', 1, '2019-12-16 18:30:48', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', NULL, NULL, '', NULL),
(275, 'Lunch', '248', 'DEscript for lunch', 1, '2019-12-16 18:30:48', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', NULL, NULL, '', NULL),
(276, 'Journey', '170', 'DEscript for journey', 2, '2019-12-16 18:33:07', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', NULL, NULL, '', NULL),
(277, 'Journey (positive)', '276', 'DEscript for journey', 1, '2019-12-16 18:33:07', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', NULL, NULL, '', NULL),
(278, 'Journey (negative)', '276', 'DEscript for journey', 1, '2019-12-16 18:33:07', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', NULL, NULL, '', NULL),
(279, 'Journey', '248', 'DEscript for journey', 1, '2019-12-16 18:33:07', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', NULL, NULL, '', NULL),
(280, 'ABCD', '170', 'DEscript for journey', 2, '2019-12-16 20:24:36', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', NULL, NULL, '', NULL),
(281, 'ABCD (positive)', '280', 'DEscript for journey', 1, '2019-12-16 20:24:36', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', NULL, NULL, '', NULL),
(282, 'ABCD (negative)', '280', 'DEscript for journey', 1, '2019-12-16 20:24:36', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', NULL, NULL, '', NULL),
(283, 'ABCD', '248', 'DEscript for journey', 1, '2019-12-16 20:24:36', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', NULL, NULL, '', NULL),
(284, 'ABC', '170', 'DEscript for journey', 2, '2019-12-16 20:28:51', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', NULL, NULL, '', NULL),
(285, 'ABC (positive)', '284', 'DEscript for journey', 1, '2019-12-16 20:28:51', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', NULL, NULL, '', NULL),
(286, 'ABC (negative)', '284', 'DEscript for journey', 1, '2019-12-16 20:28:51', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', NULL, NULL, '', NULL),
(287, 'ABC', '248', 'DEscript for journey', 1, '2019-12-16 20:28:51', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', NULL, NULL, '', NULL);
INSERT INTO `map_sources` (`id`, `name`, `parent_id`, `comment`, `active`, `time`, `source_icon`, `source_type`, `negative`, `transaction_type`, `fixed`, `advance_type`, `category_id`, `dependency`, `additional_name`, `map_source_id`) VALUES
(288, 'Entertainment', '0', 'Entertainment', 2, '2019-12-17 15:18:36', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(289, 'Entertainment', '170', 'Entertainment', 2, '2019-12-17 15:18:55', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(290, 'Entertainment (positive)', '289', 'Entertainment', 1, '2019-12-17 15:18:55', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(291, 'Entertainment (negative)', '289', 'Entertainment', 1, '2019-12-17 15:18:55', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(292, 'Entertainment', '241', 'Entertainment', 1, '2019-12-17 15:19:19', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(293, 'Consart', '170', 'details', 2, '2019-12-17 15:20:52', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', NULL, NULL, '', NULL),
(294, 'Consart (positive)', '293', 'details', 1, '2019-12-17 15:20:52', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', NULL, NULL, '', NULL),
(295, 'Consart (negative)', '293', 'details', 1, '2019-12-17 15:20:52', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', NULL, NULL, '', NULL),
(296, 'Consart', '292', 'details', 1, '2019-12-17 15:20:52', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', NULL, NULL, '', NULL),
(297, 'Picnic', '170', 'details', 2, '2019-12-17 15:22:18', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', NULL, NULL, '', NULL),
(298, 'Picnic (positive)', '297', 'details', 1, '2019-12-17 15:22:18', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', NULL, NULL, '', NULL),
(299, 'Picnic (negative)', '297', 'details', 1, '2019-12-17 15:22:18', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', NULL, NULL, '', NULL),
(300, 'Picnic', '292', 'details', 1, '2019-12-17 15:22:18', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', NULL, NULL, '', NULL),
(301, 'Journey', '170', 'details', 2, '2019-12-17 15:30:30', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', NULL, NULL, '', NULL),
(302, 'Journey (positive)', '301', 'details', 1, '2019-12-17 15:30:30', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', NULL, NULL, '', NULL),
(303, 'Journey (negative)', '301', 'details', 1, '2019-12-17 15:30:30', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', NULL, NULL, '', NULL),
(304, 'Journey', '292', 'details', 1, '2019-12-17 15:30:30', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', NULL, NULL, '', NULL),
(305, 'Masti', '170', 'detials', 2, '2019-12-17 15:35:56', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', NULL, NULL, '', NULL),
(306, 'Masti (positive)', '305', 'detials', 1, '2019-12-17 15:35:56', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', NULL, NULL, '', NULL),
(307, 'Masti (negative)', '305', 'detials', 1, '2019-12-17 15:35:56', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', NULL, NULL, '', NULL),
(308, 'Masti', '292', 'detials', 1, '2019-12-17 15:35:56', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', NULL, NULL, '', NULL),
(309, 'Sales', '240', '', 2, '2019-12-17 15:39:33', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(310, 'Income', '240', 'income details', 1, '2019-12-17 15:42:39', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(311, 'Sales', '170', 'sales', 2, '2019-12-17 15:44:00', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', NULL, NULL, '', NULL),
(312, 'Sales (positive)', '311', 'sales', 1, '2019-12-17 15:44:00', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', NULL, NULL, '', NULL),
(313, 'Sales (negative)', '311', 'sales', 1, '2019-12-17 15:44:00', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', NULL, NULL, '', NULL),
(314, 'Sales', '310', 'sales', 2, '2019-12-17 15:44:00', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', NULL, NULL, '', NULL),
(315, 'Other income', '240', 'income', 1, '2019-12-18 09:33:41', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(316, 'Other income', '170', 'income', 1, '2019-12-18 09:42:15', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, NULL, NULL, '', NULL),
(317, 'Other income (positive)', '316', 'income', 1, '2019-12-18 09:42:15', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, NULL, NULL, '', NULL),
(318, 'Other income (negative)', '316', 'income', 1, '2019-12-18 09:42:15', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, NULL, NULL, '', NULL),
(319, 'Advance collection 2', '170', 'income', 2, '2019-12-18 09:45:33', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', NULL, NULL, '', NULL),
(320, 'Advance collection 2 (positive)', '319', 'income', 1, '2019-12-18 09:45:33', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', NULL, NULL, '', NULL),
(321, 'Advance collection 2 (negative)', '319', 'income', 1, '2019-12-18 09:45:33', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', NULL, NULL, '', NULL),
(322, 'Advance collection 2', '315', 'income', 1, '2019-12-18 09:45:33', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', NULL, NULL, '', NULL),
(323, 'Sales', '310', 'income', 1, '2019-12-18 09:49:36', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, NULL, NULL, '', NULL),
(324, 'Assets', '0', 'first', 1, '2019-12-21 11:34:05', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(325, 'Income', '0', 'n', 1, '2019-12-21 12:33:50', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(326, 'Expenses', '0', 'e', 1, '2019-12-21 12:34:00', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(327, 'Entertainment', '326', 'e', 1, '2019-12-21 12:34:13', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(328, 'Operational expense', '326', 'e', 1, '2019-12-21 12:34:24', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(329, 'Income', '325', 'i', 1, '2019-12-21 12:34:43', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(330, 'Bank and cash', '324', 'bc', 1, '2019-12-21 12:35:12', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(331, 'Sales', '329', 's', 1, '2019-12-21 13:10:13', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(332, 'Tour', '170', 't', 2, '2019-12-21 14:53:41', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', '1', NULL, '', NULL),
(333, 'Tour (positive)', '332', 't', 1, '2019-12-21 14:53:41', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', '1', NULL, '', NULL),
(334, 'Tour (negative)', '332', 't', 1, '2019-12-21 14:53:41', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', '1', NULL, '', NULL),
(335, 'Tour', '327', 't', 2, '2019-12-21 14:53:42', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', '1', NULL, '', NULL),
(336, 'Tour', '170', 't', 2, '2019-12-21 14:56:44', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', '1', NULL, '', NULL),
(337, 'Tour (positive)', '336', 't', 1, '2019-12-21 14:56:44', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', '1', NULL, '', NULL),
(338, 'Tour (negative)', '336', 't', 1, '2019-12-21 14:56:44', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', '1', NULL, '', NULL),
(339, 'Tour', '327', 't', 2, '2019-12-21 14:56:44', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', '1', NULL, '', NULL),
(340, 'Tour', '170', 't', 2, '2019-12-21 19:14:51', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', '1', NULL, '', NULL),
(341, 'Tour (positive)', '340', 't', 1, '2019-12-21 19:14:51', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', '1', NULL, '', NULL),
(342, 'Tour (negative)', '340', 't', 1, '2019-12-21 19:14:51', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', '1', NULL, '', NULL),
(343, 'Tour', '327', 't', 2, '2019-12-21 19:14:51', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', '1', NULL, '', NULL),
(344, 'Tour', '170', 't', 2, '2019-12-21 19:27:08', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '1', NULL, '', NULL),
(345, 'Tour (positive)', '344', 't', 1, '2019-12-21 19:27:08', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '1', NULL, '', NULL),
(346, 'Tour (negative)', '344', 't', 1, '2019-12-21 19:27:08', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '1', NULL, '', NULL),
(347, 'Tour', '327', 't', 1, '2019-12-21 19:27:08', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '1', NULL, '', NULL),
(348, 'Snack', '170', 's', 2, '2019-12-21 22:45:20', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '1', NULL, '', NULL),
(349, 'Snack (positive)', '348', 's', 1, '2019-12-21 22:45:20', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '1', NULL, '', NULL),
(350, 'Snack (negative)', '348', 's', 1, '2019-12-21 22:45:20', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '1', NULL, '', NULL),
(351, 'Snack', '328', 's', 2, '2019-12-21 22:45:20', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '1', NULL, '', NULL),
(352, 'Operational expense', '170', 'o', 2, '2019-12-21 22:47:14', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(353, 'Operational expense (positive)', '352', 'o', 1, '2019-12-21 22:47:14', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(354, 'Operational expense (negative)', '352', 'o', 1, '2019-12-21 22:47:14', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(355, 'Snack', '170', 's', 2, '2019-12-21 22:48:14', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '1', NULL, '', NULL),
(356, 'Snack (positive)', '355', 's', 1, '2019-12-21 22:48:14', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '1', NULL, '', NULL),
(357, 'Snack (negative)', '355', 's', 1, '2019-12-21 22:48:14', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '1', NULL, '', NULL),
(358, 'Snack', '328', 's', 1, '2019-12-21 22:48:14', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '1', NULL, '', NULL),
(359, 'Journey', '327', 'j', 2, '2019-12-22 11:41:58', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '1', NULL, '', NULL),
(360, 'Journey', '170', 'j', 2, '2019-12-22 11:41:58', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '1', '359', '', NULL),
(361, 'Journey (positive)', '360', 'j', 1, '2019-12-22 11:41:58', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '1', '359', '', NULL),
(362, 'Journey (negative)', '360', 'j', 1, '2019-12-22 11:41:58', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '1', '359', '', NULL),
(363, 'Journey', '327', 'j', 1, '2019-12-22 11:48:40', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '1', NULL, '', NULL),
(364, 'Journey', '170', 'j', 2, '2019-12-22 11:48:40', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '1', '363', '', NULL),
(365, 'Journey (positive)', '364', 'j', 1, '2019-12-22 11:48:40', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '1', '363', '', NULL),
(366, 'Journey (negative)', '364', 'j', 1, '2019-12-22 11:48:40', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '1', '363', '', NULL),
(367, 'Cost of goods sold', '326', 'Major expense', 1, '2019-12-22 14:32:26', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(368, 'Purchase', '367', 'p', 1, '2019-12-22 14:32:50', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(369, 'Other', '324', 'o', 2, '2019-12-23 14:07:26', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(370, 'Labor cost', '329', 'l', 1, '2019-12-26 14:08:42', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(371, 'Transport cost', '329', 't', 1, '2019-12-26 14:08:58', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(372, 'Labor cost', '368', 'l', 2, '2019-12-26 14:22:51', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(373, 'Labor cost', '367', 'l', 1, '2019-12-26 14:23:16', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(374, 'Transport cost', '367', 'l', 1, '2019-12-26 14:23:27', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(375, 'Purchase vat', '367', 'l', 1, '2019-12-26 14:24:40', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(376, 'Operating expense', '326', 'o', 1, '2019-12-28 10:22:46', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(377, 'Operating expense', '170', 'o', 1, '2019-12-28 10:23:21', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(378, 'Operating expense (positive)', '377', 'o', 1, '2019-12-28 10:23:21', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(379, 'Operating expense (negative)', '377', 'o', 1, '2019-12-28 10:23:21', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(380, 'Snack', '376', 's', 1, '2019-12-28 10:25:01', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '1', NULL, '', NULL),
(381, 'Journey', '376', '', 1, '2019-12-28 10:25:56', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '1', NULL, '', NULL),
(382, 'Rent', '376', 'r', 1, '2019-12-28 10:35:23', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '1', NULL, '', NULL),
(383, 'Rent', '170', 'r', 2, '2019-12-28 10:35:23', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '1', '382', '', NULL),
(384, 'Rent (positive)', '383', 'r', 1, '2019-12-28 10:35:23', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '1', '382', '', NULL),
(385, 'Rent (negative)', '383', 'r', 1, '2019-12-28 10:35:23', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '1', '382', '', NULL),
(386, 'Accessories new', '376', '', 1, '2019-12-28 10:35:43', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '1', NULL, '', NULL),
(387, 'Accessories new', '170', '', 2, '2019-12-28 10:35:43', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '1', '386', '', NULL),
(388, 'Accessories new (positive)', '387', '', 1, '2019-12-28 10:35:43', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '1', '386', '', NULL),
(389, 'Accessories new (negative)', '387', '', 1, '2019-12-28 10:35:43', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '1', '386', '', NULL),
(390, 'Initial', '324', 'o', 1, '2019-12-30 10:56:42', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(391, 'Opening balance', '390', 'o', 1, '2019-12-30 11:10:52', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(392, 'Opening item', '390', 'o', 1, '2019-12-30 11:11:13', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(393, 'Expected Payments from Customers', '324', 'Ex', 1, '2019-12-30 11:11:38', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(394, 'Accounts Receivable', '393', 'Acr', 1, '2019-12-30 11:11:58', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(395, 'Vendor Prepayments and Vendor Credits', '324', 'Vpr', 1, '2019-12-30 11:13:14', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(396, 'Accounts payable', '395', 'Apr', 2, '2019-12-30 11:13:49', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(398, 'Cash', '330', 'c', 2, '2019-12-30 11:48:03', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'bank_cash', '1', '010000000000600000000010000000001000000000000000000000000000000000', '', NULL),
(399, 'Liabilities', '0', 'l', 1, '2019-12-30 13:56:27', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(400, 'Expected Payments to Vendors', '399', 'expv', 1, '2019-12-30 13:56:57', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(401, 'Accounts Payable', '400', 'ap', 1, '2019-12-30 13:57:14', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(402, 'Collection', '170', 'c', 1, '2020-01-01 11:20:24', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(403, 'Collection (positive)', '402', 'c', 1, '2020-01-01 11:20:24', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(404, 'Collection (negative)', '402', 'c', 1, '2020-01-01 11:20:24', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(405, 'Payment', '170', 'p', 1, '2020-01-01 11:20:33', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(406, 'Payment (positive)', '405', 'p', 1, '2020-01-01 11:20:33', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(407, 'Payment (negative)', '405', 'p', 1, '2020-01-01 11:20:33', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(408, 'Service income', '201', 'si', 1, '2020-01-01 11:25:10', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(409, 'Service income (positive)', '408', 'si', 1, '2020-01-01 11:25:10', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(410, 'Service income (negative)', '408', 'si', 1, '2020-01-01 11:25:10', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(411, 'Service income', '325', 'si', 1, '2020-01-01 11:25:54', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(412, 'Other income', '325', 'oi', 1, '2020-01-01 11:26:28', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '1', NULL, '', NULL),
(413, 'Hosting', '411', 'h', 1, '2020-01-01 11:35:27', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', '1', NULL, '', NULL),
(414, 'Hosting', '201', 'h', 2, '2020-01-01 11:35:27', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'in', '1', '413', '', NULL),
(415, 'Hosting (positive)', '414', 'h', 1, '2020-01-01 11:35:27', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'in', '1', '413', '', NULL),
(416, 'Hosting (negative)', '414', 'h', 1, '2020-01-01 11:35:27', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'in', '1', '413', '', NULL),
(417, 'Bkash', '330', 'b', 2, '2020-01-07 11:41:08', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'bank_cash', '1', '010000000000700000000010000000001000000000000000000000000000000000', '', NULL),
(418, 'CS total purchase price', '3', 'tp', 1, '2020-01-08 15:31:58', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(419, 'CS total purchase price (positive)', '418', 'tp', 1, '2020-01-08 15:31:58', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(420, 'CS total purchase price (negative)', '418', 'tp', 1, '2020-01-08 15:31:58', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(421, 'Assets', '0', 'a', 1, '2020-02-03 10:41:24', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '3', NULL, '', NULL),
(422, 'Bank and cash', '421', 'bac', 1, '2020-02-03 10:41:46', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '3', NULL, '', NULL),
(423, 'Expected Payments from Customers', '421', 'e', 1, '2020-02-03 10:42:15', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '3', NULL, '', NULL),
(424, 'Accounts Receivable', '423', 'ar', 1, '2020-02-03 10:42:29', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '3', NULL, '', NULL),
(425, 'Cash', '422', '', 2, '2020-02-03 10:47:41', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'bank_cash', '3', '010000000000800000000010000000001000000000000000000000000000000000', '', NULL),
(426, 'Bkash', '422', '', 2, '2020-02-03 10:47:54', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'bank_cash', '3', '010000000000900000000010000000001000000000000000000000000000000000', '', NULL),
(427, 'Cash', '422', 'a', 1, '2020-02-03 10:54:35', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'bank_cash', '3', '010000000001000000000010000000001000000000000000000000000000000000', '', NULL),
(428, 'Bkash', '422', 'b', 1, '2020-02-03 10:55:49', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'bank_cash', '3', '010000000001100000000010000000001000000000000000000000000000000000', '', NULL),
(429, 'Income', '0', 'i', 1, '2020-02-04 10:02:01', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '3', NULL, '', NULL),
(430, 'Income', '429', 'i', 1, '2020-02-04 10:02:09', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '3', NULL, '', NULL),
(431, 'Sales', '430', 's', 1, '2020-02-04 10:02:22', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '3', NULL, '', NULL),
(432, 'Cash enterprise', '330', '', 1, '2020-02-06 10:59:29', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'bank_cash', '1', '010000000001200000000010000000001000000000000000000000000000000000', '', NULL),
(433, 'Duch bangla bank', '422', 'dcsc', 1, '2020-02-27 13:06:20', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'bank_cash', '3', '010000000001300000000010000000001000000000000000000000000000000000', '', NULL),
(434, 'Expenses', '0', '', 1, '2020-02-29 10:12:08', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '3', NULL, '', NULL),
(435, 'Operating expense', '434', '', 1, '2020-02-29 10:12:22', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '3', NULL, '', NULL),
(436, 'Liabilities', '0', '', 1, '2020-02-29 10:17:23', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '3', NULL, '', NULL),
(437, 'Liabilities', '436', '', 1, '2020-02-29 10:17:36', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '3', NULL, '', NULL),
(438, 'snack', '435', '', 2, '2020-02-29 10:20:37', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '3', NULL, '', NULL),
(439, 'snack', '170', '', 2, '2020-02-29 10:20:37', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '3', '438', '', NULL),
(440, 'snack (positive)', '439', '', 1, '2020-02-29 10:20:37', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '3', '438', '', NULL),
(441, 'snack (negative)', '439', '', 1, '2020-02-29 10:20:37', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '3', '438', '', NULL),
(442, 'Short term', '437', '', 1, '2020-02-29 10:49:36', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '3', NULL, '', NULL),
(443, 'Long term', '437', '', 1, '2020-02-29 10:50:09', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '3', NULL, '', NULL),
(444, 'Snack', '435', '', 2, '2020-02-29 10:52:02', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '3', NULL, '', NULL),
(445, 'Snack', '170', '', 2, '2020-02-29 10:52:02', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '3', '444', '', NULL),
(446, 'Snack (positive)', '445', '', 1, '2020-02-29 10:52:02', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '3', '444', '', NULL),
(447, 'Snack (negative)', '445', '', 1, '2020-02-29 10:52:02', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '3', '444', '', NULL),
(448, 'Tour', '435', '', 2, '2020-02-29 11:40:15', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '3', NULL, '', NULL),
(449, 'Tour', '170', '', 2, '2020-02-29 11:40:15', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '3', '448', '', NULL),
(450, 'Tour (positive)', '449', '', 1, '2020-02-29 11:40:15', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '3', '448', '', NULL),
(451, 'Tour (negative)', '449', '', 1, '2020-02-29 11:40:15', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '3', '448', '', NULL),
(452, 'Tour', '435', '', 2, '2020-02-29 12:02:36', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '3', NULL, '', NULL),
(453, 'Tour', '170', '', 2, '2020-02-29 12:02:36', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '3', '452', '', NULL),
(454, 'Tour (positive)', '453', '', 1, '2020-02-29 12:02:36', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '3', '452', '', NULL),
(455, 'Tour (negative)', '453', '', 1, '2020-02-29 12:02:36', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '3', '452', '', NULL),
(456, 'Snack', '435', '', 2, '2020-02-29 13:03:34', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '3', NULL, '', NULL),
(457, 'Snack', '170', '', 2, '2020-02-29 13:03:34', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '3', '456', '', NULL),
(458, 'Snack (positive)', '457', '', 1, '2020-02-29 13:03:34', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '3', '456', '', NULL),
(459, 'Snack (negative)', '457', '', 1, '2020-02-29 13:03:34', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '3', '456', '', NULL),
(460, 'Snack', '435', '', 2, '2020-02-29 13:08:32', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '3', NULL, '', NULL),
(461, 'Snack', '170', '', 2, '2020-02-29 13:08:32', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '3', '460', '', NULL),
(462, 'Snack (positive)', '461', '', 1, '2020-02-29 13:08:32', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '3', '460', '', NULL),
(463, 'Snack (negative)', '461', '', 1, '2020-02-29 13:08:32', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '3', '460', '', NULL),
(464, 'snack', '435', '', 1, '2020-02-29 13:12:43', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '3', NULL, '', NULL),
(465, 'snack', '170', '', 2, '2020-02-29 13:12:43', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '3', '464', '', NULL),
(466, 'snack (positive)', '465', '', 1, '2020-02-29 13:12:43', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '3', '464', '', NULL),
(467, 'snack (negative)', '465', '', 1, '2020-02-29 13:12:43', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '3', '464', '', NULL),
(468, 'Tour', '435', '', 1, '2020-02-29 13:13:19', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '3', NULL, '', NULL),
(469, 'Tour', '170', '', 2, '2020-02-29 13:13:19', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '3', '468', '', NULL),
(470, 'Tour (positive)', '469', '', 1, '2020-02-29 13:13:19', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '3', '468', '', NULL),
(471, 'Tour (negative)', '469', '', 1, '2020-02-29 13:13:19', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '3', '468', '', NULL),
(472, 'REnt', '435', 'fd', 1, '2020-02-29 13:14:16', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '3', NULL, '', NULL),
(473, 'REnt', '170', 'fd', 2, '2020-02-29 13:14:16', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '3', '472', '', NULL),
(474, 'REnt (positive)', '473', 'fd', 1, '2020-02-29 13:14:16', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '3', '472', '', NULL),
(475, 'REnt (negative)', '473', 'fd', 1, '2020-02-29 13:14:16', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '3', '472', '', NULL),
(476, 'sdf', '435', '', 1, '2020-02-29 13:15:40', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '3', NULL, '', NULL),
(477, 'sdf', '170', '', 2, '2020-02-29 13:15:40', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '3', '476', '', NULL),
(478, 'sdf (positive)', '477', '', 1, '2020-02-29 13:15:40', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '3', '476', '', NULL),
(479, 'sdf (negative)', '477', '', 1, '2020-02-29 13:15:40', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '3', '476', '', NULL),
(480, 'sdffd', '435', '', 1, '2020-02-29 13:16:59', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '3', NULL, '', NULL),
(481, 'sdffd', '170', '', 2, '2020-02-29 13:16:59', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '3', '480', '', NULL),
(482, 'sdffd (positive)', '481', '', 1, '2020-02-29 13:16:59', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '3', '480', '', NULL),
(483, 'sdffd (negative)', '481', '', 1, '2020-02-29 13:16:59', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '3', '480', '', NULL),
(484, 'new', '435', '', 1, '2020-02-29 13:18:14', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '3', NULL, '', NULL),
(485, 'new', '170', '', 2, '2020-02-29 13:18:14', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, 'out', '3', '484', '', NULL),
(486, 'new (positive)', '485', '', 1, '2020-02-29 13:18:14', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, 'out', '3', '484', '', NULL),
(487, 'new (negative)', '485', '', 1, '2020-02-29 13:18:14', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, 'out', '3', '484', '', NULL),
(488, 'Expenses', '0', '', 1, '2020-04-25 10:39:19', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(489, 'Operating expense', '488', '', 1, '2020-04-25 10:39:47', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(490, 'Expense', '488', '', 1, '2020-04-25 10:40:08', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(491, 'Return sale', '490', '', 1, '2020-04-25 10:40:20', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(492, 'Sales discounts', '490', '', 1, '2020-04-25 10:40:34', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(493, 'General discounts', '490', '', 1, '2020-04-25 10:40:43', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(494, 'Special discounts', '490', '', 1, '2020-04-25 10:40:52', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(495, 'Return fine', '490', '', 1, '2020-04-25 10:41:01', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(496, 'Return net payable', '490', '', 1, '2020-04-25 10:41:09', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(497, 'Liabilities', '0', '', 1, '2020-04-25 10:41:27', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(498, 'Liabilities', '497', '', 1, '2020-04-25 10:41:41', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(499, 'Long term', '498', '', 1, '2020-04-25 10:41:54', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(500, 'Short term', '498', '', 1, '2020-04-25 10:42:08', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(501, 'Expected Payments to Vendors', '497', '', 1, '2020-04-25 10:42:26', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(502, 'Accounts Payable', '501', '', 1, '2020-04-25 10:42:42', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(503, 'Assets', '0', '', 1, '2020-04-25 10:42:59', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(504, 'Bank and cash', '503', '', 1, '2020-04-25 10:43:11', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(505, 'Expected Payments from Customers', '503', '', 1, '2020-04-25 10:43:27', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(506, 'Accounts Receivable', '505', '', 1, '2020-04-25 10:43:39', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(507, 'Inventory', '503', '', 1, '2020-04-25 10:44:00', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(508, 'Batch item plus', '507', '', 1, '2020-04-25 10:44:17', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(509, 'Item plus', '507', '', 1, '2020-04-25 10:44:28', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(510, 'Item minus', '507', '', 1, '2020-04-25 10:44:37', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(511, 'Item bonus plus', '507', '', 1, '2020-04-25 10:44:47', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(512, 'Item bonus mins', '507', '', 1, '2020-04-25 10:44:57', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(513, 'Batch item minus', '507', '', 1, '2020-04-25 10:45:06', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(514, 'Income', '0', '', 1, '2020-04-25 10:45:23', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(515, 'Income', '514', '', 1, '2020-04-25 10:45:41', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(516, 'Sales', '515', '', 1, '2020-04-25 10:45:50', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(517, 'Advance collection', '515', '', 1, '2020-04-25 10:45:59', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(518, 'Return back', '515', '', 1, '2020-04-25 10:46:08', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(519, 'Other income', '514', '', 1, '2020-04-25 10:46:25', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(520, 'Unknown', '519', '', 2, '2020-04-25 10:47:01', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(521, 'New incom', '519', '', 2, '2020-04-25 10:47:14', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(522, 'Equity', '0', '', 1, '2020-04-25 10:47:33', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(523, 'Business Owner Contribution and Drawing', '522', '', 1, '2020-04-25 10:47:49', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(524, 'Owner Investment / Drawings', '523', '', 1, '2020-04-25 10:48:02', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(525, 'Retained Earnings: Profit', '522', '', 1, '2020-04-25 10:48:17', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(526, 'Owner\'s Equity', '525', '', 1, '2020-04-25 10:48:29', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(527, 'Advance payment', '170', '', 2, '2020-04-25 11:24:27', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(528, 'Advance payment (positive)', '527', '', 1, '2020-04-25 11:24:27', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(529, 'Advance payment (negative)', '527', '', 1, '2020-04-25 11:24:27', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(530, 'Advance collection', '170', '', 2, '2020-04-25 11:24:38', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(531, 'Advance collection (positive)', '530', '', 1, '2020-04-25 11:24:38', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(532, 'Advance collection (negative)', '530', '', 1, '2020-04-25 11:24:38', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(533, 'Customer withdrawal', '170', '', 1, '2020-04-25 11:24:47', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(534, 'Customer withdrawal (positive)', '533', '', 1, '2020-04-25 11:24:47', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(535, 'Customer withdrawal (negative)', '533', '', 1, '2020-04-25 11:24:47', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(536, 'Vendor withdrawal', '170', '', 1, '2020-04-25 11:25:08', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(537, 'Vendor withdrawal (positive)', '536', '', 1, '2020-04-25 11:25:08', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(538, 'Vendor withdrawal (negative)', '536', '', 1, '2020-04-25 11:25:08', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(539, 'Customer return back', '170', '', 2, '2020-04-25 11:25:16', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(540, 'Customer return back (positive)', '539', '', 1, '2020-04-25 11:25:16', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(541, 'Customer return back (negative)', '539', '', 1, '2020-04-25 11:25:16', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(542, 'Vendor return back', '170', '', 2, '2020-04-25 11:25:24', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(543, 'Vendor return back (positive)', '542', '', 1, '2020-04-25 11:25:24', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(544, 'Vendor return back (negative)', '542', '', 1, '2020-04-25 11:25:24', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(545, 'Customer money back', '170', '', 2, '2020-04-25 11:25:32', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(546, 'Customer money back (positive)', '545', '', 1, '2020-04-25 11:25:32', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(547, 'Customer money back (negative)', '545', '', 1, '2020-04-25 11:25:32', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(548, 'Vendor money back', '170', '', 2, '2020-04-25 11:25:43', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(549, 'Vendor money back (positive)', '548', '', 1, '2020-04-25 11:25:43', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(550, 'Vendor money back (negative)', '548', '', 1, '2020-04-25 11:25:43', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(551, 'Expense', '170', '', 2, '2020-04-25 11:26:08', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(552, 'Expense (positive)', '551', '', 1, '2020-04-25 11:26:08', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(553, 'Expense (negative)', '551', '', 1, '2020-04-25 11:26:08', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(554, 'Cash 1', '504', 'Cash from chart of accounts', 2, '2020-05-04 11:40:17', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'bank_cash', '4', '010000000001400000000010000000001000000000000000000000000000000000', '', NULL),
(555, 'Cash 1', '504', 'Cash from chart of accounts', 2, '2020-05-04 11:42:33', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'bank_cash', '4', '010000000001500000000010000000001000000000000000000000000000000000', '', NULL),
(556, 'Snack', '489', 'Office snack', 1, '2020-05-06 16:06:17', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '4', NULL, '', NULL),
(557, 'Cash 1', '504', '', 1, '2020-05-06 19:08:41', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'bank_cash', '4', '010000000001600000000010000000001000000000000000000000000000000000', '', NULL),
(558, 'Advance payment', '170', '', 1, '2020-05-07 12:15:46', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(559, 'Advance payment (positive)', '558', '', 1, '2020-05-07 12:15:46', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(560, 'Advance payment (negative)', '558', '', 1, '2020-05-07 12:15:46', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(561, 'Advance collection', '170', '', 1, '2020-05-07 12:15:56', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(562, 'Advance collection (positive)', '561', '', 1, '2020-05-07 12:15:56', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(563, 'Advance collection (negative)', '561', '', 1, '2020-05-07 12:15:56', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(564, 'Advance payment', '488', '', 1, '2020-05-07 12:21:41', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(565, 'Advance collection', '514', '', 1, '2020-05-07 12:21:58', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(566, 'Advance payment', '564', '', 1, '2020-05-07 12:32:38', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '4', NULL, '', NULL),
(567, 'Advance collection', '565', '', 1, '2020-05-07 12:32:57', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', '4', NULL, '', NULL),
(568, 'Cost of Goods Sold', '488', '', 1, '2020-05-08 12:45:23', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(569, 'Purchase - resale items', '568', '', 1, '2020-05-08 12:45:48', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(570, 'Sales Taxes', '497', '', 1, '2020-05-14 15:30:10', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(571, '5 % tax', '570', '', 2, '2020-05-14 15:32:22', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', '4', NULL, '', NULL),
(572, '5 % tax', '570', '', 1, '2020-05-14 15:37:18', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'out', '4', NULL, '', NULL),
(573, 'Sales Taxes', '170', '', 1, '2020-05-14 15:51:56', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(574, 'Sales Taxes (positive)', '573', '', 1, '2020-05-14 15:51:56', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, 'government_payment', NULL),
(575, 'Sales Taxes (negative)', '573', '', 1, '2020-05-14 15:51:56', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, 'government_payment', NULL),
(580, 'Tax payment', '170', 'for sales tax payment', 1, '2020-05-16 10:11:06', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(581, 'Tax payment (positive)', '580', 'for sales tax payment', 1, '2020-05-16 10:11:06', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, 'government_payment', NULL),
(582, 'Tax payment (negative)', '580', 'for sales tax payment', 1, '2020-05-16 10:11:06', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, 'government_payment', NULL),
(583, 'Taxes', '503', '', 1, '2020-05-16 10:30:28', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(584, 'Taxes', '583', '', 1, '2020-05-16 10:30:58', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(585, 'CS round amount', '3', '', 1, '2020-05-16 10:41:33', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(586, 'CS round amount (positive)', '585', '', 1, '2020-05-16 10:41:33', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, ' (positive)', NULL),
(587, 'CS round amount (negative)', '585', '', 1, '2020-05-16 10:41:33', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, ' (negative)', NULL),
(588, 'CB round amount', '43', '', 1, '2020-05-16 10:41:43', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(589, 'CB round amount (positive)', '588', '', 1, '2020-05-16 10:41:43', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, ' (positive)', NULL),
(590, 'CB round amount (negative)', '588', '', 1, '2020-05-16 10:41:43', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, ' (negative)', NULL);
INSERT INTO `map_sources` (`id`, `name`, `parent_id`, `comment`, `active`, `time`, `source_icon`, `source_type`, `negative`, `transaction_type`, `fixed`, `advance_type`, `category_id`, `dependency`, `additional_name`, `map_source_id`) VALUES
(591, 'CS vat collection', '3', '', 1, '2020-05-17 14:58:26', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(592, 'CS vat collection (positive)', '591', '', 1, '2020-05-17 14:58:26', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, 'sale_tax', NULL),
(593, 'CS vat collection (negative)', '591', '', 1, '2020-05-17 14:58:26', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, 'sale_tax', NULL),
(594, 'CB vat payment', '43', '', 1, '2020-05-17 18:06:11', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(595, 'CB vat collection (positive)', '594', '', 1, '2020-05-17 18:06:11', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, 'purchase_tax', NULL),
(596, 'CB vat collection (negative)', '594', '', 1, '2020-05-17 18:06:11', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, 'purchase_tax', NULL),
(598, 'Cash 2', '504', '', 1, '2020-05-20 12:23:38', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'bank_cash', '4', '010000000001700000000010000000001000000000000000000000000000000000', '', NULL),
(600, 'Self account w', '504', 'For any type user', 1, '2020-05-21 12:21:47', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'bank_cash', '4', '010000000001800000000010000000001000000000000000000000000000000000', '', NULL),
(601, 'Self account payment', '43', '', 1, '2020-05-21 12:36:12', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(602, 'Self account payment (positive)', '601', '', 1, '2020-05-21 12:36:12', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(603, 'Self account payment (negative)', '601', '', 1, '2020-05-21 12:36:12', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(604, 'Self account collection', '3', '', 1, '2020-05-21 12:36:38', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(605, 'Self account collection (positive)', '604', '', 1, '2020-05-21 12:36:38', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(606, 'Self account collection (negative)', '604', '', 1, '2020-05-21 12:36:38', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(607, 'Return round amount', '3', '', 1, '2020-05-22 10:36:25', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(608, 'Return round amount (positive)', '607', '', 1, '2020-05-22 10:36:25', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(609, 'Return round amount (negative)', '607', '', 1, '2020-05-22 10:36:25', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(610, 'Return round amount', '43', '', 1, '2020-05-22 10:37:14', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(611, 'Return round amount (positive)', '610', '', 1, '2020-05-22 10:37:14', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(612, 'Return round amount (negative)', '610', '', 1, '2020-05-22 10:37:14', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(614, 'Stock', '503', '', 1, '2020-05-27 12:20:34', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(617, 'CS stock item', '3', '', 1, '2020-05-27 17:48:18', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(618, 'CS stock item (positive)', '617', '', 1, '2020-05-27 17:48:18', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(619, 'CS stock item (negative)', '617', '', 1, '2020-05-27 17:48:18', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(620, 'CB stock item', '43', '', 1, '2020-05-27 17:48:30', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(621, 'CB stock item (positive)', '620', '', 1, '2020-05-27 17:48:30', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(622, 'CB stock item (negative)', '620', '', 1, '2020-05-27 17:48:30', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(623, 'Purchase', '490', '', 1, '2020-05-28 14:05:31', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(649, 'DN stock item', '43', '', 1, '2020-06-06 10:40:21', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(650, 'DN stock item (positive)', '649', '', 1, '2020-06-06 10:40:21', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(651, 'DN stock item (negative)', '649', '', 1, '2020-06-06 10:40:21', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(652, 'DT stock item', '43', '', 1, '2020-06-06 10:40:37', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(653, 'DT stock item (positive)', '652', '', 1, '2020-06-06 10:40:37', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(654, 'DT stock item (negative)', '652', '', 1, '2020-06-06 10:40:37', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(655, 'Distribution bill payment', '43', '', 1, '2020-06-06 11:27:44', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(656, 'Distribution bill payment (positive)', '655', '', 1, '2020-06-06 11:27:44', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(657, 'Distribution bill payment (negative)', '655', '', 1, '2020-06-06 11:27:44', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(658, 'Transfer bill payment', '43', '', 1, '2020-06-06 12:14:34', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(659, 'Transfer bill payment (positive)', '658', '', 1, '2020-06-06 12:14:34', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(660, 'Transfer bill payment (negative)', '658', '', 1, '2020-06-06 12:14:34', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(664, 'TB stock item', '43', '', 1, '2020-06-06 12:54:18', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(665, 'TB stock item (positive)', '664', '', 1, '2020-06-06 12:54:18', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(666, 'TB stock item (negative)', '664', '', 1, '2020-06-06 12:54:18', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(667, 'TDB stock item', '43', '', 1, '2020-06-06 12:54:27', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(668, 'TDB stock item (positive)', '667', '', 1, '2020-06-06 12:54:27', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(669, 'TDB stock item (negative)', '667', '', 1, '2020-06-06 12:54:27', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(670, 'TB transport cost', '43', '', 1, '2020-06-06 17:49:42', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(671, 'TB transport cost (positive)', '670', '', 1, '2020-06-06 17:49:42', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(672, 'TB transport cost (negative)', '670', '', 1, '2020-06-06 17:49:42', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(673, 'TDB transport cost', '43', '', 1, '2020-06-06 17:50:02', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(674, 'TDB transport cost (positive)', '673', '', 1, '2020-06-06 17:50:02', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(675, 'TDB transport cost (negative)', '673', '', 1, '2020-06-06 17:50:02', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(676, 'Manufacture', '0', '', 1, '2020-06-07 17:02:46', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(677, 'Raw materials stock', '676', '', 1, '2020-06-07 17:02:58', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(678, 'Raw materials stock (positive)', '677', '', 1, '2020-06-07 17:02:58', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(679, 'Raw materials stock (negative)', '677', '', 1, '2020-06-07 17:02:58', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(680, 'Raw materials', '676', '', 1, '2020-06-07 17:03:08', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(681, 'Raw materials (positive)', '680', '', 1, '2020-06-07 17:03:08', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(682, 'Raw materials (negative)', '680', '', 1, '2020-06-07 17:03:08', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(683, 'Finished goods stock', '676', '', 1, '2020-06-07 17:03:17', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(684, 'Finished goods stock (positive)', '683', '', 1, '2020-06-07 17:03:17', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(685, 'Finished goods stock (negative)', '683', '', 1, '2020-06-07 17:03:17', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(686, 'Finished goods', '676', '', 1, '2020-06-07 17:03:24', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(687, 'Finished goods (positive)', '686', '', 1, '2020-06-07 17:03:24', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(688, 'Finished goods (negative)', '686', '', 1, '2020-06-07 17:03:24', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(689, 'SMS', '497', '', 1, '2020-06-09 11:13:17', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(690, 'SMS', '689', '', 1, '2020-06-09 11:13:33', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(691, 'Send sms', '229', '', 1, '2020-06-09 11:49:07', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(692, 'Send sms (positive)', '691', '', 1, '2020-06-09 11:49:07', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(693, 'Send sms (negative)', '691', '', 1, '2020-06-09 11:49:07', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(694, 'Bkash', '504', '', 1, '2020-06-09 13:03:10', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'bank_cash', '4', '010000000001900000000010000000001000000000000000000000000000000000', '', NULL),
(695, 'Service income', '514', '', 1, '2020-06-09 21:13:59', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, NULL, '4', NULL, '', NULL),
(696, 'Bike servicing', '695', '', 1, '2020-06-09 21:15:24', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', '4', NULL, '', NULL),
(697, 'Car servicing', '695', '', 1, '2020-06-09 21:15:35', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', '4', NULL, '', NULL),
(698, 'Rent', '519', '', 1, '2020-06-10 11:31:05', '<i class=\"material-icons\">play_arrow</i>', 'account', '0', '', 0, 'in', '4', NULL, '', NULL),
(726, 'Customer vendor item', '0', '', 1, '2020-07-05 18:50:50', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(727, 'Stock increment', '726', '', 1, '2020-07-05 18:51:07', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(728, 'Stock increment (positive)', '727', '', 1, '2020-07-05 18:51:07', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(729, 'Stock increment (negative)', '727', '', 1, '2020-07-05 18:51:07', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(730, 'Amount', '726', '', 1, '2020-07-05 18:51:15', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(731, 'Amount (positive)', '730', '', 1, '2020-07-05 18:51:15', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(732, 'Amount (negative)', '730', '', 1, '2020-07-05 18:51:15', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(734, 'Recognition', '0', '', 1, '2020-07-07 08:00:29', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(735, 'Recognition quantity', '734', '', 1, '2020-07-07 08:00:42', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(736, 'Recognition quantity (positive)', '735', '', 1, '2020-07-07 08:00:42', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(737, 'Recognition quantity (negative)', '735', '', 1, '2020-07-07 08:00:42', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(738, 'Recognition extra quantity', '734', '', 1, '2020-07-07 08:00:52', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(739, 'Recognition extra quantity (positive)', '738', '', 1, '2020-07-07 08:00:52', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(740, 'Recognition extra quantity (negative)', '738', '', 1, '2020-07-07 08:00:52', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(741, 'Amount', '734', '', 1, '2020-07-07 08:01:00', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(742, 'Amount (positive)', '741', '', 1, '2020-07-07 08:01:00', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(743, 'Amount (negative)', '741', '', 1, '2020-07-07 08:01:00', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(957, 'Damage stock', '43', '', 1, '2020-07-12 23:20:48', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(958, 'Damage stock (positive)', '957', '', 1, '2020-07-12 23:20:48', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(959, 'Damage stock (negative)', '957', '', 1, '2020-07-12 23:20:48', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(960, 'Stock recognition quantity', '734', 'for stock in', 1, '2020-07-12 23:21:29', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(961, 'Stock recognition quantity (positive)', '960', '', 1, '2020-07-12 23:21:29', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(962, 'Stock recognition quantity (negative)', '960', '', 1, '2020-07-12 23:21:29', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(964, 'Stock out recognition quantity', '734', 'for stock out', 1, '2020-07-13 14:18:22', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(965, 'Stock out recognition quantity (positive)', '964', '', 1, '2020-07-13 14:18:22', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(966, 'Stock out recognition quantity (negative)', '964', '', 1, '2020-07-13 14:18:22', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(969, 'Return stock item', '3', '', 1, '2020-07-15 21:17:13', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(970, 'Return stock item (positive)', '969', '', 1, '2020-07-15 21:17:13', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(971, 'Return stock item (negative)', '969', '', 1, '2020-07-15 21:17:13', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(972, 'Return stock item', '43', '', 1, '2020-07-15 21:17:27', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(973, 'Return stock item (positive)', '972', '', 1, '2020-07-15 21:17:27', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(974, 'Return stock item (negative)', '972', '', 1, '2020-07-15 21:17:27', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(1392, 'Delivery change balance', '3', '', 1, '2020-07-28 18:17:48', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(1393, 'Delivery change balance (positive)', '1392', '', 1, '2020-07-28 18:17:48', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(1394, 'Delivery change balance (negative)', '1392', '', 1, '2020-07-28 18:17:48', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(1395, 'Delivery change item', '3', '', 1, '2020-07-28 18:17:58', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(1396, 'Delivery change item (positive)', '1395', '', 1, '2020-07-28 18:17:58', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(1397, 'Delivery change item (negative)', '1395', '', 1, '2020-07-28 18:17:58', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(1398, 'Delivery change new item', '3', '', 1, '2020-07-28 18:18:08', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(1399, 'Delivery change new item (positive)', '1398', '', 1, '2020-07-28 18:18:08', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(1400, 'Delivery change new item (negative)', '1398', '', 1, '2020-07-28 18:18:08', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(1401, 'Delivery change stock item', '3', '', 1, '2020-07-28 18:18:17', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(1402, 'Delivery change stock item (positive)', '1401', '', 1, '2020-07-28 18:18:17', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(1403, 'Delivery change stock item (negative)', '1401', '', 1, '2020-07-28 18:18:17', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL),
(1404, 'Delivery change stock new item', '3', '', 1, '2020-07-28 18:18:28', '<i class=\"material-icons\">play_arrow</i>', 'document', '0', '', 0, NULL, '0', NULL, '', NULL),
(1405, 'Delivery change stock new item (positive)', '1404', '', 1, '2020-07-28 18:18:28', '<i class=\"material-icons\">assignment_return</i>', 'document', '0', 'credit', 0, NULL, '0', NULL, '', NULL),
(1406, 'Delivery change stock new item (negative)', '1404', '', 1, '2020-07-28 18:18:28', '<i class=\"material-icons\">assignment_returned</i>', 'document', '0', 'debit', 0, NULL, '0', NULL, '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `type` varchar(250) DEFAULT NULL,
  `sender_id` varchar(250) DEFAULT NULL,
  `user_id` varchar(250) DEFAULT NULL COMMENT 'as a receiver ',
  `short_message` text,
  `message` text,
  `read_status` int(11) NOT NULL,
  `branch_id` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `otp_tokens`
--

CREATE TABLE `otp_tokens` (
  `id` int(11) NOT NULL,
  `category` varchar(250) DEFAULT NULL,
  `token` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `expire` datetime NOT NULL,
  `mobile` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `page_videos`
--

CREATE TABLE `page_videos` (
  `id` int(11) NOT NULL,
  `page` varchar(250) DEFAULT NULL,
  `source_key` text NOT NULL,
  `category` text NOT NULL,
  `title` text NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `request_row_id` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `payment_requests`
--

CREATE TABLE `payment_requests` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `bank_id` varchar(250) DEFAULT NULL,
  `amount` double NOT NULL,
  `check_date` date NOT NULL,
  `transaction_number` varchar(250) DEFAULT NULL,
  `note` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `payment_mode` varchar(250) DEFAULT NULL,
  `to_bank_id` varchar(250) DEFAULT NULL,
  `reconciliation_payment` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `price_plans`
--

CREATE TABLE `price_plans` (
  `id` int(11) NOT NULL,
  `name` text,
  `rate` varchar(250) DEFAULT NULL,
  `label` varchar(250) DEFAULT NULL,
  `default_amount` double NOT NULL,
  `required` int(11) NOT NULL,
  `charge_from` double NOT NULL,
  `range_option` int(11) NOT NULL,
  `min` double NOT NULL,
  `max` double NOT NULL,
  `start_from` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `price_plans`
--

INSERT INTO `price_plans` (`id`, `name`, `rate`, `label`, `default_amount`, `required`, `charge_from`, `range_option`, `min`, `max`, `start_from`, `time`, `active`) VALUES
(1, 'Business Address', '2', 'branch', 1, 1, 2, 1, 1, 10, 5, '2020-06-14 16:08:36', 1);

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `id` int(11) NOT NULL,
  `user_id` varchar(70) DEFAULT NULL,
  `member_id` varchar(250) NOT NULL DEFAULT '',
  `mobile` varchar(15) NOT NULL DEFAULT '',
  `email` varchar(250) NOT NULL DEFAULT '',
  `password` varchar(250) NOT NULL DEFAULT '',
  `type` varchar(50) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `qna`
--

CREATE TABLE `qna` (
  `id` int(11) NOT NULL,
  `question` text,
  `answer` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `qna`
--

INSERT INTO `qna` (`id`, `question`, `answer`, `active`, `time`) VALUES
(1, 'CAN I SWITCH PLANS?', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.', 1, '2019-10-16 09:49:14'),
(2, 'DO YOU SELL DOMAINS?', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.', 1, '2019-10-16 09:50:20');

-- --------------------------------------------------------

--
-- Table structure for table `raw_items`
--

CREATE TABLE `raw_items` (
  `id` int(11) NOT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `item_code` varchar(250) DEFAULT NULL,
  `item_name` varchar(250) DEFAULT NULL,
  `price` double NOT NULL,
  `image` text NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `receipts`
--

CREATE TABLE `receipts` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `receiver_id` varchar(250) DEFAULT NULL,
  `net_payable_amount` int(11) NOT NULL,
  `total_paid_amount` double NOT NULL,
  `issue_date` date NOT NULL,
  `note` text NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `payment_modes` text NOT NULL,
  `bank_reconciliation` int(11) NOT NULL,
  `creator_id` varchar(250) NOT NULL,
  `image` text,
  `bank_reconciliation_type` varchar(250) DEFAULT NULL,
  `user_balance_adjustment` int(11) NOT NULL COMMENT 'for confirmation of advance payment/collection procedure',
  `user_balance_adjustment_type` varchar(250) DEFAULT NULL COMMENT 'for withdrawl/retun back/money back',
  `closing_balance_receipt` int(11) NOT NULL COMMENT 'This receipt for specialy for money back/return back dependency',
  `dependency` varchar(250) DEFAULT NULL COMMENT 'specialy for invoice/bill return delete record'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `receipt_items`
--

CREATE TABLE `receipt_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `account_id` varchar(250) DEFAULT NULL,
  `source` varchar(250) DEFAULT NULL COMMENT 'document source name',
  `amount` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `recognition_slips`
--

CREATE TABLE `recognition_slips` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `document_row_id_of` varchar(250) DEFAULT NULL,
  `ware_house_id` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `creator` varchar(250) DEFAULT NULL,
  `note` text,
  `memo_number` varchar(250) DEFAULT NULL,
  `issue_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `recognition_slip_items`
--

CREATE TABLE `recognition_slip_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `recognition_slip_item_adjustments`
--

CREATE TABLE `recognition_slip_item_adjustments` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `referral_bonus_records`
--

CREATE TABLE `referral_bonus_records` (
  `id` int(11) NOT NULL,
  `referrer` varchar(250) DEFAULT NULL,
  `referral_user` varchar(250) DEFAULT NULL,
  `payment_document_row_id` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `referrer_tokens`
--

CREATE TABLE `referrer_tokens` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `token` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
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
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `routed_history`
--

CREATE TABLE `routed_history` (
  `id` int(11) NOT NULL,
  `page` text NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `routed_history`
--

INSERT INTO `routed_history` (`id`, `page`, `user_id`, `time`, `active`) VALUES
(1, 'initiate', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 16:26:06', 1),
(2, 'invoice/cash_sale', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 16:26:12', 1),
(3, 'invoice/cash_sale', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 16:51:25', 1),
(4, 'handlers/admin', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 16:51:57', 1),
(5, 'handlers/admin', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 16:52:02', 1),
(6, 'add-controller/admin', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 16:52:08', 1),
(7, 'add-controller/admin', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 20:37:39', 1),
(8, 'add-controller/admin', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 20:39:16', 1),
(9, 'handlers/system_designer', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 21:04:09', 1),
(10, 'add-controller/system_designer', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 21:04:11', 1),
(11, 'customers', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 21:05:42', 1),
(12, 'add-customer', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 21:05:53', 1),
(13, 'add-vendor', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 21:08:16', 1),
(14, 'handlers/admin', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 21:09:56', 1),
(15, 'add-controller/admin', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 21:10:02', 1),
(16, 'vendors', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 21:36:32', 1),
(17, 'add-vendor', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 21:36:37', 1),
(18, 'handlers/admin', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 21:37:41', 1),
(19, 'add-controller/admin', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 21:37:42', 1),
(20, 'initiate', '000000000000100000000000000000000000000000000000000000000000000000', '2021-07-08 21:38:16', 1);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `receiver_id` varchar(250) DEFAULT NULL,
  `net_payable_amount` double NOT NULL,
  `total_paid_amount` double NOT NULL,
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
  `notify_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `service_items`
--

CREATE TABLE `service_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `account_id` varchar(250) DEFAULT NULL,
  `source` varchar(250) DEFAULT NULL COMMENT 'document source name',
  `amount` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `type` varchar(250) DEFAULT NULL,
  `type_option` varchar(250) DEFAULT NULL,
  `value` text,
  `user_row_id` varchar(250) DEFAULT NULL,
  `device` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `source` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `type`, `type_option`, `value`, `user_row_id`, `device`, `time`, `source`) VALUES
(2, 'software_multiple_branch', '', '1', '', '', '2019-09-22 13:54:44', ''),
(4, 'software_invoice_bill_options', '', '{\"vat\":0,\"commission\":0,\"labor_cost\":0,\"special_item\":0,\"transport\":0}', '', '', '2019-09-22 18:59:21', ''),
(5, 'software_service', '', '1', '', '', '2019-09-22 19:05:19', ''),
(6, 'software_required_documents', '', '{\"cash_sale\":1,\"sale_return\":1,\"cash_bill\":1,\"bill_return\":1,\"distribution_bill\":1,\"transfer_bill\":1,\"receipt\":1,\"service\":1}', '', '', '2019-09-22 22:20:26', ''),
(10, 'software_document_authorization', '', '{\"cash_sale\":0,\"sale_return\":0,\"cash_bill\":0,\"bill_return\":0,\"distribution_bill\":0,\"transfer_bill\":0,\"collection\":0,\"payment\":0,\"service\":0}', '', '', '2019-09-23 12:06:49', ''),
(13, 'software_about_page_seo', '', '{\"title\":\"Heeshab software for business\",\"content\":\"specific content not ready at this time.\",\"keywords\":\"heeshab,software,others\",\"image\":\"media\\/images\\/2019\\/10\\/07\\/about_page_seo5d9b32ce345ae.jpg\"}', '', '', '2019-10-02 09:19:01', ''),
(14, 'software_about_page_rsc', '', '{\"first_line\":\"\\u0995\\u09cd\\u09b7\\u09c1\\u09a6\\u09cd\\u09b0 \\u0993 \\u09ae\\u09be\\u099d\\u09be\\u09b0\\u09bf \\u09aa\\u09cd\\u09b0\\u09a4\\u09bf\\u09b7\\u09cd\\u09a0\\u09be\\u09a8\\u09c7\\u09b0 \",\"second_line\":\"\\u099c\\u09a8\\u09cd\\u09af \\u09b8\\u09ae\\u09cd\\u09aa\\u09c1\\u09b0\\u09cd\\u09a8 \\u09b8\\u09ab\\u09cd\\u099f\\u0993\\u09df\\u09cd\\u09af\\u09be\\u09b0\",\"third_line\":\"\\u0986\\u099c\\u09c0\\u09ac\\u09a8 \\u09ab\\u09cd\\u09b0\\u09bf \\u09ac\\u09cd\\u09af\\u09ac\\u09b9\\u09be\\u09b0 \\u0995\\u09b0\\u09c1\\u09a8\",\"third_line_icon\":\"help_outline\",\"third_line_icon_title\":\"Third line icon title\",\"fourth_line\":\"\\u0985\\u09cd\\u09af\\u09be\\u0995\\u09be\\u0989\\u09a8\\u09cd\\u099f\\u09bf\\u0982, \\u0987\\u09a8\\u09ad\\u09c7\\u09a8\\u09cd\\u099f\\u09b0\\u09c0, \\u09aa\\u09b8\",\"video_title\":\"\\u098f\\u0995 \\u09a8\\u099c\\u09b0\\u09c7\",\"video_link\":\"https:\\/\\/www.youtube.com\\/embed\\/6NC_ODHu5jg\"}', '', '', '2019-10-02 10:14:52', ''),
(15, 'software_about_page_attention', '', '{\"big_size\":\"\\u09ab\\u09cd\\u09b0\\u09bf \\u09af\\u09be\\u099a\\u09be\\u0987 \\u0995\\u09b0\\u09c1\\u09a8 \\u0964 \\u09a4\\u09be\\u09b0\\u09aa\\u09b0 \\u09ae\\u09a8\\u09cd\\u09a4\\u09ac\\u09cd\\u09af \\u0995\\u09b0\\u09c1\\u09a8 \\u0964 \",\"small_size\":\"\\u0995\\u09b2 +88(013123456)-52-53\"}', '', '', '2019-10-02 10:54:31', ''),
(70, 'software_about_page_banner_bg', '', 'media/images/2020/06/16/about_page_banner_bg5ee82b3e3a22d.png', '', '', '2019-10-07 19:05:58', ''),
(71, 'software_about_page_socials', '', '{\"facebook\":\"http:\\/\\/facebook.com\\/noyonmondol.bd\",\"twitter\":\"\",\"linkedin\":\"\",\"youtube\":\"youtbe\"}', '', '', '2019-10-07 21:11:49', ''),
(72, 'software_about_page_footer_links', '', '{\"link_1\":{\"name\":\"About\",\"link\":\"about.com\"},\"link_2\":{\"name\":\"Contact us\",\"link\":\"sdf\"},\"link_3\":{\"name\":\"Support\",\"link\":\"\"},\"link_4\":{\"name\":\"\",\"link\":\"\"}}', '', '', '2019-10-07 21:45:50', ''),
(73, 'software_about_page_script', '', '<script></script>', '', '', '2019-10-07 22:48:42', ''),
(74, 'software_pos', '', '0', '', '', '2019-10-14 20:35:00', ''),
(75, 'software_pos_print_notes', '', '[]', '', '', '2019-10-14 20:38:02', ''),
(76, 'software_logo', '', 'media/images/2020/07/08/software_logo5f057d998756d.png', '', '', '2019-10-15 09:23:00', ''),
(77, 'software_pos_print_logo', '', '{\"logo_switch\":\"0\",\"image\":\"media\\/images\\/2019\\/10\\/16\\/Pos_print_logo5da6bf0cc514e.png\"}', '', '', '2019-10-15 14:50:33', ''),
(78, 'software_about_page_form_heading', '', 'à¦°à§‡à¦œà¦¿à¦¸à§à¦Ÿà§à¦°à§‡à¦¶à¦¨', '', '', '2019-10-16 06:32:50', ''),
(79, 'software_about_page_price_plan_heading', '', 'Price plan heading full', '', '', '2019-10-22 12:35:45', ''),
(81, 'software_about_page_default_price_plan', '', '3', '', '', '2019-10-22 16:12:25', ''),
(82, 'software_about_page_faq_image', '', 'media/images/2019/10/22/about_page_faq_image5daedbcce98bc.png', '', '', '2019-10-22 16:37:01', ''),
(84, 'software_offline', '', '{\"customer_limit\":\"200\",\"invoice_limit\":\"300\",\"active\":0}', '', '', '2019-11-22 12:29:35', ''),
(97, 'software_https', '', '0', '', '', '2019-12-10 06:25:12', ''),
(131, 'software_accounts_map', '', '5', '', '', '2019-12-12 10:35:36', ''),
(163, 'software_cash_equivalent_accounts_heads', '', '422,430', '', '', '2020-02-06 12:12:00', ''),
(194, 'software_balance_sheet_template', '', '[{\"parent\":\"assets\",\"bank_and_cash\":[\"557\",\"516\"]},{\"parent\":\"assets\",\"other_current\":[]},{\"parent\":\"assets\",\"long_term\":[]},{\"parent\":\"liabilities\",\"current\":[]},{\"parent\":\"liabilities\",\"long_term\":[]},{\"parent\":\"equity\",\"other\":[]},{\"parent\":\"equity\",\"retained_earnings\":[]}]', '', '', '2020-05-09 11:51:08', ''),
(195, 'software_cash_flow_template', '', '[{\"parent\":\"operating_activities\",\"sales\":[\"516\"]},{\"parent\":\"operating_activities\",\"purchases\":[\"569\"]},{\"parent\":\"operating_activities\",\"inventory\":[\"509\"]},{\"parent\":\"operating_activities\",\"payroll\":[],\"flow_type\":\"out\"},{\"parent\":\"operating_activities\",\"sales_taxes\":[],\"flow_type\":\"in\"},{\"parent\":\"operating_activities\",\"other\":[],\"flow_type\":\"in\"},{\"parent\":\"investing_activities\",\"property,_plant,_equipment\":[\"524\"]},{\"parent\":\"investing_activities\",\"other\":[],\"flow_type\":\"out\"},{\"parent\":\"financing_activities\",\"loans_and_lines_of_credit\":[],\"flow_type\":\"in\"},{\"parent\":\"financing_activities\",\"owners_and_shareholders\":[],\"flow_type\":\"in\"},{\"parent\":\"financing_activities\",\"other\":[],\"flow_type\":\"in\"}]', '', '', '2020-05-12 12:23:41', ''),
(275, 'software_host_manager', '', 'vesta', '', '', '2020-06-08 05:07:57', ''),
(506, 'software_about_page_custom_price_logo', '', 'media/images/2020/06/21/about_page_custom_price_logo5eef71608e677.jpg', '', '', '2020-06-21 20:35:25', ''),
(516, 'software_title', '', 'Royal Gold ERP- digitCare', '', '', '2020-07-07 23:46:54', ''),
(517, 'software_currency', '', 'à§³', '', '', '2020-07-07 23:47:22', ''),
(518, 'software_company_name', '', 'Royal Gold Pvt. Ltd.', '', '', '2020-07-07 23:50:01', ''),
(519, 'software_login_banner', '', 'media/images/2020/07/10/software_login_banner5f082dc12ef2e.jpg', '', '', '2020-07-07 23:54:26', ''),
(520, 'software_recurring_service', '', '0', '', '', '2020-07-07 23:56:39', ''),
(521, 'software_favicon', '', 'media/images/2020/07/08/software_favicon5f05810aec0cc.png', '', '', '2020-07-08 14:17:14', ''),
(522, 'software_construction_mode', '', '{\"date\":\"2021-04-01\",\"time\":\"22:00\",\"active\":0}', '', '', '2020-08-30 19:06:34', ''),
(523, 'software_time_format', '', 'd m Y ', '', '', '2020-12-26 21:59:10', '');

-- --------------------------------------------------------

--
-- Table structure for table `show_rooms`
--

CREATE TABLE `show_rooms` (
  `id` int(11) NOT NULL,
  `show_room_id` varchar(250) DEFAULT NULL,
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
  `incharge_person` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `show_rooms`
--

INSERT INTO `show_rooms` (`id`, `show_room_id`, `member_id`, `name`, `contact_number`, `country`, `post_code`, `email`, `web_address`, `address`, `since`, `number_of_employee`, `banner`, `logo`, `time`, `active`, `recurring_service_cron_date`, `service_notification_cron_date`, `due_notification_cron_date`, `incharge_person`) VALUES
(1, '019000000000100000000130000000011000000000000000000000000000000000', 'SOR13111', 'Royal International (Shop 90)', '', '', '', '', '', 'Shop No.90, 27-32 Madan Pal Lane, Nawabpur, Dhaka -1100', '', '', 'media/images/2020/09/09/show_room_banner5f58d6bddc1a4.jpg', 'media/images/2020/08/31/show_room_logo5f4ce63e68526.png', '2020-07-12 21:49:51', 1, '0000-00-00', '0000-00-00', '0000-00-00', NULL),
(2, '019000000000100000000240000000017000000000000000000000000000000000', 'SOR24171', 'Royal International -98', '', '', '', '', '', '98, Madan Pal Lane, Nawabpur, Dhaka -1100', '', '', 'media/images/2020/07/15/show_room_banner5f0eac1deeeee.jpg', 'media/images/2020/10/21/show_room_logo5f8ffeeecaa59.png', '2020-07-13 22:55:34', 1, '0000-00-00', '0000-00-00', '0000-00-00', NULL),
(3, '019000000000100000000250000000019000000000000000000000000000000000', 'SOR25191', 'Royal Gold Pvt. Ltd. -15', '', '', '', '', '', '15 Modon Paul Lan, Nawabpur road, Dhaka-1100.', '', '', 'media/images/2020/07/14/show_room_banner5f0d9bb0c8bc4.jpg', 'media/images/2020/07/14/show_room_logo5f0d9ccc1be3d.jpg', '2020-07-14 17:48:39', 1, '0000-00-00', '0000-00-00', '0000-00-00', NULL),
(4, '019000000000200000000250000000019000000000000000000000000000000000', 'SOR25192', 'Chittagong Agro Machineries', '', '', '', '', '', '26 Modon Paul Lan, Nawabpur road, Dhaka-1100.', '', '', 'media/images/2020/07/14/show_room_banner5f0d9fcbe3edb.jpg', 'media/images/2020/08/26/show_room_logo5f4644eec7fb2.png', '2020-07-14 18:06:35', 1, '0000-00-00', '0000-00-00', '0000-00-00', NULL),
(5, '019000000000100000000270000000022000000000000000000000000000000000', 'SOR27221', 'Royal International - 27-32 ', '', '', '', '', '', 'Shop # 71, Muktijuddha Complex, 27-32 Madanpal Lane, Nawabpur, Dhaka-1100', '', '', 'media/images/2020/09/09/show_room_banner5f58d69f60da6.jpg', 'media/images/2020/08/31/show_room_logo5f4ce61924b24.png', '2020-07-15 10:04:27', 0, '0000-00-00', '0000-00-00', '0000-00-00', NULL),
(6, '019000000000200000000270000000022000000000000000000000000000000000', 'SOR27222', 'Parts Zone Showroom', '', '', '', '', '', '98 Modonpal Lane, Nawabpur, Dhaka-1100', '', '', 'static/app/assets/img/default/banner-long.jpg', 'media/images/2020/07/15/show_room_logo5f0eb76512172.jpg', '2020-07-15 10:17:07', 2, '0000-00-00', '0000-00-00', '0000-00-00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `show_room_users`
--

CREATE TABLE `show_room_users` (
  `id` int(11) NOT NULL,
  `show_room_id` varchar(250) DEFAULT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `show_room_users`
--

INSERT INTO `show_room_users` (`id`, `show_room_id`, `user_id`, `active`, `time`) VALUES
(5, '019000000000200000000250000000019000000000000000000000000000000000', '001000000001600000000270000000022000000000000000000000000000000000', 1, '2020-07-14 18:09:42'),
(6, '019000000000100000000250000000019000000000000000000000000000000000', '001000000000800000000270000000022000000000000000000000000000000000', 1, '2020-07-15 10:00:54'),
(7, '019000000000100000000240000000017000000000000000000000000000000000', '001000000000200000000270000000022000000000000000000000000000000000', 1, '2020-07-15 10:01:52'),
(8, '019000000000100000000130000000011000000000000000000000000000000000', '001000000001400000000270000000022000000000000000000000000000000000', 1, '2020-07-15 10:03:13'),
(10, '019000000000200000000270000000022000000000000000000000000000000000', '001000000001800000000270000000022000000000000000000000000000000000', 1, '2020-07-15 10:17:07'),
(17, '019000000000100000000240000000017000000000000000000000000000000000', '001000000000100000000270000000022000000000000000000000000000000000', 1, '2020-07-16 18:02:58'),
(18, '019000000000100000000240000000017000000000000000000000000000000000', '001000000000300000000270000000022000000000000000000000000000000000', 1, '2020-07-16 18:02:58'),
(19, '019000000000100000000240000000017000000000000000000000000000000000', '001000000000400000000270000000022000000000000000000000000000000000', 1, '2020-07-16 18:02:58'),
(20, '019000000000100000000240000000017000000000000000000000000000000000', '001000000000500000000270000000022000000000000000000000000000000000', 1, '2020-07-16 18:02:58'),
(21, '019000000000100000000240000000017000000000000000000000000000000000', '001000000000700000000270000000022000000000000000000000000000000000', 1, '2020-07-16 18:02:58'),
(22, '019000000000100000000250000000019000000000000000000000000000000000', '001000000000900000000270000000022000000000000000000000000000000000', 1, '2020-07-16 18:04:52'),
(23, '019000000000100000000250000000019000000000000000000000000000000000', '001000000001000000000270000000022000000000000000000000000000000000', 1, '2020-07-16 18:04:52'),
(24, '019000000000200000000250000000019000000000000000000000000000000000', '001000000001500000000270000000022000000000000000000000000000000000', 1, '2020-07-16 18:07:02'),
(25, '019000000000200000000250000000019000000000000000000000000000000000', '001000000001700000000270000000022000000000000000000000000000000000', 1, '2020-07-16 18:07:02'),
(26, '019000000000100000000240000000017000000000000000000000000000000000', '001000000000600000000270000000022000000000000000000000000000000000', 1, '2020-07-19 10:55:12'),
(30, '019000000000100000000270000000022000000000000000000000000000000000', '001000000000200000000180000000018000000000000000000000000000000000', 1, '2020-10-21 12:27:06'),
(31, '019000000000100000000240000000017000000000000000000000000000000000', '001000000001100000000270000000022000000000000000000000000000000000', 1, '2020-10-21 12:27:46'),
(32, '019000000000200000000250000000019000000000000000000000000000000000', '001000000001300000000270000000022000000000000000000000000000000000', 1, '2020-10-21 12:28:27'),
(33, '019000000000200000000250000000019000000000000000000000000000000000', '001000000001200000000270000000022000000000000000000000000000000000', 1, '2020-10-21 12:29:38');

-- --------------------------------------------------------

--
-- Table structure for table `sms_recharges`
--

CREATE TABLE `sms_recharges` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `receiver_id` varchar(250) DEFAULT NULL,
  `net_payable_amount` double NOT NULL,
  `total_paid_amount` double NOT NULL,
  `issue_date` date NOT NULL,
  `note` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `payment_modes` text,
  `bank_reconciliation` int(11) NOT NULL,
  `creator_id` varchar(250) DEFAULT NULL,
  `bank_reconciliation_type` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `sms_reports`
--

CREATE TABLE `sms_reports` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL,
  `amount` double NOT NULL,
  `rate_per_sms` double NOT NULL,
  `status` int(11) NOT NULL,
  `message` text NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `sms_id` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `special_items`
--

CREATE TABLE `special_items` (
  `id` int(11) NOT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `member_id` varchar(250) DEFAULT NULL,
  `name` text,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `units` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `sub_domains`
--

CREATE TABLE `sub_domains` (
  `id` int(11) NOT NULL,
  `sub_domain` varchar(250) DEFAULT NULL,
  `customer_id` varchar(250) DEFAULT NULL,
  `db_engine` varchar(250) DEFAULT NULL,
  `db_host` text,
  `db_name` varchar(250) DEFAULT NULL,
  `db_user_name` varchar(250) DEFAULT NULL,
  `db_password` varchar(250) DEFAULT NULL,
  `domain` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `support_images`
--

CREATE TABLE `support_images` (
  `id` int(11) NOT NULL,
  `support_id` varchar(250) DEFAULT NULL,
  `image` text,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `synced_from_offline`
--

CREATE TABLE `synced_from_offline` (
  `id` int(11) NOT NULL,
  `table_name` varchar(250) DEFAULT NULL,
  `device` varchar(250) DEFAULT NULL,
  `user_row_id` varchar(250) DEFAULT NULL,
  `synced_number` varchar(250) DEFAULT NULL,
  `data` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `system_designers`
--

CREATE TABLE `system_designers` (
  `id` int(11) NOT NULL,
  `user_id` varchar(70) NOT NULL DEFAULT '',
  `name` text NOT NULL,
  `second_contact` varchar(20) NOT NULL DEFAULT '',
  `joining_date` date NOT NULL,
  `basic_salary` double NOT NULL,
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
  `image` text NOT NULL,
  `login_schedule` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` int(11) NOT NULL,
  `tag` varchar(250) DEFAULT NULL,
  `type` varchar(250) DEFAULT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `tag`, `type`, `active`, `time`) VALUES
(1, 'Software tester', 'designation', 1, '0000-00-00 00:00:00'),
(2, 'o+', 'blood_group', 1, '0000-00-00 00:00:00'),
(7, 'Manager', 'designation', 1, '0000-00-00 00:00:00'),
(8, 'Deputy Manager', 'designation', 1, '0000-00-00 00:00:00'),
(9, 'Asst. Manager', 'designation', 1, '0000-00-00 00:00:00'),
(10, 'Sr.Executive', 'designation', 1, '0000-00-00 00:00:00'),
(338, 'GM Admin', 'designation', 1, '0000-00-00 00:00:00'),
(339, 'O-', 'blood_group', 1, '0000-00-00 00:00:00'),
(341, 'A+', 'blood_group', 1, '0000-00-00 00:00:00'),
(342, 'DGM', 'designation', 2, '0000-00-00 00:00:00'),
(343, 'AGM', 'designation', 1, '0000-00-00 00:00:00'),
(344, 'Sr. Manager', 'designation', 1, '0000-00-00 00:00:00'),
(345, 'Logistic Manager', 'designation', 1, '0000-00-00 00:00:00'),
(346, 'B+', 'blood_group', 1, '0000-00-00 00:00:00'),
(347, 'Executive', 'designation', 1, '0000-00-00 00:00:00'),
(348, 'Director', 'designation', 1, '0000-00-00 00:00:00'),
(349, 'O+', 'blood_group', 1, '0000-00-00 00:00:00'),
(350, 'Managing Director', 'designation', 1, '0000-00-00 00:00:00'),
(351, '', 'designation', 2, '0000-00-00 00:00:00'),
(352, 'Assistant Warehouse', 'designation', 1, '0000-00-00 00:00:00'),
(575, 'Jr. Executive', 'designation', 1, '0000-00-00 00:00:00'),
(682, 'Assistant', 'designation', 1, '0000-00-00 00:00:00'),
(699, 'GM', 'designation', 1, '0000-00-00 00:00:00'),
(700, ' Sales-Marketing', 'designation', 1, '0000-00-00 00:00:00'),
(701, ' Sales & Marketing', 'designation', 1, '0000-00-00 00:00:00'),
(706, ' Accounts', 'designation', 1, '0000-00-00 00:00:00'),
(707, ' Sales & Mkt.', 'designation', 1, '0000-00-00 00:00:00'),
(710, ' Sales & Markt.', 'designation', 1, '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` int(11) NOT NULL,
  `name` text,
  `email` varchar(250) DEFAULT NULL,
  `mobile` varchar(250) DEFAULT NULL,
  `designation` varchar(250) DEFAULT NULL,
  `image` text,
  `description` text NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `display_field` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`id`, `name`, `email`, `mobile`, `designation`, `image`, `description`, `active`, `time`, `display_field`) VALUES
(1, 'TEam member 1', 'mhnoyonmondol@gmil.com', '16381133302', '18', 'media/images/2019/10/02/team5d94c68ed5d5a.png', 'details', 2, '2019-10-02 21:47:26', NULL),
(2, 'TEam member 2', 'hasanmahadi889@gmil.com', '1770557082', '18', 'media/images/2019/10/02/team5d94d153c7ba2.jpg', '   explain', 1, '2019-10-02 21:50:46', 'mobile'),
(3, 'TEam member 3', 'hasanmahadi8891@gmail.com', '1936171991', '18', 'media/images/2019/10/02/team5d94d13575251.jpg', 'more and more', 2, '2019-10-02 22:32:53', NULL),
(4, 'TEam member 4', 'mhnoyonmondol@gmil.com', '1770557082', '18', 'media/images/2019/10/02/team5d94d311e162a.jpg', 'sdfsdf', 1, '2019-10-02 22:40:49', NULL),
(5, 'TEam member 5', 'mhnoyonmondol@gmil.com', '1770557082', '18', 'media/images/2019/10/02/team5d94d32f9db44.jpg', 'sdfsdf', 1, '2019-10-02 22:41:19', NULL),
(6, 'Teacher 6', 'hasanmahadi889@gmil.com', '1936171991', '18', 'media/images/2019/10/02/team5d94d3c68fe4a.jpg', 'sdfsd', 1, '2019-10-02 22:43:50', NULL),
(7, 'sdfdsf', 'hasanmahadi889@gmil.com', '1770557082', '18', 'media/images/2019/10/02/team5d94d42cf1e1f.jpg', 'sdf', 1, '2019-10-02 22:45:32', NULL),
(8, 'sdfdf', 'hasanmahadi889@gmil.com', '16381133302', '18', 'media/images/2019/10/02/team5d94d4b93fa77.jpg', '', 1, '2019-10-02 22:47:53', NULL),
(9, 'sdfdf', 'hasanmahadi889@gmil.com', 'sdfd', '18', 'media/images/2019/10/02/team5d94d4fb93517.jpg', '', 1, '2019-10-02 22:48:59', NULL),
(10, 'fsdf', 'sdf', 'sdf', '18', 'media/images/2019/10/02/team5d94d555e8bd4.jpg', '', 1, '2019-10-02 22:50:29', NULL),
(11, 'sadfd', 'hasanmahadi889@gmil.com', '16381133302', '18', 'media/images/2019/10/02/team5d94d61d437d3.jpg', '', 1, '2019-10-02 22:53:49', NULL),
(12, 'New born', 'hasanmahadi889@gmil.com', '1779282747', '19', 'media/images/2019/10/16/team5da67fbece0c7.jpg', 'html, css, javascript', 1, '2019-10-16 08:26:06', 'description');

-- --------------------------------------------------------

--
-- Table structure for table `transfer_bills`
--

CREATE TABLE `transfer_bills` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `document_row_id_of` varchar(250) DEFAULT NULL,
  `receiver_id` varchar(250) DEFAULT NULL,
  `total_transport_cost` double NOT NULL,
  `net_payable_amount` double NOT NULL,
  `issue_date` date NOT NULL,
  `round_amount` double NOT NULL,
  `total_paid_amount` double NOT NULL,
  `note` text NOT NULL,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL,
  `payment_modes` text NOT NULL,
  `bank_reconciliation` int(11) NOT NULL,
  `creator_id` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `transfer_bill_items`
--

CREATE TABLE `transfer_bill_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `rate` double NOT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `line_total` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `transfer_bill_transports`
--

CREATE TABLE `transfer_bill_transports` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `transport` varchar(250) DEFAULT NULL,
  `cost_type` varchar(250) DEFAULT NULL,
  `amount` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `transports`
--

CREATE TABLE `transports` (
  `id` int(11) NOT NULL,
  `transport_id` varchar(250) DEFAULT NULL,
  `member_id` varchar(250) DEFAULT NULL,
  `name` text,
  `number` varchar(250) DEFAULT NULL,
  `model` varchar(250) DEFAULT NULL,
  `driver` text,
  `description` text,
  `image` text,
  `active` int(11) NOT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `tree`
--

CREATE TABLE `tree` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `parent_id` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `undelivered_cancel_items`
--

CREATE TABLE `undelivered_cancel_items` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `item_id` varchar(250) DEFAULT NULL,
  `unit_id` varchar(250) DEFAULT NULL,
  `quantity` double NOT NULL,
  `flat_quantity` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `rate` double NOT NULL,
  `line_total` double NOT NULL,
  `remarks` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `undelivered_cancel_records`
--

CREATE TABLE `undelivered_cancel_records` (
  `id` int(11) NOT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `document_row_id_of` varchar(250) DEFAULT NULL,
  `grand_total` double NOT NULL,
  `net_payable_amount` double NOT NULL,
  `round_amount` double NOT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `creator` varchar(250) DEFAULT NULL,
  `note` text NOT NULL,
  `total_paid_amount` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `user_sales_records`
--

CREATE TABLE `user_sales_records` (
  `id` int(11) NOT NULL,
  `user_id` varchar(250) DEFAULT NULL,
  `document_row_id` varchar(250) DEFAULT NULL,
  `time` datetime NOT NULL,
  `active` int(11) NOT NULL,
  `show_room_id` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` int(11) NOT NULL,
  `user_id` varchar(70) NOT NULL DEFAULT '',
  `company_name` text NOT NULL,
  `company_bangla_name` text NOT NULL,
  `address` text NOT NULL,
  `contact_person` varchar(250) NOT NULL DEFAULT '',
  `second_contact` varchar(20) NOT NULL DEFAULT '',
  `active` int(11) NOT NULL,
  `image` text NOT NULL,
  `time` datetime NOT NULL,
  `vendor_type` varchar(100) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_page_videos`
--
ALTER TABLE `about_page_videos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `accesses`
--
ALTER TABLE `accesses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `type` (`type`);

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_id` (`document_id`),
  ADD KEY `source_id` (`source_id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `account_source` (`account_source`),
  ADD KEY `document_source` (`document_source`),
  ADD KEY `time` (`time`);

--
-- Indexes for table `accounts_categories`
--
ALTER TABLE `accounts_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `accounts_ending_balances`
--
ALTER TABLE `accounts_ending_balances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `source_id` (`source_id`),
  ADD KEY `account_id` (`account_id`),
  ADD KEY `time` (`time`);

--
-- Indexes for table `accounts_maps`
--
ALTER TABLE `accounts_maps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `account_information`
--
ALTER TABLE `account_information`
  ADD PRIMARY KEY (`id`),
  ADD KEY `source_id` (`source_id`);

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `time` (`time`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `affected_id` (`affected_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `analytics_last_updates`
--
ALTER TABLE `analytics_last_updates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `authorized_documents`
--
ALTER TABLE `authorized_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`);

--
-- Indexes for table `authorize_tokens`
--
ALTER TABLE `authorize_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `token` (`token`);

--
-- Indexes for table `bank_cashes`
--
ALTER TABLE `bank_cashes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bank_id` (`bank_id`),
  ADD KEY `source` (`source`);

--
-- Indexes for table `bank_cash_initial_amounts`
--
ALTER TABLE `bank_cash_initial_amounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bank_id` (`bank_id`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `branch_bank_cashes`
--
ALTER TABLE `branch_bank_cashes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indexes for table `branch_items`
--
ALTER TABLE `branch_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `branch_item_id` (`branch_item_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `branch_item_increments`
--
ALTER TABLE `branch_item_increments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `branch_item_id` (`branch_item_id`);

--
-- Indexes for table `business_categories`
--
ALTER TABLE `business_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `name` (`name`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `checked_documents`
--
ALTER TABLE `checked_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `controllers`
--
ALTER TABLE `controllers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `mobile` (`mobile`),
  ADD KEY `email` (`email`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `designation` (`designation`);

--
-- Indexes for table `cron_reports`
--
ALTER TABLE `cron_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cron_type` (`cron_type`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `customer_vendors`
--
ALTER TABLE `customer_vendors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `company_name` (`company_name`),
  ADD KEY `referrer` (`referrer`),
  ADD KEY `ware_house_type` (`ware_house_type`),
  ADD KEY `area` (`area`),
  ADD KEY `mobile` (`mobile`),
  ADD KEY `name` (`name`);

--
-- Indexes for table `customer_vendor_items`
--
ALTER TABLE `customer_vendor_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `customer_vendor_item_increments`
--
ALTER TABLE `customer_vendor_item_increments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_item_id` (`user_item_id`) USING BTREE,
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `custom_software_appointments`
--
ALTER TABLE `custom_software_appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mobile` (`mobile`);

--
-- Indexes for table `damage_outs`
--
ALTER TABLE `damage_outs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `creator` (`creator`);

--
-- Indexes for table `damage_out_items`
--
ALTER TABLE `damage_out_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `unit_id` (`unit_id`);

--
-- Indexes for table `deleted_invoice_bills`
--
ALTER TABLE `deleted_invoice_bills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `document_row_id_of` (`document_row_id_of`);

--
-- Indexes for table `delete_reasons`
--
ALTER TABLE `delete_reasons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `delivery_challans`
--
ALTER TABLE `delivery_challans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `document_row_id_of` (`document_row_id_of`),
  ADD KEY `creator` (`creator`),
  ADD KEY `issue_date` (`issue_date`);

--
-- Indexes for table `delivery_challan_items`
--
ALTER TABLE `delivery_challan_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `unit_id` (`unit_id`);

--
-- Indexes for table `delivery_changes`
--
ALTER TABLE `delivery_changes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `document_row_id_of` (`document_row_id_of`),
  ADD KEY `creator` (`creator`);

--
-- Indexes for table `delivery_change_items`
--
ALTER TABLE `delivery_change_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `delivery_change_new_items`
--
ALTER TABLE `delivery_change_new_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `unit_id` (`unit_id`);

--
-- Indexes for table `devices`
--
ALTER TABLE `devices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `ip` (`ip`),
  ADD KEY `type` (`type`);

--
-- Indexes for table `distribute_bills`
--
ALTER TABLE `distribute_bills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `document_row_id_of` (`document_row_id_of`);

--
-- Indexes for table `distribute_bill_items`
--
ALTER TABLE `distribute_bill_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_id` (`document_id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `type_option` (`type_option`),
  ADD KEY `time` (`time`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `document_base_stocks`
--
ALTER TABLE `document_base_stocks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `document_coordinators`
--
ALTER TABLE `document_coordinators`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `coordinator` (`coordinator`);

--
-- Indexes for table `document_helpers`
--
ALTER TABLE `document_helpers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `type` (`type`);

--
-- Indexes for table `draft_invoice_bills`
--
ALTER TABLE `draft_invoice_bills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `creator_id` (`creator_id`),
  ADD KEY `sales_coordinator` (`sales_coordinator`);

--
-- Indexes for table `draft_invoice_bill_items`
--
ALTER TABLE `draft_invoice_bill_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `unit_id` (`unit_id`);

--
-- Indexes for table `draft_recognition_slips`
--
ALTER TABLE `draft_recognition_slips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `document_row_id_of` (`document_row_id_of`),
  ADD KEY `ware_house_id` (`ware_house_id`),
  ADD KEY `creator` (`creator`);

--
-- Indexes for table `draft_recognition_slip_items`
--
ALTER TABLE `draft_recognition_slip_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `unit_id` (`unit_id`);

--
-- Indexes for table `dynamic_pages`
--
ALTER TABLE `dynamic_pages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `label` (`label`);

--
-- Indexes for table `dynamic_report_templates`
--
ALTER TABLE `dynamic_report_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gdns`
--
ALTER TABLE `gdns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`);

--
-- Indexes for table `gdn_items`
--
ALTER TABLE `gdn_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`);

--
-- Indexes for table `generated_accounts_ending_balances`
--
ALTER TABLE `generated_accounts_ending_balances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `source_id` (`source_id`),
  ADD KEY `account_id` (`account_id`),
  ADD KEY `time` (`time`);

--
-- Indexes for table `generated_stocks`
--
ALTER TABLE `generated_stocks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoice_bills`
--
ALTER TABLE `invoice_bills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `creator_id` (`creator_id`),
  ADD KEY `sales_coordinator` (`sales_coordinator`),
  ADD KEY `memo_number` (`memo_number`);

--
-- Indexes for table `invoice_bill_items`
--
ALTER TABLE `invoice_bill_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `unit_id` (`unit_id`);

--
-- Indexes for table `invoice_bill_item_adjustments`
--
ALTER TABLE `invoice_bill_item_adjustments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `invoice_bill_returns`
--
ALTER TABLE `invoice_bill_returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `document_row_id_of` (`document_row_id_of`),
  ADD KEY `creator` (`creator`),
  ADD KEY `support_document_row_id` (`support_document_row_id`),
  ADD KEY `return_coordinator` (`return_coordinator`);

--
-- Indexes for table `invoice_bill_return_items`
--
ALTER TABLE `invoice_bill_return_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `unit_id` (`unit_id`);

--
-- Indexes for table `invoice_bill_transports`
--
ALTER TABLE `invoice_bill_transports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `code` (`code`),
  ADD KEY `category` (`category`),
  ADD KEY `barcode` (`barcode`),
  ADD KEY `model_number` (`model_number`),
  ADD KEY `brand` (`brand`);

--
-- Indexes for table `item_bonus_quantities`
--
ALTER TABLE `item_bonus_quantities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `item_promotion_rules`
--
ALTER TABLE `item_promotion_rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `item_specifications`
--
ALTER TABLE `item_specifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `special_item_id` (`special_item_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `item_units`
--
ALTER TABLE `item_units`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `last_updates`
--
ALTER TABLE `last_updates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`),
  ADD KEY `option` (`type_option`),
  ADD KEY `user_id` (`user_row_id`),
  ADD KEY `source` (`source`);

--
-- Indexes for table `manufactures`
--
ALTER TABLE `manufactures`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`);

--
-- Indexes for table `manufacture_items`
--
ALTER TABLE `manufacture_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`);

--
-- Indexes for table `mapping`
--
ALTER TABLE `mapping`
  ADD PRIMARY KEY (`id`),
  ADD KEY `accounts_map` (`accounts_map`);

--
-- Indexes for table `map_sources`
--
ALTER TABLE `map_sources`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`),
  ADD KEY `source_type` (`source_type`),
  ADD KEY `category` (`category_id`),
  ADD KEY `map_source_id` (`map_source_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indexes for table `otp_tokens`
--
ALTER TABLE `otp_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `token` (`token`);

--
-- Indexes for table `page_videos`
--
ALTER TABLE `page_videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page` (`page`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `document_row_id` (`document_row_id`);

--
-- Indexes for table `payment_requests`
--
ALTER TABLE `payment_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `bank_id` (`bank_id`);

--
-- Indexes for table `price_plans`
--
ALTER TABLE `price_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `label` (`label`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `mobile` (`mobile`),
  ADD KEY `type` (`type`);

--
-- Indexes for table `qna`
--
ALTER TABLE `qna`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `raw_items`
--
ALTER TABLE `raw_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `item_code` (`item_code`);

--
-- Indexes for table `receipts`
--
ALTER TABLE `receipts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `dependency` (`dependency`);

--
-- Indexes for table `receipt_items`
--
ALTER TABLE `receipt_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recognition_slips`
--
ALTER TABLE `recognition_slips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `document_row_id_of` (`document_row_id_of`),
  ADD KEY `ware_house_id` (`ware_house_id`),
  ADD KEY `creator` (`creator`);

--
-- Indexes for table `recognition_slip_items`
--
ALTER TABLE `recognition_slip_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `unit_id` (`unit_id`);

--
-- Indexes for table `recognition_slip_item_adjustments`
--
ALTER TABLE `recognition_slip_item_adjustments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `unit_id` (`unit_id`);

--
-- Indexes for table `referral_bonus_records`
--
ALTER TABLE `referral_bonus_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `referrer` (`referrer`);

--
-- Indexes for table `referrer_tokens`
--
ALTER TABLE `referrer_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `token` (`token`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `creator_id` (`creator_id`);

--
-- Indexes for table `routed_history`
--
ALTER TABLE `routed_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `service_items`
--
ALTER TABLE `service_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`),
  ADD KEY `source` (`source`);

--
-- Indexes for table `show_rooms`
--
ALTER TABLE `show_rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `show_room_id` (`show_room_id`);

--
-- Indexes for table `show_room_users`
--
ALTER TABLE `show_room_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `show_room_id` (`user_id`);

--
-- Indexes for table `sms_recharges`
--
ALTER TABLE `sms_recharges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `sms_reports`
--
ALTER TABLE `sms_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `time` (`time`);

--
-- Indexes for table `special_items`
--
ALTER TABLE `special_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `sub_domains`
--
ALTER TABLE `sub_domains`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_domain` (`sub_domain`),
  ADD KEY `domain` (`domain`);

--
-- Indexes for table `support_images`
--
ALTER TABLE `support_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_id` (`support_id`);

--
-- Indexes for table `synced_from_offline`
--
ALTER TABLE `synced_from_offline`
  ADD PRIMARY KEY (`id`),
  ADD KEY `synced_number` (`synced_number`) USING BTREE;

--
-- Indexes for table `system_designers`
--
ALTER TABLE `system_designers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transfer_bills`
--
ALTER TABLE `transfer_bills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `document_row_id_of` (`document_row_id_of`),
  ADD KEY `creator_id` (`creator_id`);

--
-- Indexes for table `transfer_bill_items`
--
ALTER TABLE `transfer_bill_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `unit_id` (`unit_id`);

--
-- Indexes for table `transfer_bill_transports`
--
ALTER TABLE `transfer_bill_transports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`);

--
-- Indexes for table `transports`
--
ALTER TABLE `transports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transport_id` (`transport_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `tree`
--
ALTER TABLE `tree`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `undelivered_cancel_items`
--
ALTER TABLE `undelivered_cancel_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `unit_id` (`unit_id`);

--
-- Indexes for table `undelivered_cancel_records`
--
ALTER TABLE `undelivered_cancel_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `document_row_id_of` (`document_row_id_of`),
  ADD KEY `creator` (`creator`);

--
-- Indexes for table `user_sales_records`
--
ALTER TABLE `user_sales_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `document_row_id` (`document_row_id`),
  ADD KEY `show_room_id` (`show_room_id`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_page_videos`
--
ALTER TABLE `about_page_videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `accesses`
--
ALTER TABLE `accesses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `accounts_categories`
--
ALTER TABLE `accounts_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `accounts_ending_balances`
--
ALTER TABLE `accounts_ending_balances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `accounts_maps`
--
ALTER TABLE `accounts_maps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `account_information`
--
ALTER TABLE `account_information`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `analytics_last_updates`
--
ALTER TABLE `analytics_last_updates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `authorized_documents`
--
ALTER TABLE `authorized_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `authorize_tokens`
--
ALTER TABLE `authorize_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bank_cashes`
--
ALTER TABLE `bank_cashes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `bank_cash_initial_amounts`
--
ALTER TABLE `bank_cash_initial_amounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `branch_bank_cashes`
--
ALTER TABLE `branch_bank_cashes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `branch_items`
--
ALTER TABLE `branch_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `branch_item_increments`
--
ALTER TABLE `branch_item_increments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `business_categories`
--
ALTER TABLE `business_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `checked_documents`
--
ALTER TABLE `checked_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `controllers`
--
ALTER TABLE `controllers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `cron_reports`
--
ALTER TABLE `cron_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_vendors`
--
ALTER TABLE `customer_vendors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_vendor_items`
--
ALTER TABLE `customer_vendor_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_vendor_item_increments`
--
ALTER TABLE `customer_vendor_item_increments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `custom_software_appointments`
--
ALTER TABLE `custom_software_appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `damage_outs`
--
ALTER TABLE `damage_outs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `damage_out_items`
--
ALTER TABLE `damage_out_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `deleted_invoice_bills`
--
ALTER TABLE `deleted_invoice_bills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delete_reasons`
--
ALTER TABLE `delete_reasons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_challans`
--
ALTER TABLE `delivery_challans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_challan_items`
--
ALTER TABLE `delivery_challan_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_changes`
--
ALTER TABLE `delivery_changes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_change_items`
--
ALTER TABLE `delivery_change_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_change_new_items`
--
ALTER TABLE `delivery_change_new_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `devices`
--
ALTER TABLE `devices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=921;

--
-- AUTO_INCREMENT for table `distribute_bills`
--
ALTER TABLE `distribute_bills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `distribute_bill_items`
--
ALTER TABLE `distribute_bill_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `document_base_stocks`
--
ALTER TABLE `document_base_stocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `document_coordinators`
--
ALTER TABLE `document_coordinators`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `document_helpers`
--
ALTER TABLE `document_helpers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `draft_invoice_bills`
--
ALTER TABLE `draft_invoice_bills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `draft_invoice_bill_items`
--
ALTER TABLE `draft_invoice_bill_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `draft_recognition_slips`
--
ALTER TABLE `draft_recognition_slips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `draft_recognition_slip_items`
--
ALTER TABLE `draft_recognition_slip_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dynamic_pages`
--
ALTER TABLE `dynamic_pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dynamic_report_templates`
--
ALTER TABLE `dynamic_report_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `features`
--
ALTER TABLE `features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `gdns`
--
ALTER TABLE `gdns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gdn_items`
--
ALTER TABLE `gdn_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `generated_accounts_ending_balances`
--
ALTER TABLE `generated_accounts_ending_balances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `generated_stocks`
--
ALTER TABLE `generated_stocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_bills`
--
ALTER TABLE `invoice_bills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_bill_items`
--
ALTER TABLE `invoice_bill_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_bill_item_adjustments`
--
ALTER TABLE `invoice_bill_item_adjustments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_bill_returns`
--
ALTER TABLE `invoice_bill_returns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_bill_return_items`
--
ALTER TABLE `invoice_bill_return_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_bill_transports`
--
ALTER TABLE `invoice_bill_transports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_bonus_quantities`
--
ALTER TABLE `item_bonus_quantities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_promotion_rules`
--
ALTER TABLE `item_promotion_rules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_specifications`
--
ALTER TABLE `item_specifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_units`
--
ALTER TABLE `item_units`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `last_updates`
--
ALTER TABLE `last_updates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115786;

--
-- AUTO_INCREMENT for table `manufactures`
--
ALTER TABLE `manufactures`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `manufacture_items`
--
ALTER TABLE `manufacture_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mapping`
--
ALTER TABLE `mapping`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `map_sources`
--
ALTER TABLE `map_sources`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1407;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `otp_tokens`
--
ALTER TABLE `otp_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `page_videos`
--
ALTER TABLE `page_videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_requests`
--
ALTER TABLE `payment_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `price_plans`
--
ALTER TABLE `price_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `qna`
--
ALTER TABLE `qna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `raw_items`
--
ALTER TABLE `raw_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `receipts`
--
ALTER TABLE `receipts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `receipt_items`
--
ALTER TABLE `receipt_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `recognition_slips`
--
ALTER TABLE `recognition_slips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `recognition_slip_items`
--
ALTER TABLE `recognition_slip_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `recognition_slip_item_adjustments`
--
ALTER TABLE `recognition_slip_item_adjustments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `referral_bonus_records`
--
ALTER TABLE `referral_bonus_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `referrer_tokens`
--
ALTER TABLE `referrer_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `routed_history`
--
ALTER TABLE `routed_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `service_items`
--
ALTER TABLE `service_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=524;

--
-- AUTO_INCREMENT for table `show_rooms`
--
ALTER TABLE `show_rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `show_room_users`
--
ALTER TABLE `show_room_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `sms_recharges`
--
ALTER TABLE `sms_recharges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sms_reports`
--
ALTER TABLE `sms_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `special_items`
--
ALTER TABLE `special_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_domains`
--
ALTER TABLE `sub_domains`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `support_images`
--
ALTER TABLE `support_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `synced_from_offline`
--
ALTER TABLE `synced_from_offline`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `system_designers`
--
ALTER TABLE `system_designers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=711;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `transfer_bills`
--
ALTER TABLE `transfer_bills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transfer_bill_items`
--
ALTER TABLE `transfer_bill_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transfer_bill_transports`
--
ALTER TABLE `transfer_bill_transports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transports`
--
ALTER TABLE `transports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tree`
--
ALTER TABLE `tree`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `undelivered_cancel_items`
--
ALTER TABLE `undelivered_cancel_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `undelivered_cancel_records`
--
ALTER TABLE `undelivered_cancel_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_sales_records`
--
ALTER TABLE `user_sales_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
