<?php

$host = '127.0.0.1';
$port = 8889;
$user = 'root';
$pass = 'root';
$db = 'foundable_db';

$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


?>