<?php
session_start();
require 'db_connection.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: admin_login.html");
    exit();
}

$error = '';
$success = '';

// Define keys we want to manage
$keys = ['site_title', 'contact_email', 'support_phone', 'content'];

// Fetch current settings as key => value
$sql = "SELECT setting_key, setting_value FROM platform_settings WHERE setting_key IN ('" . implode("','", $keys) . "')";
$result = $conn->query($sql);

$currentSettings = [];
while ($row = $result->fetch_assoc()) {
    $currentSettings[$row['setting_key']] = $row['setting_value'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve posted values safely
    $site_title = trim($_POST['site_title'] ?? '');
    $contact_email = trim($_POST['contact_email'] ?? '');
    $support_phone = trim($_POST['support_phone'] ?? '');
    $content = trim($_POST['content'] ?? '');

    // Validation
    if (empty($site_title) || empty($contact_email)) {
        $error = "Site Title and Contact Email are required.";
    } elseif (!filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Prepare statement for insert/update
        $stmtInsert = $conn->prepare("
            INSERT INTO platform_settings (setting_key, setting_value) VALUES (?, ?)
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ");

        // Helper function to save each setting
        function saveSetting($key, $value, $stmt) {
            $stmt->bind_param("ss", $key, $value);
            return $stmt->execute();
        }

        $allSaved = true;
        $allSaved &= saveSetting('site_title', $site_title, $stmtInsert);
        $allSaved &= saveSetting('contact_email', $contact_email, $stmtInsert);
        $allSaved &= saveSetting('support_phone', $support_phone, $stmtInsert);
        $allSaved &= saveSetting('content', $content, $stmtInsert);

        if ($allSaved) {
            $success = "Settings updated successfully!";

            // Refresh current settings
            $result = $conn->query($sql);
            $currentSettings = [];
            while ($row = $result->fetch_assoc()) {
                $currentSettings[$row['setting_key']] = $row['setting_value'];
            }
        } else {
            $error = "Failed to update settings: " . $conn->error;
        }

        $stmtInsert->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Platform Settings</title>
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
        label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
            color: #555;
        }
        input[type="text"],
        input[type="email"],
        input[type="tel"],
        textarea {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
            resize: vertical;
        }
        textarea {
            height: 200px;
        }
        button {
            margin-top: 25px;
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
    <h2>Update Platform Settings</h2>

    <?php if ($success): ?>
        <div class="message"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="site_title">Site Title *</label>
        <input type="text" id="site_title" name="site_title" required value="<?php echo htmlspecialchars($currentSettings['site_title'] ?? ''); ?>">

        <label for="contact_email">Contact Email *</label>
        <input type="email" id="contact_email" name="contact_email" required value="<?php echo htmlspecialchars($currentSettings['contact_email'] ?? ''); ?>">

        <label for="support_phone">Support Phone</label>
        <input type="tel" id="support_phone" name="support_phone" value="<?php echo htmlspecialchars($currentSettings['support_phone'] ?? ''); ?>">

        <label for="content">Platform Content</label>
        <textarea id="content" name="content"><?php echo htmlspecialchars($currentSettings['content'] ?? ''); ?></textarea>

        <button type="submit">Save Settings</button>
    </form>
</div>

</body>
</html>

