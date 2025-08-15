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

$sql = "SELECT cases.*, CONCAT(prisoner.first_name, ' ', prisoner.second_name) AS prisoner_name 
        FROM cases 
        LEFT JOIN prisoner ON cases.prisoner_id = prisoner.user_id
        WHERE cases.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $case_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Case not found.";
    exit();
}

$case = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Case #<?php echo $case_id; ?></title>
</head>
<body>
    <h2>View Case Details</h2>
    <p><strong>ID:</strong> <?php echo $case['id']; ?></p>
    <p><strong>Prisoner Name:</strong> <?php echo htmlspecialchars($case['prisoner_name']); ?></p>
    <p><strong>Title:</strong> <?php echo htmlspecialchars($case['title']); ?></p>
    <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($case['description'])); ?></p>
    <p><strong>Status:</strong> <?php echo htmlspecialchars($case['status']); ?></p>
    <p><a href="manage_cases.php">Back to Manage Cases</a></p>
</body>
</html>
