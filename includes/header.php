<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f6f9; color: #333; }
        .navbar { background: #2c3e50; color: #fff; padding: 12px 30px;
                  display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: #fff; text-decoration: none; margin-left: 15px; }
        .navbar a:hover { text-decoration: underline; }
        .container { max-width: 1000px; margin: 30px auto; background: #fff;
                     padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h1, h2 { color: #2c3e50; margin-bottom: 15px; }
        .btn { display: inline-block; padding: 8px 16px; border: none; border-radius: 4px;
               cursor: pointer; text-decoration: none; font-size: 14px; }
        .btn-primary { background: #3498db; color: #fff; }
        .btn-primary:hover { background: #2980b9; }
        .btn-success { background: #27ae60; color: #fff; }
        .btn-danger  { background: #e74c3c; color: #fff; }
        .btn-warning { background: #f39c12; color: #fff; }
        .btn-secondary { background: #95a5a6; color: #fff; }
        input, textarea, select { width: 100%; padding: 8px; margin-top: 5px;
                          border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        label { display: block; margin-top: 10px; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #ecf0f1; }
        .msg-success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .msg-error   { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .toolbar { display: flex; gap: 10px; margin: 15px 0; flex-wrap: wrap; align-items: center; }
        .toolbar form { display: flex; gap: 10px; align-items: center; }
        .toolbar input, .toolbar select { width: auto; }
        .pagination { margin-top: 15px; }
        .pagination a, .pagination span {
            display: inline-block; padding: 6px 12px; margin-right: 4px;
            border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #333;
        }
        .pagination .active { background: #3498db; color: #fff; border-color: #3498db; }
    </style>
</head>
<body>
<div class="navbar">
    <div><strong>📦 Hệ thống Quản lý Sản phẩm</strong></div>
    <div>
        <?php if (isset($_SESSION['user_id'])): ?>
            👤 <?= htmlspecialchars($_SESSION['fullname'] ?? 'User') ?>
            <a href="product.php">Sản phẩm</a>
            <a href="logout.php">Đăng xuất</a>
        <?php else: ?>
            <a href="login.php">Đăng nhập</a>
            <a href="signup.php">Đăng ký</a>
        <?php endif; ?>
    </div>
</div>
<div class="container">
