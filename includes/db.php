<?php
// includes/db.php - Kết nối cơ sở dữ liệu bằng PDO

// Cấu hình - chỉnh lại cho phù hợp với máy bạn nếu cần
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // XAMPP mặc định để rỗng. Laragon cũng rỗng.
define('DB_NAME', 'db_products');

// Bắt đầu session ở đây để mọi file include đều có session sẵn
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Kết nối CSDL thất bại: " . $e->getMessage()
        . "<br>Hãy chạy <a href='init.php'>init.php</a> trước.");
}
