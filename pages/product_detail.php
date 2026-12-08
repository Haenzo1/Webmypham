<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    echo '<section class="panel"><div class="alert alert-error">Mã sản phẩm không hợp lệ.</div><a class="button-link" href="index.php?page=products">Quay lại danh sách</a></section>';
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
    echo '<section class="panel"><div class="alert">Không tìm thấy sản phẩm này.</div><a class="button-link" href="index.php?page=products">Quay lại danh sách</a></section>';
    return;
}

$swatches = array_filter(array_map('trim', explode(',', (string)$product['swatch_colors'])));
?>

<section class="page-intro">
    <span class="eyebrow"><?= h($product['collection_name']) ?> · <?= h($product['sku']) ?></span>
    <h1><?= h($product['name']) ?></h1>
    <p><?= h($product['collection_subtitle']) ?></p>
</section>

<?php if (isset($_GET['added'])): ?>
    <p class="menu-success">Đã thêm sản phẩm vào giỏ hàng! <a href="index.php?page=cart">Tới giỏ hàng &amp; thanh toán →</a></p>
<?php endif; ?>

<section class="panel detail-layout">
    <div class="detail-gallery">
        <div class="cameo-frame">
            <img src="<?= h($product['image_path']) ?>" alt="<?= h($product['name']) ?>">
        </div>
    </div>
    <div class="detail-info">
        <span class="product-collection-tag"><?= h($product['category']) ?> · Còn <?= (int)$product['stock'] ?> sản phẩm</span>
        <div class="price-row" style="margin: 12px 0;">
            <strong class="price-now" style="font-size: 26px;"><?= formatPrice($product['price']) ?></strong>
            <?php if (!empty($product['old_price'])): ?>
                <span class="price-old"><?= formatPrice($product['old_price']) ?></span>
            <?php endif; ?>
        </div>
        <p><strong>Tông màu tiêu chuẩn:</strong> <?= h($product['shade']) ?></p>
        <div class="swatch-row" style="margin-bottom: 14px;">
            <?php foreach ($swatches as $hex): ?>
                <span class="swatch-dot swatch-lg" style="background: <?= h($hex) ?>;"></span>
            <?php endforeach; ?>
        </div>
        <p><?= h($product['description']) ?></p>

        <div class="lore-box">
            <strong>✦ Câu chuyện bộ sưu tập <?= h($product['collection_name']) ?>:</strong>
            <p><?= h($product['collection_lore']) ?></p>
        </div>

        <form method="POST" action="actions/cart_save.php" class="form-actions" style="margin-top: 18px;">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
            <input type="hidden" name="redirect" value="index.php?page=product_detail&id=<?= (int)$product['id'] ?>&added=1">
            <label for="qty">Số lượng:</label>
            <input id="qty" type="number" name="quantity" value="1" min="1" max="<?= max(1, (int)$product['stock']) ?>" style="width: 80px; padding: 9px; border-radius: 8px; border: 1px solid #d7bec4;">
            <button type="submit" class="btn-rococo-primary">❀ Thêm vào giỏ hàng</button>
            <a class="button-link" href="index.php?page=products">← Danh sách mỹ phẩm</a>
        </form>
    </div>
</section>
