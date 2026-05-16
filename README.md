# Hệ thống Quản lý Sản phẩm + Quản lý Người dùng

> Bài kiểm tra giữa kỳ — Môn **Thực hành Phát triển Phần mềm Mã nguồn mở**

Ứng dụng web PHP + MySQL cho phép người dùng đăng ký, đăng nhập và quản lý danh sách sản phẩm của riêng mình (CRUD đầy đủ).

## 🚀 Tính năng

### Phần bắt buộc
- ✅ Khởi tạo database tự động qua `init.php`
- ✅ Đăng ký tài khoản (kiểm tra email trùng lặp, mã hóa mật khẩu)
- ✅ Đăng nhập / Đăng xuất bằng session
- ✅ Mỗi user chỉ thấy và quản lý sản phẩm của chính mình
- ✅ Thêm / Sửa / Xóa / Tìm kiếm sản phẩm theo tên

### Phần cộng điểm
- ✅ Phân trang (5 sản phẩm / trang)
- ✅ Sắp xếp theo Tên / Giá / Ngày tạo (tăng / giảm dần)
- ✅ Xác nhận trước khi xóa (JavaScript `confirm`)

## 🛠 Công nghệ

- **Backend:** PHP 7.4+ (PDO MySQL)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5 + CSS3 thuần (không dùng framework)
- **Bảo mật:** `password_hash` (bcrypt), Prepared Statements, `htmlspecialchars` chống XSS

## 📁 Cấu trúc thư mục

```
project/
├── init.php              # Khởi tạo database
├── signup.php            # Đăng ký
├── login.php             # Đăng nhập
├── logout.php            # Đăng xuất
├── product.php           # Trang quản lý chính
├── includes/
│   ├── db.php            # Kết nối database (PDO)
│   ├── header.php        # Header + CSS chung
│   └── footer.php        # Footer chung
└── actions/
    ├── add_product.php
    ├── edit_product.php
    ├── delete_product.php
    └── search_product.php
```

## ⚙ Cài đặt

### Yêu cầu
- Laragon / XAMPP / WAMP (có sẵn Apache + PHP + MySQL)
- Trình duyệt web bất kỳ

### Các bước

1. **Clone repo:**
   ```bash
   git clone https://github.com/<username>/<ten-repo>.git
   ```

2. **Copy vào web root:**
   - Laragon: `C:\laragon\www\`
   - XAMPP: `C:\xampp\htdocs\`

3. **Khởi động Apache + MySQL** (Laragon: bấm Start All)

4. **Cấu hình DB** (nếu khác mặc định) — sửa `includes/db.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'db_products');
   ```

5. **Truy cập** `http://localhost/project/init.php` → bấm **"Khởi tạo dữ liệu"**

6. **Đăng ký** tài khoản tại `signup.php` → **Đăng nhập** → bắt đầu sử dụng.

## 📸 Demo

| Trang | Mô tả |
|---|---|
| `init.php` | Tạo database `db_products` và 2 bảng `users`, `products` |
| `signup.php` | Form đăng ký với validate email + mật khẩu |
| `login.php` | Đăng nhập bằng email + mật khẩu |
| `product.php` | CRUD sản phẩm + tìm kiếm + phân trang + sắp xếp |

## 🔒 Ghi chú bảo mật

- Mật khẩu được hash bằng `password_hash()` với thuật toán bcrypt (mặc định của PHP)
- Tất cả query đều dùng **Prepared Statements** chống SQL Injection
- Mọi thao tác sửa / xóa đều kiểm tra `user_id` để chống lỗi IDOR
- Output được escape bằng `htmlspecialchars()` chống XSS
- Tham số `ORDER BY` được whitelist (PDO không bind được tên cột)

## 👤 Tác giả

Nguyễn Tuấn Minh — Bài kiểm tra giữa kỳ 2026

## 📄 License

MIT — Học tập tự do.
