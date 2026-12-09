-- Enable hotel room inventory/availability calendar (default when no StayingAPI configured)
-- Allows admins to mark dates as blocked, unavailable, booked_unpaid, or booked_paid per room

CREATE TABLE IF NOT EXISTS `hotels_blocks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `room_id` int(11) NOT NULL,
  `date_from` date NOT NULL,
  `date_to` date NOT NULL,
  `status` enum('available','blocked','booked_unpaid','booked_paid') NOT NULL DEFAULT 'blocked',
  `reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_hotels_blocks_dates` (`room_id`,`date_from`,`date_to`),
  CONSTRAINT `fk_hotels_blocks_room` FOREIGN KEY (`room_id`) REFERENCES `hotels_rooms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
