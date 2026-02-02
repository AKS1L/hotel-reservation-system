<?php
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = $_POST['id'];
    $room_number = $_POST['room_number'];
    $type        = $_POST['type'];
    $capacity    = $_POST['capacity'];
    $price       = $_POST['price'];
    $status      = $_POST['status'];

    $stmt = $conn->prepare("UPDATE rooms SET room_number=?, type=?, capacity=?, price=?, status=? WHERE id=?");
    $stmt->bind_param("ssidsi", $room_number, $type, $capacity, $price, $status, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Room updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update room']);
    }

    $stmt->close();
}
?>
