<?php
// login.php - Đăng nhập
require_once 'includes/db.php';

$error = '';

// Nếu đã đăng nhập rồi thì chuyển luôn sang product
if (isset($_SESSION['user_id'])) {
    header('Location: product.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';

    if (!$email || !$password) {
        $error = 'Vui lòng nhập email và mật khẩu.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // password_verify so sánh mật khẩu plain với hash đã lưu
        if ($user && password_verify($password, $user['password'])) {
            // Lưu session
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email']    = $user['email'];

            header('Location: product.php');
            exit;
        } else {
            $error = 'Email hoặc mật khẩu không đúng!';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<h1>Đăng nhập</h1>

<?php if (isset($_GET['registered'])): ?>
    <div class="msg-success">Đăng ký thành công! Vui lòng đăng nhập.</div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="msg-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" style="max-width: 400px;">
    <label>Email</label>
    <input type="email" name="email" required
           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

    <label>Mật khẩu</label>
    <input type="password" name="password" required>

    <div style="margin-top: 15px;">
        <button type="submit" class="btn btn-primary">Đăng nhập</button>
        <a href="signup.php" class="btn btn-secondary">Chưa có tài khoản? Đăng ký</a>
    </div>
</form>

<?php include 'includes/footer.php'; ?>
