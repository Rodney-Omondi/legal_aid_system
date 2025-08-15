<?php
session_start();
require 'db_connection.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: admin_login.html");
    exit();
}

if (!isset($_GET['id'])) {
    echo "No case ID provided.";
    exit();
}

$case_id = intval($_GET['id']);

$sql = "DELETE FROM cases WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $case_id);

if ($stmt->execute()) {
    header("Location: manage_cases.php");
    exit();
} else {
    echo "Failed to delete case.";
}
?>
