<?php
$stmt = $pdo->prepare(
    "SELECT p.*, c.name AS collection_name
     FROM products p
     INNER JOIN collections c ON p.collection_id = c.id
     WHERE p.category IN ('Set quà tặng', 'Phụ kiện', 'Nước hoa')
     ORDER BY p.price DESC"
);
$stmt->execute();
$giftItems = $stmt->fetchAll();
?>

<section class="page-intro">
    <span class="eyebrow">ALL-IN GIFT SETS &amp; COLLECTOR ACCESSORIES</span>
    <h1>❖ Set Quà Tặng &amp; Phụ Kiện Hoàng Gia</h1>
    <p>Lựa chọn hoàn hảo cho món quà sinh nhật, kỷ niệm hoặc bộ sưu tập tủ trang điểm công chúa Rococo.</p>
</section>

<div class="course-grid product-grid">
    <?php foreach ($giftItems as $item): ?>
        <article class="course-card product-card">
            <div class="product-media">
                <img src="<?= h($item['image_path']) ?>" alt="<?= h($item['name']) ?>">
                <span class="course-code"><?= h($item['sku']) ?></span>
                <?php if (!empty($item['badge'])): ?>
                    <span class="product-badge"><?= h($item['badge']) ?></span>
                <?php endif; ?>
            </div>
            <div class="course-body product-body">
                <div class="product-collection-tag"><?= h($item['collection_name']) ?> · <?= h($item['category']) ?></div>
                <h2><?= h($item['name']) ?></h2>
                <p><?= h($item['description']) ?></p>
                <div class="price-row">
                    <strong class="price-now"><?= formatPrice($item['price']) ?></strong>
                    <?php if (!empty($item['old_price'])): ?>
                        <span class="price-old"><?= formatPrice($item['old_price']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="product-actions">
                    <a class="detail-button" href="index.php?page=product_detail&id=<?= (int)$item['id'] ?>">Chi tiết →</a>
                    <form method="POST" action="actions/cart_save.php">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                        <input type="hidden" name="redirect" value="index.php?page=products&added=1">
                        <button class="add-cart-btn" type="submit">+ Giỏ hàng</button>
                    </form>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
