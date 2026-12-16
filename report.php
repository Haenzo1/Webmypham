<?php
require_once __DIR__ . '/permission.php';
requirePermission('product.report');

$totalProducts = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalStock = (int)$pdo->query("SELECT COALESCE(SUM(stock), 0) FROM products")->fetchColumn();
$totalOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = (int)$pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders")->fetchColumn();

$byCollection = $pdo->query(
    "SELECT c.name, COUNT(p.id) AS total_products, COALESCE(SUM(p.stock), 0) AS total_stock, COALESCE(AVG(p.price), 0) AS avg_price
     FROM collections c
     LEFT JOIN products p ON p.collection_id = c.id
     GROUP BY c.id
     ORDER BY c.id ASC"
)->fetchAll();

$pageTitle = 'Thống kê doanh thu & sản phẩm';
require __DIR__ . '/components/header.php';
?>
<div class="workspace">
    <?php require __DIR__ . '/components/left.php'; ?>
    <main class="main-content fk-container fk-inner-main">
        <section class="page-intro">
            <span class="eyebrow">PHÂN QUYỀN · PRODUCT.REPORT</span>
            <h1>Thống kê mỹ phẩm &amp; đơn hàng</h1>
            <p>Vai trò hiện tại: <strong><?= h($role) ?></strong> · Dữ liệu tổng hợp trực tiếp từ MySQL.</p>
        </section>

        <div class="summary-grid">
            <article class="summary-card">
                <span class="summary-icon">◈</span>
                <div><strong><?= $totalProducts ?></strong><span>Tổng sản phẩm</span></div>
            </article>
            <article class="summary-card">
                <span class="summary-icon">▣</span>
                <div><strong><?= $totalStock ?></strong><span>Tổng tồn kho</span></div>
            </article>
            <article class="summary-card">
                <span class="summary-icon">♛</span>
                <div><strong><?= formatPrice($totalRevenue) ?></strong><span><?= $totalOrders ?> đơn hàng</span></div>
            </article>
        </div>

        <section class="panel rbac-panel">
            <h2>Thống kê theo Bộ sưu tập</h2>
            <div class="rbac-scroll">
                <table class="rbac-table">
                    <thead>
                        <tr>
                            <th>Bộ sưu tập</th>
                            <th>Số sản phẩm</th>
                            <th>Tổng tồn kho</th>
                            <th>Giá trung bình</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($byCollection as $row): ?>
                            <tr>
                                <td><strong><?= h($row['name']) ?></strong></td>
                                <td><?= (int)$row['total_products'] ?></td>
                                <td><?= (int)$row['total_stock'] ?></td>
                                <td><?= formatPrice((int)$row['avg_price']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <a class="button-link" href="index.php" style="margin-top: 16px;">Quay về trang chủ</a>
        </section>
    </main>
</div>
<?php require __DIR__ . '/components/footer.php'; ?>
