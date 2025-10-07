<?php
include 'db_connect.php';

$search = $_GET['search'] ?? '';

// fetch all visible programmes matching the search text
$stmt = $pdo->prepare("
    SELECT ProgrammeID, ProgrammeName, Description
    FROM programmes
    WHERE IsVisible = 1
      AND ProgrammeName LIKE ?
");
$stmt->execute(['%' . $search . '%']);
$programmes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Explore Programmes</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family: 'Segoe UI', 'Roboto', sans-serif;
    margin: 40px;
    background-color: #f4f4f9;
    color: #212121;
}
h1 {
    text-align: center;
    color: #0b3d91;
    margin-bottom: 30px;
}
form input, form button {
    display: block;
    margin: 10px auto;
    padding: 12px;
    width: 100%;
    max-width: 500px;
    font-size: 16px;
    border: 1px solid #0b3d91;
    border-radius: 8px;
    background-color: #fff;
    color: #212121;
}
form input:focus {
    border-color: #0072ce;
    box-shadow: 0 0 6px #0072ce33;
    outline: none;
}
form button {
    background-color: #0072ce;
    color: #fff;
    font-weight: bold;
    border: none;
    cursor: pointer;
}
form button:hover {
    transform: scale(1.03);
    box-shadow: 0 0 10px #0072ce66;
}
.programme-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    padding: 20px;
    margin-bottom: 30px;
}
ul {
    padding-left: 20px;
    margin-top: 10px;
}
ul li {
    padding: 6px 0;
}
mark {
    background-color: #0072ce;
    color: #fff;
    padding: 2px 6px;
    border-radius: 6px;
}
</style>
</head>
<body>

<h1>Explore Programmes</h1>

<form method="get">
    <input type="text" name="search" placeholder="Search programmes..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
</form>

<?php foreach ($programmes as $p): ?>
    <div class="programme-card">
        <h2>
            <?php
            if ($search) {
                $safeSearch = htmlspecialchars($search);
                echo preg_replace(
                    '/' . preg_quote($search, '/') . '/i',
                    "<mark>$safeSearch</mark>",
                    htmlspecialchars($p['ProgrammeName'])
                );
            } else {
                echo htmlspecialchars($p['ProgrammeName']);
            }
            ?>
        </h2>

        <p><?= nl2br(htmlspecialchars($p['Description'])) ?></p>

        <h3>Modules:</h3>
        <ul>
            <?php
            $modules = $pdo->prepare("
                SELECT m.ModuleName
                FROM modules m
                INNER JOIN programmemodules pm ON m.ModuleID = pm.ModuleID
                WHERE pm.ProgrammeID = ?
            ");
            $modules->execute([$p['ProgrammeID']]);
            foreach ($modules->fetchAll(PDO::FETCH_ASSOC) as $m):
            ?>
                <li><?= htmlspecialchars($m['ModuleName']) ?></li>
            <?php endforeach; ?>
        </ul>

        <form method="post" action="register_interest.php">
            <input type="hidden" name="programme_id" value="<?= $p['ProgrammeID'] ?>">
            <input type="text" name="student_name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <button type="submit">Register Interest</button>
        </form>
    </div>
<?php endforeach; ?>

</body>
</html>