<?php
require_once __DIR__ . '/permission.php';
requirePermission('product.search');

$keyword = trim($_GET['q'] ?? '');
$results = [];

if ($keyword !== '') {
    $stmt = $pdo->prepare(
        "SELECT p.*, c.name AS collection_name
         FROM products p
         INNER JOIN collections c ON p.collection_id = c.id
         WHERE p.name LIKE :q1 OR p.sku LIKE :q2 OR p.category LIKE :q3 OR p.shade LIKE :q4 OR c.name LIKE :q5
         ORDER BY p.id ASC"
    );
    $like = '%' . $keyword . '%';
    $stmt->execute([
        'q1' => $like,
        'q2' => $like,
        'q3' => $like,
        'q4' => $like,
        'q5' => $like
    ]);
    $results = $stmt->fetchAll();
} else {
    $results = $pdo->query(
        "SELECT p.*, c.name AS collection_name
         FROM products p
         INNER JOIN collections c ON p.collection_id = c.id
         ORDER BY p.id ASC LIMIT 6"
    )->fetchAll();
}

$pageTitle = 'Tìm kiếm mỹ phẩm';
require __DIR__ . '/components/header.php';
?>
<div class="workspace">
    <?php require __DIR__ . '/components/left.php'; ?>
    <main class="main-content">
        <section class="page-intro">
            <span class="eyebrow">PHÂN QUYỀN · PRODUCT.SEARCH</span>
            <h1>Tìm kiếm mỹ phẩm Fleur Knows</h1>
            <p>Vai trò: <strong><?= h($role) ?></strong> · Tìm theo tên sản phẩm, mã SKU, tông màu hoặc bộ sưu tập.</p>
        </section>

        <section class="panel rococo-panel">
            <form method="get" action="search.php" class="form-actions">
                <input type="text" name="q" value="<?= h($keyword) ?>" placeholder="Ví dụ: Swan, Son môi, Rococo, Mermaid..." style="flex:1; min-width: 240px; padding: 11px 14px; border: 1px solid #d7bec4; border-radius: 10px;">
                <button class="btn-rococo-primary" type="submit">Tìm kiếm</button>
                <a class="button-link" href="search.php">Đặt lại</a>
            </form>
        </section>

        <section class="panel rbac-panel">
            <h2><?= $keyword !== '' ? 'Kết quả cho "' . h($keyword) . '" (' . count($results) . ')' : 'Gợi ý sản phẩm nổi bật' ?></h2>
            <?php if (empty($results)): ?>
                <div class="alert">Không tìm thấy sản phẩm nào khớp từ khóa.</div>
            <?php else: ?>
                <div class="course-grid product-grid" style="margin-top: 14px;">
                    <?php foreach ($results as $product): ?>
                        <article class="course-card product-card">
                            <div class="product-media">
                                <img src="<?= h($product['image_path']) ?>" alt="<?= h($product['name']) ?>">
                                <span class="course-code"><?= h($product['sku']) ?></span>
                            </div>
                            <div class="course-body product-body">
                                <div class="product-collection-tag"><?= h($product['collection_name']) ?> · <?= h($product['category']) ?></div>
                                <h2><?= h($product['name']) ?></h2>
                                <p class="product-shade"><?= h($product['shade']) ?></p>
                                <div class="price-row">
                                    <strong class="price-now"><?= formatPrice($product['price']) ?></strong>
                                </div>
                                <a class="detail-button" href="index.php?page=product_detail&id=<?= (int)$product['id'] ?>">Xem chi tiết →</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>
<?php require __DIR__ . '/components/footer.php'; ?>
