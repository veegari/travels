-- Add public property sale and rental listings.
-- Safe to run more than once; existing listings and user data are retained.

ALTER TABLE `modules`
  MODIFY COLUMN `type` enum('flights','hotels','tours','cars','visa','extra','properties') NOT NULL DEFAULT 'flights';

CREATE TABLE IF NOT EXISTS `properties` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `listing_type` enum('sale','rent') NOT NULL DEFAULT 'sale',
  `property_type` varchar(80) NOT NULL DEFAULT 'Apartment',
  `description` text DEFAULT NULL,
  `price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(10) NOT NULL DEFAULT 'USD',
  `rent_period` enum('day','week','month','year') DEFAULT NULL,
  `city` varchar(150) NOT NULL,
  `country` varchar(150) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `bedrooms` smallint(5) unsigned NOT NULL DEFAULT 0,
  `bathrooms` smallint(5) unsigned NOT NULL DEFAULT 0,
  `area` decimal(12,2) DEFAULT NULL,
  `area_unit` enum('sqm','sqft') NOT NULL DEFAULT 'sqm',
  `img` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `contact_name` varchar(150) DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(50) DEFAULT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `featured` enum('1','0') NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_properties_search` (`status`,`listing_type`,`city`),
  KEY `idx_properties_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `properties_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `property_id` int(11) NOT NULL,
  `img` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_properties_images_property_id` (`property_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `modules`
  (`name`, `active`, `type`, `status`, `c1`, `c2`, `c3`, `c4`, `c5`, `c6`, `dev_mode`, `payment_mode`, `currency`, `module_color`, `order`, `prn_type`)
SELECT
  'properties', '1', 'properties', '1', '', '', '', '', '', '', '0', '0', 'USD', '#0d6efd', 17, '0'
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM `modules` WHERE `name` = 'properties' AND `type` = 'properties'
);

UPDATE `users_roles`
SET `permissions` = JSON_SET(
  CASE
    WHEN JSON_VALID(`permissions`) AND JSON_TYPE(`permissions`) = 'OBJECT' THEN `permissions`
    ELSE JSON_OBJECT()
  END,
  '$.properties',
  JSON_OBJECT('page_access', '', 'add', '', 'edit', '', 'delete', '')
)
WHERE `type_name` IN ('Admin', 'Supplier')
  AND JSON_EXTRACT(`permissions`, '$.properties') IS NULL;

UPDATE `settings`
SET `version` = 'v9.2'
WHERE `id` = 1 AND `version` IN ('v9.0', 'v9.1');
