<?php
// init.php - Khởi tạo database và bảng
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['init'])) {
    try {
        // B1: Kết nối tới MySQL (chưa chọn database)
        $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", 'root', '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);

        // B2: Tạo database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS db_products
                    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        // B3: Chọn database vừa tạo
        $pdo->exec("USE db_products");

        // B4: Tạo bảng users
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                fullname VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                address VARCHAR(255),
                birthday DATE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        // B5: Tạo bảng products
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS products (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                name VARCHAR(150) NOT NULL,
                description TEXT,
                price DECIMAL(10,2) NOT NULL DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $message = '✅ Tạo database và bảng thành công!';
        $messageType = 'success';
    } catch (PDOException $e) {
        $message = '❌ Lỗi: ' . $e->getMessage();
        $messageType = 'error';
    }
}
?>
<?php include 'includes/header.php'; ?>

<h1>Khởi tạo hệ thống</h1>
<p>Khởi tạo cơ sở dữ liệu cho hệ thống quản lý sản phẩm.</p>

<?php if ($message): ?>
    <div class="msg-<?= $messageType ?>"><?= $message ?></div>
    <?php if ($messageType === 'success'): ?>
        <p>Bạn có thể <a href="signup.php">đăng ký tài khoản</a>
           hoặc <a href="login.php">đăng nhập</a> ngay bây giờ.</p>
    <?php endif; ?>
<?php endif; ?>

<form method="POST" style="margin-top: 20px;">
    <button type="submit" name="init" class="btn btn-primary">Khởi tạo dữ liệu</button>
</form>

<?php include 'includes/footer.php'; ?>
