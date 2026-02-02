<?php
require_once __DIR__ . '/../../config/database.php';
header('Content-Type: application/json');

$today = date('Y-m-d');

// Get last 5 reservations, latest first
$sql = "SELECT 
            r.id,
            c.full_name AS client,
            rm.room_number AS roomNumber,
            rm.type AS roomType,
            r.arrival,
            r.departure,
            r.status
        FROM reservations r
        JOIN clients c ON r.client_id = c.id
        JOIN rooms rm ON r.room_id = rm.id
        ORDER BY r.arrival DESC
        LIMIT 5";

$result = $conn->query($sql);

$reservations = [];
while ($row = $result->fetch_assoc()) {
    $reservations[] = $row;
}

echo json_encode($reservations);
