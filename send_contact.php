<?php
include 'db_connect.php';

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$message = trim($_POST['message']);

if ($name && $email && $message) {
    $stmt = $pdo->prepare("INSERT INTO contact_messages (Name, Email, Message, SentAt) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$name, $email, $message]);
    header("Location: contact.php?success=Thank you for your message!");
    exit;
} else {
    header("Location: contact.php?success=Please fill out all fields.");
    exit;
}