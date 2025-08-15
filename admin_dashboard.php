<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: admin_login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <style>
    body {
        font-family: Arial, sans-serif;
        background: #f2f2f2;
        margin: 0;
        padding: 0;
    }
    .header {
        background: #333;
        color: #fff;
        padding: 15px;
        text-align: center;
    }
    .nav {
        background: #444;
        padding: 10px;
        text-align: center;
    }
    .nav a {
        color: white;
        margin: 0 15px;
        text-decoration: none;
        font-weight: bold;
    }
    .nav a:hover {
        text-decoration: underline;
    }
    .container {
        padding: 20px;
    }
    .section {
        background: white;
        margin-bottom: 20px;
        padding: 15px;
        border-radius: 6px;
        box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
    }
    h3 {
        margin-top: 0;
        color: #333;
    }
  </style>
</head>
<body>

<div class="header">
    <h2>Admin Dashboard</h2>
</div>

<div class="nav">
    <a href="create_cell_warden.php">Create Cell Warden</a>
    <a href="view_users.php">Manage Users</a>
    <a href="manage_cases.php">Manage Cases</a>
    <a href="admin_settings.php">Platform Settings</a>
    <a href="support_requests.php">Support Requests</a>
    <a href="logout.php">Logout</a>
</div>


<div class="container">
    <div class="section">
        <h3>Welcome, Admin</h3>
        <p>Use the navigation bar above to manage users, cases, and platform content.</p>
    </div>

    <div class="section">
        <h3>Quick Actions</h3>
        <ul>
            <li><a href="create_cell_warden.php">Add a new Cell Warden</a></li>
            <li><a href="view_users.php">Review all registered users</a></li>
            <li><a href="manage_cases.php">View and update case statuses</a></li>
            <li><a href="admin_content.php">Update homepage and system content</a></li>
            <li><a href="support_requests.php">Respond to pending support tickets</a></li>
        </ul>
    </div>
</div>

</body>
</html>
