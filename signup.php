<?php
// signup.php - Đăng ký tài khoản mới
require_once 'includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy & làm sạch dữ liệu
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';
    $birthday = $_POST['birthday']      ?? null;
    $address  = trim($_POST['address']  ?? '');

    // Validate cơ bản
    if (!$fullname || !$email || !$password) {
        $error = 'Vui lòng nhập đầy đủ họ tên, email và mật khẩu.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email không hợp lệ.';
    } elseif (strlen($password) < 6) {
        $error = 'Mật khẩu phải có ít nhất 6 ký tự.';
    } else {
        // Kiểm tra email trùng
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'Email này đã được đăng ký. Vui lòng dùng email khác.';
        } else {
            // Hash mật khẩu (KHÔNG BAO GIỜ lưu plain text)
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $insert = $pdo->prepare("
                INSERT INTO users (fullname, email, password, address, birthday)
                VALUES (?, ?, ?, ?, ?)
            ");
            $insert->execute([$fullname, $email, $hash, $address, $birthday ?: null]);

            // Đăng ký xong → chuyển sang login
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<h1>Đăng ký tài khoản</h1>

<?php if ($error): ?>
    <div class="msg-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" style="max-width: 500px;">
    <label>Họ và tên *</label>
    <input type="text" name="fullname" required
           value="<?= htmlspecialchars($_POST['fullname'] ?? '') ?>">

    <label>Email *</label>
    <input type="email" name="email" required
           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

    <label>Mật khẩu * (ít nhất 6 ký tự)</label>
    <input type="password" name="password" required minlength="6">

    <label>Ngày sinh</label>
    <input type="date" name="birthday"
           value="<?= htmlspecialchars($_POST['birthday'] ?? '') ?>">

    <label>Địa chỉ</label>
    <input type="text" name="address"
           value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">

    <div style="margin-top: 15px;">
        <button type="submit" class="btn btn-success">Đăng ký</button>
        <a href="login.php" class="btn btn-secondary">Đã có tài khoản? Đăng nhập</a>
    </div>
</form>

<?php include 'includes/footer.php'; ?>
