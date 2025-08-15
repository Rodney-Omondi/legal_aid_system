<?php
session_start();
require 'db_connection.php';

// Only admin can create cell wardens
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: admin_login.html");
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name']);
    $secondName = trim($_POST['second_name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $location = trim($_POST['location']);

    $sql = "INSERT INTO cell_warden (first_name, second_name, email, password, user_type, location) 
            VALUES (?, ?, ?, ?, 'CELL_WARDEN', ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $firstName, $secondName, $email, $password, $location);

    if ($stmt->execute()) {
        $message = "Cell warden created successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Cell Warden</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        .form-container {
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        input {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
        }
        button {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            cursor: pointer;
        }
        button:hover {
            background: #2980b9;
        }
        .message {
            margin: 10px 0;
            text-align: center;
            font-weight: bold;
            color: green;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Create Cell Warden</h2>

    <?php if ($message): ?>
        <p class="<?= strpos($message, 'Error') === false ? 'message' : 'error' ?>"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>First Name:</label>
        <input type="text" name="first_name" required>

        <label>Second Name:</label>
        <input type="text" name="second_name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Location:</label>
        <input type="text" name="location" placeholder="e.g., Nairobi West" required>

        <button type="submit">Create</button>
    </form>
</div>

</body>
</html>
