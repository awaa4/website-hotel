<?php
// Update these settings for your environment
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_hotel';
$conn = new mysqli($db_host,$db_user,$db_pass,$db_name);
if($conn->connect_error) die('Database connection error: '.$conn->connect_error);
$conn->set_charset('utf8mb4');
?>