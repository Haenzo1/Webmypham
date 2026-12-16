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
    <main class="main-content fk-container fk-inner-main">
        <section class="fk-page-header">
            <span class="fk-eyebrow-rose">PHÂN QUYỀN · PRODUCT.SEARCH</span>
            <h1>Tìm kiếm mỹ phẩm Flower Knows</h1>
            <p>Vai trò: <strong><?= h($role) ?></strong> · Tìm theo tên sản phẩm, mã SKU, tông màu hoặc bộ sưu tập.</p>
        </section>

        <section class="panel" style="margin-bottom:24px;">
            <form method="get" action="search.php" class="form-actions">
                <input type="text" name="q" value="<?= h($keyword) ?>" placeholder="Ví dụ: Swan, Son môi, Rococo, Mermaid..." style="flex:1; min-width: 240px; padding: 11px 14px; border: 1px solid #d9c5c8;">
                <button class="fk-btn-rose" type="submit">TÌM KIẾM</button>
                <a class="fk-btn-outline" href="search.php">ĐẶT LẠI</a>
            </form>
        </section>

        <section>
            <h2 style="font-family: Palatino, Georgia, serif; margin-bottom: 18px;"><?= $keyword !== '' ? 'Kết quả cho "' . h($keyword) . '" (' . count($results) . ')' : 'Gợi ý sản phẩm nổi bật' ?></h2>
            <?php if (empty($results)): ?>
                <div class="alert">Không tìm thấy sản phẩm nào khớp từ khóa.</div>
            <?php else: ?>
                <div class="fk-product-grid-4">
                    <?php foreach ($results as $product): ?>
                        <article class="fk-card">
                            <div class="fk-card-media">
                                <a href="index.php?page=product_detail&id=<?= (int)$product['id'] ?>">
                                    <img src="<?= h($product['image_path']) ?>" alt="<?= h($product['name']) ?>">
                                </a>
                                <span class="fk-badge-rose"><?= h($product['sku']) ?></span>
                            </div>
                            <div class="fk-card-info">
                                <h4><a href="index.php?page=product_detail&id=<?= (int)$product['id'] ?>"><?= h($product['name']) ?></a></h4>
                                <p class="fk-card-shade"><?= h($product['collection_name']) ?> · <?= h($product['shade']) ?></p>
                                <div class="fk-card-price">
                                    <span><?= formatPrice($product['price']) ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>
<?php require __DIR__ . '/components/footer.php'; ?>
