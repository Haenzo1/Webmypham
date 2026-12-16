<?php
require_once __DIR__ . '/../config/database.php';

$products = [];
$collections = [];
$categories = [];
$dbError = '';

$selectedCollection = trim($_GET['collection'] ?? '');
$selectedCategory = trim($_GET['category'] ?? '');

try {
    $pdo = getConnection();
    $collections = $pdo->query("SELECT id, slug, name FROM collections ORDER BY id ASC")->fetchAll();
    $categories = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category ASC")->fetchAll(PDO::FETCH_COLUMN);

    $sql = "SELECT p.*, c.name AS collection_name, c.slug AS collection_slug
            FROM products p
            INNER JOIN collections c ON p.collection_id = c.id
            WHERE 1=1";
    $params = [];

    if ($selectedCollection !== '') {
        $sql .= " AND c.slug = :collection";
        $params['collection'] = $selectedCollection;
    }
    if ($selectedCategory !== '') {
        $sql .= " AND p.category = :category";
        $params['category'] = $selectedCategory;
    }

    $sql .= " ORDER BY p.id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $dbError = 'Chưa kết nối được cơ sở dữ liệu. Hãy bật MySQL và nhập file database.sql trong phpMyAdmin.';
}
?>

<section class="fk-page-header">
    <span class="fk-eyebrow-rose">SHOP ALL · FAIRYTALE COSMETICS</span>
    <h1>Danh sách mỹ phẩm</h1>
    <p>Lọc theo bộ sưu tập hoặc dòng sản phẩm để lựa chọn thiết kế chạm nổi yêu thích của bạn.</p>
</section>

<?php if (isset($_GET['added'])): ?>
    <p class="menu-success">Đã thêm sản phẩm vào giỏ hàng! <a href="index.php?page=cart">Xem giỏ hàng →</a></p>
<?php endif; ?>

<section class="fk-filter-bar">
    <div class="filter-group">
        <strong>Bộ sưu tập:</strong>
        <a class="filter-chip <?= $selectedCollection === '' ? 'active' : '' ?>"
           href="index.php?page=products<?= $selectedCategory !== '' ? '&category=' . urlencode($selectedCategory) : '' ?>">Tất cả</a>
        <?php foreach ($collections as $col): ?>
            <a class="filter-chip <?= $selectedCollection === $col['slug'] ? 'active' : '' ?>"
               href="index.php?page=products&collection=<?= urlencode($col['slug']) ?><?= $selectedCategory !== '' ? '&category=' . urlencode($selectedCategory) : '' ?>">
                <?= h($col['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>
    <div class="filter-group" style="margin-top: 10px;">
        <strong>Danh mục:</strong>
        <a class="filter-chip <?= $selectedCategory === '' ? 'active' : '' ?>"
           href="index.php?page=products<?= $selectedCollection !== '' ? '&collection=' . urlencode($selectedCollection) : '' ?>">Tất cả</a>
        <?php foreach ($categories as $cat): ?>
            <a class="filter-chip <?= $selectedCategory === $cat ? 'active' : '' ?>"
               href="index.php?page=products&category=<?= urlencode($cat) ?><?= $selectedCollection !== '' ? '&collection=' . urlencode($selectedCollection) : '' ?>">
                <?= h($cat) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?php if ($dbError !== ''): ?>
    <div class="alert alert-error"><?= h($dbError) ?></div>
<?php elseif (count($products) === 0): ?>
    <div class="alert">Không tìm thấy mỹ phẩm phù hợp với bộ lọc hiện tại.</div>
<?php else: ?>
    <div class="fk-product-grid-4">
        <?php foreach ($products as $product): ?>
            <?php
                $swatches = array_filter(array_map('trim', explode(',', (string)$product['swatch_colors'])));
                $discount = (!empty($product['old_price']) && $product['old_price'] > $product['price'])
                    ? round((1 - $product['price'] / $product['old_price']) * 100) : 0;
            ?>
            <article class="fk-card">
                <div class="fk-card-media">
                    <a href="index.php?page=product_detail&id=<?= (int)$product['id'] ?>">
                        <img src="<?= h($product['image_path']) ?>" alt="<?= h($product['name']) ?>">
                    </a>
                    <?php if (!empty($product['badge'])): ?>
                        <span class="fk-badge-rose"><?= h($product['badge']) ?></span>
                    <?php elseif ($discount > 0): ?>
                        <span class="fk-badge-rose"><?= $discount ?>% OFF</span>
                    <?php endif; ?>
                    <form method="POST" action="actions/cart_save.php" class="fk-quick-add-form">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                        <input type="hidden" name="redirect" value="index.php?page=products&added=1">
                        <button type="submit" class="fk-quick-add" title="Thêm nhanh vào giỏ">+</button>
                    </form>
                </div>
                <div class="fk-card-info">
                    <h4><a href="index.php?page=product_detail&id=<?= (int)$product['id'] ?>"><?= h($product['name']) ?></a></h4>
                    <p class="fk-card-shade"><?= h($product['collection_name']) ?> · <?= h($product['shade']) ?></p>
                    <div class="fk-card-price">
                        <?php if (!empty($product['old_price'])): ?>
                            <span class="fk-price-sale"><?= formatPrice($product['price']) ?></span>
                            <span class="fk-price-compare"><?= formatPrice($product['old_price']) ?></span>
                        <?php else: ?>
                            <span><?= formatPrice($product['price']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="fk-swatches">
                        <?php foreach ($swatches as $hex): ?>
                            <span class="fk-swatch" style="background: <?= h($hex) ?>;"></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="result-count">Đang hiển thị <?= count($products) ?> sản phẩm từ MySQL.</p>
<?php endif; ?>
