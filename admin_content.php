<?php
session_start();
require 'db_connection.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: admin_login.html");
    exit();
}

$error = '';
$success = '';

// Fetch current content
$sql = "SELECT setting_value FROM platform_settings WHERE setting_key = 'content' LIMIT 1";
$result = $conn->query($sql);
$currentContent = '';
if ($result && $row = $result->fetch_assoc()) {
    $currentContent = $row['setting_value'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim($_POST['content'] ?? '');

    // Update or insert content
    $stmt = $conn->prepare("
        INSERT INTO platform_settings (setting_key, setting_value) VALUES ('content', ?)
        ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
    ");
    $stmt->bind_param("s", $content);

    if ($stmt->execute()) {
        $success = "Platform content updated successfully!";
        $currentContent = $content;
    } else {
        $error = "Error updating content: " . $conn->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Platform Content</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            padding: 30px;
        }
        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            margin-bottom: 25px;
            color: #333;
            text-align: center;
        }
        textarea {
            width: 100%;
            height: 300px;
            padding: 12px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ccc;
            resize: vertical;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
        }
        button {
            margin-top: 20px;
            background-color: #007BFF;
            color: white;
            border: none;
            padding: 14px 22px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #0056b3;
        }
        .message {
            margin-top: 20px;
            font-weight: 600;
            color: green;
            text-align: center;
        }
        .error {
            margin-top: 20px;
            font-weight: 600;
            color: #d93025;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Update Platform Content</h2>

    <?php if ($success): ?>
        <div class="message"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <textarea name="content" required><?php echo htmlspecialchars($currentContent); ?></textarea>
        <button type="submit">Save Content</button>
    </form>
</div>

</body>
</html>
