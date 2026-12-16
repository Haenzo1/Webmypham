<?php
$sql = "SELECT c.*, COUNT(p.id) AS product_count
        FROM collections c
        LEFT JOIN products p ON p.collection_id = c.id
        GROUP BY c.id
        ORDER BY c.id ASC";
$collections = $pdo->query($sql)->fetchAll();
?>

<section class="fk-page-header">
    <span class="fk-eyebrow-rose">STORYBOOK UNIVERSES</span>
    <h1>All Fairytale Collections</h1>
    <p>Mỗi bộ sưu tập là một thế giới cổ tích với họa tiết chạm nổi và bảng màu độc bản.</p>
</section>

<div class="fk-collection-list">
    <?php foreach ($collections as $col): ?>
        <article class="fk-collection-row">
            <div class="fk-collection-row-media">
                <img src="<?= h($col['image_path']) ?>" alt="<?= h($col['name']) ?>">
            </div>
            <div class="fk-collection-row-body">
                <span class="fk-eyebrow-rose"><?= (int)$col['product_count'] ?> PRODUCTS</span>
                <h2><?= h($col['name']) ?></h2>
                <p class="fk-collection-sub"><?= h($col['subtitle']) ?></p>
                <p><?= h($col['lore']) ?></p>
                <a class="fk-btn-rose" href="index.php?page=products&collection=<?= h($col['slug']) ?>">
                    VIEW COLLECTION
                </a>
            </div>
        </article>
    <?php endforeach; ?>
</div>
