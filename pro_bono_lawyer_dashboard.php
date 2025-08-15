<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'PRO_BONO_LAWYER') {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pro Bono Lawyer Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        button { padding: 5px 10px; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #218838; }
        select { padding: 5px; }
        .actions { margin-top: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Pro Bono Lawyer Dashboard</h2>
    <p style="text-align:right;">
    <a href="logout.php" style="color:red; font-weight:bold;">Logout</a>
</p>


    <label>Filter by Category:
        <select id="categoryFilter">
            <option value="">All</option>
            <option value="Property Dispute">Property Dispute</option>
            <option value="Domestic Violence">Domestic Violence</option>
            <option value="Wrongful Arrest">Wrongful Arrest</option>
        </select>
    </label>

    <div class="actions">
        <button onclick="fetchCases()">Fetch Verified Cases</button>
        <button onclick="clearCases()">Clear</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>Case ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="casesTable"></tbody>
    </table>
</div>

<script>
function fetchCases() {
    const category = document.getElementById("categoryFilter").value;
    fetch(`fetch_verified_cases.php?category=${encodeURIComponent(category)}`)
        .then(res => res.json())
        .then(data => {
            const table = document.getElementById("casesTable");
            table.innerHTML = "";
            if (data.length === 0) {
                table.innerHTML = "<tr><td colspan='5'>No verified cases found.</td></tr>";
                return;
            }
            data.forEach(c => {
                table.innerHTML += `
                    <tr>
                        <td>${c.id}</td>
                        <td>${c.title}</td>
                        <td>${c.category}</td>
                        <td>${c.status}</td>
                        <td><button onclick="expressInterest(${c.id})">Express Interest</button></td>
                    </tr>
                `;
            });
        })
        .catch(err => console.error("Error fetching cases:", err));
}

function clearCases() {
    document.getElementById("casesTable").innerHTML = "";
}

function expressInterest(caseId) {
    fetch('express_interest.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `case_id=${encodeURIComponent(caseId)}`
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message || data.error);
    })
    .catch(err => console.error("Error expressing interest:", err));
}
</script>
</body>
</html>
