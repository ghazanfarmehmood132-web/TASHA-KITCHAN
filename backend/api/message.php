<?php
// Contact / feedback message database me save karo
header('Content-Type: application/json');
require '../config.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');
$type = trim($_POST['type'] ?? 'contact');

if ($message === '') {
    http_response_code(400);
    echo json_encode(['message' => 'Message likhein.']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO messages (name, email, message, type) VALUES (?, ?, ?, ?)");
$stmt->execute([$name, $email, $message, $type]);
echo json_encode(['message' => 'Message mil gaya. Shukriya!']);
