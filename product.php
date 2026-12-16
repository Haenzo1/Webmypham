<?php
require_once __DIR__ . '/permission.php';

$action = $_GET['action'] ?? 'view';
$actions = [
    'view' => 'Xem',
    'create' => 'Thêm',
    'update' => 'Sửa',
    'delete' => 'Xóa'
];

if (!is_string($action) || !isset($actions[$action])) {
    http_response_code(400);
    exit('Hành động không hợp lệ!');
}

requirePermission('product.' . $action);

$pageTitle = $actions[$action] . ' sản phẩm mỹ phẩm';
require __DIR__ . '/components/header.php';
?>
<div class="workspace">
    <?php require __DIR__ . '/components/left.php'; ?>
    <main class="main-content fk-container fk-inner-main">
        <section class="panel rococo-panel">
            <span class="eyebrow">KIỂM TRA PHÂN QUYỀN · PRODUCT.<?= h(strtoupper($action)) ?></span>
            <h1><?= h($pageTitle) ?></h1>
            <p>Vai trò hiện tại: <strong><?= h($role) ?></strong></p>
            <p>Bạn có quyền thực hiện thao tác <code>product.<?= h($action) ?></code>.</p>
            <div class="form-actions">
                <?php if ($action === 'view'): ?>
                    <a class="fk-btn-rose" href="index.php?page=products">Mở danh sách mỹ phẩm →</a>
                <?php elseif ($role === 'admin'): ?>
                    <a class="fk-btn-rose" href="admin/index.php?view=products">Đi tới trang quản trị sản phẩm →</a>
                <?php else: ?>
                    <a class="fk-btn-rose" href="index.php?page=products">Xem danh sách mỹ phẩm →</a>
                <?php endif; ?>
                <a class="fk-btn-outline" href="index.php">Trang chủ</a>
            </div>
        </section>
    </main>
</div>
<?php require __DIR__ . '/components/footer.php'; ?>
