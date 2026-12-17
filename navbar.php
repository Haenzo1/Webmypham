<?php
require_once __DIR__ . '/permission.php';

$currentRole = isset($_SESSION['user_id']) ? ($_SESSION['role_code'] ?? 'guest') : 'guest';
$isShopperOnly = in_array($currentRole, ['guest', 'customer'], true);

if (!$isShopperOnly):
?>
<nav class="fk-utility-bar" aria-label="Nghiệp vụ">
    <a href="index.php">Trang chủ</a>
    <?php if (hasPermission('product.view')): ?>
        <a href="product.php?action=view">Xem sản phẩm</a>
    <?php endif; ?>
    <?php if (hasPermission('product.create')): ?>
        <a href="product.php?action=create">Thêm</a>
    <?php endif; ?>
    <?php if (hasPermission('product.update')): ?>
        <a href="product.php?action=update">Sửa</a>
    <?php endif; ?>
    <?php if (hasPermission('product.delete')): ?>
        <a href="product.php?action=delete">Xóa</a>
    <?php endif; ?>
    <?php if (hasPermission('product.search')): ?>
        <a href="search.php">Tìm kiếm mỹ phẩm</a>
    <?php endif; ?>
    <?php if (hasPermission('product.report')): ?>
        <a href="report.php">Thống kê doanh thu</a>
    <?php endif; ?>
    <?php if (hasPermission('menu.manage')): ?>
        <a href="index.php?page=menu_add">Thêm menu</a>
    <?php endif; ?>
    <?php if ($currentRole === 'admin' || hasPermission('permission.manage')): ?>
        <a href="permission_manage.php">Quản lý phân quyền</a>
        <a href="permissions.php">Ba bảng quyền</a>
    <?php endif; ?>
    <?php if ($currentRole === 'admin'): ?>
        <a href="admin/index.php">Trang Admin</a>
    <?php endif; ?>
    <span class="fk-role-chip">Vai trò: <?= htmlspecialchars($currentRole, ENT_QUOTES, 'UTF-8') ?></span>
</nav>
<?php endif; ?>
