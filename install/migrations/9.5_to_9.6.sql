-- Enable admin-managed inventory for Tanzania Wild Camps room categories.

UPDATE `hotels_rooms` `room`
JOIN `hotels` `hotel` ON `hotel`.`id` = `room`.`hotel_id`
SET `room`.`room_desc` = 'Tanzania Wild Camps managed inventory category. Set physical room quantity in Admin > Hotels > Rooms. Room rates come from active rack-rate contracts.',
    `room`.`status` = '1',
    `room`.`room_quantity` = 0
WHERE `hotel`.`user_id` = '0'
  AND `hotel`.`name` IN (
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
  AND `room`.`room_desc` = 'Rack-rate category only. Confirm room availability with Tanzania Wild Camps before accepting a booking.';

INSERT INTO `hotels_rooms_options` (`breakfast`,`cancellation`,`price`,`adults`,`childs`,`room_id`,`quantity`)
SELECT '1','0',0,
  CASE `room_type`.`name`
    WHEN 'Single' THEN 1
    WHEN 'Double' THEN 2
    WHEN 'Triple' THEN 3
  END,
  0,`room`.`id`,0
FROM `hotels_rooms` `room`
JOIN `hotels_settings` `room_type`
  ON `room_type`.`id` = `room`.`room_type_id`
 AND `room_type`.`setting_type` = 'rooms_type'
WHERE `room`.`room_desc` = 'Tanzania Wild Camps managed inventory category. Set physical room quantity in Admin > Hotels > Rooms. Room rates come from active rack-rate contracts.'
  AND NOT EXISTS (
    SELECT 1 FROM `hotels_rooms_options` `existing`
    WHERE `existing`.`room_id` = `room`.`id`
  );

UPDATE `hotels_rooms` `room`
JOIN `hotels` `hotel` ON `hotel`.`id` = `room`.`hotel_id`
JOIN `hotels_settings` `room_type` ON `room_type`.`id` = `room`.`room_type_id`
SET `room`.`thumb_img` = CASE
  WHEN `hotel`.`name` = 'High View Hotel - Karatu' THEN 'sto-2027-high-view-hotel-05.jpg'
  WHEN `hotel`.`name` = 'Highview Coffee Lodge - Karatu' AND `room_type`.`name` = 'Single' THEN 'sto-2027-highview-coffee-lodge-01.jpg'
  WHEN `hotel`.`name` = 'Highview Coffee Lodge - Karatu' THEN 'sto-2027-highview-coffee-lodge-05.jpg'
  WHEN `hotel`.`name` = 'Sunset Village Lodge - Karatu' AND `room_type`.`name` = 'Single' THEN 'sto-2027-sunset-village-lodge-03.jpg'
  WHEN `hotel`.`name` = 'Sunset Village Lodge - Karatu' THEN 'sto-2027-sunset-village-lodge-05.jpg'
  WHEN `hotel`.`name` = 'Ikoma Wild Camp' AND `room_type`.`name` = 'Single' THEN 'sto-2027-ikoma-wild-camp-01.jpg'
  WHEN `hotel`.`name` = 'Ikoma Wild Camp' THEN 'sto-2027-ikoma-wild-camp-02.jpg'
  WHEN `hotel`.`name` = 'Serengeti Safari Lodge' THEN 'sto-2027-serengeti-safari-lodge-05.jpg'
  WHEN `hotel`.`name` = 'Serengeti Wild Camp' AND `room_type`.`name` = 'Single' THEN 'sto-2027-serengeti-wild-camp-01.jpg'
  WHEN `hotel`.`name` = 'Serengeti Wild Camp' THEN 'sto-2027-serengeti-wild-camp-03.jpg'
  WHEN `hotel`.`name` = 'Serengeti Wildebeest Camp' THEN 'sto-2027-serengeti-wildebeest-camp-01.jpg'
  WHEN `hotel`.`name` = 'Ngorongoro Wild Camp' AND `room_type`.`name` = 'Single' THEN 'sto-2027-ngorongoro-wild-camp-04.jpg'
  WHEN `hotel`.`name` = 'Ngorongoro Wild Camp' AND `room_type`.`name` = 'Double' THEN 'sto-2027-ngorongoro-wild-camp-05.jpg'
  WHEN `hotel`.`name` = 'Ngorongoro Wild Camp' THEN 'sto-2027-ngorongoro-wild-camp-01.jpg'
  WHEN `hotel`.`name` = 'Ngorongoro Safari Lodge' THEN 'sto-2027-ngorongoro-safari-lodge-01.jpg'
  ELSE `room`.`thumb_img`
END
WHERE `room`.`room_desc` = 'Tanzania Wild Camps managed inventory category. Set physical room quantity in Admin > Hotels > Rooms. Room rates come from active rack-rate contracts.'
  AND `room_type`.`setting_type` = 'rooms_type';

UPDATE `settings`
SET `version` = 'v9.6'
WHERE `id` = 1 AND `version` = 'v9.5';
