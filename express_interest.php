<?php
session_start();
require 'db_connection.php';
header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'PRO_BONO_LAWYER') {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

$lawyer_id = $_SESSION['user_id'] ?? null;
$case_id = $_POST['case_id'] ?? null;

if (!$lawyer_id || !$case_id) {
    http_response_code(400);
    echo json_encode(["error" => "Missing data"]);
    exit();
}

// Prevent duplicate interest
$check = $conn->prepare("SELECT id FROM case_interest WHERE lawyer_id = ? AND case_id = ?");
$check->bind_param("ii", $lawyer_id, $case_id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode(["error" => "You have already expressed interest in this case"]);
    exit();
}

$stmt = $conn->prepare("INSERT INTO case_interest (lawyer_id, case_id) VALUES (?, ?)");
$stmt->bind_param("ii", $lawyer_id, $case_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Interest recorded"]);
} else {
    echo json_encode(["error" => "Database error"]);
}
