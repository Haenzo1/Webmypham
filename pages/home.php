<?php
$collections = [];
$swanProducts = [];
$bestsellers = [];
$bundleProducts = [];
$dbError = '';

try {
    $pdo = getConnection();

    $collections = $pdo->query(
        "SELECT id, slug, name, subtitle, lore, accent_color, bg_tint, image_path
         FROM collections ORDER BY id ASC LIMIT 4"
    )->fetchAll();

    $stmtSwan = $pdo->prepare(
        "SELECT p.*, c.name AS collection_name, c.slug AS collection_slug
         FROM products p
         INNER JOIN collections c ON p.collection_id = c.id
         WHERE c.slug = 'swan-ballet'
         ORDER BY p.id ASC LIMIT 3"
    );
    $stmtSwan->execute();
    $swanProducts = $stmtSwan->fetchAll();

    $stmtBest = $pdo->prepare(
        "SELECT p.*, c.name AS collection_name, c.slug AS collection_slug
         FROM products p
         INNER JOIN collections c ON p.collection_id = c.id
         ORDER BY p.id ASC LIMIT 8"
    );
    $stmtBest->execute();
    $bestsellers = $stmtBest->fetchAll();

    $stmtBundle = $pdo->prepare(
        "SELECT p.*, c.name AS collection_name
         FROM products p
         INNER JOIN collections c ON p.collection_id = c.id
         WHERE p.id IN (4, 5, 6)
         ORDER BY p.id ASC"
    );
    $stmtBundle->execute();
    $bundleProducts = $stmtBundle->fetchAll();
} catch (PDOException $e) {
    $dbError = 'Chưa kết nối được cơ sở dữ liệu. Hãy bật MySQL và nhập file database.sql trong phpMyAdmin.';
}
?>

<!-- 1. FULL-BLEED HERO SLIDESHOW (flowerknows.co style) -->
<section class="fk-hero-slideshow" aria-label="Bộ sưu tập nổi bật">
    <div class="fk-hero-track" id="fk-hero-track">
        <div class="fk-hero-slide active">
            <img src="assets/images/hero-banner.jpg" alt="Flower Knows Fairytale Collection">
            <div class="fk-hero-scrim"></div>
            <div class="fk-hero-overlay fk-container">
                <span class="fk-hero-date">NEW COLLECTION · 2026</span>
                <h1>A Fairytale Dreamland</h1>
                <p>Khám phá thế giới mỹ phẩm chạm nổi Rococo với sắc hồng thiên nga, dâu tây hoàng gia và ánh ngọc trai dịu nhẹ.</p>
                <a href="index.php?page=products" class="fk-hero-cta">SHOP NOW</a>
            </div>
        </div>
        <div class="fk-hero-slide">
            <img src="assets/images/strawberry-rococo.jpg" alt="Strawberry Rococo Collection">
            <div class="fk-hero-scrim"></div>
            <div class="fk-hero-overlay fk-container">
                <span class="fk-hero-date">BESTSELLER UNIVERSE</span>
                <h1>Strawberry Rococo</h1>
                <p>Son kem nhung mịn như mây và phấn má dập nổi 3D trong thiết kế cung điện Rococo mạ vàng tinh xảo.</p>
                <a href="index.php?page=products&collection=strawberry-rococo" class="fk-hero-cta">DISCOVER NOW</a>
            </div>
        </div>
        <div class="fk-hero-slide">
            <img src="assets/images/moonlight-mermaid.jpg" alt="Moonlight Mermaid Collection">
            <div class="fk-hero-scrim"></div>
            <div class="fk-hero-overlay fk-container">
                <span class="fk-hero-date">LIMITED EDITION</span>
                <h1>Moonlight Mermaid</h1>
                <p>Hộp phấn mắt vỏ sò đính đá và son bóng ánh ngọc trai mang sắc xanh đại dương dưới ánh trăng.</p>
                <a href="index.php?page=products&collection=moonlight-mermaid" class="fk-hero-cta">MAKE A WISH</a>
            </div>
        </div>
    </div>
    <div class="fk-hero-dots">
        <button type="button" class="active" onclick="fkGoHero(0)" aria-label="Slide 1"></button>
        <button type="button" onclick="fkGoHero(1)" aria-label="Slide 2"></button>
        <button type="button" onclick="fkGoHero(2)" aria-label="Slide 3"></button>
    </div>
</section>

<?php if ($dbError !== ''): ?>
    <div class="fk-container" style="padding: 40px 20px;">
        <div class="alert alert-error"><?= h($dbError) ?></div>
    </div>
<?php else: ?>

<!-- 2. LIMITED GIFT 50/50 SPLIT + 2x2 PROMO GRID -->
<section class="fk-section fk-container">
    <div class="fk-promo-split">
        <div class="fk-promo-left">
            <img src="assets/images/strawberry-rococo.jpg" alt="Limited Gift Promotion">
            <div class="fk-promo-caption">
                <span class="fk-eyebrow-dark">LIMITED GIFT</span>
                <h2>Ưu Đãi Bộ Sưu Tập Cổ Tích</h2>
                <a href="index.php?page=gift_sets" class="fk-underlined-link">VIEW PROMOTION DETAILS</a>
            </div>
        </div>
        <div class="fk-promo-right">
            <div class="fk-promo-grid">
                <a href="index.php?page=products" class="fk-promo-box">
                    <span class="fk-tier-tag">TIER 01</span>
                    <strong>Mua 1 sản phẩm</strong>
                    <p>Tặng thiệp cổ tích &amp; túi giấy nơ lụa Flower Knows</p>
                </a>
                <a href="index.php?page=products" class="fk-promo-box">
                    <span class="fk-tier-tag">TIER 02</span>
                    <strong>Mua 3 sản phẩm</strong>
                    <p>Miễn phí vận chuyển + Tặng bông phấn nhung Rococo</p>
                </a>
                <a href="index.php?page=gift_sets" class="fk-promo-box">
                    <span class="fk-tier-tag">TIER 03</span>
                    <strong>Mua 5 sản phẩm</strong>
                    <p>Tặng Gương Cầm Tay Butterfly Cloud trị giá 420.000₫</p>
                </a>
                <a href="index.php?page=gift_sets" class="fk-promo-box fk-promo-highlight">
                    <span class="fk-tier-tag">ALL-IN BOX</span>
                    <strong>Giảm đến 45%</strong>
                    <p>Cho Set Quà Tặng Hộp Nhạc Collector phiên bản giới hạn</p>
                </a>
            </div>
            <p class="fk-fine-print">* Áp dụng tự động trong giỏ hàng cho đơn từ 699.000₫. Số lượng quà tặng giới hạn theo từng đợt mở bán.</p>
        </div>
    </div>
</section>

<!-- 3. ASYMMETRIC FEATURE COLLECTION (Snow / Swan Ballet) -->
<section class="fk-section fk-container">
    <div class="fk-feature-collection">
        <div class="fk-feature-left">
            <div class="fk-feature-header">
                <div>
                    <span class="fk-eyebrow-rose">DISCOVER WHAT'S NEW</span>
                    <h2>Swan Ballet Collection</h2>
                </div>
                <a href="index.php?page=products&collection=swan-ballet" class="fk-btn-rose">VIEW FULL COLLECTION</a>
            </div>

            <div class="fk-product-grid-3">
                <?php foreach ($swanProducts as $product): ?>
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
                            <?php if ($discount > 0): ?>
                                <span class="fk-badge-rose"><?= $discount ?>% OFF</span>
                            <?php elseif (!empty($product['badge'])): ?>
                                <span class="fk-badge-rose"><?= h($product['badge']) ?></span>
                            <?php endif; ?>
                            <form method="POST" action="actions/cart_save.php" class="fk-quick-add-form">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                <input type="hidden" name="redirect" value="index.php?page=home">
                                <button type="submit" class="fk-quick-add" title="Thêm nhanh vào giỏ">+</button>
                            </form>
                        </div>
                        <div class="fk-card-info">
                            <h4><a href="index.php?page=product_detail&id=<?= (int)$product['id'] ?>"><?= h($product['name']) ?></a></h4>
                            <p class="fk-card-shade"><?= h($product['shade']) ?></p>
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
        </div>

        <div class="fk-feature-portrait">
            <img src="assets/images/snow-ballet-editorial.jpg" alt="Swan Ballet Editorial Portrait">
        </div>
    </div>
</section>

<!-- 4. SHOP OUR BESTSELLERS (4-column sharp luxury grid) -->
<section class="fk-section fk-container">
    <div class="fk-centered-heading">
        <h2>Shop Our Bestsellers</h2>
        <p>Những thiết kế biểu tượng được yêu thích nhất tại Flower Knows Atelier</p>
    </div>

    <div class="fk-product-grid-4">
        <?php foreach ($bestsellers as $product): ?>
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
                        <input type="hidden" name="redirect" value="index.php?page=home">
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

    <div class="fk-center-action">
        <a href="index.php?page=products" class="fk-btn-outline">VIEW ALL PRODUCTS</a>
    </div>
</section>

<!-- 5. FIND YOUR FAIRYTALE MAGIC (Interactive Shop-the-Look Bundle) -->
<section class="fk-section fk-container">
    <div class="fk-bundle-split">
        <div class="fk-bundle-visual">
            <img src="assets/images/strawberry-rococo.jpg" alt="Strawberry Rococo Lookbook">
            <span class="fk-hotspot" style="top:32%;left:44%;" title="Strawberry Rococo Blush">1</span>
            <span class="fk-hotspot" style="top:58%;left:62%;" title="Cloud Lip Cream">2</span>
            <span class="fk-hotspot" style="top:70%;left:32%;" title="Eyeshadow Palette">3</span>
        </div>
        <div class="fk-bundle-list">
            <span class="fk-eyebrow-rose">SHOP THE LOOK</span>
            <h2>Find Your Fairytale Magic</h2>
            <p class="fk-bundle-sub">Phối trọn bộ trang điểm Strawberry Rococo chuẩn phong cách búp bê cổ tích.</p>

            <?php foreach ($bundleProducts as $idx => $bp): ?>
                <div class="fk-bundle-item">
                    <img src="<?= h($bp['image_path']) ?>" alt="<?= h($bp['name']) ?>">
                    <div class="fk-bundle-meta">
                        <span class="fk-status-tag"><?= $idx === 1 ? 'Low Inventory' : 'Back by Popular Demand' ?></span>
                        <h4><a href="index.php?page=product_detail&id=<?= (int)$bp['id'] ?>"><?= h($bp['name']) ?></a></h4>
                        <small><?= h($bp['shade']) ?></small>
                        <div class="fk-bundle-price"><?= formatPrice($bp['price']) ?></div>
                    </div>
                    <form method="POST" action="actions/cart_save.php">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= (int)$bp['id'] ?>">
                        <input type="hidden" name="redirect" value="index.php?page=cart">
                        <button type="submit" class="fk-btn-outline-sm">ADD</button>
                    </form>
                </div>
            <?php endforeach; ?>

            <a href="index.php?page=gift_sets" class="fk-btn-rose fk-btn-full">SHOP ALL-IN GIFT SETS</a>
        </div>
    </div>
</section>

<!-- 6. LOYALTY PROGRAM BANNER (#fdf0f1) -->
<section class="fk-loyalty-banner">
    <div class="fk-container fk-loyalty-inner">
        <div>
            <span class="fk-eyebrow-rose">JOIN WITH 100 POINTS</span>
            <h2>Get Rewarded with Our Loyalty Program</h2>
            <p>Đăng ký thành viên để tích điểm cho mỗi đơn hàng, nhận quà sinh nhật và ưu đãi giảm 15% cho đơn đầu tiên.</p>
        </div>
        <div>
            <a href="<?= isset($_SESSION['user_id']) ? 'profile.php' : 'register.php' ?>" class="fk-btn-rose">
                <?= isset($_SESSION['user_id']) ? 'MY ACCOUNT' : 'JOIN NOW' ?>
            </a>
        </div>
    </div>
</section>

<!-- 7. EXPLORE PREVIOUS COLLECTIONS (4 Square Cards) -->
<section class="fk-section fk-container">
    <div class="fk-centered-heading">
        <h2>Explore Previous Collections</h2>
    </div>
    <div class="fk-collection-grid-4">
        <?php foreach ($collections as $col): ?>
            <a href="index.php?page=products&collection=<?= h($col['slug']) ?>" class="fk-col-square">
                <img src="<?= h($col['image_path']) ?>" alt="<?= h($col['name']) ?>">
                <div class="fk-col-scrim"></div>
                <span><?= h($col['name']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- 8. PRESS LOGO LIST + TAGLINE BANNER -->
<section class="fk-press-strip fk-container">
    <span class="fk-press-eyebrow">AS SEEN IN</span>
    <div class="fk-press-logos">
        <span>Forbes</span>
        <span>VOGUE</span>
        <span>ELLE</span>
        <span>HARPER'S BAZAAR</span>
        <span>teenVOGUE</span>
    </div>
</section>

<section class="fk-tagline-banner">
    <img src="assets/images/fairytale-tagline.jpg" alt="Live Your Fairytales">
    <div class="fk-tagline-overlay">
        <span>Live Your Fairytales</span>
    </div>
</section>

<?php endif; ?>
