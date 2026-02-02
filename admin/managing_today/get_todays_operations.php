<?php
// File: get_todays_operations.php

// Set content type to JSON
header('Content-Type: application/json');

// Include database connection
require_once __DIR__ . '/../../config/database.php'; // adjust path if needed

// Set timezone
date_default_timezone_set('Africa/Casablanca');
$today = date('Y-m-d');

// --- TODAY'S ARRIVALS ---
$arrivalsQuery = "
SELECT 
    r.id AS reservation_id,
    r.arrival,
    r.guests,
    r.status,
    c.full_name AS client_name,
    c.email,
    c.phone,
    rm.room_number,
    rm.type AS room_type
FROM reservations r
JOIN clients c ON r.client_id = c.id
JOIN rooms rm ON r.room_id = rm.id
WHERE r.arrival = ?
ORDER BY r.id ASC
";

$stmt = $conn->prepare($arrivalsQuery);
if (!$stmt) {
    echo json_encode(['error' => "Prepare failed: " . $conn->error]);
    exit;
}

$stmt->bind_param('s', $today);
$stmt->execute();
$result = $stmt->get_result();

$arrivals = [];
while ($row = $result->fetch_assoc()) {
    $arrivals[] = [
        'id' => $row['reservation_id'],
        'time' => '14:00', // optional default, can be added to table later
        'client' => $row['client_name'],
        'email' => $row['email'],
        'phone' => $row['phone'],
        'room' => $row['room_number'] . ' - ' . ucfirst($row['room_type']),
        'guests' => $row['guests'],
        'status' => $row['status']
    ];
}
$stmt->close();

// --- TODAY'S DEPARTURES ---
$departuresQuery = "
SELECT 
    r.id AS reservation_id,
    r.arrival,
    r.departure,
    r.guests,
    r.status,
    c.full_name AS client_name,
    c.email,
    c.phone,
    rm.room_number,
    rm.type AS room_type
FROM reservations r
JOIN clients c ON r.client_id = c.id
JOIN rooms rm ON r.room_id = rm.id
WHERE r.departure = ?
ORDER BY r.id ASC
";

$stmt = $conn->prepare($departuresQuery);
if (!$stmt) {
    echo json_encode(['error' => "Prepare failed: " . $conn->error]);
    exit;
}

$stmt->bind_param('s', $today);
$stmt->execute();
$result = $stmt->get_result();

$departures = [];
while ($row = $result->fetch_assoc()) {
    $departures[] = [
        'id' => $row['reservation_id'],
        'client' => $row['client_name'],
        'email' => $row['email'],
        'phone' => $row['phone'],
        'room' => $row['room_number'] . ' - ' . ucfirst($row['room_type']),
        'guests' => $row['guests'],
        'checkInDate' => $row['arrival'],
        'status' => $row['status']
    ];
}
$stmt->close();

// Return JSON
echo json_encode([
    'arrivals' => $arrivals,
    'departures' => $departures
]);
?>
