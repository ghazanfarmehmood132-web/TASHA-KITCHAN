<?php
// Cart ka order database me save karo (orders + order_items tables)
header('Content-Type: application/json');
require '../config.php';

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$cart = json_decode($_POST['cart'] ?? '[]', true);

if ($name === '' || $phone === '' || $address === '' || empty($cart)) {
    http_response_code(400);
    echo json_encode(['message' => 'Details poori dein.']);
    exit;
}

$total = 0;
foreach ($cart as $item) {
    $total += (int)$item['price'] * (int)$item['qty'];
}

$stmt = $pdo->prepare("INSERT INTO orders (customer_name, phone, address, total) VALUES (?, ?, ?, ?)");
$stmt->execute([$name, $phone, $address, $total]);
$orderId = $pdo->lastInsertId();

$itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_name, price, quantity) VALUES (?, ?, ?, ?)");
foreach ($cart as $item) {
    $itemStmt->execute([$orderId, $item['name'], (int)$item['price'], (int)$item['qty']]);
}

echo json_encode(['message' => 'Order mil gaya. Order number: ' . $orderId . '. Shukriya!']);
