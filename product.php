<?php
// product.php - Trang quản lý sản phẩm chính
require_once 'includes/db.php';

// ===== KIỂM TRA ĐĂNG NHẬP =====
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];

// ===== LẤY THAM SỐ TỪ URL =====
$keyword = trim($_GET['keyword'] ?? '');
$sort    = $_GET['sort']  ?? 'created_at'; // mặc định sắp xếp theo ngày tạo
$order   = $_GET['order'] ?? 'DESC';       // mặc định giảm dần

// Whitelist để tránh SQL injection trong ORDER BY (KHÔNG BIND ĐƯỢC)
$allowedSort  = ['name', 'price', 'created_at'];
$allowedOrder = ['ASC', 'DESC'];
if (!in_array($sort, $allowedSort))   $sort  = 'created_at';
if (!in_array($order, $allowedOrder)) $order = 'DESC';

// ===== PHÂN TRANG =====
$perPage     = 5;
$currentPage = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($currentPage - 1) * $perPage;

// ===== ĐẾM TỔNG SẢN PHẨM (để tính số trang) =====
$countSql = "SELECT COUNT(*) FROM products WHERE user_id = ?";
$params   = [$user_id];

if ($keyword !== '') {
    $countSql .= " AND name LIKE ?";
    $params[]  = '%' . $keyword . '%';
}

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalItems = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalItems / $perPage));

// ===== LẤY DANH SÁCH SẢN PHẨM CỦA TRANG HIỆN TẠI =====
$sql = "SELECT * FROM products WHERE user_id = ?";
$params = [$user_id];

if ($keyword !== '') {
    $sql .= " AND name LIKE ?";
    $params[] = '%' . $keyword . '%';
}

// ORDER BY: chỉ chèn biến đã whitelist, KHÔNG bao giờ chèn $_GET trực tiếp
$sql .= " ORDER BY $sort $order LIMIT $perPage OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Hàm helper tạo URL phân trang giữ nguyên filter hiện tại
function pageUrl($page) {
    $params = $_GET;
    $params['page'] = $page;
    return '?' . http_build_query($params);
}
?>
<?php include 'includes/header.php'; ?>

<h1>Danh sách sản phẩm</h1>

<?php if (isset($_GET['msg'])): ?>
    <div class="msg-success">
        <?php
        $msgs = [
            'added'   => '✅ Đã thêm sản phẩm mới.',
            'updated' => '✅ Đã cập nhật sản phẩm.',
            'deleted' => '✅ Đã xóa sản phẩm.',
        ];
        echo $msgs[$_GET['msg']] ?? '';
        ?>
    </div>
<?php endif; ?>

<!-- TOOLBAR: tìm kiếm + sắp xếp + nút thêm -->
<div class="toolbar">
    <form method="GET" action="product.php">
        <input type="text" name="keyword" placeholder="🔍 Tìm theo tên sản phẩm..."
               value="<?= htmlspecialchars($keyword) ?>" style="width: 220px;">

        <select name="sort">
            <option value="created_at" <?= $sort === 'created_at' ? 'selected' : '' ?>>Ngày tạo</option>
            <option value="price"      <?= $sort === 'price'      ? 'selected' : '' ?>>Giá</option>
            <option value="name"       <?= $sort === 'name'       ? 'selected' : '' ?>>Tên</option>
        </select>

        <select name="order">
            <option value="DESC" <?= $order === 'DESC' ? 'selected' : '' ?>>Giảm dần</option>
            <option value="ASC"  <?= $order === 'ASC'  ? 'selected' : '' ?>>Tăng dần</option>
        </select>

        <button type="submit" class="btn btn-primary">Áp dụng</button>
        <?php if ($keyword || $sort !== 'created_at' || $order !== 'DESC'): ?>
            <a href="product.php" class="btn btn-secondary">Xóa lọc</a>
        <?php endif; ?>
    </form>

    <a href="#form-add" class="btn btn-success">➕ Thêm sản phẩm</a>
</div>

<!-- BẢNG SẢN PHẨM -->
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Mô tả</th>
            <th>Giá</th>
            <th>Ngày tạo</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($products) === 0): ?>
            <tr><td colspan="6" style="text-align:center; padding: 20px; color: #777;">
                Không có sản phẩm nào.
            </td></tr>
        <?php else: foreach ($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                <td><?= htmlspecialchars(mb_strimwidth($p['description'] ?? '', 0, 60, '...')) ?></td>
                <td><?= number_format($p['price'], 0, ',', '.') ?> đ</td>
                <td><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
                <td>
                    <a href="?edit=<?= $p['id'] ?>" class="btn btn-warning">✏ Sửa</a>
                    <a href="actions/delete_product.php?id=<?= $p['id'] ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                        ❌ Xóa
                    </a>
                </td>
            </tr>
        <?php endforeach; endif; ?>
    </tbody>
</table>

<!-- PHÂN TRANG -->
<?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php if ($currentPage > 1): ?>
            <a href="<?= pageUrl($currentPage - 1) ?>">« Trước</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php if ($i === $currentPage): ?>
                <span class="active"><?= $i ?></span>
            <?php else: ?>
                <a href="<?= pageUrl($i) ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
            <a href="<?= pageUrl($currentPage + 1) ?>">Sau »</a>
        <?php endif; ?>

        <span style="margin-left: 10px; color: #777;">
            Trang <?= $currentPage ?>/<?= $totalPages ?> — Tổng: <?= $totalItems ?> sản phẩm
        </span>
    </div>
<?php endif; ?>

<!-- FORM THÊM / SỬA SẢN PHẨM -->
<?php
$editing = null;
if (isset($_GET['edit'])) {
    $editStmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND user_id = ?");
    $editStmt->execute([(int)$_GET['edit'], $user_id]);
    $editing = $editStmt->fetch();
}
?>

<hr style="margin: 30px 0;">

<h2 id="form-add"><?= $editing ? '✏ Sửa sản phẩm' : '➕ Thêm sản phẩm mới' ?></h2>

<form method="POST"
      action="<?= $editing ? 'actions/edit_product.php' : 'actions/add_product.php' ?>"
      style="max-width: 600px;">

    <?php if ($editing): ?>
        <input type="hidden" name="id" value="<?= $editing['id'] ?>">
    <?php endif; ?>

    <label>Tên sản phẩm *</label>
    <input type="text" name="name" required
           value="<?= htmlspecialchars($editing['name'] ?? '') ?>">

    <label>Mô tả</label>
    <textarea name="description" rows="3"><?= htmlspecialchars($editing['description'] ?? '') ?></textarea>

    <label>Giá (VNĐ) *</label>
    <input type="number" name="price" step="0.01" min="0" required
           value="<?= htmlspecialchars($editing['price'] ?? '0') ?>">

    <div style="margin-top: 15px;">
        <button type="submit" class="btn btn-success">
            <?= $editing ? 'Cập nhật' : 'Thêm mới' ?>
        </button>
        <?php if ($editing): ?>
            <a href="product.php" class="btn btn-secondary">Hủy</a>
        <?php endif; ?>
    </div>
</form>

<?php include 'includes/footer.php'; ?>
