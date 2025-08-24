<?php
$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'your_database';

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die(json_encode(['error' => 'Database connection failed']));
}
?>