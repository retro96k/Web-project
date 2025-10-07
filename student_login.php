<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM students WHERE Email = ?");
    $stmt->execute([$email]);
    $student = $stmt->fetch();

    if ($student && password_verify($password, $student['PasswordHash'])) {
        $_SESSION['student_id'] = $student['StudentID'];
        $_SESSION['student_name'] = $student['Name'];
        header("Location: student_dashboard.php");
        exit;
    } else {
        $_SESSION['login_error'] = "Invalid credentials.";
        header("Location: student_login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', 'Roboto', sans-serif;
            background-color: #0b3d91;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background-color: #fff;
            color: #212121;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }
        .login-container h1 {
            margin-bottom: 30px;
            color: #0b3d91;
        }
        form input {
            display: block;
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            font-size: 16px;
            border: 1px solid #0b3d91;
            border-radius: 8px;
            background-color: #f4f4f9;
            transition: all 0.3s ease;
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
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            width: 100%;
        }
        form button:hover {
            transform: scale(1.03);
            box-shadow: 0 0 10px #0072ce66;
        }
        .error-message {
            color: #b00;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="login-container">
    <h1>Student Login</h1>
    <?php
    if (isset($_SESSION['login_error'])) {
        echo "<div class='error-message'>" . htmlspecialchars($_SESSION['login_error']) . "</div>";
        unset($_SESSION['login_error']);
    }
    ?>
    <form method="post" action="student_login.php">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>