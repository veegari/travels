-- Add a separately managed nightly vacation-rental module.
-- Safe to run more than once; existing hotel and property data is retained.

ALTER TABLE `modules`
  MODIFY COLUMN `type` enum('flights','hotels','tours','cars','visa','extra','properties','vacation_rentals') NOT NULL DEFAULT 'flights';

CREATE TABLE IF NOT EXISTS `vacation_rentals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `property_type` varchar(80) NOT NULL DEFAULT 'Apartment',
  `description` text DEFAULT NULL,
  `nightly_rate` decimal(15,2) NOT NULL DEFAULT 0.00,
  `cleaning_fee` decimal(15,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(10) NOT NULL DEFAULT 'USD',
  `city` varchar(150) NOT NULL,
  `country` varchar(150) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `bedrooms` smallint(5) unsigned NOT NULL DEFAULT 0,
  `bathrooms` smallint(5) unsigned NOT NULL DEFAULT 0,
  `beds` smallint(5) unsigned NOT NULL DEFAULT 0,
  `max_guests` smallint(5) unsigned NOT NULL DEFAULT 1,
  `min_nights` smallint(5) unsigned NOT NULL DEFAULT 1,
  `checkin_time` varchar(20) DEFAULT NULL,
  `checkout_time` varchar(20) DEFAULT NULL,
  `amenities` text DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `contact_name` varchar(150) DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(50) DEFAULT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '0',
  `featured` enum('1','0') NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vacation_rentals_search` (`status`,`city`,`max_guests`),
  KEY `idx_vacation_rentals_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `vacation_rentals_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rental_id` int(11) NOT NULL,
  `img` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_vacation_rentals_images_rental_id` (`rental_id`),
  CONSTRAINT `fk_vacation_rentals_images_rental` FOREIGN KEY (`rental_id`) REFERENCES `vacation_rentals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `vacation_rentals_blocks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rental_id` int(11) NOT NULL,
  `date_from` date NOT NULL,
  `date_to` date NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_vacation_rentals_blocks_dates` (`rental_id`,`date_from`,`date_to`),
  CONSTRAINT `fk_vacation_rentals_blocks_rental` FOREIGN KEY (`rental_id`) REFERENCES `vacation_rentals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `vacation_rental_bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_ref` varchar(32) NOT NULL,
  `rental_id` int(11) NOT NULL,
  `owner_user_id` int(11) DEFAULT NULL,
  `guest_name` varchar(150) NOT NULL,
  `guest_email` varchar(255) NOT NULL,
  `guest_phone` varchar(50) DEFAULT NULL,
  `date_from` date NOT NULL,
  `date_to` date NOT NULL,
  `nights` smallint(5) unsigned NOT NULL,
  `guests` smallint(5) unsigned NOT NULL,
  `nightly_rate` decimal(15,2) NOT NULL,
  `cleaning_fee` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_price` decimal(15,2) NOT NULL,
  `currency` varchar(10) NOT NULL,
  `guest_message` text DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `hold_expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_vacation_rental_booking_ref` (`booking_ref`),
  KEY `idx_vacation_rental_bookings_dates` (`rental_id`,`status`,`date_from`,`date_to`),
  KEY `idx_vacation_rental_bookings_owner` (`owner_user_id`,`status`),
  CONSTRAINT `fk_vacation_rental_bookings_rental` FOREIGN KEY (`rental_id`) REFERENCES `vacation_rentals` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `modules`
  (`name`, `active`, `type`, `status`, `c1`, `c2`, `c3`, `c4`, `c5`, `c6`, `dev_mode`, `payment_mode`, `currency`, `module_color`, `order`, `prn_type`)
SELECT
  'vacation_rentals', '1', 'vacation_rentals', '1', '', '', '', '', '', '', '0', '0', 'USD', '#0d6efd', 18, '0'
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM `modules` WHERE `name` = 'vacation_rentals' AND `type` = 'vacation_rentals'
);

UPDATE `users_roles`
SET `permissions` = JSON_SET(
  CASE
    WHEN JSON_VALID(`permissions`) AND JSON_TYPE(`permissions`) = 'OBJECT' THEN `permissions`
    ELSE JSON_OBJECT()
  END,
  '$.vacation_rentals',
  JSON_OBJECT('page_access', '', 'add', '', 'edit', '', 'delete', '')
)
WHERE `type_name` IN ('Admin', 'Supplier')
  AND JSON_EXTRACT(`permissions`, '$.vacation_rentals') IS NULL;

UPDATE `settings`
SET `version` = 'v9.3'
WHERE `id` = 1 AND `version` = 'v9.2';
