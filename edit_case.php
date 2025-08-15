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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $sql = "UPDATE cases SET title = ?, description = ?, status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $title, $description, $status, $case_id);
    if ($stmt->execute()) {
        header("Location: manage_cases.php");
        exit();
    } else {
        $error = "Failed to update case.";
    }
} else {
    $sql = "SELECT * FROM cases WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $case_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        echo "Case not found.";
        exit();
    }
    $case = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Case #<?php echo $case_id; ?></title>
</head>
<body>
    <h2>Edit Case</h2>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
        <label>Title:</label><br>
        <input type="text" name="title" value="<?php echo htmlspecialchars($case['title']); ?>" required><br><br>

        <label>Description:</label><br>
        <textarea name="description" rows="5" cols="50" required><?php echo htmlspecialchars($case['description']); ?></textarea><br><br>

        <label>Status:</label><br>
        <select name="status">
            <option value="Pending" <?php if ($case['status'] === 'Pending') echo 'selected'; ?>>Pending</option>
            <option value="In Progress" <?php if ($case['status'] === 'In Progress') echo 'selected'; ?>>In Progress</option>
            <option value="Resolved" <?php if ($case['status'] === 'Resolved') echo 'selected'; ?>>Resolved</option>
        </select><br><br>

        <button type="submit">Save Changes</button>
    </form>
    <p><a href="manage_cases.php">Back to Manage Cases</a></p>
</body>
</html>
