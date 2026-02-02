<?php
require_once __DIR__ . '/../../config/database.php';
header('Content-Type: application/json');

$today = date('Y-m-d');

// Total rooms
$totalRooms = $conn->query("SELECT COUNT(*) AS total FROM rooms")->fetch_assoc()['total'] ?? 0;

// Occupied today
$occupiedRooms = $conn->query("
    SELECT COUNT(DISTINCT room_id) AS occupied
    FROM reservations
    WHERE status IN ('checked_in', 'reserved')
      AND DATE(arrival) <= '$today'
      AND DATE(departure) > '$today'
")->fetch_assoc()['occupied'] ?? 0;

// Available today
$availableRooms = $totalRooms - $occupiedRooms;

// Arrivals today
$arrivalsToday = $conn->query("
    SELECT COUNT(*) AS arrivals
    FROM reservations
    WHERE DATE(arrival) = '$today'
      AND status = 'reserved'
")->fetch_assoc()['arrivals'] ?? 0;

// Departures today
$departuresToday = $conn->query("
    SELECT COUNT(*) AS departures
    FROM reservations
    WHERE DATE(departure) = '$today'
      AND status IN ('checked_in', 'reserved')
")->fetch_assoc()['departures'] ?? 0;

// No-shows
$noShowCount = $conn->query("
    SELECT COUNT(*) AS noshow
    FROM reservations
    WHERE status = 'no_show'
")->fetch_assoc()['noshow'] ?? 0;

echo json_encode([
    'totalRooms' => (int)$totalRooms,
    'occupiedRooms' => (int)$occupiedRooms,
    'availableRooms' => (int)$availableRooms,
    'arrivalsToday' => (int)$arrivalsToday,
    'departuresToday' => (int)$departuresToday,
    'noShowCount' => (int)$noShowCount
]);
