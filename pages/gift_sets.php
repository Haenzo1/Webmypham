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

<section class="fk-page-header">
    <span class="fk-eyebrow-rose">GIFTING &amp; COLLECTOR SETS</span>
    <h1>Ready-To-Gift &amp; All-In Boxes</h1>
    <p>Set quà tặng hộp nhạc All-In, gương cầm tay hoàng gia và nước hoa phiên bản giới hạn.</p>
</section>

<div class="fk-product-grid-4">
    <?php foreach ($giftItems as $item): ?>
        <article class="fk-card">
            <div class="fk-card-media">
                <a href="index.php?page=product_detail&id=<?= (int)$item['id'] ?>">
                    <img src="<?= h($item['image_path']) ?>" alt="<?= h($item['name']) ?>">
                </a>
                <?php if (!empty($item['badge'])): ?>
                    <span class="fk-badge-rose"><?= h($item['badge']) ?></span>
                <?php endif; ?>
                <form method="POST" action="actions/cart_save.php" class="fk-quick-add-form">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                    <input type="hidden" name="redirect" value="index.php?page=products&added=1">
                    <button type="submit" class="fk-quick-add" title="Thêm vào giỏ">+</button>
                </form>
            </div>
            <div class="fk-card-info">
                <h4><a href="index.php?page=product_detail&id=<?= (int)$item['id'] ?>"><?= h($item['name']) ?></a></h4>
                <p class="fk-card-shade"><?= h($item['collection_name']) ?> · <?= h($item['category']) ?></p>
                <div class="fk-card-price">
                    <?php if (!empty($item['old_price'])): ?>
                        <span class="fk-price-sale"><?= formatPrice($item['price']) ?></span>
                        <span class="fk-price-compare"><?= formatPrice($item['old_price']) ?></span>
                    <?php else: ?>
                        <span><?= formatPrice($item['price']) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
