<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

include 'db_connect.php';

$programme_id = $_GET['id'] ?? 0;

// Fetch programme name for display
$stmt = $pdo->prepare("SELECT ProgrammeName FROM Programmes WHERE ProgrammeID = ?");
$stmt->execute([$programme_id]);
$programme = $stmt->fetch();

// Fetch interested students
$stmt = $pdo->prepare("SELECT StudentName, Email, RegisteredAt FROM InterestedStudents WHERE ProgrammeID = ?");
$stmt->execute([$programme_id]);
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Interested Students</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    text-shadow: 0 0 6px #00ffff;
    margin-bottom: 20px;
}
h2 {
    text-align: center;
    color: #fff;
    margin-bottom: 30px;
}
table {
    width: 100%;
    border-collapse: collapse;
    background-color: rgba(255,255,255,0.05);
    backdrop-filter: blur(6px);
    box-shadow: 0 4px 12px rgba(0,255,255,0.1);
}
th, td {
    padding: 12px;
    border-bottom: 1px solid #00ffff;
    text-align: left;
}
th {
    background-color: #0077cc;
    color: #fff;
    text-shadow: 0 0 4px #00ffff;
}
tr:hover {
    background-color: rgba(0,255,255,0.1);
}
.back-link {
    text-align: center;
    margin-top: 30px;
}
.back-link a {
    color: #00ffff;
    text-decoration: none;
    font-weight: bold;
}
.back-link a:hover {
    text-decoration: underline;
}
.export-btn {
    display: block;
    width: 200px;
    margin: 0 auto 20px;
    text-align: center;
    background-color: #00ffff;
    color: #1e1e2f;
    padding: 10px 0;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s ease;
}
.export-btn:hover {
    background-color: #0077cc;
}
@media (max-width: 768px) {
    body { margin: 20px; }
    table th, table td { font-size: 14px; padding: 10px; }
}
</style>
</head>
<body>

<h1>📋 Interested Students</h1>
<h2><?= htmlspecialchars($programme['ProgrammeName'] ?? 'Unknown Programme') ?></h2>

<a href="export_interested.php?id=<?= $programme_id ?>" class="export-btn">Export as CSV</a>

<table>
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Registered At</th>
</tr>
<?php foreach ($students as $s): ?>
<tr>
    <td><?= htmlspecialchars($s['StudentName']) ?></td>
    <td><?= htmlspecialchars($s['Email']) ?></td>
    <td><?= htmlspecialchars($s['RegisteredAt']) ?></td>
</tr>
<?php endforeach; ?>
</table>

<div class="back-link">
    <p><a href="admin_dashboard.php">← Back to Dashboard</a></p>
</div>

</body>
</html>
