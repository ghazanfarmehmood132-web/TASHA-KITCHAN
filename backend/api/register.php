<?php
// Register new user (password saved as hash)
header('Content-Type: application/json');
require '../config.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $password === '') {
    http_response_code(400);
    echo json_encode(['message' => 'Saari details dein.']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
    echo json_encode(['message' => 'Registration successful. Now login.']);
} catch (PDOException $e) {
    http_response_code(400);
    echo json_encode(['message' => 'Ye email pehle se registered hai.']);
}
