<?php
session_start();
require 'db_connection.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'PRISONER') {
    header("Location: login.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $prison_name = trim($_POST['prison_name']);
    $prison_location = trim($_POST['prison_location']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $userId = $_SESSION['user_id'];

    // Find cell warden for this prison_location
    $stmt = $conn->prepare("SELECT user_id FROM cell_warden WHERE location = ? LIMIT 1");
    $stmt->bind_param("s", $prison_location);
    $stmt->execute();
    $result = $stmt->get_result();

    $cellWardenId = null;
    if ($row = $result->fetch_assoc()) {
        $cellWardenId = $row['user_id'];
    }

    // Handle file upload if any
    $case_file = null;
    if (isset($_FILES['case_file']) && $_FILES['case_file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $tmp_name = $_FILES['case_file']['tmp_name'];
        $filename = basename($_FILES['case_file']['name']);
        $target_file = $upload_dir . time() . "_" . $filename;
        if (move_uploaded_file($tmp_name, $target_file)) {
            $case_file = $target_file;
        }
    }

    $sql = "INSERT INTO cases (title, prison_name, prison_location, category, description, status, prisoner_id, location, cell_warden_id, case_file) 
            VALUES (?, ?, ?, ?, ?, 'Pending', ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssiiss", $title, $prison_name, $prison_location, $category, $description, $userId, $prison_location, $cellWardenId, $case_file);
    
    if ($stmt->execute()) {
        header("Location: user_dashboard.php?success=1");
        exit();
    } else {
        echo "Error submitting case: " . $conn->error;
    }
}
