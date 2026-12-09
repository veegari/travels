-- Add accommodation categories and administrator-managed STO hotel rate contracts.

ALTER TABLE `hotels`
  ADD COLUMN IF NOT EXISTS `hotel_type_id` int(11) NOT NULL DEFAULT 1 AFTER `name`;

ALTER TABLE `hotels_images`
  ADD COLUMN IF NOT EXISTS `source_url` varchar(500) DEFAULT NULL AFTER `img`,
  ADD COLUMN IF NOT EXISTS `source_page` varchar(500) DEFAULT NULL AFTER `source_url`;

CREATE TABLE IF NOT EXISTS `hotel_rate_contracts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contract_name` varchar(190) NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `contract_year` smallint(5) unsigned NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'USD',
  `meal_plan` varchar(150) DEFAULT NULL,
  `taxes_included` enum('1','0') NOT NULL DEFAULT '0',
  `availability_terms` text DEFAULT NULL,
  `excluded_fees` text DEFAULT NULL,
  `child_policy` text DEFAULT NULL,
  `group_leader_policy` text DEFAULT NULL,
  `payment_terms` text DEFAULT NULL,
  `room_allocation_terms` text DEFAULT NULL,
  `cancellation_policy` text DEFAULT NULL,
  `other_terms` text DEFAULT NULL,
  `supplier_email` varchar(255) DEFAULT NULL,
  `supplier_phone` varchar(50) DEFAULT NULL,
  `supplier_website` varchar(255) DEFAULT NULL,
  `checkin_time` time DEFAULT NULL,
  `checkout_time` time DEFAULT NULL,
  `source_document` varchar(255) DEFAULT NULL,
  `status` enum('draft','active','expired') NOT NULL DEFAULT 'draft',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_hotel_rate_contract_name_year` (`contract_name`,`contract_year`),
  KEY `idx_hotel_rate_contracts_supplier` (`supplier_name`,`contract_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `hotel_contract_rates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contract_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `season_name` varchar(80) NOT NULL,
  `period_label` varchar(190) NOT NULL,
  `rate_label` varchar(100) NOT NULL,
  `rate_amount` decimal(12,2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'USD',
  `rate_unit` varchar(80) NOT NULL DEFAULT 'Per person per night',
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_hotel_contract_rate` (`contract_id`,`hotel_id`,`season_name`,`period_label`,`rate_label`),
  KEY `idx_hotel_contract_rates_hotel` (`hotel_id`,`contract_id`),
  CONSTRAINT `fk_hotel_contract_rates_contract` FOREIGN KEY (`contract_id`) REFERENCES `hotel_rate_contracts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `hotels_settings` (`setting_type`,`name`,`map_id`)
SELECT 'hotels_type', `types`.`name`, 0
FROM (
  SELECT 'Lodge' AS `name`
  UNION ALL SELECT 'Coffee Lodge'
  UNION ALL SELECT 'Safari Lodge'
  UNION ALL SELECT 'Camp'
  UNION ALL SELECT 'Safari Camp'
  UNION ALL SELECT 'Tented Camp'
  UNION ALL SELECT 'Resort'
  UNION ALL SELECT 'Guest House'
) AS `types`
WHERE NOT EXISTS (
  SELECT 1 FROM `hotels_settings` `existing`
  WHERE `existing`.`setting_type` = 'hotels_type'
    AND `existing`.`name` = `types`.`name`
);

INSERT INTO `locations` (`country`,`country_code`,`city`,`latitude`,`longitude`,`status`)
SELECT 'Tanzania','TZ',`places`.`city`,NULL,NULL,'1'
FROM (
  SELECT 'Karatu' AS `city`
  UNION ALL SELECT 'Ikoma'
  UNION ALL SELECT 'Serengeti'
  UNION ALL SELECT 'Ngorongoro'
) AS `places`
WHERE NOT EXISTS (
  SELECT 1 FROM `locations` `existing`
  WHERE `existing`.`country` = 'Tanzania'
    AND `existing`.`city` = `places`.`city`
);

INSERT INTO `hotel_rate_contracts` (
  `contract_name`,`supplier_name`,`contract_year`,`currency`,`meal_plan`,`taxes_included`,
  `availability_terms`,`excluded_fees`,`child_policy`,`group_leader_policy`,`payment_terms`,
  `room_allocation_terms`,`cancellation_policy`,`other_terms`,`supplier_email`,`supplier_phone`,
  `supplier_website`,`checkin_time`,`checkout_time`,`source_document`,`status`
)
SELECT
  '2027 Tanzania Wild Camps Rack Rates',
  'Tanzania Wild Camps',
  2027,
  'USD',
  'Full board: breakfast, lunch and dinner',
  '1',
  'Rates are subject to room availability.',
  'Camping fee (GRR): USD 59 per person per night, excluded from the quoted rates.',
  'Children aged 3-16 sharing with one fully paid adult: 50% of adult rate. Sharing with two fully paid adults: 35% of adult rate. Occupying their own room: 70% of adult rate. Maximum one child may share with two adults.',
  'One complimentary single place for a bona fide tour leader per 15 paying guests, maximum two per group, subject to availability and request at booking. Two tour leaders may share a twin room if required.',
  '50% deposit is required to confirm, subject to availability. The remaining 50% is due 30 days before arrival. Bookings made within 30 days require 100% payment. Rates are net and non-commissionable; bank charges are payable by the agent.',
  'Rooms are not blocked or allocated until the 50% advance payment is received.',
  'Written cancellation notice is required. 33-15 days before arrival: 50% fee; 14-3 days: 70%; 2 days or less and no-shows: 100%. Cancellation amounts are not refunded in cash; credit notes are issued. For itineraries using multiple properties, the first property arrival date determines the cancellation window.',
  'Rates are subject to change without prior notice. The signed contract template contains supplier liability terms; confirm any changes directly with the supplier.',
  'sales@wildcamps.com',
  '+255 655 451 003 / +255 784 451 000',
  'https://tanzaniawildcamps.com/',
  '11:00:00',
  '10:00:00',
  '2027 ZITA TANZANIA WILD CAMPS (RACK Rates) (1).pdf',
  'active'
WHERE NOT EXISTS (
  SELECT 1 FROM `hotel_rate_contracts`
  WHERE `contract_name` = '2027 Tanzania Wild Camps Rack Rates'
    AND `contract_year` = 2027
);

INSERT INTO `hotels` (
  `status`,`name`,`hotel_type_id`,`user_id`,`location`,`hotel_website`,`hotel_email`,`hotel_phone`,
  `currency`,`desc`,`policy`,`checkin`,`checkout`,`cancellation`,`booking_age_requirement`,`refundable`
)
SELECT '0',`properties`.`name`,
  (SELECT `id` FROM `hotels_settings` WHERE `setting_type`='hotels_type' AND `name`=`properties`.`hotel_type` LIMIT 1),
  '0',`properties`.`location`,`properties`.`website`,'sales@wildcamps.com',
  '+255 655 451 003','USD',`properties`.`description`,
  'STO contract only. Confirm current availability and terms with Tanzania Wild Camps.',
  '11:00:00','10:00:00','',0,'0'
FROM (
  SELECT 'High View Hotel - Karatu' AS `name`, 'Hotel' AS `hotel_type`, 'Karatu' AS `location`,
    'https://tanzaniawildcamps.com/highview-hotel-karatu-best-stay-near-ngorongoro/' AS `website`,
    '<p>Highview Hotel sits above Karatu within a coffee plantation. It offers 41 en-suite rooms, a restaurant, lounge and bar, a swimming pool and spa, with access to Ngorongoro Crater, Lake Manyara and Lake Eyasi.</p>' AS `description`
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Coffee Lodge','Karatu',
    'https://tanzaniawildcamps.com/highview-coffee-lodge-karatu-eco-lodge-near-ngorongoro/',
    '<p>Set among coffee bushes on the Highview Hotel grounds, this quiet lodge offers cottage accommodation with private verandas. Guests can also use the main hotel facilities, including the swimming pool, restaurant, lounge and spa.</p>'
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Lodge','Karatu',
    'https://tanzaniawildcamps.com/sunset-village-lodge-karatu-tranquil-stay-near-ngorongoro/',
    '<p>Located on the Highview grounds, this boutique lodge has 10 safari-style bungalows with verandas, an outdoor swimming pool, a poolside bar and a central restaurant. It is a Karatu base for northern Tanzania safaris.</p>'
  UNION ALL SELECT 'Ikoma Wild Camp','Tented Camp','Ikoma',
    'https://tanzaniawildcamps.com/ikoma-wild-camp-serengeti-ecosystem-safari-experience/',
    '<p>Set between rocky kopjes in the western Serengeti ecosystem near Fort Ikoma and the Grumeti River, the camp has 10 bandas and 15 en-suite tents, a restaurant and swimming pool, with game drives and guided walks available.</p>'
  UNION ALL SELECT 'Serengeti Safari Lodge','Safari Lodge','Serengeti',
    'https://tanzaniawildcamps.com/serengeti-safari-lodge-luxury-safari-in-central-serengeti/',
    '<p>Located in the Seronera area of Central Serengeti, this lodge has 15 self-contained tents with private showers and toilets, plus a restaurant and lounge for guests after game drives.</p>'
  UNION ALL SELECT 'Serengeti Wild Camp','Tented Camp','Serengeti',
    'https://tanzaniawildcamps.com/serengeti-wild-camp-authentic-camping-in-central-serengeti/',
    '<p>This mobile tented camp in the Seronera area has 20 private tents with showers and toilets, as well as dining and lounge areas. It provides access to Central Serengeti wildlife viewing and game drives.</p>'
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Tented Camp','Serengeti',
    'https://tanzaniawildcamps.com/serengeti-wildebeest-camps-follow-the-great-migration/',
    '<p>Set in the Seronera Tana-Extra area of Central Serengeti, this camp offers 10 self-contained tents, a multi-cuisine restaurant, sundowners and bush meals, with access to wildlife and migration viewing.</p>'
  UNION ALL SELECT 'Ngorongoro Wild Camp','Tented Camp','Ngorongoro',
    'https://tanzaniawildcamps.com/ngorongoro-wild-camp-safari-stay-in-ngorongoro-south/',
    '<p>This permanent tented camp in southern Ngorongoro Conservation Area is about 50 km southwest of Karatu. It offers 20 luxury tents and six cottages with private bathrooms and verandas, along with a restaurant and bar.</p>'
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Safari Lodge','Ngorongoro',
    'https://tanzaniawildcamps.com/ngorongoro-safari-lodge-luxury-stay-in-ngorongoro-south/',
    '<p>Situated in southern Ngorongoro Conservation Area, the lodge has 10 luxury tents with private bathrooms and verandas. Activities include wildlife talks and Maasai cultural displays, with Big Five viewing nearby.</p>'
) AS `properties`
WHERE NOT EXISTS (
  SELECT 1 FROM `hotels` `existing`
  WHERE `existing`.`name` = `properties`.`name`
    AND `existing`.`location` = `properties`.`location`
);

UPDATE `hotels` `hotel`
JOIN (
  SELECT 'High View Hotel - Karatu' AS `hotel_name`, 'Karatu' AS `location`,
    '<p>Highview Hotel sits above Karatu within a coffee plantation. It offers 41 en-suite rooms, a restaurant, lounge and bar, a swimming pool and spa, with access to Ngorongoro Crater, Lake Manyara and Lake Eyasi.</p>' AS `description`
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu',
    '<p>Set among coffee bushes on the Highview Hotel grounds, this quiet lodge offers cottage accommodation with private verandas. Guests can also use the main hotel facilities, including the swimming pool, restaurant, lounge and spa.</p>'
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu',
    '<p>Located on the Highview grounds, this boutique lodge has 10 safari-style bungalows with verandas, an outdoor swimming pool, a poolside bar and a central restaurant. It is a Karatu base for northern Tanzania safaris.</p>'
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma',
    '<p>Set between rocky kopjes in the western Serengeti ecosystem near Fort Ikoma and the Grumeti River, the camp has 10 bandas and 15 en-suite tents, a restaurant and swimming pool, with game drives and guided walks available.</p>'
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti',
    '<p>Located in the Seronera area of Central Serengeti, this lodge has 15 self-contained tents with private showers and toilets, plus a restaurant and lounge for guests after game drives.</p>'
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti',
    '<p>This mobile tented camp in the Seronera area has 20 private tents with showers and toilets, as well as dining and lounge areas. It provides access to Central Serengeti wildlife viewing and game drives.</p>'
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti',
    '<p>Set in the Seronera Tana-Extra area of Central Serengeti, this camp offers 10 self-contained tents, a multi-cuisine restaurant, sundowners and bush meals, with access to wildlife and migration viewing.</p>'
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro',
    '<p>This permanent tented camp in southern Ngorongoro Conservation Area is about 50 km southwest of Karatu. It offers 20 luxury tents and six cottages with private bathrooms and verandas, along with a restaurant and bar.</p>'
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro',
    '<p>Situated in southern Ngorongoro Conservation Area, the lodge has 10 luxury tents with private bathrooms and verandas. Activities include wildlife talks and Maasai cultural displays, with Big Five viewing nearby.</p>'
) AS `properties`
  ON `hotel`.`name` = `properties`.`hotel_name`
 AND `hotel`.`location` = `properties`.`location`
SET `hotel`.`desc` = `properties`.`description`
WHERE `hotel`.`status` = '0' AND `hotel`.`user_id` = '0';

INSERT IGNORE INTO `hotel_contract_rates` (
  `contract_id`,`hotel_id`,`season_name`,`period_label`,`rate_label`,`rate_amount`,`currency`,`rate_unit`
)
SELECT `contract`.`id`,`hotel`.`id`,`rates`.`season_name`,`rates`.`period_label`,`rates`.`rate_label`,
  `rates`.`rate_amount`,'USD','Per person per night'
FROM (
  SELECT 'High View Hotel - Karatu' AS `hotel_name`, 'Karatu' AS `location`, 'High' AS `season_name`,
    '16 Dec-15 Mar; 1 Jun-31 Oct' AS `period_label`, 'Double sharing' AS `rate_label`, 110.00 AS `rate_amount`
  UNION ALL SELECT 'High View Hotel - Karatu','Karatu','High','16 Dec-15 Mar; 1 Jun-31 Oct','Single room',165.00
  UNION ALL SELECT 'High View Hotel - Karatu','Karatu','High','16 Dec-15 Mar; 1 Jun-31 Oct','Third person sharing',82.00
  UNION ALL SELECT 'High View Hotel - Karatu','Karatu','Low','16 Mar-31 May; 1 Nov-15 Dec','Double sharing',77.00
  UNION ALL SELECT 'High View Hotel - Karatu','Karatu','Low','16 Mar-31 May; 1 Nov-15 Dec','Single room',140.00
  UNION ALL SELECT 'High View Hotel - Karatu','Karatu','Low','16 Mar-31 May; 1 Nov-15 Dec','Third person sharing',58.00
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu','High','16 Dec-15 Mar; 1 Jun-31 Oct','Double sharing',165.00
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu','High','16 Dec-15 Mar; 1 Jun-31 Oct','Single room',250.00
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu','High','16 Dec-15 Mar; 1 Jun-31 Oct','Third person sharing',124.00
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu','Low','16 Mar-31 May; 1 Nov-15 Dec','Double sharing',110.00
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu','Low','16 Mar-31 May; 1 Nov-15 Dec','Single room',165.00
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu','Low','16 Mar-31 May; 1 Nov-15 Dec','Third person sharing',82.00
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu','High','16 Dec-15 Mar; 1 Jun-31 Oct','Double sharing',200.00
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu','High','16 Dec-15 Mar; 1 Jun-31 Oct','Single room',250.00
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu','High','16 Dec-15 Mar; 1 Jun-31 Oct','Third person sharing',150.00
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu','Low','16 Mar-31 May; 1 Nov-15 Dec','Double sharing',150.00
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu','Low','16 Mar-31 May; 1 Nov-15 Dec','Single room',200.00
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu','Low','16 Mar-31 May; 1 Nov-15 Dec','Third person sharing',112.00
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma','High','16 Dec-15 Mar; 1 Jun-31 Oct','Double sharing',160.00
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma','High','16 Dec-15 Mar; 1 Jun-31 Oct','Single room',215.00
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma','High','16 Dec-15 Mar; 1 Jun-31 Oct','Third person sharing',120.00
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma','Low','16 Mar-31 May; 1 Nov-15 Dec','Double sharing',105.00
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma','Low','16 Mar-31 May; 1 Nov-15 Dec','Single room',150.00
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma','Low','16 Mar-31 May; 1 Nov-15 Dec','Third person sharing',79.00
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti','High','16 Dec-15 Mar; 1 Jun-31 Oct','Double sharing',265.00
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti','High','16 Dec-15 Mar; 1 Jun-31 Oct','Single room',320.00
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti','High','16 Dec-15 Mar; 1 Jun-31 Oct','Third person sharing',205.00
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti','Low','16 Mar-31 May; 1 Nov-15 Dec','Double sharing',165.00
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti','Low','16 Mar-31 May; 1 Nov-15 Dec','Single room',220.00
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti','Low','16 Mar-31 May; 1 Nov-15 Dec','Third person sharing',130.00
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti','High','16 Dec-15 Mar; 1 Jun-31 Oct','Double sharing',155.00
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti','High','16 Dec-15 Mar; 1 Jun-31 Oct','Single room',210.00
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti','High','16 Dec-15 Mar; 1 Jun-31 Oct','Third person sharing',120.00
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti','Low','16 Mar-31 May; 1 Nov-15 Dec','Double sharing',132.00
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti','Low','16 Mar-31 May; 1 Nov-15 Dec','Single room',185.00
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti','Low','16 Mar-31 May; 1 Nov-15 Dec','Third person sharing',105.00
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti','High','16 Dec-15 Mar; 1 Jun-31 Oct','Double sharing',155.00
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti','High','16 Dec-15 Mar; 1 Jun-31 Oct','Single room',210.00
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti','High','16 Dec-15 Mar; 1 Jun-31 Oct','Third person sharing',120.00
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti','Low','16 Mar-31 May; 1 Nov-15 Dec','Double sharing',132.00
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti','Low','16 Mar-31 May; 1 Nov-15 Dec','Single room',185.00
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti','Low','16 Mar-31 May; 1 Nov-15 Dec','Third person sharing',105.00
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro','High','16 Dec-15 Mar; 1 Jun-31 Oct','Double sharing',165.00
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro','High','16 Dec-15 Mar; 1 Jun-31 Oct','Single room',220.00
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro','High','16 Dec-15 Mar; 1 Jun-31 Oct','Third person sharing',124.00
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro','Low','16 Mar-31 May; 1 Nov-15 Dec','Double sharing',143.00
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro','Low','16 Mar-31 May; 1 Nov-15 Dec','Single room',185.00
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro','Low','16 Mar-31 May; 1 Nov-15 Dec','Third person sharing',105.00
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro','High','16 Dec-15 Mar; 1 Jun-31 Oct','Double sharing',220.00
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro','High','16 Dec-15 Mar; 1 Jun-31 Oct','Single room',275.00
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro','High','16 Dec-15 Mar; 1 Jun-31 Oct','Third person sharing',165.00
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro','Low','16 Mar-31 May; 1 Nov-15 Dec','Double sharing',165.00
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro','Low','16 Mar-31 May; 1 Nov-15 Dec','Single room',220.00
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro','Low','16 Mar-31 May; 1 Nov-15 Dec','Third person sharing',124.00
) AS `rates`
JOIN `hotels` `hotel`
  ON `hotel`.`name` = `rates`.`hotel_name`
 AND `hotel`.`location` = `rates`.`location`
JOIN `hotel_rate_contracts` `contract`
  ON `contract`.`contract_name` = '2027 Tanzania Wild Camps Rack Rates'
 AND `contract`.`contract_year` = 2027;

UPDATE `hotels` `hotel`
JOIN (
  SELECT 'High View Hotel - Karatu' AS `hotel_name`, 'Karatu' AS `location`, 'sto-2027-high-view-hotel-01.jpg' AS `img`
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu','sto-2027-highview-coffee-lodge-01.jpg'
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu','sto-2027-sunset-village-lodge-01.jpg'
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma','sto-2027-ikoma-wild-camp-01.jpg'
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti','sto-2027-serengeti-safari-lodge-01.jpg'
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti','sto-2027-serengeti-wild-camp-01.jpg'
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti','sto-2027-serengeti-wildebeest-camp-01.jpg'
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro','sto-2027-ngorongoro-wild-camp-01.jpg'
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro','sto-2027-ngorongoro-safari-lodge-01.jpg'
) AS `covers`
  ON `hotel`.`name` = `covers`.`hotel_name`
 AND `hotel`.`location` = `covers`.`location`
SET `hotel`.`img` = `covers`.`img`
WHERE `hotel`.`status` = '0' AND `hotel`.`user_id` = '0';

INSERT INTO `hotels_images` (
  `img`,`source_url`,`source_page`,`hotel_id`,`image_created_at`,`order`
)
SELECT `photos`.`img`,`photos`.`source_url`,`photos`.`source_page`,`hotel`.`id`,NOW(),`photos`.`image_order`
FROM (
  SELECT 'High View Hotel - Karatu' AS `hotel_name`, 'Karatu' AS `location`,
    'sto-2027-high-view-hotel-01.jpg' AS `img`,
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/highview-hotel-.png16-scaled.webp' AS `source_url`,
    'https://tanzaniawildcamps.com/highview-hotel-karatu-best-stay-near-ngorongoro/' AS `source_page`, 1 AS `image_order`
  UNION ALL SELECT 'High View Hotel - Karatu','Karatu','sto-2027-high-view-hotel-02.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/highview-hotel-.png16-1-scaled.webp',
    'https://tanzaniawildcamps.com/highview-hotel-karatu-best-stay-near-ngorongoro/',2
  UNION ALL SELECT 'High View Hotel - Karatu','Karatu','sto-2027-high-view-hotel-03.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/highview-hotel-.png15-1-scaled.webp',
    'https://tanzaniawildcamps.com/highview-hotel-karatu-best-stay-near-ngorongoro/',3
  UNION ALL SELECT 'High View Hotel - Karatu','Karatu','sto-2027-high-view-hotel-04.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/highview-hotel-.png14-scaled.webp',
    'https://tanzaniawildcamps.com/highview-hotel-karatu-best-stay-near-ngorongoro/',4
  UNION ALL SELECT 'High View Hotel - Karatu','Karatu','sto-2027-high-view-hotel-05.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/highview-hotel-.png5_-scaled.webp',
    'https://tanzaniawildcamps.com/highview-hotel-karatu-best-stay-near-ngorongoro/',5
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu','sto-2027-highview-coffee-lodge-01.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2023/04/Highview-Coffee-Lodge25.jpeg',
    'https://tanzaniawildcamps.com/highview-coffee-lodge-karatu-eco-lodge-near-ngorongoro/',1
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu','sto-2027-highview-coffee-lodge-02.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/coffee13.png',
    'https://tanzaniawildcamps.com/highview-coffee-lodge-karatu-eco-lodge-near-ngorongoro/',2
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu','sto-2027-highview-coffee-lodge-03.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2023/04/Highview-Coffee-Lodge24.jpeg',
    'https://tanzaniawildcamps.com/highview-coffee-lodge-karatu-eco-lodge-near-ngorongoro/',3
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu','sto-2027-highview-coffee-lodge-04.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2023/04/Highview-Coffee-Lodge23.jpeg',
    'https://tanzaniawildcamps.com/highview-coffee-lodge-karatu-eco-lodge-near-ngorongoro/',4
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu','sto-2027-highview-coffee-lodge-05.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2023/04/Highview-Coffee-Lodge15.jpg',
    'https://tanzaniawildcamps.com/highview-coffee-lodge-karatu-eco-lodge-near-ngorongoro/',5
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu','sto-2027-sunset-village-lodge-01.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2026/05/sunset-village-lodge-15-scaled.webp',
    'https://tanzaniawildcamps.com/sunset-village-lodge-karatu-tranquil-stay-near-ngorongoro/',1
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu','sto-2027-sunset-village-lodge-02.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2026/05/sunset-village-lodge-16-scaled.webp',
    'https://tanzaniawildcamps.com/sunset-village-lodge-karatu-tranquil-stay-near-ngorongoro/',2
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu','sto-2027-sunset-village-lodge-03.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2026/05/sunset-village-lodge-14-scaled.webp',
    'https://tanzaniawildcamps.com/sunset-village-lodge-karatu-tranquil-stay-near-ngorongoro/',3
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu','sto-2027-sunset-village-lodge-04.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2026/05/sunset-village-lodge-13-scaled.webp',
    'https://tanzaniawildcamps.com/sunset-village-lodge-karatu-tranquil-stay-near-ngorongoro/',4
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu','sto-2027-sunset-village-lodge-05.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2026/05/sunset-village-lodge-12-scaled.webp',
    'https://tanzaniawildcamps.com/sunset-village-lodge-karatu-tranquil-stay-near-ngorongoro/',5
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma','sto-2027-ikoma-wild-camp-01.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2023/04/Ikoma-Wild-Camp22.jpg',
    'https://tanzaniawildcamps.com/ikoma-wild-camp-serengeti-ecosystem-safari-experience/',1
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma','sto-2027-ikoma-wild-camp-02.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2023/04/Ikoma-Wild-Camp21.jpg',
    'https://tanzaniawildcamps.com/ikoma-wild-camp-serengeti-ecosystem-safari-experience/',2
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma','sto-2027-ikoma-wild-camp-03.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2023/04/Ikoma-Wild-Camp20.jpg',
    'https://tanzaniawildcamps.com/ikoma-wild-camp-serengeti-ecosystem-safari-experience/',3
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma','sto-2027-ikoma-wild-camp-04.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2023/04/Ikoma-Wild-Camp19.jpg',
    'https://tanzaniawildcamps.com/ikoma-wild-camp-serengeti-ecosystem-safari-experience/',4
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma','sto-2027-ikoma-wild-camp-05.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2023/04/Ikoma-Wild-Camp18.jpg',
    'https://tanzaniawildcamps.com/ikoma-wild-camp-serengeti-ecosystem-safari-experience/',5
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti','sto-2027-serengeti-safari-lodge-01.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/SERENGETI-SAFARI-LODGE00109-1-scaled.webp',
    'https://tanzaniawildcamps.com/serengeti-safari-lodge-luxury-safari-in-central-serengeti/',1
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti','sto-2027-serengeti-safari-lodge-02.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/SERENGETI-SAFARI-LODGE00027-scaled.webp',
    'https://tanzaniawildcamps.com/serengeti-safari-lodge-luxury-safari-in-central-serengeti/',2
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti','sto-2027-serengeti-safari-lodge-03.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/SERENGETI-SAFARI-LODGE00026-scaled.webp',
    'https://tanzaniawildcamps.com/serengeti-safari-lodge-luxury-safari-in-central-serengeti/',3
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti','sto-2027-serengeti-safari-lodge-04.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Serengeti-Safari-Lodge-R31png-scaled.webp',
    'https://tanzaniawildcamps.com/serengeti-safari-lodge-luxury-safari-in-central-serengeti/',4
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti','sto-2027-serengeti-safari-lodge-05.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Serengeti-Safari-Lodge-R28-scaled.webp',
    'https://tanzaniawildcamps.com/serengeti-safari-lodge-luxury-safari-in-central-serengeti/',5
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti','sto-2027-serengeti-wild-camp-01.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Serengeti-Wild-Camp-20.webp',
    'https://tanzaniawildcamps.com/serengeti-wild-camp-authentic-camping-in-central-serengeti/',1
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti','sto-2027-serengeti-wild-camp-02.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Serengeti-Wild-Camp1-1-scaled.webp',
    'https://tanzaniawildcamps.com/serengeti-wild-camp-authentic-camping-in-central-serengeti/',2
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti','sto-2027-serengeti-wild-camp-03.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Serengeti-Wild-Camp-19.webp',
    'https://tanzaniawildcamps.com/serengeti-wild-camp-authentic-camping-in-central-serengeti/',3
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti','sto-2027-serengeti-wild-camp-04.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Serengeti-Wild-Camp-18-1.webp',
    'https://tanzaniawildcamps.com/serengeti-wild-camp-authentic-camping-in-central-serengeti/',4
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti','sto-2027-serengeti-wild-camp-05.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Serengeti-Wild-Camp-17-1.webp',
    'https://tanzaniawildcamps.com/serengeti-wild-camp-authentic-camping-in-central-serengeti/',5
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti','sto-2027-serengeti-wildebeest-camp-01.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Serengeti-WildeBeest-Camp-5-scaled.webp',
    'https://tanzaniawildcamps.com/serengeti-wildebeest-camps-follow-the-great-migration/',1
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti','sto-2027-serengeti-wildebeest-camp-02.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Serengeti-WildeBeest-Camp-16-1-scaled.webp',
    'https://tanzaniawildcamps.com/serengeti-wildebeest-camps-follow-the-great-migration/',2
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti','sto-2027-serengeti-wildebeest-camp-03.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Serengeti-WildeBeest-Camp-18-scaled.webp',
    'https://tanzaniawildcamps.com/serengeti-wildebeest-camps-follow-the-great-migration/',3
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti','sto-2027-serengeti-wildebeest-camp-04.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Serengeti-WildeBeest-Camp-17-1-scaled.webp',
    'https://tanzaniawildcamps.com/serengeti-wildebeest-camps-follow-the-great-migration/',4
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti','sto-2027-serengeti-wildebeest-camp-05.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Serengeti-WildeBeest-Camp-16-scaled.webp',
    'https://tanzaniawildcamps.com/serengeti-wildebeest-camps-follow-the-great-migration/',5
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro','sto-2027-ngorongoro-wild-camp-01.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Ngorongoro-Wild-Camp18-1.webp',
    'https://tanzaniawildcamps.com/ngorongoro-wild-camp-safari-stay-in-ngorongoro-south/',1
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro','sto-2027-ngorongoro-wild-camp-02.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Ngorongoro-Wild-Camp23-1-scaled.webp',
    'https://tanzaniawildcamps.com/ngorongoro-wild-camp-safari-stay-in-ngorongoro-south/',2
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro','sto-2027-ngorongoro-wild-camp-03.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Ngorongoro-Wild-Camp5-1-scaled.webp',
    'https://tanzaniawildcamps.com/ngorongoro-wild-camp-safari-stay-in-ngorongoro-south/',3
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro','sto-2027-ngorongoro-wild-camp-04.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Ngorongoro-wild-camp2024-03-13-at-11.40.25-AM-3-scaled.webp',
    'https://tanzaniawildcamps.com/ngorongoro-wild-camp-safari-stay-in-ngorongoro-south/',4
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro','sto-2027-ngorongoro-wild-camp-05.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Ngorongoro-wild-camp2024-03-13-at-11.40.25-AM-2-scaled.webp',
    'https://tanzaniawildcamps.com/ngorongoro-wild-camp-safari-stay-in-ngorongoro-south/',5
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro','sto-2027-ngorongoro-safari-lodge-01.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Ngorongoro-Safari-Lodge15-1-scaled.webp',
    'https://tanzaniawildcamps.com/ngorongoro-safari-lodge-luxury-stay-in-ngorongoro-south/',1
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro','sto-2027-ngorongoro-safari-lodge-02.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/06/nsl-thumb.jpg',
    'https://tanzaniawildcamps.com/ngorongoro-safari-lodge-luxury-stay-in-ngorongoro-south/',2
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro','sto-2027-ngorongoro-safari-lodge-03.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Ngorongoro-Safari-Lodge1-2-scaled.webp',
    'https://tanzaniawildcamps.com/ngorongoro-safari-lodge-luxury-stay-in-ngorongoro-south/',3
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro','sto-2027-ngorongoro-safari-lodge-04.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Ngorongoro-safari-lodge2024-03-13-at-11.37.24-AM-3-scaled.webp',
    'https://tanzaniawildcamps.com/ngorongoro-safari-lodge-luxury-stay-in-ngorongoro-south/',4
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro','sto-2027-ngorongoro-safari-lodge-05.jpg',
    'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Ngorongoro-Safari-Lodge24-1-scaled.webp',
    'https://tanzaniawildcamps.com/ngorongoro-safari-lodge-luxury-stay-in-ngorongoro-south/',5
) AS `photos`
JOIN `hotels` `hotel`
  ON `hotel`.`name` = `photos`.`hotel_name`
 AND `hotel`.`location` = `photos`.`location`
WHERE NOT EXISTS (
  SELECT 1 FROM `hotels_images` `existing`
  WHERE `existing`.`hotel_id` = `hotel`.`id`
    AND `existing`.`img` = `photos`.`img`
);

UPDATE `hotels_images`
SET `source_url` = CASE `img`
  WHEN 'sto-2027-high-view-hotel-01.jpg' THEN 'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/highview-hotel-.png16-scaled.webp'
  WHEN 'sto-2027-highview-coffee-lodge-01.jpg' THEN 'https://tanzaniawildcamps.com/wp-content/uploads/2023/04/Highview-Coffee-Lodge25.jpeg'
  WHEN 'sto-2027-sunset-village-lodge-01.jpg' THEN 'https://tanzaniawildcamps.com/wp-content/uploads/2026/05/sunset-village-lodge-15-scaled.webp'
  WHEN 'sto-2027-ikoma-wild-camp-01.jpg' THEN 'https://tanzaniawildcamps.com/wp-content/uploads/2023/04/Ikoma-Wild-Camp22.jpg'
  WHEN 'sto-2027-serengeti-safari-lodge-01.jpg' THEN 'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/SERENGETI-SAFARI-LODGE00109-1-scaled.webp'
  WHEN 'sto-2027-serengeti-wild-camp-01.jpg' THEN 'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Serengeti-Wild-Camp-20.webp'
  WHEN 'sto-2027-serengeti-wildebeest-camp-01.jpg' THEN 'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Serengeti-WildeBeest-Camp-5-scaled.webp'
  WHEN 'sto-2027-ngorongoro-wild-camp-01.jpg' THEN 'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Ngorongoro-Wild-Camp18-1.webp'
  WHEN 'sto-2027-ngorongoro-safari-lodge-01.jpg' THEN 'https://tanzaniawildcamps.com/wp-content/uploads/2025/05/Ngorongoro-Safari-Lodge15-1-scaled.webp'
END
WHERE `img` IN (
  'sto-2027-high-view-hotel-01.jpg',
  'sto-2027-highview-coffee-lodge-01.jpg',
  'sto-2027-sunset-village-lodge-01.jpg',
  'sto-2027-ikoma-wild-camp-01.jpg',
  'sto-2027-serengeti-safari-lodge-01.jpg',
  'sto-2027-serengeti-wild-camp-01.jpg',
  'sto-2027-serengeti-wildebeest-camp-01.jpg',
  'sto-2027-ngorongoro-wild-camp-01.jpg',
  'sto-2027-ngorongoro-safari-lodge-01.jpg'
);

UPDATE `settings`
SET `version` = 'v9.4'
WHERE `id` = 1 AND `version` = 'v9.3';
