<?php
// User login check karo
header('Content-Type: application/json');
session_start();
require '../config.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    echo json_encode(['message' => 'Welcome, ' . $user['name'] . '!']);
} else {
    http_response_code(401);
    echo json_encode(['message' => 'Email ya password ghalat hai.']);
}
