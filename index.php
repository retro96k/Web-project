<?php
session_start();
include 'db_connect.php';

if (isset($_SESSION['student_id'])) {
    header("Location: student_dashboard.php");
    exit;
}
if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit;
}

// Fetch featured programmes
$featured = $pdo->query("
    SELECT ProgrammeID, ProgrammeName, Description
    FROM programmes
    WHERE IsVisible = 1
    ORDER BY ProgrammeID ASC
    LIMIT 3
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Programme Explorer Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', 'Roboto', sans-serif;
            background-color: #f9f9fc;
            color: #333;
        }

        .top-header {
            display: flex;
            justify-content: flex-end;
            padding: 15px 30px;
            background-color: #f0f0f5;
        }

        .admin-link {
            color: #0072ce;
            font-weight: bold;
            text-decoration: none;
            font-size: 1em;
        }

        .admin-link:hover {
            text-decoration: underline;
        }

        .hero {
            background: url('hero-campus.jpg') center/cover no-repeat;
            padding: 80px 20px 40px;
            text-align: center;
            color: #fff;
            background-color: #005ea3;
        }

        .hero h1 {
            font-size: 3em;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.2em;
            max-width: 700px;
            margin: auto;
        }

        .tiles {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            margin: 40px auto;
            max-width: 900px;
        }

        .tile {
            background-color: #0072ce;
            color: #fff;
            width: 180px;
            height: 180px;
            border-radius: 20px;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1em;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }

        .tile i {
            font-size: 3em;
            margin-bottom: 10px;
        }

        .tile:hover {
            background-color: #005ea3;
            transform: translateY(-5px);
        }

        .section {
            padding: 40px 20px;
            max-width: 1000px;
            margin: auto;
        }

        .section h2 {
            text-align: center;
            color: #005ea3;
            margin-bottom: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .card {
            background-color: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-4px);
        }

        .card h3 {
            color: #0b3d91;
            margin-bottom: 10px;
        }

        .card a {
            display: inline-block;
            margin-top: 10px;
            color: #0072ce;
            font-weight: bold;
            text-decoration: none;
        }

        .card a:hover {
            text-decoration: underline;
        }

        .events ul {
            list-style: none;
            padding-left: 0;
        }

        .events li {
            background-color: #eef4ff;
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 8px;
        }

        footer {
            text-align: center;
            padding: 30px;
            background-color: #f0f0f5;
            color: #555;
            font-size: 14px;
        }

        footer a {
            color: #0072ce;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .tile {
                width: 140px;
                height: 140px;
                font-size: 0.9em;
            }

            .tile i {
                font-size: 2.5em;
            }
        }
    </style>
</head>
<body>

<header class="top-header">
    <a href="admin_login.php" class="admin-link"><i class="fa-solid fa-user-shield"></i> Admin Login</a>
</header>

<div class="hero">
    <h1>Welcome to Programme Explorer</h1>
    <p>Discover your future. Explore university programmes, meet faculty, and register your interest in just a few clicks.</p>
</div>

<div class="tiles">
    <a href="student_login.php" class="tile"><i class="fa-solid fa-user-graduate"></i>Student Login</a>
    <a href="student_signup.php" class="tile"><i class="fa-solid fa-user-plus"></i>Student Sign Up</a>
    <a href="explore.php" class="tile"><i class="fa-solid fa-compass"></i>Explore Programmes</a>
</div>

<div class="section">
    <h2>Featured Programmes</h2>
    <div class="cards">
        <?php foreach ($featured as $p): ?>
        <div class="card">
            <h3><?= htmlspecialchars($p['ProgrammeName']) ?></h3>
            <p><?= nl2br(htmlspecialchars($p['Description'])) ?></p>
            <a href="explore.php?search=<?= urlencode($p['ProgrammeName']) ?>">Explore</a>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="section events">
    <h2>Upcoming Events</h2>
    <ul>
        <li>🎤 Guest Lecture: “Future of AI” – Oct 10</li>
        <li>📢 Interest Registration Deadline – Oct 15</li>
        <li>🧪 Module Showcase Week – Oct 20–24</li>
    </ul>
</div>

<footer>
    &copy; <?= date('Y') ?> Programme Explorer Portal |
    <a href="contact.php">Contact Us</a>
</footer>

</body>
</html>