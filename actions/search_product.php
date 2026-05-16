<?php
// actions/search_product.php
// Vì logic tìm kiếm đã nằm sẵn trong product.php (đọc $_GET['keyword']),
// file này chỉ làm nhiệm vụ chuyển hướng để đúng cấu trúc đề yêu cầu.

$keyword = trim($_GET['keyword'] ?? $_POST['keyword'] ?? '');
header('Location: ../product.php?keyword=' . urlencode($keyword));
exit;
