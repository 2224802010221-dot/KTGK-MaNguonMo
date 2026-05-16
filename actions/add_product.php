<?php
// actions/add_product.php
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../product.php');
    exit;
}

$name        = trim($_POST['name']        ?? '');
$description = trim($_POST['description'] ?? '');
$price       = (float)($_POST['price']    ?? 0);

if ($name === '' || $price < 0) {
    header('Location: ../product.php?error=invalid');
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO products (user_id, name, description, price, created_at, updated_at)
    VALUES (?, ?, ?, ?, NOW(), NOW())
");
$stmt->execute([$_SESSION['user_id'], $name, $description, $price]);

header('Location: ../product.php?msg=added');
exit;
