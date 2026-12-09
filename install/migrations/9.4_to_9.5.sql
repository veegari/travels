-- Classify the 2027 contract as public rack rates and import the 2026 special STO schedule.

UPDATE `hotel_rate_contracts`
SET `contract_name` = '2027 Tanzania Wild Camps Rack Rates',
    `source_document` = '2027 ZITA TANZANIA WILD CAMPS (RACK Rates) (1).pdf',
    `status` = 'active'
WHERE `supplier_name` = 'Tanzania Wild Camps'
  AND `contract_year` = 2027
  AND `contract_name` IN (
    '2027 Tanzania Wild Camps STO Rates',
    '2027 Tanzania Wild Camps Rack Rates'
  );

INSERT INTO `hotel_rate_contracts` (
  `contract_name`,`supplier_name`,`contract_year`,`currency`,`meal_plan`,`taxes_included`,
  `availability_terms`,`excluded_fees`,`child_policy`,`group_leader_policy`,`payment_terms`,
  `room_allocation_terms`,`cancellation_policy`,`other_terms`,`supplier_email`,`supplier_phone`,
  `supplier_website`,`checkin_time`,`checkout_time`,`source_document`,`status`
)
SELECT
  '2026 Tanzania Wild Camps Special STO Rates',
  'Tanzania Wild Camps',
  2026,
  'USD',
  'Full board: breakfast, lunch and dinner',
  '1',
  'Rates are subject to room availability. The source does not specify exact validity dates; confirm validity with the supplier.',
  'Camping/concession fee (GRR): USD 59 per person per night, excluded from the quoted rates.',
  'Children aged 3-16 sharing with one or two fully paid adults: 50% of adult rate. Occupying their own room: 70% of adult rate. Maximum one child may share with two adults.',
  'One complimentary single place for a bona fide tour leader per 15 paying guests, maximum two per group, subject to availability and request at booking. Two tour leaders may share a twin room if required.',
  '50% deposit is required to confirm, subject to availability. The remaining 50% is due 30 days before arrival. Bookings made within 30 days require 100% payment. Rates are net and non-commissionable; bank charges are payable by the agent.',
  'Rooms are not blocked or allocated until the 50% advance payment is received.',
  'Written cancellation notice is required. 33-15 days before arrival: 50% fee; 14-3 days: 70%; 2 days or less and no-shows: 100%. Cancellation amounts are not refunded in cash; credit notes are issued. For itineraries using multiple properties, the first property arrival date determines the cancellation window.',
  'Special rates are stated for 2026. Exact validity dates are not stated in the source document; verify with Tanzania Wild Camps before use.',
  'sales@wildcamps.com',
  '+255 655 451 003 / +255 784 451 000',
  'https://tanzaniawildcamps.com/',
  '11:00:00',
  '10:00:00',
  '2026 Special Tanzania Wild Camps STO Rates.pdf',
  'draft'
WHERE NOT EXISTS (
  SELECT 1 FROM `hotel_rate_contracts`
  WHERE `contract_name` = '2026 Tanzania Wild Camps Special STO Rates'
    AND `contract_year` = 2026
);

INSERT IGNORE INTO `hotel_contract_rates` (
  `contract_id`,`hotel_id`,`season_name`,`period_label`,`rate_label`,`rate_amount`,`currency`,`rate_unit`
)
SELECT `contract`.`id`,`hotel`.`id`,`rates`.`season_name`,`rates`.`period_label`,
  `rates`.`rate_label`,`rates`.`rate_amount`,'USD','Per person per night'
FROM (
  SELECT 'High View Hotel - Karatu' AS `hotel_name`, 'Karatu' AS `location`,
    'Special' AS `season_name`, 'Special rates 2026; validity dates unspecified' AS `period_label`,
    'Double sharing' AS `rate_label`, 70.00 AS `rate_amount`
  UNION ALL SELECT 'High View Hotel - Karatu','Karatu','Special','Special rates 2026; validity dates unspecified','Single room',130.00
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu','Special','Special rates 2026; validity dates unspecified','Double sharing',100.00
  UNION ALL SELECT 'Highview Coffee Lodge - Karatu','Karatu','Special','Special rates 2026; validity dates unspecified','Single room',150.00
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu','Special','Special rates 2026; validity dates unspecified','Double sharing',150.00
  UNION ALL SELECT 'Sunset Village Lodge - Karatu','Karatu','Special','Special rates 2026; validity dates unspecified','Single room',200.00
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma','Special','Special rates 2026; validity dates unspecified','Double sharing',130.00
  UNION ALL SELECT 'Ikoma Wild Camp','Ikoma','Special','Special rates 2026; validity dates unspecified','Single room',180.00
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti','Special','Special rates 2026; validity dates unspecified','Double sharing',200.00
  UNION ALL SELECT 'Serengeti Safari Lodge','Serengeti','Special','Special rates 2026; validity dates unspecified','Single room',250.00
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti','Special','Special rates 2026; validity dates unspecified','Double sharing',110.00
  UNION ALL SELECT 'Serengeti Wild Camp','Serengeti','Special','Special rates 2026; validity dates unspecified','Single room',160.00
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti','Special','Special rates 2026; validity dates unspecified','Double sharing',110.00
  UNION ALL SELECT 'Serengeti Wildebeest Camp','Serengeti','Special','Special rates 2026; validity dates unspecified','Single room',160.00
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro','Special','Special rates 2026; validity dates unspecified','Double sharing',120.00
  UNION ALL SELECT 'Ngorongoro Wild Camp','Ngorongoro','Special','Special rates 2026; validity dates unspecified','Single room',170.00
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro','Special','Special rates 2026; validity dates unspecified','Double sharing',150.00
  UNION ALL SELECT 'Ngorongoro Safari Lodge','Ngorongoro','Special','Special rates 2026; validity dates unspecified','Single room',200.00
) AS `rates`
JOIN `hotels` `hotel`
  ON `hotel`.`name` = `rates`.`hotel_name`
 AND `hotel`.`location` = `rates`.`location`
JOIN `hotel_rate_contracts` `contract`
  ON `contract`.`contract_name` = '2026 Tanzania Wild Camps Special STO Rates'
 AND `contract`.`contract_year` = 2026;

INSERT INTO `hotels_settings` (`setting_type`,`name`,`map_id`)
SELECT 'rooms_type',`room_types`.`name`,0
FROM (
  SELECT 'Single' AS `name`
  UNION ALL SELECT 'Double'
  UNION ALL SELECT 'Triple'
) AS `room_types`
WHERE NOT EXISTS (
  SELECT 1 FROM `hotels_settings` `existing`
  WHERE `existing`.`setting_type` = 'rooms_type'
    AND `existing`.`name` = `room_types`.`name`
);

INSERT INTO `hotels_rooms` (
  `hotel_id`,`room_basic_discount`,`room_desc`,`room_min_stay`,`room_amenities`,
  `room_order`,`room_type_id`,`extra_bed`,`extra_bed_charges`,`room_added_on`,
  `room_quantity`,`status`,`thumb_img`,`room_adult_price`,`room_child_price`,`price_type`
)
SELECT `hotel`.`id`,NULL,
  'Rack-rate category only. Confirm room availability with Tanzania Wild Camps before accepting a booking.',
  1,NULL,`room_types`.`room_order`,`room_type`.`id`,0,0,UNIX_TIMESTAMP(),0,'0',NULL,0,0,0
FROM `hotels` `hotel`
JOIN (
  SELECT 'Single' AS `name`, 1 AS `room_order`
  UNION ALL SELECT 'Double',2
  UNION ALL SELECT 'Triple',3
) AS `room_types`
JOIN `hotels_settings` `room_type`
  ON `room_type`.`setting_type` = 'rooms_type'
 AND `room_type`.`name` = `room_types`.`name`
WHERE `hotel`.`name` IN (
  'High View Hotel - Karatu',
  'Highview Coffee Lodge - Karatu',
  'Sunset Village Lodge - Karatu',
  'Ikoma Wild Camp',
  'Serengeti Safari Lodge',
  'Serengeti Wild Camp',
  'Serengeti Wildebeest Camp',
  'Ngorongoro Wild Camp',
  'Ngorongoro Safari Lodge'
)
AND `hotel`.`user_id` = '0'
AND NOT EXISTS (
  SELECT 1 FROM `hotels_rooms` `existing`
  WHERE `existing`.`hotel_id` = `hotel`.`id`
    AND `existing`.`room_type_id` = `room_type`.`id`
);

UPDATE `settings`
SET `version` = 'v9.5'
WHERE `id` = 1 AND `version` = 'v9.4';
