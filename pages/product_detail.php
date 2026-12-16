<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    echo '<section class="panel"><div class="alert alert-error">Mã sản phẩm không hợp lệ.</div><a class="fk-btn-rose" href="index.php?page=products">Quay lại danh sách</a></section>';
    return;
}

$stmt = $pdo->prepare(
    "SELECT p.*, c.name AS collection_name, c.slug AS collection_slug, c.lore AS collection_lore, c.subtitle AS collection_subtitle
     FROM products p
     INNER JOIN collections c ON p.collection_id = c.id
     WHERE p.id = ?"
);
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo '<section class="panel"><div class="alert">Không tìm thấy sản phẩm này.</div><a class="fk-btn-rose" href="index.php?page=products">Quay lại danh sách</a></section>';
    return;
}

$swatches = array_filter(array_map('trim', explode(',', (string)$product['swatch_colors'])));
?>

<div class="fk-breadcrumb">
    <a href="index.php">Home</a> /
    <a href="index.php?page=products&collection=<?= h($product['collection_slug']) ?>"><?= h($product['collection_name']) ?></a> /
    <span><?= h($product['name']) ?></span>
</div>

<?php if (isset($_GET['added'])): ?>
    <p class="menu-success">Đã thêm sản phẩm vào giỏ hàng! <a href="index.php?page=cart">Tới giỏ hàng &amp; thanh toán →</a></p>
<?php endif; ?>

<section class="fk-detail-grid">
    <div class="fk-detail-media">
        <img src="<?= h($product['image_path']) ?>" alt="<?= h($product['name']) ?>">
    </div>
    <div class="fk-detail-info">
        <span class="fk-eyebrow-rose"><?= h($product['collection_name']) ?> · <?= h($product['sku']) ?></span>
        <h1><?= h($product['name']) ?></h1>
        <p class="fk-detail-sub"><?= h($product['category']) ?> · Còn <?= (int)$product['stock'] ?> sản phẩm</p>

        <div class="fk-detail-price">
            <?php if (!empty($product['old_price'])): ?>
                <span class="fk-price-sale"><?= formatPrice($product['price']) ?></span>
                <span class="fk-price-compare"><?= formatPrice($product['old_price']) ?></span>
            <?php else: ?>
                <span><?= formatPrice($product['price']) ?></span>
            <?php endif; ?>
        </div>

        <p class="fk-detail-shade"><strong>Shade:</strong> <?= h($product['shade']) ?></p>
        <div class="fk-swatches" style="justify-content:flex-start;margin:10px 0 18px;">
            <?php foreach ($swatches as $hex): ?>
                <span class="fk-swatch fk-swatch-lg" style="background: <?= h($hex) ?>;"></span>
            <?php endforeach; ?>
        </div>

        <p class="fk-detail-desc"><?= h($product['description']) ?></p>

        <form method="POST" action="actions/cart_save.php" class="fk-detail-form">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
            <input type="hidden" name="redirect" value="index.php?page=product_detail&id=<?= (int)$product['id'] ?>&added=1">
            <div class="fk-qty-row">
                <label for="qty">Quantity</label>
                <input id="qty" type="number" name="quantity" value="1" min="1" max="<?= max(1, (int)$product['stock']) ?>">
            </div>
            <button type="submit" class="fk-btn-rose fk-btn-full">ADD TO CART</button>
        </form>

        <div class="fk-lore-note">
            <strong><?= h($product['collection_name']) ?> Story</strong>
            <p><?= h($product['collection_lore']) ?></p>
        </div>
    </div>
</section>
