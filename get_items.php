<?php
header('Content-Type: application/json');
require_once 'config/config.php';

$sql = "SELECT item_code, title, type, location, date, time, description, image
        FROM items
        WHERE status = 'available'
        ORDER BY created_at DESC, id DESC";

$result = $conn->query($sql);
$items = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

echo json_encode($items);
