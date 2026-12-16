<nav class="auth-nav" style="flex-wrap:wrap" aria-label="Nghiệp vụ">
    <a href="index.php">Trang chủ</a>
    <a href="product.php?action=view">Xem sản phẩm</a>
    <a href="product.php?action=create">Thêm</a>
    <a href="product.php?action=update">Sửa</a>
    <a href="product.php?action=delete">Xóa</a>
    <a href="search.php">Tìm kiếm mỹ phẩm</a>
    <a href="report.php">Thống kê doanh thu</a>
    <a href="permission_manage.php">Quản lý phân quyền</a>
    <a href="permissions.php">Ba bảng quyền</a>
    <a href="admin/index.php">Trang Admin</a>
    <span class="role-badge">Vai trò: <?= htmlspecialchars(isset($_SESSION['user_id']) ? ($_SESSION['role_code'] ?? 'guest') : 'guest', ENT_QUOTES, 'UTF-8') ?></span>
</nav>
