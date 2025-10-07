<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit;
}

$studentID = $_SESSION['student_id'];

// Get student email
$stmt = $pdo->prepare("SELECT Email FROM students WHERE StudentID = ?");
$stmt->execute([$studentID]);
$studentEmail = strtolower(trim($stmt->fetchColumn()));

// Fetch registered interests
$stmt = $pdo->prepare("
    SELECT p.ProgrammeName, p.Description, i.RegisteredAt, i.ProgrammeID
    FROM InterestedStudents i
    INNER JOIN programmes p ON i.ProgrammeID = p.ProgrammeID
    WHERE LOWER(i.Email) = ?
    ORDER BY i.RegisteredAt DESC
");
$stmt->execute([$studentEmail]);
$interests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', 'Roboto', sans-serif;
            background-color: #f4f4f9;
            margin: 40px;
            color: #212121;
        }
        .dashboard-container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }
        h1 {
            color: #0b3d91;
            text-align: center;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #e6f0ff;
            border-radius: 8px;
        }
        li strong {
            font-size: 18px;
            color: #0072ce;
        }
        small {
            color: #555;
        }
        form button {
            background-color: #b00;
            color: #fff;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
        }
        form button:hover {
            background-color: #900;
        }
        a {
            display: block;
            margin-top: 30px;
            text-align: center;
            color: #0072ce;
            font-weight: bold;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .success-message {
            color: green;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    <h1>Hello, <?= htmlspecialchars($_SESSION['student_name']) ?></h1>

    <?php if (isset($_SESSION['cancel_success'])): ?>
        <div class="success-message"><?= htmlspecialchars($_SESSION['cancel_success']) ?></div>
        <?php unset($_SESSION['cancel_success']); ?>
    <?php endif; ?>

    <h2>Your Registered Programmes:</h2>
    <ul>
        <?php foreach($interests as $i): ?>
            <li>
                <strong><?= htmlspecialchars($i['ProgrammeName']) ?></strong><br>
                <?= nl2br(htmlspecialchars($i['Description'])) ?><br>
                <small>Registered at: <?= htmlspecialchars($i['RegisteredAt']) ?></small>

                <form method="post" action="cancel_interest.php">
                    <input type="hidden" name="programme_id" value="<?= $i['ProgrammeID'] ?>">
                    <button type="submit">Cancel Interest</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>

    <a href="logout.php">Logout</a>
</div>
</body>
</html>