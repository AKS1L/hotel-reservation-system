<?php
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_number = $_POST['room_number'];
    $type        = $_POST['type'];
    $capacity    = $_POST['capacity'];
    $price       = $_POST['price'];
    $status      = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO rooms (room_number, type, capacity, price, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssids", $room_number, $type, $capacity, $price, $status);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Room added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add room']);
    }

    $stmt->close();
}
?>
