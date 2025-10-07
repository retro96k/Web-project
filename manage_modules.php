<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

include 'db_connect.php';

// Handle deletion if a delete request is sent
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $pdo->prepare("DELETE FROM Modules WHERE ModuleID = ?");
    $stmt->execute([$delete_id]);
    header("Location: manage_modules.php");
    exit;
}

// Fetch all modules
$modules = $pdo->query("
    SELECT m.ModuleID, m.ModuleName, s.Name AS Leader
    FROM Modules m
    LEFT JOIN Staff s ON m.ModuleLeaderID = s.StaffID
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Modules</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', sans-serif;
    margin: 40px;
    background: linear-gradient(135deg, #1e1e2f, #2c3e50);
    color: #ecf0f1;
}

h1 {
    text-align: center;
    color: #00ffff;
    text-shadow: 0 0 10px #00ffff, 0 0 20px #00ffff;
    margin-bottom: 40px;
    animation: glow 2s ease-in-out infinite alternate;
}

@keyframes glow {
    0% { text-shadow: 0 0 10px #00ffff, 0 0 20px #00ffff; }
    100% { text-shadow: 0 0 20px #00ffff, 0 0 40px #00ffff; }
}

/* Table styling */
.admin-table {
    width: 100%;
    border-collapse: collapse;
    background-color: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(6px);
    box-shadow: 0 4px 12px rgba(0, 255, 255, 0.1);
    margin-bottom: 20px;
}

.admin-table th, .admin-table td {
    padding: 12px;
    border-bottom: 1px solid #00ffff33;
    text-align: left;
    font-size: 0.95em;
}

.admin-table th {
    background-color: #0077cc;
    color: #fff;
    text-shadow: 0 0 4px #00ffff;
}

.admin-table tr:hover {
    background-color: rgba(0, 255, 255, 0.1);
}

/* Action buttons */
.action-btn {
    display: inline-block;
    padding: 6px 12px;
    margin-right: 5px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s ease;
    color: #1e1e2f;
}

.edit-btn { background-color: #00ffff; }
.edit-btn:hover { background-color: #0077cc; }

.delete-btn { background-color: #ff4d4d; }
.delete-btn:hover { background-color: #cc0000; }

.add-btn { background-color: #4dff4d; }
.add-btn:hover { background-color: #00cc00; }

/* Back link */
.back-link {
    text-align: center;
    margin-top: 20px;
}

.back-link a {
    color: #00ffff;
    text-decoration: none;
    font-weight: bold;
}

.back-link a:hover {
    text-decoration: underline;
    text-shadow: 0 0 10px #00ffff;
}

/* Responsive */
@media (max-width: 768px) {
    .admin-table th, .admin-table td {
        padding: 10px;
        font-size: 0.85em;
    }

    .action-btn {
        padding: 5px 10px;
        font-size: 0.8em;
        margin-right: 3px;
    }
}
</style>
</head>
<body>

<h1>📚 Manage Modules</h1>

<table class="admin-table">
    <thead>
        <tr>
            <th>Module Name</th>
            <th>Leader</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($modules as $m): ?>
            <tr>
                <td><?= htmlspecialchars($m['ModuleName']) ?></td>
                <td><?= htmlspecialchars($m['Leader']) ?></td>
                <td>
                    <a href="edit_module.php?id=<?= $m['ModuleID'] ?>" class="action-btn edit-btn">
                        ✏️ Edit
                    </a>
                    <a href="manage_modules.php?delete_id=<?= $m['ModuleID'] ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this module?');">
                        🗑️ Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div style="text-align: center; margin-bottom: 20px;">
    <a href="add_module.php" class="action-btn add-btn">➕ Add New Module</a>
</div>

<div class="back-link">
    <p><a href="admin_dashboard.php">← Back to Dashboard</a></p>
</div>

</body>
</html>
