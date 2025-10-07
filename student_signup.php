<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'] ?? '';

    // Check if student already exists
    $checkStudent = $pdo->prepare("SELECT * FROM students WHERE Email = ?");
    $checkStudent->execute([$email]);
    if ($checkStudent->fetch()) {
        $_SESSION['signup_error'] = "An account with this email already exists.";
        header("Location: student_signup.php");
        exit;
    }

    // Create student account
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $createStudent = $pdo->prepare("INSERT INTO students (Name, Email, PasswordHash) VALUES (?, ?, ?)");
    $createStudent->execute([$name, $email, $hash]);
    $studentID = $pdo->lastInsertId();

    // Optional: Link existing interest entries
    $linkInterest = $pdo->prepare("UPDATE InterestedStudents SET StudentID = ? WHERE LOWER(Email) = ?");
    $linkInterest->execute([$studentID, $email]);

    $_SESSION['student_id'] = $studentID;
    $_SESSION['student_name'] = $name;
    $_SESSION['signup_success'] = "Account created and interests linked!";
    header("Location: student_dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Signup</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        .signup-container {
            background-color: #fff;
            color: #212121;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            max-width: 400px;
            width: 100%;
            text-align: center;
        }
        .signup-container h1 {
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
        }
        form button {
            background-color: #0072ce;
            color: #fff;
            font-weight: bold;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
        }
        .error-message {
            color: #b00;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="signup-container">
    <h1>Create Student Account</h1>
    <?php
    if (isset($_SESSION['signup_error'])) {
        echo "<div class='error-message'>" . htmlspecialchars($_SESSION['signup_error']) . "</div>";
        unset($_SESSION['signup_error']);
    }
    ?>
    <form method="post" action="student_signup.php">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Create Password" required>
        <button type="submit">Sign Up</button>
    </form>
</div>
</body>
</html>