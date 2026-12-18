<?php
// Saare products database se laa kar JSON me do
header('Content-Type: application/json');
require '../config.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY id");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
