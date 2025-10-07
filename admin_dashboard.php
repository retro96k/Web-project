<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

include 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Segoe UI', 'Roboto', 'Helvetica Neue', sans-serif;
    margin: 0;
    padding: 40px;
    background: linear-gradient(135deg, #1e1e2f, #2c3e50);
    color: #ecf0f1;
    overflow-x: hidden;
}

h1 {
    text-align: center;
    color: #00ffff;
    text-shadow: 0 0 10px #00ffff, 0 0 20px #00ffff;
    margin-bottom: 50px;
    animation: glow 2s ease-in-out infinite alternate;
}

@keyframes glow {
    0% { text-shadow: 0 0 10px #00ffff, 0 0 20px #00ffff; }
    100% { text-shadow: 0 0 20px #00ffff, 0 0 40px #00ffff; }
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 30px;
    justify-items: center;
    margin-bottom: 50px;
}

.shortcut-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    width: 180px;
    height: 180px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(8px);
    border-radius: 20px;
    text-decoration: none;
    color: #00ffff;
    font-weight: bold;
    font-size: 1.1em;
    box-shadow: 0 0 10px #00ffff50;
    transition: all 0.3s ease;
    position: relative;
    overflow: visible;
    cursor: pointer;
}

.shortcut-btn i {
    font-size: 3.5em;
    margin-bottom: 10px;
    transition: transform 0.3s ease;
}

.shortcut-btn:hover {
    background: rgba(0,255,255,0.1);
    color: #fff;
    transform: translateY(-5px);
    box-shadow: 0 0 30px #00ffff70, 0 0 60px #00ffff40 inset;
}

.shortcut-btn:hover i {
    transform: rotate(20deg) scale(1.2);
}

/* Logout */
.logout {
    text-align: center;
    margin-top: 20px;
}

.logout a {
    color: #00ffff;
    text-decoration: none;
    font-weight: bold;
    font-size: 1.1em;
    transition: all 0.3s ease;
}

.logout a:hover {
    text-decoration: underline;
    text-shadow: 0 0 10px #00ffff;
}

/* Responsive */
@media (max-width: 768px) {
    .shortcut-btn {
        width: 140px;
        height: 140px;
        font-size: 0.9em;
    }

    .shortcut-btn i {
        font-size: 2.5em;
    }
}
</style>
</head>
<body>

<h1>👨‍💼 Welcome to the Admin Dashboard</h1>

<div class="dashboard-grid">
    <a href="edit_programme.php" class="shortcut-btn">
        <i class="fa-solid fa-pen-to-square"></i>
        Edit Programmes
    </a>

    <a href="manage_modules.php" class="shortcut-btn">
        <i class="fa-solid fa-book"></i>
        Manage Modules
    </a>

    <a href="edit_staff.php?id=1" class="shortcut-btn">
        <i class="fa-solid fa-user-pen"></i>
        Edit Staff
    </a>

    <a href="interested_student.php" class="shortcut-btn">
        <i class="fa-solid fa-user-check"></i>
        Interested Students
    </a>
</div>

<div class="logout">
    <a href="logout.php">🚪 Logout</a>
</div>

</body>
</html>