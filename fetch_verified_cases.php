<?php
require 'db_connection.php';
header('Content-Type: application/json');

$category = $_GET['category'] ?? '';

if ($category) {
    $stmt = $conn->prepare("SELECT * FROM cases WHERE verified = 1 AND category = ? ORDER BY id DESC");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM cases WHERE verified = 1 ORDER BY id DESC");
}

$cases = [];
while ($row = $result->fetch_assoc()) {
    $cases[] = $row;
}

echo json_encode($cases);
