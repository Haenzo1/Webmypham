<?php
$collections = [];
$featuredProducts = [];
$totalProducts = 0;
$totalCollections = 0;
$dbError = '';

try {
    $pdo = getConnection();
    $totalProducts = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $totalCollections = (int)$pdo->query("SELECT COUNT(*) FROM collections")->fetchColumn();

    $collections = $pdo->query(
        "SELECT id, slug, name, subtitle, lore, accent_color, bg_tint, image_path
         FROM collections ORDER BY id ASC"
    )->fetchAll();

    $stmt = $pdo->prepare(
        "SELECT p.*, c.name AS collection_name, c.slug AS collection_slug
         FROM products p
         INNER JOIN collections c ON p.collection_id = c.id
         ORDER BY p.id ASC
         LIMIT 6"
    );
    $stmt->execute();
    $featuredProducts = $stmt->fetchAll();
} catch (PDOException $e) {
    $dbError = 'Chưa kết nối được cơ sở dữ liệu. Hãy bật MySQL và nhập file database.sql trong phpMyAdmin.';
}
?>

<section class="hero-rococo">
    <div class="hero-text">
        <span class="eyebrow">✦ FLEUR KNOWS · FAIRYTALE COSMETICS ✦</span>
        <h1>Sống Trọn Giấc Mơ Cổ Tích Cùng Vẻ Đẹp Rococo</h1>
        <p>
            Lấy cảm hứng từ nghệ thuật chạm nổi thế kỷ 18, những chiếc hộp phấn thiên nga ba-lê,
            son nhung dâu tây và ánh nhũ nàng tiên cá mang đến trải nghiệm trang điểm đầy mê hoặc.
        </p>
        <div class="hero-actions">
            <a class="btn-rococo-primary" href="index.php?page=products">Khám phá Mỹ phẩm →</a>
            <a class="btn-rococo-ghost" href="index.php?page=collections">Xem Bộ Sưu Tập</a>
        </div>
    </div>
    <div class="hero-visual">
        <div class="cameo-frame">
            <img src="assets/images/hero-banner.jpg" alt="Bộ sưu tập mỹ phẩm cổ tích Fleur Knows">
        </div>
    </div>
</section>

<div class="summary-grid">
    <article class="summary-card">
        <span class="summary-icon">◈</span>
        <div>
            <strong><?= str_pad((string)$totalProducts, 2, '0', STR_PAD_LEFT) ?></strong>
            <span>Sản phẩm chính hãng</span>
        </div>
    </article>
    <article class="summary-card">
        <span class="summary-icon">♛</span>
        <div>
            <strong><?= str_pad((string)$totalCollections, 2, '0', STR_PAD_LEFT) ?></strong>
            <span>Bộ sưu tập Cổ tích</span>
        </div>
    </article>
    <article class="summary-card">
        <span class="summary-icon">❀</span>
        <div>
            <strong>All-In</strong>
            <span>Set quà tặng hộp nhạc</span>
        </div>
    </article>
</div>

<?php if ($dbError !== ''): ?>
    <div class="alert alert-error"><?= h($dbError) ?></div>
<?php else: ?>

    <section class="section-header">
        <div>
            <span class="eyebrow">THEMATIC UNIVERSES</span>
            <h2>Bộ Sưu Tập Biểu Tượng</h2>
        </div>
        <a class="link-ornate" href="index.php?page=collections">Xem tất cả bộ sưu tập →</a>
    </section>

    <div class="collection-strip">
        <?php foreach ($collections as $col): ?>
            <a class="collection-pill-card"
               href="index.php?page=products&collection=<?= h($col['slug']) ?>"
               style="--col-accent: <?= h($col['accent_color']) ?>; --col-tint: <?= h($col['bg_tint']) ?>;">
                <div class="collection-thumb">
                    <img src="<?= h($col['image_path']) ?>" alt="<?= h($col['name']) ?>">
                </div>
                <div class="collection-meta">
                    <h3><?= h($col['name']) ?></h3>
                    <p><?= h($col['subtitle']) ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

    <section class="section-header" style="margin-top: 26px;">
        <div>
            <span class="eyebrow">CURATED BESTSELLERS</span>
            <h2>Mỹ Phẩm Nổi Bật</h2>
        </div>
        <a class="link-ornate" href="index.php?page=products">Xem toàn bộ sản phẩm →</a>
    </section>

    <div class="course-grid product-grid">
        <?php foreach ($featuredProducts as $product): ?>
            <?php $swatches = array_filter(array_map('trim', explode(',', (string)$product['swatch_colors']))); ?>
            <article class="course-card product-card">
                <div class="product-media">
                    <img src="<?= h($product['image_path']) ?>" alt="<?= h($product['name']) ?>">
                    <span class="course-code"><?= h($product['sku']) ?></span>
                    <?php if (!empty($product['badge'])): ?>
                        <span class="product-badge"><?= h($product['badge']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="course-body product-body">
                    <div class="product-collection-tag"><?= h($product['collection_name']) ?> · <?= h($product['category']) ?></div>
                    <h2><?= h($product['name']) ?></h2>
                    <p class="product-shade">Màu: <?= h($product['shade']) ?></p>
                    <div class="swatch-row" aria-label="Bảng màu">
                        <?php foreach ($swatches as $hex): ?>
                            <span class="swatch-dot" style="background: <?= h($hex) ?>;" title="<?= h($hex) ?>"></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="price-row">
                        <strong class="price-now"><?= formatPrice($product['price']) ?></strong>
                        <?php if (!empty($product['old_price'])): ?>
                            <span class="price-old"><?= formatPrice($product['old_price']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="product-actions">
                        <a class="detail-button" href="index.php?page=product_detail&id=<?= (int)$product['id'] ?>">Chi tiết →</a>
                        <form method="POST" action="actions/cart_save.php">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                            <input type="hidden" name="redirect" value="index.php?page=home">
                            <button class="add-cart-btn" type="submit">+ Giỏ hàng</button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

<?php endif; ?>

<section class="panel rococo-panel" style="margin-top: 24px;">
    <h2>Quyền hiện tại</h2>
    <p>Vai trò: <strong><?= h($role) ?></strong></p>
    <p>Quyền hạn: <?= $role === 'admin' ? 'Toàn quyền quản trị hệ thống' : h(implode(', ', $currentPermissions)) ?></p>
</section>
