<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

// Get POST safely
$name      = $_POST['name'] ?? null;
$email     = $_POST['email'] ?? null;
$phone     = $_POST['phone'] ?? null;
$arrival   = $_POST['arrival'] ?? null;
$departure = $_POST['departure'] ?? null;
$guests    = $_POST['guests'] ?? null;

if (!$name || !$email || !$arrival || !$departure || !$guests) {
    echo json_encode(["success" => false, "message" => "Missing data"]);
    exit;
}

$conn->begin_transaction();

try {

    // 1️⃣ Check client by email
    $stmt = $conn->prepare("SELECT id FROM clients WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $client = $result->fetch_assoc();
        $client_id = $client['id'];

        // Optional: update name/phone if changed
        $stmt = $conn->prepare("UPDATE clients SET full_name=?, phone=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $phone, $client_id);
        $stmt->execute();

    } else {
        // Insert new client
        $stmt = $conn->prepare("INSERT INTO clients (full_name, email, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $phone);
        $stmt->execute();
        $client_id = $stmt->insert_id;
    }

    // 2️⃣ Find available room
    $sql = "
        SELECT r.id
        FROM rooms r
        WHERE r.capacity >= ?
          AND r.status = 'active'
          AND r.id NOT IN (
              SELECT room_id FROM reservations
              WHERE status IN ('pending','checked_in')
              AND NOT (departure <= ? OR arrival >= ?)
          )
        LIMIT 1
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $guests, $arrival, $departure);
    $stmt->execute();
    $roomResult = $stmt->get_result();

    if ($roomResult->num_rows == 0) {
        $conn->rollback();
        echo json_encode(["success" => false, "message" => "No available room for these dates"]);
        exit;
    }

    $room = $roomResult->fetch_assoc();
    $room_id = $room['id'];

    // 3️⃣ Insert reservation
    $stmt = $conn->prepare("
        INSERT INTO reservations (client_id, room_id, arrival, departure, guests, status)
        VALUES (?, ?, ?, ?, ?, 'reserved')
    ");
    $stmt->bind_param("iissi", $client_id, $room_id, $arrival, $departure, $guests);
    $stmt->execute();

    $conn->commit();

    echo json_encode(["success" => true]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["success" => false, "message" => "Server error"]);
}
