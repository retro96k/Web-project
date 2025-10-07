<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

include 'db_connect.php';

// Handle form submission (update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ProgrammeID'])) {
    $programme_id = $_POST['ProgrammeID'];
    $name = $_POST['ProgrammeName'] ?? '';
    $description = $_POST['Description'] ?? '';
    $is_visible = isset($_POST['IsVisible']) ? 1 : 0;

    if ($programme_id && $name) {
        $stmt = $pdo->prepare("UPDATE Programmes SET ProgrammeName = ?, Description = ?, IsVisible = ? WHERE ProgrammeID = ?");
        $stmt->execute([$name, $description, $is_visible, $programme_id]);
    }

    header("Location: edit_programme.php?highlight=" . $programme_id);
    exit;
}

// Handle deletion
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $pdo->prepare("DELETE FROM Programmes WHERE ProgrammeID = ?");
    $stmt->execute([$delete_id]);
    header("Location: edit_programme.php");
    exit;
}

// Fetch all programmes
$programmes = $pdo->query("SELECT ProgrammeID, ProgrammeName, Description, IsVisible FROM Programmes")->fetchAll();
$highlight_id = $_GET['highlight'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Programmes</title>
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
    margin-bottom: 20px;
    animation: glow 2s ease-in-out infinite alternate;
}
@keyframes glow {
    0% { text-shadow: 0 0 10px #00ffff, 0 0 20px #00ffff; }
    100% { text-shadow: 0 0 20px #00ffff, 0 0 40px #00ffff; }
}

/* Add button */
.add-btn { 
    display: inline-block;
    background-color: #4dff4d; 
    color: #1e1e2f; 
    padding: 8px 16px; 
    border-radius: 6px; 
    font-weight: bold; 
    text-decoration: none; 
    transition: all 0.3s ease; 
    margin-bottom: 20px;
}
.add-btn:hover { background-color: #00cc00; }

/* Table */
.admin-table {
    width: 100%;
    border-collapse: collapse;
    background-color: rgba(255,255,255,0.05);
    backdrop-filter: blur(6px);
    box-shadow: 0 4px 12px rgba(0,255,255,0.1);
    margin-bottom: 30px;
}
.admin-table th, .admin-table td {
    padding: 12px;
    border-bottom: 1px solid #00ffff33;
    text-align: left;
}
.admin-table th {
    background-color: #0077cc;
    color: #fff;
    text-shadow: 0 0 4px #00ffff;
}
.admin-table tr:hover { background-color: rgba(0,255,255,0.1); cursor: pointer; }
.admin-table tr.highlight { background-color: rgba(0,255,255,0.3); }

/* Action buttons */
.action-btn {
    display: inline-block;
    padding: 4px 10px;
    margin-right: 5px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    font-size: 0.9em;
    transition: all 0.3s ease;
    color: #1e1e2f;
}
.edit-btn { background-color: #00ffff; }
.edit-btn:hover { background-color: #0077cc; }
.delete-btn { background-color: #ff4d4d; }
.delete-btn:hover { background-color: #cc0000; }

/* Edit Form */
.programme-form {
    max-width: 600px;
    margin: 0 auto;
    background-color: rgba(255,255,255,0.05);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,255,255,0.1);
    backdrop-filter: blur(6px);
}
.programme-form label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #00ffff;
}
.programme-form input[type="text"],
.programme-form textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #00ffff;
    border-radius: 8px;
    background-color: rgba(255,255,255,0.1);
    color: #fff;
    font-size: 16px;
    backdrop-filter: blur(4px);
}
.programme-form input[type="checkbox"] { margin-right: 8px; }
.programme-form button {
    background: linear-gradient(135deg, #00ffff, #0077cc);
    color: #1e1e2f;
    font-weight: bold;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.programme-form button:hover { background-color: #0077cc; transform: scale(1.05); }

/* Back link */
.back-link { text-align: center; margin-top: 20px; }
.back-link a { color: #00ffff; text-decoration: none; font-weight: bold; }
.back-link a:hover { text-decoration: underline; text-shadow: 0 0 10px #00ffff; }

/* Responsive */
@media (max-width: 768px) {
    body { margin: 20px; }
    .programme-form { padding: 20px; }
    .admin-table th, .admin-table td { font-size: 14px; padding: 10px; }
    .action-btn { font-size: 0.8em; padding: 3px 8px; }
}
</style>
</head>
<body>

<h1>✏️ Edit Programmes</h1>

<!-- Add New Programme Button -->
<div style="text-align:center;">
    <a href="add_programme.php" class="add-btn">➕ Add New Programme</a>
</div>

<!-- Programme Table -->
<table class="admin-table" id="programme-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Visible</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($programmes as $prog): ?>
        <tr data-id="<?= $prog['ProgrammeID'] ?>" 
            data-name="<?= htmlspecialchars($prog['ProgrammeName']) ?>" 
            data-desc="<?= htmlspecialchars($prog['Description']) ?>" 
            data-visible="<?= $prog['IsVisible'] ?>"
            class="<?= $highlight_id == $prog['ProgrammeID'] ? 'highlight' : '' ?>">
            <td><?= $prog['ProgrammeID'] ?></td>
            <td><?= htmlspecialchars($prog['ProgrammeName']) ?></td>
            <td><?= htmlspecialchars($prog['Description']) ?></td>
            <td><?= $prog['IsVisible'] ? 'Yes' : 'No' ?></td>
            <td>
                <a href="#" class="action-btn edit-btn" onclick="populateForm(<?= $prog['ProgrammeID'] ?>); return false;">✏️ Edit</a>
                <a href="edit_programme.php?delete_id=<?= $prog['ProgrammeID'] ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this programme?');">🗑️ Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Edit Form -->
<form method="post" class="programme-form" id="edit-form">
    <input type="hidden" name="ProgrammeID" id="ProgrammeID">
    <label for="ProgrammeName">Programme Name:</label>
    <input type="text" name="ProgrammeName" id="ProgrammeName" required>

    <label for="Description">Description:</label>
    <textarea name="Description" id="Description" rows="5"></textarea>

    <label>
        <input type="checkbox" name="IsVisible" id="IsVisible">
        Visible to Students
    </label>

    <button type="submit">💾 Save Changes</button>
</form>

<div class="back-link">
    <p><a href="admin_dashboard.php">← Back to Dashboard</a></p>
</div>

<script>
// Populate form when clicking table row
document.querySelectorAll('#programme-table tbody tr').forEach(row => {
    row.addEventListener('click', function(){
        populateForm(this.dataset.id);
    });
});

// Function to populate form based on ID
function populateForm(id){
    const row = document.querySelector('#programme-table tbody tr[data-id="'+id+'"]');
    if(!row) return;
    document.getElementById('ProgrammeID').value = row.dataset.id;
    document.getElementById('ProgrammeName').value = row.dataset.name;
    document.getElementById('Description').value = row.dataset.desc;
    document.getElementById('IsVisible').checked = row.dataset.visible == 1;
    row.scrollIntoView({behavior:"smooth"});
}
</script>

</body>
</html>
