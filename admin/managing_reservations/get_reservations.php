<?php
require_once __DIR__ . '/../../config/database.php';

$sql = "SELECT 
            r.id,
            c.full_name,
            c.email,
            c.phone,
            rm.room_number,
            rm.type,
            r.arrival,
            r.departure,
            r.guests,
            r.status
        FROM reservations r
        JOIN clients c ON r.client_id = c.id
        JOIN rooms rm ON r.room_id = rm.id
        ORDER BY r.arrival DESC";

$result = $conn->query($sql);

$reservations = [];

while ($row = $result->fetch_assoc()) {
    $reservations[] = [
        'id' => $row['id'],
        'name' => $row['full_name'],   // ✅ map to what JS expects
        'email' => $row['email'],
        'phone' => $row['phone'],
        'room_number' => $row['room_number'],
        'type' => $row['type'],
        'arrival' => $row['arrival'],
        'departure' => $row['departure'],
        'guests' => $row['guests'],
        'status' => $row['status']
    ];
}

echo json_encode($reservations);
