<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: admin_login.html");
    exit();
}

require 'db_connection.php';

// Fetch cases with prisoner name
$sql = "SELECT 
            cases.id, 
            CONCAT(prisoner.first_name, ' ', prisoner.second_name) AS prisoner_name, 
            cases.title AS case_title, 
            cases.status
        FROM cases
        LEFT JOIN prisoner ON cases.prisoner_id = prisoner.user_id
        ORDER BY cases.id DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Cases</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background: #333;
            color: white;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        a {
            color: #3498db;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>Manage Cases</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Prisoner Name</th>
        <th>Case Title</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['prisoner_name'] ?? 'N/A'); ?></td>
        <td><?php echo htmlspecialchars($row['case_title'] ?? 'N/A'); ?></td>
        <td><?php echo htmlspecialchars($row['status']); ?></td>
        <td>
            <a href="view_case.php?id=<?php echo $row['id']; ?>">View</a> | 
            <a href="edit_case.php?id=<?php echo $row['id']; ?>">Edit</a> | 
            <a href="delete_case.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this case?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
