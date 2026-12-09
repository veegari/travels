<?php
require_once 'vendor/autoload.php';
require_once '_config.php';
$db = new Medoo\Medoo(['type'=>'mysql','host'=>server,'database'=>dbname,'username'=>username,'password'=>password]);

echo "=== VACATION_RENTALS_BLOCKS COLUMNS ===\n";
$cols = $db->query('DESCRIBE vacation_rentals_blocks')->fetchAll(PDO::FETCH_ASSOC);
foreach($cols as $c) echo $c['Field'] . ' | ' . $c['Type'] . "\n";

echo "\n=== HOTELS_BOOKINGS COLUMNS ===\n";
$cols = $db->query('DESCRIBE hotels_bookings')->fetchAll(PDO::FETCH_ASSOC);
foreach($cols as $c) echo $c['Field'] . ' | ' . $c['Type'] . "\n";

echo "\n=== HOTEL_SETTINGS COLUMNS ===\n";
$cols = $db->query('DESCRIBE hotels_settings')->fetchAll(PDO::FETCH_ASSOC);
foreach($cols as $c) echo $c['Field'] . ' | ' . $c['Type'] . "\n";

echo "\n=== SAMPLE VACATION_RENTALS_BLOCKS ===\n";
$blocks = $db->select('vacation_rentals_blocks', '*', ['LIMIT'=>3]);
print_r($blocks);

echo "\n=== SAMPLE HOTELS_BOOKINGS ===\n";
$bookings = $db->select('hotels_bookings', '*', ['LIMIT'=>3]);
print_r($bookings);
?>