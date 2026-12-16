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

<section class="page-intro course-intro">
    <span class="eyebrow">DỮ LIỆU TỪ MYSQL · BỘ SƯU TẬP FLOWER KNOWS INSPIRED</span>
    <h1>◈ Danh sách mỹ phẩm cổ tích</h1>
    <p>Lọc theo bộ sưu tập hoặc dòng sản phẩm để lựa chọn thiết kế chạm nổi yêu thích của bạn.</p>
</section>

<?php if (isset($_GET['added'])): ?>
    <p class="menu-success">Đã thêm sản phẩm vào giỏ hàng của bạn! <a href="index.php?page=cart">Xem giỏ hàng →</a></p>
<?php endif; ?>

<section class="panel filter-panel">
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
    <div class="course-grid product-grid">
        <?php foreach ($products as $product): ?>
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
                    <p class="product-shade">Tông màu: <?= h($product['shade']) ?></p>
                    <p><?= h($product['description']) ?></p>
                    <div class="swatch-row">
                        <?php foreach ($swatches as $hex): ?>
                            <span class="swatch-dot" style="background: <?= h($hex) ?>;"></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="price-row">
                        <strong class="price-now"><?= formatPrice($product['price']) ?></strong>
                        <?php if (!empty($product['old_price'])): ?>
                            <span class="price-old"><?= formatPrice($product['old_price']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="product-actions">
                        <a class="detail-button" href="index.php?page=product_detail&id=<?= (int)$product['id'] ?>">Xem chi tiết <span>→</span></a>
                        <form method="POST" action="actions/cart_save.php">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                            <input type="hidden" name="redirect" value="index.php?page=products&added=1">
                            <button class="add-cart-btn" type="submit">+ Giỏ hàng</button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="result-count">Đang hiển thị <?= count($products) ?> sản phẩm từ MySQL.</p>
<?php endif; ?>
