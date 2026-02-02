<?php
require_once __DIR__ . '/../../config/database.php';
header('Content-Type: application/json');

$id = $_POST['id'] ?? null;
$status = $_POST['status'] ?? null;

if (!$id || !$status) {
    echo json_encode(['success'=>false, 'message'=>'Invalid parameters']);
    exit;
}

$sql = "UPDATE reservations SET status = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('si', $status, $id);

if($stmt->execute()){
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false, 'message'=>'DB update failed']);
}
