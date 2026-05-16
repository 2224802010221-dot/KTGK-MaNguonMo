<?php
// actions/edit_product.php
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../product.php');
    exit;
}

$id          = (int)($_POST['id']         ?? 0);
$name        = trim($_POST['name']        ?? '');
$description = trim($_POST['description'] ?? '');
$price       = (float)($_POST['price']    ?? 0);

if ($id <= 0 || $name === '' || $price < 0) {
    header('Location: ../product.php?error=invalid');
    exit;
}

// QUAN TRỌNG: WHERE user_id = ? để user không sửa được sản phẩm của người khác
$stmt = $pdo->prepare("
    UPDATE products
    SET name = ?, description = ?, price = ?, updated_at = NOW()
    WHERE id = ? AND user_id = ?
");
$stmt->execute([$name, $description, $price, $id, $_SESSION['user_id']]);

header('Location: ../product.php?msg=updated');
exit;
