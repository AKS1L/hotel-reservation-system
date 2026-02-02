<?php
require_once __DIR__ . '/../../config/database.php';

$response = ['success' => false, 'message' => ''];

if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];

    $sql = "DELETE FROM rooms WHERE id = $id";
    if ($conn->query($sql)) {
        $response['success'] = true;
        $response['message'] = 'Room deleted successfully';
    } else {
        $response['message'] = 'Error deleting room: ' . $conn->error;
    }
} else {
    $response['message'] = 'Room ID not provided';
}

echo json_encode($response);
?>
