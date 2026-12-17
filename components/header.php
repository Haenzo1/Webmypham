<?php
require_once __DIR__ . '/../permission.php';
if (!isset($pageTitle)) {
    $pageTitle = 'Flower Knows Inspired Cosmetics';
}
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cartCount += (int)$qty;
    }
}
$headerCollections = [];
if (isset($pdo)) {
    try {
        $headerCollections = $pdo->query("SELECT slug, name FROM collections ORDER BY id ASC")->fetchAll();
    } catch (Throwable $e) {
        $headerCollections = [];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Flower Knows® Fairytale Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,400&family=Great+Vibes&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app">
    <!-- 1. Top Dusty-Rose Announcement Bar (matching flowerknows.co) -->
    <div class="fk-announcement-bar" role="region" aria-label="Khuyến mãi">
        <button type="button" class="fk-announce-arrow" onclick="fkSlideAnnounce(-1)" aria-label="Thông báo trước">&#8249;</button>
        <div class="fk-announce-text" id="fk-announce-text">
            <span>Snow Ballet Collection: Mua Set Quà Tặng Hộp Nhạc — <a href="index.php?page=gift_sets">Shop Now</a></span>
        </div>
        <button type="button" class="fk-announce-arrow" onclick="fkSlideAnnounce(1)" aria-label="Thông báo tiếp">&#8250;</button>
    </div>

    <!-- 2. Two-Tier Official Blush-Cream Header (#fbeaeb) -->
    <header class="fk-header">
        <div class="fk-header-top">
            <div class="fk-header-left">
                <button type="button" class="fk-drawer-trigger" onclick="fkToggleDrawer()" aria-label="Mở danh mục menu">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    <span>MENU</span>
                </button>
                <span class="fk-region-selector">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    VIETNAM (VND ₫)
                </span>
            </div>

            <a href="index.php?page=home" class="fk-logo" aria-label="Flower Knows Trang chủ">
                Flower Knows
            </a>

            <div class="fk-header-icons">
                <a href="search.php" class="fk-icon-btn" title="Tìm kiếm mỹ phẩm" aria-label="Tìm kiếm">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" class="fk-icon-btn fk-user-pill" title="<?= htmlspecialchars($_SESSION['ho_ten'], ENT_QUOTES, 'UTF-8') ?>">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span class="fk-user-name"><?= htmlspecialchars($_SESSION['username'] ?? $_SESSION['ho_ten'], ENT_QUOTES, 'UTF-8') ?></span>
                    </a>
                    <a href="logout.php" class="fk-text-link">Đăng xuất</a>
                <?php else: ?>
                    <a href="login.php" class="fk-icon-btn" title="Đăng nhập" aria-label="Tài khoản">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </a>
                    <a href="login.php" class="fk-text-link">Đăng nhập</a>
                    <a href="register.php" class="fk-text-link">Đăng ký</a>
                <?php endif; ?>
                <a href="index.php?page=cart" class="fk-icon-btn fk-bag-btn" title="Giỏ hàng" aria-label="Giỏ hàng">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <span class="fk-bag-count"><?= (int)$cartCount ?></span>
                </a>
            </div>
        </div>

        <nav class="fk-main-nav" aria-label="Điều hướng chính">
            <a href="index.php?page=home" class="<?= ($page ?? '') === 'home' ? 'active' : '' ?>">NEW</a>

            <div class="fk-nav-dropdown">
                <a href="index.php?page=collections" class="<?= ($page ?? '') === 'collections' ? 'active' : '' ?>">COLLECTIONS</a>
                <div class="fk-dropdown-panel">
                    <?php foreach ($headerCollections as $hc): ?>
                        <a href="index.php?page=products&collection=<?= urlencode($hc['slug']) ?>"><?= htmlspecialchars($hc['name'], ENT_QUOTES, 'UTF-8') ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="fk-nav-dropdown">
                <a href="index.php?page=gift_sets" class="<?= ($page ?? '') === 'gift_sets' ? 'active' : '' ?>">GIFTING</a>
                <div class="fk-dropdown-panel">
                    <a href="index.php?page=gift_sets">All-In Collector Box</a>
                    <a href="index.php?page=products&category=Ph%E1%BB%A5%20ki%E1%BB%87n">Hand Mirrors</a>
                    <a href="index.php?page=products&category=N%C6%B0%E1%BB%9Bc%20hoa">Fairytale Perfumes</a>
                </div>
            </div>

            <a href="index.php?page=products&collection=swan-ballet">BEST SELLERS</a>
            <a href="index.php?page=products&collection=strawberry-rococo" class="nav-sale-oval">SALE</a>
            <a href="index.php?page=products" class="<?= ($page ?? '') === 'products' ? 'active' : '' ?>">SHOP ALL</a>
            <a href="index.php?page=collections">FLAGSHIP STORE</a>
        </nav>
    </header>

<?php require __DIR__ . '/../navbar.php'; ?>
