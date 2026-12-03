-- Additive migration from the existing v9.0 database to the supplied v9.1 code.
-- Safe to run more than once; existing settings, bookings, users, and content are retained.

CREATE TABLE IF NOT EXISTS `cms_translations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page_id` int(11) NOT NULL,
  `post_title` varchar(225) DEFAULT NULL,
  `post_desc` text DEFAULT NULL,
  `language_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `rooms_amenties_fk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `room_id` int(11) NOT NULL,
  `amenity_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Columns added by the 9.1 application. Keep the upgrade additive so existing
-- customer and booking data remains intact.
ALTER TABLE `settings`
  ADD COLUMN IF NOT EXISTS `license_date` datetime DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `android_store` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `ios_store` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `smtp_host` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `smtp_port` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `smtp_username` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `smtp_password` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `smtp_security` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `smtp_sendername` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `default_email_service` varchar(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `show_apps` enum('1','0') NOT NULL DEFAULT '1';

ALTER TABLE `cars_bookings`
  ADD COLUMN IF NOT EXISTS `agent_fee` varchar(255) DEFAULT NULL;

ALTER TABLE `flights_bookings`
  ADD COLUMN IF NOT EXISTS `agent_fee` varchar(255) DEFAULT NULL;

ALTER TABLE `hotels_bookings`
  ADD COLUMN IF NOT EXISTS `agent_fee` varchar(255) DEFAULT NULL;

ALTER TABLE `payment_gateways`
  ADD COLUMN IF NOT EXISTS `currency` varchar(225) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `note` varchar(500) NOT NULL DEFAULT '';

ALTER TABLE `tours_bookings`
  ADD COLUMN IF NOT EXISTS `agent_fee` varchar(255) DEFAULT NULL;

INSERT IGNORE INTO `hotels_settings` (`id`, `setting_type`, `name`, `map_id`) VALUES
  (25, 'room_amenities', 'Hair Dryer', 0),
  (26, 'room_amenities', 'Decorated Room', 0),
  (27, 'room_amenities', 'Honeymoon Special', 0),
  (28, 'room_amenities', 'Premium Wifi', 0),
  (29, 'room_amenities', 'Automatic Windows', 0),
  (30, 'room_amenities', 'Luxury Suite', 0),
  (31, 'room_amenities', 'Fancy Walls', 0),
  (32, 'room_amenities', 'None Smoking', 0);

INSERT IGNORE INTO `rooms_amenties_fk` (`id`, `room_id`, `amenity_id`) VALUES
  (1, 16, 28),
  (2, 16, 29),
  (3, 17, 31),
  (4, 17, 32),
  (5, 9, 31),
  (6, 9, 25);

UPDATE `settings` SET `version` = 'v9.1' WHERE `id` = 1 AND `version` = 'v9.0';
