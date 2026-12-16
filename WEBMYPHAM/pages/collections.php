<?php
$sql = "SELECT c.*, COUNT(p.id) AS product_count
        FROM collections c
        LEFT JOIN products p ON p.collection_id = c.id
        GROUP BY c.id
        ORDER BY c.id ASC";
$collections = $pdo->query($sql)->fetchAll();
?>

<section class="page-intro">
    <span class="eyebrow">STORYBOOK UNIVERSES</span>
    <h1>♛ Các Bộ Sưu Tập Cổ Tích</h1>
    <p>Mỗi bộ sưu tập là một câu chuyện cổ tích với bảng màu, hoa văn chạm nổi và thiết kế bao bì độc bản.</p>
</section>

<div class="collections-grid">
    <?php foreach ($collections as $col): ?>
        <article class="panel collection-showcase-card" style="--col-accent: <?= h($col['accent_color']) ?>; --col-tint: <?= h($col['bg_tint']) ?>;">
            <div class="collection-showcase-media">
                <img src="<?= h($col['image_path']) ?>" alt="<?= h($col['name']) ?>">
            </div>
            <div class="collection-showcase-body">
                <span class="eyebrow"><?= (int)$col['product_count'] ?> SẢN PHẨM</span>
                <h2><?= h($col['name']) ?></h2>
                <p class="collection-sub"><?= h($col['subtitle']) ?></p>
                <p><?= h($col['lore']) ?></p>
                <a class="button-link" href="index.php?page=products&collection=<?= h($col['slug']) ?>">
                    Khám phá <?= h($col['name']) ?> →
                </a>
            </div>
        </article>
    <?php endforeach; ?>
</div>
