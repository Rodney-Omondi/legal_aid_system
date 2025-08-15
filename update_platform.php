<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Platform Content</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; margin:0; }
        .container { padding: 20px; background: white; max-width: 600px; margin: 40px auto; border-radius: 8px; }
        input, textarea, button { width: 100%; padding: 10px; margin-bottom: 15px; }
        button { background: #2c3e50; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
<div class="container">
    <h1>Update Platform Content</h1>
    <form method="POST" action="">
        <label>Platform Name</label>
        <input type="text" name="platform_name" placeholder="Enter new platform name">

        <label>Homepage Message</label>
        <textarea name="homepage_message" rows="4" placeholder="Enter new homepage message"></textarea>

        <button type="submit">Save Changes</button>
    </form>
</div>
</body>
</html>
