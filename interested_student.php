<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

include 'db_connect.php';

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteID = intval($_POST['delete_id']);
    $stmt = $pdo->prepare("DELETE FROM InterestedStudents WHERE InterestID = ?");
    $stmt->execute([$deleteID]);
    $_SESSION['delete_success'] = "Interest entry deleted successfully.";
    header("Location: interested_students.php");
    exit;
}

// Fetch all interests
$stmt = $pdo->prepare("
    SELECT i.InterestID, i.StudentName, i.Email, p.ProgrammeName, i.RegisteredAt
    FROM InterestedStudents i
    INNER JOIN programmes p ON i.ProgrammeID = p.ProgrammeID
    ORDER BY i.RegisteredAt DESC
");
$stmt->execute();
$interests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Interested Students</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', 'Roboto', sans-serif;
            background: linear-gradient(135deg, #1e1e2f, #2c3e50);
            color: #ecf0f1;
            padding: 40px;
        }
        .container {
            max-width: 1000px;
            margin: auto;
            background-color: #fff;
            color: #212121;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
        }
        h1 {
            text-align: center;
            color: #0b3d91;
            margin-bottom: 30px;
        }
        .success {
            color: green;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }
        th {
            background-color: #0072ce;
            color: #fff;
        }
        tr:hover {
            background-color: #f0f8ff;
        }
        form {
            display: inline;
        }
        .delete-btn {
            background-color: #b00;
            color: #fff;
            border: none;
            padding: 6px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .delete-btn:hover {
            background-color: #900;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: #0072ce;
            font-weight: bold;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>📋 Interested Students</h1>

    <?php if (isset($_SESSION['delete_success'])): ?>
        <div class="success"><?= htmlspecialchars($_SESSION['delete_success']) ?></div>
        <?php unset($_SESSION['delete_success']); ?>
    <?php endif; ?>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Programme</th>
            <th>Registered At</th>
            <th>Action</th>
        </tr>
        <?php foreach ($interests as $entry): ?>
        <tr>
            <td><?= htmlspecialchars($entry['StudentName']) ?></td>
            <td><?= htmlspecialchars($entry['Email']) ?></td>
            <td><?= htmlspecialchars($entry['ProgrammeName']) ?></td>
            <td><?= htmlspecialchars($entry['RegisteredAt']) ?></td>
            <td>
                <form method="post" action="interested_students.php" onsubmit="return confirm('Are you sure you want to delete this entry?');">
                    <input type="hidden" name="delete_id" value="<?= $entry['InterestID'] ?>">
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>
</div>
</body>
</html>