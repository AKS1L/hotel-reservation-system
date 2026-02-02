<?php
header('Content-Type: application/json');

// Correct path to database.php
require_once __DIR__ . '/../../config/database.php';

$sql = "SELECT * FROM rooms";
$result = $conn->query($sql);

$rooms = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $rooms[] = $row;
    }
}

echo json_encode($rooms);
?>
