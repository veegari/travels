<?php
require 'vendor/autoload.php';
require '_config.php';
use Medoo\Medoo;
$db = new Medoo(['type'=>'mysql','host'=>'localhost','database'=>'patikana','username'=>'root','password'=>'']);
$hotel = $db->select('hotels', ['id','name','stayingapi_platform','stayingapi_listing_id','stayingapi_url'], ['id'=>28]);
print_r($hotel);